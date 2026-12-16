<?php

namespace App\Controllers;

use Config\Database;
use App\Models\ProgramModel;

class DailySessionChecklist extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }



    /*
|--------------------------------------------------------------------------
| GET ACTIVE STUDENT ROSTER BY PROGRAM
|--------------------------------------------------------------------------
| Uses the individual program student table as the source of enrollment.
| Vijetaas uses student_program for its Center and Batch mapping.
*/

    private function getActiveStudentRoster($programId, $centerId, $batchId)
    {
        $programTables = [
            \Config\CorePrograms::DIGITAL_SHAKTI => [
                'table'  => 'digital_shakti_stu',
                'status' => 'DS_Status',
                'direct' => false
            ],
            \Config\CorePrograms::DOOSRA_MAUKA => [
                'table'  => 'doosra_mauka_stu',
                'status' => 'DM_Status',
                'direct' => true
            ],
            \Config\CorePrograms::LEARNING_ADDA => [
                'table'  => 'learning_adda_stu',
                'status' => 'LA_Status',
                'direct' => true
            ],
            \Config\CorePrograms::SCHOOL_SAHYOG => [
                'table'  => 'school_sahyog_stu',
                'status' => 'SS_Status',
                'direct' => true
            ],
            \Config\CorePrograms::VIJEETAS => [
                'table'  => 'vijetaas_stu',
                'status' => 'Vijeta_Status',
                'direct' => false
            ]
        ];

        if (!isset($programTables[$programId])) {
            return [];
        }

        $config = $programTables[$programId];


        $builder = $this->db
            ->table($config['table'] . ' ps')
            ->distinct()
            ->select('ps.Student_Id, s.First_Name, s.Last_Name')
            ->join(
                'student s',
                's.Student_Id = ps.Student_Id',
                'inner'
            )
            ->where('ps.' . $config['status'], 'Active');



        if ($config['direct']) {

            // Doosra Mauka, Learning Adda and School Sahyog
            // use their own tables for Center and Batch mapping.

            $builder
                ->where('ps.Program_Id', $programId)
                ->where('ps.Center_Id', $centerId)
                ->where('ps.Batch_Id', $batchId);
        } else {

            // Digital Shakti and Vijetaas use student_program
            // for Program, Center and Batch mapping.

            $builder
                ->join(
                    'student_program sp',
                    'sp.Student_Id = ps.Student_Id
             AND sp.Program_Id = ' . $this->db->escape($programId),
                    'inner'
                )
                ->where('sp.Program_Id', $programId)
                ->where('sp.Center_Id', $centerId)
                ->where('sp.Batch_Id', $batchId)
                ->where('sp.Student_Status', 'Active');
        }


        return $builder
            ->orderBy('s.First_Name', 'ASC')
            ->orderBy('s.Last_Name', 'ASC')
            ->get()
            ->getResultArray();
    }


    /*
    |--------------------------------------------------------------------------
    | DAILY SESSION CHECKLIST PAGE
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $programId = $this->request->getGet('program_id');

        if (empty($programId)) {
            return redirect()
                ->to(site_url('/'))
                ->with('error', 'Please select a program first.');
        }

        // Verify program exists.
        $program = $this->db
            ->table('program_m')
            ->where('Program_Id', $programId)
            ->get()
            ->getRowArray();

        if (!$program) {
            return redirect()
                ->to(site_url('/'))
                ->with('error', 'Invalid program selected.');
        }

        // Get logged-in teacher from session.
        $teacherId = session()->get('User_Id');
        $teacherName = session()->get('User_Name');

        if (empty($teacherId)) {
            return redirect()
                ->to(site_url('login'))
                ->with('error', 'Please log in again.');
        }

        // Verify logged-in user exists.
        $teacher = $this->db
            ->table('user_m')
            ->select('User_Id, User_FirstName, User_LastName')
            ->where('User_Id', $teacherId)
            ->get()
            ->getRowArray();

        if (!$teacher) {
            return redirect()
                ->to(site_url('login'))
                ->with('error', 'Teacher account not found.');
        }

        $teacherName = trim(
            ($teacher['User_FirstName'] ?? '') . ' ' .
                ($teacher['User_LastName'] ?? '')
        );

        // Fetch Activities Conducted options
        $activities = $this->db->table('daily_checklist_activity_m')
            ->where('Activity_Status', 'Active')
            ->orderBy('Sort_Order', 'ASC')
            ->get()
            ->getResultArray();


        // Fetch Challenges Faced options
        $challenges = $this->db->table('daily_checklist_challenge_m')
            ->where('Challenge_Status', 'Active')
            ->orderBy('Sort_Order', 'ASC')
            ->get()
            ->getResultArray();

        $data = [
            'program'       => $program,
            'program_id'    => $programId,
            'teacher_id'    => $teacherId,
            'teacher_name'  => $teacherName,

            // Checklist dropdown options
            'activities'    => $activities,
            'challenges'    => $challenges
        ];

        return view('daily_session_checklist/add', $data);
    }


    /*
    |--------------------------------------------------------------------------
    | GET CENTERS
    |--------------------------------------------------------------------------
    */

    public function getCenters()
    {
        $programId = $this->request->getPost('program_id');

        if (empty($programId)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Program is required.',
                'centers' => []
            ]);
        }

        $programExists = $this->db
            ->table('program_m')
            ->where('Program_Id', $programId)
            ->countAllResults();

        if (!$programExists) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid program.',
                'centers' => []
            ]);
        }

        $centers = $this->db
            ->table('batch_m b')
            ->distinct()
            ->select('c.Center_Id, c.Center_Name')
            ->join(
                'center_m c',
                'c.Center_Id = b.Center_Id'
            )
            ->where('b.Program_Id', $programId)
            ->orderBy('c.Center_Name', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response
            ->setHeader('X-CSRF-TOKEN', csrf_hash())
            ->setJSON([
                'status' => true,
                'centers' => $centers
            ]);
    }


    /*
    |--------------------------------------------------------------------------
    | GET BATCHES
    |--------------------------------------------------------------------------
    */

    public function getBatches()
    {
        $programId = $this->request->getPost('program_id');
        $centerId  = $this->request->getPost('center_id');

        if (empty($programId) || empty($centerId)) {

            return $this->response
                ->setHeader('X-CSRF-TOKEN', csrf_hash())
                ->setJSON([]);
        }

        // Verify selected center belongs to selected program.
        $centerValid = $this->db
            ->table('batch_m')
            ->where('Program_Id', $programId)
            ->where('Center_Id', $centerId)
            ->countAllResults();

        if (!$centerValid) {

            return $this->response
                ->setHeader('X-CSRF-TOKEN', csrf_hash())
                ->setJSON([]);
        }

        // Fetch batches.
        $batches = $this->db
            ->table('batch_m')
            ->select('Batch_Id, Batch_Name')
            ->where('Program_Id', $programId)
            ->where('Center_Id', $centerId)
            ->orderBy('Batch_Name', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response
            ->setHeader('X-CSRF-TOKEN', csrf_hash())
            ->setJSON($batches);
    }



    /*
|--------------------------------------------------------------------------
| CHECK ATTENDANCE
|--------------------------------------------------------------------------
*/

    public function checkAttendance()
    {
        $programId = $this->request->getPost('program_id');
        $centerId  = $this->request->getPost('center_id');
        $batchId   = $this->request->getPost('batch_id');
        $date      = $this->request->getPost('session_date');

        // Validate required fields.
        if (
            empty($programId) ||
            empty($centerId) ||
            empty($batchId) ||
            empty($date)
        ) {
            return $this->response->setJSON([
                'status' => false,
                'attendance_complete' => false,
                'message' => 'Please select Program, Center, Batch and Session Date.'
            ]);
        }

        // Validate date format.
        $dateObject = \DateTime::createFromFormat('!Y-m-d', $date);

        if (
            !$dateObject ||
            $dateObject->format('Y-m-d') !== $date
        ) {
            return $this->response->setJSON([
                'status' => false,
                'attendance_complete' => false,
                'message' => 'Invalid session date.'
            ]);
        }

        // Verify selected batch belongs to selected program and center.
        $batch = $this->db
            ->table('batch_m')
            ->where('Batch_Id', $batchId)
            ->where('Program_Id', $programId)
            ->where('Center_Id', $centerId)
            ->get()
            ->getRowArray();

        if (!$batch) {
            return $this->response->setJSON([
                'status' => false,
                'attendance_complete' => false,
                'message' => 'Invalid Program, Center or Batch combination.'
            ]);
        }


        /*
|--------------------------------------------------------------------------
| GET ACTIVE STUDENT ROSTER
|--------------------------------------------------------------------------
*/

        $students = $this->getActiveStudentRoster(
            $programId,
            $centerId,
            $batchId
        );

        $totalStudents = count($students);

        if ($totalStudents === 0) {
            return $this->response->setJSON([
                'status' => false,
                'attendance_complete' => false,
                'message' => 'No active students found in this batch.'
            ]);
        }


        /*
    |--------------------------------------------------------------------------
    | GET ATTENDANCE RECORDS
    |--------------------------------------------------------------------------
    */

        $attendanceRows = $this->db
            ->table('stu_attendance')
            ->select('Student_Id, Attendance_Status')
            ->where('Program_Id', $programId)
            ->where('Center_Id', $centerId)
            ->where('Batch_Id', $batchId)
            ->where('Attendance_Date', $date)
            ->get()
            ->getResultArray();

        // Build a map of attendance records for the active roster.
        $rosterIds = array_column($students, 'Student_Id');
        $attendanceMap = [];

        foreach ($attendanceRows as $row) {

            $studentId = $row['Student_Id'];

            // Ignore attendance belonging to students outside the active roster.
            if (!in_array($studentId, $rosterIds, true)) {
                continue;
            }

            if (!isset($attendanceMap[$studentId])) {
                $attendanceMap[$studentId] = [];
            }

            $attendanceMap[$studentId][] = $row['Attendance_Status'];
        }

        /*
    |--------------------------------------------------------------------------
    | CALCULATE SUMMARY
    |--------------------------------------------------------------------------
    */

        $present = 0;
        $absent  = 0;
        $leave   = 0;

        $missingStudents = [];
        $invalidStudents = [];
        $duplicateStudents = [];

        foreach ($students as $student) {

            $studentId = $student['Student_Id'];

            $studentName = trim(
                $student['First_Name'] . ' ' . $student['Last_Name']
            );

            // Attendance not entered.
            if (!isset($attendanceMap[$studentId])) {

                $missingStudents[] = [
                    'student_id' => $studentId,
                    'student_name' => $studentName
                ];

                continue;
            }

            // Duplicate attendance records need correction.
            if (count($attendanceMap[$studentId]) > 1) {

                $duplicateStudents[] = [
                    'student_id' => $studentId,
                    'student_name' => $studentName
                ];

                continue;
            }

            $attendanceStatus = $attendanceMap[$studentId][0];

            switch ($attendanceStatus) {

                case 'Present':
                    $present++;
                    break;

                case 'Absent':
                    $absent++;
                    break;

                case 'Leave':
                    $leave++;
                    break;

                default:
                    $invalidStudents[] = [
                        'student_id' => $studentId,
                        'student_name' => $studentName,
                        'attendance_status' => $attendanceStatus
                    ];
                    break;
            }
        }

        /*
    |--------------------------------------------------------------------------
    | ATTENDANCE COMPLETENESS
    |--------------------------------------------------------------------------
    */

        $recordedStudents = $present + $absent + $leave;

        $attendanceComplete = (
            $recordedStudents === $totalStudents &&
            empty($missingStudents) &&
            empty($invalidStudents) &&
            empty($duplicateStudents)
        );

        $message = $attendanceComplete
            ? 'Attendance is complete. You can proceed with the checklist.'
            : 'Attendance is incomplete. Please correct the attendance before submitting the checklist.';

        return $this->response->setJSON([

            'status' => true,

            'attendance_complete' => $attendanceComplete,

            'message' => $message,

            'summary' => [
                'total_students' => $totalStudents,
                'present' => $present,
                'absent' => $absent,
                'leave' => $leave,
                'recorded_students' => $recordedStudents,
                'missing_count' => count($missingStudents),
                'invalid_count' => count($invalidStudents),
                'duplicate_count' => count($duplicateStudents)
            ],

            'missing_students' => $missingStudents,

            'invalid_students' => $invalidStudents,

            'duplicate_students' => $duplicateStudents
        ]);
    }

    /*
|--------------------------------------------------------------------------
| GET SAVED CHECKLIST DATES
|--------------------------------------------------------------------------
*/

    public function getChecklistDates()
    {
        $programId = $this->request->getPost('program_id');
        $centerId  = $this->request->getPost('center_id');
        $batchId   = $this->request->getPost('batch_id');

        if (
            empty($programId) ||
            empty($centerId) ||
            empty($batchId)
        ) {
            return $this->response->setJSON([]);
        }

        $dates = $this->db
            ->table('daily_session_checklist')
            ->select('Session_Date')
            ->where('Program_Id', $programId)
            ->where('Center_Id', $centerId)
            ->where('Batch_Id', $batchId)
            ->orderBy('Session_Date', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON($dates);
    }

    /*
|--------------------------------------------------------------------------
| GET SAVED CHECKLIST
|--------------------------------------------------------------------------
*/

    public function getChecklist()
    {
        $programId = $this->request->getPost('program_id');
        $centerId  = $this->request->getPost('center_id');
        $batchId   = $this->request->getPost('batch_id');
        $date      = $this->request->getPost('session_date');

        if (!$programId || !$centerId || !$batchId || !$date) {
            return $this->response
                ->setHeader('X-CSRF-TOKEN', csrf_hash())
                ->setJSON([
                    'status' => false,
                    'message' => 'Program, Center, Batch and Date are required.'
                ]);
        }

        // Find the saved checklist for this exact session.
        $checklist = $this->db->table('daily_session_checklist')
            ->where('Program_Id', $programId)
            ->where('Center_Id', $centerId)
            ->where('Batch_Id', $batchId)
            ->where('Session_Date', $date)
            ->get()
            ->getRowArray();

        // No saved checklist exists for this date.
        if (!$checklist) {
            return $this->response
                ->setHeader('X-CSRF-TOKEN', csrf_hash())
                ->setJSON([
                    'status' => true,
                    'exists' => false,
                    'message' => 'No saved checklist found for this date.'
                ]);
        }

        $checklistId = $checklist['Checklist_Id'];

        // Fetch selected activities.
        $activities = $this->db->table('daily_checklist_activity_rel')
            ->select('Activity_Id')
            ->where('Checklist_Id', $checklistId)
            ->get()
            ->getResultArray();

        // Fetch selected challenges.
        $challenges = $this->db->table('daily_checklist_challenge_rel')
            ->select('Challenge_Id')
            ->where('Checklist_Id', $checklistId)
            ->get()
            ->getResultArray();

        // Fetch previously uploaded gallery photos.
        $photos = $this->db->table('daily_checklist_photo')
            ->select('Photo_Id, File_Name, File_Path, File_Type, File_Size, Sort_Order')
            ->where('Checklist_Id', $checklistId)
            ->orderBy('Sort_Order', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response
            ->setHeader('X-CSRF-TOKEN', csrf_hash())
            ->setJSON([
                'status' => true,
                'exists' => true,
                'checklist' => $checklist,
                'activity_ids' => array_column($activities, 'Activity_Id'),
                'challenge_ids' => array_column($challenges, 'Challenge_Id'),
                'photos' => $photos
            ]);
    }



    /*
    |--------------------------------------------------------------------------
    | SAVE CHECKLIST
    |--------------------------------------------------------------------------
    */

    public function save()
    {
        $db = $this->db;

        // -------------------------------------------------
        // 1. Get submitted values
        // -------------------------------------------------
        $programId = trim((string) $this->request->getPost('program_id'));
        $centerId  = trim((string) $this->request->getPost('center_id'));
        $batchId   = trim((string) $this->request->getPost('batch_id'));
        $sessionDate = trim((string) $this->request->getPost('session_date'));

        $activityIds  = $this->request->getPost('activity_ids') ?? [];
        $challengeIds = $this->request->getPost('challenge_ids') ?? [];

        $otherActivities = trim((string) $this->request->getPost('other_activity_text'));
        $otherChallenges = trim((string) $this->request->getPost('other_challenge_text'));

        // -------------------------------------------------
        // 2. Validate required fields
        // -------------------------------------------------
        if (!$programId || !$centerId || !$batchId || !$sessionDate) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Please select Program, Center, Batch and Session Date.'
            ]);
        }

        $dateObject = \DateTime::createFromFormat('!Y-m-d', $sessionDate);

        if (!$dateObject || $dateObject->format('Y-m-d') !== $sessionDate) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid session date.'
            ]);
        }

        if ($sessionDate > date('Y-m-d')) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Future session dates are not allowed.'
            ]);
        }

        if (!is_array($activityIds) || !is_array($challengeIds)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid activity or challenge selection.'
            ]);
        }

        // -------------------------------------------------
        // 3. Get logged-in teacher from session
        // -------------------------------------------------
        $teacherId = session()->get('User_Id');

        if (!$teacherId) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Your login session has expired. Please log in again.'
            ]);
        }

        $teacher = $db->table('user_m')
            ->select('User_FirstName, User_LastName')
            ->where('User_Id', $teacherId)
            ->where('User_Status', 'Active')
            ->get()
            ->getRowArray();

        if (!$teacher) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Logged-in teacher record was not found or is inactive.'
            ]);
        }

        $teacherName = trim(
            $teacher['User_FirstName'] . ' ' . $teacher['User_LastName']
        );

        // -------------------------------------------------
        // 4. Verify that the batch belongs to the selection
        // -------------------------------------------------
        $batch = $db->table('batch_m')
            ->where('Batch_Id', $batchId)
            ->where('Program_Id', $programId)
            ->where('Center_Id', $centerId)
            ->get()
            ->getRowArray();

        if (!$batch) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid Program, Center or Batch selection.'
            ]);
        }


        // -------------------------------------------------
        // 5. Verify complete attendance using actual program roster
        // -------------------------------------------------

        $students = $this->getActiveStudentRoster(
            $programId,
            $centerId,
            $batchId
        );

        if (empty($students)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'No active students were found in this batch.'
            ]);
        }

        $studentIds = array_column($students, 'Student_Id');

        $attendanceRecords = $db->table('stu_attendance')
            ->select('Student_Id, Attendance_Status')
            ->where('Program_Id', $programId)
            ->where('Center_Id', $centerId)
            ->where('Batch_Id', $batchId)
            ->where('Attendance_Date', $sessionDate)
            ->whereIn('Student_Id', $studentIds)
            ->get()
            ->getResultArray();

        // Group attendance records by Student_Id.
        // This also allows us to detect duplicate attendance records.
        $attendanceMap = [];

        foreach ($attendanceRecords as $record) {
            $studentId = $record['Student_Id'];

            if (!isset($attendanceMap[$studentId])) {
                $attendanceMap[$studentId] = [];
            }

            $attendanceMap[$studentId][] =
                strtolower(trim($record['Attendance_Status']));
        }

        $present = 0;
        $absent  = 0;
        $leave   = 0;

        $missingCount   = 0;
        $duplicateCount = 0;
        $invalidCount   = 0;

        foreach ($studentIds as $studentId) {

            // Attendance not entered.
            if (!isset($attendanceMap[$studentId])) {
                $missingCount++;
                continue;
            }

            // More than one attendance record for this student.
            if (count($attendanceMap[$studentId]) > 1) {
                $duplicateCount++;
                continue;
            }

            $status = $attendanceMap[$studentId][0];

            switch ($status) {

                case 'present':
                    $present++;
                    break;

                case 'absent':
                    $absent++;
                    break;

                case 'leave':
                    $leave++;
                    break;

                default:
                    $invalidCount++;
                    break;
            }
        }

        if (
            $missingCount > 0 ||
            $duplicateCount > 0 ||
            $invalidCount > 0
        ) {
            return $this->response->setJSON([
                'status' => false,
                'message' =>
                'Attendance is incomplete or contains invalid records. ' .
                    'Missing: ' . $missingCount .
                    ', Duplicate: ' . $duplicateCount .
                    ', Invalid: ' . $invalidCount .
                    '. Please correct attendance before submitting the checklist.'
            ]);
        }

        $attendanceTotal = count($studentIds);


        // -------------------------------------------------
        // 6. Validate selected activities
        // -------------------------------------------------
        $activityIds = array_values(array_unique(array_filter(
            array_map('trim', $activityIds)
        )));

        if (!empty($activityIds)) {

            $validActivities = $db->table('daily_checklist_activity_m')
                ->where('Activity_Status', 'Active')
                ->whereIn('Activity_Id', $activityIds)
                ->countAllResults();

            if ($validActivities !== count($activityIds)) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'One or more selected activities are invalid.'
                ]);
            }
        }

        // -------------------------------------------------
        // 7. Validate selected challenges
        // -------------------------------------------------
        $challengeIds = array_values(array_unique(array_filter(
            array_map('trim', $challengeIds)
        )));

        if (!empty($challengeIds)) {

            $validChallenges = $db->table('daily_checklist_challenge_m')
                ->where('Challenge_Status', 'Active')
                ->whereIn('Challenge_Id', $challengeIds)
                ->countAllResults();

            if ($validChallenges !== count($challengeIds)) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'One or more selected challenges are invalid.'
                ]);
            }
        }

        // -------------------------------------------------
        // 8. Check whether Other is selected
        // -------------------------------------------------
        $otherActivitySelected = false;

        if (!empty($activityIds)) {
            $otherActivitySelected = $db->table('daily_checklist_activity_m')
                ->whereIn('Activity_Id', $activityIds)
                ->where('LOWER(Activity_Name)', 'other')
                ->countAllResults() > 0;
        }

        $otherChallengeSelected = false;

        if (!empty($challengeIds)) {
            $otherChallengeSelected = $db->table('daily_checklist_challenge_m')
                ->whereIn('Challenge_Id', $challengeIds)
                ->where('LOWER(Challenge_Name)', 'other')
                ->countAllResults() > 0;
        }

        if ($otherActivitySelected && $otherActivities === '') {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Please specify the other activity.'
            ]);
        }

        if ($otherChallengeSelected && $otherChallenges === '') {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Please specify the other challenge.'
            ]);
        }

        if (!$otherActivitySelected) {
            $otherActivities = null;
        }

        if (!$otherChallengeSelected) {
            $otherChallenges = null;
        }

        // -------------------------------------------------
        // 9. Prepare checklist data
        // -------------------------------------------------
        $now = date('Y-m-d H:i:s');


        $checklistData = [
            'Program_Id'           => $programId,
            'Center_Id'            => $centerId,
            'Batch_Id'             => $batchId,
            'Session_Date'         => $sessionDate,

            'Teacher_User_Id'      => $teacherId,
            'Teacher_Name'         => $teacherName,

            'Attendance_Total'     => $attendanceTotal,
            'Attendance_Present'   => $present,
            'Attendance_Absent'    => $absent,
            'Attendance_Leave'     => $leave,
            'Attendance_Verified_On' => $now,

            'Attendance_Updated'   => $this->request->getPost('Attendance_Updated') ?: null,
            'Nutrition_Provided'   => $this->request->getPost('Nutrition_Provided') ?: null,
            'Nutrition_Details'    => $this->request->getPost('Nutrition_Details') ?: null,

            'Session_Topic'        => $this->request->getPost('Session_Topic') ?: null,
            'Session_Start_Time'   => $this->request->getPost('Session_Start_Time') ?: null,
            'Session_End_Time'     => $this->request->getPost('Session_End_Time') ?: null,
            'Session_Objective'    => $this->request->getPost('Session_Objective') ?: null,
            'Session_Summary'      => $this->request->getPost('Session_Summary') ?: null,

            'Remarks'              => $this->request->getPost('Remarks') ?: null,
            'Observations'         => $this->request->getPost('Observations') ?: null,
            'Other_Help_Required'  => $this->request->getPost('Other_Help_Required') ?: null,

            'Checklist_Status'     => 'Submitted',
            'Rec_Updated_By'       => $teacherId,
            'Rec_Last_Updated_On'  => $now
        ];

        // -------------------------------------------------
        // 10. Insert or update checklist
        // -------------------------------------------------
        $existing = $db->table('daily_session_checklist')
            ->where('Program_Id', $programId)
            ->where('Center_Id', $centerId)
            ->where('Batch_Id', $batchId)
            ->where('Session_Date', $sessionDate)
            ->get()
            ->getRowArray();

        $db->transBegin();

        try {

            if ($existing) {

                $checklistId = $existing['Checklist_Id'];

                $db->table('daily_session_checklist')
                    ->where('Checklist_Id', $checklistId)
                    ->update($checklistData);
            } else {

                $checklistId = 'CHK-' . date('YmdHis') . '-' . random_int(100, 999);

                $checklistData['Checklist_Id'] = $checklistId;
                $checklistData['Rec_Added_By'] = $teacherId;
                $checklistData['Rec_Added_On'] = $now;

                $db->table('daily_session_checklist')
                    ->insert($checklistData);
            }




            // -------------------------------------------------
            // 10A. Validate gallery photos
            // -------------------------------------------------

            $uploadedPhotos = $this->request->getFileMultiple('gallery_photos') ?? [];

            // Ignore empty file inputs.
            $uploadedPhotos = array_values(array_filter(
                $uploadedPhotos,
                static fn($file) => $file->getError() !== UPLOAD_ERR_NO_FILE
            ));

            // Count photos already saved for this checklist.
            $existingPhotoCount = 0;

            if ($existing) {
                $existingPhotoCount = $db->table('daily_checklist_photo')
                    ->where('Checklist_Id', $existing['Checklist_Id'])
                    ->countAllResults();
            }

            // Maximum 6 photos in total.
            if (($existingPhotoCount + count($uploadedPhotos)) > 6) {
                throw new \RuntimeException(
                    'Maximum 6 photos are allowed per checklist. You already have ' .
                        $existingPhotoCount . ' saved photos.'
                );
            }

            // Validate each photo and store its metadata BEFORE moving it.
            $allowedExtensions = ['jpg', 'jpeg', 'png'];
            $allowedMimeTypes = ['image/jpeg', 'image/png'];

            $validatedPhotos = [];

            foreach ($uploadedPhotos as $photo) {

                if (!$photo->isValid()) {
                    throw new \RuntimeException(
                        'Photo upload failed: ' . $photo->getErrorString()
                    );
                }

                if ($photo->getSize() > (2 * 1024 * 1024)) {
                    throw new \RuntimeException(
                        'Each photo must be maximum 2 MB.'
                    );
                }

                $extension = strtolower($photo->getClientExtension());
                $mimeType = $photo->getMimeType();
                $fileSize = $photo->getSize();

                if (
                    !in_array($extension, $allowedExtensions, true) ||
                    !in_array($mimeType, $allowedMimeTypes, true)
                ) {
                    throw new \RuntimeException(
                        'Only JPG, JPEG and PNG photos are allowed.'
                    );
                }

                // Keep metadata before moving the temporary file.
                $validatedPhotos[] = [
                    'file' => $photo,
                    'mime' => $mimeType,
                    'size' => $fileSize
                ];
            }



            // -------------------------------------------------
            // 11. Replace selected activities
            // -------------------------------------------------
            $db->table('daily_checklist_activity_rel')
                ->where('Checklist_Id', $checklistId)
                ->delete();

            foreach ($activityIds as $activityId) {
                $db->table('daily_checklist_activity_rel')->insert([
                    'Checklist_Id' => $checklistId,
                    'Activity_Id'  => $activityId
                ]);
            }

            // -------------------------------------------------
            // 12. Replace selected challenges
            // -------------------------------------------------
            $db->table('daily_checklist_challenge_rel')
                ->where('Checklist_Id', $checklistId)
                ->delete();

            foreach ($challengeIds as $challengeId) {
                $db->table('daily_checklist_challenge_rel')->insert([
                    'Checklist_Id' => $checklistId,
                    'Challenge_Id' => $challengeId
                ]);
            }



            // -------------------------------------------------
            // 13. Save gallery photos
            // -------------------------------------------------

            $uploadPath = FCPATH . 'uploads/daily_checklist/';

            if (!is_dir($uploadPath)) {
                if (!mkdir($uploadPath, 0755, true) && !is_dir($uploadPath)) {
                    throw new \RuntimeException(
                        'Unable to create photo upload directory.'
                    );
                }
            }

            $sortOrder = $existingPhotoCount;
            $movedFiles = [];

            foreach ($validatedPhotos as $photoData) {

                $photo = $photoData['file'];

                $newFileName = $photo->getRandomName();

                // Move photo to public upload folder.
                if (!$photo->move($uploadPath, $newFileName)) {
                    throw new \RuntimeException(
                        'Unable to upload a gallery photo.'
                    );
                }

                $movedFiles[] = $uploadPath . $newFileName;

                $sortOrder++;

                $db->table('daily_checklist_photo')->insert([
                    'Photo_Id'     => 'PHO-' . date('YmdHis') . '-' . random_int(100, 999),
                    'Checklist_Id' => $checklistId,
                    'File_Name'    => $newFileName,
                    'File_Path'    => 'uploads/daily_checklist/' . $newFileName,

                    // Use metadata captured BEFORE moving the file.
                    'File_Type'    => $photoData['mime'],
                    'File_Size'    => $photoData['size'],

                    'Sort_Order'   => $sortOrder,
                    'Rec_Added_By' => $teacherId,
                    'Rec_Added_On' => date('Y-m-d H:i:s')
                ]);
            }



            if (!$db->transStatus()) {
                throw new \RuntimeException('Database save failed.');
            }

            $db->transCommit();



            return $this->response->setJSON([
                'status' => true,
                'message' => 'Daily Session Checklist saved successfully.',
                'checklist_id' => $checklistId
            ]);
        } catch (\Throwable $e) {

            $db->transRollback();

            log_message(
                'error',
                'Daily Checklist Save Error: ' .
                    $e->getMessage() .
                    ' | File: ' . $e->getFile() .
                    ' | Line: ' . $e->getLine()
            );

            return $this->response->setJSON([
                'status' => false,
                'message' => $e->getMessage(),
                'error_line' => $e->getLine()
            ]);
        }
    }


    /*
|--------------------------------------------------------------------------
| DELETE SAVED CHECKLIST PHOTO
|--------------------------------------------------------------------------
*/

    public function deletePhoto()
    {
        $photoId = trim((string) $this->request->getPost('photo_id'));

        if (empty($photoId)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Photo ID is required.'
            ]);
        }

        // Find the photo.
        $photo = $this->db->table('daily_checklist_photo')
            ->where('Photo_Id', $photoId)
            ->get()
            ->getRowArray();

        if (!$photo) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Photo not found.'
            ]);
        }

        // Only allow deletion from the checklist upload directory.
        $relativePath = $photo['File_Path'];

        if (
            strpos($relativePath, 'uploads/daily_checklist/') !== 0 ||
            basename($relativePath) !== $photo['File_Name']
        ) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid photo file path.'
            ]);
        }

        $filePath = FCPATH . $relativePath;

        // Delete database record first.
        $deleted = $this->db->table('daily_checklist_photo')
            ->where('Photo_Id', $photoId)
            ->delete();

        if (!$deleted || $this->db->affectedRows() !== 1) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Unable to remove photo from database.'
            ]);
        }

        // Delete physical file.
        if (is_file($filePath)) {
            if (!unlink($filePath)) {
                log_message('error', 'Unable to delete checklist photo: ' . $filePath);
            }
        }

        return $this->response
            ->setHeader('X-CSRF-TOKEN', csrf_hash())
            ->setJSON([
                'status' => true,
                'message' => 'Photo removed successfully.'
            ]);
    }
}
