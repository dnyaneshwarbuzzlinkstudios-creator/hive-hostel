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
                <div class="col-6">
                  <h4 class="fw-semibold mb-8">Locality in <?php echo $cityname ?></h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted " href="<?php echo base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Locality</li>
                    </ol>
                  </nav>
                </div>
                <div class="col-6">
                  <div class="text-center ">  
                    <!--<img src="<?php echo base_url('back/dist/images/breadcrumb/ChatBc.png') ?>" alt="" class="img-fluid mb-n4">-->
                    <form action="<?php echo base_url('admin/create-locality') ?>" method="POST">
                    <div class="mt-2 mb-2 row align-items-center">
                    <div class="col-sm-4">
                      <input type="text" class="form-control" name="localityname" placeholder="Locality" id="localityname" oninput="generateSlugFromInput()" style="background: white;border: 1px solid black;" required>
                      <input type="hidden" class="form-control" name="cityid" value="<?php echo $cityid ?>"  required>
                    </div>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" name="slug" placeholder="slug" id="slug" style="background: white;border: 1px solid black;" required>
                    </div>
                    <div class="col-sm-3">
                        <input type="submit" class="btn btn-primary" value="Add">
                    </div>
                  </div>
                    </form>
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
                                            <th>Locality Name</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        <!-- end row -->
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sr=0;
                                        foreach($alldata as $ci)
                                        {
                                            $sr++;
                                            ?>
                                        <!-- start row -->
                                        <tr>
                                            <td><?php echo $sr ?></td>
                                            <td><?php echo $ci->localityname ?></td>
                                            <td>
                                                <?php
                                                if($ci->status=='Active')
                                                {
                                                    echo '<a href="../change-locality-status/Inactive/'.$ci->id.'/'.$ci->cityid.'"><span class="mb-1 badge bg-success">Active</span></td></a>';
                                                }
                                                else
                                                {
                                                    echo '<a href="../change-locality-status/Active/'.$ci->id.'/'.$ci->cityid.'"><span class="mb-1 badge bg-danger">Inactive</span></td></a>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <a class="btn mb-1 btn-sm waves-effect waves-light btn-danger" href="javascript:void()" onclick="openDeleteModal(<?php echo $ci->id ?>)">
                                                    <i class="ti ti-trash-x fs-4"></i> 
                                                </a>
                                            </td>
                                            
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
            				<h5 class="modal-title" id="myModalLabel">Delete Locality</h5>
            				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            			</div>
            			<div class="modal-body">
            			    <h5>Are you sure you want to delete this Locality?</h5>
            				<form method="POST" action="<?php echo base_url('admin/delete-locality') ?>" class="needs-validation" novalidate>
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
    <!-- JavaScript for slug generation -->
    <script>
        // Function to convert a string to slug format
        function generateSlug(text) {
            return text
                .toLowerCase()                   // Convert to lowercase
                .replace(/\s+/g, '-')             // Replace spaces with hyphens
                .replace(/[^\w\-]+/g, '')         // Remove non-word characters
                .replace(/\-\-+/g, '-')           // Replace multiple hyphens with one
                .replace(/^-+/, '')               // Remove hyphen at the beginning
                .replace(/-+$/, '');              // Remove hyphen at the end
        }
        // Function to be called when user types in the hostelname field
        function generateSlugFromInput() {
            var localityname = document.getElementById('localityname').value;  // Get value of hostelname input field
            var slug = generateSlug(localityname);  // Generate slug from hostelname value
            document.getElementById('slug').value = slug;  // Set the generated slug in the 'slug' field
        }
    </script>
  </body>
</html>