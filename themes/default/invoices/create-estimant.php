<!--  
	@Developer: Ahan
	@Method: create-estimate.php
	@Params: 
	@Creation Date: 1/28/2019
	@Description: Create this page and rename invoice labels to estimant labels.
-->
<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME; ?>default/assets/css/jquery-ui.min.css" >
<script type="text/javascript" src="<?php echo SITE_THEME; ?>default/assets/js/jquery-ui.min.js"></script>
<script type="text/javascript">

        jQuery(function($){ // this will be called when the DOM is ready
            /*$('[id^=qty]').on('keypress', function (e) {
                if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
                    return false;
                }
            });*/
            /*$('body').on("keyup", '#qty3', function(e) {
                if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
                    return false;
                }
            });*/
        });
    jQuery(document).ready(function ($) {

        if($(".curMask").length){
            $(".curMask").maskMoney({thousands:',', decimal:'.', allowZero:true, prefix: ' $'});
        }
        // Datepicker Popups calender to Choose date.

        $("#payment_date_add").datepicker({ 
            changeYear: true, 
            dateFormat: "m/d/y"
        });
        selected_date = "<?php echo (($date != '') ? $date : ''); ?>";
        if(selected_date != ''){
            $("#payment_date_add").datepicker('setDate', selected_date);
        }else{
            $("#payment_date_add").datepicker('setDate', new Date());
        }

        /*$('body').on("keypress", '[id^=qty]', function(e) {
            if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
                return false;
            }
        });*/
        

        $("#billedto").on('change', function(){
            $("#rep_phone").html('');
            $("#loading_image").show();
            var pid = $('option:selected', this).val();
            $.ajax({
                type: "POST",
                url:  "<?php echo site_url('invoices/getPhoneNumber');?>"+"/"+pid,
                datatype : 'html',
                success: function(resp){
                    $("#loading_image").hide();
                   $("#rep_phone").html(resp);
                }
            });
        });


       $('form#newaddInvoice').on('submit', function() {
           
        var noresult = $('#slider_table tbody tr').hasClass('no_result_found');

        if (noresult) {
               alert('Please added estimate item first');
              return false;
        }


        });

        $("body").on('click', '.save_invoice',function(){

            var invoice_number = $("#invoiceNum").val();

            var noresult = $('#slider_table tbody tr').hasClass('no_result_found');


            if(invoice_number != ''){
                alert('Estimate number already generated!');
            
            }else if(noresult){
            	alert('Please added estimate item first');

            }else{              
                $('#loading-jobcapper').show();
                id = "<?php echo $job_id; ?>";				
                $.ajax({
                    type: "POST",
                    url:  "<?php echo site_url('invoices/generateInvoiceNumber');?>"+"/"+id+"?type=estimant",
                    datatype : 'json',
                    success: function(resp){
                        var resp = $.parseJSON(resp); 
                        $('#loading-jobcapper').hide();
                        if(resp.error == '0'){
                            $("#invoiceID").val(resp.data);
                            $("#invoiceNumberajax").html(resp.InvoiceNumber);
                            $("#invoiceNum").val(resp.InvoiceNumber);
                            $("#newaddInvoice").submit();
                       
                        }else{
                            alert(resp.data)
                        }
                    }
                });
            }

        });
		
		$(document).on('click','ul#ul_custom_statements li' ,function(){
			$(this).addClass('custom-statement-active');
			$(this).siblings().removeClass('custom-statement-active');
			
			var id 		= $('ul#ul_custom_statements li.custom-statement-active').data('id');
			var title 	= $('ul#ul_custom_statements li.custom-statement-active').data('title');
			var message = $('ul#ul_custom_statements li.custom-statement-active').data('message');
			
			$('#custom_statement_title').val(title);	
			$('#custom_statement_message').val(message);
			$('#custom_statement_id').val(id);
			
			
		});
		
		$(document).on('dblclick','ul#ul_custom_statements li' ,function(){
			$(this).addClass('custom-statement-active');
			$(this).siblings().removeClass('custom-statement-active');
			
			var id 		= $('ul#ul_custom_statements li.custom-statement-active').data('id');
			var title 	= $('ul#ul_custom_statements li.custom-statement-active').data('title');
			var message = $('ul#ul_custom_statements li.custom-statement-active').data('message');
			
			$('#custom_statement_title').val(title);	
			$('#custom_statement_message').val(message);
			$('#custom_statement_id').val(id);
			
			select_custom_statements();
		});
		
		// if ($(window).width() < 767)
		// {
			// $('.modified_head_tbl')
		// }
		
		$(document).keypress(function(e) {            		
			if(e.which == 13) {		
				if($('#invoice_item_search:focus').length){
					getItemsByDescription();
                    // apply the filter on the cutom item list
                    getCustomItemByDescription();
					e.preventDefault();
				}else{
					$('#double_btn_greenbtn').click();
				}
			}
		});
		
    });
</script>

<div style="text-align: center;" id="custom_item_msg"></div>
<div id="add_venderpage">
    <div class="container">
        <div class="container">
		<!------------------------------------------------------------------------------------------------------------------------------>
	<style>


	
	.on-select {

			text-align: center;
		padding: 2px;
	}

	
	.bottom-content {

			  padding: 10px 0px;
		display: flex;
		padding-right: 0px;
	}


	.open-sans {
	font-family: 'Open Sans' !important;
	}

	.bottom-button a {

	   color:black;
	}

	.pop-main-div ul li:hover {

		background-color:#FFFF00;
	} 

	.border-black {		
		background-color: white;
	}
	
	.select-message-title {
		cursor: pointer;
	}
	.custom-statement-active {
		background-color: yellow;
	}
	ul#ul_custom_statements li {
		cursor: pointer;
	}
	
	.delete_item {
		font-size: 10px !important;
		height: 13px !important;
		margin: 0 0 0 0 !important;
		padding: 0px !important;
		text-align: center !important;
		width: 12px !important;
	}
	 </style>
	
	<!------------------------------------------------------------------------------------------------------------------------------>
            <div class="col-md-100">
                <div class="panel panel-default">
                    <div id="PrintJobsShow1" >
					<?php if(!empty($this->session->flashdata('message'))) { ?>
                        <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
					<?php } ?>	
                    	<form name="addInvoicenew" class="commen_invoice_form" id="newaddInvoice" method="post" action="<?php echo site_url('create-invoice/'.$job_id.'?type='.$formType);?>" data-parsley-validate>

                        <h3 class="title"><?php echo $title; ?> - <span id="invoiceNumberajax"><?php echo ($invoiceNum != '')?$invoiceNum:''; ?></span>

                        	<input type="hidden" name="invoiceNum" id="invoiceNum" value="<?php echo (($invoiceNum != '')?$invoiceNum:''); ?>"  />
                        	<?php echo form_error('invoiceNum','<p class="error">','</p>');?>
                        </h3>

                        <!-- <form name="addInvoicenew" class="commen_invoice_form" id="newaddInvoice" method="post" action="<?php //echo site_url('create-invoice/'.$job_id);?>" data-parsley-validate> -->

                            <div class="slider_content tab-content">
                                <div id="tabs-1" class="tab-pane active custom-form ">
                                    <!-- <input type="hidden" name="jobtype" id="main_job_id" value="<?php //echo $infoJobRecord[0]['JobBaseID']; ?>" />
                                    <input type="hidden" name="direction" value="<?php //echo $this->input->post('direction'); ?>"/>
                                    
                                    <input type="hidden" name="maininvoice_id" id="maininvoice_id" value="<?php //echo $maininvoice_id; ?>"/>
                                    <input type="hidden" name="recipient_type" value="<?php //echo $this->input->post('recipient_type'); ?>"/> -->
                                    <?php
                                    /*if (isset($_GET["paymentsubmittype"]) && $_GET["paymentsubmittype"] == 'paybalance') {
                                        ?>
                                            <input type="hidden" name="paymentsubmittype_balance" id="paymentsubmittype_balance" value="<?php echo $_GET["paymentsubmittype"]; ?>"/>
                                    <?php }*/ ?>
                                    <div class="inv_comp_details custom_row_design">
                                        <div class="row">
                                            <div class="col-sm-30 col-md-30 left">
                                                <div class="row">
                                                    <div class="col-md-100">
                                                    <?php
                                                     if($CompanyData->Logo!="" && $CompanyData->Logo!=NULL && file_exists(SITE_DOCUMENT_ROOT."assets/Locations/".$CompanyData->ID."/".$CompanyData->Logo)){

                                                          $companyLogoPath = base_url().'assets/Locations/'.$CompanyData->ID."/".$CompanyData->Logo;

                                                        }else {
                                                          $companyLogoPath =  base_url().'assets/default-logo.jpg';

                                                        } ?>
                                                        <img id="location_image_upload_preview" src="<?php echo $companyLogoPath;?>" style="max-width:100%;max-height:100px;float:left; width:97%" /> 
                                                    </div>
                                                </div>
												<div class="row">
                                            <div class="col-md-100">
                                                <div style="line-height:1.4;margin-top:0;" class="add_info">
                                                    <!--Bolded Company name/added class-RobertJobCapper-11.24.2018-->
                                                    <p class="client_title custom-title"><?php echo $CompanyData->Name ?></p>
                                                    <?php

                                                    if(!empty($CompanyAddresses)){
                                                        $j=1;
                                                        $countnumadd='';
                                                        foreach($CompanyAddresses as $comp_add){ ?>
                                                            <!--Added line break and changed <p> to <span>-RobertJobCapper-11.24.2018-->
                                                            <span><?php echo $comp_add['AddressLine1'] ?></span> <br>
                                                            <span><?php echo $comp_add['City'] ?>,<?php echo $comp_add['State'] ?> <?php echo $comp_add['Zip'] ?></span>
                                                        <?php $countnumadd = $j;
                                                        $j++; 
                                                        } $countnumadd = $countnumadd+1; 
                                                    } ?>

                                                    <?php
                                                        if(!empty($CompanyPhoneNumbers)){
                                                            $i=1;
                                                            $countnum='';
                                                            //Added line break and changed <p> to <span>-RobertJobCapper-11.24.2018 
                                                            foreach($CompanyPhoneNumbers as $phone_num){ ?><br>
                                                            <span><span class="t-border">(<?php echo $phone_num['AreaCode'] ?>)</span> - <span class="t-border"><?php echo $phone_num['Number'] ?></span></span>
                                                            <?php $countnum = $i; $i++;
                                                            //Break to print only 1 phone number max - Robert JobCapper - 11.24.2018
                                                            break;
                                                            } $countnum = $countnum+1; 
                                                        }
                                                        ?>
                                                </div>
                                                </div>
                                                </div>
                                                
												       <div class="row">
                                            <div class="col-md-100">
                                                <!--Added Line height to reduce line height padding-Robert JobCapper and added br and single space-11.25.2018-->
                                                <div style="line-height:1.4; margin-top:0px; 
												" class="add_info">
                                                    <p class="client_title">Client Info<br /></p>
                                                    <!--<p id="single-spaced"></p>-->
                                                    
                                                    
                                                    <!--Added line break and changed <p> to <span>-RobertJobCapper-11.24.2018-->
                                                    <span><?php echo $ClientsDetail[0]['FirstName'].' '.$ClientsDetail[0]['LastName'] ?></span><br>
                                                    <span><?php echo $ClientsDetail[0]['AddressLine1'].' '.$ClientsDetail[0]['AddressLine2']  ?></span><br>
                                                    <span><?php 
                                                            echo $ClientsDetail[0]['City'].', '.$ClientsDetail[0]['State'].' '.$ClientsDetail[0]['Zip']  ?></span><br>
                                                    <!-- Removed TEL after <p> - Robert JobCapper - 11.24.2018 -->
                                                    <span><?php 
                                                            //<!--Added .() for phone number-RobertJobCapper-11.24.2018-->
                                                            if (!empty($ClientsDetail[0]['AreaCode'])) {
                                                            echo '('.$ClientsDetail[0]['AreaCode'].')-'.$ClientsDetail[0]['Number'] ?></label></span>
                                                            <?php } else {
                                                            echo $ClientsDetail[0]['AreaCode'].''.$ClientsDetail[0]['Number'] ?></label></span>
                                                            <?php } ?>
                                                    <span><?php echo $ClientsDetail[0]['Email']  ?></span><br><br>
                                                    <span></span>
                                                   
                                                     <!-- removed jobcapper estimate issues 10-07-2019
                                                    <a href="javascript:void(0)" id="browseItems" onclick="browseInvoiceItems()"><i class="table_ico fa fa-check green_ico" aria-hidden="true"></i> <span class="colorblack"  >Add Items to Estimant</span></a>
                                                     -->

                                                    <span id="selected-cat" data-id=""></span>
                                                </div>
                                               
                                            </div>
                                          
                                            
                                            </div>
                                            </div>
                     


					 <div class="col-sm-70 col-md-70 right custom-form">
					 <div class="row">
					 <div class="col-sm-50">
					 	 <div class="full-row form-row align-with-textbox">
					 <div class="label-text col-sm-100 col-md-50"> <b>Date:</b> </div>
					   <div class="col-sm-100 col-md-50 datepicker_field">
                  <div class="slider_txt ">
                     <input type="text" data-parsley-required="true" class="form-control datepicker_field_input" name="payment_date" id="payment_date_add"  value="<?php echo (($date != '') ? $date : ''); ?>">
                  </div>
               </div>
					 </div>
					 
					   <div class="full-row form-row ">
					 <div class="label-text col-sm-100 col-md-50"><b> Project/Job #:</b> </div>
					   <div class="col-sm-100 col-md-50 ">
                <div class="slider_txt label-text "><?php echo $infoJobRecord[0]['JobPreset'].' - '. $infoJobRecord[0]['JobNumber']; ?>
               </div>
					 </div>
					 </div>
					 </div>
					 	 <div class="col-sm-50">
						 	   <div class="full-row form-row align-with-textbox">
					 <div class="label-text col-sm-100 col-md-50"> <b>Contact:</b>  </div>
					   <div class="col-sm-100 col-md-50 ">
					   <?php //print_r($recipitent_list);
					//die; ?>
                 <?php
                  // $reciArr = array();
                                              // foreach ($recipitent_list as $res) {
                                                  // $reciArr[$res["UserRole"]][] = $res;
                                              // }
                                              // //echo $billedto; die;
                                              ?>
               <select id='billedto' name='billedto' class='form-control  select_dropdown parsley-error' data-parsley-error-message="Please select Contact" data-parsley-required="false" >
                  <option value=''>Select Rep</option>
					<?php 
                    foreach ($recipitent_list as $res) {
                             $selectedtextpayee = '';
                     
                             if(!empty($billedto)){
                                 if($res['PersonID'] == $billedto ){
                                     $selectedtextpayee = "selected";
                                     
                                 }
                             }
                     
                             
                     
                    ?>
                  <option class="misc_data" value='<?php echo $res["PersonID"] ?>' <?php echo $selectedtextpayee; ?>><?php echo $res['PersonName']; ?></option>
                  <?php } ?>
               </select>
               <?php echo form_error('billedto','<p class="error">','</p>');?>
					 </div>
					 </div>
  
	  <div class="full-row form-row">
					 <div class="label-text col-sm-100 col-md-50"> <b>Phone:</b> </div>
					   <div class="col-sm-100 col-md-50 ">
           <img id="loading_image" src="<?php echo $loadPath;?>" style="height:40px;display: none;" />
               <div class="slider_txt label-text ">
                  <div id="rep_phone">
                     <?php echo $recipitent_phone; ?>
                  </div>
               </div>
					 </div>
					 </div>
					 
					 </div>
					 
					 </div>
					 
				
					 
					 
					
<!--  
	@Developer: Ahan
	@Method: from create-invoice.php
	@Params: 
	@Creation Date: 12/8/2018
	@Description: Add exta fields in tables
-->					 
				

<div class="row">
<div class="col-md-100">
<div class="table-responsive">
    <!--------------------- new added content ------->
                             
    <div class="modal-dialog modal-lg custom-modal" >
    <div class="modal-content">
        <!-- <div class="modal-header">
            <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
            <h4 id="myModalLabel" class="modal-title">Invoice Items</h4> 
        </div> -->
        <div class="modal-body">
            <div class="slider_content_row_2 form-row pos-sticky">
                <!-- <div class="col-md-30 col-sm-30 col-xs-30">
                    Category :
                </div>  -->

                <div class="clearfix col-md-100 col-sm-100 col-xs-100 padding-0">
                    <?php
                    if (!empty($CategoryRecords)) { 
                        $select_invoice_category_id = '' ;
                        if(isset($_invoice_category_id) && $_invoice_category_id!=''){
                            $select_invoice_category_id = $_invoice_category_id;
                        }
                        ?>
                        <!-- Apply the category filter to the custom item tab -->
                        <select id="categorySelection" class="form-control pos-abl" onchange="getItemsByCategory(this.value);getCustomItemsByCategory(this.value)">
                            <option value="">Select Category</option>
                            <?php
                             foreach ($CategoryRecords as $categories) { 
                                ?>
                                <option <?php echo ($categories['ID'] == $select_invoice_category_id)?'selected':""; ?> value="<?php echo $categories['ID']; ?>"><?php echo $categories['Name']." - ".$categories['CatDesc']; ?></option>
                            <?php }  ?>
                        </select>
                    <?php }
                    ?>
                </div>

            </div>  
            <div class="slider_content_row_2 form-row pos-sticky-custom" style="margin:7px 0 !important;">
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-10 padding-0">
                        <!-- Added description filter to the custom item tab -->
                        <input type="button" class="btn btn-action search_icon_new" onclick="getItemsByDescription();getCustomItemByDescription();" id="searchInvoiceItems" value=" ">
                    </div> 
                    <div class="clearfix col-md-94 col-sm-94 col-xs-90 padding-0">
                        <div class="slider_content_row_2">
                            <div class="slider_txtfield">
                            <?php
                                /*$select_invoice_item_id = '' ;
                                if(isset($_invoice_item_id) && $_invoice_item_id!=''){
                                    $select_invoice_item_id = $ItemRecords[0]['Code'];
                                }*/
                            ?>
                                <input type="text" class="custom-text-search-bar form-control invoice_item_search ui-autocomplete-input" name="invoice_item_search" id="invoice_item_search" value="<?php echo $_invoice_item_search; ?>" placeholder="Search Item Description" autocomplete="off">
                                <input type="hidden" name="invoice_item_id" id="invoice_item_id" class="invoice_item_id">
                            </div>
                        </div>
                    </div>
                </div>
            </div>   
        </div>
    </div>                     
				<!--	
					@Developer: Ahan
					@Method: browse-invoice-items.php
					@Params: 
					@Creation Date: 12/8/2018
					@Description: correct table structure with correct values which is dynamically created when load item button on invoice page is clicked.
				-->
                                        

            

            

       
        <!-- Separate tabs for default and custom ietm tab code starts here -->
        <div class="scrollable_tabs">
            <ul class="nav nav-tabs">
                <li class="nav-item  active">
                    <a href="#defaultItemList" class="nav-link" data-toggle="tab">Default Item List</a>
                </li>
                <li class="nav-item">
                    <a href="#customItemList" class="nav-link" data-toggle="tab">Custom Item List</a>
                </li>
            </ul>
        </div>
                
        <div class="tab-content">
            <!-- Default item tab starts-->
            <div role="tabpanel" class="tab-pane active" id="defaultItemList">
                <div class="block_for_view">
                    <div class="Invoices viewjobinvoice">
                        <h2 class="modified_head">
                            <span>Default item list</span>
                        </h2>
                        <table id="tbl_invoice_items" class=" cstm_tbl2 jobpopup_modal table-data-text fixed_header1 table-loader"> 
                            <thead style="line-height:1">
                                <tr class="modified_head_tbl less-space">
                                    <th>Select</th>
                                    <th>Item</th>
                                    <th>Description</th>
                                    <th class="text-left">Per</th>
                                    <th class="text-right">Price</th>                            
                                </tr>
                            </thead>
                            <tbody id="all_items" onscroll="loadMoreItems(this);" data-offset = "<?php echo count($ItemRecords) + 1; ?>">
                                
                                <?php
                                if (!empty($ItemRecords)) {

                                    
                                    
                                    foreach ($ItemRecords as $items) {
                                        ?>
                                        <tr>                
                                            <td style="line-height: 1px;">
                                                <a 
                                                    class="table_ico fa fa-check-circle green_ico" 
                                                    href="javascript:void(0)" 
                                                    onclick="addItemsInslider(
                                                        '<?php echo $items['ID']; ?>',
                                                        '<?php echo $items['CategoryName'].' - '.$items['Code']; ?>',
                                                        '<?php echo htmlspecialchars_encode($items['Description']); ?>',
                                                        '<?php echo $items['Multiplier']; ?>',
                                                        '<?php echo $items['Price']; ?>',
                                                        'default_item')">
                                                </a>
                                            </td>
                                            <td class="text-left"><?php echo $items['CategoryName'].' - '.$items['Code']; ?></td>
                                            <td class="text-left"><?php echo $items['Description']; ?></td>
                                            <td class="text-left"><?php echo $items['Multiplier']; ?></td>
                                            <td class="inv_list_amt"><?php echo '$'.$items['Price']; ?></td>                                    
                                        </tr>
                                    <?php }
                                }else{ ?>
                                    <tr> 
                                        <td colspan="5">No Record Found</td>
                                    </tr>
                                <?php }
                                ?>
                            </tbody>
                        </table> 
                    </div>
                </div>
            </div>
            <!-- Default item tab ends -->

            <!-- Custom item list starts -->
            <div role="tabpanel" class="tab-pane" id="customItemList">
                <div class="block_for_view">
                    <div class="Invoices viewjobinvoice">
                            <h2 class="modified_head">
                                <span>custom item list</span>
                                <div class="circle_icons"> 
                                    <!-- <a class='circle_ico fa fa-plus' title="Add Invoice" href="javascript:void(0)" onclick="new_invoice('','Add Invoice','jobViewClientPayment');"></a> -->
                                    <a  class="circle_ico fa fa-plus" title="Add Estimant" href="javascript:void(0)" onclick="new_custom_item();"></a>
                                </div>
                            </h2>
                        <table id="tbl_invoice_custom_items" class=" cstm_tbl2 jobpopup_modal table-data-text fixed_header1 table-loader"> 
                            <thead style="line-height:1">
                                <tr class="modified_head_tbl less-space">
                                    <th>Select</th>
                                    <th>Item</th>
                                    <th>Description</th>
                                    <th class="text-left">Per</th>
                                    <th class="text-right">Price</th>
                                    <th class="text-right" style="width: 60px;">Action</th>                            
                                </tr>
                            </thead>
                            <tbody id="all_items" onscroll="loadMoreItems(this);" data-offset = "<?php echo count($ItemCustomRecords) + 1; ?>">
                                
                                <?php
                                if (!empty($ItemCustomRecords)) {
                                    foreach ($ItemCustomRecords as $items) {
                                        ?>
                                        <tr id="row_<?php echo $items['ID']; ?>">                
                                            <td style="line-height: 1px;" ><a class="table_ico fa fa-check-circle green_ico" href="javascript:void(0)" onclick="addItemsInslider('<?php echo $items['ID']; ?>', '<?php echo $items['CategoryName'].' - '.$items['Code']; ?>', '<?php echo htmlspecialchars_encode($items['Description']); ?>' ,'<?php echo $items['Multiplier']; ?>' ,'<?php echo $items['Price']; ?>' ,'custom_item')" ></a></td>
                                            <td class="text-left"><?php echo $items['CategoryName'].' - '.$items['Code']; ?></td>
                                            <td class="text-left"><?php echo $items['Description']; ?></td>
                                            <td class="text-left"><?php echo $items['Multiplier']; ?></td>
                                            <td class="inv_list_amt"><?php echo '$'.$items['Price']; ?></td>
                                            <td class="text-right"  style="width: 60px;"> 
                                                <a href="javascript:void(0)" 
                                                    onclick='editCustomItem({
                                                        ID: <?php echo json_encode($items["ID"]); ?>,
                                                        CategoryID: <?php echo json_encode($items["CategoryID"]); ?>,
                                                        Code: <?php echo json_encode($items["Code"]); ?>,
                                                        Description: <?php echo json_encode($items["Description"]); ?>,
                                                        Per: <?php echo json_encode($items["Multiplier"]); ?>,
                                                        Price: <?php echo json_encode($items["Price"]); ?>
                                                    })' 
                                                    class="fa fa-edit table_ico yellow_ico" 
                                                    title="Edit">
                                                </a>

                                                <a class="fa fa-close table_ico red_ico deleteAction" title="Delete Job" href="javascript:void(0)" onclick="deleteCustomItem('<?php echo $items['ID'];?>',  '<?= site_url('Itemcustomlist/deleteAjax'); ?>')" >
                                            
                                            </td>
                                        </tr>
                                    <?php }
                                }else{ ?>
                                    <tr style="display:block;width:100%" class="middle_row no_result_found">
                                        <td style="display:block;width:100%; text-align: center;" id="no_items_found" colspan="6">No Record Found</td>
                                    </tr>
                                <?php }
                                ?>
                            </tbody>
                        </table> 
                    </div>
                </div>        
            </div>
            <!-- Custom item list ends -->
        </div>  
    </div>
</div>    
    <!----------------------- new added content -------------->

                                                <!-- <thead>
                                                    <tr class="modified_head_tbl">
                                                        
                                                        <td width="5%"><font size="2"></font></td>
                                                        <td width="50%"><font size="2">Item </font></td>
                                                        <td width="7%"><font size="2">Description </font></td>
                                                        <td width="7%"><font size="2">Per </font></td>
                                                        <td width="5%"><font size="2">Price </font></td>
                                                    </tr>
                                                </thead>
                                                <tbody>
												
												
												  <tr >
                                                        
                                                        <td width="5%"><font size="2">1  </font></td>         
                                                        <td width="50%"><font size="2">Description ddd</font></td>
                                                        <td width="7%"><font size="2">500 </font></td>
                                                        <td width="7%"><font size="2">5555 </font></td>
                                                        <td width="5%"><font size="2">delete </font></td>
                                                    </tr>
													
														
												  <tr >
                                                        
                                                        <td width="5%"><font size="2">1  </font></td>
                                                        <td width="50%"><font size="2">Description ddd</font></td>
                                                        <td width="7%"><font size="2">500 </font></td>
                                                        <td width="7%"><font size="2">5555 </font></td>
                                                        <td width="5%"><font size="2">delete </font></td>
                                                    </tr>
													  <tr >
                                                        
                                                        <td width="5%"><font size="2">1  </font></td>
                                                        <td width="50%"><font size="2">Description ddd</font></td>
                                                        <td width="7%"><font size="2">500 </font></td>
                                                        <td width="7%"><font size="2">5555 </font></td>
                                                        <td width="5%"><font size="2">delete </font></td>
                                                    </tr>
													
													  <tr >
                                                        
                                                        <td width="5%"><font size="2">1  </font></td>
                                                        <td width="50%"><font size="2">Description ddd</font></td>
                                                        <td width="7%"><font size="2">500 </font></td>
                                                        <td width="7%"><font size="2">5555 </font></td>
                                                        <td width="5%"><font size="2">delete </font></td>
                                                    </tr>
													
													  <tr >
                                                        
                                                        <td width="5%"><font size="2">1  </font></td>
                                                        <td width="50%"><font size="2">Description ddd</font></td>
                                                        <td width="7%"><font size="2">500 </font></td>
                                                        <td width="7%"><font size="2">5555 </font></td>
                                                        <td width="5%"><font size="2">delete </font></td>
                                                    </tr>
													  <tr >
                                                        
                                                        <td width="5%"><font size="2">1  </font></td>
                                                        <td width="50%"><font size="2">Description ddd</font></td>
                                                        <td width="7%"><font size="2">500 </font></td>
                                                        <td width="7%"><font size="2">5555 </font></td>
                                                        <td width="5%"><font size="2">delete </font></td>
                                                    </tr>
                                                                                 </tbody>
                                            </table> -->


</div>
</div>
</div>



</div>


</div>
										
                                 
                                        </div>                                                                         
                                        <div class="row"> &nbsp; </div>

 <!----------------------------------------------------------------------- Bottom Table Start ------------------------------------------------------------------------------------------------>



                                        <div class="slider_content_row slideroverload">
                                            <div class="modal fade" id="myModal_Browse_InvoiceItems" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
                                            <div class="modal fade" id="myModal_Browse_InvoiceCategories" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
                                            <div class="table-responsive text-area-onfocus">

                                                <style>
                                                .fixed_header{
    table-layout: fixed;
    border-collapse: collapse;
}

.fixed_header tbody{
  display:block;
  width: 100%;
  overflow: auto;
  max-height:200px;
}

.fixed_header thead tr {
   display: block;
}

.fixed_header thead {
  background: black;
  color:#fff;
}
.invoiceItemSlider thead tr th{
border: 0;

}
.fixed_header th, .fixed_header td {
  padding: 5px;
  text-align: left;
  width: 200px;
}

                                              .fixed_header1{
    table-layout: fixed;
    border-collapse: collapse;
}

.fixed_header1 tbody{
  display:block;
  width: 100%;
  overflow: auto;
  height: 151px;
}

.fixed_header1 thead tr {
   display: block;
}

.fixed_header1 thead {
  background: black;
  color:#fff;
}
.invoiceItemSlider thead tr th{
border: 0;
border-right: 1px solid #4d4341 !important;

}
.fixed_header1 th, .fixed_header1 td {
  padding: 5px;
  text-align: left;
  width: 200px;
}





                                                 </style>
   <!----------------------------------------------------------------------- Table Start ------------------------------------------------------------------------------------------------>
                                          
   <!-- <table class="item_table cstm_tbl2 invoiceItemSlider fixed_header"  id="slider_table"> -->
                                            <table class="item_table cstm_tbl2 invoiceItemSlider fixed_header"  id="slider_table">
                                                <thead>
                                                    <tr class="modified_head_tbl">
														<th><font size=2></font></th>
                                                        <th><font size=2>Line # </font></th>
                                                        <th><font size=2>Qty </font></th>
                                                        <th><font size=2>Item </font></th>
                                                        <th><font size=2>Description </font></th>
                                                        <th class="text-right"><font size=2>Price </font></th>
														<th class="text-left"><font size=2>Per </font></th>
                                                        <th class="text-right"><font size=2>Amount </font></th>
                                                        <th class="text-right"><font size=2>Action </font></th>
                                                    </tr>
                                                </thead>

                                                	<tbody>
                                                    <?php
													
                                                        if(!empty($code)){
                                                            foreach ($code as $k_code => $v_code) {
                                                                ?>
<tr class="middle_row" id="itemId_<?php echo $item[$k_code]; ?>">
<td><input type="hidden" name="itemIdWithType[]" class="form-control" value="<?php echo $itemId[$k_code]; ?>"></td>
   <td>
      <div class="slider_txt serial_no"><?php echo $k_code+1; ?></div>
      <input type="hidden" name="item[]" class="form-control" value="<?php echo $item[$k_code]; ?>" >
   </td>
   <td>
      <div class="slider_txt"><input class="form-control quantity" data-parsley-type="number" type="text" name="qty[]" id="qty<?php echo $item[$k_code]; ?>" class="form-control" value="<?php echo $qty[$k_code]; ?>" onchange = "calculateperinvoice(this)" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calculateperinvoice(this); calulateInvoiceAmount(this)" data-parsley-required="true" ></div>
   </td>
   <td class="payment_category_column text-left">
      <div class="slider_txt"><?php echo $v_code; ?><input type="hidden" id="code<?php echo $item[$k_code]; ?>" name="code[]" value="<?php echo $v_code; ?>" class="form-control"></div>
   </td>
   <td>
      <div class="slider_txt"><textarea name="description[]" id="description<?php echo $item[$k_code]; ?>" class="form-control  custom-textarea" value="<?php echo $description[$k_code]; ?>" data-parsley-required="true"><?php echo $description[$k_code]; ?></textarea></div>
   </td>
	<td>
		<div class="slider_txt"><input maxlength="17" type="text" name="price[]" id="per<?php echo $item[$k_code]; ?>" class="curMask per_amount amount_text form-control" value="<?php echo trim($price[$k_code]); ?>"  onchange = "calculateperinvoice(this)" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calculateperinvoice(this);  calulateInvoiceAmount(this)" data-parsley-required="true" ></div>
	</td>
   <td class="text-left">
      <div class="slider_txt"><?php echo $per[$k_code]; ?><input type="hidden"  name="per[]" value="<?php echo $per[$k_code]; ?>" class="form-control"></div>
   </td>
   <td>
      <div class="slider_txt"><span id="tot_amt<?php echo $item[$k_code]; ?>"><?php echo $amount[$k_code]; ?></span><input type="hidden" name="amount[]" id="amount<?php echo $item[$k_code]; ?>" class="curMask totalamountinvoice amount_text form-control" value="<?php echo $amount[$k_code]; ?>" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)" data-parsley-required="true" ></div>
   </td>
   <td class="firstcolwidth hidden_print">
      <a href="javascript:void(0)" class="fa fa-close delete_item table_ico red_ico open_modal_popup colorblack" onclick="remove_invoice_table_row(this);calulateInvoiceAmount(this)"></a>
   </td>
</tr>
                                                                <?php
                                                                #$paymentAmt += $amount[$k_code];
                                                            }

                                                        }else{
                                                        ?>
                                                            <tr style="display:block;width:100%" class="middle_row no_result_found">
                                                                <td style="display:block;width:100%; text-align: center;" id="no_invoice_found" colspan="8">No Items Found!</td>
                                                            </tr>
                                                        <?php

                                                        }
                                                        $paymentAmt = $subtotal;
                                                    
                                                    ?>
                                                </tbody>
                                            </table>
  <!----------------------------------------------------------------------- Table End ------------------------------------------------------------------------------------------------>
  											<style>

												.no_result_found td {

												  min-width: 66.5vw !important;
												}
  											 </style>
											
	  <!----------------------------------------------------------------------- Table Start ------------------------------------------------------------------------------------------------>										
                                             <div class="table-header-fixed fixed-height nobdr-colume text-area-onfocus">
                                              <table class="item_table cstm_tbl2 invoiceItemSlider">
                                              </table>
                                              </div>
  <!----------------------------------------------------------------------- Table End ------------------------------------------------------------------------------------------------>

                                       
                                        </div>
										</div>








<div class="modal fade in" id="statemenform" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="false" style="display: none;">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
            <h4 id="myModalLabel1" class="modal-title">Custom Statements</h4>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-70 col-sm-70 col-70">
			        <div class="border-box"> 
                        <ul id="ul_custom_statements">
                            <?php
                                foreach($CustomStatements as $key=>$CustomStatement){ ?>				
                            
                                <li <?php if($key == 0){ echo 'class="custom-statement-active"'; } ?> data-id="<?php echo $CustomStatement['id'] ?>" data-company-id="<?php echo $CustomStatement['company_id'] ?>" data-title="<?php echo $CustomStatement['title'] ?>" data-message="<?php echo $CustomStatement['message'] ?>"> <?php echo $CustomStatement['title'] ?></li>
                                
                            <?php } ?>	  
                        </ul>
                    </div>
                </div>
                <div class="col-md-30 col-sm-30 col-30">
                    <div class="on-select"> 
                        <a onclick="select_custom_statements()" href="javascript:void(0)">Select </a>
                    </div>
                    <div class="on-select"> 
                        <a onclick="$('.modal').modal('hide')" class="redbtn" href="javascript:void(0)">Cancel </a>
                    </div>
                    <div class="on-select"> 
                        <a onclick="add_custom_statements()" href="javascript:void(0)">Add New </a>
                    </div>
                    <div class="on-select"> 
                        <a onclick="edit_custom_statement()" href="javascript:void(0)">Edit </a>
                    </div>
                    <div class="on-select"> 
                        <a onclick="delete_custom_statement()" class="redbtn" href="javascript:void(0)">Delete </a>
                    </div>
                </div>
            </div>
	        <form name="frm_custom_statements" id="frm_custom_statements">
			    <input type="hidden" id="custom_statement_id" >
		        <div class="save-form">
                    <div class="row">
                        <div class="col-md-20 col-sm-20 col-20 ">                    
                            <div class="bottom-content"> 
                                <label class="open-sans text-lowercase">Title: </label>   
                            </div>                    
                        </div>
                        <div class="col-md-80 col-sm-80 col-80 ">     
                            <a class="statement-save" onclick="save_custom_statements()" href="javascript:void(0)">Save </a>
                            <div class="bottom-button"> 
                                <input type="text" placeholder="News Text" id="custom_statement_title" class="open-sans" >
                            </div>  
                            
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-20 col-sm-20 col-20 "> </div>
                        <div class="col-md-80">                    
                            <div class="bottom-textarea" >             
                                <textarea id="custom_statement_message" col="5" row="10" style=" width: 100%;" class="open-sans"></textarea>
                            </div>                    
                        </div>
                    </div>
			    </div>
			</form>
        </div>
<!--
      <div class="modal-footer">
        <div class="slider_content_row_2">
          <input class="single_btn redbtn" type="button" value="Delete Account" id="QuickAccountDelete">
        </div>
        <div class="slider_content_row_2">

          <input class="double_btn redbtn" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
          <input class="double_btn greenbtn" type="button" value="Save" id="QuickAccountAddSave">
		  
        </div>
		
		
      </div>
-->
    </div>
  </div>
</div>




  <!----------------------------------------------------------------------------- Bottom Table End --------------------------------------------------------------------------------------------------->

  
                                            <div class=""> 
                                                <div class="slider_content_row">
                                                    <div class="row">
                                                    <div class="col-md-70 col-xs-100 col-sm-100"> 
                                                        
                                                        <div class="slider_txt">
							
															
															<p id="edit_account" class="select-message-title" title="Edit Account" data-toggle="modal" data-target="#statemenform"><img src="data:image/jpeg;base64,/9j/4QAYRXhpZgAASUkqAAgAAAAAAAAAAAAAAP/sABFEdWNreQABAAQAAABkAAD/4QMvaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLwA8P3hwYWNrZXQgYmVnaW49Iu+7vyIgaWQ9Ilc1TTBNcENlaGlIenJlU3pOVGN6a2M5ZCI/PiA8eDp4bXBtZXRhIHhtbG5zOng9ImFkb2JlOm5zOm1ldGEvIiB4OnhtcHRrPSJBZG9iZSBYTVAgQ29yZSA1LjYtYzE0MiA3OS4xNjA5MjQsIDIwMTcvMDcvMTMtMDE6MDY6MzkgICAgICAgICI+IDxyZGY6UkRGIHhtbG5zOnJkZj0iaHR0cDovL3d3dy53My5vcmcvMTk5OS8wMi8yMi1yZGYtc3ludGF4LW5zIyI+IDxyZGY6RGVzY3JpcHRpb24gcmRmOmFib3V0PSIiIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIgeG1sbnM6eG1wTU09Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9tbS8iIHhtbG5zOnN0UmVmPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvc1R5cGUvUmVzb3VyY2VSZWYjIiB4bXA6Q3JlYXRvclRvb2w9IkFkb2JlIFBob3Rvc2hvcCBDQyAyMDE4IChXaW5kb3dzKSIgeG1wTU06SW5zdGFuY2VJRD0ieG1wLmlpZDo3MTUyOURGQUYzRTMxMUU4QjgzQjhGODlFQzg3NTNEQSIgeG1wTU06RG9jdW1lbnRJRD0ieG1wLmRpZDo3MTUyOURGQkYzRTMxMUU4QjgzQjhGODlFQzg3NTNEQSI+IDx4bXBNTTpEZXJpdmVkRnJvbSBzdFJlZjppbnN0YW5jZUlEPSJ4bXAuaWlkOjcxNTI5REY4RjNFMzExRThCODNCOEY4OUVDODc1M0RBIiBzdFJlZjpkb2N1bWVudElEPSJ4bXAuZGlkOjcxNTI5REY5RjNFMzExRThCODNCOEY4OUVDODc1M0RBIi8+IDwvcmRmOkRlc2NyaXB0aW9uPiA8L3JkZjpSREY+IDwveDp4bXBtZXRhPiA8P3hwYWNrZXQgZW5kPSJyIj8+/+4ADkFkb2JlAGTAAAAAAf/bAIQAAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQICAgICAgICAgICAwMDAwMDAwMDAwEBAQEBAQECAQECAgIBAgIDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMD/8AAEQgAFAAVAwERAAIRAQMRAf/EAGsAAAEFAQAAAAAAAAAAAAAAAAcBAwQGCAoBAQEAAAAAAAAAAAAAAAAAAAABEAABAwIEBQMCBwAAAAAAAAAGAwQFAgcBFRYIERITFBcAISRhGHGhIoIjJQkRAQAAAAAAAAAAAAAAAAAAAAD/2gAMAwEAAhEDEQA/AOst1c2NvgmLHV3twbnb1Ya6hi6ENvNtxI4Qtgd3vbspWuOiTYquWzXaG7JidqIdzDQg27isEop6zqkHbh08wZtQivbd7Dg9tdGfH9xRpbWWtJMR0Vc4vg95d6HkkBEEg/6MYyKY0vugVjL17Iy+FbWhnJxr5F08TVa1JVqJqpUhYcLiX3TXUsi9vgAMk3gelekZ3f1wA4piSbbI1BZsczDcbox8Xs7vhJBKjqS0sqnpJzBkCUqkx6qCsZ6AcMbV24CZSzm2vcyHl+A+CEjkD2t3iGJIwjgC5YBMy8URDFhbsqhb5vRGTsZQHRDZ7DEieMAVKDbN+2WrXrXj2oKQx3+XjCu4lCN5QZclPS1hMqMrX36ISq5YqXQZzPXAaNrMjttymcNwSRougSy80owG2iGLiWk3VSiVeCmKeAO1hck8iWx3I7WTBTbCO2ee7Uw/bw3QrTu8129mbVg9uRdCXAa3tU67cyEiBisXGiSbugqbQzZ9Iqc8kunE0QHLfP8Aa7pezP3a6u8b+bY3J8k1xpDWfj+4XZeW9DfL8cafzPvMx/pOfp9/8bn9UaiAPFeUsPFvj7IcsYZV4/03lOSdqlleXac+JlnZ9PodP+LpcvJ+nh6Age/15uOH4cPfh+3h+foP/9k=
"/>  Select Message </p>
                                                            <textarea class="form-control" name="note" id="note" rows="3"><?php echo ($note != '')?$note:'Thank You For Your Business' ?></textarea>
                                                        </div>
                                                    </div>
	
                                                    <div style="line-height:0.0" class="col-md-30 col-xs-100">
                                                        <div class="invoice_result widthinvoice">
													
														
                                                            <div class="slider_content_row" > 
																<table border="0" align="right" class="total-table">
														<tr>
														<td> <label style="line-height:0.0" class="invoice_label" >Subtotal : </label> </td>
														<td width="30%">        <div class=" slider_txt">
                                                                        <span id="totalamount">$<?php echo number_format($paymentAmt, 2); ?> </span>
                                                                        <input id="subtotal" name="subtotal" type="hidden" value="$<?php echo number_format($paymentAmt, 2); ?>">
                                                                        <?php echo form_error('subtotal','<p class="error" style="color: #b51900;">','</p>');?>
                                                                    </div> </td>
														</tr>
															<tr>
														<td> <label style="line-height:0.5">Discount : </label> </td>
														<td>           <div class=" slider_txt">
                                                                        <input type="text" class="curMask  amount_text form-control" name="discount" id="discount"  value="<?php echo $discount != 0.00 ? '$' . $discount : '$0.00'; ?>" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)">
                                                                        <?php echo form_error('discount','<p class="error">','</p>');?>
                                                                    </div> </td>
														</tr>
														
														
															<tr>
														<td> <label style="line-height:0.0" class="invoice_label" >Tax : </label></td>
														<td>              <div style="line-height:0.0" class=" slider_txt">
                                                                        <input type="text" class="curMask  amount_text form-control" name="tax" id="tax"  value="<?php echo $tax != 0.00 ? '$' . $tax : '$0.00'; ?>" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)" >
                                                                    </div> </td>
														</tr>
														
														
																<tr>
														<td>  <input type="hidden" class="curMask amount_text form-control" name="previous_paid" id="previous_paid"  value="<?php echo $previous_paid != 0.00 ? '$' . $previous_paid : '$0.00'; ?>" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)" />
														 <label style="line-height:0.0">Amount Due :</label>
														
														</td>
														<td>                  <div class=" slider_txt">
                                                                        <?php if (!empty($paymentAmt)) { ?>
                                                                            <div class="due_amount_div">$<?php echo number_format((($paymentAmt + $tax) - $discount), 2); ?></div>
                                                                        <?php } else { ?>
                                                                            <div class="due_amount_div">$0.00</div>
                                                                        <?php } ?>
                                                                    </div> </td>
														</tr>
														
														
														</table>
															
															
                                                              
                                                            </div>
                                                          
                                                        
                                                           
                                                          
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                                
 
                                                
                                            <div class="slider_content_row job_role_slide">

                                                <!-- <input type="hidden" name="paramvalue" id="paramvalue" value="<?php //echo $_GET["param"]; ?>"> -->

                                                <a href="javascript:void(0);" class="save_invoice greenbtn">SAVE ESTIMATE</a> 

                                                <button class="double_btn greenbtn" id="double_btn_greenbtn" name="submit_btn" value="save_n_close" type="submit">Save & Close</button>

                                                <button class="single_btn greenbtn" name="submit_btn" value="save_n_add" type="submit">Save & Add</button>

                                             <button class="single_btn greenbtn" name="submit_btn" value="save_n_print" type="submit">Print</button>

                                                <!-- <a href="javascript:void(0)" onclick="pdf_option_invoice('print')" class="btn blackbtn top-margin desktop_only" id="PrintExpensesJobs" title="Print Check">Print</a> -->
                                                <!-- <input type="hidden" name="print_action" id="print_action" value=""  />
                                                <input type="hidden" name="method" id="method" value="<?php echo $method; ?>"  />
                                                 -->
                                                <input type="hidden" name="invoiceID" id="invoiceID" value=""  />
                                                <button onclick="window.location.href='<?php echo base_url();?>view-job/<?php echo $job_id; ?>'" class="double_btn redbtn" type="button">Cancel</button> 
                                            </div>

                                            <!--<div class="slider_content_row job_role_slide">
                                                <?php /*if (!empty($invoiceData)) { ?>
                                                    <div class="col-md-50">
                                                        <button class=" redbtn invoice_delete" type="button">Delete</button>
                                                    </div>
                                                <?php }*/ ?>
                                                <div class="col-md-50">
                                                    <button class=" redbtn invoice_reminder" type="button">Send Reminder</button> 
                                                </div>
                                            </div> -->
                                        </div>
                                    </div>
                                </form>
                            </div>  
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Added dynamic popup for adding custom items -->
        <?php include 'CustomItem.php';?>