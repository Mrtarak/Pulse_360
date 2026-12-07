<?= view('includes/header'); ?>
<?= view('includes/navbar'); ?>

<?php
$student = $student ?? [];
$courses = $courses ?? [];

$showValue = static function ($value) {
    return ($value !== null && $value !== '')
        ? esc((string) $value)
        : '<span class="text-muted">Not provided</span>';
};

$formatDate = static function ($date) {
    if (empty($date)) {
        return '<span class="text-muted">Not provided</span>';
    }

    $timestamp = strtotime($date);

    return $timestamp
        ? esc(date('d-m-Y', $timestamp))
        : esc($date);
};

$documentUrl = static function ($fileName) {
    if (empty($fileName)) {
        return null;
    }

    return base_url(
        'uploads/vijetaas/education/' . rawurlencode(basename($fileName))
    );
};
?>

<div class="container-fluid page-body-wrapper">

    <?= view('includes/sidebar'); ?>

    <div class="main-panel">
        <div class="content-wrapper">

            <div class="row">
                <div class="col-lg-12 grid-margin stretch-card">

                    <div class="card">
                        <div class="card-body">

                            <?= view(
                                'includes/breadcrumb',
                                [
                                    'main' => 'Dashboard',
                                    'sub' => 'Education Journey',
                                    'sub_url' => site_url('students/vijetaas/education'),
                                    'child' => 'View Education Details'
                                ]
                            ); ?>

                            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

                                <h4 class="card-title mb-2">
                                    <i class="mdi mdi-school me-2"></i>
                                    Education Journey Details
                                </h4>

                                <a href="<?= site_url(
                                                'students/vijetaas/education/' .
                                                    $student['Vijetaas_Stu_Id']
                                            ) ?>" class="btn btn-primary btn-sm">

                                    <i class="mdi mdi-pencil me-1"></i>
                                    Update Education

                                </a>

                            </div>

                            <!-- STUDENT INFORMATION -->

                            <div class="card border mb-4">

                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0">
                                        <i class="mdi mdi-account-circle me-2"></i>
                                        Student Information
                                    </h5>
                                </div>

                                <div class="card-body">

                                    <div class="row">

                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">Vijetaas Student ID</label>
                                            <p class="mb-0">
                                                <?= $showValue($student['Vijetaas_Stu_Id'] ?? '') ?>
                                            </p>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">Student ID</label>
                                            <p class="mb-0">
                                                <?= $showValue($student['Student_Id'] ?? '') ?>
                                            </p>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">Student Name</label>
                                            <p class="mb-0">
                                                <?= $showValue(trim(
                                                    ($student['First_Name'] ?? '') . ' ' .
                                                        ($student['Last_Name'] ?? '')
                                                )) ?>
                                            </p>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">Phone Number</label>
                                            <p class="mb-0">
                                                <?= $showValue($student['Phone_No'] ?? '') ?>
                                            </p>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">Email</label>
                                            <p class="mb-0">
                                                <?= $showValue($student['Email_Id'] ?? '') ?>
                                            </p>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">Vijetaas Status</label>
                                            <p class="mb-0">

                                                <?php if (($student['Vijeta_Status'] ?? '') === 'Active'): ?>

                                                    <span class="badge badge-success">Active</span>

                                                <?php elseif (($student['Vijeta_Status'] ?? '') === 'Completed'): ?>

                                                    <span class="badge badge-info">Completed</span>

                                                <?php else: ?>

                                                    <span class="badge badge-danger">
                                                        <?= $showValue($student['Vijeta_Status'] ?? 'Inactive') ?>
                                                    </span>

                                                <?php endif; ?>

                                            </p>
                                        </div>

                                    </div>

                                </div>
                            </div>


                            <!-- EDUCATION COURSE DETAILS -->

                            <h5 class="text-primary mb-3">
                                <i class="mdi mdi-book-education me-2"></i>
                                Education Courses and Achievements
                            </h5>

                            <?php if (!empty($courses)): ?>

                                <?php foreach ($courses as $index => $course): ?>

                                    <div class="card border mb-4">

                                        <div class="card-header bg-light">

                                            <div class="d-flex justify-content-between align-items-center flex-wrap">

                                                <h5 class="mb-2">
                                                    Course <?= $index + 1 ?>:
                                                    <?= esc($course['Qualification'] ?? 'Education Course') ?>
                                                </h5>

                                                <?php
                                                $courseStatus = $course['Course_Status'] ?? '';
                                                $courseBadge = 'secondary';

                                                if ($courseStatus === 'Ongoing') {
                                                    $courseBadge = 'primary';
                                                } elseif ($courseStatus === 'Completed') {
                                                    $courseBadge = 'success';
                                                } elseif ($courseStatus === 'Discontinued') {
                                                    $courseBadge = 'danger';
                                                }
                                                ?>

                                                <span class="badge badge-<?= $courseBadge ?>">
                                                    <?= $showValue($courseStatus) ?>
                                                </span>

                                            </div>

                                        </div>

                                        <div class="card-body">

                                            <!-- COURSE INFORMATION -->

                                            <h6 class="text-primary mb-3">
                                                <i class="mdi mdi-information-outline me-1"></i>
                                                Course Information
                                            </h6>

                                            <div class="table-responsive mb-4">

                                                <table class="table table-bordered">

                                                    <tbody>

                                                        <tr>
                                                            <th style="width:35%;">Education Level</th>
                                                            <td><?= $showValue($course['Education_Level'] ?? '') ?></td>
                                                        </tr>

                                                        <tr>
                                                            <th>Qualification</th>
                                                            <td><?= $showValue($course['Qualification'] ?? '') ?></td>
                                                        </tr>

                                                        <tr>
                                                            <th>Specialization / Subject</th>
                                                            <td><?= $showValue($course['Specialization'] ?? '') ?></td>
                                                        </tr>

                                                        <tr>
                                                            <th>Institution / College</th>
                                                            <td><?= $showValue($course['Institution_Name'] ?? '') ?></td>
                                                        </tr>

                                                        <tr>
                                                            <th>University</th>
                                                            <td><?= $showValue($course['University_Name'] ?? '') ?></td>
                                                        </tr>

                                                        <tr>
                                                            <th>Course Type</th>
                                                            <td><?= $showValue($course['Course_Type'] ?? '') ?></td>
                                                        </tr>

                                                        <?php if (($course['Course_Type'] ?? '') === 'Semester'): ?>

                                                            <tr>
                                                                <th>Total Semesters</th>
                                                                <td><?= $showValue($course['Total_Semesters'] ?? '') ?></td>
                                                            </tr>

                                                        <?php elseif (($course['Course_Type'] ?? '') === 'Year'): ?>

                                                            <tr>
                                                                <th>Total Years</th>
                                                                <td><?= $showValue($course['Total_Years'] ?? '') ?></td>
                                                            </tr>

                                                        <?php endif; ?>

                                                        <tr>
                                                            <th>Course Start Date</th>
                                                            <td><?= $formatDate($course['Course_Start_Date'] ?? '') ?></td>
                                                        </tr>

                                                        <tr>
                                                            <th>Expected Completion Date</th>
                                                            <td><?= $formatDate($course['Expected_Completion_Date'] ?? '') ?></td>
                                                        </tr>

                                                        <tr>
                                                            <th>Actual Completion Date</th>
                                                            <td><?= $formatDate($course['Actual_Completion_Date'] ?? '') ?></td>
                                                        </tr>

                                                        <tr>
                                                            <th>Course Remarks</th>
                                                            <td><?= $showValue($course['Remarks'] ?? '') ?></td>
                                                        </tr>

                                                    </tbody>

                                                </table>

                                            </div>


                                            <!-- RESULT / DEGREE ACHIEVEMENTS -->

                                            <h6 class="text-primary mb-3">
                                                <i class="mdi mdi-certificate-outline me-1"></i>
                                                Semester / Year Results and Degree Achievements
                                            </h6>

                                            <?php if (!empty($course['progress'])): ?>

                                                <div class="table-responsive">

                                                    <table class="table table-bordered table-striped">

                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th>#</th>
                                                                <th>Record Type</th>
                                                                <th>Academic Year</th>
                                                                <th>Semester / Year</th>
                                                                <th>Total Marks</th>
                                                                <th>Obtained Marks</th>
                                                                <th>Percentage</th>
                                                                <th>Result</th>
                                                                <th>Result Date</th>
                                                                <th>Document</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>

                                                            <?php foreach ($course['progress'] as $pIndex => $progress): ?>

                                                                <tr>

                                                                    <td><?= $pIndex + 1 ?></td>

                                                                    <td>
                                                                        <strong>
                                                                            <?= $showValue($progress['Record_Type'] ?? '') ?>
                                                                        </strong>
                                                                    </td>

                                                                    <td>
                                                                        <?= $showValue($progress['Academic_Year'] ?? '') ?>
                                                                    </td>

                                                                    <td>
                                                                        <?php if (($progress['Record_Type'] ?? '') === 'Degree'): ?>
                                                                            Degree Completion
                                                                        <?php else: ?>
                                                                            <?= esc(
                                                                                ($progress['Record_Type'] ?? '') . ' ' .
                                                                                    ($progress['Period_Number'] ?? '')
                                                                            ) ?>
                                                                        <?php endif; ?>
                                                                    </td>

                                                                    <td>
                                                                        <?= $progress['Total_Marks'] !== null
                                                                            ? esc((string) $progress['Total_Marks'])
                                                                            : '-' ?>
                                                                    </td>

                                                                    <td>
                                                                        <?= $progress['Obtained_Marks'] !== null
                                                                            ? esc((string) $progress['Obtained_Marks'])
                                                                            : '-' ?>
                                                                    </td>

                                                                    <td>
                                                                        <?= $progress['Percentage'] !== null
                                                                            ? esc(number_format((float) $progress['Percentage'], 2)) . '%'
                                                                            : '-' ?>
                                                                    </td>

                                                                    <td>

                                                                        <?php if (($progress['Result_Status'] ?? '') === 'Pass'): ?>

                                                                            <span class="badge badge-success">Pass</span>

                                                                        <?php elseif (($progress['Result_Status'] ?? '') === 'Fail'): ?>

                                                                            <span class="badge badge-danger">Fail</span>

                                                                        <?php elseif (($progress['Record_Type'] ?? '') === 'Degree'): ?>

                                                                            <span class="badge badge-info">Degree</span>

                                                                        <?php else: ?>

                                                                            <span class="text-muted">Not available</span>

                                                                        <?php endif; ?>

                                                                    </td>

                                                                    <td>
                                                                        <?= $formatDate($progress['Result_Date'] ?? '') ?>
                                                                    </td>

                                                                    <td>

                                                                        <?php
                                                                        $fileUrl = $documentUrl(
                                                                            $progress['Result_Document_URL'] ?? ''
                                                                        );
                                                                        ?>

                                                                        <?php if ($fileUrl): ?>

                                                                            <a href="<?= esc($fileUrl) ?>"
                                                                                target="_blank"
                                                                                class="btn btn-info btn-sm mb-1">

                                                                                <i class="mdi mdi-eye"></i>
                                                                                View

                                                                            </a>

                                                                            <a href="<?= esc($fileUrl) ?>"
                                                                                download
                                                                                class="btn btn-success btn-sm mb-1">

                                                                                <i class="mdi mdi-download"></i>
                                                                                Download

                                                                            </a>

                                                                        <?php else: ?>

                                                                            <span class="text-muted">No document</span>

                                                                        <?php endif; ?>

                                                                    </td>

                                                                </tr>

                                                                <?php if (!empty($progress['Remarks'])): ?>

                                                                    <tr>
                                                                        <td colspan="10">
                                                                            <strong>Remarks:</strong>
                                                                            <?= $showValue($progress['Remarks']) ?>
                                                                        </td>
                                                                    </tr>

                                                                <?php endif; ?>

                                                            <?php endforeach; ?>

                                                        </tbody>

                                                    </table>

                                                </div>

                                            <?php else: ?>

                                                <div class="alert alert-light border">
                                                    No semester/year results or degree achievements have been added for this course.
                                                </div>

                                            <?php endif; ?>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <div class="alert alert-light border text-center">
                                    <i class="mdi mdi-school-outline mdi-36px"></i>
                                    <p class="mb-0 mt-2">
                                        No education courses have been added for this student yet.
                                    </p>
                                </div>

                            <?php endif; ?>


                            <!-- BOTTOM BUTTON -->

                            <div class="mt-4 text-center">

                                <a href="<?= site_url('students/vijetaas/education') ?>"
                                    class="btn btn-secondary btn-sm">

                                    <i class="mdi mdi-arrow-left me-1"></i>
                                    Back to Student List

                                </a>

                                <a href="<?= site_url(
                                                'students/vijetaas/education/' .
                                                    $student['Vijetaas_Stu_Id']
                                            ) ?>"
                                    class="btn btn-primary btn-sm">

                                    <i class="mdi mdi-pencil me-1"></i>
                                    Update Education

                                </a>

                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

<?= view('includes/footer'); ?>