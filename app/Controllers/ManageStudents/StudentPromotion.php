<?php

namespace App\Controllers\ManageStudents;

use App\Controllers\BaseController;
use App\Models\BatchModel;
use App\Models\StudentPromotionHistoryModel;
use Config\CorePrograms;
use Config\Database;

class StudentPromotion extends BaseController
{
    protected $db;
    protected $batchModel;
    protected $historyModel;

    public function __construct()
    {
        $this->db = Database::connect();
        $this->batchModel = new BatchModel();
        $this->historyModel = new StudentPromotionHistoryModel();
    }

    /*
    |--------------------------------------------------------------------------
    | LEARNING ADDA PROMOTION PAGE
    |--------------------------------------------------------------------------
    */

    public function learningAdda()
    {
        return $this->promotionPage(
            CorePrograms::LEARNING_ADDA,
            'Learning Adda'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCHOOL SAHYOG PROMOTION PAGE
    |--------------------------------------------------------------------------
    */

    public function schoolSahyog()
    {
        return $this->promotionPage(
            CorePrograms::SCHOOL_SAHYOG,
            'School Sahyog'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | COMMON PROMOTION PAGE
    |--------------------------------------------------------------------------
    */

    private function promotionPage($programId, $programName)
    {
        return view('ManageStudents/Promotion/student_promotion', [
            'programId'   => $programId,
            'programName' => $programName
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | GET LEARNING ADDA CENTERS
    |--------------------------------------------------------------------------
    */

    public function getLearningAddaCenters()
    {
        return $this->getCenters(CorePrograms::LEARNING_ADDA);
    }

    /*
    |--------------------------------------------------------------------------
    | GET SCHOOL SAHYOG CENTERS
    |--------------------------------------------------------------------------
    */

    public function getSchoolSahyogCenters()
    {
        return $this->getCenters(CorePrograms::SCHOOL_SAHYOG);
    }

    /*
    |--------------------------------------------------------------------------
    | COMMON GET CENTERS
    |--------------------------------------------------------------------------
    */

    private function getCenters($programId)
    {
        $centers = $this->db->table('batch_m b')
            ->distinct()
            ->select('c.Center_Id, c.Center_Name')
            ->join('center_m c', 'c.Center_Id = b.Center_Id')
            ->where('b.Program_Id', $programId)
            ->where('b.Batch_Status', 'Active')
            ->where('c.Center_Status', 'Active')
            ->orderBy('c.Center_Name', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'status'  => true,
            'centers' => $centers
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | GET LEARNING ADDA BATCHES
    |--------------------------------------------------------------------------
    */

    public function getLearningAddaBatches()
    {
        return $this->getBatches(CorePrograms::LEARNING_ADDA);
    }

    /*
    |--------------------------------------------------------------------------
    | GET SCHOOL SAHYOG BATCHES
    |--------------------------------------------------------------------------
    */

    public function getSchoolSahyogBatches()
    {
        return $this->getBatches(CorePrograms::SCHOOL_SAHYOG);
    }

    /*
    |--------------------------------------------------------------------------
    | COMMON GET BATCHES
    |--------------------------------------------------------------------------
    */

    private function getBatches($programId)
    {
        $centerId = $this->request->getPost('center_id');

        if (empty($centerId)) {
            return $this->response->setJSON([]);
        }

        // Verify that the center has an active batch
        // belonging to the selected program.

        $batches = $this->db->table('batch_m')
            ->select('Batch_Id, Batch_Name')
            ->where('Program_Id', $programId)
            ->where('Center_Id', $centerId)
            ->where('Batch_Status', 'Active')
            ->orderBy('Batch_Name', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON($batches);
    }

    /*
    |--------------------------------------------------------------------------
    | FETCH LEARNING ADDA STUDENTS
    |--------------------------------------------------------------------------
    */

    public function fetchLearningAdda()
    {
        return $this->fetchStudents(
            CorePrograms::LEARNING_ADDA,
            'learning_adda_stu',
            'LA_Status'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FETCH SCHOOL SAHYOG STUDENTS
    |--------------------------------------------------------------------------
    */

    public function fetchSchoolSahyog()
    {
        return $this->fetchStudents(
            CorePrograms::SCHOOL_SAHYOG,
            'school_sahyog_stu',
            'SS_Status'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | COMMON FETCH STUDENTS
    |--------------------------------------------------------------------------
    */

    private function fetchStudents($programId, $studentTable, $statusColumn)
    {
        $centerId = $this->request->getPost('center_id');
        $batchId  = $this->request->getPost('batch_id');

        if (empty($centerId) || empty($batchId)) {
            return $this->response->setJSON([
                'status'   => false,
                'message'  => 'Please select a center and batch.',
                'students' => []
            ]);
        }

        // Validate selected batch.

        $batch = $this->db->table('batch_m')
            ->where('Batch_Id', $batchId)
            ->where('Center_Id', $centerId)
            ->where('Program_Id', $programId)
            ->where('Batch_Status', 'Active')
            ->get()
            ->getRowArray();

        if (!$batch) {
            return $this->response->setJSON([
                'status'   => false,
                'message'  => 'Invalid or inactive batch selected.',
                'students' => []
            ]);
        }

        // Fetch active students from the selected batch.

        $students = $this->db->table($studentTable . ' ps')
            ->select([
                'ps.Student_Id',
                'ps.Batch_Id',
                'ps.Student_Class',
                's.First_Name',
                's.Last_Name'
            ])
            ->join(
                'student s',
                's.Student_Id = ps.Student_Id',
                'inner'
            )
            ->where('ps.Program_Id', $programId)
            ->where('ps.Center_Id', $centerId)
            ->where('ps.Batch_Id', $batchId)
            ->where('ps.' . $statusColumn, 'Active')
            ->orderBy('s.First_Name', 'ASC')
            ->orderBy('s.Last_Name', 'ASC')
            ->get()
            ->getResultArray();

        // Attach assessment completion status.

        foreach ($students as &$student) {

            $assessments = $this->db->table('student_assessment')
                ->select('Assessment_Type')
                ->where('Student_Id', $student['Student_Id'])
                ->where('Program_Id', $programId)
                ->where('Center_Id', $centerId)
                ->whereIn('Assessment_Type', [
                    'Baseline',
                    'Midline',
                    'Endline'
                ])
                ->groupBy('Assessment_Type')
                ->get()
                ->getResultArray();

            $completedTypes = array_column(
                $assessments,
                'Assessment_Type'
            );

            $student['Student_Name'] = trim(
                $student['First_Name'] . ' ' .
                    $student['Last_Name']
            );

            $student['Assessments'] = [
                'Baseline' => in_array(
                    'Baseline',
                    $completedTypes,
                    true
                ),

                'Midline' => in_array(
                    'Midline',
                    $completedTypes,
                    true
                ),

                'Endline' => in_array(
                    'Endline',
                    $completedTypes,
                    true
                )
            ];
        }

        unset($student);

        return $this->response->setJSON([
            'status'   => true,
            'students' => $students,
            'count'    => count($students)
        ]);
    }
}
