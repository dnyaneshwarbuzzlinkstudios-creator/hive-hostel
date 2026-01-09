<!DOCTYPE html>
<html lang="en">

<head>
	<?php echo $this->include('admin/include/head.php'); ?>
	<style>
	    button.btn.btn-sm.btn-danger {
    position: relative;
    top: -25px;
    left: 80px;
    width: 25px;
    height: 25px;
    border-radius: 50%;
    line-height: 15px;
    background: red;
}
	</style>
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
										<h4 class="fw-semibold mb-8">Update Property</h4>
										<nav aria-label="breadcrumb">
											<ol class="breadcrumb">
												<li class="breadcrumb-item"><a class="text-muted " href="<?php echo base_url('admin/dashboard') ?>">Dashboard</a></li>
												<li class="breadcrumb-item" aria-current="page">Update Property</li>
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
									<form method="POST" action="<?php echo base_url('admin/update-hostel') ?>" enctype="multipart/form-data">
										<div class="row">
										    <input type="hidden" name="hostelid" id="hostelid" required="" class="form-control" value="<?php echo $hosteldet->id ?>" aria-invalid="true">
											<div class="col-lg-4">
												<div class="mb-3 form-group">
													<label class="form-label">Property Name <span class="text-danger">*</span></label>
													<div class="controls">
														<input name="hostelname" id="hostelname" required="" class="form-control" value="<?php echo $hosteldet->hostelname ?>" aria-invalid="true"> </div>
												</div>
											</div>
											<div class="col-lg-4">
												<div class="mb-3 form-group">
													<label class="form-label">Property Type <span class="text-danger">*</span></label>
													<div class="controls">
													<select name="h_type" id="h_type" required class="form-select form-control">
															<option value="" hidden>Select Type</option>

															<option value="Girls Housing"
																<?= ($hosteldet->h_type == 'Girls Housing') ? 'selected' : '' ?>>
																Girls Housing
															</option>

															<option value="Boys Housing"
																<?= ($hosteldet->h_type == 'Boys Housing') ? 'selected' : '' ?>>
																Boys Housing
															</option>

															<option value="Mixed Housing"
																<?= ($hosteldet->h_type == 'Mixed Housing') ? 'selected' : '' ?>>
																Mixed Housing
															</option>
														</select>


													</div>
												</div>
											</div>
											<div class="col-lg-4">
												<div class="mb-3 form-group">
													<label class="form-label">Slug <span class="text-danger">*</span></label>
													<div class="controls">
														<input name="slug" id="slug" required="" class="form-control" value="<?php echo $hosteldet->slug ?>" aria-invalid="true"> </div>
													<div class="form-control-feedback"> </div>
												</div>
											</div>
											<div class="col-lg-4">
												<div class="mb-3 form-group">
													<label class="form-label">Front Image (650 x 900px) </label>
													<div class="controls">
														<input type="file" name="image" id="image"  class="form-control" aria-invalid="true"> </div>
												</div>
											</div>
											<div class="col-lg-4">
												<div class="mb-3 form-group">
													<label class="form-label">Gallery Images (750 x 650px)</label>
													<div class="controls">
														<input type="file" name="gallery[]" id="gallery" multiple  class="form-control" aria-invalid="true"> </div>
												</div>
											</div>
										
											
											
											<div class="col-lg-4">
												<div class="mb-3 form-group">
													<label class="form-label">Start Price</label>
													<div class="controls">
														<input type="number" name="start_price" id="start_price" value="<?php echo $hosteldet->start_price ?>" required class="form-control" aria-invalid="true"> </div>
												</div>
											</div>
											
											
										
											<div class="col-lg-4">
												<div class="mb-3 form-group">
													<label class="form-label">Status</label>
													<div class="controls">
														<select name="status" id="status" class="form-control form-select" required > 
														<option value="Active" <?php if($hosteldet->status=='Active') {echo 'selected';} ?>>Active</option>
														<option value="Inactive" <?php if($hosteldet->status=='Inactive') {echo 'selected';} ?>>Inactive</option>
														</select>
													</div>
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
														value="<?= esc($hosteldet->travel_time ?? '') ?>"
														placeholder="e.g. 15 mins via Metro">
												</div>
											</div>
										</div>

											<div class="col-lg-12">
												<div class="mb-3 form-group">
													<label class="form-label">Property Tags  (comma separated)</label>
													<div class="controls">
														<input type="text"
															name="hostel_tags"
															class="form-control"
															placeholder="Enter tags separated by commas (e.g. male, budget friendly)"
															value="<?= esc($hosteldet->hostel_tags ?? '') ?>">
													</div>
												</div>
											</div>

								            
											
											<div class="col-lg-12">
												<div class="mb-3 form-group">
													<label class="form-label">Standard Amenities</label>
													<div class="controls">
														<select name="amen_avb[]" id="amen_avb" required="" class="select2 form-select form-control" multiple="multiple" aria-invalid="true">
															<?php
                                                              foreach($allamen as $am)
                                                              {
                                                                  $selamen_avb1=$hosteldet->amen_avb;
                                                                  $selamen_avb=explode(',',$selamen_avb1);
                                                                  ?>
																<option value="<?php echo $am->id ?>" <?php if(in_array($am->id, $selamen_avb)) {echo 'selected';} ?>>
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
													<label class="form-label">About the Property</label>
													<div class="controls">
														<textarea name="description" id="editor" required class="form-control" aria-invalid="true"><?php echo $hosteldet->description ?></textarea>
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
																<option value="<?php echo $ci->id ?>" <?php if($hosteldet->h_city == $ci->id) {echo 'selected';}?>>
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
															<?php 
                                                              foreach($alllocaity as $loc)
                                                              {
                                                                  $sel_h_locality=$hosteldet->h_locality;
                                                                  $selLocality=explode(',',$sel_h_locality);
                                                                  ?>
																<option value="<?php echo $loc->id ?>" <?php if(in_array($loc->id, $selLocality)) {echo 'selected';} ?>>
																	<?php echo $loc->localityname ?>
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
													<label class="form-label">Address <span class="text-danger">*</span></label>
													<div class="controls">
														<input name="h_address" id="address" value="<?php echo $hosteldet->h_address ?>" required="" class="form-control" aria-invalid="true"> </div>
												</div>
											</div>
											<div class="col-lg-12">
												<div class="mb-3 form-group">
													<label class="form-label">Map Url <span class="text-danger">*</span></label>
													<div class="controls">
														<input name="map_url" id="map_url" required="" class="form-control" value="<?php echo $hosteldet->map_url ?>" aria-invalid="true"> </div>
												</div>
											</div>
											
                                            <hr>
											<h4>Gallery Images</h4>
											<hr>
											
											<div class="col-lg-12 mb-3">
											    <?php 
											    $gallery= $hosteldet->gallery;
											    if(!empty($gallery))
											    {
											    $galleryarray=explode(',',$gallery);
											    $c1=0;
											    
											    foreach($galleryarray as $g)
											    {
											        $c1++;
											        ?>
											        <span><button type="button" onclick="deleteImage(<?php echo $c1 ?>)" class="btn btn-sm btn-danger"><i class="fa fa-times"></i></button></span>
											        <img src="<?php echo base_url('uploads/hostels/'.$g) ?>" width="60" style="margin-right:20px">
											        
											        <?php
											        
											    }
											    }
											    ?>
											</div>
											
											<hr>
                                            
                                            
                                         
											<div class="col-lg-12 mb-3">
												<hr>
												<h4>SEO</h4> 
											</div>
    											<div class="col-lg-12">
    												<div class="mb-3 form-group">
    													<label class="form-label">Meta Title <span class="text-danger">*</span></label>
    													<div class="controls">
    														<input type="text" name="meta_title" id="meta_title" value="<?php echo $hosteldet->meta_title ?>" required="" class="form-control" aria-invalid="true"> </div>
    													<div class="form-control-feedback"> </div>
    												</div>
    											</div>
    											<div class="col-lg-12">
    												<div class="mb-3 form-group">
    													<label class="form-label">Meta Keywords <span class="text-danger">*</span></label>
    													<div class="controls">
    														<input type="text" name="meta_keyword" id="meta_keyword" value="<?php echo $hosteldet->meta_keyword ?>" required="" class="form-control" aria-invalid="true"> </div>
    													<div class="form-control-feedback"> </div>
    												</div>
    											</div>
    											<div class="col-lg-12">
    												<div class="mb-3 form-group">
    													<label class="form-label">Meta Description <span class="text-danger">*</span></label>
    													<div class="controls">
    														<textarea name="meta_description" id="meta_description" required="" class="form-control" aria-invalid="true"><?php echo $hosteldet->meta_description ?></textarea>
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
			</script>
			<script>
			    function deleteImage(count)
			    {
			        var hid=<?php echo $hosteldet->id ?>;
			        var countt=count-1;
			        $.ajax({
                        type: "GET",
                        url: "<?php echo base_url('admin/delete-gallery-image') ?>/"+countt+"/"+hid,
                        dataType: "JSON",
                        success: function (dataa) {
                            console.log(dataa);
                            if(dataa.status=1)
                            {
                                toastr.success(dataa.msg);
                                setTimeout(function() {
                                    window.location.reload();
                                }, 100);
                            }
                            else
                            {
                                toastr.error(dataa.msg);
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            console.log(textStatus, errorThrown);
                        }
                         
                    });
			    }
			</script>
			<script>
                CKEDITOR.replace('editor');
            </script>
</body>

</html>