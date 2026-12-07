<?php

namespace App\Controllers\ManageStudents;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class VijetaasEducation extends BaseController
{
    private const COURSE_TABLE = 'vijetaas_education_course';
    private const PROGRESS_TABLE = 'vijetaas_education_progress';

    private const DOCUMENT_DIRECTORY =
    'uploads/vijetaas/education/';

    /*
    |--------------------------------------------------------------------------
    | Common Helpers
    |--------------------------------------------------------------------------
    */

    /*
|--------------------------------------------------------------------------
| Education Level and Qualification Helpers
|--------------------------------------------------------------------------
*/

    private function getEducationLevels(): array
    {
        return (new \App\Models\EducationLevelModel())
            ->where('status', 1)
            ->orderBy('name', 'ASC')
            ->findAll();
    }

    private function getQualificationsByLevel($levelId): array
    {
        return (new \App\Models\EducationQualificationModel())
            ->where('education_level_id', $levelId)
            ->where('status', 1)
            ->orderBy('name', 'ASC')
            ->findAll();
    }

    private function getPostValue(string $field)
    {
        $value = $this->request->getPost($field);

        if ($value === '' || $value === null) {
            return null;
        }

        return is_string($value) ? trim($value) : $value;
    }

    private function getRequiredAuditUserId(): string
    {
        $userId = session()->get('User_Id');

        if (empty($userId)) {
            throw new \RuntimeException(
                'Your login session does not contain User_Id.'
            );
        }

        $exists = db_connect()
            ->table('user_m')
            ->where('User_Id', $userId)
            ->countAllResults();

        if (!$exists) {
            throw new \RuntimeException(
                'The logged-in user does not exist in user_m.'
            );
        }

        return (string) $userId;
    }

    private function generateId(string $prefix): string
    {
        return $prefix .
            date('YmdHis') .
            random_int(100, 999);
    }

    private function getStudentRecord(string $id): ?array
    {
        return db_connect()
            ->table('vijetaas_stu vs')
            ->select('vs.*, s.First_Name, s.Last_Name, s.Student_Id,
                      s.Phone_No, s.Email_Id')
            ->join(
                'student s',
                's.Student_Id = vs.Student_Id'
            )
            ->where('vs.Vijetaas_Stu_Id', $id)
            ->get()
            ->getRowArray();
    }

    private function getCourseRecord(string $courseId): ?array
    {
        return db_connect()
            ->table(self::COURSE_TABLE)
            ->where('Course_Id', $courseId)
            ->get()
            ->getRowArray();
    }

    private function getProgressRecord(string $progressId): ?array
    {
        return db_connect()
            ->table(self::PROGRESS_TABLE)
            ->where('Progress_Id', $progressId)
            ->get()
            ->getRowArray();
    }

    private function getStudentCourses(string $studentId): array
    {
        $db = db_connect();

        $courses = $db->table(self::COURSE_TABLE)
            ->where('Vijetaas_Stu_Id', $studentId)
            ->orderBy('Course_Start_Date', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($courses as &$course) {
            $course['progress'] = $db
                ->table(self::PROGRESS_TABLE)
                ->where('Course_Id', $course['Course_Id'])
                ->orderBy('Record_Type', 'ASC')
                ->orderBy('Period_Number', 'ASC')
                ->get()
                ->getResultArray();
        }

        return $courses;
    }

    private function insertOrFail(
        $db,
        string $table,
        array $data,
        string $message
    ): void {
        if (!$db->table($table)->insert($data)) {
            $error = $db->error();

            throw new \RuntimeException(
                $message . ' ' .
                    ($error['message'] ?? 'Database error')
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Document Upload Helpers
    |--------------------------------------------------------------------------
    */

    private function uploadResultDocument(
        string $field,
        array &$uploadedFiles,
        bool $required = false
    ): ?string {
        $file = $this->request->getFile($field);

        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            if ($required) {
                throw new \RuntimeException(
                    'Please upload the result document or degree certificate.'
                );
            }

            return null;
        }

        if (!$file->isValid() || $file->hasMoved()) {
            throw new \RuntimeException(
                'The uploaded document is invalid.'
            );
        }

        $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];

        $extension = strtolower($file->getExtension());

        if (!in_array($extension, $allowedExtensions, true)) {
            throw new \RuntimeException(
                'Only PDF, JPG, JPEG and PNG documents are allowed.'
            );
        }

        if ($file->getSizeByUnit('mb') > 5) {
            throw new \RuntimeException(
                'The document must not exceed 5 MB.'
            );
        }

        $allowedMimeTypes = [
            'application/pdf',
            'image/jpeg',
            'image/png',
        ];

        if (!in_array($file->getMimeType(), $allowedMimeTypes, true)) {
            throw new \RuntimeException(
                'Invalid document file type.'
            );
        }

        $uploadPath = FCPATH .
            self::DOCUMENT_DIRECTORY;

        if (
            !is_dir($uploadPath) &&
            !mkdir($uploadPath, 0755, true) &&
            !is_dir($uploadPath)
        ) {
            throw new \RuntimeException(
                'Unable to create the education document directory.'
            );
        }

        $fileName = $file->getRandomName();

        $file->move($uploadPath, $fileName);

        $uploadedFiles[] = $uploadPath . $fileName;

        return $fileName;
    }

    private function removeUploadedFiles(array $files): void
    {
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }

    private function deleteOldDocument(?string $fileName): void
    {
        if (empty($fileName)) {
            return;
        }

        $path = FCPATH .
            self::DOCUMENT_DIRECTORY .
            basename($fileName);

        if (is_file($path)) {
            unlink($path);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Course Validation
    |--------------------------------------------------------------------------
    */

    private function validateCourseData(): array
    {

        $levelId = (int) $this->getPostValue('Education_Level_Id');
        $qualificationId = (int) $this->getPostValue('Qualification_Id');

        $levelModel = new \App\Models\EducationLevelModel();
        $qualificationModel = new \App\Models\EducationQualificationModel();

        $selectedLevel = $levelModel
            ->where('id', $levelId)
            ->where('status', 1)
            ->first();

        if (!$selectedLevel) {
            throw new \RuntimeException('Please select a valid Education Level.');
        }

        $selectedQualification = $qualificationModel
            ->where('id', $qualificationId)
            ->where('education_level_id', $levelId)
            ->where('status', 1)
            ->first();

        if (!$selectedQualification) {
            throw new \RuntimeException('Please select a valid Qualification for the selected Education Level.');
        }
        $courseType = $this->getPostValue('Course_Type');
        $courseStatus = $this->getPostValue('Course_Status');

        if (!in_array($courseType, ['Semester', 'Year'], true)) {
            throw new \RuntimeException(
                'Please select a valid course type.'
            );
        }

        if (!in_array(
            $courseStatus,
            ['Ongoing', 'Completed', 'Discontinued'],
            true
        )) {
            throw new \RuntimeException(
                'Please select a valid course status.'
            );
        }

        $qualification = $this->getPostValue('Qualification');

        if (empty($qualification)) {
            throw new \RuntimeException(
                'Qualification is required.'
            );
        }

        $totalSemesters = $this->getPostValue('Total_Semesters');
        $totalYears = $this->getPostValue('Total_Years');

        if (
            $courseType === 'Semester' &&
            (empty($totalSemesters) ||
                !ctype_digit((string) $totalSemesters) ||
                (int) $totalSemesters < 1)
        ) {
            throw new \RuntimeException(
                'Please enter a valid total number of semesters.'
            );
        }

        if (
            $courseType === 'Year' &&
            (empty($totalYears) ||
                !ctype_digit((string) $totalYears) ||
                (int) $totalYears < 1)
        ) {
            throw new \RuntimeException(
                'Please enter a valid total number of years.'
            );
        }

        $startDate = $this->getPostValue('Course_Start_Date');
        $expectedDate = $this->getPostValue('Expected_Completion_Date');
        $actualDate = $this->getPostValue('Actual_Completion_Date');

        foreach (
            [
                'Course_Start_Date' => $startDate,
                'Expected_Completion_Date' => $expectedDate,
                'Actual_Completion_Date' => $actualDate,
            ] as $field => $date
        ) {
            if (
                $date !== null &&
                !\DateTime::createFromFormat('Y-m-d', $date)
            ) {
                throw new \RuntimeException(
                    'Invalid date supplied for ' . $field . '.'
                );
            }
        }

        if (
            $startDate &&
            $expectedDate &&
            $expectedDate < $startDate
        ) {
            throw new \RuntimeException(
                'Expected completion date cannot be before the course start date.'
            );
        }

        return [
            'Education_Level' => $selectedLevel['name'],
            'Qualification' => $selectedQualification['name'],
            'Specialization' => $this->getPostValue('Specialization'),
            'Institution_Name' => $this->getPostValue('Institution_Name'),
            'University_Name' => $this->getPostValue('University_Name'),

            'Course_Type' => $courseType,

            'Total_Semesters' => $courseType === 'Semester'
                ? (int) $totalSemesters
                : null,

            'Total_Years' => $courseType === 'Year'
                ? (int) $totalYears
                : null,

            'Course_Start_Date' => $startDate,
            'Expected_Completion_Date' => $expectedDate,
            'Actual_Completion_Date' => $actualDate,

            'Course_Status' => $courseStatus,
            'Remarks' => $this->getPostValue('Remarks'),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Progress Validation
    |--------------------------------------------------------------------------
    */

    private function validateProgressData(array $course): array
    {
        $recordType = $this->getPostValue('Record_Type');

        if (!in_array(
            $recordType,
            ['Semester', 'Year', 'Degree'],
            true
        )) {
            throw new \RuntimeException(
                'Please select a valid result record type.'
            );
        }

        if (
            $recordType !== 'Degree' &&
            $recordType !== $course['Course_Type']
        ) {
            throw new \RuntimeException(
                'The result type must match the course type.'
            );
        }

        $periodNumber = $recordType === 'Degree'
            ? 0
            : $this->getPostValue('Period_Number');

        if ($recordType !== 'Degree') {
            if (
                empty($periodNumber) ||
                !ctype_digit((string) $periodNumber) ||
                (int) $periodNumber < 1
            ) {
                throw new \RuntimeException(
                    'Please enter a valid semester or year number.'
                );
            }

            $maximum = $recordType === 'Semester'
                ? (int) $course['Total_Semesters']
                : (int) $course['Total_Years'];

            if ((int) $periodNumber > $maximum) {
                throw new \RuntimeException(
                    'The entered period number exceeds the total course duration.'
                );
            }
        }

        $totalMarks = $this->getPostValue('Total_Marks');
        $obtainedMarks = $this->getPostValue('Obtained_Marks');
        $resultStatus = $this->getPostValue('Result_Status');

        $percentage = null;

        if ($recordType === 'Degree') {
            if (
                ($totalMarks === null) !==
                ($obtainedMarks === null)
            ) {
                throw new \RuntimeException(
                    'Enter both total marks and obtained marks, or leave both blank.'
                );
            }

            if ($totalMarks !== null) {
                if (
                    !is_numeric($totalMarks) ||
                    !is_numeric($obtainedMarks) ||
                    (float) $totalMarks <= 0 ||
                    (float) $obtainedMarks < 0 ||
                    (float) $obtainedMarks > (float) $totalMarks
                ) {
                    throw new \RuntimeException(
                        'Please enter valid degree marks.'
                    );
                }

                $percentage = round(
                    ((float) $obtainedMarks / (float) $totalMarks) * 100,
                    2
                );
            }

            $resultStatus = null;
        } else {
            if (
                $totalMarks === null ||
                $obtainedMarks === null ||
                !is_numeric($totalMarks) ||
                !is_numeric($obtainedMarks) ||
                (float) $totalMarks <= 0 ||
                (float) $obtainedMarks < 0 ||
                (float) $obtainedMarks > (float) $totalMarks
            ) {
                throw new \RuntimeException(
                    'Please enter valid total marks and obtained marks.'
                );
            }

            if (!in_array($resultStatus, ['Pass', 'Fail'], true)) {
                throw new \RuntimeException(
                    'Please select Pass or Fail.'
                );
            }

            $percentage = round(
                ((float) $obtainedMarks / (float) $totalMarks) * 100,
                2
            );
        }

        $resultDate = $this->getPostValue('Result_Date');

        if (
            $resultDate !== null &&
            !\DateTime::createFromFormat('Y-m-d', $resultDate)
        ) {
            throw new \RuntimeException(
                'Please enter a valid result date.'
            );
        }

        return [
            'Record_Type' => $recordType,
            'Academic_Year' => $this->getPostValue('Academic_Year'),
            'Period_Number' => (int) $periodNumber,

            'Total_Marks' => $totalMarks !== null
                ? (float) $totalMarks
                : null,

            'Obtained_Marks' => $obtainedMarks !== null
                ? (float) $obtainedMarks
                : null,

            'Percentage' => $percentage,
            'Result_Status' => $resultStatus,
            'Result_Date' => $resultDate,
            'Remarks' => $this->getPostValue('Remarks'),
        ];
    }


    /*
|--------------------------------------------------------------------------
| Get Qualifications According to Education Level
|--------------------------------------------------------------------------
*/

    public function getQualifications($levelId)
    {
        $qualifications = $this->getQualificationsByLevel($levelId);

        return $this->response->setJSON($qualifications);
    }

    /*
    |--------------------------------------------------------------------------
    | Education Journey Student List / Details
    |--------------------------------------------------------------------------
    */

    public function index($vijetaasStuId = null)
    {
        $db = db_connect();

        if (empty($vijetaasStuId)) {
            $students = $db->table('vijetaas_stu vs')
                ->select('
                    vs.Vijetaas_Stu_Id,
                    vs.Enrollment_Date,
                    vs.Vijeta_Status,
                    vs.Highest_Qualification,
                    vs.Highest_Specialization_Subject,
                    s.Student_Id,
                    s.First_Name,
                    s.Last_Name,
                    s.Phone_No,
                    s.Email_Id
                ')
                ->join(
                    'student s',
                    's.Student_Id = vs.Student_Id'
                )
                ->orderBy('s.First_Name', 'ASC')
                ->get()
                ->getResultArray();

            return view(
                'ManageStudents/vijetaas_education/list',
                ['students' => $students]
            );
        }

        $student = $this->getStudentRecord($vijetaasStuId);

        if (!$student) {
            throw PageNotFoundException::forPageNotFound(
                'Vijetaas student not found.'
            );
        }

        return view(
            'ManageStudents/vijetaas_education/index',
            [
                'student' => $student,
                'courses' => $this->getStudentCourses($vijetaasStuId),
                'educationLevels' => $this->getEducationLevels(),
            ]
        );
    }


    /*
|--------------------------------------------------------------------------
| View Complete Education Journey (Read Only)
|--------------------------------------------------------------------------
*/

    public function viewDetails($vijetaasStuId)
    {
        $student = $this->getStudentRecord($vijetaasStuId);

        if (!$student) {
            throw PageNotFoundException::forPageNotFound(
                'Vijetaas student not found.'
            );
        }

        return view(
            'ManageStudents/vijetaas_education/view',
            [
                'student' => $student,
                'courses' => $this->getStudentCourses($vijetaasStuId),
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Store Course
    |--------------------------------------------------------------------------
    */

    public function storeCourse($vijetaasStuId)
    {
        $db = db_connect();
        $transactionStarted = false;

        try {
            $auditUserId = $this->getRequiredAuditUserId();

            $student = $this->getStudentRecord($vijetaasStuId);

            if (!$student) {
                throw new \RuntimeException(
                    'Vijetaas student not found.'
                );
            }

            $courseData = $this->validateCourseData();

            $courseData['Course_Id'] = $this->generateId('EDC');
            $courseData['Vijetaas_Stu_Id'] = $vijetaasStuId;
            $courseData['Rec_Added_By'] = $auditUserId;
            $courseData['Rec_Added_On'] = date('Y-m-d');

            $db->transBegin();
            $transactionStarted = true;

            $this->insertOrFail(
                $db,
                self::COURSE_TABLE,
                $courseData,
                'Unable to save course.'
            );

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Course transaction failed.'
                );
            }

            $db->transCommit();
            $transactionStarted = false;

            return redirect()
                ->to(site_url(
                    'students/vijetaas/education/' . $vijetaasStuId
                ))
                ->with('success', 'Course added successfully.');
        } catch (\Throwable $e) {
            if ($transactionStarted) {
                $db->transRollback();
            }

            log_message(
                'error',
                'Education course insert failed: ' . $e->getMessage()
            );

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Update Course
    |--------------------------------------------------------------------------
    */

    public function updateCourse($courseId)
    {
        $db = db_connect();
        $transactionStarted = false;

        try {
            $auditUserId = $this->getRequiredAuditUserId();

            $course = $this->getCourseRecord($courseId);

            if (!$course) {
                throw new \RuntimeException(
                    'Course record not found.'
                );
            }

            $courseData = $this->validateCourseData();

            $courseData['Rec_Updated_By'] = $auditUserId;
            $courseData['Rec_Last_Updated_On'] = date('Y-m-d');

            $db->transBegin();
            $transactionStarted = true;

            if (!$db->table(self::COURSE_TABLE)
                ->where('Course_Id', $courseId)
                ->update($courseData)) {
                $error = $db->error();

                throw new \RuntimeException(
                    'Unable to update course: ' .
                        ($error['message'] ?? 'Database error')
                );
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Course update transaction failed.'
                );
            }

            $db->transCommit();
            $transactionStarted = false;

            return redirect()
                ->to(site_url(
                    'students/vijetaas/education/' .
                        $course['Vijetaas_Stu_Id']
                ))
                ->with('success', 'Course updated successfully.');
        } catch (\Throwable $e) {
            if ($transactionStarted) {
                $db->transRollback();
            }

            log_message(
                'error',
                'Education course update failed: ' . $e->getMessage()
            );

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Store Semester / Year / Degree Result
    |--------------------------------------------------------------------------
    */

    public function storeProgress($courseId)
    {
        $db = db_connect();

        $uploadedFiles = [];
        $transactionStarted = false;

        try {
            $auditUserId = $this->getRequiredAuditUserId();

            $course = $this->getCourseRecord($courseId);

            if (!$course) {
                throw new \RuntimeException(
                    'Course record not found.'
                );
            }

            $progressData = $this->validateProgressData($course);

            $documentName = $this->uploadResultDocument(
                'Result_Document',
                $uploadedFiles,
                true
            );

            $progressData['Progress_Id'] = $this->generateId('EDP');
            $progressData['Course_Id'] = $courseId;
            $progressData['Result_Document_URL'] = $documentName;
            $progressData['Rec_Added_By'] = $auditUserId;
            $progressData['Rec_Added_On'] = date('Y-m-d');

            $db->transBegin();
            $transactionStarted = true;

            $this->insertOrFail(
                $db,
                self::PROGRESS_TABLE,
                $progressData,
                'Unable to save result record.'
            );

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Result transaction failed.'
                );
            }

            $db->transCommit();
            $transactionStarted = false;

            return redirect()
                ->to(site_url(
                    'students/vijetaas/education/' .
                        $course['Vijetaas_Stu_Id']
                ))
                ->with('success', 'Education result saved successfully.');
        } catch (\Throwable $e) {
            if ($transactionStarted) {
                $db->transRollback();
            }

            $this->removeUploadedFiles($uploadedFiles);

            log_message(
                'error',
                'Education result insert failed: ' . $e->getMessage()
            );

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Update Semester / Year / Degree Result
    |--------------------------------------------------------------------------
    */

    public function updateProgress($progressId)
    {
        $db = db_connect();

        $uploadedFiles = [];
        $transactionStarted = false;

        try {
            $auditUserId = $this->getRequiredAuditUserId();

            $progress = $this->getProgressRecord($progressId);

            if (!$progress) {
                throw new \RuntimeException(
                    'Education result record not found.'
                );
            }

            $course = $this->getCourseRecord(
                $progress['Course_Id']
            );

            if (!$course) {
                throw new \RuntimeException(
                    'Associated course record not found.'
                );
            }

            $progressData = $this->validateProgressData($course);

            $newDocument = $this->uploadResultDocument(
                'Result_Document',
                $uploadedFiles,
                false
            );

            if ($newDocument !== null) {
                $progressData['Result_Document_URL'] = $newDocument;
            }

            $progressData['Rec_Updated_By'] = $auditUserId;
            $progressData['Rec_Last_Updated_On'] = date('Y-m-d');

            $db->transBegin();
            $transactionStarted = true;

            if (!$db->table(self::PROGRESS_TABLE)
                ->where('Progress_Id', $progressId)
                ->update($progressData)) {
                $error = $db->error();

                throw new \RuntimeException(
                    'Unable to update result: ' .
                        ($error['message'] ?? 'Database error')
                );
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Result update transaction failed.'
                );
            }

            $db->transCommit();
            $transactionStarted = false;

            if ($newDocument !== null) {
                $this->deleteOldDocument(
                    $progress['Result_Document_URL'] ?? null
                );
            }

            return redirect()
                ->to(site_url(
                    'students/vijetaas/education/' .
                        $course['Vijetaas_Stu_Id']
                ))
                ->with('success', 'Education result updated successfully.');
        } catch (\Throwable $e) {
            if ($transactionStarted) {
                $db->transRollback();
            }

            $this->removeUploadedFiles($uploadedFiles);

            log_message(
                'error',
                'Education result update failed: ' . $e->getMessage()
            );

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Download Result / Degree Certificate
    |--------------------------------------------------------------------------
    */

    public function downloadDocument($progressId)
    {
        $progress = $this->getProgressRecord($progressId);

        if (!$progress) {
            throw PageNotFoundException::forPageNotFound(
                'Education document record not found.'
            );
        }

        $fileName = $progress['Result_Document_URL'] ?? null;

        if (empty($fileName)) {
            throw PageNotFoundException::forPageNotFound(
                'No document is attached to this record.'
            );
        }

        $safeFileName = basename($fileName);

        $filePath = FCPATH .
            self::DOCUMENT_DIRECTORY .
            $safeFileName;

        if (!is_file($filePath)) {
            throw PageNotFoundException::forPageNotFound(
                'The requested document could not be found.'
            );
        }

        return $this->response
            ->download($filePath, null)
            ->setFileName($safeFileName);
    }
}
