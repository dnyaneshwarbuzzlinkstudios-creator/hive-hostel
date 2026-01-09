<div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="mobilenavbar" aria-labelledby="offcanvasWithBothOptionsLabel">
      <nav class="sidebar-nav scroll-sidebar">
        <div class="offcanvas-header justify-content-between">
          <img src="<?php echo base_url('front/assets/img/siteicon.ico') ?>" alt="" class="img-fluid">
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body profile-dropdown mobile-navbar" data-simplebar=""  data-simplebar>
            <ul id="sidebarnav">
              <!-- ============================= -->
              <!-- Home -->
              <!-- ============================= -->
              <!--<li class="nav-small-cap">-->
              <!--  <i class="ti ti-dots nav-small-cap-icon fs-4"></i>-->
                <!--<span class="hide-menu">Home</span>-->
              <!--</li>-->
              
              <li class="sidebar-item">
                <a class="sidebar-link" href="<?php echo base_url('admin/dashboard') ?>" aria-expanded="false">
                  <span>
                    <i class="ti ti-aperture"></i>
                  </span>
                  <span class="hide-menu">Dashboard</span>
                </a>
              </li>
             
              
              <li class="sidebar-item">
                <a class="sidebar-link has-arrow" href="#" aria-expanded="false">
                  <span class="d-flex">
                    <i class="ti ti-layout"></i>
                  </span>
                  <span class="hide-menu">Master</span>
                </a>
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="<?php echo base_url('admin/city') ?>" class="sidebar-link">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">City</span>
                    </a>
                  </li>
                  <li class="sidebar-item">
                    <a href="<?php echo base_url('admin/occupancy') ?>" class="sidebar-link">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Occupancy</span>
                    </a>
                  </li>
                  <!--<li class="sidebar-item">-->
                  <!--  <a href="<?php echo base_url('admin/floor') ?>" class="sidebar-link">-->
                  <!--    <div class="round-16 d-flex align-items-center justify-content-center">-->
                  <!--      <i class="ti ti-circle"></i>-->
                  <!--    </div>-->
                  <!--    <span class="hide-menu">Floor</span>-->
                  <!--  </a>-->
                  <!--</li>-->
                  <!--<li class="sidebar-item">-->
                  <!--  <a href="<?php echo base_url('admin/bed-type') ?>" class="sidebar-link">-->
                  <!--    <div class="round-16 d-flex align-items-center justify-content-center">-->
                  <!--      <i class="ti ti-circle"></i>-->
                  <!--    </div>-->
                  <!--    <span class="hide-menu">Bed Type</span>-->
                  <!--  </a>-->
                  <!--</li>-->
                  <li class="sidebar-item">
                    <a href="<?php echo base_url('admin/amenities') ?>" class="sidebar-link">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Amenities</span>
                    </a>
                  </li>
                  
                </ul>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="<?php echo base_url('admin/hostel') ?>" aria-expanded="false">
                  <span>
                    <i class="ti ti-building"></i>
                  </span>
                  <span class="hide-menu">Hostel</span>
                </a>
              </li>
              <!-- <li class="sidebar-item">
                <a class="sidebar-link" href="<?php echo base_url('admin/institute') ?>" aria-expanded="false">
                  <span>
                    <i class="ti ti-receipt"></i>
                  </span>
                  <span class="hide-menu"> Institute</span>
                </a>
              </li> -->
 
                <li class="sidebar-item">
                <a class="sidebar-link" href="<?= base_url('admin/hostel-visit') ?>" aria-expanded="false">
                  <span>
                    <i class="ti ti-layout"></i>
                  </span>
                  <span class="hide-menu"> Booked Visit</span>
                </a>
              </li>

              <!--<li class="sidebar-item">-->
              <!--  <a class="sidebar-link" href="<?php echo base_url('admin/callback-requests') ?>" aria-expanded="false">-->
              <!--    <span>-->
              <!--      <i class="ti ti-phone"></i>-->
              <!--    </span>-->
              <!--    <span class="hide-menu"> Callback Requests</span>-->
              <!--  </a>-->
              <!--</li>-->
                <li class="sidebar-item">
                    <a href="<?php echo base_url('admin/enquiries') ?>" class="sidebar-link">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-mail"></i>
                      </div>
                      <span class="hide-menu">Enquiries</span>
                    </a>
                </li>
            </ul>
        </div>
      </nav>
    </div>
    