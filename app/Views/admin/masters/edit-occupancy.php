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
                  <h4 class="fw-semibold mb-8">Update Occupancy</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted " href="<?php echo base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Update Occupancy</li>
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
                    <form method="POST" action="<?php echo base_url('admin/update-occupancy') ?>" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-lg-4">
                        <div class="row">    
                        <div class="col-lg-12">
                            <div class="mb-3 form-group">
                              <label class="form-label">Occupancy Name <span class="text-danger">*</span></label>
                              <div class="controls">
                                <input type="hidden" name="bid" id="bid" value="<?php echo $det->id ?>" required="" class="form-control" aria-invalid="true">
                                <input name="occname" id="occname" required="" value="<?php echo $det->occname ?>" class="form-control" aria-invalid="true">
                              </div>
                              <div class="form-control-feedback">
                              </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3 form-group">
                              <label class="form-label">Icon </label>
                              <div class="controls">
                                <input type="file" name="icon" id="icon"  class="form-control" aria-invalid="true">
                              </div>
                              <div class="form-control-feedback">
                              </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3 form-group">
                                <label class="form-label">
                                    Room Features
                                    <small class="text-muted">(comma separated)</small>
                                </label>
                                <textarea
                                    name="features"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Private Room, Study Desk, Storage Space, Well-lit Room"><?= esc($det->features ?? '') ?></textarea>
                            </div>
                        </div>

                        <div class="col-lg-12">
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
                        <div class="col-lg-12">
                            <label></label>
                            <input type="submit" class="btn btn-primary" value="Save">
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
    
    <!--  Mobilenavbar -->
    <?php echo $this->include('admin/include/mobnav.php'); ?>
    <!--  Import Js Files -->
    <?php echo $this->include('admin/include/footerjs.php'); ?>

  </body>
</html>