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
										<h4 class="fw-semibold mb-8"><?php echo $hostelname ?> | Manage Inventory</h4>
										<nav aria-label="breadcrumb">
											<ol class="breadcrumb">
												<li class="breadcrumb-item"><a class="text-muted " href="<?php echo base_url('admin/dashboard') ?>">Dashboard</a></li>
												<li class="breadcrumb-item" aria-current="page">Manage Inventory</li>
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
								<form method="POST" action="<?php echo base_url('admin/create-inventory') ?>" enctype="multipart/form-data">
										<input type="hidden" name="hostelid" id="hostelid" value="<?php echo $hostelid ?>">
										<div class="row">
											<table id="filter" class="table  table-bordered table-hover">
												<thead>
													<tr>
														<td class="text-left">Floor</td>
														<td class="text-left">Room No.</td>
														<td class="text-left">Sharing</td>
														<td class="text-left">Bed Type</td>
														<td class="text-left">Bed No.</td>
														<td class="text-left">Rent Amount <br>(Per Month)<br> (Annual)</td>
														<td class="text-left">Rent Amount <br>(Onetime)<br> (Annual)</td>
														<td class="text-left">Rent Amount <br>(Per Month)<br> (ShortStay)</td>
														<td class="text-left">Ideal</td>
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
							    <form method="POST" action="<?php echo base_url('admin/update-inventory') ?>">
							    <?php
							    if(count($previnventory) != 0)
							    {
							        echo '<table id="filter1" class="table  table-bordered table-hover">
												<thead>
													<tr>
													    <td></td>
														<td class="text-left">Floor</td>
														<td class="text-left">Room No.</td>
														<td class="text-left">Sharing</td>
														<td class="text-left">Bed Type</td>
														<td class="text-left">Bed No.</td>
														<td class="text-left">Rent Amount<br>(Per Month)<br>(Annual)</td>
														<td class="text-left">Rent Amount<br>(OneTime)<br>(Annual)</td>
														<td class="text-left">Rent Amount<br>(Per Month)<br>(ShortStay)</td>
														<td class="text-left">Ideal</td>
														<td>Action</td>
														<td>Change<br> Status</td>
													</tr>
												</thead><tbody>';
    							    foreach($previnventory as $r)
    							    {
    							        $floor_id=$r->floor_id;
    							        $occ_id=$r->occ_id;
    							        $bed_id=$r->bed_id;
    							        ?>
    							        
    							        <tr>
    							            <td>
    							                <input type="hidden" name="invid[]" value="<?php echo $r->id ?>">
    							                <input type="hidden" name="hid[]" id="hid" value="<?php echo $hostelid ?>">
    							            </td>
                                            <td class="text-left">
                                                <select name="floor[]" class="form-control" required>
                                                    <option value="" selected hidden>Select</option>
                                                    <?php 
                                                        foreach ($allfloor as $f) {
                                                            echo '<option value="' . $f->id . '"';
                                                            if ($floor_id == $f->id) {
                                                                echo ' selected';
                                                            }
                                                            echo '>' . $f->floorname . '</option>';
                                                        } 
                                                    ?>
                                                </select>
                                            </td>
                                            <td class="text-left">
                                                <input type="text" name="room_no[]" value="<?php echo $r->room_no ?>" class="form-control" style="width:100px" required>
                                            </td>
                                            <td class="text-left">
                                                <select name="occ[]" class="form-control" required>
                                                    <option value="" selected hidden>Select</option>
                                                    <?php 
                                                   
                                                        foreach ($allsharing as $sh) {
                                                            $oc1=$this->commonModel->fs('liv_occupancy',array('id'=>$sh->occupancyid));
                                                            echo '<option value="' . $oc1->id . '"';
                                                            if ($occ_id == $oc1->id) {
                                                                echo ' selected';
                                                            }
                                                            echo '>' . $oc1->occname . '</option>';
                                                        } 
                                                    ?>
                                                </select>
                                            </td>
                                            <td class="text-left">
                                                <select name="bedtype[]" class="form-control" required>
                                                    <option value="" selected hidden>Select</option>
                                                    <?php 
                                                        foreach ($allbeds as $bd) {
                                                            echo '<option value="' . $bd->id . '"';
                                                            if ($bed_id == $bd->id) {
                                                                echo ' selected';
                                                            }
                                                            echo '>' . $bd->bedtype . '</option>';
                                                        } 
                                                    ?>
                                                </select>
                                            </td>
                                            <td class="text-left">
                                                <input type="text" name="bed_no[]" value="<?php echo $r->bed_no ?>" class="form-control" style="width:100px" required>
                                            </td>
                                            <td class="text-left">
                                                <input type="text" name="rent_amount[]" value="<?php echo $r->rent_amount ?>" class="form-control" style="width:100px" required>
                                            </td>
                                            <td class="text-left">
                                                <input type="text" name="rent_amount_onetime[]" value="<?php echo $r->rent_amount_onetime ?>" class="form-control" style="width:100px" required>
                                            </td>
                                            <td class="text-left">
                                                <input type="text" name="rent_amount_short[]" value="<?php echo $r->rent_amount_short ?>" class="form-control" style="width:100px" required>
                                            </td>
                                            <td class="text-left">
                                                <select name="ideal[]" class="form-control" required>
                                                    <option value="" selected hidden>Select</option>
                                                    <option value="All" <?php if($r->ideal=='All') {echo 'selected';} ?>>All</option>
                                                    <option value="Girls" <?php if($r->ideal=='Girls') {echo 'selected';} ?>>Girls</option>
                                                    <option value="Boys" <?php if($r->ideal=='Boys') {echo 'selected';} ?>>Boys</option>
                                                </select>
                                            </td>
                                            <td class="text-right">
                                                  <button type="submit" class="btn btn-success btn-sm" style="color:white;margin-bottom: 5px"><i class="fa fa-check-circle" aria-hidden="true"></i></button><br>
                                                  <button type="button" onclick="openDeleteModal(<?php echo $r->id ?>)" data-id="<?php echo $r->id ?>" title="" class="btn btn-sm btn-danger removeInventory" data-original-title="Remove"><i class="fa fa-trash-alt"></i></button>
                                            </td>
                                            <td class="text-right">
                                                
                                            <?php
                                                
                                                if($r->block=='1')
                                                {
                                                    
                                                    echo '<a href="../inventory-status/0/'.$r->id.'/'.$hostelid.'"><span class="mb-1 badge bg-success">Unblock</span></a>';
                                                    echo '<br> Blocked From<br> '.date('d M,Y',strtotime($r->blockStartDate)).' To<br> '.date('d M,Y',strtotime($r->blockEndDate));
                                                    
                                                }
                                                else
                                                {
                                                    ?>
                                                    <button type="button" onclick="openBlockModal(<?php echo $r->id ?>)" data-id="<?php echo $r->id ?>" title="" class="btn btn-sm btn-danger blockInventory" data-original-title="Block">Block</button>
                                                <?php
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                        
    							        <?php
    							    }
    							    echo '</tbody></table></form>';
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
    				<h5 class="modal-title" id="myModalLabel">Delete Inventory</h5>
    				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    			</div>
    			<div class="modal-body">
    			    <h5>Are you sure you want to delete this Inventory?</h5>
    				<form method="POST" action="<?php echo base_url('admin/delete-inventory') ?>" class="needs-validation" novalidate>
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
    
    
    <!--Block Modal-->
	<div id="blockModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
    	<div class="modal-dialog">
    		<div class="modal-content">
    			<div class="modal-header">
    				<h5 class="modal-title" id="myModalLabel">Block Inventory</h5>
    				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    			</div>
    			<div class="modal-body">
    			    <!--<h5 class="text-center">Are you sure you want to block this Inventory?</h5>-->
    				<form method="POST" action="<?php echo base_url('admin/block-inventory') ?>" class="needs-validation" novalidate>
    				    <input type="hidden" name="editId" id="editId">
    				    <input type="hidden" name="hid" id="hid" value="<?php echo $hostelid ?>">
                        <div class="form-group ">
                            <label>Start Date</label>
                            <input type="date" class="form-control mt-2 mb-2" name="blockStartDate" required>
                            <label>End Date</label>
                            <input type="date" class="form-control mt-2" name="blockEndDate" required>
                            <input type="submit" class="btn btn-primary mt-3" id="submit" name="submit" value="Block">
                            <button type="button" class="btn btn-danger mt-3" data-bs-dismiss="modal">Cancel</button>
                        </div>
    				</form>
    				
    				
    			</div>
    		</div>
    	</div>
    </div>
    <!-- End Block Modal -->
    
    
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
                    <select name="floor[]" class="form-control" required>
                        <option value="" selected hidden>Select</option>
                        <?php 
                            foreach ($allfloor as $f) {
                                echo '<option value="' . $f->id . '">' . $f->floorname . '</option>';
                            } 
                        ?>
                    </select>
                </td>`;

				html += '  <td class="text-left">';
				html += '  <div class="input-group">';
				html += '    <input type="text" name="room_no[]"   placeholder="Room No." class="form-control" required>';
				html += '  </div>';
				html += '  </td>';
				html += `<td class="text-left">
                    <select name="sharing[]" class="form-control" required>
                        <option value="" selected hidden>Select</option>
                        <?php 
                            foreach ($allsharing as $s) {
                                // get sharing name
                                $oc=$this->commonModel->fs('liv_occupancy',array('id'=>$s->occupancyid));
                                echo '<option value="'.$oc->id.'">'.$oc->occname.'</option>';
                            } 
                        ?>
                    </select>
                </td>`;
                html += `<td class="text-left">
                    <select name="beds[]" class="form-control" required>
                        <option value="" selected hidden>Select</option>
                        <?php 
                            foreach ($allbeds as $b) {
                                echo '<option value="'.$b->id.'">'.$b->bedtype.'</option>';
                            } 
                        ?>
                    </select>
                </td>`;
				
				html += '  <td class="text-left">';
				html += '  <div class="input-group">';
				html += '    <input type="text" name="bed_no[]"   placeholder="Bed No." class="form-control" required>';
				html += '  </div>';
				html += '  </td>';
				html += '  <td class="text-left">';
				html += '  <div class="input-group">';
				html += '    <input type="text" name="rent_amount[]"   placeholder="Rent Amount" class="form-control" required>';
				html += '  </div>';
				html += '  </td>';
				html += '  <td class="text-left">';
				html += '  <div class="input-group">';
				html += '    <input type="text" name="rent_amount_onetime[]"   placeholder="Rent Amount" class="form-control" required>';
				html += '  </div>';
				html += '  </td>';
				html += '  <td class="text-left">';
				html += '  <div class="input-group">';
				html += '    <input type="text" name="rent_amount_short[]"   placeholder="Rent Amount" class="form-control" required>';
				html += '  </div>';
            	html += ' <td class="text-left">';
            	html += ' <select name="ideal[]" class="form-control" required="">';
            	html += ' <option value="" selected="" hidden="">Select</option>';
            	html += ' <option value="All" >All</option>';
            	html += ' <option value="Girls">Girls</option>';
            	html += ' <option value="Boys">Boys</option>';
            	html += ' </select>';
                html += ' </td>';
				html += '  </td>';
				html += '  <td class="text-right"><button type="button" onclick="$(\'#filter-row' + filter_row + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-sm btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
				html += ' </tr>';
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
    function openBlockModal(id)
    {
        var editId=document.getElementById('editId');
        editId.value=id;
        $('#blockModal').modal('show');
    }
    </script>
</body>

</html>