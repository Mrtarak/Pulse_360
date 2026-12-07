<?= view('includes/header'); ?>
<?= view('includes/navbar'); ?>

<?php
$student = $student ?? [];
$courses = $courses ?? [];
$educationLevels = $educationLevels ?? [];

$studentName = trim(
    ($student['First_Name'] ?? '') . ' ' .
        ($student['Last_Name'] ?? '')
);

$studentId = $student['Vijetaas_Stu_Id'] ?? '';

$formatDate = static function ($date) {
    return !empty($date) && $date !== '0000-00-00'
        ? date('d-m-Y', strtotime($date))
        : '-';
};

$e = static function ($value) {
    return esc((string)($value ?? ''));
};
?>

<div class="container-fluid page-body-wrapper">

    <?= view('includes/sidebar'); ?>

    <div class="main-panel">

        <div class="content-wrapper">

            <div class="col-lg-12 grid-margin stretch-card">

                <div class="card">

                    <div class="card-body">

                        <?= view(
                            'includes/breadcrumb',
                            [
                                'main' => 'Dashboard',
                                'sub' => 'Vijetaas Students',
                                'sub_url' => base_url('students/vijetaas'),
                                'sub2' => 'Education Journey',
                                'sub2_url' => base_url('students/vijetaas/education')
                            ]
                        ); ?>

                        <?= view('includes/messages'); ?>

                        <!-- PAGE HEADING -->
                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

                            <div>
                                <h4 class="card-title mb-1">
                                    <i class="mdi mdi-school me-2"></i>
                                    Education Journey
                                </h4>

                                <p class="card-description mb-0">
                                    Manage courses, academic progress and educational achievements.
                                </p>
                            </div>

                            <a href="<?= base_url('students/vijetaas/education'); ?>"
                                class="btn btn-secondary btn-sm">

                                <i class="mdi mdi-arrow-left me-1"></i>
                                Back to Students

                            </a>

                        </div>

                        <!-- STUDENT DETAILS -->
                        <div class="card border mb-4">

                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-account-school me-2"></i>
                                    Student Information
                                </h5>
                            </div>

                            <div class="card-body">

                                <div class="row">

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Student ID</label>
                                        <p class="mb-0"><?= $e($studentId); ?></p>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Student Name</label>
                                        <p class="mb-0"><?= $e($studentName); ?></p>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Phone Number</label>
                                        <p class="mb-0"><?= $e($student['Phone_No'] ?? '-'); ?></p>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Email</label>
                                        <p class="mb-0"><?= $e($student['Email_Id'] ?? '-'); ?></p>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Student Status</label>
                                        <p class="mb-0">
                                            <?= $e($student['Vijeta_Status'] ?? '-'); ?>
                                        </p>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Program</label>
                                        <p class="mb-0">Project Vijetaas</p>
                                    </div>

                                </div>

                            </div>
                        </div>

                        <!-- ENROLMENT EDUCATION SNAPSHOT -->
                        <div class="card border mb-4">

                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-book-open-page-variant me-2"></i>
                                    Education Details at Enrolment
                                </h5>
                            </div>

                            <div class="card-body">

                                <div class="alert alert-info">
                                    These details are the original education information
                                    collected during enrolment. They are displayed for
                                    reference and are not changed by Education Journey.
                                </div>

                                <div class="row">

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Current Education Level</label>
                                        <p class="mb-0"><?= $e($student['Current_Education_Level'] ?? '-'); ?></p>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Current Qualification</label>
                                        <p class="mb-0"><?= $e($student['Current_Qualification'] ?? '-'); ?></p>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Education Status</label>
                                        <p class="mb-0"><?= $e($student['Current_Education_Status'] ?? '-'); ?></p>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Specialization</label>
                                        <p class="mb-0"><?= $e($student['Current_Specialization_Subject'] ?? '-'); ?></p>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Highest Qualification</label>
                                        <p class="mb-0"><?= $e($student['Highest_Qualification'] ?? '-'); ?></p>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Highest Education Level</label>
                                        <p class="mb-0"><?= $e($student['Highest_Education_Level'] ?? '-'); ?></p>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">College / Institution</label>
                                        <p class="mb-0"><?= $e($student['College_Institution_Name'] ?? '-'); ?></p>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">University</label>
                                        <p class="mb-0"><?= $e($student['University_Name'] ?? '-'); ?></p>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold">Course Type at Enrolment</label>
                                        <p class="mb-0"><?= $e($student['Course_Type'] ?? '-'); ?></p>
                                    </div>

                                </div>

                            </div>
                        </div>

                        <!-- ADD NEW COURSE -->
                        <div class="card border mb-4">

                            <div class="card-header d-flex justify-content-between align-items-center">

                                <h5 class="mb-0">
                                    <i class="mdi mdi-book-plus me-2"></i>
                                    Add New Qualification / Course
                                </h5>

                            </div>

                            <div class="card-body">

                                <p class="card-description">
                                    Add a new qualification whenever the student starts
                                    a new course, such as BA, MA, PhD or another qualification.
                                </p>

                                <form
                                    action="<?= site_url('students/vijetaas/education/course/store/' . $studentId); ?>"
                                    method="post">

                                    <?= csrf_field(); ?>

                                    <div class="row">

                                        <div class="col-md-4 mb-3">
                                            <label>Education Level <span class="text-danger">*</span></label>
                                            <select
                                                name="Education_Level_Id"
                                                class="form-control education-level-select"
                                                required>
                                                <option value="">Select Education Level</option>

                                                <?php foreach ($educationLevels as $level): ?>
                                                    <option value="<?= (int)$level['id']; ?>">
                                                        <?= esc($level['name']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label>Qualification <span class="text-danger">*</span></label>
                                            <select
                                                name="Qualification_Id"
                                                class="form-control qualification-select"
                                                required
                                                disabled>
                                                <option value="">Select Education Level First</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label>Specialization</label>
                                            <input
                                                type="text"
                                                name="Specialization"
                                                class="form-control"
                                                placeholder="e.g. History, Mathematics">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label>College / Institution</label>
                                            <input
                                                type="text"
                                                name="Institution_Name"
                                                class="form-control"
                                                placeholder="Enter college or institution">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label>University</label>
                                            <input
                                                type="text"
                                                name="University_Name"
                                                class="form-control"
                                                placeholder="Enter university name">
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label>Course Type <span class="text-danger">*</span></label>
                                            <select
                                                name="Course_Type"
                                                class="form-control course-type"
                                                required>

                                                <option value="">Select Course Type</option>
                                                <option value="Semester">Semester</option>
                                                <option value="Year">Year</option>

                                            </select>
                                        </div>

                                        <div class="col-md-4 mb-3 semester-field">
                                            <label>Total Semesters <span class="text-danger">*</span></label>
                                            <input
                                                type="number"
                                                name="Total_Semesters"
                                                class="form-control"
                                                min="1"
                                                placeholder="e.g. 6">
                                        </div>

                                        <div class="col-md-4 mb-3 year-field" style="display:none;">
                                            <label>Total Years <span class="text-danger">*</span></label>
                                            <input
                                                type="number"
                                                name="Total_Years"
                                                class="form-control"
                                                min="1"
                                                placeholder="e.g. 3">
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label>Course Start Date</label>
                                            <input
                                                type="date"
                                                name="Course_Start_Date"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label>Expected Completion Date</label>
                                            <input
                                                type="date"
                                                name="Expected_Completion_Date"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label>Actual Completion Date</label>
                                            <input
                                                type="date"
                                                name="Actual_Completion_Date"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label>Course Status <span class="text-danger">*</span></label>
                                            <select
                                                name="Course_Status"
                                                class="form-control"
                                                required>

                                                <option value="Ongoing">Ongoing</option>
                                                <option value="Completed">Completed</option>
                                                <option value="Discontinued">Discontinued</option>

                                            </select>
                                        </div>

                                        <div class="col-md-8 mb-3">
                                            <label>Remarks</label>
                                            <input
                                                type="text"
                                                name="Remarks"
                                                class="form-control"
                                                placeholder="Optional remarks">
                                        </div>

                                    </div>

                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="mdi mdi-content-save me-1"></i>
                                        Save Course
                                    </button>

                                </form>

                            </div>
                        </div>

                        <!-- COURSE LIST -->
                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <h4 class="card-title mb-0">
                                <i class="mdi mdi-book-multiple me-2"></i>
                                Academic Journey
                            </h4>

                            <span class="badge badge-primary">
                                Total Courses: <?= count($courses); ?>
                            </span>

                        </div>

                        <?php if (!empty($courses)): ?>

                            <?php foreach ($courses as $course): ?>

                                <?php
                                $courseId = $course['Course_Id'] ?? '';
                                $selectedLevelId = '';

                                foreach ($educationLevels as $level) {
                                    if (
                                        strcasecmp(
                                            trim($level['name'] ?? ''),
                                            trim($course['Education_Level'] ?? '')
                                        ) === 0
                                    ) {
                                        $selectedLevelId = $level['id'];
                                        break;
                                    }
                                }
                                $progressRecords = $course['progress'] ?? [];

                                $courseType = $course['Course_Type'] ?? '';
                                $courseTotal = $courseType === 'Semester'
                                    ? ($course['Total_Semesters'] ?? '')
                                    : ($course['Total_Years'] ?? '');

                                $courseStatus = $course['Course_Status'] ?? 'Ongoing';

                                $statusClass = $courseStatus === 'Completed'
                                    ? 'success'
                                    : ($courseStatus === 'Discontinued' ? 'danger' : 'warning');
                                ?>

                                <div class="card border mb-4">

                                    <div class="card-header">

                                        <div class="d-flex justify-content-between align-items-center flex-wrap">

                                            <div>
                                                <h5 class="mb-1">
                                                    <i class="mdi mdi-book-open-page-variant me-2"></i>
                                                    <?= $e($course['Qualification'] ?? 'Qualification'); ?>

                                                    <?php if (!empty($course['Specialization'])): ?>
                                                        <small class="text-muted">
                                                            - <?= $e($course['Specialization']); ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </h5>

                                                <small class="text-muted">
                                                    <?= $e($course['Education_Level'] ?? ''); ?>
                                                </small>
                                            </div>

                                            <span class="badge badge-<?= $statusClass; ?>">
                                                <?= $e($courseStatus); ?>
                                            </span>

                                        </div>

                                    </div>

                                    <div class="card-body">

                                        <!-- COURSE INFORMATION -->
                                        <div class="row mb-3">

                                            <div class="col-md-4 mb-2">
                                                <label class="font-weight-bold">Institution</label>
                                                <p class="mb-0"><?= $e($course['Institution_Name'] ?? '-'); ?></p>
                                            </div>

                                            <div class="col-md-4 mb-2">
                                                <label class="font-weight-bold">University</label>
                                                <p class="mb-0"><?= $e($course['University_Name'] ?? '-'); ?></p>
                                            </div>

                                            <div class="col-md-4 mb-2">
                                                <label class="font-weight-bold">Course Type</label>
                                                <p class="mb-0"><?= $e($courseType); ?></p>
                                            </div>

                                            <div class="col-md-4 mb-2">
                                                <label class="font-weight-bold">
                                                    <?= $courseType === 'Semester' ? 'Total Semesters' : 'Total Years'; ?>
                                                </label>
                                                <p class="mb-0"><?= $e($courseTotal ?: '-'); ?></p>
                                            </div>

                                            <div class="col-md-4 mb-2">
                                                <label class="font-weight-bold">Start Date</label>
                                                <p class="mb-0"><?= $formatDate($course['Course_Start_Date'] ?? null); ?></p>
                                            </div>

                                            <div class="col-md-4 mb-2">
                                                <label class="font-weight-bold">Expected Completion</label>
                                                <p class="mb-0"><?= $formatDate($course['Expected_Completion_Date'] ?? null); ?></p>
                                            </div>

                                            <div class="col-md-4 mb-2">
                                                <label class="font-weight-bold">Actual Completion</label>
                                                <p class="mb-0"><?= $formatDate($course['Actual_Completion_Date'] ?? null); ?></p>
                                            </div>

                                            <div class="col-md-8 mb-2">
                                                <label class="font-weight-bold">Remarks</label>
                                                <p class="mb-0"><?= $e($course['Remarks'] ?? '-'); ?></p>
                                            </div>

                                        </div>

                                        <hr>

                                        <!-- EDIT COURSE -->
                                        <div class="mb-3">

                                            <button
                                                class="btn btn-warning btn-sm"
                                                type="button"
                                                data-toggle="collapse"
                                                data-target="#editCourse<?= $e($courseId); ?>">

                                                <i class="mdi mdi-pencil me-1"></i>
                                                Edit Course

                                            </button>

                                            <div class="collapse mt-3" id="editCourse<?= $e($courseId); ?>">

                                                <div class="card card-body bg-light">

                                                    <h6 class="font-weight-bold mb-3">
                                                        Update Course Details
                                                    </h6>

                                                    <form
                                                        action="<?= site_url('students/vijetaas/education/course/update/' . $courseId); ?>"
                                                        method="post">

                                                        <?= csrf_field(); ?>

                                                        <div class="row">

                                                            <div class="col-md-4 mb-3">
                                                                <label>Education Level</label>
                                                                <select
                                                                    name="Education_Level_Id"
                                                                    class="form-control education-level-select"
                                                                    required>

                                                                    <option value="">Select Education Level</option>

                                                                    <?php foreach ($educationLevels as $level): ?>
                                                                        <option
                                                                            value="<?= (int)$level['id']; ?>"
                                                                            <?= (string)$selectedLevelId === (string)$level['id'] ? 'selected' : ''; ?>>
                                                                            <?= esc($level['name']); ?>
                                                                        </option>
                                                                    <?php endforeach; ?>

                                                                </select>
                                                            </div>

                                                            <div class="col-md-4 mb-3">
                                                                <label>Qualification</label>
                                                                <select
                                                                    name="Qualification_Id"
                                                                    class="form-control qualification-select"
                                                                    data-selected-qualification="<?= esc($course['Qualification'] ?? ''); ?>"
                                                                    required>

                                                                    <option value="">Loading qualifications...</option>

                                                                </select>
                                                            </div>

                                                            <div class="col-md-4 mb-3">
                                                                <label>Specialization</label>
                                                                <input
                                                                    type="text"
                                                                    name="Specialization"
                                                                    class="form-control"
                                                                    value="<?= $e($course['Specialization'] ?? ''); ?>">
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label>Institution</label>
                                                                <input
                                                                    type="text"
                                                                    name="Institution_Name"
                                                                    class="form-control"
                                                                    value="<?= $e($course['Institution_Name'] ?? ''); ?>">
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label>University</label>
                                                                <input
                                                                    type="text"
                                                                    name="University_Name"
                                                                    class="form-control"
                                                                    value="<?= $e($course['University_Name'] ?? ''); ?>">
                                                            </div>

                                                            <div class="col-md-4 mb-3">
                                                                <label>Course Type</label>
                                                                <select
                                                                    name="Course_Type"
                                                                    class="form-control course-type"
                                                                    required>

                                                                    <option value="Semester" <?= $courseType === 'Semester' ? 'selected' : ''; ?>>
                                                                        Semester
                                                                    </option>

                                                                    <option value="Year" <?= $courseType === 'Year' ? 'selected' : ''; ?>>
                                                                        Year
                                                                    </option>

                                                                </select>
                                                            </div>

                                                            <div class="col-md-4 mb-3 semester-field">
                                                                <label>Total Semesters</label>
                                                                <input
                                                                    type="number"
                                                                    name="Total_Semesters"
                                                                    class="form-control"
                                                                    min="1"
                                                                    value="<?= $e($course['Total_Semesters'] ?? ''); ?>">
                                                            </div>

                                                            <div class="col-md-4 mb-3 year-field" style="display:none;">
                                                                <label>Total Years</label>
                                                                <input
                                                                    type="number"
                                                                    name="Total_Years"
                                                                    class="form-control"
                                                                    min="1"
                                                                    value="<?= $e($course['Total_Years'] ?? ''); ?>">
                                                            </div>

                                                            <div class="col-md-4 mb-3">
                                                                <label>Start Date</label>
                                                                <input
                                                                    type="date"
                                                                    name="Course_Start_Date"
                                                                    class="form-control"
                                                                    value="<?= $e($course['Course_Start_Date'] ?? ''); ?>">
                                                            </div>

                                                            <div class="col-md-4 mb-3">
                                                                <label>Expected Completion Date</label>
                                                                <input
                                                                    type="date"
                                                                    name="Expected_Completion_Date"
                                                                    class="form-control"
                                                                    value="<?= $e($course['Expected_Completion_Date'] ?? ''); ?>">
                                                            </div>

                                                            <div class="col-md-4 mb-3">
                                                                <label>Actual Completion Date</label>
                                                                <input
                                                                    type="date"
                                                                    name="Actual_Completion_Date"
                                                                    class="form-control"
                                                                    value="<?= $e($course['Actual_Completion_Date'] ?? ''); ?>">
                                                            </div>

                                                            <div class="col-md-4 mb-3">
                                                                <label>Course Status</label>
                                                                <select
                                                                    name="Course_Status"
                                                                    class="form-control"
                                                                    required>

                                                                    <?php foreach (['Ongoing', 'Completed', 'Discontinued'] as $status): ?>
                                                                        <option
                                                                            value="<?= $status; ?>"
                                                                            <?= $courseStatus === $status ? 'selected' : ''; ?>>
                                                                            <?= $status; ?>
                                                                        </option>
                                                                    <?php endforeach; ?>

                                                                </select>
                                                            </div>

                                                            <div class="col-md-8 mb-3">
                                                                <label>Remarks</label>
                                                                <input
                                                                    type="text"
                                                                    name="Remarks"
                                                                    class="form-control"
                                                                    value="<?= $e($course['Remarks'] ?? ''); ?>">
                                                            </div>

                                                        </div>

                                                        <button type="submit" class="btn btn-primary btn-sm">
                                                            <i class="mdi mdi-content-save me-1"></i>
                                                            Update Course
                                                        </button>

                                                    </form>

                                                </div>

                                            </div>

                                        </div>

                                        <!-- ADD PROGRESS RECORD -->
                                        <div class="card border mb-4">

                                            <div class="card-header">
                                                <h6 class="mb-0">
                                                    <i class="mdi mdi-file-document-plus-outline me-2"></i>
                                                    Add Academic Result / Degree
                                                </h6>
                                            </div>

                                            <div class="card-body">

                                                <form
                                                    action="<?= site_url('students/vijetaas/education/progress/store/' . $courseId); ?>"
                                                    method="post"
                                                    enctype="multipart/form-data"
                                                    class="progress-form">

                                                    <?= csrf_field(); ?>

                                                    <div class="row">

                                                        <div class="col-md-4 mb-3">
                                                            <label>Record Type <span class="text-danger">*</span></label>

                                                            <select
                                                                name="Record_Type"
                                                                class="form-control record-type"
                                                                required>

                                                                <option value="">
                                                                    Select Record Type
                                                                </option>

                                                                <?php if ($courseType === 'Semester'): ?>
                                                                    <option value="Semester">Semester</option>
                                                                <?php elseif ($courseType === 'Year'): ?>
                                                                    <option value="Year">Year</option>
                                                                <?php endif; ?>

                                                                <option value="Degree">Degree Completion</option>

                                                            </select>
                                                        </div>

                                                        <div class="col-md-4 mb-3 academic-year-field">
                                                            <label>Academic Year</label>
                                                            <input
                                                                type="text"
                                                                name="Academic_Year"
                                                                class="form-control"
                                                                placeholder="e.g. 2025-2026">
                                                        </div>

                                                        <div class="col-md-4 mb-3 period-field">
                                                            <label class="period-label">Semester / Year Number</label>
                                                            <input
                                                                type="number"
                                                                name="Period_Number"
                                                                class="form-control period-number"
                                                                min="1"
                                                                max="<?= (int)$courseTotal; ?>"
                                                                placeholder="Enter number">
                                                        </div>

                                                        <input type="hidden"
                                                            name="Period_Number"
                                                            value="0"
                                                            class="degree-period"
                                                            disabled>

                                                        <div class="col-md-4 mb-3 marks-field">
                                                            <label>Total Marks</label>
                                                            <input
                                                                type="number"
                                                                name="Total_Marks"
                                                                class="form-control total-marks"
                                                                min="0.01"
                                                                step="0.01"
                                                                placeholder="Enter total marks">
                                                        </div>

                                                        <div class="col-md-4 mb-3 marks-field">
                                                            <label>Obtained Marks</label>
                                                            <input
                                                                type="number"
                                                                name="Obtained_Marks"
                                                                class="form-control obtained-marks"
                                                                min="0"
                                                                step="0.01"
                                                                placeholder="Enter obtained marks">
                                                        </div>

                                                        <div class="col-md-4 mb-3 marks-field">
                                                            <label>Percentage</label>
                                                            <input
                                                                type="text"
                                                                class="form-control percentage-display"
                                                                placeholder="Automatically calculated"
                                                                readonly>
                                                        </div>

                                                        <div class="col-md-4 mb-3 result-status-field">
                                                            <label>Result Status</label>
                                                            <select
                                                                name="Result_Status"
                                                                class="form-control">

                                                                <option value="">Select Result</option>
                                                                <option value="Pass">Pass</option>
                                                                <option value="Fail">Fail</option>

                                                            </select>
                                                        </div>

                                                        <div class="col-md-4 mb-3">
                                                            <label>Result Date</label>
                                                            <input
                                                                type="date"
                                                                name="Result_Date"
                                                                class="form-control">
                                                        </div>

                                                        <div class="col-md-8 mb-3">
                                                            <label>
                                                                Result Document / Degree Certificate
                                                                <span class="text-danger">*</span>
                                                            </label>

                                                            <input
                                                                type="file"
                                                                name="Result_Document"
                                                                class="form-control"
                                                                accept=".pdf,.jpg,.jpeg,.png"
                                                                required>

                                                            <small class="text-muted">
                                                                Accepted formats: PDF, JPG, JPEG, PNG. Maximum size: 5 MB.
                                                            </small>
                                                        </div>

                                                        <div class="col-md-12 mb-3">
                                                            <label>Remarks</label>
                                                            <textarea
                                                                name="Remarks"
                                                                class="form-control"
                                                                rows="2"
                                                                placeholder="Optional remarks"></textarea>
                                                        </div>

                                                    </div>

                                                    <button type="submit" class="btn btn-primary btn-sm">
                                                        <i class="mdi mdi-content-save me-1"></i>
                                                        Save Academic Record
                                                    </button>

                                                </form>

                                            </div>
                                        </div>

                                        <!-- PROGRESS TABLE -->
                                        <h6 class="font-weight-bold mb-3">
                                            <i class="mdi mdi-clipboard-list me-2"></i>
                                            Academic Progress Records
                                        </h6>

                                        <div class="table-responsive">

                                            <table class="table table-bordered table-striped">

                                                <thead>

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
                                                        <th>Action</th>
                                                    </tr>

                                                </thead>

                                                <tbody>

                                                    <?php if (!empty($progressRecords)): ?>

                                                        <?php foreach ($progressRecords as $pIndex => $record): ?>

                                                            <?php
                                                            $progressId = $record['Progress_Id'] ?? '';
                                                            $recordType = $record['Record_Type'] ?? '';
                                                            $isDegree = $recordType === 'Degree';
                                                            ?>

                                                            <tr>

                                                                <td><?= $pIndex + 1; ?></td>

                                                                <td>
                                                                    <?php if ($isDegree): ?>
                                                                        <span class="badge badge-info">Degree</span>
                                                                    <?php else: ?>
                                                                        <?= $e($recordType); ?>
                                                                    <?php endif; ?>
                                                                </td>

                                                                <td><?= $e($record['Academic_Year'] ?? '-'); ?></td>

                                                                <td>
                                                                    <?= $isDegree
                                                                        ? 'Degree Completion'
                                                                        : $e($record['Period_Number'] ?? '-'); ?>
                                                                </td>

                                                                <td><?= $isDegree && empty($record['Total_Marks'])
                                                                        ? '-'
                                                                        : $e($record['Total_Marks'] ?? '-'); ?></td>

                                                                <td><?= $isDegree && empty($record['Obtained_Marks'])
                                                                        ? '-'
                                                                        : $e($record['Obtained_Marks'] ?? '-'); ?></td>

                                                                <td>
                                                                    <?= isset($record['Percentage']) && $record['Percentage'] !== null
                                                                        ? number_format((float)$record['Percentage'], 2) . '%'
                                                                        : '-'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php if (!empty($record['Result_Status'])): ?>

                                                                        <span class="badge badge-<?= $record['Result_Status'] === 'Pass' ? 'success' : 'danger'; ?>">
                                                                            <?= $e($record['Result_Status']); ?>
                                                                        </span>

                                                                    <?php else: ?>
                                                                        -
                                                                    <?php endif; ?>
                                                                </td>

                                                                <td><?= $formatDate($record['Result_Date'] ?? null); ?></td>

                                                                <td>
                                                                    <?php if (!empty($record['Result_Document_URL'])): ?>

                                                                        <a
                                                                            href="<?= site_url('students/vijetaas/education/document/' . $progressId); ?>"
                                                                            class="btn btn-info btn-sm"
                                                                            target="_blank">

                                                                            <i class="mdi mdi-file-download"></i>
                                                                            View

                                                                        </a>

                                                                    <?php else: ?>

                                                                        -

                                                                    <?php endif; ?>
                                                                </td>

                                                                <td>

                                                                    <button
                                                                        type="button"
                                                                        class="btn btn-warning btn-sm"
                                                                        data-toggle="collapse"
                                                                        data-target="#editProgress<?= $e($progressId); ?>"
                                                                        title="Edit Result">

                                                                        <i class="mdi mdi-pencil"></i>

                                                                    </button>

                                                                </td>

                                                            </tr>

                                                            <!-- EDIT PROGRESS FORM -->
                                                            <tr class="collapse" id="editProgress<?= $e($progressId); ?>">

                                                                <td colspan="11">

                                                                    <div class="card card-body bg-light">

                                                                        <h6 class="font-weight-bold mb-3">
                                                                            Edit <?= $e($recordType); ?> Record
                                                                        </h6>

                                                                        <form
                                                                            action="<?= site_url('students/vijetaas/education/progress/update/' . $progressId); ?>"
                                                                            method="post"
                                                                            enctype="multipart/form-data"
                                                                            class="progress-form">

                                                                            <?= csrf_field(); ?>

                                                                            <div class="row">

                                                                                <div class="col-md-4 mb-3">
                                                                                    <label>Record Type</label>
                                                                                    <input
                                                                                        type="text"
                                                                                        class="form-control"
                                                                                        value="<?= $e($recordType); ?>"
                                                                                        readonly>
                                                                                    <input
                                                                                        type="hidden"
                                                                                        name="Record_Type"
                                                                                        value="<?= $e($recordType); ?>">
                                                                                </div>

                                                                                <div class="col-md-4 mb-3 academic-year-field"
                                                                                    <?= $isDegree ? 'style="display:none;"' : ''; ?>>

                                                                                    <label>Academic Year</label>

                                                                                    <input
                                                                                        type="text"
                                                                                        name="Academic_Year"
                                                                                        class="form-control"
                                                                                        value="<?= $e($record['Academic_Year'] ?? ''); ?>">

                                                                                </div>

                                                                                <div class="col-md-4 mb-3 period-field"
                                                                                    <?= $isDegree ? 'style="display:none;"' : ''; ?>>

                                                                                    <label>Semester / Year Number</label>

                                                                                    <input
                                                                                        type="number"
                                                                                        name="Period_Number"
                                                                                        class="form-control"
                                                                                        min="1"
                                                                                        max="<?= (int)$courseTotal; ?>"
                                                                                        value="<?= $e($record['Period_Number'] ?? ''); ?>">

                                                                                </div>

                                                                                <?php if ($isDegree): ?>
                                                                                    <input type="hidden" name="Period_Number" value="0">
                                                                                <?php endif; ?>

                                                                                <div class="col-md-4 mb-3 marks-field">
                                                                                    <label>Total Marks</label>
                                                                                    <input
                                                                                        type="number"
                                                                                        name="Total_Marks"
                                                                                        class="form-control total-marks"
                                                                                        min="0.01"
                                                                                        step="0.01"
                                                                                        value="<?= $e($record['Total_Marks'] ?? ''); ?>">
                                                                                </div>

                                                                                <div class="col-md-4 mb-3 marks-field">
                                                                                    <label>Obtained Marks</label>
                                                                                    <input
                                                                                        type="number"
                                                                                        name="Obtained_Marks"
                                                                                        class="form-control obtained-marks"
                                                                                        min="0"
                                                                                        step="0.01"
                                                                                        value="<?= $e($record['Obtained_Marks'] ?? ''); ?>">
                                                                                </div>

                                                                                <div class="col-md-4 mb-3 marks-field">
                                                                                    <label>Percentage</label>
                                                                                    <input
                                                                                        type="text"
                                                                                        class="form-control percentage-display"
                                                                                        value="<?= isset($record['Percentage']) && $record['Percentage'] !== null
                                                                                                    ? number_format((float)$record['Percentage'], 2) . '%'
                                                                                                    : ''; ?>"
                                                                                        readonly>
                                                                                </div>

                                                                                <div class="col-md-4 mb-3 result-status-field"
                                                                                    <?= $isDegree ? 'style="display:none;"' : ''; ?>>

                                                                                    <label>Result Status</label>

                                                                                    <select name="Result_Status" class="form-control">

                                                                                        <option value="">Select Result</option>

                                                                                        <option value="Pass"
                                                                                            <?= ($record['Result_Status'] ?? '') === 'Pass' ? 'selected' : ''; ?>>
                                                                                            Pass
                                                                                        </option>

                                                                                        <option value="Fail"
                                                                                            <?= ($record['Result_Status'] ?? '') === 'Fail' ? 'selected' : ''; ?>>
                                                                                            Fail
                                                                                        </option>

                                                                                    </select>

                                                                                </div>

                                                                                <div class="col-md-4 mb-3">
                                                                                    <label>Result Date</label>
                                                                                    <input
                                                                                        type="date"
                                                                                        name="Result_Date"
                                                                                        class="form-control"
                                                                                        value="<?= $e($record['Result_Date'] ?? ''); ?>">
                                                                                </div>

                                                                                <div class="col-md-8 mb-3">
                                                                                    <label>Replace Document (Optional)</label>
                                                                                    <input
                                                                                        type="file"
                                                                                        name="Result_Document"
                                                                                        class="form-control"
                                                                                        accept=".pdf,.jpg,.jpeg,.png">

                                                                                    <small class="text-muted">
                                                                                        Leave blank to keep the existing document.
                                                                                    </small>

                                                                                    <?php if (!empty($record['Result_Document_URL'])): ?>
                                                                                        <div class="mt-2">
                                                                                            <a
                                                                                                href="<?= site_url('students/vijetaas/education/document/' . $progressId); ?>"
                                                                                                target="_blank">
                                                                                                View current document
                                                                                            </a>
                                                                                        </div>
                                                                                    <?php endif; ?>
                                                                                </div>

                                                                                <div class="col-md-12 mb-3">
                                                                                    <label>Remarks</label>
                                                                                    <textarea
                                                                                        name="Remarks"
                                                                                        class="form-control"
                                                                                        rows="2"><?= $e($record['Remarks'] ?? ''); ?></textarea>
                                                                                </div>

                                                                            </div>

                                                                            <button type="submit" class="btn btn-primary btn-sm">
                                                                                <i class="mdi mdi-content-save me-1"></i>
                                                                                Update Record
                                                                            </button>

                                                                        </form>

                                                                    </div>

                                                                </td>

                                                            </tr>

                                                        <?php endforeach; ?>

                                                    <?php else: ?>

                                                        <tr>
                                                            <td colspan="11" class="text-center text-muted">
                                                                No academic records have been added for this course yet.
                                                            </td>
                                                        </tr>

                                                    <?php endif; ?>

                                                </tbody>

                                            </table>

                                        </div>

                                    </div>
                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <div class="card border">

                                <div class="card-body text-center py-5">

                                    <i class="mdi mdi-book-open-page-variant text-muted"
                                        style="font-size:45px;"></i>

                                    <h5 class="mt-3">
                                        No Course Records Available
                                    </h5>

                                    <p class="text-muted mb-0">
                                        Add the student's first qualification using the form above.
                                    </p>

                                </div>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?= view('includes/footer'); ?>


<script>
    $(document).ready(function() {

        /*
         * Education Level -> Qualification dependent dropdown.
         */
        var qualificationUrl =
            "<?= site_url('students/vijetaas/education/qualifications/'); ?>";

        function loadQualifications(levelSelect, selectedQualification = '') {

            var form = $(levelSelect).closest('form');
            var qualificationSelect = form.find('.qualification-select');
            var levelId = $(levelSelect).val();

            qualificationSelect.empty();

            if (!levelId) {
                qualificationSelect
                    .append('<option value="">Select Education Level First</option>')
                    .prop('disabled', true);

                return;
            }

            qualificationSelect
                .append('<option value="">Loading qualifications...</option>')
                .prop('disabled', true);

            $.ajax({
                url: qualificationUrl + encodeURIComponent(levelId),
                type: 'GET',
                dataType: 'json',

                success: function(response) {

                    qualificationSelect.empty();

                    qualificationSelect.append(
                        '<option value="">Select Qualification</option>'
                    );

                    if (Array.isArray(response) && response.length > 0) {

                        $.each(response, function(index, qualification) {

                            var option = $('<option>', {
                                value: qualification.id,
                                text: qualification.name
                            });

                            if (
                                selectedQualification &&
                                selectedQualification.trim().toLowerCase() ===
                                String(qualification.name).trim().toLowerCase()
                            ) {
                                option.prop('selected', true);
                            }

                            qualificationSelect.append(option);
                        });

                        qualificationSelect.prop('disabled', false);

                    } else {

                        qualificationSelect
                            .empty()
                            .append('<option value="">No qualifications available</option>')
                            .prop('disabled', true);

                    }
                },

                error: function() {

                    qualificationSelect
                        .empty()
                        .append('<option value="">Unable to load qualifications</option>')
                        .prop('disabled', true);

                    alert('Unable to load qualifications. Please try again.');
                }
            });
        }

        /* Load qualifications when the Education Level changes. */
        $(document).on('change', '.education-level-select', function() {
            loadQualifications(this);
        });

        /* Load saved qualifications in Edit Course forms when the page opens. */
        $('.education-level-select').each(function() {

            var selectedQualification = $(this)
                .closest('form')
                .find('.qualification-select')
                .data('selected-qualification') || '';

            loadQualifications(this, selectedQualification);
        });

        /*
         * Show semester or year count based on course type.
         */
        function updateCourseTypeFields(select, clearInactive = false) {

            var form = $(select).closest('form');
            var value = $(select).val();

            form.find('.semester-field').toggle(value === 'Semester');
            form.find('.year-field').toggle(value === 'Year');

            form.find('[name="Total_Semesters"]').prop('required', value === 'Semester');
            form.find('[name="Total_Years"]').prop('required', value === 'Year');

            if (clearInactive) {

                if (value !== 'Semester') {
                    form.find('[name="Total_Semesters"]').val('');
                }

                if (value !== 'Year') {
                    form.find('[name="Total_Years"]').val('');
                }
            }
        }

        $('.course-type').each(function() {
            updateCourseTypeFields(this, false);
        });

        $(document).on('change', '.course-type', function() {
            updateCourseTypeFields(this, true);
        });


        /*
         * Show relevant fields for Semester, Year or Degree.
         */
        function updateRecordTypeFields(select) {

            var form = $(select).closest('form');
            var value = $(select).val();
            var isDegree = value === 'Degree';

            form.find('.academic-year-field').toggle(!isDegree);
            form.find('.period-field').toggle(!isDegree);
            form.find('.marks-field').toggle(true);
            form.find('.result-status-field').toggle(!isDegree);

            form.find('.period-number').prop('required', !isDegree);
            form.find('.degree-period').prop('disabled', !isDegree);

            form.find('.total-marks').prop('required', !isDegree);
            form.find('.obtained-marks').prop('required', !isDegree);

            form.find('[name="Result_Status"]').prop('required', !isDegree);

            if (isDegree) {
                form.find('.period-number').val('');
                form.find('[name="Result_Status"]').val('');
            }
        }

        $('.record-type').each(function() {
            updateRecordTypeFields(this);
        });

        $(document).on('change', '.record-type', function() {
            updateRecordTypeFields(this);
        });


        /*
         * Automatically calculate percentage.
         * Percentage is calculated as:
         * (Obtained Marks / Total Marks) * 100
         */
        function calculatePercentage(form) {

            var total = parseFloat(form.find('.total-marks').val());
            var obtained = parseFloat(form.find('.obtained-marks').val());

            var percentageField = form.find('.percentage-display');

            if (
                !isNaN(total) &&
                !isNaN(obtained) &&
                total > 0 &&
                obtained >= 0 &&
                obtained <= total
            ) {

                var percentage = (obtained / total) * 100;

                percentageField.val(percentage.toFixed(2) + '%');

            } else {

                percentageField.val('');

            }
        }

        $(document).on('input', '.total-marks, .obtained-marks', function() {

            calculatePercentage($(this).closest('form'));

        });

        $('.progress-form').each(function() {
            calculatePercentage($(this));
        });


        /*
         * Validate marks before submitting.
         */
        $(document).on('submit', '.progress-form', function(event) {

            var form = $(this);

            var recordType = form.find('[name="Record_Type"]').val();

            if (recordType !== 'Degree') {

                var total = parseFloat(form.find('.total-marks').val());
                var obtained = parseFloat(form.find('.obtained-marks').val());

                if (
                    isNaN(total) ||
                    isNaN(obtained) ||
                    total <= 0 ||
                    obtained < 0 ||
                    obtained > total
                ) {

                    event.preventDefault();

                    alert('Please enter valid marks. Obtained marks cannot exceed total marks.');

                    return false;
                }

            }

        });

    });
</script>