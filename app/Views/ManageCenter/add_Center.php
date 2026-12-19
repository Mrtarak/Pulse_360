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

              <h4 class="card-title">Center</h4>

              <form class="forms-sample" action="<?= site_url('center/store') ?>" method="post">
                <div class="row">
                  <div class="col-md-6 form-group">
                    <label>Center Name <span class="text-danger">*</span></label>
                    <input type="text" name="Center_Name" class="form-control" data-validation="name" value="<?= old('Center_Name') ?>" placeholder="Enter Center Name">
                  </div>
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
                            <?= in_array($program['Program_Id'], old('Program_Id', []) ?? []) ? 'checked' : ''; ?>>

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

                  <div class="col-md-6 form-group">
                    <label>Description <span class="text-danger">*</span></label>
                    <textarea
                      name="Center_Description"
                      class="form-control"
                      data-validation="words"
                      rows="4"
                      placeholder="Enter Description"><?= old('Center_Description') ?></textarea>
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Inaugurated By</label>
                    <input type="text" name="Center_Inaugurated_By" class="form-control" value="<?= old('Center_Inaugurated_By') ?>" placeholder="Enter Who Inaugurated">
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Opening Date</label>
                    <input type="date" name="Center_Opening_Date" class="form-control" value="<?= old('Center_Opening_Date') ?>" max="<?= date('Y-m-d') ?>">
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Address <span class="text-danger">*</span></label>
                    <input type="text" name="Center_Address" class="form-control" data-validation="words" value="<?= old('Center_Address') ?>" placeholder="Enter Address" required>
                  </div>

                  <div class="col-md-6 form-group">
                    <label>District <span class="text-danger">*</span></label>
                    <input type="text" name="Center_City" class="form-control" data-validation="name" value="<?= old('Center_City') ?>" placeholder="Enter City" required>
                  </div>

                  <div class="col-md-6 form-group">
                    <label>State <span class="text-danger">*</span></label>
                    <input type="text" name="Center_State" class="form-control" value="<?= old('Center_State') ?>" placeholder="Enter State" required>
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Pincode <span class="text-danger">*</span></label>
                    <input type="text" name="Center_Pincode" data-validation="pincode" class="form-control" value="<?= old('Center_Pincode') ?>" placeholder="Enter Pincode" required>
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Capacity</label>
                    <input type="text" name="Center_Capacity" class="form-control" value="<?= old('Center_Capacity') ?>" placeholder="Enter Capacity of Members">
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Status <span class="text-danger">*</span></label>
                    <select class="form-select" name="Center_Status">
                      <option value="">Select Status</option>
                      <option value="Active" <?= old('Center_Status') == 'Active' ? 'selected' : '' ?>>Active</option>
                      <option value="Inactive" <?= old('Center_Status') == 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                      <option value="Completed" <?= old('Center_Status') == 'Completed' ? 'selected' : '' ?>>Completed</option>
                    </select>
                  </div>

                  <div class="mt-4 d-flex justify-content-center flex-wrap gap-3">
                    <a href="<?= site_url('center') ?>" class="btn btn-light">Cancel</a>
                    <button type="submit" class="btn btn-primary me-2">Save</button>
                  </div>
              </form>

            </div>
          </div>
        </div>
      </div>

      <!-- Footer scripts -->
      <?= view('includes/footer'); ?>