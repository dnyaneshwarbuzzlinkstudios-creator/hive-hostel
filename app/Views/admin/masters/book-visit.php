<?php
use App\Models\CommonModel;
$this->commonModel = new CommonModel();
?>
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
                  <h4 class="fw-semibold mb-8">All Booked Visit</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted " href="<?php echo base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">All Booked Visit</li>
                    </ol>
                  </nav>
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
                                    class="table border display table-bordered no-wrap">
                                    <thead>
                                        <tr>
                                            <th>Sr. No</th>
                                            <th>Name</th>
                                            <th>Mobile</th>
                                            <th>City</th>
                                            <th>Hostel</th>
                                            <th>Configuration</th>
                                            <th>Visit Time</th>
                                            <th>Created On</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>

                                   <tbody>
                                    <?php $sr = 0; foreach ($allEnq as $ci): $sr++; ?>
                                    <tr>
                                        <td><?= $sr ?></td>
                                        <td><?= esc($ci->username) ?></td>
                                        <td><?= esc($ci->userphone) ?></td>
                                        <td><?= esc($ci->cityname ?? '-') ?></td>
                                        <td><?= esc($ci->hostel ?? '-') ?></td>
                                        <td><?= esc($ci->occname ?? '-') ?></td>
                                        <td><?= esc($ci->visit_time ?? '-') ?></td>
                                        <td><?= date('d M Y', strtotime($ci->created)) ?></td>
                                        <td>
                                            <a class="btn mb-1 btn-sm waves-effect waves-light btn-danger"
                                               href="javascript:void(0)"
                                               onclick="openDeleteModal(<?= $ci->id ?>)">
                                                <i class="ti ti-trash-x fs-4"></i>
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
		<!-- Delete Modal -->
<div id="deleteModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Delete Booked Visit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <h5>Are you sure you want to delete this booked visit?</h5>

                <form method="POST"
                      action="<?= base_url('admin/delete-booked-visit') ?>"
                      class="pt-3">
                    
                    <input type="hidden" name="deleteId" id="deleteId">

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">Yes</button>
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