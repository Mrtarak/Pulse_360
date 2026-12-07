<?= view('includes/header'); ?>
<?= view('includes/navbar'); ?>

<div class="container-fluid page-body-wrapper">

    <?= view('includes/sidebar'); ?>

    <div class="main-panel">

        <div class="content-wrapper">

            <?= view('includes/breadcrumb'); ?>
            <?= view('includes/messages'); ?>

            <div class="row">
                <div class="col-12 grid-margin stretch-card">

                    <div class="card">

                        <div class="card-body">

                            <h4 class="card-title mb-4">
                                <?= esc($programName); ?> - Student Promotion
                            </h4>

                            <!-- FILTER SECTION -->

                            <div class="row">

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        Program
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        value="<?= esc($programName); ?>"
                                        readonly>

                                    <input
                                        type="hidden"
                                        id="programId"
                                        value="<?= esc($programId); ?>">

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        Center <span class="text-danger">*</span>
                                    </label>

                                    <select
                                        id="centerId"
                                        class="form-select">
                                        <option value="">
                                            Loading centers...
                                        </option>
                                    </select>

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        Batch <span class="text-danger">*</span>
                                    </label>

                                    <select
                                        id="batchId"
                                        class="form-select"
                                        disabled>
                                        <option value="">
                                            Select Center First
                                        </option>
                                    </select>

                                </div>

                            </div>

                            <div class="text-end mb-4">

                                <button
                                    type="button"
                                    class="btn btn-primary"
                                    id="fetchStudentsBtn">
                                    <i class="fa fa-search"></i>
                                    Fetch Students
                                </button>

                            </div>

                            <hr>

                            <!-- STUDENT LIST -->

                            <div id="studentSection" style="display:none;">

                                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

                                    <div>
                                        <h5 class="mb-1">
                                            Students Available for Promotion
                                        </h5>

                                        <small class="text-muted">
                                            Select the students you want to promote.
                                        </small>
                                    </div>

                                    <div class="mt-2">

                                        <span class="badge bg-primary p-2">
                                            Total Students:
                                            <span id="totalStudents">0</span>
                                        </span>

                                        <span class="badge bg-success p-2">
                                            Selected:
                                            <span id="selectedStudents">0</span>
                                        </span>

                                    </div>

                                </div>

                                <div class="table-responsive">

                                    <table class="table table-bordered table-hover">

                                        <thead class="table-light">

                                            <tr>

                                                <th style="width:50px;">
                                                    <input
                                                        type="checkbox"
                                                        id="selectAll"
                                                        class="form-check-input">
                                                </th>

                                                <th>Student Name</th>

                                                <th>Current Class</th>

                                                <th>Baseline</th>

                                                <th>Midline</th>

                                                <th>Endline</th>

                                            </tr>

                                        </thead>

                                        <tbody id="studentTableBody">

                                            <tr>
                                                <td colspan="6" class="text-center">
                                                    No students loaded.
                                                </td>
                                            </tr>

                                        </tbody>

                                    </table>

                                </div>

                                <div class="text-end mt-3">

                                    <button
                                        type="button"
                                        class="btn btn-success"
                                        id="promoteBtn"
                                        disabled>
                                        <i class="fa fa-arrow-up"></i>
                                        Promote Selected Students
                                    </button>

                                </div>

                            </div>

                            <div
                                id="emptyMessage"
                                class="alert alert-info"
                                style="display:none;">
                                No active students found in this batch.
                            </div>

                        </div>

                    </div>

                </div>
            </div>

        </div>

    </div>

</div>


<!-- PROMOTION CONFIRMATION MODAL -->

<div
    class="modal fade"
    id="promotionModal"
    tabindex="-1"
    aria-labelledby="promotionModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title" id="promotionModalLabel">
                    Confirm Student Promotion
                </h5>

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"
                    aria-label="Close"></button>

            </div>

            <div class="modal-body">

                <p>
                    Please review the selected students before proceeding.
                </p>

                <div class="row mb-3">

                    <div class="col-md-6">

                        <label class="form-label">
                            Current Batch
                        </label>

                        <input
                            type="text"
                            id="currentBatchName"
                            class="form-control"
                            readonly>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Destination Batch
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            id="destinationBatchId"
                            class="form-select">
                            <option value="">
                                Select Destination Batch
                            </option>
                        </select>

                    </div>

                </div>

                <h6 class="mt-4 mb-2">
                    Selected Students
                </h6>

                <div class="table-responsive">

                    <table class="table table-bordered table-sm">

                        <thead class="table-light">

                            <tr>
                                <th>Student Name</th>
                                <th>Previous Class</th>
                                <th>New Class</th>
                            </tr>

                        </thead>

                        <tbody id="confirmationStudentBody"></tbody>

                    </table>

                </div>

                <div class="alert alert-warning mt-3 mb-0">

                    <i class="fa fa-exclamation-triangle"></i>

                    Each selected student's class will increase by one,
                    and their current batch will change to the destination batch.

                    Existing student details and assessment records will remain unchanged.

                </div>

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Cancel
                </button>

                <button
                    type="button"
                    class="btn btn-success"
                    id="confirmPromotionBtn">
                    Confirm Promotion
                </button>

            </div>

        </div>

    </div>

</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {

        const programId = document.getElementById('programId').value;

        // Determine program-specific routes from the current page.

        const isLearningAdda = window.location.pathname.includes('learning_adda');

        const routePrefix = isLearningAdda ?
            'students/learning_adda/promotion/' :
            'students/school_sahyog/promotion/';

        const centersUrl = "<?= site_url(); ?>/" + routePrefix + 'get-centers';
        const batchesUrl = "<?= site_url(); ?>/" + routePrefix + 'get-batches';
        const fetchUrl = "<?= site_url(); ?>/" + routePrefix + 'fetch';
        const executeUrl = "<?= site_url(); ?>/" + routePrefix + 'execute';

        const centerSelect = document.getElementById('centerId');
        const batchSelect = document.getElementById('batchId');

        const studentSection = document.getElementById('studentSection');
        const emptyMessage = document.getElementById('emptyMessage');

        const studentTableBody = document.getElementById('studentTableBody');

        const selectAll = document.getElementById('selectAll');
        const promoteBtn = document.getElementById('promoteBtn');

        const destinationBatchSelect = document.getElementById('destinationBatchId');

        let availableBatches = [];
        let currentStudents = [];

        const csrfName = "<?= csrf_token(); ?>";
        let csrfHash = "<?= csrf_hash(); ?>";

        /*
        |--------------------------------------------------------------------------
        | COMMON AJAX FUNCTION
        |--------------------------------------------------------------------------
        */

        async function postRequest(url, data = {}) {

            const formData = new URLSearchParams();

            Object.keys(data).forEach(key => {

                if (Array.isArray(data[key])) {

                    data[key].forEach(value => {
                        formData.append(key + '[]', value);
                    });

                } else {

                    formData.append(key, data[key]);

                }

            });

            formData.append(csrfName, csrfHash);

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData.toString()
            });

            const result = await response.json();

            if (result.csrfHash) {
                csrfHash = result.csrfHash;
            }

            return result;
        }


        /*
        |--------------------------------------------------------------------------
        | LOAD CENTERS
        |--------------------------------------------------------------------------
        */

        async function loadCenters() {

            centerSelect.innerHTML = '<option value="">Loading centers...</option>';

            try {

                const result = await postRequest(centersUrl);

                centerSelect.innerHTML = '<option value="">Select Center</option>';

                if (result.status && result.centers) {

                    result.centers.forEach(center => {

                        const option = document.createElement('option');

                        option.value = center.Center_Id;
                        option.textContent = center.Center_Name;

                        centerSelect.appendChild(option);

                    });

                }

            } catch (error) {

                console.error(error);

                centerSelect.innerHTML =
                    '<option value="">Unable to load centers</option>';

                alert('Unable to load centers. Please refresh the page.');

            }

        }


        /*
        |--------------------------------------------------------------------------
        | LOAD BATCHES WHEN CENTER CHANGES
        |--------------------------------------------------------------------------
        */

        centerSelect.addEventListener('change', async function() {

            const centerId = this.value;

            batchSelect.innerHTML =
                '<option value="">Loading batches...</option>';

            batchSelect.disabled = true;

            studentSection.style.display = 'none';
            emptyMessage.style.display = 'none';

            availableBatches = [];

            if (!centerId) {

                batchSelect.innerHTML =
                    '<option value="">Select Center First</option>';

                return;

            }

            try {

                const batches = await postRequest(batchesUrl, {
                    center_id: centerId
                });

                availableBatches = Array.isArray(batches) ? batches : [];

                batchSelect.innerHTML =
                    '<option value="">Select Batch</option>';

                availableBatches.forEach(batch => {

                    const option = document.createElement('option');

                    option.value = batch.Batch_Id;
                    option.textContent = batch.Batch_Name;

                    batchSelect.appendChild(option);

                });

                batchSelect.disabled = false;

                if (availableBatches.length === 0) {

                    batchSelect.innerHTML =
                        '<option value="">No active batches available</option>';

                }

            } catch (error) {

                console.error(error);

                batchSelect.innerHTML =
                    '<option value="">Unable to load batches</option>';

            }

        });


        /*
        |--------------------------------------------------------------------------
        | FETCH STUDENTS
        |--------------------------------------------------------------------------
        */

        document.getElementById('fetchStudentsBtn').addEventListener('click', async function() {

            const centerId = centerSelect.value;
            const batchId = batchSelect.value;

            if (!centerId) {
                alert('Please select a center.');
                return;
            }

            if (!batchId) {
                alert('Please select a batch.');
                return;
            }

            this.disabled = true;
            this.innerHTML = 'Loading...';

            studentSection.style.display = 'none';
            emptyMessage.style.display = 'none';

            try {

                const result = await postRequest(fetchUrl, {
                    center_id: centerId,
                    batch_id: batchId
                });

                if (!result.status) {

                    alert(result.message || 'Unable to fetch students.');

                    return;

                }

                currentStudents = result.students || [];

                document.getElementById('totalStudents').textContent =
                    currentStudents.length;

                renderStudents();

                if (currentStudents.length === 0) {

                    emptyMessage.style.display = 'block';

                } else {

                    studentSection.style.display = 'block';

                }

            } catch (error) {

                console.error(error);

                alert('Something went wrong while fetching students.');

            } finally {

                this.disabled = false;

                this.innerHTML =
                    '<i class="fa fa-search"></i> Fetch Students';

            }

        });


        /*
        |--------------------------------------------------------------------------
        | RENDER STUDENT TABLE
        |--------------------------------------------------------------------------
        */

        function renderStudents() {

            studentTableBody.innerHTML = '';

            selectAll.checked = false;

            promoteBtn.disabled = true;

            document.getElementById('selectedStudents').textContent = 0;

            currentStudents.forEach((student, index) => {

                const assessment = student.Assessments || {};

                const row = document.createElement('tr');

                row.innerHTML = `
                <td>
                    <input
                        type="checkbox"
                        class="form-check-input student-checkbox"
                        value="${escapeHtml(student.Student_Id)}"
                        data-index="${index}"
                    >
                </td>

                <td>${escapeHtml(student.Student_Name)}</td>

                <td>Class ${escapeHtml(student.Student_Class)}</td>

                <td>${assessmentBadge(assessment.Baseline)}</td>

                <td>${assessmentBadge(assessment.Midline)}</td>

                <td>${assessmentBadge(assessment.Endline)}</td>
            `;

                studentTableBody.appendChild(row);

            });

        }


        /*
        |--------------------------------------------------------------------------
        | ASSESSMENT STATUS BADGE
        |--------------------------------------------------------------------------
        */

        function assessmentBadge(completed) {

            if (completed) {

                return '<span class="badge bg-success">Done</span>';

            }

            return '<span class="badge bg-warning text-dark">Pending</span>';

        }


        /*
        |--------------------------------------------------------------------------
        | ESCAPE HTML
        |--------------------------------------------------------------------------
        */

        function escapeHtml(value) {

            return String(value ?? '').replace(/[&<>"']/g, function(character) {

                const entities = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                };

                return entities[character];

            });

        }


        /*
        |--------------------------------------------------------------------------
        | SELECT ALL STUDENTS
        |--------------------------------------------------------------------------
        */

        selectAll.addEventListener('change', function() {

            document.querySelectorAll('.student-checkbox').forEach(checkbox => {

                checkbox.checked = this.checked;

            });

            updateSelectionCount();

        });


        /*
        |--------------------------------------------------------------------------
        | INDIVIDUAL STUDENT SELECTION
        |--------------------------------------------------------------------------
        */

        studentTableBody.addEventListener('change', function(event) {

            if (event.target.classList.contains('student-checkbox')) {

                updateSelectionCount();

            }

        });


        /*
        |--------------------------------------------------------------------------
        | UPDATE SELECTED COUNT
        |--------------------------------------------------------------------------
        */

        function updateSelectionCount() {

            const checkboxes =
                document.querySelectorAll('.student-checkbox');

            const selected =
                document.querySelectorAll('.student-checkbox:checked');

            document.getElementById('selectedStudents').textContent =
                selected.length;

            promoteBtn.disabled = selected.length === 0;

            selectAll.checked =
                checkboxes.length > 0 &&
                selected.length === checkboxes.length;

            selectAll.indeterminate =
                selected.length > 0 &&
                selected.length < checkboxes.length;

        }


        /*
        |--------------------------------------------------------------------------
        | OPEN PROMOTION MODAL
        |--------------------------------------------------------------------------
        */

        promoteBtn.addEventListener('click', function() {

            const selectedCheckboxes =
                document.querySelectorAll('.student-checkbox:checked');

            if (selectedCheckboxes.length === 0) {

                alert('Please select at least one student.');

                return;

            }

            const selectedStudents = [];

            selectedCheckboxes.forEach(checkbox => {

                const index = Number(checkbox.dataset.index);

                selectedStudents.push(currentStudents[index]);

            });

            const currentBatchId = batchSelect.value;

            const currentBatch = availableBatches.find(batch =>
                batch.Batch_Id === currentBatchId
            );

            document.getElementById('currentBatchName').value =
                currentBatch ? currentBatch.Batch_Name : '';

            destinationBatchSelect.innerHTML =
                '<option value="">Select Destination Batch</option>';

            availableBatches.forEach(batch => {

                if (batch.Batch_Id === currentBatchId) {
                    return;
                }

                const option = document.createElement('option');

                option.value = batch.Batch_Id;
                option.textContent = batch.Batch_Name;

                destinationBatchSelect.appendChild(option);

            });

            const confirmationBody =
                document.getElementById('confirmationStudentBody');

            confirmationBody.innerHTML = '';

            selectedStudents.forEach(student => {

                const currentClass = Number(student.Student_Class);

                const row = document.createElement('tr');

                row.innerHTML = `
                <td>${escapeHtml(student.Student_Name)}</td>
                <td>Class ${escapeHtml(currentClass)}</td>
                <td>Class ${escapeHtml(currentClass + 1)}</td>
            `;

                confirmationBody.appendChild(row);

            });

            const modalElement =
                document.getElementById('promotionModal');

            const modal =
                bootstrap.Modal.getOrCreateInstance(modalElement);

            modal.show();

        });


        /*
        |--------------------------------------------------------------------------
        | FINAL PROMOTION CONFIRMATION
        |--------------------------------------------------------------------------
        */

        document.getElementById('confirmPromotionBtn').addEventListener('click', async function() {

            const destinationBatchId = destinationBatchSelect.value;

            if (!destinationBatchId) {

                alert('Please select a destination batch.');

                return;

            }

            const selectedStudents = Array.from(
                document.querySelectorAll('.student-checkbox:checked')
            ).map(checkbox => checkbox.value);

            if (selectedStudents.length === 0) {

                alert('Please select at least one student.');

                return;

            }

            const confirmed = confirm(
                'Are you sure you want to promote ' +
                selectedStudents.length +
                ' selected student(s)?'
            );

            if (!confirmed) {
                return;
            }

            this.disabled = true;
            this.textContent = 'Processing...';

            try {

                const result = await postRequest(executeUrl, {
                    center_id: centerSelect.value,
                    from_batch_id: batchSelect.value,
                    to_batch_id: destinationBatchId,
                    student_ids: selectedStudents
                });

                if (result.status) {

                    alert(result.message || 'Students promoted successfully.');

                    bootstrap.Modal.getOrCreateInstance(
                        document.getElementById('promotionModal')
                    ).hide();

                    document.getElementById('fetchStudentsBtn').click();

                } else {

                    alert(result.message || 'Promotion could not be completed.');

                }

            } catch (error) {

                console.error(error);

                alert('Something went wrong while processing the promotion.');

            } finally {

                this.disabled = false;
                this.textContent = 'Confirm Promotion';

            }

        });


        // Load centers when the page opens.

        loadCenters();

    });
</script>

<?= view('includes/footer'); ?>