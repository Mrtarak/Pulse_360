<?php

namespace App\Controllers\Reports;

use App\Controllers\BaseController;
use App\Models\Reports\AttendanceReportModel;

class AttendanceReports extends BaseController
{
    protected $attendanceReportModel;
    protected $db;

    public function __construct()
    {
        $this->attendanceReportModel = new AttendanceReportModel();
        $this->db = \Config\Database::connect();
    }

    /**
     * Open Program-based Attendance Report.
     */
    public function program()
    {
        $programs = $this->db->table('program_m')
            ->select('Program_Id, Program_Name')
            ->orderBy('Program_Name', 'ASC')
            ->get()
            ->getResultArray();

        return view('reports/attendance/program', [
            'programs' => $programs
        ]);
    }

    /**
     * Fetch Program-based Attendance Report data.
     */
    public function getProgramReport()
    {
        $programId = trim((string) $this->request->getPost('program_id'));
        $fromDate  = trim((string) $this->request->getPost('from_date'));
        $toDate    = trim((string) $this->request->getPost('to_date'));

        // -----------------------------------------
        // Validate date format
        // -----------------------------------------

        if ($fromDate !== '' && !$this->isValidDate($fromDate)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Please select a valid From Date.'
            ]);
        }

        if ($toDate !== '' && !$this->isValidDate($toDate)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Please select a valid To Date.'
            ]);
        }

        // -----------------------------------------
        // Validate date range
        // -----------------------------------------

        if (
            $fromDate !== '' &&
            $toDate !== '' &&
            $fromDate > $toDate
        ) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'From Date cannot be later than To Date.'
            ]);
        }

        // -----------------------------------------
        // Validate selected program
        // -----------------------------------------

        if ($programId !== '') {

            $programExists = $this->db->table('program_m')
                ->where('Program_Id', $programId)
                ->countAllResults();

            if (!$programExists) {
                return $this->response->setJSON([
                    'status'  => false,
                    'message' => 'The selected program is invalid.'
                ]);
            }
        }

        // -----------------------------------------
        // Fetch report data
        // -----------------------------------------

        try {

            $summary = $this->attendanceReportModel
                ->getProgramSummary(
                    $programId ?: null,
                    $fromDate ?: null,
                    $toDate ?: null
                );

            $details = $this->attendanceReportModel
                ->getAttendanceDetails(
                    $programId ?: null,
                    $fromDate ?: null,
                    $toDate ?: null
                );

            $totalStudents = count(
                array_unique(array_column($details, 'Student_Id'))
            );

            // -----------------------------------------
            // Calculate overall totals
            // -----------------------------------------

            $totalPresent = 0;
            $totalAbsent  = 0;
            $totalLeave   = 0;

            foreach ($summary as $row) {

                $totalPresent += (int) $row['Present_Count'];
                $totalAbsent  += (int) $row['Absent_Count'];
                $totalLeave   += (int) $row['Leave_Count'];
            }

            // -----------------------------------------
            // Calculate distinct session dates
            // -----------------------------------------

            $sessionDates = [];

            foreach ($details as $row) {

                if (!empty($row['Attendance_Date'])) {
                    $sessionDates[$row['Attendance_Date']] = true;
                }
            }

            $totalDays = count($sessionDates);

            // -----------------------------------------
            // Calculate attendance percentage
            // -----------------------------------------

            $totalAttendance = $totalPresent
                + $totalAbsent
                + $totalLeave;

            $attendancePercentage = $totalAttendance > 0
                ? round(($totalPresent / $totalAttendance) * 100, 1)
                : 0;

            // -----------------------------------------
            // Return JSON response
            // -----------------------------------------

            return $this->response->setJSON([

                'status' => true,

                'message' => 'Attendance report loaded successfully.',

                'totals' => [
                    'total_days' => $totalDays,
                    'total_students' => $totalStudents,
                    'present' => $totalPresent,
                    'absent' => $totalAbsent,
                    'leave' => $totalLeave,
                    'total_records' => $totalAttendance,
                    'attendance_percentage' => $attendancePercentage
                ],

                'summary' => $summary,

                'details' => $details

            ]);
        } catch (\Throwable $e) {

            log_message(
                'error',
                'Attendance Report Error: ' . $e->getMessage()
            );

            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Unable to generate the attendance report. Please try again.'
                ]);
        }
    }

    /**
     * Strict YYYY-MM-DD date validation.
     */
    private function isValidDate(string $date): bool
    {
        $dateObject = \DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $date
        );

        if (!$dateObject) {
            return false;
        }

        $errors = \DateTimeImmutable::getLastErrors();

        if (
            $errors !== false &&
            (
                $errors['warning_count'] > 0 ||
                $errors['error_count'] > 0
            )
        ) {
            return false;
        }

        return $dateObject->format('Y-m-d') === $date;
    }

    public function center()
    {
        $centers = $this->db->table('center_m')
            ->select('Center_Id, Center_Name')
            ->orderBy('Center_Name', 'ASC')
            ->get()
            ->getResultArray();

        $batches = $this->db->table('batch_m')
            ->select('Batch_Id, Batch_Name')
            ->orderBy('Batch_Name', 'ASC')
            ->get()
            ->getResultArray();

        return view('reports/attendance/center', [
            'centers' => $centers,
            'batches' => $batches
        ]);
    }

    public function getCenterReport()
    {
        $centerId = $this->request->getPost('center_id');
        $batchId  = $this->request->getPost('batch_id');
        $fromDate = $this->request->getPost('from_date');
        $toDate   = $this->request->getPost('to_date');

        // Validate date format
        foreach ([$fromDate, $toDate] as $date) {

            if (!empty($date)) {

                $parsedDate = \DateTime::createFromFormat('!Y-m-d', $date);

                if (!$parsedDate || $parsedDate->format('Y-m-d') !== $date) {
                    return $this->response->setJSON([
                        'status' => false,
                        'message' => 'Invalid date format.'
                    ]);
                }
            }
        }

        // Validate date range
        if (!empty($fromDate) && !empty($toDate) && $fromDate > $toDate) {

            return $this->response->setJSON([
                'status' => false,
                'message' => 'From Date cannot be greater than To Date.'
            ]);
        }

        // Validate center
        if (!empty($centerId)) {

            $centerExists = $this->db->table('center_m')
                ->where('Center_Id', $centerId)
                ->countAllResults();

            if (!$centerExists) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Invalid center selected.'
                ]);
            }
        }

        // Validate batch
        if (!empty($batchId)) {

            $batchExists = $this->db->table('batch_m')
                ->where('Batch_Id', $batchId)
                ->countAllResults();

            if (!$batchExists) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Invalid batch selected.'
                ]);
            }
        }

        // Fetch report data
        $summary = $this->attendanceReportModel->getCenterSummary(
            $centerId,
            $batchId,
            $fromDate,
            $toDate
        );

        $details = $this->attendanceReportModel->getCenterAttendanceDetails(
            $centerId,
            $batchId,
            $fromDate,
            $toDate
        );

        $totalStudents = count(array_unique(array_column($details, 'Student_Id')));

        // Calculate totals
        $present = 0;
        $absent  = 0;
        $leave   = 0;
        $dates   = [];

        foreach ($details as $row) {

            $status = $row['Attendance_Status'];

            if ($status === 'Present') {
                $present++;
            } elseif ($status === 'Absent') {
                $absent++;
            } elseif ($status === 'Leave') {
                $leave++;
            }

            $dates[] = $row['Attendance_Date'];
        }

        $totalRecords = $present + $absent + $leave;

        $totalDays = count(array_unique($dates));

        $attendancePercentage = $totalRecords > 0
            ? round(($present / $totalRecords) * 100, 1)
            : 0;

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Center-wise attendance report fetched successfully.',

            'totals' => [
                'total_days' => $totalDays,
                'total_students' => $totalStudents,
                'present' => $present,
                'absent' => $absent,
                'leave' => $leave,
                'total_records' => $totalRecords,
                'attendance_percentage' => $attendancePercentage
            ],

            'summary' => $summary,
            'details' => $details
        ]);
    }

    public function getCenterBatches()
    {
        $centerId = $this->request->getPost('center_id');

        if (empty($centerId)) {
            return $this->response->setJSON([
                'status'  => false,
                'batches' => []
            ]);
        }

        $batches = $this->db->table('batch_m')
            ->select('Batch_Id, Batch_Name')
            ->where('Center_Id', $centerId)
            ->where('Batch_Status', 'Active')
            ->orderBy('Batch_Name', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'status'  => true,
            'batches' => $batches
        ]);
    }
}
