<?= view('includes/header'); ?>

<?= view('includes/navbar'); ?>

<div class="container-fluid page-body-wrapper">

    <?= view('includes/sidebar'); ?>

    <div class="main-panel">

        <div class="content-wrapper">

            <div class="row">

                <div class="col-12 grid-margin stretch-card">

                    <div class="card">

                        <div class="card-body">

                            <?= view('includes/breadcrumb'); ?>

                            <h4 class="card-title mb-3 text-primary">
                                <i class="mdi mdi-school-outline menu-icon"></i>
                                Edit School Sahyog Student
                            </h4>

                            <form
                                method="post"
                                action="<?= base_url('students/school_sahyog/update/' . $student['SS_Stu_Id']) ?>"
                                enctype="multipart/form-data">

                                <?= csrf_field(); ?>


                                <!-- ===================================== -->
                                <!-- TABS -->
                                <!-- ===================================== -->

                                <ul class="nav nav-tabs" id="studentTabs" role="tablist">

                                    <li class="nav-item">
                                        <a class="nav-link active"
                                            id="personal-tab"
                                            data-bs-toggle="tab"
                                            href="#personal">

                                            1. Personal Info

                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link"
                                            id="education-tab"
                                            data-bs-toggle="tab"
                                            href="#education">

                                            2. Education

                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link"
                                            id="program-tab"
                                            data-bs-toggle="tab"
                                            href="#program">

                                            3. Program

                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link"
                                            id="family-tab"
                                            data-bs-toggle="tab"
                                            href="#family">

                                            4. Family

                                        </a>
                                    </li>

                                </ul>


                                <div class="tab-content mt-3">


                                    <!-- ===================================== -->
                                    <!-- PERSONAL TAB -->
                                    <!-- ===================================== -->

                                    <div class="tab-pane fade show active"
                                        id="personal"
                                        role="tabpanel">

                                        <div class="row">

                                            <div class="col-md-4 mb-3">

                                                <label>First Name</label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    data-validation="name"
                                                    name="first_name"
                                                    value="<?= esc($student['First_Name'] ?? '') ?>">

                                            </div>


                                            <div class="col-md-4 mb-3">

                                                <label>Last Name</label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    data-validation="name"
                                                    name="last_name"
                                                    value="<?= esc($student['Last_Name'] ?? '') ?>">

                                            </div>


                                            <div class="col-md-4 mb-3">

                                                <label>Gender</label>

                                                <select
                                                    class="form-control"
                                                    name="gender">

                                                    <option value="Male"
                                                        <?= ($student['Gender'] ?? '') == 'Male' ? 'selected' : '' ?>>

                                                        Male

                                                    </option>

                                                    <option value="Female"
                                                        <?= ($student['Gender'] ?? '') == 'Female' ? 'selected' : '' ?>>

                                                        Female

                                                    </option>

                                                    <option value="Other"
                                                        <?= ($student['Gender'] ?? '') == 'Other' ? 'selected' : '' ?>>

                                                        Other

                                                    </option>

                                                </select>

                                            </div>


                                            <div class="col-md-4 mb-3">

                                                <label>Date of Birth</label>

                                                <input
                                                    type="date"
                                                    class="form-control"
                                                    name="dob"
                                                    value="<?= esc($student['DOB'] ?? '') ?>"
                                                    max="<?= date('Y-m-d') ?>">

                                            </div>


                                            <div class="col-md-4 mb-3">

                                                <label>Aadhar No</label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    data-validation="aadhaar"
                                                    name="aadhar_no"
                                                    value="<?= esc($student['Aadhar_No'] ?? '') ?>">

                                            </div>


                                            <div class="col-md-4 mb-3">

                                                <label>Phone</label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    data-validation="phone"
                                                    name="phone"
                                                    value="<?= esc($student['Phone_No'] ?? '') ?>">

                                            </div>


                                            <div class="col-md-4 mb-3">

                                                <label>Email</label>

                                                <input
                                                    type="email"
                                                    class="form-control"
                                                    data-validation="email"
                                                    name="email"
                                                    value="<?= esc($student['Email_Id'] ?? '') ?>">

                                            </div>


                                            <div class="col-md-4 mb-3">

                                                <label>City / Village</label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    data-validation="name"
                                                    name="city"
                                                    value="<?= esc($student['Village_City'] ?? '') ?>">

                                            </div>


                                            <div class="col-md-4 mb-3">

                                                <label>District</label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    data-validation="name"
                                                    name="district"
                                                    value="<?= esc($student['District'] ?? '') ?>">

                                            </div>


                                            <div class="col-md-4 mb-3">

                                                <label>State</label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    data-validation="name"
                                                    name="state"
                                                    value="<?= esc($student['State'] ?? '') ?>">

                                            </div>


                                            <div class="col-md-4 mb-3">

                                                <label>Pincode</label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    data-validation="pincode"
                                                    name="pincode"
                                                    value="<?= esc($student['Pincode'] ?? '') ?>">

                                            </div>


                                            <div class="col-md-4 mb-3">

                                                <label>Nationality</label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    data-validation="name"
                                                    name="nationality"
                                                    value="<?= esc($student['Nationality'] ?? '') ?>">

                                            </div>


                                            <div class="col-md-12 mb-3">

                                                <label>Address</label>

                                                <textarea
                                                    class="form-control"
                                                    data-validation="words"
                                                    name="address"><?= esc($student['Address'] ?? '') ?></textarea>

                                            </div>


                                            <!-- Caste moved to Personal Info -->

                                            <!-- Category -->

                                            <div class="col-md-4 mb-3">

                                                <label>Category</label>

                                                <select
                                                    class="form-control"
                                                    name="Category_Id">

                                                    <option value="">Select Category</option>

                                                    <?php if (!empty($categories)): ?>

                                                        <?php foreach ($categories as $category): ?>

                                                            <option
                                                                value="<?= esc($category['Category_Id']) ?>"
                                                                <?= (
                                                                    ($student['Category_Id'] ?? '') == $category['Category_Id']
                                                                ) ? 'selected' : '' ?>>

                                                                <?= esc($category['Category_Name']) ?>

                                                            </option>

                                                        <?php endforeach; ?>

                                                    <?php endif; ?>

                                                </select>

                                            </div>


                                            <!-- ===================================== -->
                                            <!-- STUDENT PHOTO / AADHAAR -->
                                            <!-- ===================================== -->

                                            <div class="w-100"></div>


                                            <div class="row">

                                                <!-- Student Photo -->

                                                <div class="col-md-6 mb-4">

                                                    <div class="card shadow-sm border-0">

                                                        <div class="card-header bg-primary text-white text-center">

                                                            <h5 class="mb-0">

                                                                <i class="mdi mdi-account-circle"></i>

                                                                Student Photo

                                                            </h5>

                                                        </div>


                                                        <div class="card-body text-center">

                                                            <?php if (!empty($student['Photo_URL'])) : ?>

                                                                <a
                                                                    href="<?= base_url('uploads/students/photos/' . $student['Photo_URL']) ?>"
                                                                    target="_blank">

                                                                    <img
                                                                        src="<?= base_url('uploads/students/photos/' . $student['Photo_URL']) ?>"
                                                                        class="img-thumbnail shadow mb-3"
                                                                        style="width:220px;height:220px;object-fit:cover;border-radius:10px;"
                                                                        alt="Student Photo">

                                                                </a>

                                                            <?php else : ?>

                                                                <div class="text-muted py-5">

                                                                    <i class="mdi mdi-image-off mdi-48px"></i>

                                                                    <p class="mb-0">
                                                                        No Student Photo Available
                                                                    </p>

                                                                </div>

                                                            <?php endif; ?>


                                                            <input
                                                                type="file"
                                                                name="photo"
                                                                class="form-control"
                                                                accept="image/*">


                                                            <small class="text-muted">

                                                                Leave empty to keep the existing photo.

                                                            </small>

                                                        </div>

                                                    </div>

                                                </div>


                                                <!-- Aadhaar Photo -->

                                                <div class="col-md-6 mb-4">

                                                    <div class="card shadow-sm border-0">

                                                        <div class="card-header bg-success text-white text-center">

                                                            <h5 class="mb-0">

                                                                <i class="mdi mdi-card-account-details"></i>

                                                                Aadhaar Photo

                                                            </h5>

                                                        </div>


                                                        <div class="card-body text-center">

                                                            <?php if (!empty($student['Aadhar_Photo_URL'])) : ?>

                                                                <a
                                                                    href="<?= base_url('uploads/students/aadhar/' . $student['Aadhar_Photo_URL']) ?>"
                                                                    target="_blank">

                                                                    <img
                                                                        src="<?= base_url('uploads/students/aadhar/' . $student['Aadhar_Photo_URL']) ?>"
                                                                        class="img-thumbnail shadow mb-3"
                                                                        style="width:220px;height:220px;object-fit:cover;border-radius:10px;"
                                                                        alt="Aadhaar Photo">

                                                                </a>

                                                            <?php else : ?>

                                                                <div class="text-muted py-5">

                                                                    <i class="mdi mdi-image-off mdi-48px"></i>

                                                                    <p class="mb-0">
                                                                        No Aadhaar Photo Available
                                                                    </p>

                                                                </div>

                                                            <?php endif; ?>


                                                            <input
                                                                type="file"
                                                                name="aadhar_photo"
                                                                class="form-control"
                                                                accept="image/*">


                                                            <small class="text-muted">

                                                                Leave empty to keep the existing Aadhaar photo.

                                                            </small>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>


                                            <div class="col-md-12 mb-3">

                                                <label>Remarks</label>

                                                <textarea
                                                    class="form-control"
                                                    name="remarks"><?= esc($student['Remarks'] ?? '') ?></textarea>

                                            </div>

                                        </div>


                                        <div class="d-flex justify-content-end">

                                            <button
                                                type="button"
                                                class="btn btn-primary next-tab">

                                                Next

                                            </button>

                                        </div>

                                    </div>


                                    <!-- ===================================== -->
                                    <!-- EDUCATION TAB -->
                                    <!-- ===================================== -->

                                    <div class="tab-pane fade"
                                        id="education"
                                        role="tabpanel">

                                        <div class="row">

                                            <div class="col-md-6 mb-3">

                                                <label>Student Class</label>

                                                <input
                                                    type="number"
                                                    class="form-control"
                                                    name="student_class"
                                                    value="<?= esc($student['Student_Class'] ?? '') ?>">

                                            </div>


                                            <div class="col-md-6 mb-3">

                                                <label>School Name</label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    name="school_name"
                                                    value="<?= esc($student['School_Name'] ?? '') ?>">

                                            </div>


                                            <div class="col-md-6 mb-3">

                                                <label>School Type</label>

                                                <select
                                                    class="form-control"
                                                    name="school_type">

                                                    <option value="Government"
                                                        <?= ($student['School_Type'] ?? '') == 'Government' ? 'selected' : '' ?>>

                                                        Government

                                                    </option>

                                                    <option value="Private"
                                                        <?= ($student['School_Type'] ?? '') == 'Private' ? 'selected' : '' ?>>

                                                        Private

                                                    </option>

                                                </select>

                                            </div>


                                            <div class="col-md-6 mb-3">

                                                <label>School Medium</label>

                                                <select
                                                    class="form-control"
                                                    name="school_medium">

                                                    <option value="English"
                                                        <?= ($student['School_Medium'] ?? '') == 'English' ? 'selected' : '' ?>>

                                                        English

                                                    </option>

                                                    <option value="Marathi"
                                                        <?= ($student['School_Medium'] ?? '') == 'Marathi' ? 'selected' : '' ?>>

                                                        Marathi

                                                    </option>

                                                    <option value="Hindi"
                                                        <?= ($student['School_Medium'] ?? '') == 'Hindi' ? 'selected' : '' ?>>

                                                        Hindi

                                                    </option>

                                                    <option value="Bengali"
                                                        <?= ($student['School_Medium'] ?? '') == 'Bengali' ? 'selected' : '' ?>>

                                                        Bengali

                                                    </option>

                                                    <option value="Urdu"
                                                        <?= ($student['School_Medium'] ?? '') == 'Urdu' ? 'selected' : '' ?>>

                                                        Urdu

                                                    </option>

                                                </select>

                                            </div>


                                            <div class="col-md-6 mb-3">

                                                <label>Student Status</label>

                                                <select
                                                    class="form-control"
                                                    name="status">

                                                    <option value="Active"
                                                        <?= ($student['Student_Status'] ?? '') == 'Active' ? 'selected' : '' ?>>

                                                        Active

                                                    </option>

                                                    <option value="Inactive"
                                                        <?= ($student['Student_Status'] ?? '') == 'Inactive' ? 'selected' : '' ?>>

                                                        Inactive

                                                    </option>

                                                </select>

                                            </div>

                                        </div>


                                        <div class="d-flex justify-content-between">

                                            <button
                                                type="button"
                                                class="btn btn-secondary prev-tab">

                                                Previous

                                            </button>


                                            <button
                                                type="button"
                                                class="btn btn-primary next-tab">

                                                Next

                                            </button>

                                        </div>

                                    </div>


                                    <!-- ===================================== -->
                                    <!-- PROGRAM TAB -->
                                    <!-- ===================================== -->

                                    <div class="tab-pane fade"
                                        id="program"
                                        role="tabpanel">

                                        <div class="row">

                                            <div class="col-md-6 mb-3">

                                                <label>Enrollment Date</label>

                                                <input
                                                    type="date"
                                                    class="form-control"
                                                    name="enroll_date"
                                                    max="<?= date('Y-m-d') ?>"
                                                    value="<?= esc($student['Enrollment_Date'] ?? '') ?>">

                                            </div>


                                            <div class="col-md-6 mb-3">

                                                <label>Program</label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="<?= esc($student['Program_Name'] ?? '') ?>"
                                                    readonly>


                                                <input
                                                    type="hidden"
                                                    name="Program_Id"
                                                    value="<?= esc($student['Program_Id'] ?? '') ?>">

                                            </div>


                                            <div class="col-md-6 mb-3">

                                                <label>Center</label>

                                                <select
                                                    class="form-control"
                                                    name="center_id">

                                                    <?php foreach ($centers as $center): ?>

                                                        <option
                                                            value="<?= esc($center['Center_Id']) ?>"
                                                            <?= (($student['Center_Id'] ?? '') == $center['Center_Id']) ? 'selected' : '' ?>>

                                                            <?= esc($center['Center_Name']) ?>

                                                        </option>

                                                    <?php endforeach; ?>

                                                </select>

                                            </div>


                                            <div class="col-md-6 mb-3">

                                                <label>Batch</label>

                                                <select
                                                    class="form-control"
                                                    name="batch_id">

                                                    <?php foreach ($batches as $batch): ?>

                                                        <option
                                                            value="<?= esc($batch['Batch_Id']) ?>"
                                                            <?= (($student['Batch_Id'] ?? '') == $batch['Batch_Id']) ? 'selected' : '' ?>>

                                                            <?= esc($batch['Batch_Name']) ?>

                                                        </option>

                                                    <?php endforeach; ?>

                                                </select>

                                            </div>


                                            <div class="col-md-6 mb-3">

                                                <label>Program Status</label>

                                                <select
                                                    class="form-control"
                                                    name="program_status">

                                                    <option value="Active"
                                                        <?= ($student['SS_Status'] ?? '') == 'Active' ? 'selected' : '' ?>>

                                                        Active

                                                    </option>

                                                    <option value="Completed"
                                                        <?= ($student['SS_Status'] ?? '') == 'Completed' ? 'selected' : '' ?>>

                                                        Completed

                                                    </option>

                                                    <option value="Inactive"
                                                        <?= ($student['SS_Status'] ?? '') == 'Inactive' ? 'selected' : '' ?>>

                                                        Inactive

                                                    </option>

                                                </select>

                                            </div>


                                            <div class="col-md-6 mb-3">

                                                <label>Program Till</label>

                                                <input
                                                    type="date"
                                                    class="form-control"
                                                    name="prog_till"
                                                    value="<?= esc($student['Completion_Date'] ?? '') ?>">

                                            </div>

                                        </div>


                                        <div class="d-flex justify-content-between">

                                            <button
                                                type="button"
                                                class="btn btn-secondary prev-tab">

                                                Previous

                                            </button>


                                            <button
                                                type="button"
                                                class="btn btn-primary next-tab">

                                                Next

                                            </button>

                                        </div>

                                    </div>


                                    <!-- ===================================== -->
                                    <!-- FAMILY TAB -->
                                    <!-- ===================================== -->

                                    <div class="tab-pane fade"
                                        id="family"
                                        role="tabpanel">

                                        <div class="row">

                                            <!-- Guardian Name -->

                                            <div class="col-md-6 mb-3">

                                                <label>Guardian's Name</label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    data-validation="name"
                                                    name="father_name"
                                                    value="<?= esc($student['Fathers_Name'] ?? '') ?>">

                                            </div>


                                            <!-- Guardian Relation -->

                                            <div class="col-md-6 mb-3">

                                                <label>
                                                    Relation with Guardian
                                                    <span class="text-danger">*</span>
                                                </label>

                                                <select
                                                    name="Guardian_Relation"
                                                    class="form-control"
                                                    required>

                                                    <option value="">
                                                        -- Select Relation --
                                                    </option>

                                                    <option value="Father"
                                                        <?= ($student['Guardian_Relation'] ?? '') === 'Father' ? 'selected' : '' ?>>

                                                        Father

                                                    </option>

                                                    <option value="Mother"
                                                        <?= ($student['Guardian_Relation'] ?? '') === 'Mother' ? 'selected' : '' ?>>

                                                        Mother

                                                    </option>

                                                    <option value="Guardian"
                                                        <?= ($student['Guardian_Relation'] ?? '') === 'Guardian' ? 'selected' : '' ?>>

                                                        Guardian

                                                    </option>

                                                    <option value="Uncle"
                                                        <?= ($student['Guardian_Relation'] ?? '') === 'Uncle' ? 'selected' : '' ?>>

                                                        Uncle

                                                    </option>

                                                    <option value="Aunt"
                                                        <?= ($student['Guardian_Relation'] ?? '') === 'Aunt' ? 'selected' : '' ?>>

                                                        Aunt

                                                    </option>

                                                    <option value="Grandfather"
                                                        <?= ($student['Guardian_Relation'] ?? '') === 'Grandfather' ? 'selected' : '' ?>>

                                                        Grandfather

                                                    </option>

                                                    <option value="Grandmother"
                                                        <?= ($student['Guardian_Relation'] ?? '') === 'Grandmother' ? 'selected' : '' ?>>

                                                        Grandmother

                                                    </option>

                                                    <option value="Sibling"
                                                        <?= ($student['Guardian_Relation'] ?? '') === 'Sibling' ? 'selected' : '' ?>>

                                                        Sibling

                                                    </option>

                                                    <option value="Other"
                                                        <?= ($student['Guardian_Relation'] ?? '') === 'Other' ? 'selected' : '' ?>>

                                                        Other

                                                    </option>

                                                </select>

                                            </div>


                                            <!-- Guardian Contact -->

                                            <div class="col-md-6 mb-3">

                                                <label>Guardian's Contact</label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    name="father_contact"
                                                    value="<?= esc($student['Father_Contact_Number'] ?? '') ?>"
                                                    data-validation="phone">

                                            </div>


                                            <!-- Guardian Email -->

                                            <div class="col-md-6 mb-3">

                                                <label>Guardian's Email</label>

                                                <input
                                                    type="email"
                                                    class="form-control"
                                                    name="father_email"
                                                    value="<?= esc($student['Father_Email_ID'] ?? '') ?>"
                                                    data-validation="email">

                                            </div>


                                            <!-- Guardian Occupation -->

                                            <div class="col-md-6 mb-3">

                                                <label>Guardian's Occupation</label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    name="father_occupation"
                                                    value="<?= esc($student['Father_Occupation'] ?? '') ?>"
                                                    data-validation="name">

                                            </div>


                                            <!-- Force next row -->

                                            <div class="w-100"></div>


                                            <!-- Mother Name -->

                                            <div class="col-md-6 mb-3">

                                                <label>Mother's Name</label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    name="mother_name"
                                                    value="<?= esc($student['Mothers_Name'] ?? '') ?>"
                                                    data-validation="name">

                                            </div>


                                            <!-- Mother Contact -->

                                            <div class="col-md-6 mb-3">

                                                <label>Mother's Contact</label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    name="mother_contact"
                                                    value="<?= esc($student['Mother_Contact_Number'] ?? '') ?>"
                                                    data-validation="phone">

                                            </div>


                                            <!-- Mother Email -->

                                            <div class="col-md-6 mb-3">

                                                <label>Mother's Email</label>

                                                <input
                                                    type="email"
                                                    class="form-control"
                                                    name="mother_email"
                                                    value="<?= esc($student['Mother_Email_ID'] ?? '') ?>"
                                                    data-validation="email">

                                            </div>


                                            <!-- Mother Occupation -->

                                            <div class="col-md-6 mb-3">

                                                <label>Mother's Occupation</label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    name="mother_occupation"
                                                    value="<?= esc($student['Mother_Occupation'] ?? '') ?>"
                                                    data-validation="name">

                                            </div>


                                            <!-- Family Income -->

                                            <div class="col-md-6 mb-3">

                                                <label>
                                                    Family Monthly Income
                                                    <span class="text-danger">*</span>
                                                </label>

                                                <input
                                                    type="number"
                                                    class="form-control"
                                                    name="income"
                                                    value="<?= esc($student['User_Family_MonthlyIncome'] ?? $student['Family_Monthly_Income'] ?? '') ?>"
                                                    min="0"
                                                    step="1"
                                                    required>

                                            </div>


                                            <!-- Siblings -->

                                            <div class="col-md-6 mb-3">

                                                <label>
                                                    Number of Siblings
                                                    <span class="text-danger">*</span>
                                                </label>

                                                <input
                                                    type="number"
                                                    class="form-control"
                                                    name="siblings"
                                                    value="<?= esc($student['User_Siblings'] ?? '') ?>"
                                                    min="0"
                                                    required>

                                            </div>

                                        </div>


                                        <!-- ACTION BUTTONS -->

                                        <div class="d-flex justify-content-between">

                                            <button
                                                type="button"
                                                class="btn btn-secondary prev-tab">

                                                Previous

                                            </button>


                                            <div>

                                                <a
                                                    href="<?= base_url('students/school_sahyog') ?>"
                                                    class="btn btn-light">

                                                    Cancel

                                                </a>


                                                <button
                                                    type="submit"
                                                    class="btn btn-primary">

                                                    Update Student

                                                </button>

                                            </div>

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

<?= view('includes/footer'); ?>