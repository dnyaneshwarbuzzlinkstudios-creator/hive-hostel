<!DOCTYPE html>
<html lang="en">

<head>
	<?php echo $this->include('admin/include/head.php'); ?>
</head>

<body>
	<!--  Body Wrapper -->
	<div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
		<!-- Sidebar Start -->
		<?php echo $this->include('admin/include/sidebar.php'); ?>
			<!--  Sidebar End -->
			<!--  Main wrapper -->
			<div class="body-wrapper">
				<!--  Header Start -->
				<?php echo $this->include('admin/include/header.php'); ?>
					<!--  Header End -->
					<div class="container-fluid">
						<div class="card bg-light-info shadow-none position-relative overflow-hidden">
							<div class="card-body px-4 py-3">
								<div class="row align-items-center">
									<div class="col-9">
										<h4 class="fw-semibold mb-8">Add Property</h4>
										<nav aria-label="breadcrumb">
											<ol class="breadcrumb">
												<li class="breadcrumb-item"><a class="text-muted " href="<?php echo base_url('admin/dashboard') ?>">Dashboard</a></li>
												<li class="breadcrumb-item" aria-current="page">Add Property</li>
											</ol>
										</nav>
									</div>
									<div class="col-3"> </div>
								</div>
							</div>
						</div>
						<div class="card">
							<div class="card-body">
								<?php echo $this->include('admin/include/flash.php'); ?>
									<form method="POST" action="<?php echo base_url('admin/create-hostel') ?>" enctype="multipart/form-data">
										<div class="row">
											<div class="col-lg-4">
												<div class="mb-3 form-group">
													<label class="form-label">Property Name <span class="text-danger">*</span></label>
													<div class="controls">
														<input name="hostelname" id="hostelname" required="" class="form-control" oninput="generateSlugFromInput()" aria-invalid="true"> </div>
												</div>
											</div>
											<div class="col-lg-4">
												<div class="mb-3 form-group">
													<label class="form-label">Property Type <span class="text-danger">*</span></label>
													<div class="controls">
														<select name="h_type" id="h_type" required="" class="form-select form-control" aria-invalid="true">
															<option value="" selected hidden>Select Type</option>
															<?php
														    foreach($alltype as $t)
														    {
														        ?>
														        <option value="<?php echo $t->id ?>"><?php echo $t->typename ?></option>
														        <?php
														    }
														    ?>
														</select>
													</div>
												</div>
											</div>
											<div class="col-lg-4">
												<div class="mb-3 form-group">
													<label class="form-label">Slug <span class="text-danger">*</span></label>
													<div class="controls">
														<input name="slug" id="slug" required="" class="form-control" aria-invalid="true"> </div>
													<div class="form-control-feedback"> </div>
												</div>
											</div>
											<div class="col-lg-4">
												<div class="mb-3 form-group">
													<label class="form-label">Front Image (650 x 900px) <span class="text-danger">*</span></label>
													<div class="controls">
														<input type="file" name="image" id="image" required="" class="form-control" aria-invalid="true"> </div>
												</div>
											</div>
											<div class="col-lg-4">
												<div class="mb-3 form-group">
													<label class="form-label">Gallery Images (1000x700px)<span class="text-danger">*</span></label>
													<div class="controls">
														<input type="file" name="gallery[]" id="gallery" multiple required="" class="form-control" aria-invalid="true"> </div>
												</div>
											</div>
											
											<div class="col-lg-4">
												<div class="mb-3 form-group">
													<label class="form-label">Start Price <span class="text-danger">*</span></label>
													<div class="controls">
														<input type="number" name="start_price" id="start_price" required class="form-control" aria-invalid="true"> </div>
												</div>
											</div>
											<div class="col-lg-4">
												<div class="mb-3 form-group">
													<label class="form-label">
														Travel / Distance Info
													</label>
													<div class="controls">
														<input type="text"
															name="travel_time"
															class="form-control"
															placeholder="e.g. 15 mins via Metro">
													</div>
												</div>
											</div>

											<!--<div class="col-lg-2">-->
											<!--	<div class="mb-3 form-group">-->
											<!--		<label class="form-label">Is Featured?</label>-->
											<!--		<div class="controls">-->
											<!--			<input type="checkbox" name="isFeatured" id="isFeatured" value="1" checked> </div>-->
											<!--	</div>-->
											<!--</div>-->
											<!--<div class="col-lg-2">-->
											<!--	<div class="mb-3 form-group">-->
											<!--		<label class="form-label">Color</label>-->
											<!--		<div class="controls">-->
											<!--			<input type="color" name="hostelcolor" id="hostelcolor" > </div>-->
											<!--	</div>-->
											<!--</div>-->
											<!--<div class="col-lg-4">-->
											<!--	<div class="mb-3 form-group">-->
											<!--		<label class="form-label">Video (Youtube Link)</label>-->
											<!--		<div class="controls">-->
											<!--			<input type="text" name="video" id="video" class="form-control"> </div>-->
											<!--	</div>-->
											<!--</div>-->
											<div class="col-lg-12">
												<div class="mb-3 form-group">
													<label class="form-label">
														Property Tags (comma separated)<span class="text-danger">*</span>
													</label>
													<div class="controls">
														<input type="text"
															name="hostel_tags"
															class="form-control"
															placeholder="Enter tags separated by commas (e.g. male, budget friendly)">
													</div>
												</div>
											</div>



											<!-- <div class="col-lg-12">
												<div class="mb-3 form-group">
													<label class="form-label">Title <span class="text-danger">*</span></label>
													<div class="controls">
													    <input type="text" name="title" id="title" required class="form-control" aria-invalid="true">
													</div>
												</div>
											</div> -->
											<!-- <div class="col-lg-12">
												<div class="mb-3 form-group">
													<label class="form-label">Sub Title <span class="text-danger">*</span></label>
													<div class="controls">
													    <textarea name="subtitle" id="subtitle" required class="form-control" aria-invalid="true"></textarea>
													</div>
												</div>
											</div> -->
									        <!-- <hr> -->
											<!-- <h4>Other Images</h4>
											<hr>
											
											
											<div class="col-lg-6">
												<div class="mb-3 form-group mb-2">
													<label class="form-label">First Image (500 x 300px)<span class="text-danger">*</span> </label>
													<div class="controls">
														<input type="file" name="image1" id="image1"  class="form-control" aria-invalid="true"> </div>
												</div>
											</div>
											
											<div class="col-lg-6">
												<div class="mb-3 form-group mb-2">
													<label class="form-label">Second Image (500 x 300px)<span class="text-danger">*</span> </label>
													<div class="controls">
														<input type="file" name="image2" id="image2"  class="form-control" aria-invalid="true"> </div>
												</div>
											</div> -->
											<!--<div class="col-lg-4">-->
											<!--	<div class="mb-3 form-group mb-2">-->
											<!--		<label class="form-label">Third Image (500 x 300px)<span class="text-danger">*</span> </label>-->
											<!--		<div class="controls">-->
											<!--			<input type="file" name="image3" id="image3"  class="form-control" aria-invalid="true"> </div>-->
											<!--	</div>-->
											<!--</div>-->
											<hr>
											<div class="col-lg-12">
												<div class="mb-3 form-group">
													<label class="form-label">Standard Amenities<span class="text-danger">*</span></label>
													<div class="controls">
														<select name="amen_avb[]" id="amen_avb" required="" class="select2 form-select form-control" multiple="multiple" aria-invalid="true">
															<?php
                                                              foreach($allamen as $am)
                                                              {
                                                                  ?>
																<option value="<?php echo $am->id ?>">
																	<?php echo $am->amenityname ?>
																</option>
																<?php
                                                              }
                                                              ?>
														</select>
													</div>
												</div>
											</div>
											<div class="col-lg-12">
												<div class="mb-3 form-group">
													<label class="form-label">About the Property<span class="text-danger">*</span></label>
													<div class="controls">
														<textarea name="description" id="editor" required class="form-control" aria-invalid="true"></textarea>
													</div>
												</div>
											</div>
											<div class="col-lg-12 mb-3">
												<hr>
												<h4>Property Location</h4> </div>
											<div class="col-lg-4">
												<div class="mb-3 form-group">
													<label class="form-label">City <span class="text-danger">*</span></label>
													<div class="controls">
														<select name="h_city" id="city" required="" class="form-select form-control" aria-invalid="true">
															<option value="" selected hidden>Select City</option>
															<?php 
                                                              foreach($allcity as $ci)
                                                              {
                                                                  ?>
																<option value="<?php echo $ci->id ?>">
																	<?php echo $ci->cityname ?>
																</option>
																<?php
                                                              }
                                                              ?>
														</select>
													</div>
													<div class="form-control-feedback"> </div>
												</div>
											</div>
											<div class="col-lg-4">
											
												<div class="mb-3 form-group">
													<label class="form-label">Locality <span class="text-danger">*</span></label>
													<div class="controls">
													    <select name="h_locality[]" id="locality" required="" class="select2 form-select form-control" multiple="multiple" aria-invalid="true">
															
														</select>
													</div>
												</div>
											</div>
										
											<div class="col-lg-4">
												<div class="mb-3 form-group">
													<label class="form-label">Address <span class="text-danger">*</span></label>
													<div class="controls">
														<input name="h_address" id="address" required="" class="form-control" aria-invalid="true"> </div>
												</div>
											</div>
											<div class="col-lg-12">
												<div class="mb-3 form-group">
													<label class="form-label">Map Url <span class="text-danger">*</span></label>
													<div class="controls">
														<input name="map_url" id="map_url" required="" class="form-control" aria-invalid="true"> </div>
												</div>
											</div>
										
											<!-- <div class="col-lg-6">
												<div class="mb-3 form-group">
													<label class="form-label">Latitude <span class="text-danger">*</span></label>
													<div class="controls">
														<input name="h_lat" id="h_lat" required="" class="form-control" aria-invalid="true"> </div>
												</div>
											</div>
											<div class="col-lg-6">
												<div class="mb-3 form-group">
													<label class="form-label">Longitude <span class="text-danger">*</span></label>
													<div class="controls">
														<input name="h_lon" id="h_lon" required="" class="form-control" aria-invalid="true"> </div>
												</div>
											</div> -->
											<!-- <div class="col-lg-12 mb-3">
												<hr>
												<h4>Brochure</h4> 
											</div>
											<div class="col-lg-6">
                                                <div class="mb-3 form-group">
                                                    <label class="form-label">Add Brochure <span class="text-danger">*</span></label>
                                                    <div class="controls">
                                                        <input type="file" name="brochure" id="brochure" class="form-control" accept="application/pdf">
                                                    </div>
                                                    <div class="form-control-feedback"></div>
                                                </div>
                                            
                                            </div> -->
											<div class="col-lg-12 mb-3">
												<hr>
												<h4>SEO</h4> </div>
											<div class="col-lg-12">
												<div class="mb-3 form-group">
													<label class="form-label">Meta Title <span class="text-danger">*</span></label>
													<div class="controls">
														<input type="text" name="meta_title" id="meta_title" required="" class="form-control" aria-invalid="true"> </div>
													<div class="form-control-feedback"> </div>
												</div>
											</div>
											<div class="col-lg-12">
												<div class="mb-3 form-group">
													<label class="form-label">Meta Keywords <span class="text-danger">*</span></label>
													<div class="controls">
														<input type="text" name="meta_keyword" id="meta_keyword" required="" class="form-control" aria-invalid="true"> </div>
													<div class="form-control-feedback"> </div>
												</div>
											</div>
											<div class="col-lg-12">
												<div class="mb-3 form-group">
													<label class="form-label">Meta Description <span class="text-danger">*</span></label>
													<div class="controls">
														<textarea name="meta_description" id="meta_description" required="" class="form-control" aria-invalid="true"></textarea>
													</div>
													<div class="form-control-feedback"> </div>
												</div>
											</div>
											<div class="col-lg-12">
												<input type="submit" class="btn btn-primary" value="Save"> </div>
										</div>
									</form>
							</div>
						</div>
					</div>
			</div>
	</div>
	<!--  Mobilenavbar -->
	<?php echo $this->include('admin/include/mobnav.php'); ?>
		<!--  Import Js Files -->
		<?php echo $this->include('admin/include/footerjs.php'); ?>
			<script>
			$(function() {
				$('#city').on('change', function() {
					$('#locality').empty();
					let detail = $(this).val();
					if(detail != '') {
						let formdata = {
							detail: detail
						};
						$.ajax({
							url: "<?php echo base_url('get-citywise-locality') ?>/" + detail,
							method: "GET",
							success: function(data) {
								if(data != '') {
									document.getElementById('locality').innerHTML = data;
								}
							}
						});
					}
				});
			});
			$(function() {
				$('#city').on('change', function() {
					$('#institute').empty();
					let detail = $(this).val();
					if(detail != '') {
						let formdata = {
							detail: detail
						};
						$.ajax({
							url: "<?php echo base_url('get-citywise-institute') ?>/" + detail,
							method: "GET",
							success: function(data) {
								if(data != '') {
									document.getElementById('institute').innerHTML = data;
								}
							}
						});
					}
				});
			});
			</script>
			<script>
                CKEDITOR.replace('editor');
            </script>
            <!-- JavaScript for slug generation -->
            <script>
                // Function to convert a string to slug format
                function generateSlug(text) {
                    return text
                        .toLowerCase()                   // Convert to lowercase
                        .replace(/\s+/g, '-')             // Replace spaces with hyphens
                        .replace(/[^\w\-]+/g, '')         // Remove non-word characters
                        .replace(/\-\-+/g, '-')           // Replace multiple hyphens with one
                        .replace(/^-+/, '')               // Remove hyphen at the beginning
                        .replace(/-+$/, '');              // Remove hyphen at the end
                }
            
                // Function to be called when user types in the hostelname field
                function generateSlugFromInput() {
                    var hostelname = document.getElementById('hostelname').value;  // Get value of hostelname input field
                    var slug = generateSlug(hostelname);  // Generate slug from hostelname value
                    document.getElementById('slug').value = slug;  // Set the generated slug in the 'slug' field
                }
            </script>
			<script>
$('#hostel_tags').select2({
    tags: true,
    width: '100%',
    placeholder: 'Type tag and press Enter',
    tokenSeparators: [',', ' '],
    createTag: function (params) {
        const term = params.term.trim();
        if (term === '') {
            return null;
        }
        return {
            id: term,
            text: term,
            newTag: true
        };
    }
});
</script>

</body>

</html>