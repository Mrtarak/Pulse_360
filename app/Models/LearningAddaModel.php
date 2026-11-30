<?php

namespace App\Models;

use CodeIgniter\Model;

class LearningAddaModel extends Model
{
    protected $table = 'learning_adda_stu';

    protected $primaryKey = 'LA_Stu_Id';

    protected $returnType = 'array';

    protected $useAutoIncrement = false;

    protected $allowedFields = [
        'LA_Stu_Id',
        'Student_Id',
        'Program_Id',
        'Center_Id',
        'Event_Id',
        'Batch_Id',
        'Attendance_Id',
        'Fees_Id',
        'Student_Class',
        'School_Name',
        'School_Type',
        'School_Medium',
        'User_Siblings',
        'User_Family_MonthlyIncome',
        'Category_Id',
        'Enrollment_Date',
        'Completion_Date',
        'LA_Status',
        'Remarks',
        'Rec_Added_By',
        'Rec_Added_On',
        'Rec_Updated_By',
        'Rec_Last_Updated_On'
    ];

    /**
     * Get All Learning Adda Students
     */
    public function getLearningAddaStudents()
    {
        return $this->db->table('learning_adda_stu la')
            ->select('
                la.*,
                s.First_Name,
                s.Last_Name,
                s.Gender,
                s.Phone_No,
                s.Email_Id,
                scm.Category_Name,
                p.Program_Name,
                c.Center_Name,
                b.Batch_Name
            ')
            ->join('student s', 's.Student_Id = la.Student_Id', 'left')
            ->join(
                'student_category_m scm',
                'scm.Category_Id COLLATE utf8mb4_unicode_ci =
                 COALESCE(s.Category_Id, la.Category_Id) COLLATE utf8mb4_unicode_ci',
                'left',
                false
            )
            ->join('program_m p', 'p.Program_Id = la.Program_Id', 'left')
            ->join('center_m c', 'c.Center_Id = la.Center_Id', 'left')
            ->join('batch_m b', 'b.Batch_Id = la.Batch_Id', 'left')
            ->get()
            ->getResultArray();
    }

    /**
     * Get Individual Learning Adda Student Details
     */
    public function getStudentDetails($id)
    {
        return $this->db->table('learning_adda_stu la')
            ->select('
                la.*,
                s.*,
                scm.Category_Name AS Category_Name,
                p.Program_Name,
                c.Center_Name,
                b.Batch_Name
            ')
            ->join('student s', 's.Student_Id = la.Student_Id', 'left')
            ->join(
                'student_category_m scm',
                'scm.Category_Id COLLATE utf8mb4_unicode_ci =
                 COALESCE(s.Category_Id, la.Category_Id) COLLATE utf8mb4_unicode_ci',
                'left',
                false
            )
            ->join('program_m p', 'p.Program_Id = la.Program_Id', 'left')
            ->join('center_m c', 'c.Center_Id = la.Center_Id', 'left')
            ->join('batch_m b', 'b.Batch_Id = la.Batch_Id', 'left')
            ->where('la.LA_Stu_Id', $id)
            ->get()
            ->getRowArray();
    }

    /**
     * Generate Learning Adda Student ID
     */
    public function generateId()
    {
        $lastRecord = $this->orderBy('LA_Stu_Id', 'DESC')
            ->first();

        if ($lastRecord) {
            $lastNumber = (int) substr($lastRecord['LA_Stu_Id'], 2);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1000;
        }

        return 'LA' . $newNumber;
    }
}
