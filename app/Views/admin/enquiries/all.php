<!DOCTYPE html>
<html lang="en">
  <head>
    <?= $this->include('admin/include/head.php'); ?>
  </head>
  <body>

    <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

      <!-- Sidebar -->
      <?= $this->include('admin/include/sidebar.php'); ?>

      <!-- Main Wrapper -->
      <div class="body-wrapper">

        <!-- Header -->
        <?= $this->include('admin/include/header.php'); ?>

        <div class="container-fluid">

            <!-- Page Header -->
            <div class="card bg-light-info shadow-none position-relative overflow-hidden">
                <div class="card-body px-4 py-3">
                    <div class="row align-items-center">
                        <div class="col-9">
                            <h4 class="fw-semibold mb-8">All Enquiries</h4>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">All Enquiries</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- List Card -->
            <div class="card">
                <div class="card-body">
                    
                    <?= $this->include('admin/include/flash.php'); ?>

                    <div class="table-responsive m-t-40">
                        <table id="config-table" class="table border display table-bordered no-wrap">
                            <thead>
                                <tr>
                                    <th>Sr. No</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Message</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php $sr = 0; foreach($alldata as $row): $sr++; ?>
                                <tr>
                                    <td><?= $sr ?></td>
                                    <td><?= $row->name ?></td>
                                    <td><?= $row->email ?></td>
                                    <td><?= $row->phone ?></td>
                                    <td><?= $row->message ?></td>
                                    <td><?= $row->created_at ?></td>
                                    <td>
                                        <a class="btn mb-1 btn-sm waves-effect waves-light btn-danger"
                                           href="javascript:void(0)"
                                           onclick="openDeleteModal(<?= $row->id ?>)">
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

    <!-- Delete Modal -->
    <div id="deleteModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">Delete Enquiry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <h5>Are you sure you want to delete this enquiry?</h5>

                    <form method="POST" action="<?= base_url('admin/delete-enquiry') ?>" class="needs-validation pt-2">
                        <input type="hidden" name="deleteId" id="deleteId">

                        <div class="form-group text-center">
                            <input type="submit" class="btn btn-primary" value="Yes">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">No</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <?= $this->include('admin/include/mobnav.php'); ?>
    <?= $this->include('admin/include/footerjs.php'); ?>

    <script>
        function openDeleteModal(id) {
            document.getElementById('deleteId').value = id;
            $('#deleteModal').modal('show');
        }
    </script>

  </body>
</html>
