<?= view('includes/header'); ?>
<?= view('includes/navbar'); ?>

<div class="container-fluid page-body-wrapper">

    <?= view('includes/sidebar'); ?>

    <div class="main-panel">

        <div class="content-wrapper">

            <div class="row">

                <div class="col-lg-12 grid-margin stretch-card">

                    <div class="card">

                        <div class="card-body">

                            <?= view('includes/breadcrumb'); ?>

                            <!-- Page Header -->
                            <h4 class="card-title mb-4">
                                <i class="mdi mdi-laptop menu-icon"></i>
                                Digital Shakti Student Details
                            </h4>


                            <!-- ===================================================== -->
                            <!-- TABS -->
                            <!-- ===================================================== -->

                            <ul class="nav nav-tabs"
                                id="viewStudentTabs"
                                role="tablist">

                                <li class="nav-item">

                                    <a class="nav-link active"
                                        data-bs-toggle="tab"
                                        href="#vpersonal">

                                        Personal Info

                                    </a>

                                </li>

                                <li class="nav-item">

                                    <a class="nav-link"
                                        data-bs-toggle="tab"
                                        href="#veducation">

                                        Education

                                    </a>

                                </li>

                                <li class="nav-item">

                                    <a class="nav-link"
                                        data-bs-toggle="tab"
                                        href="#vprogram">

                                        Program

                                    </a>

                                </li>

                                <li class="nav-item">

                                    <a class="nav-link"
                                        data-bs-toggle="tab"
                                        href="#vfamily">

                                        Family

                                    </a>

                                </li>

                            </ul>


                            <div class="tab-content mt-3">


                                <!-- ===================================================== -->
                                <!-- PERSONAL INFO -->
                                <!-- ===================================================== -->

                                <div class="tab-pane fade show active"
                                    id="vpersonal">

                                    <div class="row view-details">



                                        <!-- ================================================= -->
                                        <!-- DOCUMENTS -->
                                        <!-- ================================================= -->

                                        <div class="row mb-4">

                                            <!-- Student Photo -->
                                            <div class="col-md-6">

                                                <div class="card shadow-sm border-0">

                                                    <div class="card-header bg-primary text-white text-center">
                                                        <h5 class="mb-0">
                                                            <i class="mdi mdi-account-circle"></i>
                                                            Student Photo
                                                        </h5>
                                                    </div>

                                                    <div class="card-body text-center">

                                                        <?php if (!empty($student['Photo_URL'])) : ?>

                                                            <a href="<?= base_url('uploads/students/photos/' . $student['Photo_URL']) ?>"
                                                                target="_blank">
                                                                <img src="<?= base_url('uploads/students/photos/' . $student['Photo_URL']) ?>"
                                                                    class="img-thumbnail shadow mb-3"
                                                                    style="width:250px;height:250px;object-fit:cover;border-radius:10px;"
                                                                    alt="Student Photo">
                                                            </a>

                                                            <div class="mt-3">

                                                                <a href="<?= base_url('uploads/students/photos/' . $student['Photo_URL']) ?>"
                                                                    download="<?= esc($student['Photo_URL']) ?>"
                                                                    class="btn btn-success btn-sm">
                                                                    <i class="mdi mdi-download"></i> Download Photo
                                                                </a>
                                                            </div>

                                                        <?php else : ?>

                                                            <p class="text-muted mb-0">No student photo uploaded.</p>

                                                        <?php endif; ?>

                                                    </div>

                                                </div>

                                            </div>


                                            <!-- Aadhaar Photo -->
                                            <div class="col-md-6">

                                                <div class="card shadow-sm border-0">

                                                    <div class="card-header bg-success text-white text-center">
                                                        <h5 class="mb-0">
                                                            <i class="mdi mdi-card-account-details"></i>
                                                            Aadhaar Photo
                                                        </h5>
                                                    </div>

                                                    <div class="card-body text-center">

                                                        <?php if (!empty($student['Aadhar_Photo_URL'])) : ?>

                                                            <a href="<?= base_url('uploads/students/aadhar/' . $student['Aadhar_Photo_URL']) ?>"
                                                                target="_blank">
                                                                <img src="<?= base_url('uploads/students/aadhar/' . $student['Aadhar_Photo_URL']) ?>"
                                                                    class="img-thumbnail shadow mb-3"
                                                                    style="width:250px;height:250px;object-fit:cover;border-radius:10px;"
                                                                    alt="Aadhaar Photo">
                                                            </a>

                                                            <div class="mt-3">
                                                                
                                                                <a href="<?= base_url('uploads/students/aadhar/' . $student['Aadhar_Photo_URL']) ?>"
                                                                    download="<?= esc($student['Aadhar_Photo_URL']) ?>"
                                                                    class="btn btn-success btn-sm">
                                                                    <i class="mdi mdi-download"></i> Download Aadhaar
                                                                </a>
                                                            </div>

                                                        <?php else : ?>

                                                            <p class="text-muted mb-0">No Aadhaar photo uploaded.</p>

                                                        <?php endif; ?>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>



                                        <!-- ================================================= -->
                                        <!-- PERSONAL DETAILS -->
                                        <!-- ================================================= -->

                                        <div class="col-md-6 mb-2">

                                            <strong>Full Name:</strong>

                                            <?= esc(
                                                $student['First_Name'] . ' ' . $student['Last_Name']
                                            ) ?>

                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>Gender:</strong>

                                            <?= esc($student['Gender']) ?>

                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>Date of Birth:</strong>

                                            <?= esc($student['DOB']) ?>

                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>Aadhar No:</strong>

                                            <?= esc($student['Aadhar_No']) ?>

                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>Phone:</strong>

                                            <?= esc($student['Phone_No']) ?>

                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>Email:</strong>

                                            <?= esc($student['Email_Id']) ?>

                                        </div>


                                        <!-- Marital Status -->
                                        <div class="col-md-6 mb-2">

                                            <strong>Marital Status:</strong>

                                            <?= esc($student['Marital_Status'] ?? '') ?>

                                        </div>


                                        <!-- Caste -->
                                        <!-- Category -->
                                        <div class="col-md-6 mb-2">
                                            <strong>Category:</strong>
                                            <?= esc($student['Category_Name'] ?? 'Not Available') ?>
                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>Village/City:</strong>

                                            <?= esc($student['Village_City']) ?>

                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>District:</strong>

                                            <?= esc($student['District']) ?>

                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>State:</strong>

                                            <?= esc($student['State']) ?>

                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>Pincode:</strong>

                                            <?= esc($student['Pincode']) ?>

                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>Nationality:</strong>

                                            <?= esc($student['Nationality']) ?>

                                        </div>


                                        <div class="col-md-12 mb-2">

                                            <strong>Address:</strong>

                                            <?= esc($student['Address']) ?>

                                        </div>


                                        <div class="col-md-12 mb-2">

                                            <strong>Remarks:</strong>

                                            <?= esc($student['Remarks'] ?? '') ?>

                                        </div>

                                    </div>

                                </div>


                                <!-- ===================================================== -->
                                <!-- EDUCATION -->
                                <!-- ===================================================== -->

                                <div class="tab-pane fade"
                                    id="veducation">

                                    <div class="row view-details">


                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Current Education Level:
                                            </strong>

                                            <?= esc(
                                                $student['Current_Education_level']
                                            ) ?>

                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Highest Education Completed:
                                            </strong>

                                            <?= esc(
                                                $student['Highest_Education_Completed']
                                            ) ?>

                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Student Status:
                                            </strong>

                                            <?= esc(
                                                $student['Student_Status']
                                            ) ?>

                                        </div>

                                    </div>

                                </div>


                                <!-- ===================================================== -->
                                <!-- PROGRAM -->
                                <!-- ===================================================== -->

                                <div class="tab-pane fade"
                                    id="vprogram">

                                    <div class="row view-details">


                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Enrollment Date:
                                            </strong>

                                            <?= esc(
                                                $student['Enrollment_Date']
                                            ) ?>

                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Program:
                                            </strong>

                                            <?= esc(
                                                $student['Program_Name']
                                            ) ?>

                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Center:
                                            </strong>

                                            <?= esc(
                                                $student['Center_Name']
                                            ) ?>

                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Batch:
                                            </strong>

                                            <?= esc(
                                                $student['Batch_Name']
                                            ) ?>

                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Program Level:
                                            </strong>

                                            <?= esc(
                                                $student['Skill_level']
                                            ) ?>

                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Program Status:
                                            </strong>

                                            <?= esc(
                                                $student['DS_Status']
                                            ) ?>

                                        </div>


                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Completion Date:
                                            </strong>

                                            <?= esc(
                                                $student['Completion_Date']
                                            ) ?>

                                        </div>

                                    </div>

                                </div>


                                <!-- ===================================================== -->
                                <!-- FAMILY -->
                                <!-- ===================================================== -->

                                <div class="tab-pane fade"
                                    id="vfamily">

                                    <div class="row view-details">


                                        <!-- Guardian Name -->
                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Guardian Name:
                                            </strong>

                                            <?= esc(
                                                $student['Fathers_Name']
                                            ) ?>

                                        </div>


                                        <!-- Guardian Relation -->
                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Guardian Relation:
                                            </strong>

                                            <?= esc(
                                                $student['Guardian_Relation'] ?? ''
                                            ) ?>

                                        </div>


                                        <!-- Guardian Contact -->
                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Guardian Contact:
                                            </strong>

                                            <?= esc(
                                                $student['Father_Contact_Number']
                                            ) ?>

                                        </div>


                                        <!-- Guardian Email -->
                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Guardian Email:
                                            </strong>

                                            <?= esc(
                                                $student['Father_Email_ID']
                                            ) ?>

                                        </div>


                                        <!-- Guardian Occupation -->
                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Guardian Occupation:
                                            </strong>

                                            <?= esc(
                                                $student['Father_Occupation']
                                            ) ?>

                                        </div>


                                        <!-- Mother Name -->
                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Mother's Name:
                                            </strong>

                                            <?= esc(
                                                $student['Mothers_Name']
                                            ) ?>

                                        </div>


                                        <!-- Mother Contact -->
                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Mother Contact:
                                            </strong>

                                            <?= esc(
                                                $student['Mother_Contact_Number']
                                            ) ?>

                                        </div>


                                        <!-- Mother Email -->
                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Mother Email:
                                            </strong>

                                            <?= esc(
                                                $student['Mother_Email_ID']
                                            ) ?>

                                        </div>


                                        <!-- Mother Occupation -->
                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Mother Occupation:
                                            </strong>

                                            <?= esc(
                                                $student['Mother_Occupation']
                                            ) ?>

                                        </div>


                                        <!-- Family Income -->
                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Family Monthly Income:
                                            </strong>

                                            ₹<?= esc(
                                                    $student['Family_Monthly_Income']
                                                ) ?>

                                        </div>


                                        <!-- Siblings -->
                                        <div class="col-md-6 mb-2">

                                            <strong>
                                                Number of Siblings:
                                            </strong>

                                            <?= esc(
                                                $student['Sibling_Number']
                                            ) ?>

                                        </div>

                                    </div>

                                </div>

                            </div>


                            <!-- ===================================================== -->
                            <!-- ACTIONS -->
                            <!-- ===================================================== -->

                            <div class="mt-4 text-center">

                                <a href="<?= base_url('digitalshakti/edit/' . $student['DS_Stu_Id']) ?>"
                                    class="btn btn-warning btn-sm">

                                    <i class="mdi mdi-pencil"></i>
                                    Edit

                                </a>


                                <a href="<?= base_url('digitalshakti/delete/' . $student['DS_Stu_Id']) ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this student?')">

                                    <i class="mdi mdi-delete"></i>
                                    Delete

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