<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->include('admin/include/head.php'); ?>
</head>

<body>
<div class="page-wrapper" id="main-wrapper"
     data-theme="blue_theme"
     data-layout="vertical"
     data-sidebartype="full"
     data-sidebar-position="fixed"
     data-header-position="fixed">

    <?= $this->include('admin/include/sidebar.php'); ?>

    <div class="body-wrapper">
        <?= $this->include('admin/include/header.php'); ?>

        <div class="container-fluid">

            <!-- PAGE HEADER -->
            <div class="card bg-light-info shadow-none">
                <div class="card-body px-4 py-3">
                    <h4 class="fw-semibold mb-2">
                        Edit Institute (<?= esc($cityname) ?>)
                    </h4>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('admin/institute/'.$alldata->cityid) ?>">
                                Institute
                            </a>
                        </li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>

            <!-- FORM CARD -->
            <div class="card">
                <div class="card-body">

                    <?= $this->include('admin/include/flash.php'); ?>

                    <form method="POST"
                          action="<?= base_url('admin/update-college') ?>"
                          enctype="multipart/form-data">

                        <!-- IDs -->
                        <input type="hidden" name="id" value="<?= $alldata->id ?>">
                        <input type="hidden" name="cityid" value="<?= $alldata->cityid ?>">

                        <div class="row">

                            <!-- INSTITUTE NAME -->
                            <div class="col-lg-6">
                                <label class="form-label">
                                    Institute Name <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="title"
                                       id="title"
                                       class="form-control"
                                       value="<?= old('title') ?? esc($alldata->collegename) ?>"
                                       required>
                            </div>

                            <!-- SLUG -->
                            <div class="col-lg-6">
                                <label class="form-label">
                                    Slug <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="slug"
                                       id="slug"
                                       class="form-control"
                                       value="<?= old('slug') ?? esc($alldata->slug) ?>"
                                       required>
                            </div>
							<?php $type = old('institute_type') ?? $alldata->institute_type; ?>

								<div class="col-lg-6 mt-3">
									<label class="form-label">
										Institute Type <span class="text-danger">*</span>
									</label>
									<select name="institute_type" class="form-control" required>
										<option value="">Select Type</option>
										<option value="college" <?= $type === 'college' ? 'selected' : '' ?>>
											College
										</option>
										<option value="university" <?= $type === 'university' ? 'selected' : '' ?>>
											University
										</option>
									</select>
								</div>

                            <!-- LOCATION -->
                            <div class="col-lg-6 mt-3">
                                <label class="form-label">
                                    Location <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="location"
                                       class="form-control"
                                       value="<?= old('location') ?? esc($alldata->location) ?>"
                                       required>
                            </div>

                            <!-- NEARBY LOCATION -->
                           <!-- DISTANCE FROM CAMPUS -->
                            <div class="col-lg-6 mt-3">
                                <label class="form-label">
                                    Distance from Campus (km) <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                    step="0.01"
                                    name="distance_from_campus"
                                    class="form-control"
                                    value="<?= old('distance_from_campus') ?? esc($alldata->distance_from_campus) ?>"
                                    placeholder="e.g. 0.5"
                                    required>
                            </div>


                            <!-- STARTING PRICE -->
                            <div class="col-lg-6 mt-3">
                                <label class="form-label">
                                    Starting Price (AED / month) <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                       name="starting_price"
                                       class="form-control"
                                       value="<?= old('starting_price') ?? esc($alldata->starting_price) ?>"
                                       required>
                            </div>

                            <!-- IMAGE -->
                            <div class="col-lg-6 mt-3">
                                <label class="form-label">
                                    Image
                                </label>
                                <input type="file"
                                       name="image"
                                       class="form-control">

                                <?php if (!empty($alldata->image)): ?>
                                    <div class="mt-2">
                                        <img src="<?= base_url('uploads/college/'.$alldata->image) ?>"
                                             width="120"
                                             class="img-thumbnail">
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- AMENITIES -->
                            <div class="col-lg-12 mt-3">
                                <label class="form-label">
                                    Standard Amenities <span class="text-danger">*</span>
                                </label>

                                <?php
                                    $selectedAmenities = old('amen_avb')
                                        ?? explode(',', $alldata->amenities);
                                ?>

                                <select name="amen_avb[]"
                                        class="select2 form-control"
                                        multiple
                                        required>
                                    <?php foreach ($allamen as $am): ?>
                                        <option value="<?= $am->id ?>"
                                            <?= in_array($am->id, $selectedAmenities) ? 'selected' : '' ?>>
                                            <?= esc($am->amenityname) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-lg-12 mb-3">
                                <hr>
                                <h4>SEO</h4>
                            </div>
                            
                            <div class="col-lg-12">
                                <div class="mb-3 form-group">
                                    <label class="form-label">
                                        Meta Title <span class="text-danger">*</span>
                                    </label>
                                    <div class="controls">
                                        <input type="text"
                                               name="meta_title"
                                               id="meta_title"
                                               class="form-control"
                                               required
                                               value="<?= old('meta_title', $alldata->meta_title ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-12">
                                <div class="mb-3 form-group">
                                    <label class="form-label">
                                        Meta Keywords <span class="text-danger">*</span>
                                    </label>
                                    <div class="controls">
                                        <input type="text"
                                               name="meta_keyword"
                                               id="meta_keyword"
                                               class="form-control"
                                               required
                                               value="<?= old('meta_keyword', $alldata->meta_keyword ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-12">
                                <div class="mb-3 form-group">
                                    <label class="form-label">
                                        Meta Description <span class="text-danger">*</span>
                                    </label>
                                    <div class="controls">
                                        <textarea name="meta_desc"
                                                  id="meta_desc"
                                                  class="form-control"
                                                  required><?= old('meta_desc', $alldata->meta_desc ?? '') ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- SUBMIT -->
                            <div class="col-lg-12 mt-4">
                                <input type="submit"
                                       class="btn btn-primary"
                                       value="Update Institute">
                                <a href="<?= base_url('admin/institute/'.$alldata->cityid) ?>"
                                   class="btn btn-secondary ms-2">
                                   Cancel
                                </a>
                            </div>

                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->include('admin/include/mobnav.php'); ?>
<?= $this->include('admin/include/footerjs.php'); ?>

<!-- SLUG SCRIPT (EDIT SAFE) -->
<script>
function generateSlug(text) {
    return text.toLowerCase().trim()
        .replace(/\s+/g, '-')
        .replace(/[^\w\-]+/g, '')
        .replace(/\-\-+/g, '-')
        .replace(/^-+/, '')
        .replace(/-+$/, '');
}

const titleInput = document.getElementById('title');
const slugInput  = document.getElementById('slug');

// treat existing slug as manual
slugInput.dataset.manual = slugInput.value ? "1" : "0";

// if slug cleared → allow auto
slugInput.addEventListener('input', function () {
    slugInput.dataset.manual = this.value.trim() === '' ? "0" : "1";
});

// auto slug only if not manual
titleInput.addEventListener('input', function () {
    if (slugInput.dataset.manual === "0") {
        slugInput.value = generateSlug(this.value);
    }
});
</script>

</body>
</html>
