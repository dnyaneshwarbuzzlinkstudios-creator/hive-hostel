<aside class="left-sidebar">
        <!-- Sidebar scroll-->
        <div>
          <div class="brand-logo d-flex align-items-center">
            <a href="" class="text-nowrap logo-img">
              <img src="<?php echo base_url('images/logob.png') ?>" class="dark-logo" width="130" alt="" />
              <img src="<?php echo base_url('images/logob.png') ?>" class="light-logo"  width="130" alt="" />
            </a>
            <hr>
            <div class="close-btn d-lg-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
              <i class="ti ti-x fs-8 text-muted"></i>
            </div>
          </div>
          <!-- Sidebar navigation-->
          <nav class="sidebar-nav scroll-sidebar" data-simplebar>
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
          </nav>
          <div class="fixed-profile p-3 bg-light-secondary rounded sidebar-ad mt-3">
            <div class="hstack gap-3">
              <div class="john-img">
                <img src="<?php echo base_url('back/dist/images/profile/user-1.jpg') ?>" class="rounded-circle" width="40" height="40" alt="">
              </div>
              <div class="john-title">
                <h6 class="mb-0 fs-4 fw-semibold">Mathew</h6>
                <span class="fs-2 text-dark">Designer</span>
              </div>
              <button class="border-0 bg-transparent text-primary ms-auto" tabindex="0" type="button" aria-label="logout" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="logout">
                <i class="ti ti-power fs-6"></i>
              </button>
            </div>
          </div>  
          <!-- End Sidebar navigation -->
        </div>
        <!-- End Sidebar scroll-->
      </aside>