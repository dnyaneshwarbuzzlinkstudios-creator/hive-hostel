<?php
use App\Models\CommonModel;
$this->commonModel = new CommonModel();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->include('admin/include/head.php'); ?>
</head>

<body>
<div class="page-wrapper" id="main-wrapper"
     data-theme="blue_theme"
     data-layout="vertical"
     data-sidebartype="full"
     data-sidebar-position="fixed"
     data-header-position="fixed">

    <?= $this->include('admin/include/sidebar.php'); ?>

    <div class="body-wrapper">
        <?= $this->include('admin/include/header.php'); ?>

        <div class="container-fluid">

            <!-- HEADER -->
            <div class="card bg-light-info shadow-none">
                <div class="card-body px-4 py-3">
                    <div class="row align-items-center">
                        <div class="col-9">
                            <h4 class="fw-semibold mb-2">Institutes</h4>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active">Institutes</li>
                            </ol>
                        </div>
                        <div class="col-3 text-end">
                            <a href="<?= base_url('admin/add-institute') ?>"
                               class="btn btn-primary">
                                Add New
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABLE -->
            <div class="card">
                <div class="card-body">

                    <?= $this->include('admin/include/flash.php'); ?>

                    <div class="table-responsive">
                        <table id="config-table"
                               class="table table-bordered no-wrap">
                            <thead>
                                <tr>
                                    <th>Sr. No</th>
                                    <th>Institute Name</th>
                                    <th>Type</th>
                                    <th>City</th>
                                    <th>Starting Price</th>
                                    <th>Status</th>
                                    <th>Updated</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                            <?php
                            $sr = 0;
                            foreach ($alldata as $row):
                                $sr++;

                                // Fetch city name
                                $city = $this->commonModel->fs(
                                    'aurus_cities',
                                    ['id' => $row->city_id]
                                );
                            ?>
                                <tr>
                                    <td><?= $sr ?></td>
                                    <td><?= esc($row->title) ?></td>
                                    <td><?= ucfirst($row->institute_type) ?></td>
                                    <td><?= esc($city->cityname ?? '-') ?></td>
                                    <td><?= number_format($row->starting_price) ?> AED</td>
                                    <td><?= $row->status ?></td>
                                    <td>
                                        <?= date('d M Y', strtotime($row->updated_at)) ?>
                                    </td>
                                    <td>
                                        <a class="btn btn-sm btn-primary"
                                           href="<?= base_url('admin/edit-institute/'.$row->id) ?>">
                                            <i class="ti ti-pencil fs-4"></i>
                                        </a>

                                        <a class="btn btn-sm btn-danger"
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

<!-- DELETE MODAL -->
<div id="deleteModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Delete Institute</h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <h5>Are you sure you want to delete this institute?</h5>

                <form method="POST"
                      action="<?= base_url('admin/delete-institute') ?>">
                    <input type="hidden" name="deleteId" id="deleteId">

                    <div class="mt-3">
                        <input type="submit"
                               class="btn btn-primary"
                               value="Yes">
                        <button type="button"
                                class="btn btn-danger"
                                data-bs-dismiss="modal">
                            No
                        </button>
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
