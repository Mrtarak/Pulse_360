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
              <h4 class="card-title mb-0">
                <i class="mdi mdi-book-open-page-variant me-2"></i>
                Add Learning Adda Students
              </h4>


              <form
                method="post"
                action="<?= base_url('students/learning_adda/store') ?>"
                enctype="multipart/form-data">

                <ul class="nav nav-tabs" id="studentTabs">

                  <li class="nav-item">
                    <a class="nav-link active"
                      data-bs-toggle="tab"
                      href="#personal">
                      1. Personal Info
                    </a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link"
                      data-bs-toggle="tab"
                      href="#education">
                      2. Education
                    </a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link"
                      data-bs-toggle="tab"
                      href="#program">
                      3. Program
                    </a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link"
                      data-bs-toggle="tab"
                      href="#family">
                      4. Family Details
                    </a>
                  </li>

                </ul>

                <div class="tab-content mt-3">

                  <!-- ===================================== -->
                  <!-- PERSONAL TAB -->
                  <!-- ===================================== -->

                  <div class="tab-pane fade show active"
                    id="personal">

                    <div class="row">

                      <div class="col-md-4 mb-3">
                        <label>First Name *</label>
                        <input
                          type="text"
                          name="first_name"
                          class="form-control"
                          data-validation="name"
                          required>
                      </div>

                      <div class="col-md-4 mb-3">
                        <label>Last Name</label>
                        <input
                          type="text"
                          name="last_name"
                          class="form-control"
                          data-validation="name">
                      </div>

                      <div class="col-md-4 mb-3">
                        <label>Gender *</label>
                        <select
                          name="gender"
                          class="form-control"
                          required>

                          <option value="">
                            Select
                          </option>

                          <option value="Male">
                            Male
                          </option>

                          <option value="Female">
                            Female
                          </option>

                          <option value="Other">
                            Other
                          </option>

                        </select>
                      </div>

                      <div class="col-md-4 mb-3">
                        <label>DOB *</label>
                        <input
                          type="date"
                          name="dob"
                          class="form-control"
                          max="<?= date('Y-m-d') ?>"
                          required>
                      </div>

                      <div class="col-md-4 mb-3">
                        <label>Aadhar No</label>
                        <input
                          type="text"
                          name="aadhar_no"
                          data-validation="aadhaar"
                          class="form-control">
                      </div>

                      <div class="col-md-4 mb-3">
                        <label>Phone</label>
                        <input
                          type="text"
                          name="phone"
                          data-validation="phone"
                          class="form-control">
                      </div>

                      <div class="col-md-4 mb-3">
                        <label>Email</label>
                        <input
                          type="email"
                          name="email"
                          data-validation="email"
                          class="form-control">
                      </div>

                      <div class="col-md-4 mb-3">
                        <label>City / Village *</label>
                        <input
                          type="text"
                          name="city"
                          data-validation="name"
                          class="form-control"
                          required>
                      </div>

                      <div class="col-md-4 mb-3">
                        <label>District *</label>
                        <input
                          type="text"
                          name="district"
                          data-validation="name"
                          class="form-control"
                          required>
                      </div>

                      <div class="col-md-4 mb-3">
                        <label>State *</label>
                        <input
                          type="text"
                          name="state"
                          data-validation="name"
                          class="form-control"
                          required>
                      </div>

                      <div class="col-md-4 mb-3">
                        <label>Pincode *</label>
                        <input
                          type="text"
                          name="pincode"
                          data-validation="pincode"
                          class="form-control"
                          required>
                      </div>

                      <div class="col-md-4 mb-3">
                        <label>Nationality *</label>
                        <input
                          type="text"
                          name="nationality"
                          data-validation="name"
                          class="form-control"
                          required>
                      </div>

                      <!-- Student Category -->
                      <div class="col-md-4 mb-3">
                        <label>
                          Category <span class="text-danger">*</span>
                        </label>

                        <select name="Category_Id" class="form-control" required>
                          <option value="">Select Category</option>

                          <?php foreach (($categories ?? []) as $category): ?>
                            <option value="<?= esc($category['Category_Id']) ?>"
                              <?= old('Category_Id') === $category['Category_Id'] ? 'selected' : '' ?>>
                              <?= esc($category['Category_Name']) ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                      </div>

                      <div class="col-md-12 mb-3">
                        <label>Address *</label>
                        <textarea
                          name="address"
                          rows="3"
                          class="form-control"
                          data-validation="words"
                          required></textarea>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label>Photo</label>
                        <input
                          type="file"
                          name="photo"
                          class="form-control">

                        <small class="text-muted">
                          Maximum file size: <strong>2 MB</strong>. Allowed formats:
                          <strong>JPG, JPEG, PNG</strong>.
                        </small>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label>Aadhar Photo</label>
                        <input
                          type="file"
                          name="aadhar_photo"
                          class="form-control">

                        <small class="text-muted">
                          Maximum file size: <strong>2 MB</strong>. Allowed formats:
                          <strong>JPG, JPEG, PNG</strong>.
                        </small>
                      </div>

                      <div class="col-md-12 mb-3">
                        <label>Remarks</label>
                        <textarea
                          name="remarks"
                          rows="3"
                          data-validation="words"
                          class="form-control"></textarea>
                      </div>

                    </div>

                    <div class="text-end">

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
                    id="education">

                    <div class="row">

                      <div class="col-md-6 mb-3">

                        <label>
                          Student Class *
                        </label>

                        <input
                          type="number"
                          name="student_class"
                          class="form-control"
                          required>

                      </div>

                      <div class="col-md-6 mb-3">

                        <label>
                          School Name *
                        </label>

                        <input
                          type="text"
                          name="school_name"
                          class="form-control"
                          required>

                      </div>

                      <div class="col-md-6 mb-3">

                        <label>
                          School Type *
                        </label>

                        <select
                          name="school_type"
                          class="form-control"
                          required>

                          <option value="">
                            Select
                          </option>

                          <option value="Government">
                            Government
                          </option>

                          <option value="Private">
                            Private
                          </option>

                        </select>

                      </div>

                      <div class="col-md-6 mb-3">

                        <label>
                          School Medium *
                        </label>

                        <select
                          name="school_medium"
                          class="form-control"
                          required>

                          <option value="">
                            Select
                          </option>

                          <option value="English">
                            English
                          </option>

                          <option value="Marathi">
                            Marathi
                          </option>

                          <option value="Hindi">
                            Hindi
                          </option>

                          <option value="Bengali">
                            Bengali
                          </option>

                          <option value="Urdu">
                            Urdu
                          </option>

                        </select>

                      </div>

                      <div class="col-md-6 mb-3">

                        <label>
                          Student Status *
                        </label>

                        <select
                          name="status"
                          class="form-control"
                          required>

                          <option value="">
                            Select
                          </option>

                          <option value="Active">
                            Active
                          </option>

                          <option value="Inactive">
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
                    id="program">

                    <div class="row">

                      <div class="col-md-6 mb-3">

                        <label>
                          Enrollment Date *
                        </label>

                        <input
                          type="date"
                          name="enroll_date"
                          class="form-control"
                          max="<?= date('Y-m-d') ?>"
                          required>

                      </div>

                      <div class="col-md-6 mb-3">

                        <label>
                          Program
                        </label>

                        <input
                          type="text"
                          class="form-control"
                          value="Learning Adda"
                          readonly>

                        <input
                          type="hidden"
                          name="Program_Id"
                          value="<?= \Config\CorePrograms::LEARNING_ADDA ?>">

                      </div>

                      <div class="col-md-6 mb-3">

                        <label>
                          Center
                        </label>

                        <select
                          name="center_id"
                          class="form-control">

                          <option value="">
                            Select Center
                          </option>

                          <?php if (!empty($centers)): ?>

                            <?php foreach ($centers as $center): ?>

                              <option value="<?= $center['Center_Id'] ?>">

                                <?= esc($center['Center_Name']) ?>

                              </option>

                            <?php endforeach; ?>

                          <?php endif; ?>

                        </select>

                      </div>

                      <div class="col-md-6 mb-3">

                        <label>
                          Batch
                        </label>

                        <select
                          name="batch_id"
                          class="form-control">

                          <option value="">
                            Select Batch
                          </option>

                          <?php if (!empty($batches)): ?>

                            <?php foreach ($batches as $batch): ?>

                              <option value="<?= $batch['Batch_Id'] ?>">

                                <?= esc($batch['Batch_Name']) ?>

                              </option>

                            <?php endforeach; ?>

                          <?php endif; ?>

                        </select>

                      </div>

                      <div class="col-md-6 mb-3">

                        <label>
                          Learning Adda Status *
                        </label>

                        <select
                          name="program_status"
                          class="form-control"
                          required>

                          <option value="">
                            Select
                          </option>

                          <option value="Active">
                            Active
                          </option>

                          <option value="Completed">
                            Completed
                          </option>

                          <option value="Inactive">
                            Inactive
                          </option>

                        </select>

                      </div>

                      <div class="col-md-6 mb-3">

                        <label>
                          Completion Date
                        </label>

                        <input
                          type="date"
                          name="prog_till"
                          class="form-control">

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
                    id="family">

                    <div class="row">

                      <!-- ================================= -->
                      <!-- GUARDIAN DETAILS -->
                      <!-- ================================= -->

                      <!-- Guardian's Name -->
                      <div class="col-md-6 mb-3">
                        <label>
                          Guardian's Name
                        </label>

                        <input
                          type="text"
                          class="form-control"
                          data-validation="name"
                          name="father_name"
                          value="<?= old('father_name') ?>">
                      </div>


                      <!-- Relation with Guardian -->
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
                            <?= old('Guardian_Relation') === 'Father' ? 'selected' : '' ?>>
                            Father
                          </option>

                          <option value="Mother"
                            <?= old('Guardian_Relation') === 'Mother' ? 'selected' : '' ?>>
                            Mother
                          </option>

                          <option value="Guardian"
                            <?= old('Guardian_Relation') === 'Guardian' ? 'selected' : '' ?>>
                            Guardian
                          </option>

                          <option value="Uncle"
                            <?= old('Guardian_Relation') === 'Uncle' ? 'selected' : '' ?>>
                            Uncle
                          </option>

                          <option value="Aunt"
                            <?= old('Guardian_Relation') === 'Aunt' ? 'selected' : '' ?>>
                            Aunt
                          </option>

                          <option value="Grandfather"
                            <?= old('Guardian_Relation') === 'Grandfather' ? 'selected' : '' ?>>
                            Grandfather
                          </option>

                          <option value="Grandmother"
                            <?= old('Guardian_Relation') === 'Grandmother' ? 'selected' : '' ?>>
                            Grandmother
                          </option>

                          <option value="Sibling"
                            <?= old('Guardian_Relation') === 'Sibling' ? 'selected' : '' ?>>
                            Sibling
                          </option>

                          <option value="Other"
                            <?= old('Guardian_Relation') === 'Other' ? 'selected' : '' ?>>
                            Other
                          </option>

                        </select>
                      </div>


                      <!-- Guardian's Contact -->
                      <div class="col-md-6 mb-3">
                        <label>
                          Guardian's Contact
                        </label>

                        <input
                          type="text"
                          class="form-control"
                          data-validation="phone"
                          name="father_contact"
                          value="<?= old('father_contact') ?>">
                      </div>


                      <!-- Guardian's Email -->
                      <div class="col-md-6 mb-3">
                        <label>
                          Guardian's Email
                        </label>

                        <input
                          type="email"
                          class="form-control"
                          data-validation="email"
                          name="father_email"
                          value="<?= old('father_email') ?>">
                      </div>


                      <!-- Guardian's Occupation -->
                      <div class="col-md-6 mb-3">
                        <label>
                          Guardian's Occupation
                        </label>

                        <input
                          type="text"
                          class="form-control"
                          data-validation="name"
                          name="father_occupation"
                          value="<?= old('father_occupation') ?>">
                      </div>


                      <!-- Force Mother Name to next row -->
                      <div class="w-100"></div>


                      <!-- ================================= -->
                      <!-- MOTHER DETAILS -->
                      <!-- ================================= -->

                      <!-- Mother's Name -->
                      <div class="col-md-6 mb-3">
                        <label>
                          Mother's Name
                        </label>

                        <input
                          type="text"
                          class="form-control"
                          name="mother_name"
                          data-validation="name"
                          value="<?= old('mother_name') ?>">
                      </div>


                      <!-- Mother's Contact -->
                      <div class="col-md-6 mb-3">
                        <label>
                          Mother's Contact
                        </label>

                        <input
                          type="text"
                          class="form-control"
                          data-validation="phone"
                          name="mother_contact"
                          value="<?= old('mother_contact') ?>">
                      </div>


                      <!-- Mother's Email -->
                      <div class="col-md-6 mb-3">
                        <label>
                          Mother's Email
                        </label>

                        <input
                          type="email"
                          class="form-control"
                          data-validation="email"
                          name="mother_email"
                          value="<?= old('mother_email') ?>">
                      </div>


                      <!-- Mother's Occupation -->
                      <div class="col-md-6 mb-3">
                        <label>
                          Mother's Occupation
                        </label>

                        <input
                          type="text"
                          class="form-control"
                          data-validation="name"
                          name="mother_occupation"
                          value="<?= old('mother_occupation') ?>">
                      </div>


                      <!-- Family Monthly Income -->
                      <div class="col-md-6 mb-3">
                        <label>
                          Family Monthly Income
                          <span class="text-danger">*</span>
                        </label>

                        <input
                          type="number"
                          class="form-control"
                          name="income"
                          value="<?= old('income') ?>"
                          min="0"
                          step="1"
                          required>
                      </div>


                      <!-- Number of Siblings -->
                      <div class="col-md-6 mb-3">
                        <label>
                          Number of Siblings
                          <span class="text-danger">*</span>
                        </label>

                        <input
                          type="number"
                          class="form-control"
                          name="siblings"
                          value="<?= old('siblings') ?>"
                          min="0"
                          required>
                      </div>

                    </div>


                    <!-- ================================= -->
                    <!-- FAMILY NAVIGATION -->
                    <!-- ================================= -->

                    <div class="d-flex justify-content-between">

                      <button
                        type="button"
                        class="btn btn-secondary prev-tab">
                        Previous
                      </button>

                      <div>

                        <a
                          href="<?= base_url('students/learning_adda') ?>"
                          class="btn btn-light">
                          Cancel
                        </a>

                        <button
                          type="submit"
                          class="btn btn-primary">
                          Save Student
                        </button>

                      </div>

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

<?= view('includes/footer'); ?>