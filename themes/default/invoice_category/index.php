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

	
	function deletecategory(id) {
		if (confirm("Are you sure you want to delete this category ?")) {
			return true;		
		}
		return false;
	}
</script>
<div id="vendorpage" class="people_managementPage">
	<div class="maintopbg vendorbg1">
		<div class="container text-center">
			<div class="page-name-display">
				<h2>Invoice <strong>Categories</strong></h2>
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
					<a href="<?php echo site_url('add-invoice-category');?>" class="btn greenbtn btn-action">Add Category</a>
				</div>
			</div>
		</div>
		<div class="table-responsive">
			<div id="table-container">
				<div class="container">
					<div class="row people-list-row divHeadingRow">
						<div class="col-md-10 col-xs-3"></div>
						<div class="col-md-45 person_header col-xs-49">Name</div>
						<div class="col-md-45 actions_header hidden-xs">Actions</div>
					</div>
					<?php if($this->session->userdata('UserRoleID')== USER_ROLE_ADMINISTRATOR) {
						if(isset($categoryRecords) && $categoryRecords!="") { 
							foreach($categoryRecords as $record){ ?>
								<div class="row people-list-row">
									<div class="col-md-10 col-xs-12" onclick="selectRow('<?php echo $record['ID'] ?>')" id="<?php echo $record['ID'] ?>">
										<div class="people_circle"> 
											<?php echo strtoupper(substr($record['Name'],0,1));?>
										</div>
									</div>
									<div class="col-md-45 col-xs-39  onclick="selectRow('<?php echo $record['ID'] ?>')" id="<?php echo $record['ID'] ?>">
										<span class="subnametitle">
											<?php
												if($record['Name']!=""){
													echo $record['Name'];
												}
											?>
										</span>
									</div>
									<div style="vertical-align: middle;" class="text-muted col-md-45 col-xs-34 action_height outerOfaction" id="<?php echo $record['PersonID'] ?>">
										<div class="innerOfaction">
											<a target="_blank" href="<?php echo site_url('edit-invoice-category');?>/<?php echo $record['ID']?>" class="fa fa-edit table_ico yellow_ico" title="Edit"></a>
											<a href="<?php echo site_url('invoicecategory/delete');?>/<?php echo $record['ID']?>" onclick="return deletecategory(<?php echo $record['ID'] ?>);" class="fa fa-close table_ico red_ico" title="Close"></a>
										</div>
										<div class="clear"></div>
									</div>
								</div>
							<?php } 
						}else { ?>
							<div class="no_data_found">
								<div class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </div>
							</div>
						<?php } 
					} else { ?>
					<div class="no_data_found">
						<div class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of people list. </div>
					</div>
					<?php } ?>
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
					<a href="<?php echo site_url('add-invoice-category');?>" class="btn greenbtn smallbtn btn-action pull-right">Add Category</a>
				</div>
			</div>
		</div>
	</div>
</div>