<?= view('includes/header'); ?>
<?= view('includes/navbar'); ?>

<?php
// ==========================================
// PREPARE DYNAMIC FILTER OPTIONS
// ==========================================

$qualifications = [];

foreach ($personalDetails ?? [] as $student) {

    if (!empty($student['Highest_Qualification'])) {
        $qualifications[] = trim($student['Highest_Qualification']);
    }
}

$qualifications = array_unique($qualifications);

sort($qualifications);
?>

<style>
    /* =====================================
       FILTER CARD - SINGLE ROW
    ===================================== */

    .student-filter-grid {
        display: grid;
        grid-template-columns: minmax(220px, 2fr) minmax(180px, 1.2fr) minmax(150px, 1fr) minmax(90px, 0.7fr);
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

    @media (max-width: 768px) {
        .student-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .student-filter-grid {
            grid-template-columns: 1fr;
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
                                'main' => 'Dashboard',
                                'sub'  => 'Vijetaas Students',
                                'sub_url' => base_url('students/vijetaas')
                            ]
                        ); ?>


                        <!-- PAGE HEADER -->

                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

                            <div>

                                <h4 class="card-title mb-1">

                                    <i class="mdi mdi-account-group me-2"></i>

                                    Vijetaas

                                </h4>

                                <p class="text-muted mb-0">
                                    Manage Vijetaas Students
                                </p>

                            </div>

                            <a href="<?= base_url('students/vijetaas/add') ?>"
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

                                    <div class="form-group">

                                        <label class="form-label fw-bold">

                                            <i class="mdi mdi-magnify"></i>

                                            Search Student

                                        </label>

                                        <input
                                            type="text"
                                            id="studentSearch"
                                            class="form-control"
                                            placeholder="Search ID, name, email, phone...">

                                    </div>


                                    <!-- QUALIFICATION -->

                                    <div class="form-group">

                                        <label class="form-label fw-bold">

                                            <i class="mdi mdi-school-outline"></i>

                                            Highest Qualification

                                        </label>

                                        <select
                                            id="qualificationFilter"
                                            class="form-select">

                                            <option value="">
                                                All Qualifications
                                            </option>

                                            <?php foreach ($qualifications as $qualification): ?>

                                                <option value="<?= esc($qualification) ?>">

                                                    <?= esc($qualification) ?>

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

                                        <select
                                            id="statusFilter"
                                            class="form-select">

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

                                        <th>Highest Qualification</th>

                                        <th>Email</th>

                                        <th>Phone</th>

                                        <th>Status</th>

                                        <th width="160">Actions</th>

                                    </tr>

                                </thead>


                                <tbody>

                                    <?php if (!empty($personalDetails)): ?>

                                        <?php $i = 1; ?>

                                        <?php foreach ($personalDetails as $student): ?>

                                            <tr>

                                                <!-- SERIAL NUMBER -->

                                                <td>
                                                    <?= $i++ ?>
                                                </td>


                                                <!-- STUDENT ID -->

                                                <td>

                                                    <?= esc(
                                                        $student['Vijetaas_Stu_Id'] ?? ''
                                                    ) ?>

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


                                                <!-- HIGHEST QUALIFICATION -->

                                                <td>

                                                    <?= esc(
                                                        trim(
                                                            ($student['Highest_Qualification'] ?? '') .
                                                                (
                                                                    !empty($student['Highest_Specialization_Subject'])
                                                                    ? ' - ' . $student['Highest_Specialization_Subject']
                                                                    : ''
                                                                )
                                                        )
                                                    ) ?>

                                                </td>


                                                <!-- EMAIL -->

                                                <td>

                                                    <?= esc(
                                                        $student['Email_Id'] ?? ''
                                                    ) ?>

                                                </td>


                                                <!-- PHONE -->

                                                <td>

                                                    <?= esc(
                                                        $student['Phone_No'] ?? ''
                                                    ) ?>

                                                </td>


                                                <!-- STATUS -->

                                                <td>

                                                    <?php if (($student['Student_Status'] ?? '') == 'Active'): ?>

                                                        <span class="badge badge-success">
                                                            Active
                                                        </span>

                                                    <?php elseif (($student['Student_Status'] ?? '') == 'Completed'): ?>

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
                                                                    'students/vijetaas/view/' .
                                                                        $student['Vijetaas_Stu_Id']
                                                                ) ?>"
                                                        class="btn btn-info btn-sm"
                                                        title="View">

                                                        <i class="mdi mdi-eye"></i>

                                                    </a>


                                                    <a href="<?= base_url(
                                                                    'students/vijetaas/edit/' .
                                                                        $student['Vijetaas_Stu_Id']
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

                                            <td colspan="8" class="text-center text-muted py-4">

                                                <i class="mdi mdi-information-outline me-1"></i>

                                                No Vijetaas Students Found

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
                    targets: [0, 7],
                    orderable: false
                },

                // Extract actual status text from badge
                {
                    targets: 6,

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
        // QUALIFICATION FILTER
        // =====================================

        $('#qualificationFilter').on('change', function() {

            var qualification = $(this).val();

            table.column(3).search(

                qualification ?
                '^\\s*' + $.fn.dataTable.util.escapeRegex(qualification) + '(?:\\s*-.*)?\\s*$' :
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

            table.column(6).search(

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

            $('#qualificationFilter').val('');

            $('#statusFilter').val('');

            table.search('');

            table.columns().search('');

            table.draw();

        });

    });
</script>