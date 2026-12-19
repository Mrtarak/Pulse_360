<?= view('includes/header'); ?>
<?= view('includes/navbar'); ?>

<div class="container-fluid page-body-wrapper">

    <?= view('includes/sidebar'); ?>

    <div class="main-panel">
        <div class="content-wrapper">

            <style>
                .report-heading {
                    color: #1B4482;
                    font-size: 22px;
                    font-weight: 700;
                    margin-bottom: 5px;
                }

                .report-subheading {
                    color: #777;
                    font-size: 13px;
                    margin-bottom: 22px;
                }

                .filter-card,
                .report-card {
                    background: #fff;
                    border: 1px solid #e8edf5;
                    border-radius: 10px;
                    padding: 20px;
                    margin-bottom: 22px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, .03);
                }

                .report-card-title {
                    color: #1B4482;
                    font-size: 16px;
                    font-weight: 700;
                    margin-bottom: 18px;
                }

                .filter-card .form-label {
                    font-size: 13px;
                    font-weight: 600;
                    color: #444;
                }

                .filter-card .form-control,
                .filter-card .form-select {
                    min-height: 40px;
                    font-size: 13px;
                }

                .summary-card {
                    background: #fff;
                    border: 1px solid #e8edf5;
                    border-radius: 10px;
                    padding: 17px;
                    height: 100%;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, .03);
                }

                .summary-card .summary-label {
                    color: #777;
                    font-size: 12px;
                    font-weight: 600;
                    margin-bottom: 9px;
                }

                .summary-card .summary-value {
                    color: #1B4482;
                    font-size: 25px;
                    font-weight: 700;
                    margin: 0;
                }

                .summary-card .summary-icon {
                    width: 38px;
                    height: 38px;
                    border-radius: 8px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 19px;
                }

                .summary-icon.blue {
                    background: #e8f0ff;
                    color: #1B4482;
                }

                .summary-icon.green {
                    background: #e4f6ec;
                    color: #198754;
                }

                .summary-icon.red {
                    background: #fdeaea;
                    color: #dc3545;
                }

                .summary-icon.yellow {
                    background: #fff4d9;
                    color: #b58105;
                }

                .summary-icon.purple {
                    background: #f0eaff;
                    color: #7952b3;
                }

                .report-table {
                    width: 100% !important;
                    font-size: 13px;
                }

                .report-table thead th {
                    background: #f3f6fb;
                    color: #1B4482;
                    font-weight: 700;
                    white-space: nowrap;
                }

                .report-table td {
                    vertical-align: middle;
                }

                .count-link {
                    border: 0;
                    background: transparent;
                    color: #1B4482;
                    font-weight: 700;
                    text-decoration: underline;
                    cursor: pointer;
                    padding: 0;
                }

                .count-link:hover {
                    color: #163766;
                }

                .report-action-btn {
                    font-size: 12px;
                    padding: 5px 10px;
                }

                .percentage-badge {
                    background: #e7f5ed;
                    color: #198754;
                    border-radius: 20px;
                    padding: 5px 10px;
                    font-size: 12px;
                    font-weight: 700;
                }

                .empty-state {
                    text-align: center;
                    color: #888;
                    padding: 30px 10px;
                    font-size: 13px;
                }

                .modal-student-search {
                    max-width: 300px;
                }

                .table-responsive {
                    overflow-x: auto;
                }

                @media(max-width: 767px) {
                    .summary-card .summary-value {
                        font-size: 21px;
                    }
                }
            </style>

            <!-- PAGE HEADING -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

                <div>
                    <h3 class="report-heading">Center-wise Attendance Report</h3>

                    <p class="report-subheading">
                        View and analyse attendance across centers.
                    </p>
                </div>

                <button type="button"
                    class="btn btn-success btn-sm"
                    id="exportExcelBtn">

                    <i class="mdi mdi-file-excel"></i>
                    Export Excel

                </button>

            </div>

            <!-- FILTER SECTION -->
            <div class="filter-card">

                <div class="report-card-title">
                    <i class="mdi mdi-filter-variant"></i>
                    Report Filters
                </div>

                <div class="row align-items-end">

                    <div class="col-md-3 mb-3">

                        <label class="form-label">Center</label>

                        <select class="form-select" id="centerFilter">

                            <option value="">All Centers</option>

                            <?php foreach ($centers as $center): ?>

                                <option value="<?= esc($center['Center_Id']) ?>">
                                    <?= esc($center['Center_Name']) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">Batch</label>

                        <select class="form-select" id="batchFilter" disabled>

                            <option value="">All Batches</option>

                        </select>

                    </div>

                    <div class="col-md-2 mb-3">

                        <label class="form-label">From Date</label>

                        <input type="date"
                            class="form-control"
                            id="fromDate">

                    </div>

                    <div class="col-md-2 mb-3">

                        <label class="form-label">To Date</label>

                        <input type="date"
                            class="form-control"
                            id="toDate">

                    </div>

                    <div class="col-md-2 mb-3 d-flex gap-2">

                        <button type="button"
                            class="btn btn-primary w-100"
                            id="fetchReportBtn">

                            <i class="mdi mdi-magnify"></i>
                            Fetch

                        </button>

                        <button type="button"
                            class="btn btn-light border"
                            id="resetReportBtn"
                            title="Reset Filters">

                            <i class="mdi mdi-refresh"></i>

                        </button>

                    </div>

                </div>

            </div>

            <!-- SUMMARY CARDS -->
            <div class="row g-3 mb-3">

                <div class="col-xl col-md-4 col-6">
                    <div class="summary-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="summary-label">Total Session Days</div>
                                <h3 class="summary-value" id="totalDays">0</h3>
                            </div>
                            <div class="summary-icon blue">
                                <i class="mdi mdi-calendar-month"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-md-4 col-6">
                    <div class="summary-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="summary-label">Total Students</div>
                                <h3 class="summary-value" id="totalStudents">0</h3>
                            </div>
                            <div class="summary-icon blue">
                                <i class="mdi mdi-account-group"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-md-4 col-6">
                    <div class="summary-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="summary-label">Present</div>
                                <h3 class="summary-value" id="totalPresent">0</h3>
                            </div>
                            <div class="summary-icon green">
                                <i class="mdi mdi-account-check"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-md-4 col-6">
                    <div class="summary-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="summary-label">Absent</div>
                                <h3 class="summary-value" id="totalAbsent">0</h3>
                            </div>
                            <div class="summary-icon red">
                                <i class="mdi mdi-account-remove"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-md-4 col-6">
                    <div class="summary-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="summary-label">Leave</div>
                                <h3 class="summary-value" id="totalLeave">0</h3>
                            </div>
                            <div class="summary-icon yellow">
                                <i class="mdi mdi-calendar-remove"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-md-4 col-6">
                    <div class="summary-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="summary-label">Attendance %</div>
                                <h3 class="summary-value" id="attendancePercentage">0%</h3>
                            </div>
                            <div class="summary-icon purple">
                                <i class="mdi mdi-chart-donut"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- CENTER COMPARISON CHART -->
            <div class="report-card">

                <div class="report-card-title">
                    <i class="mdi mdi-chart-bar"></i>
                    Center Attendance Comparison
                </div>

                <div style="height:330px; position:relative;">
                    <canvas id="centerAttendanceChart"></canvas>
                </div>

            </div>

            <!-- CENTER SUMMARY TABLE -->
            <div class="report-card">

                <div class="report-card-title">
                    <i class="mdi mdi-table"></i>
                    Center-wise Summary
                </div>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover report-table"
                        id="centerSummaryTable">

                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Center</th>
                                <th>Session Days</th>
                                <th>Total Students</th>
                                <th>Present</th>
                                <th>Absent</th>
                                <th>Leave</th>
                                <th>Attendance %</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody id="centerSummaryBody">

                            <tr>
                                <td colspan="8" class="empty-state">
                                    Apply filters to view attendance report.
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- STUDENT ATTENDANCE DETAILS -->
            <div class="report-card">

                <div class="report-card-title">
                    <i class="mdi mdi-account-group"></i>
                    Student Attendance Details
                </div>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover report-table"
                        id="studentAttendanceTable">

                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Date</th>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Program</th>
                                <th>Center</th>
                                <th>Batch</th>
                                <th>Status</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>

                        <tbody id="studentAttendanceBody">

                            <tr>
                                <td colspan="9" class="empty-state">
                                    Apply filters to view student attendance.
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>

</div>

<!-- STUDENT LIST MODAL -->
<div class="modal fade"
    id="attendanceStudentModal"
    tabindex="-1"
    aria-labelledby="attendanceStudentModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="attendanceStudentModalLabel">
                    Attendance Students
                </h5>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"></button>

            </div>

            <div class="modal-body">

                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

                    <div id="modalStudentCount" class="text-muted small"></div>

                    <input type="text"
                        class="form-control form-control-sm modal-student-search"
                        id="modalStudentSearch"
                        placeholder="Search student...">

                </div>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover report-table">

                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Center</th>
                                <th>Batch</th>
                                <th>Date</th>
                            </tr>
                        </thead>

                        <tbody id="modalStudentBody"></tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<?= view('includes/footer'); ?>

<!-- Excel export library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const reportUrl = "<?= site_url('reports/attendance/center/data') ?>";

        const centerFilter = document.getElementById('centerFilter');
        const batchFilter = document.getElementById('batchFilter');

        const fromDate = document.getElementById('fromDate');
        const toDate = document.getElementById('toDate');

        const fetchButton = document.getElementById('fetchReportBtn');
        const resetButton = document.getElementById('resetReportBtn');
        const exportButton = document.getElementById('exportExcelBtn');

        let reportSummary = [];
        let reportDetails = [];
        let attendanceChart = null;

        let modalStudents = [];

        let studentDataTable = null;
        let summaryDataTable = null;


        // -----------------------------------------
        // HTML escaping
        // -----------------------------------------

        function escapeHtml(value) {

            return String(value ?? '').replace(/[&<>"']/g, function(character) {

                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                } [character];

            });

        }


        // -----------------------------------------
        // Format date
        // -----------------------------------------

        function formatDate(dateValue) {

            if (!dateValue) return '-';

            const parts = String(dateValue).split('-');

            if (parts.length !== 3) return escapeHtml(dateValue);

            return `${parts[2]}-${parts[1]}-${parts[0]}`;

        }


        // -----------------------------------------
        // Loading state
        // -----------------------------------------

        function showLoading() {

            fetchButton.disabled = true;

            fetchButton.innerHTML =
                '<span class="spinner-border spinner-border-sm"></span> Loading';

        }


        function hideLoading() {

            fetchButton.disabled = false;

            fetchButton.innerHTML =
                '<i class="mdi mdi-magnify"></i> Fetch';

        }


        // -----------------------------------------
        // Update summary cards
        // -----------------------------------------


        function updateSummaryCards(totals) {

            document.getElementById('totalDays').textContent =
                Number(totals.total_days || 0);

            document.getElementById('totalStudents').textContent =
                Number(totals.total_students || 0);

            document.getElementById('totalPresent').textContent =
                Number(totals.present || 0);

            document.getElementById('totalAbsent').textContent =
                Number(totals.absent || 0);

            document.getElementById('totalLeave').textContent =
                Number(totals.leave || 0);

            document.getElementById('attendancePercentage').textContent =
                Number(totals.attendance_percentage || 0) + '%';

        }



        // -----------------------------------------
        // Destroy existing DataTables
        // -----------------------------------------

        function destroyDataTables() {

            if ($.fn.DataTable.isDataTable('#centerSummaryTable')) {
                $('#centerSummaryTable').DataTable().destroy();
            }

            if ($.fn.DataTable.isDataTable('#studentAttendanceTable')) {
                $('#studentAttendanceTable').DataTable().destroy();
            }

            summaryDataTable = null;
            studentDataTable = null;

        }


        // -----------------------------------------
        // Initialize DataTables
        // -----------------------------------------

        function initializeDataTables() {

            summaryDataTable = $('#centerSummaryTable').DataTable({

                pageLength: 10,
                ordering: true,
                searching: true,
                lengthChange: true,
                autoWidth: false,

                language: {
                    emptyTable: 'No center attendance records found.'
                }

            });


            studentDataTable = $('#studentAttendanceTable').DataTable({

                pageLength: 10,
                ordering: true,
                searching: true,
                lengthChange: true,
                autoWidth: false,

                order: [
                    [1, 'desc']
                ],

                language: {
                    emptyTable: 'No student attendance records found.'
                }

            });

        }


        // -----------------------------------------
        // Render center summary
        // -----------------------------------------

        function renderCenterSummary(summary) {

            const tbody = document.getElementById('centerSummaryBody');

            tbody.innerHTML = '';

            if (!summary || summary.length === 0) {

                tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="empty-state">
                        No center attendance records found.
                    </td>
                </tr>
            `;

                return;
            }


            summary.forEach(function(row, index) {

                const centerId = escapeHtml(row.Center_Id);
                const centerName = escapeHtml(row.Center_Name);

                const present = Number(row.Present_Count || 0);
                const absent = Number(row.Absent_Count || 0);
                const leave = Number(row.Leave_Count || 0);

                const percentage = Number(row.Attendance_Percentage || 0);

                tbody.insertAdjacentHTML('beforeend', `

                <tr>

                    <td>${index + 1}</td>

                    <td>${centerName}</td>

                    <td>${Number(row.Total_Days || 0)}</td>

                    <td>${Number(row.Total_Students || 0)}</td>

                    <td>
                        <button type="button"
                            class="count-link show-students"
                            data-center="${centerId}"
                            data-status="Present">
                            ${present}
                        </button>
                    </td>

                    <td>
                        <button type="button"
                            class="count-link show-students"
                            data-center="${centerId}"
                            data-status="Absent">
                            ${absent}
                        </button>
                    </td>

                    <td>
                        <button type="button"
                            class="count-link show-students"
                            data-center="${centerId}"
                            data-status="Leave">
                            ${leave}
                        </button>
                    </td>

                    <td>
                        <span class="percentage-badge">
                            ${percentage}%
                        </span>
                    </td>

                    <td>
                        <button type="button"
                            class="btn btn-info btn-sm report-action-btn view-center"
                            data-center="${centerId}"
                            title="View Center">

                            <i class="mdi mdi-eye"></i>

                        </button>
                    </td>

                </tr>

            `);

            });

        }

        // Load batches according to selected center
        function loadCenterBatches(centerId) {

            batchFilter.innerHTML = '<option value="">All Batches</option>';

            if (!centerId) {
                batchFilter.disabled = true;
                return;
            }

            batchFilter.disabled = true;

            const formData = new FormData();

            formData.append('center_id', centerId);
            formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

            fetch("<?= site_url('reports/attendance/center/batches') ?>", {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(response => {

                    batchFilter.innerHTML = '<option value="">All Batches</option>';

                    if (response.status && response.batches.length > 0) {

                        response.batches.forEach(batch => {

                            const option = document.createElement('option');

                            option.value = batch.Batch_Id;
                            option.textContent = batch.Batch_Name;

                            batchFilter.appendChild(option);

                        });

                    }

                    batchFilter.disabled = false;

                })
                .catch(error => {

                    console.error('Error loading batches:', error);

                    batchFilter.disabled = false;

                });
        }


        // When center changes
        centerFilter.addEventListener('change', function() {

            batchFilter.value = '';

            loadCenterBatches(this.value);

        });


        // -----------------------------------------
        // Render student attendance details
        // -----------------------------------------

        function renderStudentDetails(details) {

            const tbody = document.getElementById('studentAttendanceBody');

            tbody.innerHTML = '';

            if (!details || details.length === 0) {

                tbody.innerHTML = `
                <tr>
                    <td colspan="9" class="empty-state">
                        No student attendance records found.
                    </td>
                </tr>
            `;

                return;
            }


            details.forEach(function(row, index) {

                const studentName = [
                    row.First_Name || '',
                    row.Last_Name || ''
                ].join(' ').trim();

                let statusClass = 'secondary';

                if (row.Attendance_Status === 'Present') {
                    statusClass = 'success';
                } else if (row.Attendance_Status === 'Absent') {
                    statusClass = 'danger';
                } else if (row.Attendance_Status === 'Leave') {
                    statusClass = 'warning';
                }


                tbody.insertAdjacentHTML('beforeend', `

                <tr>

                    <td>${index + 1}</td>

                    <td>${formatDate(row.Attendance_Date)}</td>

                    <td>${escapeHtml(row.Student_Id)}</td>

                    <td>${escapeHtml(studentName || '-')}</td>

                    <td>${escapeHtml(row.Program_Name || '-')}</td>

                    <td>${escapeHtml(row.Center_Name || '-')}</td>

                    <td>${escapeHtml(row.Batch_Name || '-')}</td>

                    <td>
                        <span class="badge bg-${statusClass}">
                            ${escapeHtml(row.Attendance_Status)}
                        </span>
                    </td>

                    <td>${escapeHtml(row.Remarks || '-')}</td>

                </tr>

            `);

            });

        }


        // -----------------------------------------
        // Render center comparison chart
        // -----------------------------------------

        function renderChart(summary) {

            const canvas = document.getElementById('centerAttendanceChart');

            if (attendanceChart) {

                attendanceChart.destroy();
                attendanceChart = null;

            }

            const labels = summary.map(row => row.Center_Name);

            const presentData = summary.map(row =>
                Number(row.Present_Count || 0)
            );

            const absentData = summary.map(row =>
                Number(row.Absent_Count || 0)
            );

            const leaveData = summary.map(row =>
                Number(row.Leave_Count || 0)
            );


            attendanceChart = new Chart(canvas, {

                type: 'bar',

                data: {

                    labels: labels,

                    datasets: [

                        {
                            label: 'Present',
                            data: presentData,
                            backgroundColor: '#198754'
                        },

                        {
                            label: 'Absent',
                            data: absentData,
                            backgroundColor: '#dc3545'
                        },

                        {
                            label: 'Leave',
                            data: leaveData,
                            backgroundColor: '#ffc107'
                        }

                    ]

                },

                options: {

                    responsive: true,
                    maintainAspectRatio: false,

                    interaction: {
                        mode: 'index',
                        intersect: false
                    },

                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },

                    scales: {

                        x: {
                            stacked: false,
                            ticks: {
                                autoSkip: false
                            }
                        },

                        y: {
                            beginAtZero: true,

                            title: {
                                display: true,
                                text: 'Attendance Count'
                            }

                        }

                    }

                }

            });

        }


        // -----------------------------------------
        // Fetch report
        // -----------------------------------------

        async function fetchReport() {

            const selectedFromDate = fromDate.value;
            const selectedToDate = toDate.value;

            if (
                selectedFromDate &&
                selectedToDate &&
                selectedFromDate > selectedToDate
            ) {

                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Date Range',
                    text: 'From Date cannot be later than To Date.'
                });

                return;

            }


            showLoading();

            const formData = new FormData();

            formData.append('center_id', centerFilter.value);
            formData.append('batch_id', batchFilter.value);
            formData.append('from_date', selectedFromDate);
            formData.append('to_date', selectedToDate);

            // Include CSRF token when CSRF protection is enabled.
            formData.append(
                '<?= csrf_token() ?>',
                '<?= csrf_hash() ?>'
            );


            try {

                const response = await fetch(reportUrl, {

                    method: 'POST',
                    body: formData,

                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }

                });


                const result = await response.json();

                if (!response.ok || !result.status) {

                    throw new Error(
                        result.message || 'Unable to fetch attendance report.'
                    );

                }


                reportSummary = result.summary || [];
                reportDetails = result.details || [];

                updateSummaryCards(result.totals || {});

                destroyDataTables();

                renderCenterSummary(reportSummary);
                renderStudentDetails(reportDetails);

                renderChart(reportSummary);

                initializeDataTables();


            } catch (error) {

                console.error('Center Attendance Report Error:', error);

                Swal.fire({
                    icon: 'error',
                    title: 'Report Error',
                    text: error.message ||
                        'Something went wrong while loading the report.'
                });

            } finally {

                hideLoading();

            }

        }


        // -----------------------------------------
        // Show student modal by status
        // -----------------------------------------

        function showStudentModal(centerId, status) {

            modalStudents = reportDetails.filter(function(row) {

                return String(row.Center_Id) === String(centerId) &&
                    row.Attendance_Status === status;

            });


            const centerRow = reportSummary.find(function(row) {

                return String(row.Center_Id) === String(centerId);

            });


            const centerName = centerRow ?
                centerRow.Center_Name :
                'Selected Center';


            document.getElementById('attendanceStudentModalLabel').textContent =
                centerName + ' - ' + status + ' Students';

            document.getElementById('modalStudentCount').textContent =
                'Total Students: ' + modalStudents.length;

            document.getElementById('modalStudentSearch').value = '';

            renderModalStudents(modalStudents);

            const modalElement = document.getElementById('attendanceStudentModal');

            bootstrap.Modal.getOrCreateInstance(modalElement).show();

        }


        // -----------------------------------------
        // Render modal student list
        // -----------------------------------------

        function renderModalStudents(students) {

            const tbody = document.getElementById('modalStudentBody');

            tbody.innerHTML = '';

            if (!students.length) {

                tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="empty-state">
                        No students found.
                    </td>
                </tr>
            `;

                return;

            }


            students.forEach(function(row, index) {

                const studentName = [
                    row.First_Name || '',
                    row.Last_Name || ''
                ].join(' ').trim();


                tbody.insertAdjacentHTML('beforeend', `

                <tr>

                    <td>${index + 1}</td>

                    <td>${escapeHtml(row.Student_Id)}</td>

                    <td>${escapeHtml(studentName || '-')}</td>

                    <td>${escapeHtml(row.Center_Name || '-')}</td>

                    <td>${escapeHtml(row.Batch_Name || '-')}</td>

                    <td>${formatDate(row.Attendance_Date)}</td>

                </tr>

            `);

            });

        }


        // -----------------------------------------
        // Modal search
        // -----------------------------------------

        document.getElementById('modalStudentSearch')
            .addEventListener('input', function() {

                const searchValue = this.value.toLowerCase().trim();

                const filteredStudents = modalStudents.filter(function(row) {

                    const studentName = (
                        (row.First_Name || '') + ' ' +
                        (row.Last_Name || '')
                    ).toLowerCase();

                    return (

                        String(row.Student_Id || '')
                        .toLowerCase().includes(searchValue) ||

                        studentName.includes(searchValue) ||

                        String(row.Center_Name || '')
                        .toLowerCase().includes(searchValue) ||

                        String(row.Batch_Name || '')
                        .toLowerCase().includes(searchValue)

                    );

                });

                renderModalStudents(filteredStudents);

            });


        // -----------------------------------------
        // Summary table button actions
        // -----------------------------------------

        document.getElementById('centerSummaryBody')
            .addEventListener('click', function(event) {

                const countButton = event.target.closest('.show-students');

                if (countButton) {

                    showStudentModal(
                        countButton.dataset.center,
                        countButton.dataset.status
                    );

                    return;

                }


                const viewButton = event.target.closest('.view-center');

                if (viewButton) {

                    const selectedCenterId = viewButton.dataset.center;

                    const selectedCenter = reportSummary.find(function(row) {

                        return String(row.Center_Id) ===
                            String(selectedCenterId);

                    });


                    if (selectedCenter) {

                        centerFilter.value = selectedCenterId;

                        // Refresh cards, chart and tables for this center.
                        fetchReport();

                    }

                }

            });


        // -----------------------------------------
        // Export report to Excel
        // -----------------------------------------

        exportButton.addEventListener('click', function() {

            if (!reportSummary.length && !reportDetails.length) {

                Swal.fire({
                    icon: 'info',
                    title: 'No Data',
                    text: 'Please fetch the report before exporting.'
                });

                return;

            }


            if (typeof XLSX === 'undefined') {

                Swal.fire({
                    icon: 'error',
                    title: 'Excel Export Unavailable',
                    text: 'The Excel export library could not be loaded.'
                });

                return;

            }


            const summaryExport = reportSummary.map(function(row) {

                return {

                    'Center': row.Center_Name,

                    'Session Days': Number(row.Total_Days || 0),

                    'Total Students': Number(row.Total_Students || 0),

                    'Present': Number(row.Present_Count || 0),

                    'Absent': Number(row.Absent_Count || 0),

                    'Leave': Number(row.Leave_Count || 0),

                    'Attendance Percentage': Number(row.Attendance_Percentage || 0) + '%'

                };

            });


            const detailsExport = reportDetails.map(function(row) {

                return {

                    'Attendance Date': row.Attendance_Date,

                    'Student ID': row.Student_Id,

                    'Student Name': (
                        (row.First_Name || '') + ' ' +
                        (row.Last_Name || '')
                    ).trim(),

                    'Program': row.Program_Name,

                    'Center': row.Center_Name,

                    'Batch': row.Batch_Name,

                    'Attendance Status': row.Attendance_Status,

                    'Remarks': row.Remarks

                };

            });


            const workbook = XLSX.utils.book_new();

            const summarySheet = XLSX.utils.json_to_sheet(summaryExport);
            const detailsSheet = XLSX.utils.json_to_sheet(detailsExport);


            XLSX.utils.book_append_sheet(
                workbook,
                summarySheet,
                'Center Summary'
            );


            XLSX.utils.book_append_sheet(
                workbook,
                detailsSheet,
                'Student Details'
            );


            XLSX.writeFile(
                workbook,
                'Pulse360_Center_Attendance_Report.xlsx'
            );

        });


        // -----------------------------------------
        // Filter buttons
        // -----------------------------------------

        fetchButton.addEventListener('click', fetchReport);


        resetButton.addEventListener('click', function() {

            centerFilter.value = '';
            batchFilter.value = '';

            fromDate.value = '';
            toDate.value = '';

            fetchReport();

        });


        // -----------------------------------------
        // Initial report load
        // -----------------------------------------

        fetchReport();

    });
</script>