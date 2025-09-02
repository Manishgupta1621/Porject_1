<script type="text/javascript">
	
	function moveScroll(){
		var scroll = $(window).scrollTop();
		var anchor_top = $("#vendorpagetop").offset().top;
		var anchor_bottom = $("#bottom_anchor").offset().top;
		if (scroll>anchor_top && scroll<anchor_bottom) {
			clone_table = $("#clone");
			if(clone_table.length == 0){
				clone_table = $("#vendorpagetop").clone();
				clone_table.attr('id', 'clone');
				clone_table.css({position:'fixed',
					'pointer-events': 'none',
				top:0});
				clone_table.width($("#vendorpagetop").width());
				$("#table-container").append(clone_table);
				$("#clone").css({visibility:'hidden'});
				$("#clone thead").css({visibility:'visible'});
			}
			} else {
			$("#clone").remove();
		}
	}
	$(window).scroll(moveScroll);

	
	function deleteitem(id) {
		if (confirm("Are you sure you want to delete this item ?")) {
			return true;		
		}
		return false;
	}
</script>
<div id="vendorpage" class="people_managementPage">
	<div class="maintopbg vendorbg1">
		<div class="container text-center">
			<div class="page-name-display">
				<h2>Items <strong>Table</strong></h2>
			</div>
			<div class="clear invis"></div>
		</div>
	</div>
	<div class="container text-center">
		<div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
		<div class="outerOfpgintn">
			<div class="row">
				<div class="col-sm-10 hidden-xs">
				</div>
				<div class="col-sm-50 text-right">
					<div class="display_paging regular_font">
						<?php echo "Displaying $paging_result_start - ".paginationDropdown()." of $paging_result_total";?>
					</div>
				</div>
				<div class="col-sm-30">
					<div class="pagination-custom"><?php echo $paginglinks;?></div>
				</div>
				<div class="col-sm-10">
					<a href="<?php echo site_url('custom-items-add-item');?>" class="btn greenbtn btn-action">Add Item</a>
				</div>
			</div>
		</div>
		<div class="table-responsive">
			<div id="table-container">
				<div class="container">
					<div class="row people-list-row divHeadingRow">
						<div class="col-md-20 person_header col-xs-19">Category</div>
						<div class="col-md-20 person_header col-xs-19">Item Code</div>
						<div class="col-md-20 person_header col-xs-19">Description</div>
						<div class="col-md-20 person_header col-xs-19">Price Per</div>
						<div class="col-md-20 actions_header hidden-1s">Actions</div>
					</div>
					<?php if(isset($itemRecords) && $itemRecords!="") { 
							foreach($itemRecords as $record){ ?>
								<div class="row people-list-row">

									<div class="col-md-20 col-xs-19 ">
										<span class="subnametitle">
											<?php
												if($record['CategoryName']!=""){
													echo substr($record['CategoryName'],0,50);
												}
											?>
										</span>
									</div>

									<div class="col-md-20 col-xs-19 ">
										<span class="subnametitle">
											<?php
												if($record['Code']!=""){
													echo $record['Code'];
												}
											?>
										</span>
									</div>
									<div class="col-md-20 col-xs-19 ">
										<span class="subnametitle">
											<?php
												if($record['Description']!=""){
													echo $record['Description'];
												}
											?>
										</span>
									</div>

									<div class="col-md-20 col-xs-19 ">
										<span class="subnametitle inv_list_amt">
											$<?php
												if($record['Price']!=""){
													echo $record['Price'];
												}
											?>
										</span>
									</div>

									<div style="vertical-align: middle;" class="text-muted col-md-20 col-xs-14 action_height outerOfaction" id="<?php echo $record['PersonID'] ?>">
										<div class="innerOfaction">
											<a target="_blank" href="<?php echo site_url('custom-items-edit-item');?>/<?php echo $record['ID']?>" class="fa fa-edit table_ico yellow_ico" title="Edit"></a>
											<a href="<?php echo site_url('Itemcustomlist/delete');?>/<?php echo $record['ID']?>" onclick="return deleteitem(<?php echo $record['ID'] ?>);" class="fa fa-close table_ico red_ico" title="Close"></a>
										</div>
										<div class="clear"></div>
									</div>
								</div>
							<?php } 
						}else { ?>
							<div class="no_data_found">
								<div class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </div>
							</div>
						<?php }  ?>
				</div>
				<div id="bottom_anchor"></div>
			</div>
			<div class="row top-margin">
				<div class="col-sm-20"><div class="pagination-custom"><?php echo $paginglinks;?></div></div>
				<div class="col-sm-60 text-center"></div>
				<div class="col-sm-20 text-right"><div class="display_paging regular_font"><?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?></div></div>
			</div>
			<div class="clear"></div>
			<div class="add_deletepaging actionCstm postnRelatve row">
				<div class="col-md-100 advance-search">
					<a href="<?php echo site_url('custom-items-add-item');?>" class="btn greenbtn smallbtn btn-action pull-right">Add Item</a>
				</div>
			</div>
		</div>
	</div>
</div>