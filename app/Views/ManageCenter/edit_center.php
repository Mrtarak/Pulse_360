<?= view('includes/header'); ?>
<?= view('includes/navbar'); ?>

<?php
$selectedProgramIds = old('Program_Id', $assignedProgramIds ?? []);
$selectedProgramIds = is_array($selectedProgramIds) ? $selectedProgramIds : [];
?>

<div class="container-fluid page-body-wrapper">
    <?= view('includes/sidebar'); ?>

    <div class="main-panel">
        <div class="content-wrapper">
            <div class="row">
                <div class="col-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">

                            <?= view('includes/breadcrumb'); ?>

                            <h4 class="card-title">Center</h4>
                            <p class="card-description">Edit Center</p>

                            <form class="forms-sample"
                                action="<?= site_url('center/update/' . $center['Center_Id']) ?>"
                                method="post">

                                <?= csrf_field() ?>

                                <div class="row">

                                    <!-- Center Name -->
                                    <div class="col-md-6 form-group">
                                        <label>Center Name <span class="text-danger">*</span></label>

                                        <input type="text"
                                            name="Center_Name"
                                            class="form-control"
                                            data-validation="name"
                                            value="<?= esc(old('Center_Name', $center['Center_Name'])) ?>"
                                            placeholder="Enter Center Name">
                                    </div>

                                    <!-- Select Programs -->
                                    <!-- Select Programs -->
                                    <div class="col-md-6 form-group">
                                        <label class="mb-3">Select Programs</label>

                                        <div class="border rounded p-3"
                                            style="max-height:250px; overflow-y:auto;">

                                            <?php foreach ($programs as $program): ?>

                                                <div class="d-flex align-items-center mb-3"
                                                    style="gap:10px;">

                                                    <input
                                                        type="checkbox"
                                                        name="Program_Id[]"
                                                        value="<?= esc($program['Program_Id']); ?>"
                                                        id="program_<?= esc($program['Program_Id']); ?>"
                                                        style="width:18px;height:18px;margin:0;flex-shrink:0;"
                                                        <?= in_array($program['Program_Id'], $selectedProgramIds) ? 'checked' : ''; ?>>

                                                    <label
                                                        for="program_<?= esc($program['Program_Id']); ?>"
                                                        style="margin:0;cursor:pointer;">
                                                        <?= esc($program['Program_Name']); ?>
                                                    </label>

                                                </div>

                                            <?php endforeach; ?>

                                        </div>

                                        <small class="text-muted">
                                            Select one or more programs for this center.
                                        </small>
                                    </div>

                                    <!-- Description -->
                                    <div class="col-md-6 form-group">
                                        <label>Description <span class="text-danger">*</span></label>

                                        <textarea
                                            name="Center_Description"
                                            class="form-control"
                                            data-validation="words"
                                            rows="4"
                                            placeholder="Enter Description"><?= esc(old('Center_Description', $center['Center_Description'])) ?></textarea>
                                    </div>

                                    <!-- Inaugurated By -->
                                    <div class="col-md-6 form-group">
                                        <label>Inaugurated By</label>

                                        <input type="text"
                                            name="Center_Inaugurated_By"
                                            class="form-control"
                                            data-validation="name"
                                            value="<?= esc(old('Center_Inaugurated_By', $center['Center_Inaugurated_By'])) ?>"
                                            placeholder="Enter Who Inaugurated">
                                    </div>

                                    <!-- Opening Date -->
                                    <div class="col-md-6 form-group">
                                        <label>Opening Date</label>

                                        <input type="date"
                                            name="Center_Opening_Date"
                                            class="form-control"
                                            value="<?= esc(old('Center_Opening_Date', $center['Center_Opening_Date'])) ?>"
                                            max="<?= date('Y-m-d') ?>">
                                    </div>

                                    <!-- Address -->
                                    <div class="col-md-6 form-group">
                                        <label>Address <span class="text-danger">*</span></label>

                                        <input type="text"
                                            name="Center_Address"
                                            class="form-control"
                                            data-validation="words"
                                            value="<?= esc(old('Center_Address', $center['Center_Address'])) ?>"
                                            placeholder="Enter Address">
                                    </div>

                                    <!-- District -->
                                    <div class="col-md-6 form-group">
                                        <label>District <span class="text-danger">*</span></label>

                                        <input type="text"
                                            name="Center_City"
                                            class="form-control"
                                            data-validation="name"
                                            value="<?= esc(old('Center_City', $center['Center_City'])) ?>"
                                            placeholder="Enter District">
                                    </div>

                                    <!-- State -->
                                    <div class="col-md-6 form-group">
                                        <label>State <span class="text-danger">*</span></label>

                                        <input type="text"
                                            name="Center_State"
                                            class="form-control"
                                            data-validation="name"
                                            value="<?= esc(old('Center_State', $center['Center_State'])) ?>"
                                            placeholder="Enter State">
                                    </div>

                                    <!-- Pincode -->
                                    <div class="col-md-6 form-group">
                                        <label>Pincode <span class="text-danger">*</span></label>

                                        <input type="text"
                                            name="Center_Pincode"
                                            class="form-control"
                                            data-validation="pincode"
                                            value="<?= esc(old('Center_Pincode', $center['Center_Pincode'])) ?>"
                                            placeholder="Enter Pincode">
                                    </div>

                                    <!-- Capacity -->
                                    <div class="col-md-6 form-group">
                                        <label>Capacity</label>

                                        <input type="text"
                                            name="Center_Capacity"
                                            class="form-control"
                                            value="<?= esc(old('Center_Capacity', $center['Center_Capacity'])) ?>"
                                            placeholder="Enter Capacity">
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-6 form-group">
                                        <label>Status <span class="text-danger">*</span></label>

                                        <select class="form-select" name="Center_Status">

                                            <option value="">Select Status</option>

                                            <option value="Active"
                                                <?= old('Center_Status', $center['Center_Status']) == 'Active' ? 'selected' : '' ?>>
                                                Active
                                            </option>

                                            <option value="Inactive"
                                                <?= old('Center_Status', $center['Center_Status']) == 'Inactive' ? 'selected' : '' ?>>
                                                Inactive
                                            </option>

                                            <option value="Completed"
                                                <?= old('Center_Status', $center['Center_Status']) == 'Completed' ? 'selected' : '' ?>>
                                                Completed
                                            </option>

                                        </select>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="mt-4 d-flex justify-content-center flex-wrap gap-3">

                                        <a href="<?= site_url('center') ?>" class="btn btn-light">
                                            Cancel
                                        </a>

                                        <button type="submit" class="btn btn-primary">
                                            Update Center
                                        </button>

                                    </div>

                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>

            <?= view('includes/footer'); ?>