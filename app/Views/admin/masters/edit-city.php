<!DOCTYPE html>
<html lang="en">
  <head>
    <?php echo $this->include('admin/include/head.php'); ?>
  </head>
  <body>
    
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme"  data-layout="vertical" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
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
                  <h4 class="fw-semibold mb-8">Update City</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted " href="<?php echo base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Update City</li>
                    </ol>
                  </nav>
                </div>
                <div class="col-3">
                  
                </div>
              </div>
            </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <?php echo $this->include('admin/include/flash.php'); ?>
                    <form method="POST" action="<?php echo base_url('admin/update-city') ?>" enctype="multipart/form-data">
                    <div class="row">
                        <input type="hidden" name="cid" id="cid" required="" class="form-control" value="<?php echo $det->id ?>" aria-invalid="true">
                        <div class="col-lg-6">
                            <div class="mb-3 form-group">
                              <label class="form-label">Country <span class="text-danger">*</span></label>
                              <div class="controls">
                                <select name="country" id="country" required="" class="form-select form-control" aria-invalid="true">
                                  <option value="">Select  Country</option>
                                  <?php 
                                  foreach($allcontries as $con)
                                  {
                                      ?>
                                  <option value="<?php echo $con->id ?>" <?php if($con->id == $det->countryid) {echo 'selected';} ?>><?php echo $con->name ?></option>
                                  <?php
                                  }
                                  ?>
                                </select>
                              </div>
                              <div class="form-control-feedback">
                              </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3 form-group">
                              <label class="form-label">State <span class="text-danger">*</span></label>
                              <div class="controls">
                                <select name="state" id="statess" required="" class="form-select form-control" aria-invalid="true">
                                  <option value="">Select  State</option>
                                  <?php 
                                  foreach($allstates as $st)
                                  {
                                      ?>
                                  <option value="<?php echo $st->id ?>" <?php if($st->id == $det->stateid) {echo 'selected';} ?>><?php echo $st->name ?></option>
                                  <?php
                                  }
                                  ?>
                                </select>
                              </div>
                              <div class="form-control-feedback">
                              </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3 form-group">
                              <label class="form-label">City <span class="text-danger">*</span></label>
                              <div class="controls">
                                <input name="city" id="city" required="" class="form-control" value="<?php echo $det->cityname ?>" aria-invalid="true">
                              </div>
                              <div class="form-control-feedback">
                              </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3 form-group">
                              <label class="form-label">Slug <span class="text-danger">*</span></label>
                              <div class="controls">
                                <input name="slug" id="slug" required="" class="form-control" value="<?php echo $det->slug ?>" aria-invalid="true">
                              </div>
                              <div class="form-control-feedback">
                              </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3 form-group">
                              <label class="form-label">Icon (200x200 px) <span class="text-danger">*</span></label>
                              <div class="controls">
                                <input type="file" name="icon" id="icon"  class="form-control"  aria-invalid="true">
                              </div>
                              <div class="form-control-feedback">
                              </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
  <div class="mb-3 form-group">
    <label class="form-label">
      Total Beds Available <span class="text-danger">*</span>
    </label>
    <div class="controls">
      <input
        type="number"
        name="total_beds"
        id="total_beds"
        min="0"
        required
        class="form-control"
        value="<?= esc($det->total_beds) ?>"
        placeholder="Enter total beds">
    </div>
  </div>
</div>

                         <div class="col-lg-6">
                            <div class="mb-3 form-group">
                              <label class="form-label">Sort Order <span class="text-danger">*</span></label>
                              <div class="controls">
                                <input type="number" name="sorting" id="sorting" required="" class="form-control" value="<?php echo $det->sorting ?>" aria-invalid="true">
                              </div>
                              <div class="form-control-feedback">
                              </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3 form-group">
                              <label class="form-label">Status <span class="text-danger">*</span></label>
                              <div class="controls">
                                <select class="form-control form-select" name="status" id="status">
                                    <option value="Active" <?php if($det->status =='Active') {echo 'selected';} ?>>Active</option>
                                    <option value="Inactive" <?php if($det->status =='Inactive') {echo 'selected';} ?>>Inactive</option>
                                </select>
                              </div>
                              <div class="form-control-feedback">
                              </div>
                            </div>
                        </div>
                  <div class="col-lg-12 mb-3">
					<hr>
					<h4>SEO</h4> </div>
                        <div class="col-lg-12">
                            <div class="mb-3 form-group">
                              <label class="form-label">Meta Title <span class="text-danger">*</span></label>
                              <div class="controls">
                                <input type="text" name="meta_title" id="meta_title" required="" value="<?php echo $det->meta_title ?>" class="form-control" aria-invalid="true">
                              </div>
                              <div class="form-control-feedback">
                              </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3 form-group">
                              <label class="form-label">Meta Keywords <span class="text-danger">*</span></label>
                              <div class="controls">
                                <input type="text" name="meta_keyword" id="meta_keyword" required="" value="<?php echo $det->meta_keyword ?>" class="form-control" aria-invalid="true">
                              </div>
                              <div class="form-control-feedback">
                              </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3 form-group">
                              <label class="form-label">Meta Description <span class="text-danger">*</span></label>
                              <div class="controls">
                                <textarea name="meta_desc" id="meta_desc" required="" class="form-control"  aria-invalid="true"><?php echo $det->meta_desc ?></textarea>
                              </div>
                              <div class="form-control-feedback">
                              </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <input type="submit" class="btn btn-primary" value="Save">
                        </div>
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
	$(function(){
    $('#country').on('change',function(){
    $('#statess').empty();
        let detail = $(this).val();
        if(detail !=''){
		let formdata ={detail:detail} ;
		$.ajax({
		    url: "<?php echo base_url('get-states') ?>/"+detail,
            method: "GET",
			success : function(data){
				if(data !=''){
                    document.getElementById('statess').innerHTML=data;
                }
				
			}
		});
    }
	});
	});
</script>

<script>
$(document).ready(function () {

  $('#city').on('keyup blur', function () {
    let cityName = $(this).val();

    let slug = cityName
      .toLowerCase()
      .trim()
      .replace(/[^a-z0-9\s-]/g, '')
      .replace(/\s+/g, '-')
      .replace(/-+/g, '-');

    $('#slug').val(slug);
  });

});
</script>


  </body>
</html>