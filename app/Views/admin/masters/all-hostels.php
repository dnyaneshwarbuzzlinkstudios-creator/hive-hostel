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
                  <h4 class="fw-semibold mb-8">Properties</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted " href="<?php echo base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Properties</li>
                    </ol>
                  </nav>
                </div>
                <div class="col-3">
                  <div class="text-center ">  
                    <!--<img src="<?php echo base_url('back/dist/images/breadcrumb/ChatBc.png') ?>" alt="" class="img-fluid mb-n4">-->
                    <a href="<?php echo base_url('admin/add-hostel') ?>" class="btn btn-primary">Add New</a>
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
                                    class="table border display table-bordered no-wrap">
                                    <thead>
                                        <!-- start row -->
                                        <tr>
                                            <th>Sr. No</th>
                                            <th>Image</th>
                                            <th>Name</th>
                                            <th>City</th>
                                            <th>Type</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                            <th>Occupancy</th>
                                            <!--<th>Inventory</th>-->
                                            <th>College</th>
                                            <!--<th>FAQ's</th>-->
                                        </tr>
                                        <!-- end row -->
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sr=0;
                                        foreach($alldata as $ci)
                                        {
                                            $sr++;
                                            $citydet=$this->commonModel->fs('aurus_cities',array('id'=>$ci->h_city));
                                            $typedet=$this->commonModel->fs('aurus_hosteltype',array('id'=>$ci->h_type));
                                            ?>
                                        <!-- start row -->
                                        <tr>
                                            <td><?php echo $sr ?></td>
                                            <td><img src="<?php echo base_url('uploads/hostels/'.$ci->image) ?>" width="50"></td>
                                            <td><?php echo $ci->hostelname ?></td>
                                            <td><?php echo $citydet->cityname ?></td>
                                            <td><?php echo $ci->h_type ?></td>
                                            <td>
                                                <?php
                                                if($ci->status=='Active')
                                                {
                                                    echo '<span class="mb-1 badge bg-success">Active</span></td>';
                                                }
                                                else
                                                {
                                                    echo '<span class="mb-1 badge bg-danger">Inactive</span></td>';
                                                }
                                                ?>
                                            <td>
                                                <a class="btn mb-1 btn-sm waves-effect waves-light btn-primary" href="<?php echo base_url('admin/edit-hostel/'.$ci->id) ?>">
                                                    <i class="ti ti-pencil fs-4"></i> 
                                                </a>
                                                <a class="btn mb-1 btn-sm waves-effect waves-light btn-danger" href="javascript:void()" onclick="openDeleteModal(<?php echo $ci->id ?>)">
                                                    <i class="ti ti-trash-x fs-4"></i> 
                                                </a>
                                            </td>
                                            <td>
                                                <a class="btn mb-1 btn-sm waves-effect waves-light btn-primary" href="<?php echo base_url('admin/hostel-occupancy/'.$ci->id) ?>">
                                                    <i class="ti ti-eye fs-4"></i> 
                                                </a>
                                            </td>
                                            <!--<td>-->
                                            <!--    <a class="btn mb-1 btn-sm waves-effect waves-light btn-primary" href="<?php echo base_url('admin/add-inventory/'.$ci->id) ?>">-->
                                            <!--        <i class="ti ti-eye fs-4"></i> -->
                                            <!--    </a>-->
                                            <!--</td>-->
                                            <td>
                                                <a class="btn mb-1 btn-sm waves-effect waves-light btn-primary" href="<?php echo base_url('admin/hostel-college/'.$ci->id) ?>">
                                                    <i class="ti ti-eye fs-4"></i> 
                                                </a>
                                            </td>
                                            <!--<td>-->
                                            <!--    <a class="btn mb-1 btn-sm waves-effect waves-light btn-primary" href="<?php echo base_url('admin/hostel-faq/'.$ci->id) ?>">-->
                                            <!--        <i class="ti ti-eye fs-4"></i> -->
                                            <!--    </a>-->
                                            <!--</td>-->
                                        </tr>
                                        <!-- end row -->
                                        <?php
                                        }
                                        ?>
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
            				<h5 class="modal-title" id="myModalLabel">Delete property</h5>
            				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            			</div>
            			<div class="modal-body">
            			    <h5>Are you sure you want to delete this property & inventory?</h5>
            				<form method="POST" action="<?php echo base_url('admin/delete-hostel') ?>" class="needs-validation" novalidate>
            				    <input type="hidden" name="deleteId" id="deleteId">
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