<?= view('includes/header'); ?>
<?= view('includes/navbar'); ?>

<div class="container-scroller">

    <div class="container-fluid page-body-wrapper">

        <?= view('includes/sidebar'); ?>

        <div class="main-panel">

            <div class="content-wrapper">

                <div class="row">

                    <div class="col-12 grid-margin stretch-card">

                        <div class="card">

                            <div class="card-body">

                                <?= view('includes/breadcrumb'); ?>

                                <?= view('includes/messages'); ?>

                                <!-- PAGE HEADER -->
                                <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

                                    <div>

                                        <h4 class="card-title mb-1">
                                            <i class="mdi mdi-laptop menu-icon me-2"></i>
                                            Digital Shakti Participants
                                        </h4>

                                        <p class="text-muted mb-0">
                                            Manage Digital Shakti Students
                                        </p>

                                    </div>

                                    <a href="<?= site_url('digitalshakti/add') ?>"
                                        class="btn btn-primary btn-sm mt-2 mt-md-0">

                                        <i class="mdi mdi-plus-circle-outline me-1"></i>
                                        Add New Student

                                    </a>

                                </div>


                                <!-- FILTER SECTION -->
                                <div class="card mb-4">

                                    <div class="card-body">

                                        <div class="row g-3">

                                            <!-- SEARCH -->
                                            <div class="col-md-4">

                                                <label class="form-label fw-bold">

                                                    <i class="mdi mdi-magnify"></i>
                                                    Search Student

                                                </label>

                                                <input
                                                    type="text"
                                                    id="studentSearch"
                                                    class="form-control"
                                                    placeholder="Search ID, name, phone or email">

                                            </div>


                                            <!-- GENDER FILTER -->
                                            <div class="col-md-3">

                                                <label class="form-label fw-bold">

                                                    <i class="mdi mdi-account"></i>
                                                    Gender

                                                </label>

                                                <select id="genderFilter" class="form-select">

                                                    <option value="">All Gender</option>
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                    <option value="Other">Other</option>

                                                </select>

                                            </div>


                                            <!-- STATUS FILTER -->
                                            <div class="col-md-3">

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
                                            <div class="col-md-2 d-flex align-items-end">

                                                <button
                                                    type="button"
                                                    id="resetFilters"
                                                    class="btn btn-outline-secondary btn-sm px-3 rounded-pill w-100">

                                                    <i class="mdi mdi-refresh me-1"></i>
                                                    Reset

                                                </button>

                                            </div>

                                        </div>

                                    </div>

                                </div>


                                <!-- STUDENT TABLE -->
                                <div class="table-responsive">

                                    <table class="table table-striped table-hover align-middle"
                                        id="studentTable">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th>Student ID</th>

                                                <th>Name</th>

                                                <th>Gender</th>

                                                <th>Phone</th>

                                                <th>Email</th>

                                                <th>Status</th>

                                                <th>Actions</th>

                                            </tr>

                                        </thead>


                                        <tbody>

                                            <?php if (!empty($students)): ?>

                                                <?php $i = 1; ?>

                                                <?php foreach ($students as $stu): ?>

                                                    <tr>

                                                        <!-- SERIAL NUMBER -->
                                                        <td>
                                                            <?= $i++ ?>
                                                        </td>


                                                        <!-- STUDENT ID -->
                                                        <td>
                                                            <?= esc($stu['DS_Stu_Id'] ?? '-') ?>
                                                        </td>


                                                        <!-- NAME -->
                                                        <td>
                                                            <?= esc(
                                                                trim(
                                                                    ($stu['First_Name'] ?? '') . ' ' .
                                                                        ($stu['Last_Name'] ?? '')
                                                                )
                                                            ) ?>
                                                        </td>


                                                        <!-- GENDER -->
                                                        <td>
                                                            <?= esc($stu['Gender'] ?? '-') ?>
                                                        </td>


                                                        <!-- PHONE -->
                                                        <td>
                                                            <?= esc($stu['Phone_No'] ?? '-') ?>
                                                        </td>


                                                        <!-- EMAIL -->
                                                        <td>
                                                            <?= esc($stu['Email_Id'] ?? '-') ?>
                                                        </td>


                                                        <!-- STATUS -->
                                                        <td>

                                                            <?php if (($stu['DS_Status'] ?? '') === 'Active'): ?>

                                                                <label class="badge badge-success">
                                                                    Active
                                                                </label>

                                                            <?php elseif (($stu['DS_Status'] ?? '') === 'Completed'): ?>

                                                                <label class="badge badge-info">
                                                                    Completed
                                                                </label>

                                                            <?php else: ?>

                                                                <label class="badge badge-danger">
                                                                    Inactive
                                                                </label>

                                                            <?php endif; ?>

                                                        </td>


                                                        <!-- ACTIONS -->
                                                        <td style="white-space:nowrap;">

                                                            <a href="<?= site_url('digitalshakti/view/' . $stu['DS_Stu_Id']) ?>"
                                                                class="btn btn-info btn-sm"
                                                                title="View">

                                                                <i class="mdi mdi-eye"></i>

                                                            </a>

                                                            <a href="<?= site_url('digitalshakti/edit/' . $stu['DS_Stu_Id']) ?>"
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
                                                        No Digital Shakti students found.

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

    </div>

</div>


<!-- DATATABLE CSS -->
<link rel="stylesheet"
    href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">


<!-- JQUERY -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<!-- DATATABLE JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>


<!-- YOUR FILTER SCRIPT -->
<script>
    $(document).ready(function() {

        var table = $('#studentTable').DataTable({

            dom: 'lrtip',

            paging: true,
            searching: true,
            ordering: true,
            info: true,
            pageLength: 10,
            order: [],

            columnDefs: [{
                    targets: [0, 7],
                    orderable: false
                },
                {
                    targets: 6,
                    render: function(data, type) {

                        if (type === 'filter' || type === 'sort') {
                            return $('<div>').html(data).text().trim();
                        }

                        return data;
                    }
                }
            ]

        });


        // SEARCH
        $('#studentSearch').on('keyup search', function() {
            table.search(this.value).draw();
        });


        // GENDER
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


        // STATUS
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


        // RESET
        $('#resetFilters').on('click', function() {

            $('#studentSearch').val('');
            $('#genderFilter').val('');
            $('#statusFilter').val('');

            table.search('');
            table.columns().search('');
            table.draw();

        });

    });
</script>

<?= view('includes/footer'); ?>