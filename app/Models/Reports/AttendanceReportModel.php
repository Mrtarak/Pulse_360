<?php

namespace App\Models\Reports;

use CodeIgniter\Model;

class AttendanceReportModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'stu_attendance';
    protected $primaryKey = 'Stu_Attendance_Id';
    protected $returnType = 'array';
    protected $allowedFields = [];
    protected $useTimestamps = false;

    /**
     * Program-wise attendance summary.
     */
    public function getProgramSummary(
        ?string $programId = null,
        ?string $fromDate = null,
        ?string $toDate = null
    ): array {

        $builder = $this->db->table('stu_attendance sa')
            ->select("
                p.Program_Id,
                p.Program_Name,

                COUNT(DISTINCT sa.Attendance_Date) AS Total_Days,

                COUNT(DISTINCT sa.Student_Id) AS Total_Students,

                SUM(
                    CASE
                        WHEN sa.Attendance_Status = 'Present'
                        THEN 1 ELSE 0
                    END
                ) AS Present_Count,

                SUM(
                    CASE
                        WHEN sa.Attendance_Status = 'Absent'
                        THEN 1 ELSE 0
                    END
                ) AS Absent_Count,

                SUM(
                    CASE
                        WHEN sa.Attendance_Status = 'Leave'
                        THEN 1 ELSE 0
                    END
                ) AS Leave_Count,

                SUM(
                    CASE
                        WHEN sa.Attendance_Status IN ('Present', 'Absent', 'Leave')
                        THEN 1 ELSE 0
                    END
                ) AS Total_Records,

                ROUND(
                    (
                        SUM(
                            CASE
                                WHEN sa.Attendance_Status = 'Present'
                                THEN 1 ELSE 0
                            END
                        )
                        /
                        NULLIF(
                            SUM(
                                CASE
                                    WHEN sa.Attendance_Status IN ('Present', 'Absent', 'Leave')
                                    THEN 1 ELSE 0
                                END
                            ),
                            0
                        )
                    ) * 100,
                    1
                ) AS Attendance_Percentage
            ")
            ->join(
                'program_m p',
                'p.Program_Id = sa.Program_Id',
                'inner'
            );

        if (!empty($programId)) {
            $builder->where('sa.Program_Id', $programId);
        }

        if (!empty($fromDate)) {
            $builder->where('sa.Attendance_Date >=', $fromDate);
        }

        if (!empty($toDate)) {
            $builder->where('sa.Attendance_Date <=', $toDate);
        }

        return $builder
            ->groupBy([
                'p.Program_Id',
                'p.Program_Name'
            ])
            ->orderBy('p.Program_Name', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Detailed student attendance records.
     */
    public function getAttendanceDetails(
        ?string $programId = null,
        ?string $fromDate = null,
        ?string $toDate = null
    ): array {

        $builder = $this->db->table('stu_attendance sa')
            ->select("
                sa.Stu_Attendance_Id,
                sa.Attendance_Date,
                sa.Student_Id,

                s.First_Name,
                s.Last_Name,

                sa.Program_Id,
                p.Program_Name,

                sa.Center_Id,
                c.Center_Name,

                sa.Batch_Id,
                b.Batch_Name,

                sa.Attendance_Status,
                sa.Remarks
            ")
            ->join(
                'student s',
                's.Student_Id = sa.Student_Id',
                'left'
            )
            ->join(
                'program_m p',
                'p.Program_Id = sa.Program_Id',
                'left'
            )
            ->join(
                'center_m c',
                'c.Center_Id = sa.Center_Id',
                'left'
            )
            ->join(
                'batch_m b',
                'b.Batch_Id = sa.Batch_Id',
                'left'
            );

        if (!empty($programId)) {
            $builder->where('sa.Program_Id', $programId);
        }

        if (!empty($fromDate)) {
            $builder->where('sa.Attendance_Date >=', $fromDate);
        }

        if (!empty($toDate)) {
            $builder->where('sa.Attendance_Date <=', $toDate);
        }

        return $builder
            ->orderBy('sa.Attendance_Date', 'DESC')
            ->orderBy('s.First_Name', 'ASC')
            ->get()
            ->getResultArray();
    }


    public function getCenterSummary(
        ?string $centerId = null,
        ?string $batchId = null,
        ?string $fromDate = null,
        ?string $toDate = null
    ): array {

        $builder = $this->db->table('stu_attendance sa')
            ->select("
            c.Center_Id,
            c.Center_Name,

            COUNT(DISTINCT sa.Attendance_Date) AS Total_Days,

            COUNT(DISTINCT sa.Student_Id) AS Total_Students,

            SUM(CASE
                WHEN sa.Attendance_Status = 'Present'
                THEN 1 ELSE 0
            END) AS Present_Count,

            SUM(CASE
                WHEN sa.Attendance_Status = 'Absent'
                THEN 1 ELSE 0
            END) AS Absent_Count,

            SUM(CASE
                WHEN sa.Attendance_Status = 'Leave'
                THEN 1 ELSE 0
            END) AS Leave_Count,

            ROUND(
                SUM(CASE
                    WHEN sa.Attendance_Status = 'Present'
                    THEN 1 ELSE 0
                END)
                /
                NULLIF(
                    SUM(CASE
                        WHEN sa.Attendance_Status IN ('Present', 'Absent', 'Leave')
                        THEN 1 ELSE 0
                    END),
                    0
                ) * 100,
                1
            ) AS Attendance_Percentage
        ")
            ->join('center_m c', 'c.Center_Id = sa.Center_Id', 'inner');

        if (!empty($centerId)) {
            $builder->where('sa.Center_Id', $centerId);
        }

        if (!empty($batchId)) {
            $builder->where('sa.Batch_Id', $batchId);
        }

        if (!empty($fromDate)) {
            $builder->where('sa.Attendance_Date >=', $fromDate);
        }

        if (!empty($toDate)) {
            $builder->where('sa.Attendance_Date <=', $toDate);
        }

        return $builder
            ->groupBy(['c.Center_Id', 'c.Center_Name'])
            ->orderBy('c.Center_Name', 'ASC')
            ->get()
            ->getResultArray();
    }


    public function getCenterAttendanceDetails(
        ?string $centerId = null,
        ?string $batchId = null,
        ?string $fromDate = null,
        ?string $toDate = null
    ): array {

        $builder = $this->db->table('stu_attendance sa')
            ->select("
            sa.Stu_Attendance_Id,
            sa.Attendance_Date,
            sa.Student_Id,

            s.First_Name,
            s.Last_Name,

            sa.Program_Id,
            p.Program_Name,

            sa.Center_Id,
            c.Center_Name,

            sa.Batch_Id,
            b.Batch_Name,

            sa.Attendance_Status,
            sa.Remarks
        ")
            ->join('student s', 's.Student_Id = sa.Student_Id', 'left')
            ->join('program_m p', 'p.Program_Id = sa.Program_Id', 'left')
            ->join('center_m c', 'c.Center_Id = sa.Center_Id', 'left')
            ->join('batch_m b', 'b.Batch_Id = sa.Batch_Id', 'left');

        if (!empty($centerId)) {
            $builder->where('sa.Center_Id', $centerId);
        }

        if (!empty($batchId)) {
            $builder->where('sa.Batch_Id', $batchId);
        }

        if (!empty($fromDate)) {
            $builder->where('sa.Attendance_Date >=', $fromDate);
        }

        if (!empty($toDate)) {
            $builder->where('sa.Attendance_Date <=', $toDate);
        }

        return $builder
            ->orderBy('sa.Attendance_Date', 'DESC')
            ->orderBy('s.First_Name', 'ASC')
            ->get()
            ->getResultArray();
    }
}
