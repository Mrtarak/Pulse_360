<?php
$today = \CodeIgniter\I18n\Time::now('Asia/Kolkata')->toDateString();
?>
<?= view('includes/header'); ?>
<?= view('includes/navbar'); ?>

<style>
    .section-heading {
        font-size: 16px;
        font-weight: 600;
        color: #1B4482;
        border-bottom: 1px solid #e5e9f2;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: 600;
        font-size: 13px;
    }

    .attendance-summary {
        display: none;
        margin-top: 25px;
    }

    .summary-card {
        border: 1px solid #e5e9f2;
        border-radius: 8px;
        padding: 18px;
        background: #fff;
        height: 100%;
    }

    .summary-card h3 {
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .summary-card p {
        margin: 0;
        color: #777;
        font-size: 13px;
    }

    #checklistDetails {
        display: none;
    }

    /* Dates having saved Daily Session Checklists */
    .flatpickr-day.marked-date {
        background: #d1e7dd !important;
        border-color: #198754 !important;
        color: #146c43 !important;
        font-weight: 700;
    }

    .flatpickr-day.marked-date:hover {
        background: #198754 !important;
        border-color: #198754 !important;
        color: #fff !important;
    }

    /* Checkbox layout */
    .checklist-options {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px 20px;
        margin-top: 15px;
    }

    .checklist-option {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 38px;
        padding: 8px 12px;
        border: 1px solid #e5e9f2;
        border-radius: 6px;
        background: #fff;
        cursor: pointer;
        margin: 0;
    }

    .checklist-option input {
        width: 16px;
        height: 16px;
        margin: 0;
        flex-shrink: 0;
        cursor: pointer;
    }

    .checklist-option label {
        margin: 0;
        font-size: 13px;
        cursor: pointer;
    }

    .checklist-option:hover {
        background: #f5f8fc;
        border-color: #1B4482;
    }

    @media (max-width: 767px) {
        .checklist-options {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 480px) {
        .checklist-options {
            grid-template-columns: 1fr;
        }
    }

    /* Daily Checklist Photo Gallery */
    .gallery-preview {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-top: 15px;
    }

    .gallery-photo {
        position: relative;
        border: 1px solid #e5e9f2;
        border-radius: 8px;
        padding: 8px;
        background: #fff;
    }

    .gallery-photo img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        border-radius: 6px;
    }

    .gallery-photo .remove-photo {
        position: absolute;
        top: 12px;
        right: 12px;
        border: none;
        border-radius: 50%;
        width: 28px;
        height: 28px;
        background: #dc3545;
        color: #fff;
        cursor: pointer;
        font-size: 16px;
        line-height: 28px;
        padding: 0;
    }

    .gallery-photo-name {
        font-size: 12px;
        margin-top: 7px;
        word-break: break-word;
    }

    .gallery-subheading {
        font-size: 14px;
        font-weight: 600;
        color: #1B4482;
        margin-top: 20px;
    }

    @media (max-width: 767px) {
        .gallery-preview {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 480px) {
        .gallery-preview {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container-fluid page-body-wrapper">

    <?= view('includes/sidebar'); ?>

    <div class="main-panel">

        <div class="content-wrapper">

            <div class="row">
                <div class="col-12">

                    <div class="card">

                        <div class="card-body">

                            <h4 class="card-title mb-4">
                                Daily Session Checklist
                            </h4>

                            <div id="alertMessage"></div>

                            <!-- FILTER SECTION -->

                            <h5 class="section-heading">
                                Session Information
                            </h5>

                            <form id="checklistFilterForm">

                                <?= csrf_field() ?>

                                <input
                                    type="hidden"
                                    id="program_id"
                                    name="program_id"
                                    value="<?= esc($program_id) ?>">

                                <div class="row">

                                    <!-- PROGRAM -->

                                    <div class="col-md-4 mb-3">

                                        <label class="form-label">
                                            Program
                                        </label>

                                        <input
                                            type="text"
                                            class="form-control"
                                            value="<?= esc($program['Program_Name']) ?>"
                                            readonly>

                                    </div>


                                    <!-- CENTER -->

                                    <div class="col-md-4 mb-3">

                                        <label class="form-label">
                                            Center <span class="text-danger">*</span>
                                        </label>

                                        <select
                                            class="form-control"
                                            id="center_id"
                                            name="center_id"
                                            required>

                                            <option value="">
                                                Loading Centers...
                                            </option>

                                        </select>

                                    </div>


                                    <!-- BATCH -->

                                    <div class="col-md-4 mb-3">

                                        <label class="form-label">
                                            Batch <span class="text-danger">*</span>
                                        </label>

                                        <select
                                            class="form-control"
                                            id="batch_id"
                                            name="batch_id"
                                            required
                                            disabled>

                                            <option value="">
                                                Select Batch
                                            </option>

                                        </select>

                                    </div>


                                    <!-- SESSION DATE -->

                                    <div class="col-md-4 mb-3">

                                        <label class="form-label">
                                            Session Date <span class="text-danger">*</span>
                                        </label>

                                        <input
                                            type="text"
                                            class="form-control"
                                            id="session_date"
                                            name="session_date"
                                            value="<?= $today ?>"
                                            required
                                            readonly>

                                    </div>


                                    <!-- TEACHER -->

                                    <div class="col-md-4 mb-3">

                                        <label class="form-label">
                                            Teacher Name
                                        </label>

                                        <input
                                            type="text"
                                            class="form-control"
                                            value="<?= esc($teacher_name) ?>"
                                            readonly>

                                    </div>

                                </div>

                                <div class="text-center mt-3">

                                    <button
                                        type="button"
                                        class="btn btn-primary"
                                        id="checkAttendanceBtn">
                                        <i class="mdi mdi-check-circle"></i>
                                        Check Attendance
                                    </button>

                                </div>

                            </form>


                            <!-- ATTENDANCE SUMMARY -->

                            <div
                                class="attendance-summary"
                                id="attendanceSummary">

                                <h5 class="section-heading">
                                    Attendance Summary
                                </h5>

                                <div class="row">

                                    <div class="col-md-3 mb-3">
                                        <div class="summary-card">
                                            <h3 id="totalStudents">0</h3>
                                            <p>Total Students</p>
                                        </div>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <div class="summary-card">
                                            <h3
                                                class="text-success"
                                                id="presentStudents">0</h3>
                                            <p>Present</p>
                                        </div>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <div class="summary-card">
                                            <h3
                                                class="text-danger"
                                                id="absentStudents">0</h3>
                                            <p>Absent</p>
                                        </div>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <div class="summary-card">
                                            <h3
                                                class="text-warning"
                                                id="leaveStudents">0</h3>
                                            <p>Leave</p>
                                        </div>
                                    </div>

                                </div>

                                <div id="attendanceStatusMessage"></div>

                            </div>


                            <!-- CHECKLIST SECTION -->


                            <div id="checklistDetails" style="display:none;">
                                <form id="dailyChecklistForm">
                                    <?= csrf_field() ?>

                                    <div class="card mt-4">

                                        <div class="card-header">
                                            <h4 class="card-title">Daily Session Checklist</h4>
                                        </div>

                                        <div class="card-body">

                                            <!-- 1. SESSION DETAILS -->
                                            <h5 class="text-primary mb-3">1. Session Details</h5>

                                            <div class="mb-3">
                                                <label class="form-label">Session Topic</label>
                                                <input type="text" name="Session_Topic"
                                                    class="form-control"
                                                    placeholder="Enter session topic">
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Session Start Time</label>
                                                    <input type="time" name="Session_Start_Time"
                                                        class="form-control">
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Session End Time</label>
                                                    <input type="time" name="Session_End_Time"
                                                        class="form-control">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Session Objective</label>
                                                <textarea name="Session_Objective"
                                                    class="form-control"
                                                    rows="3"></textarea>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Session Summary</label>
                                                <textarea name="Session_Summary"
                                                    class="form-control"
                                                    rows="3"></textarea>
                                            </div>

                                            <hr>

                                            <!-- 2. ACTIVITIES -->
                                            <h5 class="text-primary mb-3">2. Activities Conducted</h5>

                                            <div class="checklist-options">
                                                <?php foreach ($activities as $activity): ?>
                                                    <div class="checklist-option">
                                                        <input
                                                            type="checkbox"
                                                            name="activity_ids[]"
                                                            value="<?= esc($activity['Activity_Id']) ?>"
                                                            id="activity_<?= esc($activity['Activity_Id']) ?>"
                                                            class="activity-checkbox"
                                                            data-name="<?= esc($activity['Activity_Name']) ?>">

                                                        <label for="activity_<?= esc($activity['Activity_Id']) ?>">
                                                            <?= esc($activity['Activity_Name']) ?>
                                                        </label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>

                                            <!-- Other Activity Text Box -->
                                            <div class="mt-3" id="otherActivityBox" style="display: none;">
                                                <label for="other_activity_text" class="form-label">
                                                    Please specify the other activity
                                                </label>
                                                <textarea
                                                    class="form-control"
                                                    id="other_activity_text"
                                                    name="other_activity_text"
                                                    rows="3"
                                                    placeholder="Enter the activity here..."></textarea>
                                            </div>

                                            <hr>

                                            <!-- 3. DAILY UPDATES -->
                                            <h5 class="text-primary mb-3">3. Daily Updates</h5>

                                            <div class="mb-3">
                                                <label class="form-label d-block">Attendance Updated?</label>

                                                <label class="me-3">
                                                    <input type="radio" name="Attendance_Updated" value="Yes">
                                                    Yes
                                                </label>

                                                <label>
                                                    <input type="radio" name="Attendance_Updated" value="No">
                                                    No
                                                </label>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label d-block">Nutrition Provided?</label>

                                                <label class="me-3">
                                                    <input type="radio" name="Nutrition_Provided" value="Yes">
                                                    Yes
                                                </label>

                                                <label>
                                                    <input type="radio" name="Nutrition_Provided" value="No">
                                                    No
                                                </label>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Detail of Nutrition</label>
                                                <textarea name="Nutrition_Details"
                                                    class="form-control"
                                                    rows="3"></textarea>
                                            </div>

                                            <hr>

                                            <!-- 4. CHALLENGES -->
                                            <h5 class="text-primary mb-3">4. Challenges Faced</h5>

                                            <div class="checklist-options">
                                                <?php foreach ($challenges as $challenge): ?>
                                                    <div class="checklist-option">
                                                        <input
                                                            type="checkbox"
                                                            name="challenge_ids[]"
                                                            value="<?= esc($challenge['Challenge_Id']) ?>"
                                                            id="challenge_<?= esc($challenge['Challenge_Id']) ?>"
                                                            class="challenge-checkbox"
                                                            data-name="<?= esc($challenge['Challenge_Name']) ?>">

                                                        <label for="challenge_<?= esc($challenge['Challenge_Id']) ?>">
                                                            <?= esc($challenge['Challenge_Name']) ?>
                                                        </label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>

                                            <!-- Other Challenge Text Box -->
                                            <div class="mt-3" id="otherChallengeBox" style="display: none;">
                                                <label for="other_challenge_text" class="form-label">
                                                    Please specify the other challenge
                                                </label>
                                                <textarea
                                                    class="form-control"
                                                    id="other_challenge_text"
                                                    name="other_challenge_text"
                                                    rows="3"
                                                    placeholder="Enter the challenge here..."></textarea>
                                            </div>


                                            <hr>

                                            <!-- 5. REMARKS AND HELP -->
                                            <h5 class="text-primary mb-3">5. Remarks & Help Required</h5>

                                            <div class="mb-3">
                                                <label class="form-label">Remarks</label>
                                                <textarea name="Remarks"
                                                    class="form-control"
                                                    rows="3"></textarea>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Observations</label>
                                                <textarea name="Observations"
                                                    class="form-control"
                                                    rows="3"></textarea>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Other Help Required</label>
                                                <textarea name="Other_Help_Required"
                                                    class="form-control"
                                                    rows="3"></textarea>
                                            </div>

                                            <hr>

                                            <!-- 6. PHOTO GALLERY -->
                                            <h5 class="text-primary mb-3">6. Session Photo Gallery</h5>

                                            <div class="mb-3">
                                                <label for="gallery_photos" class="form-label">
                                                    Upload Session Photos
                                                </label>

                                                <input
                                                    type="file"
                                                    class="form-control"
                                                    id="gallery_photos"
                                                    name="gallery_photos[]"
                                                    accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                                    multiple>

                                                <small class="text-muted">
                                                    Maximum 6 photos per checklist. Each photo must be JPG, JPEG or PNG
                                                    and must not exceed 2 MB.
                                                </small>
                                            </div>

                                            <div id="photoCountMessage" class="text-muted small mb-2">
                                                0 of 6 photos selected.
                                            </div>

                                            <!-- Previously Saved Photos -->
                                            <div id="savedPhotosSection" style="display:none;">
                                                <h6 class="gallery-subheading">Previously Uploaded Photos</h6>
                                                <div id="savedPhotosPreview" class="gallery-preview"></div>
                                            </div>

                                            <!-- Newly Selected Photos -->
                                            <div id="newPhotosSection" style="display:none;">
                                                <h6 class="gallery-subheading">New Photos Selected</h6>
                                                <div id="newPhotosPreview" class="gallery-preview"></div>
                                            </div>

                                            <div class="text-center mt-4">

                                                <button type="button"
                                                    class="btn btn-primary"
                                                    id="saveChecklistBtn">

                                                    <i class="mdi mdi-content-save"></i>
                                                    Save Daily Session Checklist

                                                </button>

                                            </div>

                                        </div>
                                    </div>
                                </form>

                            </div>


                        </div>

                    </div>

                </div>
            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const programId = document.getElementById('program_id').value;

        const centerSelect = document.getElementById('center_id');
        const batchSelect = document.getElementById('batch_id');

        const checkButton = document.getElementById('checkAttendanceBtn');

        const attendanceSummary = document.getElementById('attendanceSummary');
        const checklistSection = document.getElementById('checklistDetails');

        const alertMessage = document.getElementById('alertMessage');
        const attendanceStatusMessage = document.getElementById('attendanceStatusMessage');

        const today = document.getElementById('session_date').value;

        let attendanceIsComplete = false;

        let checklistExists = false;


        /*
        |--------------------------------------------------------------------------
        | CSRF TOKEN
        |--------------------------------------------------------------------------
        */

        const csrfName = <?= json_encode(csrf_token()) ?>;

        let csrfHash = <?= json_encode(csrf_hash()) ?>;

        // Dates having saved Daily Session Checklists
        let markedDates = [];

        // Flatpickr calendar instance
        let checklistCalendar = null;

        // Photo gallery variables
        let selectedPhotos = [];
        let savedPhotoCount = 0;

        const maxPhotos = 6;
        const maxPhotoSize = 2 * 1024 * 1024;

        const galleryInput = document.getElementById('gallery_photos');
        const newPhotosPreview = document.getElementById('newPhotosPreview');
        const savedPhotosPreview = document.getElementById('savedPhotosPreview');
        const newPhotosSection = document.getElementById('newPhotosSection');
        const savedPhotosSection = document.getElementById('savedPhotosSection');
        const photoCountMessage = document.getElementById('photoCountMessage');

        const baseUrl = <?= json_encode(rtrim(base_url(), '/') . '/') ?>;


        /*
        |--------------------------------------------------------------------------
        | COMMON POST FUNCTION
        |--------------------------------------------------------------------------
        */

        async function postData(url, data) {

            const formData = new URLSearchParams();

            Object.keys(data).forEach(key => {
                formData.append(key, data[key]);
            });

            // Always use the latest CSRF token.
            formData.append(csrfName, csrfHash);

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData.toString()
            });

            // Get the refreshed CSRF token from the response.
            const newCsrfHash = response.headers.get('X-CSRF-TOKEN');

            if (newCsrfHash) {
                csrfHash = newCsrfHash;
            }

            if (!response.ok) {
                throw new Error('Request failed. HTTP Status: ' + response.status);
            }

            return await response.json();
        }


        /*
        |--------------------------------------------------------------------------
        | LOAD CENTERS
        |--------------------------------------------------------------------------
        */

        async function loadCenters() {

            centerSelect.innerHTML = '<option value="">Loading Centers...</option>';

            try {

                const result = await postData(
                    "<?= site_url('daily-session-checklist/get-centers') ?>", {
                        program_id: programId
                    }
                );

                centerSelect.innerHTML = '<option value="">Select Center</option>';

                if (result.status && result.centers.length > 0) {

                    result.centers.forEach(center => {

                        const option = document.createElement('option');

                        option.value = center.Center_Id;
                        option.textContent = center.Center_Name;

                        centerSelect.appendChild(option);

                    });

                } else {

                    centerSelect.innerHTML =
                        '<option value="">No Centers Available</option>';

                }

            } catch (error) {

                centerSelect.innerHTML =
                    '<option value="">Unable to Load Centers</option>';

                showAlert(error.message, 'danger');

            }

        }


        /*
        |--------------------------------------------------------------------------
        | LOAD BATCHES
        |--------------------------------------------------------------------------
        */

        centerSelect.addEventListener('change', async function() {

            const centerId = this.value;

            batchSelect.innerHTML = '<option value="">Select Batch</option>';
            batchSelect.disabled = true;

            resetAttendance();

            if (!centerId) {
                return;
            }

            try {

                const batches = await postData(
                    "<?= site_url('daily-session-checklist/get-batches') ?>", {
                        program_id: programId,
                        center_id: centerId
                    }
                );

                if (Array.isArray(batches) && batches.length > 0) {

                    batches.forEach(batch => {

                        const option = document.createElement('option');

                        option.value = batch.Batch_Id;
                        option.textContent = batch.Batch_Name;

                        batchSelect.appendChild(option);

                    });

                    batchSelect.disabled = false;

                } else {

                    batchSelect.innerHTML =
                        '<option value="">No Batches Available</option>';

                }

            } catch (error) {

                showAlert(error.message, 'danger');

            }

        });


        /*
|--------------------------------------------------------------------------
| LOAD SAVED CHECKLIST DATES
|--------------------------------------------------------------------------
*/

        async function loadChecklistDates() {

            const centerId = centerSelect.value;
            const batchId = batchSelect.value;

            // Clear previous dates.
            markedDates = [];

            if (!centerId || !batchId) {

                if (checklistCalendar) {
                    checklistCalendar.redraw();
                }

                return;
            }

            try {

                const response = await postData(
                    "<?= site_url('daily-session-checklist/get-checklist-dates') ?>", {
                        program_id: programId,
                        center_id: centerId,
                        batch_id: batchId
                    }
                );

                // Extract saved dates from the response.
                markedDates = response.map(function(item) {
                    return item.Session_Date;
                });

                // Refresh calendar highlighting.
                if (checklistCalendar) {
                    checklistCalendar.redraw();
                }

                console.log('Saved Checklist Dates:', markedDates);

            } catch (error) {

                console.error('Unable to load checklist dates:', error);

            }
        }

        /*
|--------------------------------------------------------------------------
| PHOTO GALLERY FUNCTIONS
|--------------------------------------------------------------------------
*/

        // Update the file input with the currently selected photos.
        function updatePhotoInput() {

            const dataTransfer = new DataTransfer();

            selectedPhotos.forEach(photo => {
                dataTransfer.items.add(photo);
            });

            galleryInput.files = dataTransfer.files;
        }


        // Update photo count.
        function updatePhotoCount() {

            const totalPhotos = savedPhotoCount + selectedPhotos.length;

            photoCountMessage.textContent =
                totalPhotos + ' of 6 photos used.';

        }


        // Clear newly selected photos.
        function clearNewPhotos() {

            selectedPhotos = [];

            galleryInput.value = '';

            newPhotosPreview.innerHTML = '';

            newPhotosSection.style.display = 'none';

            updatePhotoCount();

        }


        // Render newly selected photos.
        function renderNewPhotos() {

            newPhotosPreview.innerHTML = '';

            newPhotosSection.style.display =
                selectedPhotos.length > 0 ? 'block' : 'none';

            selectedPhotos.forEach((photo, index) => {

                const reader = new FileReader();

                reader.onload = function(event) {

                    const photoCard = document.createElement('div');
                    photoCard.className = 'gallery-photo';

                    const image = document.createElement('img');
                    image.src = event.target.result;
                    image.alt = photo.name;

                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.className = 'remove-photo';
                    removeButton.innerHTML = '&times;';
                    removeButton.title = 'Remove photo';

                    removeButton.addEventListener('click', function() {

                        selectedPhotos.splice(index, 1);

                        updatePhotoInput();
                        renderNewPhotos();

                    });

                    const fileName = document.createElement('div');
                    fileName.className = 'gallery-photo-name';
                    fileName.textContent = photo.name;

                    photoCard.appendChild(image);
                    photoCard.appendChild(removeButton);
                    photoCard.appendChild(fileName);

                    newPhotosPreview.appendChild(photoCard);

                };

                reader.readAsDataURL(photo);

            });

            updatePhotoCount();

        }



        // Render previously saved photos with Remove button.
        function renderSavedPhotos(photos) {

            savedPhotosPreview.innerHTML = '';

            savedPhotoCount = Array.isArray(photos) ? photos.length : 0;

            if (savedPhotoCount === 0) {

                savedPhotosSection.style.display = 'none';

                updatePhotoCount();

                return;
            }

            savedPhotosSection.style.display = 'block';

            photos.forEach(photo => {

                const photoCard = document.createElement('div');
                photoCard.className = 'gallery-photo';

                const image = document.createElement('img');

                image.src = baseUrl + String(photo.File_Path || '').replace(/^\/+/, '');
                image.alt = photo.File_Name || 'Checklist photo';

                image.onerror = function() {
                    image.alt = 'Unable to load this photo';
                };

                const fileName = document.createElement('div');
                fileName.className = 'gallery-photo-name';
                fileName.textContent = photo.File_Name || 'Uploaded photo';

                // Remove button
                const removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.className = 'btn btn-sm btn-danger mt-2';
                removeButton.textContent = 'Remove';

                removeButton.addEventListener('click', function() {

                    if (!confirm('Are you sure you want to remove this photo?')) {
                        return;
                    }

                    removeButton.disabled = true;
                    removeButton.textContent = 'Removing...';

                    postData('daily-session-checklist/delete-photo', {
                            photo_id: photo.Photo_Id
                        })
                        .then(response => {

                            if (response.status) {

                                // Remove photo card from screen
                                photoCard.remove();

                                // Update saved photo count
                                savedPhotoCount--;

                                if (savedPhotoCount === 0) {
                                    savedPhotosSection.style.display = 'none';
                                }

                                updatePhotoCount();

                                showAlert(response.message, 'success');

                            } else {

                                removeButton.disabled = false;
                                removeButton.textContent = 'Remove';

                                showAlert(
                                    response.message || 'Unable to remove photo.',
                                    'danger'
                                );
                            }

                        })
                        .catch(error => {

                            console.error('Photo deletion error:', error);

                            removeButton.disabled = false;
                            removeButton.textContent = 'Remove';

                            showAlert(
                                'Something went wrong while removing the photo.',
                                'danger'
                            );

                        });

                });

                photoCard.appendChild(image);
                photoCard.appendChild(fileName);
                photoCard.appendChild(removeButton);

                savedPhotosPreview.appendChild(photoCard);

            });

            updatePhotoCount();

        }



        // Handle newly selected photos.
        galleryInput.addEventListener('change', function() {

            const newlySelected = Array.from(this.files);

            let hasError = false;

            newlySelected.forEach(photo => {

                if (!['image/jpeg', 'image/png'].includes(photo.type)) {

                    showAlert(
                        'Only JPG, JPEG and PNG photos are allowed.',
                        'warning'
                    );

                    hasError = true;
                    return;

                }

                if (photo.size > maxPhotoSize) {

                    showAlert(
                        'Each photo must not exceed 2 MB: ' + photo.name,
                        'warning'
                    );

                    hasError = true;
                    return;

                }

                const alreadySelected = selectedPhotos.some(existing =>
                    existing.name === photo.name &&
                    existing.size === photo.size &&
                    existing.lastModified === photo.lastModified
                );

                if (!alreadySelected) {
                    selectedPhotos.push(photo);
                }

            });

            if (savedPhotoCount + selectedPhotos.length > maxPhotos) {

                showAlert(
                    'You can upload a maximum of 6 photos in total. You already have ' +
                    savedPhotoCount + ' saved photos.',
                    'warning'
                );

                selectedPhotos = selectedPhotos.slice(
                    0,
                    maxPhotos - savedPhotoCount
                );

                hasError = true;

            }

            updatePhotoInput();
            renderNewPhotos();

            if (hasError) {
                console.warn('Some selected photos were not accepted.');
            }

        });


        /*
|--------------------------------------------------------------------------
| LOAD SAVED CHECKLIST DETAILS
|--------------------------------------------------------------------------
*/

        async function loadSavedChecklist() {

            const centerId = centerSelect.value;
            const batchId = batchSelect.value;
            const sessionDate = document.getElementById('session_date').value;

            const form = document.getElementById('dailyChecklistForm');

            // Start with a clean form and gallery.
            form.reset();

            clearNewPhotos();
            renderSavedPhotos([]);

            document.getElementById('otherActivityBox').style.display = 'none';
            document.getElementById('otherChallengeBox').style.display = 'none';

            try {

                const result = await postData(
                    "<?= site_url('daily-session-checklist/get-checklist') ?>", {
                        program_id: programId,
                        center_id: centerId,
                        batch_id: batchId,
                        session_date: sessionDate
                    }
                );

                if (!result.status) {
                    showAlert(result.message || 'Unable to load checklist.', 'danger');
                    return;
                }

                // No saved record: show a blank form for a new checklist.
                if (!result.exists) {

                    checklistExists = false;

                    saveChecklistBtn.innerHTML =
                        '<i class="mdi mdi-content-save"></i> Save Daily Session Checklist';

                    return;
                }

                checklistExists = true;

                const data = result.checklist;

                // Display previously uploaded gallery photos.
                renderSavedPhotos(result.photos || []);

                // Populate normal text, time and textarea fields.
                const fields = [
                    'Session_Topic',
                    'Session_Start_Time',
                    'Session_End_Time',
                    'Session_Objective',
                    'Session_Summary',
                    'Nutrition_Details',
                    'Remarks',
                    'Observations',
                    'Other_Help_Required'
                ];

                fields.forEach(function(field) {

                    const input = form.elements.namedItem(field);

                    if (input) {
                        input.value = data[field] ?? '';
                    }

                });

                // Populate radio buttons.
                ['Attendance_Updated', 'Nutrition_Provided'].forEach(function(field) {

                    const value = data[field];

                    if (value) {

                        const radio = form.querySelector(
                            `input[name="${field}"][value="${value}"]`
                        );

                        if (radio) {
                            radio.checked = true;
                        }

                    }

                });

                // Select previously saved activities.
                (result.activity_ids || []).forEach(function(id) {

                    const checkbox = Array.from(
                        form.querySelectorAll('.activity-checkbox')
                    ).find(item => item.value === id);

                    if (checkbox) {
                        checkbox.checked = true;
                    }

                });

                // Select previously saved challenges.
                (result.challenge_ids || []).forEach(function(id) {

                    const checkbox = Array.from(
                        form.querySelectorAll('.challenge-checkbox')
                    ).find(item => item.value === id);

                    if (checkbox) {
                        checkbox.checked = true;
                    }

                });

                // Restore Other Activity details.
                const otherActivitySelected = Array.from(
                    form.querySelectorAll('.activity-checkbox')
                ).some(item =>
                    item.checked &&
                    item.dataset.name.trim().toLowerCase() === 'other'
                );

                if (otherActivitySelected) {

                    document.getElementById('otherActivityBox').style.display = 'block';

                    document.getElementById('other_activity_text').value =
                        data.Other_Activities || '';

                }

                // Restore Other Challenge details.
                const otherChallengeSelected = Array.from(
                    form.querySelectorAll('.challenge-checkbox')
                ).some(item =>
                    item.checked &&
                    item.dataset.name.trim().toLowerCase() === 'other'
                );

                if (otherChallengeSelected) {

                    document.getElementById('otherChallengeBox').style.display = 'block';

                    document.getElementById('other_challenge_text').value =
                        data.Other_Challenges || '';

                }

                saveChecklistBtn.innerHTML =
                    '<i class="mdi mdi-content-save"></i> Update Daily Session Checklist';

                console.log('Saved checklist loaded:', data);

            } catch (error) {

                console.error('Checklist loading error:', error);

                showAlert('Unable to load the saved checklist.', 'danger');

            }

        }


        /*
        |--------------------------------------------------------------------------
        | RESET ATTENDANCE DISPLAY
        |--------------------------------------------------------------------------
        */

        function resetAttendance() {

            attendanceIsComplete = false;

            attendanceSummary.style.display = 'none';
            checklistSection.style.display = 'none';

            attendanceStatusMessage.innerHTML = '';

            alertMessage.innerHTML = '';

        }


        batchSelect.addEventListener('change', function() {

            resetAttendance();

            loadChecklistDates();

        });

        document.getElementById('session_date')
            .addEventListener('change', resetAttendance);


        /*
        |--------------------------------------------------------------------------
        | CHECK ATTENDANCE
        |--------------------------------------------------------------------------
        */

        checkButton.addEventListener('click', async function() {

            const centerId = centerSelect.value;
            const batchId = batchSelect.value;
            const sessionDate = document.getElementById('session_date').value;

            resetAttendance();

            if (!centerId || !batchId || !sessionDate) {

                showAlert(
                    'Please select Center, Batch and Session Date.',
                    'warning'
                );

                return;

            }

            if (sessionDate > today) {

                showAlert(
                    'Future session dates are not allowed.',
                    'warning'
                );

                return;

            }

            checkButton.disabled = true;
            checkButton.textContent = 'Checking Attendance...';

            try {

                const result = await postData(
                    "<?= site_url('daily-session-checklist/check-attendance') ?>", {
                        program_id: programId,
                        center_id: centerId,
                        batch_id: batchId,
                        session_date: sessionDate
                    }
                );

                if (!result.status) {

                    showAlert(result.message, 'danger');

                    return;

                }

                const summary = result.summary;

                document.getElementById('totalStudents').textContent =
                    summary.total_students;

                document.getElementById('presentStudents').textContent =
                    summary.present;

                document.getElementById('absentStudents').textContent =
                    summary.absent;

                document.getElementById('leaveStudents').textContent =
                    summary.leave;

                attendanceSummary.style.display = 'block';

                if (result.attendance_complete) {

                    attendanceIsComplete = true;

                    attendanceStatusMessage.innerHTML = `
                    <div class="alert alert-success">
                        <strong>Attendance Complete!</strong><br>
                        ${result.message}
                    </div>
                `;

                    checklistSection.style.display = 'block';
                    await loadSavedChecklist();

                } else {

                    attendanceIsComplete = false;

                    let details = '';

                    if (summary.missing_count > 0) {
                        details += `<br>Missing attendance: ${summary.missing_count}`;
                    }

                    if (summary.invalid_count > 0) {
                        details += `<br>Invalid attendance: ${summary.invalid_count}`;
                    }

                    if (summary.duplicate_count > 0) {
                        details += `<br>Duplicate attendance: ${summary.duplicate_count}`;
                    }

                    attendanceStatusMessage.innerHTML = `
                    <div class="alert alert-danger">
                        <strong>Attendance Incomplete!</strong><br>
                        ${result.message}
                        ${details}
                    </div>
                `;

                    checklistSection.style.display = 'none';

                }

            } catch (error) {

                showAlert(error.message, 'danger');

            } finally {

                checkButton.disabled = false;

                checkButton.innerHTML =
                    '<i class="mdi mdi-check-circle"></i> Check Attendance';

            }

        });

        /*
|--------------------------------------------------------------------------
| SAVE DAILY SESSION CHECKLIST
|--------------------------------------------------------------------------
*/

        const saveChecklistBtn = document.getElementById('saveChecklistBtn');
        const dailyChecklistForm = document.getElementById('dailyChecklistForm');

        saveChecklistBtn.addEventListener('click', async function() {

            // Attendance must be complete before saving.
            if (!attendanceIsComplete) {
                showAlert(
                    'Please complete the attendance check before saving the checklist.',
                    'warning'
                );
                return;
            }

            // Validate the selected Other activity.
            const otherActivitySelected = Array.from(
                document.querySelectorAll('.activity-checkbox')
            ).some(item =>
                item.checked &&
                item.dataset.name.trim().toLowerCase() === 'other'
            );

            if (
                otherActivitySelected &&
                !document.getElementById('other_activity_text').value.trim()
            ) {
                showAlert('Please specify the other activity.', 'warning');
                return;
            }

            // Validate the selected Other challenge.
            const otherChallengeSelected = Array.from(
                document.querySelectorAll('.challenge-checkbox')
            ).some(item =>
                item.checked &&
                item.dataset.name.trim().toLowerCase() === 'other'
            );

            if (
                otherChallengeSelected &&
                !document.getElementById('other_challenge_text').value.trim()
            ) {
                showAlert('Please specify the other challenge.', 'warning');
                return;
            }

            // Build the checklist form data.
            const formData = new FormData(dailyChecklistForm);

            // Add the session information from the filter form.
            formData.set('program_id', programId);
            formData.set('center_id', centerSelect.value);
            formData.set('batch_id', batchSelect.value);
            formData.set(
                'session_date',
                document.getElementById('session_date').value
            );

            // Use the latest CSRF token.
            formData.set(csrfName, csrfHash);

            saveChecklistBtn.disabled = true;
            saveChecklistBtn.innerHTML =
                '<i class="mdi mdi-loading mdi-spin"></i> Saving...';

            try {

                const response = await fetch(
                    "<?= site_url('daily-session-checklist/save') ?>", {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    }
                );

                // Update the CSRF token if the server returns a refreshed one.
                const newCsrfHash = response.headers.get('X-CSRF-TOKEN');

                if (newCsrfHash) {
                    csrfHash = newCsrfHash;
                }

                const result = await response.json();

                if (!response.ok || !result.status) {
                    showAlert(
                        result.message || 'Unable to save the checklist.',
                        'danger'
                    );
                    return;
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: result.message || 'Daily Session Checklist saved successfully.',
                    confirmButtonColor: '#1B4482',
                    confirmButtonText: 'OK'
                });

                // Refresh saved checklist dates.
                await loadChecklistDates();

                // Reload the checklist so newly uploaded photos appear
                // in the Previously Uploaded Photos section.
                await loadSavedChecklist();

                // Clear the newly selected photo list.
                clearNewPhotos();

            } catch (error) {

                console.error('Checklist save error:', error);

                showAlert(
                    'An error occurred while saving the checklist. Please try again.',
                    'danger'
                );

            } finally {

                saveChecklistBtn.disabled = false;

                saveChecklistBtn.innerHTML = checklistExists ?
                    '<i class="mdi mdi-content-save"></i> Update Daily Session Checklist' :
                    '<i class="mdi mdi-content-save"></i> Save Daily Session Checklist';

            }

        });

        // Show/hide Other Challenge textbox
        document.querySelectorAll('.challenge-checkbox').forEach(function(checkbox) {

            checkbox.addEventListener('change', function() {

                const otherChallengeBox = document.getElementById('otherChallengeBox');
                const otherChallengeText = document.getElementById('other_challenge_text');

                const otherSelected = Array.from(
                    document.querySelectorAll('.challenge-checkbox')
                ).some(function(item) {
                    return item.checked &&
                        item.dataset.name.trim().toLowerCase() === 'other';
                });

                otherChallengeBox.style.display = otherSelected ? 'block' : 'none';

                if (!otherSelected) {
                    otherChallengeText.value = '';
                }
            });

        });


        // Show/hide Other Activity textbox
        document.querySelectorAll('.activity-checkbox').forEach(function(checkbox) {

            checkbox.addEventListener('change', function() {

                const otherActivityBox = document.getElementById('otherActivityBox');
                const otherActivityText = document.getElementById('other_activity_text');

                const otherSelected = Array.from(
                    document.querySelectorAll('.activity-checkbox')
                ).some(function(item) {
                    return item.checked &&
                        item.dataset.name.trim().toLowerCase() === 'other';
                });

                otherActivityBox.style.display = otherSelected ? 'block' : 'none';

                if (!otherSelected) {
                    otherActivityText.value = '';
                }
            });

        });


        /*
        |--------------------------------------------------------------------------
        | ALERT MESSAGE
        |--------------------------------------------------------------------------
        */

        function showAlert(message, type) {

            alertMessage.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show">
                ${message}
                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
                </button>
            </div>
        `;

        }


        /*
|--------------------------------------------------------------------------
| INITIALIZE DATE CALENDAR
|--------------------------------------------------------------------------
*/

        checklistCalendar = flatpickr("#session_date", {

            dateFormat: "Y-m-d",

            defaultDate: today,

            maxDate: today,

            onDayCreate: function(dObj, dStr, fp, dayElem) {

                const date = fp.formatDate(
                    dayElem.dateObj,
                    "Y-m-d"
                );

                if (markedDates.includes(date)) {

                    dayElem.classList.add("marked-date");

                }

            },

            onChange: function() {

                resetAttendance();

            }

        });


        /*
        |--------------------------------------------------------------------------
        | INITIALIZE CENTERS
        |--------------------------------------------------------------------------
        */

        loadCenters();

    });
</script>

<?= view('includes/footer'); ?>