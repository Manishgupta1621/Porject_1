<?php
	
	$showSearchForm = 0;
	
	if(isset($_GET['Search']) && $_GET['Search']!=""){
		
		$showSearchForm = true;
		
	}
	
	$showSearchFormBottom = 0;
	
	if(isset($_GET['submitBottom']) && $_GET['submitBottom']!=""){
		
		$showSearchFormBottom = true;
		
	}
	
	$checked_insurance_adjuster = 'checked="checked"';
	
	$insurance_adjuster_hidden_value = '1';
	
	if(isset($_GET['insurance_adjuster_hidden']) && $_GET['insurance_adjuster_hidden']=='0'){	
		
		$checked_insurance_adjuster = '';
		
		$insurance_adjuster_hidden_value = '0';
		
	}
	
?>

<!--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js" type="text/javascript"></script>-->

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>

<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css" >

<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script>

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
	
	
	$(function(){ 
		
		
		
		$('.first_name').autocomplete({
			
			source: function( request, response ) {
				
				$.ajax({
					
					url : '<?php echo site_url('people/autocomplete');?>',
					
					dataType: "json",
					
					method: 'post',
					
					data: {
						
						peoplefirstname: request.term,
						
					},
					
					success: function( data ) {
						
						response( $.map( data, function( item ) {
							
							return {
								
								label: item.FirstName + ' '+ item.LastName ,
								
								value: item.FirstName ,
								
								data : item
								
							}
							
						}));
						
					}
					
				});
				
			},
			
			autoFocus: true,
			
			minLength: 0,
			
			select: function( event, ui ) {	
				
				$('.last_name').val(ui.item.data.LastName);	
				
			}
			
		}); 
		
		
		
		$('.last_name').autocomplete({
			
			source: function( request, response ) {
				
				$.ajax({
					
					url : '<?php echo site_url('people/autocomplete');?>',
					
					dataType: "json",
					
					method: 'post',
					
					data: {
						
						peoplelastname: request.term,
						
					},
					
					success: function( data ) {
						
						response( $.map( data, function( item ) {
							
							return {
								
								label: item.FirstName + ' '+ item.LastName ,
								
								value: item.LastName ,
								
								data : item
								
							}
							
						}));
						
					}
					
				});
				
			},
			
			autoFocus: true,	      	
			
			minLength: 0,
			
			select: function( event, ui ) {	
				
				$('.first_name').val(ui.item.data.FirstName);
				
			}	 
			
		});
		
		//people_type_salesmanager
		$('#people_type_salesmanager').on('change', function(e){
			
			if($(this).prop('checked'))
			
			{
				
				//$('#people_type_hidden_manager').val(1);
				$('#people_type_hidden_salesmanager').val(1);
				$("#PeopleSearchForm").submit();
				
				} else {
				
				//$('#people_type_hidden_manager').val(0);
				$('#people_type_hidden_salesmanager').val(0);
				
				$("#PeopleSearchForm").submit();
				
			}
			
		});
		
		$('#people_type_subcontractor').on('change', function(e){
			
			if($(this).prop('checked'))
			
			{	
				
				$('#people_type_hidden_subcontractor').val(1);
				
				$("#PeopleSearchForm").submit();
				
				} else {
				
				$('#people_type_hidden_subcontractor').val(0);
				
				$("#PeopleSearchForm").submit();
				
			}
			
		});
		
		$('#people_type_salesperson').on('change', function(e){
			
			if($(this).prop('checked'))
			
			{				
				
				$('#people_type_hidden_salesperson').val(1);
				
				$("#PeopleSearchForm").submit();
				
				} else {
				
				$('#people_type_hidden_salesperson').val(0);
				
				$("#PeopleSearchForm").submit();
				
			}
			
		});
		
		$('#people_type_insuranceadjuster').on('change', function(e){
			
			if($(this).prop('checked'))
			
			{				
				
				$('#people_type_hidden_insuranceadjuster').val(1);
				
				$("#PeopleSearchForm").submit();
				
				} else {
				
				$('#people_type_hidden_insuranceadjuster').val(0);
				
				$("#PeopleSearchForm").submit();
				
			}
			
		});
		
		
		
		$('#people_type_owner').on('change', function(e){
			
			if($(this).prop('checked'))
			
			{				
				
				$('#people_type_hidden_owner').val(1);
				
				$("#PeopleSearchForm").submit();
				
				} else {
				
				$('#people_type_hidden_owner').val(0);
				
				$("#PeopleSearchForm").submit();
				
			}
			
		});
		
		$('#people_type_generalmanager').on('change', function(e){
			
			if($(this).prop('checked'))
			
			{				
				
				$('#people_type_hidden_generalmanager').val(1);
				
				$("#PeopleSearchForm").submit();
				
				} else {
				
				$('#people_type_hidden_generalmanager').val(0);
				
				$("#PeopleSearchForm").submit();
				
			}
			
		});
		
		$('#people_type_accountant').on('change', function(e){
			
			if($(this).prop('checked'))
			
			{				
				
				$('#people_type_hidden_accountant').val(1);
				
				$("#PeopleSearchForm").submit();
				
				} else {
				
				$('#people_type_hidden_accountant').val(0);
				
				$("#PeopleSearchForm").submit();
				
			}
			
		});
		
		
		
		var showSearch = '<?php echo $showSearchForm;?>';
		
		if(showSearch==1){
			
			$( "#SearchFormArea" ).show();
			
			$( ".advance_search_box_1" ).hide();
			
			}else{
			
			$( "#SearchFormArea" ).hide();
			
		}
		
		$( "#SearchFormShow, .shprc" ).click(function() {
			
			$( "#SearchFormArea" ).slideToggle( "slow" );
			
			$( ".advance_search_box_1" ).slideToggle("slow" );
			
		});
		
		$( "#SearchFormHide, .shprc,.SearchCancel" ).click(function() {
			
			$( "#SearchFormArea" ).slideToggle( "slow" );	
			
			if(showSearch==0){
				
				$( ".advance_search_box_1" ).slideToggle("slow" );
				
				}else{
				
				$( ".advance_search_box_1" ).slideDown();
				
			}
			
		});
		
		//Bottom Search Form 	
		
		
		
		var showSearchBottom = '<?php echo $showSearchFormBottom;?>';
		
		if(showSearchBottom==1){
			
			$( "#SearchFormAreaBottom" ).show();
			
			$( ".advance-search-bottom" ).hide();
			
			}else{
			
			$( "#SearchFormAreaBottom" ).hide(); 
			
		}
		
		$( "#SearchFormShowBottom" ).click(function() {
			
			$( "#SearchFormAreaBottom" ).slideToggle( "slow" );
			
			$( ".advance-search-bottom" ).slideToggle("slow" );
			
			$('html,body').animate({
				
			scrollTop: $("#SearchFormBottom").offset().top},
			
			'slow');
			
		});
		
		
		
		$( "#SearchFormHideBottom, .shprc,.SearchCancelBottom" ).click(function() {
			
			$( "#SearchFormAreaBottom" ).slideToggle( "slow" );	
			
			if(showSearchBottom==0){
				
				$( ".advance-search-bottom" ).slideToggle("slow" );
				
				}else{
				
				$( ".advance-search-bottom" ).slideDown();
				
			}
			
		});
		
		//End Search Bottom Form
		
		
		
	});
	
	
	
	function deletepeople() {
		
		if (confirm("Are you sure you want to delete this people ?")) {
			
			return true;
			
		}
		
		return false;
		
	}
	function resendEmail() {
		
		if (confirm("Are you sure you want to resend email ?")) {
			
			return true;
			
		}
		
		return false;
		
	}
	
	function deletekey() {
		if (confirm("Are you sure you want to delete this key ?")) {
			return true;
		}
		return false;
		
	}
	
	
	
	function export_data()
	
	{
		
	    $.ajax({
			
			
			
			type:'POST',
			
			data:{},
			
			url:'<?php echo site_url('people/export_people_data') ?>',
			
			success:function(){
				
				
				
			}
			
		});	
		
	}
	
	
	
	
	
	$(document).on("change", "#avatar", function()
	
	{					 
		
		
		
		
		
		
		
		var file_data = $(this).prop("files")[0];   // Getting the properties of file from file field
		
		
		
		var form_data = new FormData();                  // Creating object of FormData class
		
		
		
		form_data.append("import_csv", file_data);             // Appending parameter named file with properties of file_field to form_data
		
		//form_data.append("user_id", 123);                 // Adding extra parameters to form_data
		
		$.ajax({
			
			url: "<?php echo site_url('people/Import_people'); ?>",							
			
			cache: false,
			
			contentType: false,
			
			processData: false,
			
			data: form_data,                         // Setting the data attribute of ajax with file_data
			
			type: 'post',
			
			success:function(resp)
			
			{
				
				
				
				console.log(resp);
				
				$('#myModalimport').html(resp).modal();	
				
				$('.modal-dialog').css('width', '1220px');
				
			}
			
		});
		
		
		
	});
	
</script>
<div id="vendorpage" class="people_managementPage">
	
	<div class="maintopbg vendorbg1">
		<div class="container text-center">
			<div class="page-name-display">
				<h2>People <strong>Management</strong></h2>
				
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
						<?php //$paging_result_end
						echo "Displaying $paging_result_start - ".paginationDropdown()." of $paging_result_total";?></div>
				</div>
				<div class="col-sm-30">
					<div class="pagination-custom"><?php echo $paginglinks;?></div>
				</div>
				<div class="col-sm-10">
					
					<?php 
						if(check_privileges('Add-People')==true){ 
							if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>
							<a id="row_modal_1" target="_blank" href="#" onclick="ShowFreeUserLimitMessage('People')" class="btn greenbtn smallbtn btn-action" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add Person</a>
							<?php }else{ ?>
							<a target="_blank" href="<?php echo site_url('add-people');?>" class="btn greenbtn btn-action">Add Person</a>
						<?php } } ?>
						
				</div>
			</div>
			
		</div>
		
		<div class="table-responsive">
			
			<div id="table-container">
				<div class="container">
					<div class="row people-list-row divHeadingRow">
						<div class="col-md-4 col-xs-3"></div>
						<div class="col-md-14 person_header col-xs-49">Person</div>
						<div class="col-md-16 details_header col-xs-48">Details</div>
						<div class="col-md-35 roles_header hidden-xs">Roles</div>
						<div class="col-md-10 sales_manager_header hidden-xs">Sales Manager</div>
						<div class="col-md-21 actions_header hidden-xs">Actions</div>
						
						
					</div>
					
					<?php
						//echo $this->db->last_query();die;
						//pr($peopleRecords); die;
						
						if(check_privileges('people')==true){
							
							if(isset($peopleRecords) && $peopleRecords!="") { 
								foreach($peopleRecords as $record){
									$peopleRoles = $record["AssignedCompanyRole"];
									
									$People_type = $record['company_role'];
									
									if($record['EmailAddress'] != 'NULL') {
										$emailaddress = mailto($record['EmailAddress'], $record['EmailAddress']);
										}else{
										$emailaddress='';
									}
								?>
								
								<div class="row people-list-row">
									<div class="col-md-4 col-xs-12" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>">
										<div class="people_circle"> 
										<?php echo strtoupper(substr($record['FirstName'],0,1).substr($record['LastName'],0,1));?></div>
									</div>
									
									<div class="col-md-14 col-xs-39 nameEmailDiv" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><a class="nameAnchor" href="<?php echo site_url('people/view/');?>/<?php echo $record['PersonID']?>"> <?php echo $record['FirstName'].' '.$record['LastName'];?></a>
										
										<span class="subnametitle"> <?php
											if($record['Number']!=""){
												if($record['AreaCode']!=""){
													echo '('.$record['AreaCode'].')-';
												}
												echo $record['Number'];
											}
										?></span>
									</div>
									
									<div class="col-md-16 col-xs-49 midDetailsColumn" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>">
										
										<span class="addressDisplaydtls"><?php 
											$jbaddress = (($record['AddressLine1']!=''?$record['AddressLine1'].', ':'').($record['City']!=''?$record['City'].', ':'').($record['State']!=''?$record['State'].', ':'').$record['Zip']);
											if(strlen($jbaddress)>20){
												echo substr($jbaddress,0,20).'...';
												}else{
												echo $jbaddress;
											}
										?></span>
										
										<?php echo $emailaddress; ?>
									</div>
									
									<div class="text-success col-md-35 col-xs-66 media_padding_text" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>">
										<?php
											//pr($peopleRoles);
											$peopleRolesArr = explode(',', $peopleRoles);
											foreach($peopleRolesArr as $rolename){
												if($rolename!=''){
													echo '<span class="color_circle '.str_replace(' ','',$rolename).'" title="'.$rolename.'">'.initials($rolename).'</span> &nbsp; ';
												}
											}
											
											//echo $record['Note'];
										?>
									</div>
									<div class="text-success col-md-10 col-xs-34 mobEditableBtn" >
										<?php if($this->session->userdata('UserRoleID')!=USER_ROLE_ADMINISTRATOR) { ?>
											
											<?php
												if(check_privileges('assign-sales-manager-people')==true){ 
												//pr($record['PersonID']);
												
													if($People_type == 'Sales Person' && $this->session->userdata('UserRoleID')!=USER_ROLE_ADMINISTRATOR) { ?>
													<span class="sales_manager" >Sales Manager</span>
													<select class="form-control"  name="sales-manager[]" onChange="assign_manager_saleperson(this.value,'<?php echo $record['PersonID'];?>')" >
														
														<option value="">Select Manager</option>
														
														<?php if(isset($managerList) && count($managerList)>0 && is_array($managerList)){
															
															foreach($managerList as $manager) {
																
																$selectedManager = '';
																
																if($manager['PersonID'] == $record['ManagerID'] ){
																	
																	$selectedManager = 'selected="selected"';
																	
																}
																
															?>
															
															<option value="<?php echo $manager['PersonID'];?>" <?php echo $selectedManager;?>><?php echo $manager['ManagerName'];?></option>
															
															<?php }
															
														} ?>
														
													</select>
													
												<?php } }  }?>
									</div>
									
									<div style="vertical-align: middle;" class="text-muted col-md-21 col-xs-34 action_height outerOfaction" id="<?php echo $record['PersonID'] ?>"><?php  /*<div>
										
									<a href="<?php echo site_url('people/view/');?>/<?php echo $record['PersonID']?>"><i class="fa fa-search jc-view-icon" title="View People"></i></a></div>*/?>
									<div class="innerOfaction">
									<?php  if(check_privileges('Edit-People')==true){ ?>
										
										<a target="_blank" href="<?php echo site_url('edit-people');?>/<?php echo $record['PersonID']?>" class="fa fa-edit table_ico yellow_ico" title="Edit"></a>
										
									<?php } ?>
									
									<?php  if(check_privileges('Delete-People')==true){ ?>
										
										<a href="<?php echo site_url('people/delete');?>/<?php echo $record['PersonID']?>" onclick="return deletepeople();" class="fa fa-close table_ico red_ico" title="Close"></a>
										
									<?php } ?>
									
									<?php  if(check_privileges('add-user')==true){ ?>
										
										<?php if($record['CompanyKeyID']=="" || $record['CompanyKeyID']==NULL) { ?>
											
										<a target="_blank" href="<?php echo site_url('people/adduser');?>/<?php echo $record['PersonID']?>" class="fa fa-user table_ico blue_ico" title="Issue Key"></a> </a>
										
										<?php }else { 
											if($record['IssuedTo'] == NULL || $record['IssuedTo'] == '' ) {
											?>
											<a href="<?php echo site_url('people/resendKeyEmail');?>/<?php echo $record['PersonID']?>" class="table_ico fa fa-envelope yellow_ico" title="Resend Email" onclick="return resendEmail();"></a> 
											<a href="<?php echo site_url('people/deleteCompanyKey');?>/<?php echo $record['PersonID']?>" class="fa fa-close table_ico red_ico" title="Delete User Key" onclick="return deletekey();"></a> 
										<?php } }
										if($record['CompanyKeyID']>0){
										?>
										<a href="<?php echo site_url('cards/change_key_permission?action=change_key&to_user_id='.$record['IssuedTo'].'&CompanyKeyID='.$record['CompanyKeyID']);?>" title="Change Key Permission" ><i class="fa fa-key table_ico red_ico" aria-hidden="true"></i></a> 
										
										<?php
										}
									} ?>
									</div>
									
								<div class="clear"></div></div>
								
								<input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >
								
								<input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >
								
							</div>
							
						<?php } }else { ?>
						
						<div class="no_data_found">
							
							<div class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </div>
							
						</div>
						
					<?php } } else { ?>
					
					<div class="no_data_found">
						
						<div class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of people list. </div>
						
					</div>
					
				<?php } ?>
				
			</div>
			<div id="bottom_anchor"></div>
		</div>
		<div class="row top-margin">
			
			<div class="col-sm-20"><div class="pagination-custom"><?php echo $paginglinks;?></div></div>
			
			<div class="col-sm-60 text-center">
			</div>
			
			<div class="col-sm-20 text-right"><div class="display_paging regular_font"><?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?></div>
			</div>
			
		</div>
		<div class="clear"></div>
		<div class="add_deletepaging actionCstm postnRelatve row">
			
			<div class="col-md-100 advance-search">
				
				<?php 
					if(check_privileges('add-people')==true){ 
						if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>
						<a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('People')" class="btn greenbtn smallbtn btn-action pull-right" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add </a>
						
						<?php }else{ ?>
						
						<a target="_blank" href="<?php echo site_url('add-people');?>" class="btn greenbtn smallbtn btn-action pull-right">Add Person</a>
						
					<?php } } ?>
					
			</div>
			
			
		</div>
		
	</div>
	
</div>

<?php //include 'userjs.php';?>

<script>
	
	$(document).ready(function(){
		
		$('[data-toggle="tooltip"]').tooltip(); 
		
		$(".peopleListTable td").click(function(){
			
			var cid = $(this).attr('id');	 
			
			if(cid!="" && cid!=undefined) {
				
				window.location='<?php echo site_url('people/view/');?>'+'/'+cid;
				
			}
			
		}); 
		
	});
	
	function assign_manager_saleperson(ManagerID,SalePersonID){  
		
		
		
		/* jQuery(document).ajaxStart(function () {
			
			//show ajax indicator
			
			ajaxindicatorstart('loading data.. please wait..');
			
			}).ajaxStop(function () {
			
			//hide ajax indicator
			
			ajaxindicatorstop();
			
		}); */
		
		$.ajax({   
			
			type: "POST",   
			
			url:  "<?php echo site_url('ajaxdata/assign_manager_saleperson');?>",   
			
			data: {SalePersonID:SalePersonID,ManagerID:ManagerID},  
			
			success: function(resp){  
				
				$("#assigned_sales_person_list").html(resp);
				
				//$('#myModal_1').html(resp).modal();
				
			}   
			
		});   
		
	}
	
</script> 

<!-- Free User Add Limit -->

<div class="modal fade" id="myModal_Add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> </div>

<div class="modal fade" id="myModalimport"  tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" ></div>

</div>







