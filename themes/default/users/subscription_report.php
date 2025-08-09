<?php 
   $showSearchForm = 0;
   if(isset($_GET['submit']) && $_GET['submit']!=""){
   	$showSearchForm = true;

   }

   $showSearchFormBottom = 0;

   if(isset($_GET['submitBottom']) && $_GET['submitBottom']!=""){

   	$showSearchFormBottom = true;

   }

   ?>

<link href="<?php echo SITE_THEME;?>default/assets/css/parsley.css" media="screen" type="text/css" />
<script src="<?php echo SITE_THEME;?>default/assets/js/parsley.min.js" type="text/javascript"></script>
  
<!--<script src="<?php //echo SITE_THEME;?>default/assets/js/jquery-1.10.2.js"></script>-->
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css">
<script type="text/javascript">

   $(function() {

   	$("#search_date").datepicker({changeYear: true});

   	$( "#search_date" ).datepicker( "option", "dateFormat", "mm/dd/y" );

   });

    $(function(){

   var showSearch = '<?php echo $showSearchForm;?>';

   	if(showSearch==1){

   		$( "#SearchFormArea" ).show();

   		$( ".advance-search" ).hide();

   	}else{

   		$( "#SearchFormArea" ).hide();	

   	}

   	$( "#SearchFormShow, .shprc" ).click(function() {

   		$( "#SearchFormArea" ).slideToggle( "slow" );

   $( ".advance-search" ).slideToggle("slow" );

   	});

   	$( "#SearchFormHide, .shprc,.SearchCancel" ).click(function() {

   		$( "#SearchFormArea" ).slideToggle( "slow" );

   		if(showSearch==0){

   $( ".advance-search" ).slideToggle("slow" );

   		}else{

   $( ".advance-search" ).slideDown();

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

   	

   	$('.username').autocomplete({

   		

   		source: function( request, response ) {

   $.ajax({

   url : '<?php echo site_url('users/autocomplete');?>',

   dataType: "json",

   method: 'post',

   data: {

      username: request.term,

      

   },

    success: function( data ) {

   	 response( $.map( data, function( item ) {

   		 

   		return {

   label: item.Username,

   value: item.Username ,

   data : item

   		}

   	}));

   }

   });

   		},

   autoFocus: true,	      	

   minLength: 0,

   select: function( event, ui ) {

   		

   }     	

   	});	

   	

   });

   function deleteItem() {

   	if (confirm("Are you sure you want to delete this user?")) {

   		return true;

   	}

   	return false;

   }

    function harddeleteItem() {
    if (confirm("Are you sure you want to hard delete this user?")) {

      return true;

    }

    return false;

   }
   	

</script>

<div id="vendorpage">
  <div class="maintopbg clientsbg1">
    <div class="container text-center">
      <div class="page-name-display">
        <h2>Subscription  <strong>Report</strong></h2>
      </div>

      <?php
      /*
      <div class="text-left page-name-btns">
        <input type="button" name="SearchFormShow" id="SearchFormShow" value="Advance Search" class="btn bluebtn btn-action">
        <?php  if(check_privileges('Add-User')==true){ ?>
        <a href="<?php echo site_url('administration/add-user');?>" class="btn btn-action greenbtn">Add</a>
        <?php } ?>
      </div>
      */

      ?>
    </div>
    <div class="clear invis"></div>
  </div>
  <div class="custom-change-width">
    <div class="add_deletepaging col-md-100 postnRelatve">
      <?php include 'searchuserform.php' ; ?>
    </div>
  </div>
  <div class="container text-center">
    <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
    <div class="col-md-100">
      <div class="text-left zdisplaying col-md-10" ></div>
      <div class="col-md-80 text-right margin-bottom-11 "> </div>
      <div class="col-md-10 text-right margin-bottom-11 "> <?php echo paginationDropdown();?> </div>
      <div class="col-md-100">
        <div class="col-md-15" style="text-align:left"><?php echo $paginglinks;?></div>
        <div class="col-md-70" style="text-align:center">


          <?php

          /*<div class="aplhaAbhtsSort">
            <?php 
	foreach (range('A', 'Z') as $char) { 
	$seletedAlphaclass = 'Alpha';
			if($this->input->get('keyword')==$char){
				$seletedAlphaclass ="Alphaactive";
			}
	?>
            <a href="<?php echo site_url('administration/user-management'.$SearchPaging."&keyword=".$char);?>" class="<?php echo $seletedAlphaclass;?>"><?php echo $char;?></a>
            <?php };?>
          </div>
          */

          ?>
          <div class="clear"></div>
        </div>
        <div class="col-md-15" style="text-align:right"><?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?></div>
      </div>
    </div>
    <div class="clear invis">&nbsp;</div>
    <div class="top-margin">
      <table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="vendorpagetop">
        <thead>
          <tr class="txtalighright">
              <th>First Last Name (Email ID)
              </th>
            <th>Jobs</th>
            <th>Clients</th>
            <th>Vendors</th>
            <th>Payments</th>
            <th width="4%">Keys</th>
            <th>Reps</th>
            <th>Location</th>
            <th>People</th>
            <th>Total Records</th>
            <th width="12%">Last Login </th>
            <th width="12%"> Jobcapper Sales Rep </th>
            <th> Edit Subcription </th>
            <th> Subcription End Date </th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php 
			$jobsTotal = 0; 
			$clientsTotal = 0;
			$vendorsTotal = 0;
			$paymentsTotal = 0;
			$locationsTotal = 0;
			$personsTotal = 0;
			$keysTotal = 0;
			$repsTotal = 0;
			$SumTotal = 0;
			
		  
		  if(isset($userRecords) && $userRecords!="") { 
			foreach($userRecords as $record){  
			?>
          <tr>
            <td scope="row" onclick="selectRow('<?php echo $record['ID'] ?>')"><?php echo $record['FirstName'].' '.$record['LastName'].' ('.$record['UserEmail'].')';?></td>
			<td scope="row" onclick="selectRow('<?php echo $record['ID'] ?>')"><?php echo $record['job_count'] ;?></td>
			<td scope="row" onclick="selectRow('<?php echo $record['ID'] ?>')"><?php echo $record['clients'] ;?></td>
			<td scope="row" onclick="selectRow('<?php echo $record['ID'] ?>')"><?php echo $record['vendors'] ;?></td>
			<td scope="row" onclick="selectRow('<?php echo $record['ID'] ?>')"><?php echo $record['payment'] ;?></td>
			<td scope="row" onclick="selectRow('<?php echo $record['ID'] ?>')"><?php echo $record['keys'] ;?></td>
			<td scope="row" onclick="selectRow('<?php echo $record['ID'] ?>')"><?php echo $record['reps'] ;?></td>
            <td scope="row" onclick="selectRow('<?php echo $record['ID'] ?>')"><?php echo $record['location'];?></td>
			<td scope="row" onclick="selectRow('<?php echo $record['ID'] ?>')"><?php echo $record['persons'];?></td>
			<?php 
			$jobsTotal += $jobs = $record['job_count']; 
			$clientsTotal += $clients = $record['clients'];
			$vendorsTotal += $vendors = $record['vendors'];
			$paymentsTotal += $payments = $record['payment'];
			$locationsTotal += $locations = $record['location'];
			$personsTotal += $persons = $record['persons'];
			$keys = $record['keys'];
			$keys = explode('/',$keys);
			$keysTotal += $keys[0];
			$repsTotal += $reps = $record['reps'];
			$SumTotal += $total = $jobs + $clients + $vendors + $payments + $locations + $persons +$keys[0];			
			?>
			
            <td scope="row" onclick="selectRow('<?php echo $record['ID'] ?>')"><?php  
			//echo $jobs .'+'. $clients .'+'. $vendors .'+'. $payments .'+'. $locations .'+'. $persons .'+'.$keys[0].'+'.
			echo $total;?></td>
            
           
			<td scope="row" onclick="selectRow('<?php echo $record['ID'] ?>')" align="right"><?php echo $record['last_login'];?></td>
            <td class="text-success " onclick="selectRow('<?php echo $record['ID'] ?>')" >
			<?php
			if($this->session->userdata('UserRoleID')==USER_ROLE_ADMINISTRATOR ){
			?>
			
			<select name="salesRep" id="salesRep" class="form-control" <?php if($this->session->userdata('UserRoleID')==USER_ROLE_ADMINISTRATOR || $this->session->userdata('UserRoleID')==USER_ROLE_JOBCAPPER_SALES_REP ){ ?> onchange="assignsalesRep(this.value,'<?php echo $record['ID']; ?>')"  <?php } ?> >
			<option value="">Select Sales Rep &nbsp;&nbsp;&nbsp;&nbsp; </option>
			<?php
			
			if(!empty($salesrep)){
			foreach($salesrep as $salesde){
			
			if($this->session->userdata('UserRoleID')==USER_ROLE_ADMINISTRATOR || $this->session->userdata('UserRoleID')==USER_ROLE_JOBCAPPER_SALES_REP ){
			?>
			<option <?php if($salesde["salesrepid"]==$record['SalesRepID']){echo 'selected="selected"';}?> value="<?php echo $salesde["salesrepid"]; ?>"><?php echo $salesde["Username"]; ?></option>
			<?php
			}else{
			if($salesde["salesrepid"]==$record['SalesRepID']){
			?>
			<option <?php echo 'selected="selected"';?> value="<?php echo $salesde["salesrepid"]; ?>"><?php echo $salesde["Username"]; ?></option>
			<?php
			}}
			} } ?>
			</select>
			
			<?php
			
			}
			?>
			</td>
			<td>
			
			<?php if($this->session->userdata('UserRoleID')==USER_ROLE_ADMINISTRATOR ){?>
			 <span class="addsubscriptionicon" ><a href="javascript:void(0)" title="Edit Subscription" onclick="addUserSubscription('<?php echo $record['FirstName'].' '.$record['LastName']; ?>','<?php echo $record['ID']; ?>')" ><img width="30px" src="<?php echo SITE_THEME;?>default/assets/images/subscription.png" /></a></span>
			<?php } ?>
			</td>
			 <td><?php echo (isset($record["subscription"][0]["EndDate"]) && $record["subscription"][0]["EndDate"]!='')?date('m/d/Y',strtotime($record["subscription"][0]["EndDate"])):''; ?></td>

			<td>
        <a href="<?php echo site_url('userdelete/index');?>/<?php echo $record['ID']?>" onclick="return harddeleteItem();"><i class="fa fa-close table_ico red_ico"  title="Delete"></i></a>
      </td>
          </tr>
          <?php } }else { ?>
          <tr class="no_data_found">
            <td class="text-success" colspan="5" align="center" style="text-align:center">No Records found in database </td>
          </tr>
          <?php } ?>
		  <tr class="no_data_found">
            <td class="text-success" >Total Records</td>
            <td class="text-success" ><?php echo $jobsTotal; ?> </td>
            <td class="text-success" ><?php echo $clientsTotal; ?> </td>
            <td class="text-success" ><?php echo $vendorsTotal; ?> </td>
			<td class="text-success" ><?php echo $paymentsTotal; ?> </td>
			<td class="text-success" ><?php echo $keysTotal; ?> </td>
			<td class="text-success" ><?php echo $repsTotal; ?> </td>
			<td class="text-success" ><?php echo $locationsTotal; ?> </td>
			<td class="text-success" ><?php echo $personsTotal; ?> </td>
            
            <td class="text-success" ><?php echo $SumTotal; ?> </td>
            <td class="text-success" > </td>
            <td class="text-success" > </td>
            <td class="text-success" > </td>
            <td class="text-success" > </td>
          </tr>
		 		
        </tbody>
      </table>
      <div class="clear"></div>
    </div>
    <div class="col-md-100">
      <div class="col-md-15" style="text-align:left"><?php echo $paginglinks;?></div>
      <div class="col-md-70" style="text-align:center;">
        <?php /*<div class="aplhaAbhtsSort">
          <?php 
	foreach (range('A', 'Z') as $char) { 
	$seletedAlphaclass = 'Alpha';
			if($this->input->get('keyword')==$char){
				$seletedAlphaclass ="Alphaactive";
			}
	?>
          <a href="<?php echo site_url('administration/user-management'.$SearchPaging."&keyword=".$char);?>" class="<?php echo $seletedAlphaclass;?>"><?php echo $char;?></a>
          <?php };?>
        </div>*/?>
        <div class="clear"></div>
      </div>
      <div class="col-md-15" style="text-align:right"><?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?></div>
    </div>
    <div class="add_deletepaging martop actionCstm postnRelatve">
      <?php 
      /*<div class="col-md-17">

         <?php 

            if(check_privileges('Edit-User')==true || check_privileges('Delete-User')==true ){ ?> 

         <select id="useraction" name="useraction" class="form-control useraction">

            <option value="">Select Action</option>

            <?php 

               if(check_privileges('Edit-User')==true){ ?> 

            <option value="edit">Edit</option>

            <?php } 

               if(check_privileges('Delete-User')==true){ ?> 

            <option value="delete">Delete</option>

            <?php } ?>

         </select>

         <?php } ?>

      </div>*/
       ?>
      <?php
      /*<div class="col-md-28 advance-search">
        <input type="button" name="SearchFormShowBottom" id="SearchFormShowBottom" value="Advance Search" class="btn redbtn smallbtn btn-action">
        <?php if(check_privileges('Add-User')==true){ ?>
        <a href="<?php echo site_url('administration/add-user');?>" class="btn greenbtn smallbtn btn-action btn-mngnnoo">Add</a>
        <?php } ?>
      </div>*/
      ?>
      <?php include 'searchuserformbottom.php';?>
    </div>
  </div>
</div>
</div>

<div class="modal fade" id="myModal_subscription" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
<div class="modal-dialog"> 
    
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h3 class="modal-title"><center>Edit Subcription</center></h3>
      </div>
      <div class="modal-body">
        
		
		
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>

</div>


<script type="text/javascript">

function saveUserSubscription(){
var validate = true;
var instance_key = $('#keys_subscription').parsley();
if(!instance_key.isValid()){
$("#keys_subscription").addClass('parsley-error');
validate = false;
}

var instance_location = $('#location_subscription').parsley();
if(!instance_location.isValid()){
$("#location_subscription").addClass('parsley-error');
validate = false;
}

var instance_enddate = $('#enddate_subscription').parsley();
if(!instance_enddate.isValid()){
$("#enddate_subscription").addClass('parsley-error');
validate = false;
}

if(validate == false ){
return false;
}
if($('#useradd_subscription').parsley().validate()){
 $.ajax({
	    type: "POST",
	   url : '<?php echo site_url('users/add_subscription_for_user');?>',
	   dataType: "json",
	   method: 'post',
	   data: $("#useradd_subscription").serialize(),  
	   success: function( data ) {
			if(data.msg=='success'){
			alert('Subcription Added Successfully');
			 $('#myModal_subscription').modal('toggle');
			}
	   }
   });
   }
}



function addUserSubscription(Username,userid){

$.ajax({   
      type: "POST",
      url:  "<?php echo site_url('users/subscription_for_user_form');?>",   
      data: {'Username':Username,'userid':userid},  
      success: function(resp){
		 jQuery('#myModal_subscription').modal('show', {backdrop: 'static'});
        $('#myModal_subscription .modal-body').html(resp);
        $("#enddate_subscription").datepicker({changeYear: true});
      }   
    });   
	
/* if(confirm('Do You want to add subscription for '+Username)){


} */

}


function assignsalesRep(salesrepID=0, UserID){
if(salesrepID==''){
salesrepID=0
}
 $.ajax({

	   url : '<?php echo site_url('users/assignsalesrep');?>/'+salesrepID+'/'+UserID,
	   dataType: "json",
	   method: 'post',
	  	success: function( data ) {
			if(salesrepID==0){
			alert('Sales Rep Removed Successfully');
			return false;
			}
			alert('Sales Rep Assigned Successfully');
			return false;
		
	}
   });
}


$('.useraction').on('change', function() {

   var action = this.value ;

   var count = $(".Actioncheckbox:checked").length;

   if(action!='' && count >0 ){

   		if(count > 1){

   alert('You may perform action only one record at a time');

   }else{

   var ActionID = $( ".Actioncheckbox:checked").val();

   if(action=='edit'){

   location.href="<?php echo site_url('administration/edit-user');?>/"+ActionID;

   }else if(action=='delete'){

   if (confirm("Are you sure you want to delete this user?")) {

   location.href="<?php echo site_url('users/delete');?>/"+ActionID;

   }

   return false;

   }else{

   //location.href="<?php echo site_url('add-scenario');?>/"+ActionID;

   }

   }

   }else{

   alert('Please chose any one action and checked one checkbox');

   }

   });

</script>