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
                  <h4 class="fw-semibold mb-8">Institute in <?php echo $cityname ?></h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted " href="<?php echo base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Institute</li>
                    </ol>
                  </nav>
                </div>
                <div class="col-3">
                  <div class="text-center ">  
                    <!--<img src="<?php echo base_url('back/dist/images/breadcrumb/ChatBc.png') ?>" alt="" class="img-fluid mb-n4">-->
                    <a href="<?= base_url('admin/add-institute?cityid=' . $cityid) ?>"
                      class="btn btn-primary">
                      + Add Institute
                    </a>

                  </div>
                </div>
              </div>
            </div>
            </div>
          <div class="card">
                        <div class="card-body">
                            <?php echo $this->include('admin/include/flash.php'); ?>
                            <!--<div class=" m-t-40">-->
                            <div class="table-responsive m-t-40">
                                <table id="config-table"
                                    class="table border display table-bordered  no-wrap">
                                    <thead>
                                        <!-- start row -->
                                        <tr>
                                          <th>Sr. No</th>
                                          <th>Institute Name</th>
                                          <th>Image</th>

                                          <th>Type</th>
                                          <th>Starting Price</th>
                                          <th>Status</th>
                                          <th>Action</th>
                                      </tr>

                                        <!-- end row -->
                                    </thead>
                                    <tbody>
                                            <?php $sr = 0; foreach ($alldata as $ci): $sr++; ?>
                                            <tr>
                                                <td><?= $sr ?></td>

                                                <td><?= esc($ci->collegename) ?></td>   
                                                <td class="text-center">
                                                    <?php if ($ci->image): ?>
                                                        <img src="<?= base_url('uploads/college/'.$ci->image) ?>"
                                                            width="80" height="60"
                                                            class="img-thumbnail">
                                                    <?php else: ?>
                                                        -
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="text-dark">
                                                        <?= ucfirst($ci->institute_type) ?>
                                                    </span>
                                                </td>

                                                <td>
                                                    <?= $ci->starting_price ? 'AED '.$ci->starting_price : '-' ?>
                                                </td>

                                                <td>
                                                    <?php if ($ci->status == 'Active'): ?>
                                                        <a href="<?= base_url('admin/change-institute-status/Inactive/'.$ci->id.'/'.$ci->cityid) ?>">
                                                            <span class="badge bg-success">Active</span>
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="<?= base_url('admin/change-institute-status/Active/'.$ci->id.'/'.$ci->cityid) ?>">
                                                            <span class="badge bg-danger">Inactive</span>
                                                        </a>
                                                    <?php endif; ?>
                                                </td>

                                                <td>
                                                    <!-- EDIT -->
                                                    <a class="btn btn-sm btn-primary"
                                                      href="<?= base_url('admin/edit-institute/'.$ci->id) ?>">
                                                        <i class="ti ti-pencil"></i>
                                                    </a>

                                                    <!-- DELETE -->
                                                    <a class="btn btn-sm btn-danger"
                                                      href="javascript:void(0)"
                                                      onclick="openDeleteModal(<?= $ci->id ?>)">
                                                        <i class="ti ti-trash-x"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                            </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
        </div>
      </div>
    </div>
    <!--Delete Modal-->
			<div id="deleteModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
            	<div class="modal-dialog">
            		<div class="modal-content">
            			<div class="modal-header">
            				<h5 class="modal-title" id="myModalLabel">Delete Institute</h5>
            				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            			</div>
            			<div class="modal-body">
            			    <h5>Are you sure you want to delete this Institute?</h5>
            				<form method="POST" action="<?php echo base_url('admin/delete-institute') ?>" class="needs-validation" novalidate>
            				    <input type="hidden" name="deleteId" id="deleteId">
            				    <input type="hidden" name="cityidd" id="cityidd" value="<?php echo $cityid ?>">
                                <div class="form-group text-center">
                                    <input type="submit" class="btn btn-primary" id="submit" name="submit" value="Yes">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">No</button>
                                </div>
            				</form>
            				
            				
            			</div>
            		</div>
            	</div>
            </div>
            <!-- End Delete Modal -->
    <!--  Mobilenavbar -->
    <?php echo $this->include('admin/include/mobnav.php'); ?>
    <!--  Import Js Files -->
    <?php echo $this->include('admin/include/footerjs.php'); ?>
    <script>
        function openDeleteModal(id)
    {
        var deleteId=document.getElementById('deleteId');
        deleteId.value=id;
        $('#deleteModal').modal('show');
    }
    </script>
  </body>
</html>