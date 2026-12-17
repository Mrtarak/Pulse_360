<?= view('includes/header'); ?>
<?= view('includes/navbar'); ?>

<?php
// ==========================================
// PREPARE DYNAMIC FILTER OPTIONS
// ==========================================

$genders = [];
$centers = [];
$batches = [];

foreach ($students ?? [] as $student) {

    if (!empty($student['Gender'])) {
        $genders[] = trim($student['Gender']);
    }

    if (!empty($student['Center_Name'])) {
        $centers[] = trim($student['Center_Name']);
    }

    if (!empty($student['Batch_Name'])) {
        $batches[] = trim($student['Batch_Name']);
    }
}

$genders = array_unique($genders);
$centers = array_unique($centers);
$batches = array_unique($batches);

sort($genders);
sort($centers);
sort($batches);
?>

<style>
    /* =====================================
       FILTER CARD - SINGLE ROW
    ===================================== */

    .student-filter-grid {
        display: grid;
        grid-template-columns: minmax(190px, 2fr) repeat(3, minmax(110px, 1fr)) minmax(110px, 1fr) minmax(85px, 0.8fr);
        gap: 10px;
        align-items: end;
    }

    .student-filter-grid .form-group {
        min-width: 0;
        margin-bottom: 0;
    }

    .student-filter-grid .form-label {
        font-size: 12px;
        margin-bottom: 6px;
        white-space: nowrap;
    }

    .student-filter-grid .form-control,
    .student-filter-grid .form-select {
        width: 100%;
        min-width: 0;
        height: 38px;
        font-size: 12px;
        padding: 6px 8px;
    }

    .student-filter-grid .reset-filter-btn {
        height: 38px;
        white-space: nowrap;
        width: 100%;
    }

    /* Smaller desktop and tablets */
    @media (max-width: 1100px) {
        .student-filter-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    /* Mobile */
    @media (max-width: 576px) {
        .student-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .student-filter-grid .search-filter {
            grid-column: span 2;
        }
    }
</style>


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
                                'main'    => 'Dashboard',
                                'sub'     => 'School Sahyog Students',
                                'sub_url' => base_url('students/school_sahyog')
                            ]
                        ); ?>


                        <!-- =====================================
                             PAGE HEADER
                        ====================================== -->

                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

                            <div>

                                <h4 class="card-title mb-1">

                                    <i class="mdi mdi-school-outline menu-icon me-2"></i>

                                    School Sahyog Students

                                </h4>

                                <p class="text-muted mb-0">
                                    Manage School Sahyog Students
                                </p>

                            </div>

                            <a href="<?= base_url('students/school_sahyog/add') ?>"
                                class="btn btn-primary btn-sm mt-2 mt-md-0">

                                <i class="mdi mdi-plus-circle-outline me-1"></i>

                                Add New Student

                            </a>

                        </div>


                        <?= view('includes/messages'); ?>


                        <!-- =====================================
                             FILTER SECTION
                        ====================================== -->

                        <div class="card mb-4">

                            <div class="card-body">

                                <div class="student-filter-grid">

                                    <!-- SEARCH -->
                                    <div class="form-group search-filter">

                                        <label class="form-label fw-bold">

                                            <i class="mdi mdi-magnify"></i>
                                            Search Student

                                        </label>

                                        <input
                                            type="text"
                                            id="studentSearch"
                                            class="form-control"
                                            placeholder="Search ID, name, phone...">

                                    </div>


                                    <!-- GENDER -->
                                    <div class="form-group">

                                        <label class="form-label fw-bold">

                                            <i class="mdi mdi-account"></i>
                                            Gender

                                        </label>

                                        <select id="genderFilter" class="form-select">

                                            <option value="">All Gender</option>

                                            <?php foreach ($genders as $gender): ?>

                                                <option value="<?= esc($gender) ?>">
                                                    <?= esc($gender) ?>
                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                    </div>


                                    <!-- CENTER -->
                                    <div class="form-group">

                                        <label class="form-label fw-bold">

                                            <i class="mdi mdi-map-marker"></i>
                                            Center

                                        </label>

                                        <select id="centerFilter" class="form-select">

                                            <option value="">All Centers</option>

                                            <?php foreach ($centers as $center): ?>

                                                <option value="<?= esc($center) ?>">
                                                    <?= esc($center) ?>
                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                    </div>


                                    <!-- BATCH -->
                                    <div class="form-group">

                                        <label class="form-label fw-bold">

                                            <i class="mdi mdi-account-group"></i>
                                            Batch

                                        </label>

                                        <select id="batchFilter" class="form-select">

                                            <option value="">All Batches</option>

                                            <?php foreach ($batches as $batch): ?>

                                                <option value="<?= esc($batch) ?>">
                                                    <?= esc($batch) ?>
                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                    </div>


                                    <!-- STATUS -->
                                    <div class="form-group">

                                        <label class="form-label fw-bold">

                                            <i class="mdi mdi-filter"></i>
                                            Status

                                        </label>

                                        <select id="statusFilter" class="form-select">

                                            <option value="">All Status</option>

                                            <option value="Active">Active</option>

                                            <option value="Inactive">Inactive</option>

                                            <option value="Completed">Completed</option>

                                        </select>

                                    </div>


                                    <!-- RESET -->
                                    <div class="form-group">

                                        <button
                                            type="button"
                                            id="resetFilters"
                                            class="btn btn-outline-secondary btn-sm rounded-pill reset-filter-btn">

                                            <i class="mdi mdi-refresh me-1"></i>
                                            Reset

                                        </button>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- =====================================
                             STUDENT TABLE
                        ====================================== -->

                        <div class="table-responsive">

                            <table
                                id="studentTable"
                                class="table table-striped table-hover align-middle">

                                <thead>

                                    <tr>

                                        <th>#</th>

                                        <th>Student ID</th>

                                        <th>Name</th>

                                        <th>Gender</th>

                                        <th>Phone</th>

                                        <th>Email</th>

                                        <th>Center</th>

                                        <th>Batch</th>

                                        <th>Status</th>

                                        <th width="160">Actions</th>

                                    </tr>

                                </thead>


                                <tbody>

                                    <?php if (!empty($students)): ?>

                                        <?php $i = 1; ?>

                                        <?php foreach ($students as $student): ?>

                                            <tr>

                                                <!-- SERIAL NUMBER -->
                                                <td>
                                                    <?= $i++ ?>
                                                </td>


                                                <!-- STUDENT ID -->
                                                <td>
                                                    <?= esc($student['SS_Stu_Id'] ?? '') ?>
                                                </td>


                                                <!-- NAME -->
                                                <td>

                                                    <?= esc(
                                                        trim(
                                                            ($student['First_Name'] ?? '') .
                                                                ' ' .
                                                                ($student['Last_Name'] ?? '')
                                                        )
                                                    ) ?>

                                                </td>


                                                <!-- GENDER -->
                                                <td>
                                                    <?= esc($student['Gender'] ?? '') ?>
                                                </td>


                                                <!-- PHONE -->
                                                <td>
                                                    <?= esc($student['Phone_No'] ?? '') ?>
                                                </td>


                                                <!-- EMAIL -->
                                                <td>
                                                    <?= esc($student['Email_Id'] ?? '') ?>
                                                </td>


                                                <!-- CENTER -->
                                                <td>
                                                    <?= esc($student['Center_Name'] ?? '') ?>
                                                </td>


                                                <!-- BATCH -->
                                                <td>
                                                    <?= esc($student['Batch_Name'] ?? '') ?>
                                                </td>


                                                <!-- STATUS -->
                                                <td>

                                                    <?php if (
                                                        ($student['SS_Status'] ?? '') == 'Active'
                                                    ): ?>

                                                        <span class="badge badge-success">
                                                            Active
                                                        </span>

                                                    <?php elseif (
                                                        ($student['SS_Status'] ?? '') == 'Completed'
                                                    ): ?>

                                                        <span class="badge badge-info">
                                                            Completed
                                                        </span>

                                                    <?php else: ?>

                                                        <span class="badge badge-danger">
                                                            Inactive
                                                        </span>

                                                    <?php endif; ?>

                                                </td>


                                                <!-- ACTIONS -->
                                                <td style="white-space:nowrap;">

                                                    <a href="<?= base_url(
                                                                    'students/school_sahyog/view/' .
                                                                        $student['SS_Stu_Id']
                                                                ) ?>"
                                                        class="btn btn-info btn-sm"
                                                        title="View">

                                                        <i class="mdi mdi-eye"></i>

                                                    </a>


                                                    <a href="<?= base_url(
                                                                    'students/school_sahyog/edit/' .
                                                                        $student['SS_Stu_Id']
                                                                ) ?>"
                                                        class="btn btn-warning btn-sm"
                                                        title="Edit">

                                                        <i class="mdi mdi-pencil"></i>

                                                    </a>

                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    <?php else: ?>

                                        <tr>

                                            <td colspan="10" class="text-center text-muted py-4">

                                                <i class="mdi mdi-information-outline me-1"></i>

                                                No School Sahyog Students Found

                                            </td>

                                        </tr>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>


                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- DATATABLE CSS -->
<link
    rel="stylesheet"
    href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">


<?= view('includes/footer'); ?>


<!-- JQUERY -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<!-- DATATABLE JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>


<script>
    $(document).ready(function() {

        // =====================================
        // INITIALIZE DATATABLE
        // =====================================

        var table = $('#studentTable').DataTable({

            dom: 'lrtip',

            paging: true,

            searching: true,

            ordering: true,

            info: true,

            pageLength: 10,

            order: [],

            columnDefs: [

                {
                    targets: [0, 9],
                    orderable: false
                },

                // Extract actual status text from badge
                {
                    targets: 8,

                    render: function(data, type) {

                        if (type === 'filter' || type === 'sort') {

                            return $('<div>')
                                .html(data)
                                .text()
                                .trim();

                        }

                        return data;

                    }
                }

            ]

        });


        // =====================================
        // SEARCH STUDENT
        // =====================================

        $('#studentSearch').on('keyup search', function() {

            table.search(this.value).draw();

        });


        // =====================================
        // GENDER FILTER
        // =====================================

        $('#genderFilter').on('change', function() {

            var gender = $(this).val();

            table.column(3).search(

                gender ?
                '^\\s*' + $.fn.dataTable.util.escapeRegex(gender) + '\\s*$' :
                '',

                true,
                false

            ).draw();

        });


        // =====================================
        // CENTER FILTER
        // =====================================

        $('#centerFilter').on('change', function() {

            var center = $(this).val();

            table.column(6).search(

                center ?
                '^\\s*' + $.fn.dataTable.util.escapeRegex(center) + '\\s*$' :
                '',

                true,
                false

            ).draw();

        });


        // =====================================
        // BATCH FILTER
        // =====================================

        $('#batchFilter').on('change', function() {

            var batch = $(this).val();

            table.column(7).search(

                batch ?
                '^\\s*' + $.fn.dataTable.util.escapeRegex(batch) + '\\s*$' :
                '',

                true,
                false

            ).draw();

        });


        // =====================================
        // STATUS FILTER
        // =====================================

        $('#statusFilter').on('change', function() {

            var status = $(this).val();

            table.column(8).search(

                status ?
                '^\\s*' + $.fn.dataTable.util.escapeRegex(status) + '\\s*$' :
                '',

                true,
                false

            ).draw();

        });


        // =====================================
        // RESET ALL FILTERS
        // =====================================

        $('#resetFilters').on('click', function() {

            $('#studentSearch').val('');

            $('#genderFilter').val('');

            $('#centerFilter').val('');

            $('#batchFilter').val('');

            $('#statusFilter').val('');

            table.search('');

            table.columns().search('');

            table.draw();

        });

    });
</script>