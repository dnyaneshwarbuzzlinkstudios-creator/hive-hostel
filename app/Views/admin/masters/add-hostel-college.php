<!DOCTYPE html>
<html lang="en">

<head>
	<?php echo $this->include('admin/include/head.php'); ?>
</head>

<body>
	<!--  Body Wrapper -->
	<div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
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
										<h4 class="fw-semibold mb-8"><?php echo $hostelname ?> | Manage Nearby Colleges</h4>
										<nav aria-label="breadcrumb">
											<ol class="breadcrumb">
												<li class="breadcrumb-item"><a class="text-muted " href="<?php echo base_url('admin/dashboard') ?>">Dashboard</a></li>
												<li class="breadcrumb-item" aria-current="page">Manage Nearby Colleges</li>
											</ol>
										</nav>
									</div>
									<div class="col-3"> </div>
								</div>
							</div>
						</div>
						<div class="card">
							<div class="card-body">
								<?php echo $this->include('admin/include/flash.php'); ?>
								<form method="POST" action="<?php echo base_url('admin/create-hostel-college') ?>" enctype="multipart/form-data">
										<input type="hidden" name="hostelid" id="hostelid" value="<?php echo $hostelid ?>">
										<div class="row">
											<table id="filter" class="table  table-bordered table-hover">
												<thead>
													<tr>
														<td class="text-left">College</td>
														<td class="text-left">Distance</td>
														<td></td>
													</tr>
												</thead>
												<tbody> </tbody>
												<tfoot>
													<tr>
														<td></td>
														<td></td>
														<td class="text-right">
															<button type="button" id="addFilterRow" data-toggle="tooltip" title="" class="btn btn-sm btn-primary" data-original-title="Add Attribute"><i class="fa fa-plus-circle"></i></button>
														</td>
													</tr>
												</tfoot>
											</table>
										</div>
										<div>
											<input type="submit" name="submit" value="save" class="btn btn-primary"> </div>
									</form>
							</div>
							<div class="card-body">
							    <?php
							    if(count($prevcollege) != 0)
							    {
							        echo '<table id="filter1" class="table  table-bordered table-hover">
												<thead>
													<tr>
													    <td></td>
														<td class="text-left">College</td>
														<td class="text-left">Distance</td>
														<td></td>
													</tr>
												</thead><tbody>';
    							    foreach($prevcollege as $r)
    							    {
    							        $coll_id=$r->coll_id;
    							        ?>
    							        <form method="POST" action="<?php echo base_url('admin/update-hostel-college') ?>">
    							        <tr>
    							            <td>
    							                <input type="hidden" name="invcolid" value="<?php echo $r->id ?>">
    							                <input type="hidden" name="hid" id="hid" value="<?php echo $hostelid ?>">
    							            </td>
                                            <td class="text-left">
                                                <select name="coll_id" class="form-control" required>
                                                    <option value="" selected hidden>Select</option>
                                                    <?php 
                                                        foreach ($allcollege as $cc) {
                                                            echo '<option value="' . $cc->id . '"';
                                                            if ($coll_id == $cc->id) {
                                                                echo ' selected';
                                                            }
                                                            echo '>' . $cc->collegename . '</option>';
                                                        } 
                                                    ?>
                                                </select>
                                            </td>
                                            <td class="text-left">
                                                <input type="text" name="distance" value="<?php echo $r->distance ?>" class="form-control" required>
                                            </td>
                                            
                                            <td class="text-right">
                                                  <button type="submit" class="btn btn-success btn-sm" style="color:white;margin-bottom: 5px"><i class="fa fa-check-circle" aria-hidden="true"></i></button><br>
                                                <button type="button" onclick="openDeleteModal(<?php echo $r->id ?>)" data-id="<?php echo $r->id ?>" title="" class="btn btn-sm btn-danger removeInventory" data-original-title="Remove"><i class="fa fa-minus-circle"></i></button>
                                            </td>
                                        </tr>
                                        </form>
    							        <?php
    							    }
    							    echo '</tbody></table>';
							    }
							    ?>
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
    				<h5 class="modal-title" id="myModalLabel">Delete College</h5>
    				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    			</div>
    			<div class="modal-body">
    			    <h5>Are you sure you want to delete this College?</h5>
    				<form method="POST" action="<?php echo base_url('admin/delete-hostel-college') ?>" class="needs-validation" novalidate>
    				    <input type="hidden" name="deleteId" id="deleteId">
    				    <input type="hidden" name="hid" id="hid" value="<?php echo $hostelid ?>">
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
			function get_filter(class_name) {
				var filter = [];
				$('.' + class_name).each(function() {
					filter.push($(this).val());
				});
				return filter;
			}

			function acceptNum() {
				if(/\D/g.test(this.value)) this.value = this.value.replace(/\D/g, '')
			}
			var filter_row = $('.pricerow').length + 1;

			function addFilterRow() {
				html = '<tr id="filter-row' + filter_row + '">';
				html += `<td class="text-left">
                    <select name="college[]" class="form-control" required>
                        <option value="" selected hidden>Select</option>
                        <?php 
                         if(!empty($allcollege))
                         {
                            foreach ($allcollege as $c) {
                                echo '<option value="' . $c->id . '">' . $c->collegename . '</option>';
                            } 
                         }
                        ?>
                    </select>
                </td>`;

				html += '  <td class="text-left">';
				html += '  <div class="input-group">';
				html += '    <input type="text" name="distance[]"   placeholder="Distance" class="form-control" required>';
				html += '  </div>';
				html += '  </td>';
				html += '  <td class="text-right"><button type="button" onclick="$(\'#filter-row' + filter_row + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-sm btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
				html += '</tr>';
				$('#filter tbody').append(html);
				filter_row++;
			}

			function acceptNum() {
				if(/\D/g.test(this.value)) this.value = this.value.replace(/\D/g, '')
			}
			$('#addFilterRow').on('click', function() {
				addFilterRow();
			});
			var icon_row = 0;

			
			</script>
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