<script type="text/javascript" src="<?php echo SITE_THEME; ?>default/assets/js/filter_option.js"></script>

<!--  
	@Developer: Ahan
	@Method: from navigationJs.php
	@Params: 
	@Creation Date: 10/23/2018
	@Description: add cookie.js file
-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>

<script>

$(document).ready(function(){

	$('#AccountType').on('change', function(){
		var elem = document.getElementById('AccountType');
		var parent = $(elem).parent().parent().parent();
		parent.siblings().remove();
	});
	$(".searchActionHeader").click(function(){
		$(".jc-search-topBar").slideToggle("fast");
	});
	
	$("form-top-navigation-search-box input").keypress(function (e) {
		if ((e.which && e.which == 13) || (e.keyCode && e.keyCode == 13)) {
			$('button[type=submit] .default').click();
			return false;
			} else {
			return true;
		}
	});
	var IsSubscriptionOver = '<?php echo $IsSubscriptionOver ?>';
	
	
	if(IsSubscriptionOver == 'yes') {
		
		$(".fa-edit,.addAction,.editAction,.deleteAction").click(function(){	
			$('#subscriptionOverMessage').modal('show');       
			return false;
		});
		$(".fa-close,.glyphicon-trash").click(function(){				
			$('#subscriptionOverMessage').modal('show');       
			return false;
		});
		$(".jobcapper-give-key").click(function(){				
			$('#subscriptionOverMessage').modal('show');       
			return false;
		});
		$(".open-AddDialog").click(function(){				
			$('#subscriptionOverMessage').modal('show');     	  
			return false;
		});
		
	}
	
	$(".searchActionHeader").click(function(){
		$(".jc-search-topBar").slideToggle("fast");
	});
	$.replaceSpecial=function(input){
		var input1=input.replace(/\"/g, '');
		return input1.replace(/\\/g, '');
	};
	//var navigationWelcomeUserName=$('#navigationWelcomeUserName').text();
	//$('#navigationWelcomeUserName').text($.replaceSpecial(navigationWelcomeUserName));






	$(".searchActionHeader").click(function(){
		$(".jc-search-topBar").slideToggle("fast");
	});
	
	$("form-top-navigation-search-box input").keypress(function (e) {
		if ((e.which && e.which == 13) || (e.keyCode && e.keyCode == 13)) {
			$('button[type=submit] .default').click();
			return false;
			} else {
			return true;
		}
	});
	var IsSubscriptionOver = '<?php echo $IsSubscriptionOver ?>';
	
	
	if(IsSubscriptionOver == 'yes') {
		
		$(".fa-edit,.addAction,.editAction,.deleteAction").click(function(){	
			$('#subscriptionOverMessage').modal('show');       
			return false;
		});
		$(".fa-close,.glyphicon-trash").click(function(){				
			$('#subscriptionOverMessage').modal('show');       
			return false;
		});
		$(".jobcapper-give-key").click(function(){				
			$('#subscriptionOverMessage').modal('show');       
			return false;
		});
		$(".open-AddDialog").click(function(){				
			$('#subscriptionOverMessage').modal('show');     	  
			return false;
		});
		
	}
	
	$(".searchActionHeader").click(function(){
		$(".jc-search-topBar").slideToggle("fast");
	});
	$.replaceSpecial=function(input){
		var input1=input.replace(/\"/g, '');
		return input1.replace(/\\/g, '');
	};
	//var navigationWelcomeUserName=$('#navigationWelcomeUserName').text();
	//$('#navigationWelcomeUserName').text($.replaceSpecial(navigationWelcomeUserName));

});



</script>


<link rel="stylesheet" href="<?php echo SITE_THEME; ?>default/assets/dist/css/bootstrap-multiselect.css" type="text/css">
<?php if ($currentClass != 'signup') { ?>
	   <!-- <script src="<?php //echo SITE_THEME;?>default/assets/js/jquery-ui.js"></script>-->
<?php } ?>
<script type="text/javascript" src="<?php echo SITE_THEME; ?>default/assets/dist/js/bootstrap-multiselect.js"></script> 
	


<script>



function updateBusinessCardFilter(th){
	
	if($(th).val() == 'business' ){
		$('#advance_site_filter option[value="business_first_name"], #advance_site_filter_mobile option[value="business_first_name"]').fadeOut();
		$('#advance_site_filter option[value="business_last_name"], #advance_site_filter_mobile option[value="business_last_name"]').fadeOut();
		$('#site_search_header_div div[name="business_first_name"]').fadeOut();
		$('#site_search_header_div div[name="business_last_name"]').fadeOut();
		}else{
		$('#advance_site_filter option[value="business_first_name"], #advance_site_filter_mobile option[value="business_first_name"]').fadeIn();
		$('#advance_site_filter option[value="business_last_name"], #advance_site_filter_mobile option[value="business_last_name"]').fadeIn();
	}	
	
}
		
		
	var JobStatusHtml='<div class="dynamic_common_advance_filter SScommen_search" name="job_number"><div class=" col-md-20 side_srch" ><label class="col-md-40">Job # :</label> <div class="sidesrch_select"><select class="form-control" name="job_status_modal" id="job_status_modal"><option value="all_status" <?php if (!isset($_GET["job_status_modal"]) || $_GET["job_status_modal"] == 'all_status') {
		echo 'selected="selected"';
	} ?>>All </option><option value="" <?php if (!isset($_GET["job_status_modal"]) || $_GET["job_status_modal"] == '') {
		 echo 'selected="selected"';
	 } ?>>Active</option><option value="inactive" <?php if (isset($_GET["job_status_modal"]) && $_GET["job_status_modal"] == 'inactive') {
		  echo 'selected="selected"';
	  } ?>>Inactive</option>';
	<?php
	foreach ($ASJobStatus as $status) {
		$selectedJobStatus = '';
		if (isset($_GET["job_status_modal"]) && $_GET["job_status_modal"] == $status['JobStatusID']) {
			$selectedJobStatus = 'selected="selected"';
		} elseif (trim($status['JobStatusName']) == 'Active') {
			continue;
			//$selectedJobStatus = 'selected="selected"';  
		}
		?>
			JobStatusHtml+='<option value="<?php echo $status['JobStatusID']; ?>" <?php echo $selectedJobStatus; ?>><?php echo $status['JobStatusName']; ?> </option>';
	<?php } ?>
	JobStatusHtml+='</select></div></div></div>';
	
	var JobNumberHtml='<div class="dynamic_common_advance_filter SScommen_search" name="job_number"><div class=" col-md-20 side_srch" ><label class="col-md-40">Job # :</label> <div class="sidesrch_select"><input placeholder="Job" type="text" class="form-control job_number_auto job_number ui-autocomplete-input ui-autocomplete-loading" name="job_number" onblur="setSiteFilter(\'job\')" value="<?php echo $this->input->get('job_number'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	var ClientHtml='<div class="dynamic_common_advance_filter SScommen_search" name="client"><div class=" col-md-20 side_srch" ><label class="col-md-40">Client :</label> <div class="sidesrch_select"><input placeholder="Client" autocomplete="off" type="text" class=" form-control clients_auto ui-autocomplete-input ui-autocomplete-loading dropdown_arrow" name="client_name" onblur="setSiteFilter(\'job\')" value="<?php echo $this->input->get('client_name'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	var RepHtml='<div class="dynamic_common_advance_filter SScommen_search" name="rep"><div class=" col-md-20 side_srch" ><label class="col-md-40">Rep :</label> <div class="sidesrch_select"><input placeholder="Rep" type="text" class="form-control sales_rep_auto ui-autocomplete-input ui-autocomplete-loading" name="repname" onblur="setSiteFilter(\'job\')" value="<?php echo $this->input->get('repname'); ?>" /></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	var ReportRepHtml='<div class="dynamic_common_advance_filter SScommen_search" name="report_rep"><div class=" col-md-20 side_srch" ><label class="col-md-40">Sales Rep :</label> <div class="sidesrch_select"><input placeholder="Sales Rep" type="text" class="form-control sales_rep_auto ui-autocomplete-input ui-autocomplete-loading" placeholder="All Rep" name="report_repname" id="report_repname"onblur="setSiteFilter(\'report\')" value="<?php echo $this->input->get('report_repname'); ?>" /></div></div></div>';
	//<div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div>
	var Contracthtml='<div class="dynamic_common_advance_filter SScommen_search contractMinMax" name="contract"><div class=" col-md-20 side_srch" ><label class="col-md-40">Contract$ Min:</label> <div class="sidesrch_select"><input placeholder="Min" type="text" class="form-control ui-autocomplete-input ui-autocomplete-loading" name="contract_amt_min" onblur="setSiteFilter(\'job\')" value="<?php echo $this->input->get('contract_amt_min'); ?>"  /></div></div><div class=" col-md-20 side_srch" ><label class="col-md-40">Max :</label> <div class="sidesrch_select"><input placeholder="Max" type="text" class="form-control ui-autocomplete-input ui-autocomplete-loading" name="contract_amt_max" onblur="setSiteFilter(\'job\')" value="<?php echo $this->input->get('contract_amt_max'); ?>" /></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	var Daterange='<div class="dynamic_common_advance_filter SScommen_search" name="date"><div class=" col-md-20 side_srch" ><label class="col-md-40">Start :</label> <div class="sidesrch_select"><input placeholder="Start" type="text" class="form-control" name="SSstart_date" id="start_date_job" onblur="setSiteFilter(\'SSstart_date\')" value="<?php echo $this->input->get('SSstart_date'); ?>" /></div></div><div class=" col-md-20 side_srch" ><label class="col-md-40">End :</label> <div class="sidesrch_select"><input placeholder="End" type="text" class="form-control" name="SSend_date" id="end_date_job" onblur="setSiteFilter(\'SSend_date\')" value="<?php echo $this->input->get('SSend_date'); ?>" /></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div> </div>'; 
	
	
	var VendorNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="Vendor_Name"><div class=" col-md-20 side_srch" ><label class="col-md-40">Name :</label> <div class="sidesrch_select"><input placeholder="Name" autocomplete="off" type="text" class=" vendor_name_auto form-control " name="vendor_name" onblur="setSiteFilter(\'Vendor_Name\')" value="<?php echo $this->input->get('vendor_name'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	var VendorNickNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="Vendor_Nick_Name"><div class=" col-md-20 side_srch" ><label class="col-md-40">Nick Name :</label> <div class="sidesrch_select"><input placeholder="Nick Name" autocomplete="off" type="text" class=" form-control " name="vendor_nick_name" onblur="setSiteFilter(\'vendor_nick_name\')" value="<?php echo $this->input->get('vendor_nick_name'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	var VendorEmailHtml='<div class="dynamic_common_advance_filter SScommen_search" name="Vendor_Email"><div class=" col-md-20 side_srch" ><label class="col-md-40">Email :</label> <div class="sidesrch_select"><input placeholder="Email" autocomplete="off" type="text" class=" form-control " name="vendor_email" onblur="setSiteFilter(\'vendor_email\')" value="<?php echo $this->input->get('vendor_email'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	var VendorAddressHtml='<div class="dynamic_common_advance_filter SScommen_search" name="Vendor_Address"><div class=" col-md-20 side_srch" ><label class="col-md-40">Address :</label> <div class="sidesrch_select"><input placeholder="Address" autocomplete="off" type="text" class=" form-control " name="vendor_address" onblur="setSiteFilter(\'vendor_address\')" value="<?php echo $this->input->get('vendor_address'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	var VendorCityHtml='<div class="dynamic_common_advance_filter SScommen_search" name="Vendor_City"><div class=" col-md-20 side_srch" ><label class="col-md-40">City :</label> <div class="sidesrch_select"><input placeholder="City" autocomplete="off" type="text" class=" form-control " name="vendor_city" onblur="setSiteFilter(\'vendor_city\')" value="<?php echo $this->input->get('vendor_city'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	
	
	var VendorStateHtml='<div class="dynamic_common_advance_filter SScommen_search" name="Vendor_State"><div class=" col-md-20 side_srch" ><label class="col-md-40">State :</label> <div class="sidesrch_select"><input placeholder="State" autocomplete="off" type="text" class=" form-control " name="vendor_state" onblur="setSiteFilter(\'vendor_state\')" value="<?php echo $this->input->get('vendor_state'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	var VendorZipcodeHtml='<div class="dynamic_common_advance_filter SScommen_search" name="Vendor_Zipcode"><div class=" col-md-20 side_srch" ><label class="col-md-40">Zip :</label> <div class="sidesrch_select"><input placeholder="Zip" autocomplete="off" type="text" class=" form-control " name="vendor_zipcode" onblur="setSiteFilter(\'vendor_zipcode\')" value="<?php echo $this->input->get('vendor_zipcode'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	var VendorPhoneNumberHtml='<div class="dynamic_common_advance_filter SScommen_search" name="Vendor_Phone_Number"><div class=" col-md-20 side_srch" ><label class="col-md-40">Phone Number :</label> <div class="sidesrch_select"><input placeholder="Phone Number" autocomplete="off" type="text" class=" form-control " name="vendor_phone_number" id="vendor_phone_number" onblur="setSiteFilter(\'vendor_phone_number\')" value="<?php echo $this->input->get('vendor_phone_number'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	
	var SSclientNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSclient_Name"><div class=" col-md-20 side_srch" ><label class="col-md-40">Name :</label> <div class="sidesrch_select"><input placeholder="Name" autocomplete="off" type="text" class="client_name_auto form-control " name="SSclient_name" onblur="setSiteFilter(\'SSclient_Name\')" value="<?php echo $this->input->get('SSclient_name'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	var SSclientEmailHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSclient_Email"><div class=" col-md-20 side_srch" ><label class="col-md-40">Email :</label> <div class="sidesrch_select"><input placeholder="Email" autocomplete="off" type="text" class=" form-control " name="SSclient_email" onblur="setSiteFilter(\'SSclient_email\')" value="<?php echo $this->input->get('SSclient_email'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	var SSclientAddressHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSclient_Address"><div class=" col-md-20 side_srch" ><label class="col-md-40">Address :</label> <div class="sidesrch_select"><input placeholder="Address" autocomplete="off" type="text" class=" form-control " name="SSclient_address" onblur="setSiteFilter(\'SSclient_address\')" value="<?php echo $this->input->get('SSclient_address'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	
	var SSclientCityHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSclient_City"><div class=" col-md-20 side_srch" ><label class="col-md-40">City :</label> <div class="sidesrch_select"><input placeholder="City" autocomplete="off" type="text" class=" form-control " name="SSclient_city" onblur="setSiteFilter(\'SSclient_city\')" value="<?php echo $this->input->get('SSclient_city'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	
	var SSclientStateHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSclient_State"><div class=" col-md-20 side_srch" ><label class="col-md-40">State :</label> <div class="sidesrch_select"><input placeholder="State" autocomplete="off" type="text" class=" form-control " name="SSclient_state" onblur="setSiteFilter(\'SSclient_state\')" value="<?php echo $this->input->get('SSclient_state'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	
	var SSclientZipcodeHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSclient_Zipcode"><div class=" col-md-20 side_srch" ><label class="col-md-40">Zip :</label> <div class="sidesrch_select"><input placeholder="Zip" autocomplete="off" type="text" class=" form-control " name="SSclient_zipcode" onblur="setSiteFilter(\'SSclient_zipcode\')" value="<?php echo $this->input->get('SSclient_zipcode'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	
	var SSclientPhoneNumberHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSclient_Phone_Number"><div class=" col-md-20 side_srch" ><label class="col-md-40">Phone Number :</label> <div class="sidesrch_select"><input placeholder="Phone Number" autocomplete="off" type="text" class=" form-control " name="SSclient_phone_number" id="SSclient_Phone_Number" onblur="setSiteFilter(\'SSclient_phone_number\')" value="<?php echo $this->input->get('SSclient_phone_number'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	
	var SSpeopleNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSpeople_Name"><div class=" col-md-20 side_srch" ><label class="col-md-40">Name :</label> <div class="sidesrch_select"><input placeholder="Name" placeholder="Name" autocomplete="off" type="text" class="people_name_auto form-control " name="SSpeople_name" onblur="setSiteFilter(\'SSclient_Name\')" value="<?php echo $this->input->get('SSpeople_name'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	var SSpeopleEmailHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSpeople_Email"><div class=" col-md-20 side_srch" ><label class="col-md-40">Email :</label> <div class="sidesrch_select"><input placeholder="Email" autocomplete="off" type="text" class=" form-control " name="SSpeople_email" onblur="setSiteFilter(\'SSclient_email\')" value="<?php echo $this->input->get('SSpeople_email'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	
	
	var SSpeopleTypeHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSpeople_type"><div class=" col-md-20 side_srch_FILTER" ><label class="col-md-40">Role :</label> <div class="sidesrch_select_FILTER"><select name="SSpeople_type[]"  id="SSpeople_type" class=" form-control " multiple > <?php
	foreach ($CompanyRole as $comRole) {
		$selected = '';
		// if (in_array($comRole['ID'], $_GET["SSpeople_type"])) {
		// 	$selected = 'selected="selected"';
		// }
		  if (!empty($_GET["SSpeople_type"]) && is_array($_GET["SSpeople_type"])) {
        if (in_array($comRole['ID'], $_GET["SSpeople_type"])) {
            $selected = 'selected="selected"';
        }
    }
		 ?><option value="<?php echo $comRole['ID']; ?>" <?php echo $selected; ?>><?php echo $comRole['Label']; ?></option><?php } ?></select></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
		
			
	var SSpeoplePhoneNumberHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSpeople_Phone_Number"><div class=" col-md-20 side_srch" ><label class="col-md-40">Phone Number :</label> <div class="sidesrch_select"><input placeholder="Phone Number" autocomplete="off" type="text" class=" form-control " name="SSpeople_phone_number" id="SSpeople_Phone_Number" onblur="setSiteFilter(\'SSpeople_phone_number\')" value="<?php echo $this->input->get('SSpeople_phone_number'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	
	/* var SS_AccountHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SS_account"><div class=" col-md-20 side_srch" ><label class="col-md-40">Type :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="SS_account" onblur="setSiteFilter(\'SS_account\')" value="<?php echo $this->input->get('SS_account'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>'; */
	
	var SS_AccountTypeHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SS_Account"><div class=" col-md-20 side_srch" ><label class="col-md-40">Account Type :</label> <div class="sidesrch_select"><select name="AccountType" id="AccountType" class="form-control select_dropdown paymentaccount_dropdown" onchange="select_search_area(\'FinanceOpt\')"    data-parsley-error-message=""><option value="">Select Type</option>';
	//<option value="">Chart of Accounts</option>
	<?php

	foreach ($SSAccountlist_group as $AccountGroupkey => $AccountGroupValue) { ?>
			SS_AccountTypeHtml+='<optgroup label="<?php echo $AccountGroupkey ?>">';
			<?php
			foreach ($AccountGroupValue as $acCat => $accountList) {
				$selectedtext = "";

				if ($acCat == $_GET['AccountType']) {
					$selectedtext = "selected";
				}
				?>
					SS_AccountTypeHtml+='<option value="<?php echo $acCat; ?>" data-acType="<?php echo $AccountGroupkey ?>" <?php echo $selectedtext; ?> 		<?php echo $selectedtext; ?>  ><?php echo $accountList; ?></option>';
			<?php } ?>
			SS_AccountTypeHtml+='</optgroup">';
	<?php } ?>
	
	SS_AccountTypeHtml+='</select></div></div></div>';
			
			
			
			
	<!--<div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div>-->
	
	var SS_Finance_DateHtml='<div class="dynamic_common_advance_filter SScommen_search financial_addtional_filter" name="SS_Finance_Date"><div class=" col-md-20 side_srch" ><label class="col-md-40">Date Start :</label> <div class="sidesrch_select datepicker_field"><input placeholder="Date Start" autocomplete="off" type="text" id="start_date_job" class=" form-control " name="SS_finance_start_date" onblur="setSiteFilter(\'SS_finance_start_date\')" value="<?php echo empty($this->input->get('SS_finance_start_date')) ? $dateStartFilter : $this->input->get('SS_finance_start_date'); ?>" ></div></div><div class=" col-md-20 side_srch" ><label class="col-md-40">End :</label> <div class="sidesrch_select datepicker_field"><input placeholder="End" autocomplete="off" type="text" class=" form-control " id="end_date_job" name="SS_finance_end_date" onblur="setSiteFilter(\'SS_finance_end_date\')" value="<?php echo empty($this->input->get('SS_finance_end_date')) ? $dateEndFilter : $this->input->get('SS_finance_end_date'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
	
	var SS_FinancePaymentCategoryHtml='<div class="dynamic_common_advance_filter SScommen_search financial_addtional_filter" name="SS_FinancePaymentCategory"><div class=" col-md-30 side_srch" ><label class="col-md-40">Payment Category :</label> <div class="sidesrch_select"><select name="SS_finance_payment_category" class="form-control  select_dropdown paymentcategory_dropdown" data-parsley-error-message=""><option value="">Select</option>';
	
	<?php
	foreach ($PaymentExpenseRecords as $AccountGroupkey => $AccountGroupValue) { ?>
			SS_FinancePaymentCategoryHtml+='<optgroup label="<?php echo key($AccountGroupValue); ?>">';
			<?php
			foreach ($AccountGroupValue[key($AccountGroupValue)] as $expense_key => $expenseval) {
				$selectedtext = "";
				if ($expenseval['EntityID'] == $_GET['SS_finance_payment_category']) {
					$selectedtext = "selected";
				} ?>
						SS_FinancePaymentCategoryHtml+='<option value="<?php echo $expenseval['EntityID']; ?>" <?php echo $selectedtext; ?> ><?php echo $expenseval['Name']; ?></option>';
					<?php
			} ?>
					SS_FinancePaymentCategoryHtml+='</optgroup>';
					<?php
	}

	?>
			SS_FinancePaymentCategoryHtml+='</select></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
			
			var SS_FinancePayeeHtml='<div class="dynamic_common_advance_filter SScommen_search financial_addtional_filter" name="SS_FinancePayee"><div class=" col-md-20 side_srch" ><label class="col-md-40">Payee :</label> <div class="sidesrch_select"><input placeholder="Search By Payee" autocomplete="off" type="text" class=" form-control finance_payee_auto" name="SS_finance_payee" onblur="setSiteFilter(\'SS_finance_payee\')" value="<?php echo $this->input->get('SS_finance_payee'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
			
			var SS_FinanceCheckHtml='<div class="dynamic_common_advance_filter SScommen_search financial_addtional_filter" name="SS_FinanceCheck"><div class=" col-md-20 side_srch" ><label class="col-md-40">Check # Min:</label> <div class="sidesrch_select"><input placeholder="Check # Min" autocomplete="off" type="text" class=" form-control " name="SS_finance_check_min" onblur="setSiteFilter(\'SS_finance_check_min\')" value="<?php echo $this->input->get('SS_finance_check_min'); ?>" ></div></div><div class=" col-md-20 side_srch" ><label class="col-md-40">Max:</label> <div class="sidesrch_select"><input placeholder="Max" autocomplete="off" type="text" class=" form-control " name="SS_finance_check_max" onblur="setSiteFilter(\'SS_finance_check_max\')" value="<?php echo $this->input->get('SS_finance_check_max'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
			
			
			var SS_FinanceJobHtml='<div class="dynamic_common_advance_filter SScommen_search financial_addtional_filter" name="SS_FinanceJob"><div class=" col-md-20 side_srch" ><label class="col-md-40">Job # :</label> <div class="sidesrch_select"><input placeholder="Search By Job" autocomplete="off" type="text" class="finance_job_auto form-control " name="SS_finance_job" onblur="setSiteFilter(\'SS_finance_job\')" value="<?php echo $this->input->get('SS_finance_job'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
			
			var SS_FinanceClientJobHtml='<div class="dynamic_common_advance_filter SScommen_search financial_addtional_filter" name="SS_FinanceClient"><div class=" col-md-20 side_srch" ><label class="col-md-40">Client Name :</label> <div class="sidesrch_select"><input placeholder="Search By Client" autocomplete="off" type="text" class="finance_name_auto  form-control " name="SS_finance_client" onblur="setSiteFilter(\'SS_finance_client\')" value="<?php echo $this->input->get('SS_finance_client'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
			
			var SS_FinanceAmountJobHtml='<div class="dynamic_common_advance_filter SScommen_search financial_addtional_filter" name="SS_FinanceAmount"><div class=" col-md-20 side_srch" ><label class="col-md-40">Amount Min:</label> <div class="sidesrch_select"><input placeholder="Amount Min" autocomplete="off" type="text" class=" form-control " name="SS_finance_amount_min" onblur="setSiteFilter(\'SS_finance_amount_min\')" value="<?php echo $this->input->get('SS_finance_amount_min'); ?>" ></div></div><div class=" col-md-20 side_srch" ><label class="col-md-40">Max:</label> <div class="sidesrch_select"><input placeholder="Max" autocomplete="off" type="text" class=" form-control " name="SS_finance_amount_max" onblur="setSiteFilter(\'SS_finance_amount_max\')" value="<?php echo $this->input->get('SS_finance_amount_max'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
			
			<?php

			$report_from = ($this->input->get('report_from') != '') ? $this->input->get('report_from') : date("m/d/Y", strtotime("-1 month", strtotime(date("Y-m-d"))));
			$report_to = ($this->input->get('report_to') != '') ? $this->input->get('report_to') : date("m/d/Y");
			?>
			
			var SS_ReportDateHtml='<div class="dynamic_common_advance_filter SScommen_search" name="report_date"><div class=" col-md-20 side_srch" ><label class="col-md-40">Start: </label> <div class="sidesrch_select datepicker_field1"><input placeholder="Start" type="text" class="form-control" name="report_from" id="start_date_job" onblur="setSiteFilter(\'report_from\')" value="<?php echo $report_from; ?>" /></div></div><div class=" col-md-20 side_srch" ><label class="col-md-40">End :</label> <div class="sidesrch_select datepicker_field1"><input placeholder="End" type="text" class="form-control" name="report_to" id="end_date_job" onblur="setSiteFilter(\'report_to\')" value="<?php echo $report_to; ?>" /></div></div> </div>'; 
			
			//<div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div>
			
			/* Business Card page searching variables */
			
			var business_FirstNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_first_name"><div class="col-md-15 side_srch" ><label>First Name: &nbsp;</label> <div class="sidesrch_select"><input placeholder="First Name" autocomplete="off" type="text" class=" vendor_name_auto form-control " name="first_name" onblur="setSiteFilter(\'first_name\')" value="<?php echo $_GET['first_name']; ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
			
			
			var business_LastNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_last_name"><div class="col-md-15 side_srch"><label>Last Name: &nbsp;</label> <div class="sidesrch_select"><input placeholder="Last Name" autocomplete="off" type="text" class=" vendor_name_auto form-control " name="last_name" onblur="setSiteFilter(\'last_name\')" value="<?php echo $this->input->get('last_name'); ?>" ></div></div><div class="col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
			
			var business_CompanyNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_company"><div class=" col-md-20 side_srch" ><label>Company Name: &nbsp;</label> <div class="sidesrch_select"><input placeholder="Comapny Name" autocomplete="off" type="text" class=" vendor_name_auto form-control " name="company" onblur="setSiteFilter(\'company\')" value="<?php echo $this->input->get('company'); ?>" ></div></div><div class="col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
			
			
			
			var business_TradeNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_trade"><div class=" col-md-15 side_srch" ><label>Trade: &nbsp;</label> <div class="sidesrch_select"><select name="profile_skill" class="form-control"><option value=""> Select Trade</option><?php echo AllTrades(); ?></select></div></div> <div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div> <div class="dynamic_common_advance_filter SScommen_search" name="trade"><div class=" col-md-10 side_srch upper_btns_cards_business " > <a href="#" data-target="#example-content" data-toggle="modal" id="selectTradeFilter">Select Trade</a>   </div></div></div>';
			/* var business_TypeNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_type"><div class=" col-md-20 side_srch" ><label class="col-md-40">Type:</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" vendor_name_auto form-control " name="type" onblur="setSiteFilter(\'type\')" value="<?php echo $this->input->get('type'); ?>" ></div></div></div>'; */
			
			var business_RoleNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_role"><div class=" col-md-15 side_srch" ><label>Role: &nbsp;</label> <div class="sidesrch_select"><select name="role" class="form-control"><option value=""> Select Role</option><?php foreach ($profileCategoryMain as $comRole) { ?><option value="<?php echo $comRole['ID']; ?>" <?php if ($_GET['role'] == $comRole['ID']) {
					   echo "selected";
				   } ?>> <?php echo $comRole['Label']; ?></option><?php } ?></select></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
			
			var business_StateNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_State"><div class=" col-md-10 side_srch" ><label>State: </label> <div class="sidesrch_select"><select name="state" class="form-control" id="businessStateDropdown" onchange="statedrodown(this);"><option value=""> Select State</option><?php //echo LeadState(); ?><input type="hidden" name="tabs" value="<?php echo $_GET['tabs']; ?>"/></select></div></div></div>';
			
			var business_CityNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_city"><div class=" col-md-15 side_srch" ><label>City: &nbsp;</label> <div class="sidesrch_select"><select name="city" class="form-control" id="business_city_dropdown" ><option> Select City</option><?php //echo Leadcity(); ?></select></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>'; 
			
			
			/*  var business_CityNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_City"><div class=" col-md-20 side_srch" ><label>City:</label> <div class="sidesrch_select"><input type="text" name="city" class=" vendor_name_auto form-control "/></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>'; */
			
			var business_ZipcodeNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_Zipcode"><div class=" col-md-10 side_srch" ><label>Zipcode:&nbsp; </label> <div class="sidesrch_select"><input placeholder="Zipcode" type="text" name="zipcode" class=" vendor_name_auto form-control" value="<?php echo $this->input->get('zipcode'); ?>"/></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';
			
			var business_TypeHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_Zipcode"><div class=" col-md-12 side_srch" ><label>Type:&nbsp; </label> <div class="sidesrch_select"><select class="form-control" name="search_type" onchange="updateBusinessCardFilter(this)">	  <option value="">All</option> <option value="user" <?php if ($_GET['search_type'] == 'user') {
				echo "selected";
			} ?>>User</option> <option value="business" <?php if ($_GET['search_type'] == 'business') {
				echo "selected";
			} ?>>Business</option></select></div></div></div>';
			
			
			<?php

			$loaddefault = 0;

			if ($CI->uri->segment(2) == 'index' && $CI->uri->segment(1) == 'jobs' || ($CI->uri->segment(2) == 'addjob' && $CI->uri->segment(1) == 'client')) {
				?>
					select_search_area('Job');
					$('#ASpage_name').val('Job');
					//$("#site_export_link").attr('href','<?php echo base_url('jobs/export_jobs/' . $_GET['AccountID'] . '?' . $_SERVER["QUERY_STRING"]); ?>');
					<?php
			}

			if (($CI->uri->segment(2) == 'index' || $CI->uri->segment(2) == 'add' || $CI->uri->segment(2) == 'edit' || $CI->uri->segment(2) == 'view') && $CI->uri->segment(1) == 'vendor') {

				?>
					select_search_area('Vendor');
					$('#ASpage_name').val('Vendor');
					<?php
			}

			if (($CI->uri->segment(2) == 'index' || $CI->uri->segment(2) == 'client_option' || $CI->uri->segment(2) == 'add' || $CI->uri->segment(2) == 'edit' || $CI->uri->segment(2) == 'view') && $CI->uri->segment(1) == 'client') {
				?>
					select_search_area('Client');
					$('#ASpage_name').val('Client');
					<?php
			}
			if (($CI->uri->segment(2) == 'index' || $CI->uri->segment(2) == 'add' || $CI->uri->segment(2) == 'edit' || $CI->uri->segment(2) == 'adduser') && $CI->uri->segment(1) == 'people') {
				?>
				
					select_search_area('People');
					$('#ASpage_name').val('People');
					<?php
			}
			if (($CI->uri->segment(2) == 'index' || $CI->uri->segment(2) == 'accounts') && $CI->uri->segment(1) == 'payments') {

				$Actypename = getAccountType();

				//pr($Actypename);die();
				?>
					//select_search_area('Finance');
					select_search_area('Finance');
					$('#ASpage_name').val('Finance');
					$('#AccountType').val('<?php echo $Actypename; ?>');
					//$("#site_export_link").attr('href','<?php echo base_url('payments/export_payments/' . $_GET['AccountID'] . '?' . $_SERVER["QUERY_STRING"]); ?>');
					<?php
			}

			if ($CI->uri->segment(2) == 'commission' && $CI->uri->segment(1) == 'reports') {
				?>
					$('#ASpage_name').val('reports');
					$('#report_status_modal').val('reports_commission');
					select_search_area('reports');
					<?php
					$loaddefault = 1;
			}

			if ($CI->uri->segment(2) == 'jobs' && $CI->uri->segment(1) == 'reports') {
				?>
					$('#ASpage_name').val('reports');
					$('#report_status_modal').val('reports_jobs');
					select_search_area('reports');
				
				
					<?php
					$loaddefault = 1;
			}

			if ($CI->uri->segment(2) == 'profitLoss' && $CI->uri->segment(1) == 'reports') {
				?>
					$('#ASpage_name').val('reports');
					$('#report_status_modal').val('reports_profit');
					select_search_area('reports');
					<?php
					$loaddefault = 1;
			}

			if ($CI->uri->segment(2) == 'subscription_report' && $CI->uri->segment(1) == 'users') {
				?>
					$('#ASpage_name').val('reports');
					$('#report_status_modal').val('reports_subscription');
					select_search_area('reports');
					<?php
					$loaddefault = 1;
			}



			if ($CI->uri->segment(2) == 'my_business_cards' && $CI->uri->segment(1) == 'cards') {
				?>
					$('#ASpage_name').val('business_card');
					select_search_area('business_card');
				
					<?php
			}



			?>
			var Job=Client=Rep=Contract=Dated=Vendor_Name=Vendor_Nick_Name=Vendor_Email=Vendor_Address=Vendor_Phone_Number=SSclient_Name=SSclient_Email=SSclient_Address=SSclient_City=SSclient_State=SSclient_Zipcode=SSclient_Phone_Number=SSpeople_Name=SSpeople_Email=SSpeople_type=SSpeople_Phone_Number=SS_AccountType=SS_Account=SS_Finance_Date=SS_FinancePaymentCategory=SS_FinancePayee=SS_FinanceCheck=SS_FinanceJob=SS_FinanceClient=SS_FinanceAmount=Vendor_City=Vendor_State=Vendor_Zipcode=report_date=report_rep=business_State=0;
			
			
			
			
			var openedreprot = 0; 
			function select_search_area(section, special = 0){
				$( "#export" ).show();
				$("#advance_site_filter, #advance_site_filter_mobile").show();
				
				Job=Client=Rep=Contract=Dated=Vendor_Name=Vendor_Nick_Name=Vendor_Email=Vendor_Address=Vendor_Phone_Number=SSclient_Name=SSclient_Email=SSclient_Address=SSclient_City=SSclient_State=SSclient_Zipcode=SSclient_Phone_Number=SSpeople_Name=SSpeople_Email=SSpeople_type=SSpeople_Phone_Number=SS_AccountType=SS_Account=SS_Finance_Date=SS_FinancePaymentCategory=SS_FinancePayee=SS_FinanceCheck=SS_FinanceJob=SS_FinanceClient=SS_FinanceAmount=Vendor_City=Vendor_State=Vendor_Zipcode=report_date=business_State=0;
				//
				<?php
				if (isset($_GET["report_repname"])) {
					?>
						report_rep=1;
						<?php
				} else {
					?>
						report_rep=0;
						<?php
				}
				?>
				
				<?php
				if (isset($_GET["report_from"])) {
					?>
						report_date=1;
						<?php
				} else {
					?>
						report_date=0;
						<?php
				}
				?>
				
				if(special==1){
					report_rep=0;
					report_date=0;
				}
				
				
				
				$("#report_status_opt_div").hide();
				$("#job_status_opt_div").hide();
				
				if(section!='reports' ){
					$("#report_status_modal").val('');
				}
				
				
				if(section=='Job'){
					$("#site_search_form").attr('action','<?php echo site_url('jobs'); ?>');
					$(".SScommen_search").remove();
					$("#job_status_opt_div").show();
					$(".job_search").show();
					//$(".vendor_search_filter").prop('disable',true);
					$("#job_status_modal").prop('disable',false);
					
					//$(".vendor_search_filter").attr('disable','disabled');
					$("#job_status_modal").removeAttr('disabled'); /* */
					
					
					
					$("#advance_site_filter, #advance_site_filter_mobile").find('option')
					.remove()
					.end()
					.append('<option value="" selected="selected">Add Filter</option><option value="job_number" >Job#</option><option value="client" >Client</option><option value="rep">Rep</option><option value="contract">Contract$</option><option value="date">Date</option>')
					.val('');
					
					
				}else
				if(section=='reports' ){
					$reportOpt = $("#report_status_modal :selected").val();
					
					<?php
					if (isset($_GET["report_repname"])) {
						?>
							//report_rep=1;
							<?php
					} ?>
						
						//report_rep=0;
						//alert('dsf');
						$("#report_status_opt_div").show();
						$(".SScommen_search").remove();
						
						$("#advance_site_filter, #advance_site_filter_mobile").show();
						
						$("#advance_site_filter, #advance_site_filter_mobile").find('option')
						.remove()
						.end()
						.append('<option value="" selected="selected">Add Filter</option>')
						.val('');
						
						if($reportOpt=='reports_commission'){
							openedreprot = 1;
							
							$("#site_search_form").attr('action','<?php echo site_url('reports/commission'); ?>');
							morefilter_on_change('SS_jobstatus');
							$("#advance_site_filter, #advance_site_filter_mobile").find('option')
							.remove()
							.end()
							.append('<option value="" selected="selected">Add Filter</option><option value="report_rep">Sales Rep</option>')
							.val('');
							morefilter_on_change('report_date');
							morefilter_on_change('report_rep');
						}else
						if($reportOpt=='reports_jobs'){openedreprot = 1;
							$("#site_search_form").attr('action','<?php echo site_url('reports/jobs'); ?>');
							morefilter_on_change('SS_jobstatus');
							
							$("#advance_site_filter, #advance_site_filter_mobile").find('option')
							.remove()
							.end()
							.append('<option value="" selected="selected">Add Filter</option><option value="report_rep">Sales Rep</option>')
							.val('');
							
							morefilter_on_change('report_date');
							morefilter_on_change('report_rep');
							
						}else
						if($reportOpt=='reports_profit'){openedreprot = 1;
							$("#site_search_form").attr('action','<?php echo site_url('reports/profitLoss'); ?>');
							$("#advance_site_filter, #advance_site_filter_mobile").hide();
							morefilter_on_change('report_date');
						}else	
						if($reportOpt=='reports_subscription'){openedreprot = 1;
							$("#site_search_form").attr('action','<?php echo site_url('administration/subscription-report'); ?>');
							
							$("#advance_site_filter, #advance_site_filter_mobile").hide();
							
							}else{
							openedreprot = 0;
						}
						
						//$("#site_search_form").attr('action','<?php echo site_url('jobs'); ?>');
						//if(openedreprot == 0 ){}
						
						
						
				}
				else if(section=='Vendor'){
					$("#site_search_form").attr('action','<?php echo site_url('vendor-management'); ?>');
					
					$(".SScommen_search").remove();
					$(".vendor_search").show();
					$("#job_status_opt_div").hide();
					$("#advance_site_filter, #advance_site_filter_mobile").find('option')
					.remove()
					.end()
					.append('<option value="" selected="selected">Add Filter</option>			<option value="Vendor_Name" >Name</option>			<option value="Vendor_Nick_Name" >Nick Name</option>			<option value="Vendor_Email">Email Address</option>			<option value="Vendor_Address">Address</option><option value="Vendor_City">City</option>	<option value="Vendor_State">State</option><option value="Vendor_Zipcode">Zip Code</option>		<option value="Vendor_Phone_Number">Phone Number</option>')
					.val('');
					$("#job_status_modal").prop('disable',true);
					$("#job_status_modal").attr('disable','disabled');
					}else if(section=='Client'){
					
					$("#site_search_form").attr('action','<?php echo site_url('client-management'); ?>');
					$(".SScommen_search").remove();
					$("#job_status_opt_div").hide();
					
					$("#advance_site_filter, #advance_site_filter_mobile").find('option')
					.remove()
					.end()
					.append('<option value="" selected="selected">Add Filter</option> <option value="SSclient_Name" >Name</option> <option value="SSclient_Email">Email Address</option> <option value="SSclient_Address">Address</option><option value="SSclient_City">City</option><option value="SSclient_State">State</option><option value="SSclient_Zipcode">Zip Code</option>	<option value="SSclient_Phone_Number">Phone Number</option>')
					.val('');
					$("#job_status_modal").prop('disable',true);
					$("#job_status_modal").attr('disable','disabled');
					}else if(section=='People'){
					
					$("#site_search_form").attr('action','<?php echo site_url('people-management'); ?>');
					$(".SScommen_search").remove();
					$("#job_status_opt_div").hide();
					
					$("#advance_site_filter, #advance_site_filter_mobile").find('option')
					.remove()
					.end()
					.append('<option value="" selected="selected">Add Filter</option> <option value="SSpeople_Name" >Name</option> <option value="SSpeople_Email">Email Address</option> <option value="SSpeople_type">Role</option>	<option value="SSpeople_Phone_Number">Phone Number</option>')
					.val('');
					$("#job_status_modal").prop('disable',true);
					$("#job_status_modal").attr('disable','disabled');
					}else if(section=='Finance' || section=='FinanceOpt' || section=='FinanceAcc' ){
					
					
					
					if(section=='FinanceAcc'){
						SS_AccountType=SS_Account=SS_Finance_Date=SS_FinancePaymentCategory=SS_FinancePayee=SS_FinanceCheck=SS_FinanceJob=SS_FinanceClient=SS_FinanceAmount=0;
						//morefilter_on_change('SS_Account');
						
						if($(".finalaccountnumber").val()!=''){
							$("#site_search_form").attr('action','<?php echo site_url('payments/index?AccountID='); ?>'+$(".finalaccountnumber").val());
							$("#advance_site_filter, #advance_site_filter_mobile").find('option')
							.remove()
							.end()
							.append('<option value="" selected="selected">Add Filter</option><option value="SS_Finance_Date">Date</option> <option value="SS_FinancePaymentCategory">Payment Category</option>	<option value="SS_FinancePayee">Payee</option><option value="SS_FinanceCheck">Check #</option><option value="SS_FinanceJob">Job#</option><option value="SS_FinanceClient">Client Name</option><option value="SS_FinanceAmount">Amount</option>')
							.val('');
							}else{
							$(".financial_addtional_filter").remove();
							SS_AccountType=SS_Account=SS_Finance_Date=SS_FinancePaymentCategory=SS_FinancePayee=SS_FinanceCheck=SS_FinanceJob=SS_FinanceClient=SS_FinanceAmount=0;
							//$("#siteSearchAppendArea").html('');
							//morefilter_on_change('SS_AccountType');
							
							$("#advance_site_filter, #advance_site_filter_mobile").find('option')
							.remove()
							.end()
							.append('<option value="" selected="selected">Add Filter</option>')
							.val('');
							
						}
						
						
					}else
					if(section=='FinanceOpt'){
						
						morefilter_on_change('SS_Account');
						SS_AccountType=SS_Account=SS_Finance_Date=SS_FinancePaymentCategory=SS_FinancePayee=SS_FinanceCheck=SS_FinanceJob=SS_FinanceClient=SS_FinanceAmount=0;
						/* $("#siteSearchAppendArea").html('');
						morefilter_on_change('SS_AccountType'); */
						
						$("#advance_site_filter, #advance_site_filter_mobile").find('option')
						.remove()
						.end()
						.append('<option value="" selected="selected">Add Filter</option>')
						.val('');
						
						}else{
						
						$("#site_search_form").attr('action','<?php echo site_url('payments/index'); ?>');
						$(".SScommen_search").remove();
						$("#job_status_opt_div").hide();
						
						morefilter_on_change('SS_AccountType');
						
						$("#advance_site_filter, #advance_site_filter_mobile").find('option')
						.remove()
						.end()
						.append('<option value="" selected="selected">Add Filter</option>')
						.val('');	
						//alert($(".paymentaccount_dropdown :selected").val());
						$("#job_status_modal").prop('disable',true);
						$("#job_status_modal").attr('disable','disabled');
						
					}
					
					
					
					
					
					}else if(section=='business_card'){
					
					$( "#export" ).hide();
					$("#site_search_form").attr('action','<?php echo site_url('cards/my_business_cards'); ?>');
					
					
					
					$(".SScommen_search").remove();
					$("#job_status_opt_div").hide();
					//morefilter_on_change('business_City');
					morefilter_on_change('business_type');
					morefilter_on_change('business_State');
					
					$("#advance_site_filter, #advance_site_filter_mobile").find('option')
					.remove()
					.end()
					.append('<option value="">Add Filter</option> <option value="business_first_name" style="display: block;">First Name</option><option value="business_last_name">Last Name</option>  <option value="business_company">Company</option> <option value="business_trade">Trade</option> <option value="business_role">Role</option>  <option value="business_city">City</option><option value="business_Zipcode">Zipcode</option></select>')
					.val('');
					$("#job_status_modal").prop('disable',true);
					$("#job_status_modal").attr('disable','disabled');
					
					
				}
				/* SS_Account,SS_Finance_Date, SS_FinancePaymentCategory, SS_FinancePayee, SS_FinanceCheck, SS_FinanceJob, SS_FinanceClient, SS_FinanceAmount
				*/
				
				//console.log($(".desktopAddfilterBtn").html());
				
			}
			
			/* function display_options(opt){
				
				if(opt=='job_number'){
				$( "#job_number_div" ).show();
				}else{
				$( "#job_number_div" ).hide();
				}
				
			} */
			
			function setSiteFilter(pagename){
				
				/* if(pagename=='job'){
					$("#site_search_form").submit();
					
					location.href = '';
				} */
				
				////$( ".site_search_header_div" ).append( "<p>Test</p>" );
				
			}
			
			
			/*SS_Account,SS_Finance_Date, SS_FinancePaymentCategory, SS_FinancePayee, SS_FinanceCheck, SS_FinanceJob, SS_FinanceClient, SS_FinanceAmount
			var FianceAccountNUmberHtml='<div class="dynamic_common_advance_filter SScommen_search" name="FinanceAccount_Number"><div class=" col-md-20 side_srch" ><label class="col-md-40">Client :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="FinanceAccount_Number" onblur="setSiteFilter(\'finance_account_number\')" value="<?php echo $this->input->get('vendor_phone_number'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>'; */
			
			
			/* <div class=" col-md-20 side_srch" ><label class="col-md-40">Start :</label> <input type="text" name=""> &nbsp; <label class="col-md-40" class="form-control">Start :</label> <input type="text" name=""  class="form-control"> */
			function changemultiselect(){
				if($('#SSpeople_type').length){
					$('#SSpeople_type').multiselect({
						buttonText: function(options) {
							if (options.length == 0) {
								return 'None selected ';
							}
							
							else if (options.length > 1) {
								return options.length + ' selected ';
								}else {
								var selected = '';
								options.each(function() {
									selected += $(this).text() + ', ';
								});
								return selected.substr(0, selected.length -2) + ' ';
							}
						},	
						
					});
				}
			}
			
			$(function() {
				
				changemultiselect();
				
				<?php
				$allfieldssearch = array('job_number' => 'job_number', 'client_name' => 'client', 'report_repname' => 'report_rep', 'repname' => 'rep', 'contract_amt_min' => 'contract', 'SSstart_date' => 'date', 'vendor_name' => 'Vendor_Name', 'vendor_nick_name' => 'Vendor_Nick_Name', 'vendor_email' => 'Vendor_Email', 'vendor_address' => 'Vendor_Address', 'vendor_city' => 'Vendor_City', 'vendor_state' => 'Vendor_State', 'vendor_zipcode' => 'Vendor_Zipcode', 'vendor_phone_number' => 'Vendor_Phone_Number', 'SSclient_name' => 'SSclient_Name', 'SSclient_email' => 'SSclient_Email', 'SSclient_address' => 'SSclient_Address', 'SSclient_city' => 'SSclient_City', 'SSclient_state' => 'SSclient_State', 'SSclient_zipcode' => 'SSclient_Zipcode', 'SSclient_phone_number' => 'SSclient_Phone_Number', 'SSpeople_name' => 'SSpeople_Name', 'SSpeople_email' => 'SSpeople_Email', 'SSpeople_type' => 'SSpeople_type', 'SSpeople_phone_number' => 'SSpeople_Phone_Number', 'AccountID' => 'SS_Account', 'entityid' => 'SS_Account', 'SS_finance_start_date' => 'SS_Finance_Date', 'SS_finance_payment_category' => 'SS_FinancePaymentCategory', 'SS_finance_payee' => 'SS_FinancePayee', 'SS_finance_check_min' => 'SS_FinanceCheck', 'SS_finance_job' => 'SS_FinanceJob', 'SS_finance_client' => 'SS_FinanceClient', 'SS_finance_amount_min' => 'SS_FinanceAmount', 'first_name' => 'business_first_name', 'last_name' => 'business_last_name', 'company' => 'business_company', 'profile_skill' => 'business_trade', 'role' => 'business_role', 'zipcode' => 'business_Zipcode', 'city' => 'business_city', 'report_from' => 'report_date'
				);
				if (!empty($_GET)) {
					foreach ($allfieldssearch as $getkey => $getvalue) {
						if (isset($_GET[$getkey])) {
							if (($getkey == 'entityid' || $getkey == 'AccountID') && $_GET[$getkey] != '') {
								?>
								
												select_search_area('FinanceOpt');
												select_search_area('FinanceAcc');
												<?php
							}

							?>
										morefilter_on_change('<?php echo $getvalue; ?>');
										<?php

						}

						?>
						
							<?php }
				}

				?>
			});
			
			function showHideFilter(){
				//$("#advance_site_filter").show();
				//alert($("#advance_site_filter").find('option:visible').length);
				var visiblecount=totcount = 0;
				$('#advance_site_filter').find('option').each(function(){
					if($(this).css('display') != 'none'){
						visiblecount++;
					}
					totcount++;
				});
				console.log("display - "+visiblecount);
				if(visiblecount>1){
					$("#advance_site_filter").show();
					}else{
					$("#advance_site_filter").hide();
				}
				
				
				var visiblecount_mobile=totcount_mobile = 0;
				$('#advance_site_filter_mobile').find('option').each(function(){
					if($(this).css('display') != 'none'){
						visiblecount_mobile++;
					}
					totcount_mobile++;
				});
				
				if(visiblecount_mobile>1){
					$("#advance_site_filter_mobile").show();
					}else{
					$("#advance_site_filter_mobile").hide();
				}
				
				
			}
			
			var citydropdown=true;
			function morefilter_on_change(currentElement){
				//alert(currentElement);
				
				//switch section for appending html
				$('#advance_site_filter option[value="'+currentElement+'"], #advance_site_filter_mobile option[value="'+currentElement+'"]').fadeOut().promise().then(function(){
					showHideFilter();
				});
				$("#advance_site_filter").val($("#advance_site_filter option:first").val());
				$("#advance_site_filter_mobile").val($("#advance_site_filter_mobile option:first").val());
				
				//alert($("#advance_site_filter").find('option:visible').length);
				
				
				
				switch (currentElement) {
					case 'job_number':
					if(Job==0){
						$('#siteSearchAppendArea').append(JobNumberHtml);
						Job=1;
						
						<!--Quick Search Client Name and Job# --> 
						$('.job_number_auto').autocomplete({
							source: function( request, response ) {
								$.ajax({
									url : '<?php echo site_url('jobs/autocomplete'); ?>',
									dataType: "json",
									method: 'post',
									data: {
										job_no: request.term,
									},
									success: function( data ) {
										response( $.map( data, function( item ) {
											return {
												label: item.JobNumber  ,
												value: item.JobNumber ,
												data : item
												
											}
										}));
									}
								});
							},
							autoFocus: true, 
							minLength: 0,
							
						});
						
						
						
					}
					break;
					case 'client':
					if(Client==0){
						$('#siteSearchAppendArea').append(ClientHtml);
						Client=1;
						var isClicked = false;
						<!--Quick Search Client Name and Job# --> 
						$('.clients_auto').autocomplete({
							source: function( request, response ) {
								$.ajax({
									//url : '<?php echo site_url('jobs/auto_complete_client'); ?>',
									url : '<?php echo site_url('jobs/getClientAutoComplete'); ?>',
									dataType: "json",
									method: 'post',
									data: {
										autocomplate_search_type: 'client_searching',
										job_client: isClicked?'':request.term,
										<?php
										if ($this->input->get('client_job') != '') {
											?>
												clientname:'<?php echo $this->input->get('client_job'); ?>',
												<?php
										}
										if ($this->input->get('showleads') == 'on') {
											?>
												showleads:'<?php echo $this->input->get('showleads'); ?>',
												<?php
										}
										if ($this->input->get('showcappeds') == 'on') {
											?>
												showcappeds:'<?php echo $this->input->get('showcappeds'); ?>',
												<?php
										}
										if ($this->input->get('job_status_modal') != '') {
											?>
												job_status:'<?php echo $this->input->get('job_status_modal'); ?>',
												<?php
										}
										if ($this->input->get('repname') != '') {
											?>
												repname:'<?php echo $this->input->get('repname'); ?>',
												<?php
										}
										if ($this->input->get('job_number') != '') {
											?>
												job_number:'<?php echo $this->input->get('job_number'); ?>',
												<?php
										}
										if ($this->input->get('contract_amt_min') != '') {
											?>
												contract_amt_min:'<?php echo $this->input->get('contract_amt_min'); ?>',
												<?php
										}
										if ($this->input->get('contract_amt_max') != '') {
											?>
												contract_amt_max:'<?php echo $this->input->get('contract_amt_max'); ?>',
												<?php
										}
										if ($this->input->get('SSstart_date') != '') {
											?>
												SSstart_date:'<?php echo $this->input->get('SSstart_date'); ?>',
												<?php
										}

										if ($this->input->get('SSend_date') != '') {
											?>
												SSend_date:'<?php echo $this->input->get('SSend_date'); ?>',
												<?php
										}

										?>
										
										//activejobclient:'yes',
									},
									success: function( data ) {
										console.dir(data);
										if(data == null){
											var result = [
											{
												label: 'No records found', 
												value: response.term
											}
											];
											response(result);
										}
										else{
											response( $.map( data, function( item ) {
												return {
													label: item.Name  ,
													value: item.Name ,
													data : item
													
												}
											}));
										}
										isClicked = false;
									}
								});
							},
							autoFocus: true, 
							minLength: 0,
							}).click(function (request) {
							isClicked = true;
							$('.clients_auto').autocomplete('search').addClass('dropdown_arrow');
						});
						
					}
					
					break;
					case 'rep':
					if(Rep==0){
						$('#siteSearchAppendArea').append(RepHtml);
						Rep=1;
						
						var isClicked = false;
						<!--Quick Search Client Name and Job# --> 
						$('.sales_rep_auto').autocomplete({
							source: function( request, response ) {
								$.ajax({
									url : '<?php echo site_url('jobs/getClientAutoComplete'); ?>',
									dataType: "json",
									method: 'post',
									data: {
										// repname: isClicked?'':request.term,
										autocomplate_search_type: 'sales_rep_searching',
										job_client: isClicked?'':request.term,
										<?php
										if ($this->input->get('client_job') != '') {
											?>
												clientname:'<?php echo $this->input->get('client_job'); ?>',
												<?php
										}
										if ($this->input->get('showleads') == 'on') {
											?>
												showleads:'<?php echo $this->input->get('showleads'); ?>',
												<?php
										}
										if ($this->input->get('showcappeds') == 'on') {
											?>
												showcappeds:'<?php echo $this->input->get('showcappeds'); ?>',
												<?php
										}
										if ($this->input->get('job_status_modal') != '') {
											?>
												job_status:'<?php echo $this->input->get('job_status_modal'); ?>',
												<?php
										}
										if ($this->input->get('client_name') != '') {
											?>
												client_name:'<?php echo $this->input->get('client_name'); ?>',
												<?php
										}
										if ($this->input->get('job_number') != '') {
											?>
												job_number:'<?php echo $this->input->get('job_number'); ?>',
												<?php
										}
										if ($this->input->get('contract_amt_min') != '') {
											?>
												contract_amt_min:'<?php echo $this->input->get('contract_amt_min'); ?>',
												<?php
										}
										if ($this->input->get('contract_amt_max') != '') {
											?>
												contract_amt_max:'<?php echo $this->input->get('contract_amt_max'); ?>',
												<?php
										}
										if ($this->input->get('SSstart_date') != '') {
											?>
												SSstart_date:'<?php echo $this->input->get('SSstart_date'); ?>',
												<?php
										}

										if ($this->input->get('SSend_date') != '') {
											?>
												SSend_date:'<?php echo $this->input->get('SSend_date'); ?>',
												<?php
										}

										?>
									},
									success: function( data ) {
										if(data == null){
											var result = [
											{
												label: 'No records found', 
												value: response.term
											}
											];
											response(result);
										}
										else{
											response( $.map( data, function( item ) {
												if(item.Rep_Name!=''){
													return {
														
														label: item.Rep_Name  ,
														value: item.Rep_Name ,
														data : item
													}
												}
												
											}));
										}
										isClicked = false;
									}
								});
							},
							autoFocus: true, 
							minLength: 0,
							
							
							}).click(function (request) {
							//request.term = '';
							//$(this).val('');
							isClicked = true;
							//alert($._data( $(".clients_auto")[0], "events" ));
							$('.sales_rep_auto').autocomplete('search').addClass('dropdown_arrow');						
						});
						
						
						
					}
					
					break;
					
					case 'report_rep':
					if(report_rep==0){
						$('#siteSearchAppendArea').append(ReportRepHtml);
						report_rep=1;
						
						var isClicked = false;
						<!--Quick Search Client Name and Job# --> 
						$('.sales_rep_auto').autocomplete({
							source: function( request, response ) {
								$.ajax({
									url : '<?php echo site_url('jobs/auto_complete_sales_rep'); ?>',
									dataType: "json",
									method: 'post',
									data: {
										// repname: isClicked?'':request.term,
										autocomplate_search_type: 'sales_rep_searching',
										job_client: isClicked?'':request.term,
										
									},
									success: function( data ) {
										if(data == null){
											var result = [
											{
												label: 'No records found', 
												value: response.term
											}
											];
											response(result);
										}
										else{
											response( $.map( data, function( item ) {
												if(item.Name!=''){
													return {
														
														label: item.Name  ,
														value: item.Name ,
														data : item
													}
												}
												
											}));
										}
										isClicked = false;
									}
								});
							},
							autoFocus: true, 
							minLength: 0,
							
							
							}).click(function (request) {
							//request.term = '';
							//$(this).val('');
							isClicked = true;
							//alert($._data( $(".clients_auto")[0], "events" ));
							$('.sales_rep_auto').autocomplete('search').addClass('dropdown_arrow');						
						});
						
						
						
					}
					
					break;
					
					
					case 'contract':
					if(Contract==0){
						$('#siteSearchAppendArea').append(Contracthtml);
						Contract=1;
					}
					
					break;
					
					case 'date':
					if(Dated==0){
						$('#siteSearchAppendArea').append(Daterange);
						Dated=1;
						$("#start_date_job").datepicker({changeYear: true,});
						$("#start_date_job").datepicker( "option", "dateFormat", "mm/dd/y" );
						$("#end_date_job").datepicker({changeYear: true,});
						$("#end_date_job").datepicker( "option", "dateFormat", "mm/dd/y" );
					}
					
					break;
					
					case 'Vendor_Name':
					if(Vendor_Name==0){
						$('#siteSearchAppendArea').append(VendorNameHtml);
						Vendor_Name=1;
						var isClicked = false;
						<!--Quick Search Client Name and Job# --> 
						$('.vendor_name_auto').autocomplete({
							source: function( request, response ) {
								$.ajax({
									url : '<?php echo site_url('vendor/autocomplete'); ?>',
									dataType: "json",
									method: 'post',
									data: {
										vendorname: isClicked?'':request.term,
									},
									success: function( data ) {
										response( $.map( data, function( item ) {
											return {
												label: item.Name  ,
												value: item.Name ,
												data : item
												
											}
										}));
										isClicked = false;
									}
								});
							},
							autoFocus: true, 
							minLength: 0,
							}).click(function (request) {
							isClicked = true;
							$('.vendor_name_auto').autocomplete('search').addClass('dropdown_arrow');
						});
						
						
						
						
					}
					break;
					
					
					case 'Vendor_Nick_Name':
					if(Vendor_Nick_Name==0){
						$('#siteSearchAppendArea').append(VendorNickNameHtml);
						Vendor_Nick_Name=1;
						
					}
					break;	
					
					
					case 'Vendor_Email':
					if(Vendor_Email==0){
						$('#siteSearchAppendArea').append(VendorEmailHtml);
						Vendor_Email=1;
						
					}
					break;	
					
					
					case 'Vendor_Address':
					if(Vendor_Address==0){
						$('#siteSearchAppendArea').append(VendorAddressHtml);
						Vendor_Address=1;
						
					}
					break;	
					
					case 'Vendor_Zipcode':
					if(Vendor_Zipcode==0){
						$('#siteSearchAppendArea').append(VendorZipcodeHtml);
						Vendor_Zipcode=1;
						
					}
					break;	
					case 'Vendor_City':
					if(Vendor_City==0){
						$('#siteSearchAppendArea').append(VendorCityHtml);
						Vendor_City=1;
						
					}
					break;	
					case 'Vendor_State':
					if(Vendor_State==0){
						$('#siteSearchAppendArea').append(VendorStateHtml);
						Vendor_State=1;
						
					}
					break;					
					
					case 'Vendor_Phone_Number':
					if(Vendor_Phone_Number==0){
						$('#siteSearchAppendArea').append(VendorPhoneNumberHtml);
						Vendor_Phone_Number=1;
						$("#vendor_phone_number").mask("(999)-999-9999");
					}
					break;
					
					case 'SSclient_Name':
					if(SSclient_Name==0){
						$('#siteSearchAppendArea').append(SSclientNameHtml);
						SSclient_Name=1;
						var isClicked = false;
						<!--Quick Search Client Name and Job# --> 
						$('.client_name_auto').autocomplete({
							source: function( request, response ) {
								$.ajax({
									url : '<?php echo site_url('jobs/auto_complete_client'); ?>',
									dataType: "json",
									method: 'post',
									data: {
										job_client: isClicked?'':request.term,
									},
									success: function( data ) {
										response( $.map( data, function( item ) {
											return {
												label: item.Name  ,
												value: item.Name ,
												data : item
												
											}
										}));
										isClicked = false;
									}
								});
							},
							autoFocus: true, 
							minLength: 0,
							}).click(function (request) {
							isClicked = true;
							$('.client_name_auto').autocomplete('search').addClass('dropdown_arrow');
						});
						
					}
					break;
					
					case 'business_first_name':
					$('#siteSearchAppendArea').append(business_FirstNameHtml);
					
					
					break;
					
					case 'business_last_name':
					$('#siteSearchAppendArea').append(business_LastNameHtml);
					
					break;
					case 'business_company':
					$('#siteSearchAppendArea').append(business_CompanyNameHtml);
					
					break;
					case 'business_trade':
					$('#siteSearchAppendArea').append(business_TradeNameHtml);
					
					break;
					case 'business_role':
					$('#siteSearchAppendArea').append(business_RoleNameHtml);
					
					break;
					case 'business_State':
					if(business_State==0){
						$('#siteSearchAppendArea').append(business_StateNameHtml);
						business_State=1;
					}
					
					break;
					case 'business_city':
					if(citydropdown){
						$('#siteSearchAppendArea').append(business_CityNameHtml);
						citydropdown=false;
						} else {
						//$('#business_city_dropdown')
						$('#siteSearchAppendArea').append(business_CityNameHtml);
						
						//$('#business_city_dropdown').html ('<option> Select City</option>');	
						
					}
					statedrodown();				
					break;
					case 'business_Zipcode':
					$('#siteSearchAppendArea').append(business_ZipcodeNameHtml);
					
					break;
					case 'business_type':
					$('#siteSearchAppendArea').append(business_TypeHtml);
					
					break;
					
					
					case 'SSclient_Email':
					if(SSclient_Email==0){
						$('#siteSearchAppendArea').append(SSclientEmailHtml);
						SSclient_Email=1;
						
					}
					break;	
					
					
					case 'SSclient_Address':
					if(SSclient_Address==0){
						$('#siteSearchAppendArea').append(SSclientAddressHtml);
						SSclient_Address=1;
						
					}
					break;
					
					case 'SSclient_City':
					if(SSclient_City==0){
						$('#siteSearchAppendArea').append(SSclientCityHtml);
						SSclient_City=1;
						
					}
					break;	
					
					case 'SSclient_State':
					if(SSclient_State==0){
						$('#siteSearchAppendArea').append(SSclientStateHtml);
						SSclient_State=1;
						
					}
					break;	
					
					case 'SSclient_Zipcode':
					if(SSclient_Zipcode==0){
						$('#siteSearchAppendArea').append(SSclientZipcodeHtml);
						SSclient_Zipcode=1;
						
					}
					break;	
					
					case 'SSclient_Phone_Number':
					if(SSclient_Phone_Number==0){
						$('#siteSearchAppendArea').append(SSclientPhoneNumberHtml);
						SSclient_Phone_Number=1;
						$("#SSclient_Phone_Number").mask("(999)-999-9999");
					}
					break;
					
					
					case 'SSpeople_Name':
					if(SSpeople_Name==0){
						$('#siteSearchAppendArea').append(SSpeopleNameHtml);
						SSpeople_Name=1;
						var isClicked = false;
						<!--Quick Search Client Name and Job# --> 
						$('.people_name_auto').autocomplete({
							source: function( request, response ) {
								$.ajax({
									url : '<?php echo site_url('people/autocomplete'); ?>',
									dataType: "json",
									method: 'post',
									data: {
										peoplefirstname: isClicked ? '' :request.term,
									},
									success: function( data ) {
										response( $.map( data, function( item ) {
											return {
												label: item.Name  ,
												value: item.Name ,
												data : item
												
											}
										}));
										isClicked = false;
									}
								});
							},
							autoFocus: true, 
							minLength: 0,
							}).click(function (request) {
							isClicked = true;
							$('.people_name_auto').autocomplete('search').addClass('dropdown_arrow');
						});
						
					}
					break;
					
					case 'SSpeople_Email':
					if(SSpeople_Email==0){
						$('#siteSearchAppendArea').append(SSpeopleEmailHtml);
						SSpeople_Email=1;
						
					}
					break;	
					
					
					case 'SSpeople_type':
					if(SSpeople_type==0){
						$('#siteSearchAppendArea').append(SSpeopleTypeHtml);
						changemultiselect();
						SSpeople_type=1;
						
					}
					break;	
					
					case 'SSpeople_Phone_Number':
					if(SSpeople_Phone_Number==0){
						$('#siteSearchAppendArea').append(SSpeoplePhoneNumberHtml);
						SSpeople_Phone_Number=1;
						$("#SSpeople_Phone_Number").mask("(999)-999-9999");
					}
					break;
					/* Finance */
					
					case 'SS_AccountType':
					if(SS_AccountType==0){
						$('#siteSearchAppendArea').append(SS_AccountTypeHtml);
						SS_AccountType=1;
						
					}
					
					break;
					case 'SS_Account':
					//var accountData = getAccountHtml();
					//alert(accountData);
					
					$.ajax({
						type: "POST",
						url:  "<?php echo site_url('payments/getAccountsList'); ?>",
						data: {category : $(".paymentaccount_dropdown :selected").val(),Actype:$(".paymentaccount_dropdown :selected").attr('data-acType'),"selectedAccount":"<?php echo $_GET["AccountID"]; ?>","selectedEntyityId":"<?php echo $_GET["entityid"]; ?>","selectedEntyity":"<?php echo $_GET["entity"]; ?>"},	
						success: function(data1){
							//	alert("ddd");
							//alert($('#AccountByCathtml').length);
							$('#AccountByCathtml').remove();
							$('#AccountByCathtml2').remove();
							$('#siteSearchAppendArea').append(data1);
						}	
					});
					
					if(SS_Account==0){
						
						SS_Account=1;
						
					}
					
					break;	
					
					case 'SS_Finance_Date':
					if(SS_Finance_Date==0){
						$('#siteSearchAppendArea').append(SS_Finance_DateHtml);
						SS_Finance_Date=1;
						$("#start_date_job").datepicker({changeYear: true,});
						$("#start_date_job").datepicker( "option", "dateFormat", "mm/dd/y" );
						$("#end_date_job").datepicker({changeYear: true,});
						$("#end_date_job").datepicker( "option", "dateFormat", "mm/dd/y" );
						
					}
					break;
					
					case 'SS_FinancePaymentCategory':
					if(SS_FinancePaymentCategory==0){
						$('#siteSearchAppendArea').append(SS_FinancePaymentCategoryHtml);
						SS_FinancePaymentCategory=1;
						
					}
					break;	
					
					case 'SS_FinancePayee':
					
					
					if(SS_FinancePayee==0){
						$('#siteSearchAppendArea').append(SS_FinancePayeeHtml);
						SS_FinancePayee=1;
						var isClicked = false;
						
						jQuery.widget( "custom.catcomplete", jQuery.ui.autocomplete, {
							_create: function() {
								this._super();
								this.widget().menu( "option", "items", "> :not(.ui-autocomplete-category)" );
							},
							_renderMenu: function( ul, items ) {
								var that = this,
								currentCategory = "";
								jQuery.each( items, function( index, item ) {
									var li;
									if ( item.category != currentCategory ) {
										ul.append( "<li class='ui-autocomplete-category'>" + item.category + "</li>" );
										currentCategory = item.category;
									}
									li = that._renderItemData( ul, item );
									if ( item.category ) {
										li.attr( "aria-label", item.category + " : " + item.label );
									}
								});
							}
						});
						jQuery( ".finance_payee_auto" ).catcomplete({
							
							source: '<?php echo site_url(); ?>jobs/getPayeeList'
						});
						
						
						
						
						<!--Quick Search Client Name and Job# --> 
						 $('.finance_payee_auto').autocomplete({
							source: function( request, response ) {
							$.ajax({
							url : '<?php echo site_url('jobs/getPayeeList'); ?>',
							dataType: "json",
							method: 'post',
							data: {
							job_client: isClicked?'':request.term,
							},
							success: function( data ) {
							response( $.map( data, function( item ) {
							return {
							category: item.category,
							label: item.Name  ,
							value: item.Name ,
							data : item
							
							}
							}));
							isClicked = false;
							}
							});
							},
							autoFocus: true, 
							minLength: 0,
							}).click(function (request) {
							isClicked = true;
							$('.finance_payee_auto').autocomplete('search').addClass('dropdown_arrow');
						}); 
						
						
					}
					break;
					
					case 'SS_FinanceCheck':
					if(SS_FinanceCheck==0){
						$('#siteSearchAppendArea').append(SS_FinanceCheckHtml);
						SS_FinanceCheck=1;
						
					}
					break;	
					
					case 'SS_FinanceJob':
					if(SS_FinanceJob==0){
						$('#siteSearchAppendArea').append(SS_FinanceJobHtml);
						SS_FinanceJob=1;

						$('.finance_job_auto').autocomplete({
							source: function( request, response ) {
								$.ajax({
									url : '<?php echo site_url('jobs/auto_complete_job'); ?>',
									dataType: "json",
									method: 'post',
									data: {
										job_client: request.term,
									},
									success: function( data ) {
										response( $.map( data, function( item ) {
											return {
												label: item.Name,
												value: item.Name,
												data : item
												
											}
										}));
										isClicked = false;
									}
								});
							},
							autoFocus: true, 
							minLength: 0,
							}).click(function (request) {
							isClicked = true;
							$('.finance_job_auto').autocomplete('search').addClass('dropdown_arrow');
						});
						
					}
					break;
					
					case 'SS_FinanceClient':
					if(SS_FinanceClient==0){
						$('#siteSearchAppendArea').append(SS_FinanceClientJobHtml);
						SS_FinanceClient=1;
						
						var isClicked = false;
						<!--Quick Search Client Name and Job# --> 
						$('.finance_name_auto').autocomplete({
							source: function( request, response ) {
								$.ajax({
									url : '<?php echo site_url('jobs/auto_complete_client'); ?>',
									dataType: "json",
									method: 'post',
									data: {
										job_client: isClicked?'':request.term,
									},
									success: function( data ) {
										response( $.map( data, function( item ) {
											return {
												label: item.Name  ,
												value: item.Name ,
												data : item
												
											}
										}));
										isClicked = false;
									}
								});
							},
							autoFocus: true, 
							minLength: 0,
							}).click(function (request) {
							isClicked = true;
							$('.finance_name_auto').autocomplete('search').addClass('dropdown_arrow');
						});
						
						
						
						
					}
					break;	
					
					case 'SS_FinanceAmount':
					if(SS_FinanceAmount==0){
						$('#siteSearchAppendArea').append(SS_FinanceAmountJobHtml);
						SS_FinanceAmount=1;
						
					}
					break;
					
					case 'report_date':
					if(report_date==0){
						
						$('#siteSearchAppendArea').append(SS_ReportDateHtml);
						report_date=1;
						
						$("#start_date_job").datepicker({changeYear: true,});
						$("#start_date_job").datepicker( "option", "dateFormat", "mm/dd/y" );
						$("#end_date_job").datepicker({changeYear: true,});
						$("#end_date_job").datepicker( "option", "dateFormat", "mm/dd/y" );
						
						$("#start_date_job,.datepicker_field1:first").click(function(){ $('#start_date_job').datepicker().datepicker( "show" );});
						$("#end_date_job,.datepicker_field1:last").click(function(){ $('#end_date_job').datepicker().datepicker( "show" );});
						
						
					}
					break;
					
					case 'SS_jobstatus':
					$('#siteSearchAppendArea').append(JobStatusHtml);
					
					break;
					
					
					
					
					
					
				}
				$('.advanceFilterHideButtons').fadeIn();
				
				
			}
			
			
			
			$(function() {
				
				//advanceFilterCards dropdown method
				$(document).on("change","#advance_site_filter, #advance_site_filter_mobile",function(){
					
					if($(this).val()!=''){
						var currentElement=$(this).val();
						morefilter_on_change(currentElement);
						/* $(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {
							$(this).closest('.slider_content_row,.slider_content_row_2').addClass("focused");
							});
							
							$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {
							$(this).closest('.slider_content_row,.slider_content_row_2').removeClass("focused");
						}); */
						
					}
				});
				
			});
			
			//removeAppendedSearchHtml
			function removeAppendedSearchHtml(th){
				
				
				
				var dynamicElementRemoved=$(th).parents('.dynamic_common_advance_filter').attr('name');
				$(th).parents('.dynamic_common_advance_filter').remove();
				//alert(dynamicElementRemoved);
				
				
				
				//var currentElement=$(th).parents('.dynamic_common_advance_filter').attr('data-id');
				$('#advance_site_filter option[value="'+dynamicElementRemoved+'"], #advance_site_filter_mobile option[value="'+dynamicElementRemoved+'"]').fadeIn().promise().then(function(){
					showHideFilter();
				});
				
				switch (dynamicElementRemoved) {
					case 'job_number':
					if(Job==1){
						Job=0;
					}
					
					break;
					case 'client':
					if(Client==1){
						Client=0;
					}
					
					break;
					case 'rep':
					if(Rep==1){
						Rep=0;
					}
					break;
					case 'report_rep':
					if(report_rep==1){
						report_rep=0;
					}
					break;
					case 'contract':
					if(Contract==1){
						Contract=0;
					}
					break;
					case 'date':
					if(Dated==1){
						Dated=0;
					}
					break;
					case 'Vendor_Name':
					if(Vendor_Name==1){
						Vendor_Name=0;
					}
					break;
					case 'Vendor_Nick_Name':
					if(Vendor_Nick_Name==1){
						Vendor_Nick_Name=0;
					}
					break;
					case 'Vendor_Email':
					if(Vendor_Email==1){
						Vendor_Email=0;
					}
					break;
					case 'Vendor_Address':
					if(Vendor_Address==1){
						Vendor_Address=0;
					}
					break;
					case 'Vendor_City':
					if(Vendor_City==1){
						Vendor_City=0;
					}
					break;
					case 'Vendor_State':
					if(Vendor_State==1){
						Vendor_State=0;
					}
					break;
					case 'Vendor_Zipcode':
					if(Vendor_Zipcode==1){
						Vendor_Zipcode=0;
					}
					break;
					case 'Vendor_Phone_Number':
					if(Vendor_Phone_Number==1){
						Vendor_Phone_Number=0;
					}
					break;
					case 'SSclient_Name':
					if(SSclient_Name==1){
						SSclient_Name=0;
					}
					break;
					case 'SSclient_Email':
					if(SSclient_Email==1){
						SSclient_Email=0;
					}
					break;
					case 'SSclient_Address':
					if(SSclient_Address==1){
						SSclient_Address=0;
					}
					break;
					case 'SSclient_City':
					if(SSclient_City==1){
						SSclient_City=0;
					}
					break;
					case 'SSclient_State':
					if(SSclient_State==1){
						SSclient_State=0;
					}
					break;
					case 'SSclient_Zipcode':
					if(SSclient_Zipcode==1){
						SSclient_Zipcode=0;
					}
					break;
					case 'SSclient_Phone_Number':
					if(SSclient_Phone_Number==1){
						SSclient_Phone_Number=0;
					}
					break;
					case 'SSpeople_Name':
					if(SSpeople_Name==1){
						SSpeople_Name=0;
					}
					break;
					case 'SSpeople_Email':
					if(SSpeople_Email==1){
						SSpeople_Email=0;
					}
					break;
					case 'SSpeople_type':
					if(SSpeople_type==1){
						SSpeople_type=0;
					}
					break;
					case 'SSpeople_Phone_Number':
					if(SSpeople_Phone_Number==1){
						SSpeople_Phone_Number=0;
					}
					break;
					
					case 'SS_AccountType':
					if(SS_AccountType==1){
						SS_AccountType=0;
					}
					break;
					case 'SS_Account':
					if(SS_Account==1){
						SS_Account=0;
					}
					break;
					case 'SS_Finance_Date':
					if(SS_Finance_Date==1){
						SS_Finance_Date=0;
					}
					break;
					
					case 'SS_FinancePaymentCategory':
					if(SS_FinancePaymentCategory==1){
						SS_FinancePaymentCategory=0;
					}
					break;
					case 'SS_FinancePayee':
					if(SS_FinancePayee==1){
						SS_FinancePayee=0;
					}
					break;
					
					case 'SS_FinanceCheck':
					if(SS_FinanceCheck==1){
						SS_FinanceCheck=0;
					}
					break;
					case 'SS_FinanceJob':
					if(SS_FinanceJob==1){
						SS_FinanceJob=0;
					}
					break;
					
					case 'SS_FinanceClient':
					if(SS_FinanceClient==1){
						SS_FinanceClient=0;
					}
					break;
					case 'SS_FinanceAmount':
					if(SS_FinanceAmount==1){
						SS_FinanceAmount=0;
					}
					break;
					case 'report_date':
					if(report_date==1){
						report_date=0;
					}
					break;
					
					case 'report_rep':
					if(report_rep==1){
						report_rep=0;
					}
					break;
					
					
					default:
					Job=0;
					
					break;
				}
				if($('.dynamic_common_advance_filter').length==0){
					$('.advanceFilterHideButtons').fadeOut();
				}
				
				//showHideFilter();
			}
			
			
			
			function getadv_search(){
				$.ajax({
					type: "POST",
					url:"<?php echo site_url('dashboard/getadv_search'); ?>",   
					data: {},  
					success: function(resp){
						$('#myModal_2').html(resp).modal();
						
					}   
				});   
			}
			
			function getleads(){
				$.ajax({   
					type: "POST",
					url:  "<?php echo site_url('dashboard/getleads'); ?>",   
					data: {},  
					success: function(resp){
						$('#myModal_2').html(resp).modal();
						$('.modal-dialog').css();   
					}   
				});   
			}
			
			function getKeyRequest(){
				$.ajax({   
					type: "POST",   
					url:  "<?php echo site_url('dashboard/get_key_request'); ?>",   
					data: {},  
					success: function(resp){   
						$('#myModal_2').html(resp).modal();   
						
					}   
				});   
			} 
			function getHandshakeRequest(){
				$.ajax({   
					type: "POST",   
					url:  "<?php echo site_url('dashboard/get_friend_request'); ?>",   
					data: {},  
					success: function(resp){   
						$('#myModal_2').html(resp).modal();   
						
					}   
				});   
			} 
			function deleteCKey(KeyID) {
				
				if (confirm("Are you sure you want to delete this key?")) {
					jQuery(document).ajaxStart(function () {   		
						ajaxindicatorstart('loading data.. please wait..');
						}).ajaxStop(function () {
						ajaxindicatorstop();
					});
					$.ajax({
						type: "POST",
						url:  "<?php echo site_url('dashboard/deletekey'); ?>",
						data: {KeyID : KeyID},
						dataType: "json",
						success: function(resp){	
							var trHTML = '';
							i = 1
							$.each(resp.KeyRecords, function(a, item) {
								if(i == '0'){
									i = 1;
								}
								
								if(item.Username == '' || item.Username == null){
									Uname = 'Not assigned';
									}else {
									Uname = item.Username
								}						
								
								trHTML += '<tr><td>' + i + '</td><td>'+Uname+'</td><td ><a href="javascript:void(0)" onclick="deleteKey('+item.KeyID+')">Delete Key</></td></tr>';
								i++;
								
							});
							if(trHTML == '') {
								window.location.reload();
							}
							$('#key_available_list-top').html(trHTML);
							$("#key_status_succeess_msg-top").html("key record(s) deleted sucessfully")
						}
					});
				}
				return false;
			}
			
			$(function () {
				
				
				$("#company_location").css("max-height",$(window).height()-80+"px");
				$('.toggleNotification').click(function (event) {
					$("#userProfilebox").addClass("hidden");
					//$("#notofication").addClass("hidden");
					$("#search-icon-top-header").addClass("hidden");
					$("#search-icon-top-header-mobile").addClass("hidden");
					$("#add-document-icon-top-header").addClass("hidden");
					//$("#add-document-icon-top-header-mobile").addClass("hidden");
					$("#location-select-top-header").addClass("hidden");
					
					event.preventDefault();
					var target = $(this).attr('href');
					$(target).toggleClass('hidden show');
				});
				
				$('.toggleAddDocument').click(function (event) {
					$("#userProfilebox").addClass("hidden");
					$("#notofication").addClass("hidden");
					$("#notofication-other").addClass("hidden");
					$("#notofication-mobile").addClass("hidden");
					$("#search-icon-top-header").addClass("hidden");
					$("#search-icon-top-header-mobile").addClass("hidden");
					//$("#add-document-icon-top-header").addClass("hidden");
					$("#location-select-top-header").addClass("hidden");
					event.preventDefault();
					var target = $(this).attr('href');
					$(target).toggleClass('hidden show');
				});
				$('.toggleSearchIcon').click(function (event) {
					
					$("#userProfilebox").addClass("hidden");
					$("#notofication").addClass("hidden");
					$("#notofication-other").addClass("hidden");
					$("#notofication-mobile").addClass("hidden");
					//$("#search-icon-top-header").addClass("hidden");
					$("#add-document-icon-top-header").addClass("hidden");
					//$("#add-document-icon-top-header-mobile").addClass("hidden");
					$("#location-select-top-header").addClass("hidden");
					event.preventDefault();
					var target = $(this).attr('href');
					$(target).toggleClass('hidden show');
				});
				$('.toggleCompanyLocation').click(function (event) {
					$("#userProfilebox").addClass("hidden");
					$("#notofication").addClass("hidden");
					$("#notofication-other").addClass("hidden");
					$("#notofication-mobile").addClass("hidden");
					$("#search-icon-top-header").addClass("hidden");
					$("#search-icon-top-header-mobile").addClass("hidden");
					$("#add-document-icon-top-header").addClass("hidden");
					//$("#add-document-icon-top-header-mobile").addClass("hidden");
					//$("#location-select-top-header").addClass("hidden");
					var length = $('#company_location> option').length;
					$("#company_location").attr('size',length);
					event.preventDefault();
					var target = $(this).attr('href');
					$(target).toggleClass('hidden show');
					
				});
				
				$('.toggleAdvancedSearch').click(function (event) {
					
					$("#search-select-top-header").toggleClass('hidden show');
					
				});
					
				//company location change 
				$('ul#company_location li').click(function(){
					
					var currentCompany='<?php echo $CI->session->userdata('CompanyID'); ?>';
					
					var selectedVal=$(this).attr('id');										
					var selectedDb=$(this).attr('data-db');										
					$('#company_id').val(selectedVal);
					$('#company_database').val(selectedDb);
					//alert($('#company_id').val()+'sss');
					var currenturlloc = $(location).attr('href');                  
					if($(this).attr('id')!='add-new-location' && currentCompany!=selectedVal){						
						$.ajax({ type: "POST",url:  "<?php echo site_url('dashboard/companyLocationSubscription'); ?>",   
							data:{id:selectedVal,dbname:selectedDb},success: function(resp){
							   
								if(resp=='yes'){
									$('#subscriptionOverMessageCompany').modal('show');
									}else{								
									$('#company_location_form').submit();
								}

							}   
						});
						}else{						 
						$('#company_location_form').submit();
					}
				});
				
				$('.toggleProfile').click(function (event) {
					//$("#userProfilebox").addClass("hidden");
					$("#notofication").addClass("hidden");
					$("#search-icon-top-header").addClass("hidden");
					$("#add-document-icon-top-header").addClass("hidden");
					$("#location-select-top-header").addClass("hidden");
					event.preventDefault();
					var target = $(this).attr('href');
					$(target).toggleClass('hidden show');
					
				});
				
				$('html').click(function() {
					$("#userProfilebox").addClass("hidden");
					$("#notofication").addClass("hidden");
					$("#search-icon-top-header").addClass("hidden");
					$("#add-document-icon-top-header").addClass("hidden");
					$("#location-select-top-header").addClass("hidden");
				});
				
				
				$('.toggleCompanyLocation,#location-select-top-header,.toggleSearchIcon,#search-icon-top-header,.toggleAddDocument,#add-document-icon-top-header,.toggleProfile,#userProfilebox,.toggleNotification,#notofication').click(function(event){event.stopPropagation();});
				
				$('#notofication a').click(function (event) {
					$("#notofication").addClass("hidden");
				});
				/*$("form#company_location_form div.select_areas ul li").click(function() {
					  $("#company_location_form").submit();
				});*/
			});
			
			
			function statedrodown(obj){
				
				
				
				var state_code=$("#businessStateDropdown").find(':selected').attr('data-state_code'); 
				$.ajax({	
					type: "POST",
					url:  "<?php echo site_url('cards/getCity'); ?>",	
					data: {state_code : state_code,city_name : '<?php echo $_GET["city"]; ?>'},
					
					success: function(resp){
						
						$("#business_city_dropdown").html(resp);
						
					}
				});
				
				
			}	

</script>