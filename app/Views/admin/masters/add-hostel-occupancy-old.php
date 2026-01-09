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
										<h4 class="fw-semibold mb-8"><?php echo $hostelname ?> | Manage Occupancy</h4>
										<nav aria-label="breadcrumb">
											<ol class="breadcrumb">
												<li class="breadcrumb-item"><a class="text-muted " href="<?php echo base_url('admin/dashboard') ?>">Dashboard</a></li>
												<li class="breadcrumb-item" aria-current="page">Manage Occupancy</li>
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
								<form method="POST" action="<?php echo base_url('admin/create-hostel-occupancy') ?>" enctype="multipart/form-data">
										<input type="hidden" name="hostelid" id="hostelid" value="<?php echo $hostelid ?>">
										<div class="row">
											<table id="filter" class="table  table-bordered table-hover">
												<thead>
													<tr>
														<td class="text-left">Occupancy</td>
														<td class="text-left">Image(500x650px)</td>
														<td class="text-left">Short Description</td>
														<td class="text-left">Staring Price</td>
														<td class="text-left">Ideal For</td>
														<td></td>
													</tr>
												</thead>
												<tbody> </tbody>
												<tfoot>
													<tr>
														<td></td>
														<td></td>
														<td></td>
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
							    if(count($prevocc) != 0)
							    {
							        echo '<table id="filter1" class="table  table-bordered table-hover">
												<thead>
													<tr>
													    <td></td>
														<td class="text-left">Occupancy</td>
														<td class="text-left"></td>
														<td class="text-left">Image</td>
														<td class="text-left">Short Description</td>
														<td class="text-left">Starting Price</td>
														<td class="text-left">Ideal For</td>
														<td></td>
													</tr>
												</thead><tbody>';
    							    foreach($prevocc as $r)
    							    {
    							        $coll_id=$r->occupancyid;
    							        ?>
    							        <form method="POST" action="<?php echo base_url('admin/update-hostel-occupancy') ?>" enctype="multipart/form-data">
    							        <tr>
    							            <td>
    							                <input type="hidden" name="invocid" value="<?php echo $r->id ?>">
    							                <input type="hidden" name="hid" id="hid" value="<?php echo $hostelid ?>">
    							            </td>
                                            <td class="text-left">
                                                <select name="occid" class="form-control" required>
                                                    <option value="" selected hidden>Select</option>
                                                    <?php 
                                                    
                                                        foreach ($allocc as $cc) {
                                                            echo '<option value="' . $cc->id . '"';
                                                            if ($coll_id == $cc->id) {
                                                                echo ' selected';
                                                            }
                                                            echo '>' . $cc->occname . '</option>';
                                                        } 
                                                    ?>
                                                </select>
                                            </td>
                                            <td class="text-left">
                                                <img src="<?php echo base_url('uploads/hostelocc/'.$r->image) ?>" width="50px">
                                            </td>
                                            <td class="text-left">
                                                <input type="file" name="image"  class="form-control" > 
                                            </td>
                                            <td class="text-left">
                                                <input type="text" name="shortdesc" value="<?php echo $r->shortdesc ?>" class="form-control" required>
                                            </td>
                                            <td class="text-left">
                                                <input type="number" name="startingp" value="<?php echo $r->startingp ?>" class="form-control" required>
                                            </td>
                                            <td class="text-left">
                                                <select name="ideal" class="form-control form-select" required>
                                                    <option value="Girls" <?php if($r->ideal=="Girls") {echo 'selected';} ?>>Girls</option>
                                                    <option value="Boys" <?php if($r->ideal=="Boys") {echo 'selected';} ?>>Boys</option>
                                                    <option value="All" <?php if($r->ideal=="All") {echo 'selected';} ?>>All</option>
                                                </select>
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
    				<h5 class="modal-title" id="myModalLabel">Delete Occupancy</h5>
    				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    			</div>
    			<div class="modal-body">
    			    <h5>Are you sure you want to delete this Occupancy?</h5>
    				<form method="POST" action="<?php echo base_url('admin/delete-hostel-occupancy') ?>" class="needs-validation" novalidate>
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
                    <select name="occupancyid[]" class="form-control" required>
                        <option value="" selected hidden>Select</option>
                        <?php 
                         if(!empty($allocc))
                         {
                            foreach ($allocc as $c) {
                                echo '<option value="' . $c->id . '">' . $c->occname . '</option>';
                            } 
                         }
                        ?>
                    </select>
                </td>`;
                html += '  <td class="text-left">';
				html += '  <div class="input-group">';
				html += '    <input type="file" name="image[]"   placeholder="" class="form-control" required>';
				html += '  </div>';
				html += '  </td>';
                html += '  <td class="text-left">';
				html += '  <div class="input-group">';
				html += '    <input type="text" name="shortdesc[]"   placeholder="" class="form-control" required>';
				html += '  </div>';
				html += '  </td>';
				html += '  <td class="text-left">';
				html += '  <div class="input-group">';
				html += '    <input type="number" name="startingp[]"   placeholder="" class="form-control" required>';
				html += '  </div>';
				html += '  </td>';
				html += '  <td class="text-left">';
				html += '  <div class="input-group">';
				html += '    <select name="ideal[]" placeholder="" class="form-control" required><option value="" selected hidden></option><option value="Girls">Girls</option><option value="Boys">Boys</option><option value="All">All</option></select>';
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