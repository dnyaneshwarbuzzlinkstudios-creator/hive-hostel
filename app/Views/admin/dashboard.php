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
          <!--  Owl carousel -->
          <div class="owl-carousel counter-carousel owl-theme">
            <div class="item">
              <div class="card border-0 zoom-in bg-light-info shadow-none">
                <div class="card-body">
                  <div class="text-center">
                    <div class="d-flex justify-content-center mb-3">
                    <img style="width:50px" src="https://img.icons8.com/color-glass/50/adjacent.png" alt="adjacent"/>
                    </div>
                    <p class="fw-semibold fs-3 text-info mb-1">Total Active Hostels</p>
                    <h5 class="fw-semibold text-info mb-0"><?=  $totelHostels ?></h5>
                  </div>
                </div>
              </div>
            </div>
            <div class="item">
              <div class="card border-0 zoom-in bg-light-warning shadow-none">
                <div class="card-body">
                  <div class="text-center">
                    <img src="<?php echo base_url('back/dist/images/svgs/icon-briefcase.svg') ?>" width="50" height="50" class="mb-3" alt="" />
                    <p class="fw-semibold fs-3 text-warning mb-1">Total Bookings</p>
                    <h5 class="fw-semibold text-warning mb-0">50</h5>
                  </div>
                </div>
              </div>
            </div>
            <div class="item">
              <div class="card border-0 zoom-in bg-light-primary shadow-none">
                <div class="card-body">
                  <div class="text-center">
                    <img src="<?php echo base_url('back/dist/images/svgs/icon-user-male.svg') ?>" width="50" height="50" class="mb-3" alt="" />
                    <p class="fw-semibold fs-3 text-primary mb-1"> Total Customers </p>
                    <h5 class="fw-semibold text-primary mb-0">10</h5>
                  </div>
                </div>
              </div>
            </div>
        
           
            
          </div>
          
        </div>
      </div>
    </div>
    
    <!--  Mobilenavbar -->
    <?php echo $this->include('admin/include/mobnav.php'); ?>
    <!--  Import Js Files -->
    <?php echo $this->include('admin/include/footerjs.php'); ?>
    <script src="<?php echo base_url('back/dist/js/dashboard.js') ?>"></script>
  </body>
</html>