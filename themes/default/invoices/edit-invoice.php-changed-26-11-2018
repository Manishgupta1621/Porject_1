
<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME; ?>default/assets/css/jquery-ui.min.css" >
<script type="text/javascript" src="<?php echo SITE_THEME; ?>default/assets/js/jquery-ui.min.js"></script>
<script type="text/javascript">

    /*function printDiv() 
    {


        var contents = $("#PrintJobsShow1").html();
        //console.log(contents);
        var frame1 = $('<iframe />');
        frame1[0].name = "frame1";
        frame1.css({ "position": "absolute", "top": "-1000000px" });
        $("body").append(frame1);
        var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
        frameDoc.document.open();
        //Create a new HTML document.
        frameDoc.document.write('<html><head><title>Invoice</title>');
        frameDoc.document.write('</head><body>');
        //Append the external CSS file.
        frameDoc.document.write('<link href="//maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />');
        frameDoc.document.write('<link href="<?php //echo SITE_THEME;?>default/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />');
        frameDoc.document.write('<link href="<?php //echo SITE_THEME;?>default/assets/css/bootstrap-theme.css"  rel="stylesheet" type="text/css" media="print"  />');
        frameDoc.document.write('<link href="<?php //echo SITE_THEME;?>default/assets/css/bootstrap.css" rel="stylesheet" type="text/css" media="print" />');
        frameDoc.document.write('<link href="<?php //echo SITE_THEME;?>default/assets/css/main.css" rel="stylesheet" type="text/css" />');
        frameDoc.document.write('<link href="<?php //echo SITE_THEME;?>default/assets/css/custom.css" rel="stylesheet" type="text/css" />');
        //Append the DIV contents.
        frameDoc.document.write(contents);
        frameDoc.document.write('</body></html>');
        frameDoc.document.close();
        setTimeout(function () {
            window.frames["frame1"].focus();
            window.frames["frame1"].print();
            frame1.remove();
        }, 1000);

    }*/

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

        $('#SendEmail').click(function(event) {
            event.preventDefault();
            var isValid = true;
            if( $("#sendInvoiceByEmail").parsley().validate() !== true)
                    isValid = false;
            if(isValid){
                $('#sendmailloader').show();
                $('#SendEmail').hide();
                $.ajax({
                    type: "POST",
                    url:  "<?php echo site_url('invoices/sendInvoicebyEmail');?>",   
                    data: $('#sendInvoiceByEmail').serialize(), 
                    success: function(resp){
                        $('#sendmailloader').hide();
                        $('#SendEmail').show();                       
                        if(resp == 'success'){
                            $("#invoice_email").val('');
                            $("#resp_msg").html('<p class="succeess">Invoice sent successfully</p>');
                        }else{
                            $("#resp_msg").html('<p class="error">Invoice could not be sent please try again.</p>');
                        }
                    }   
                });   
            }
        });
    });
</script>

<div id="add_venderpage">
    <div class="container">
        <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
        <div class="container">

            <div class="col-md-100">
                <div class="panel panel-default">
                    <div id="PrintJobsShow1" >
                        
                    	<form name="addInvoicenew" class="commen_invoice_form" id="newaddInvoice" method="post" action="" data-parsley-validate>
                        <h3 class="title"><?php echo $title; ?> - <span id="invoiceNumberajax"><?php echo ($invoiceNum != '')?$invoiceNum:''; ?></span>
                        	<input type="hidden" name="invoiceNum" id="invoiceNum" value="<?php echo (($invoiceNum != '')?$invoiceNum:''); ?>"  />
                        	<?php echo form_error('invoiceNum','<p class="error">','</p>');?>
                        </h3>

                            <div class="slider_content tab-content">
                                <div id="tabs-1" class="tab-pane active">
                                    <div class="inv_comp_details">
                                        <div class="row">
                                            <div class="col-md-50 left top_left">
                                                <div class="row">
                                                    <div class="col-md-100">
                                                    <?php
                                                     if($CompanyData->Logo!="" && $CompanyData->Logo!=NULL && file_exists(SITE_DOCUMENT_ROOT."assets/Locations/".$CompanyData->ID."/".$CompanyData->Logo)){

                                                          $companyLogoPath = base_url().'assets/Locations/'.$CompanyData->ID."/".$CompanyData->Logo;

                                                        }else {
                                                          $companyLogoPath =  base_url().'assets/default-logo.jpg';

                                                        } ?>
                                                        <img id="location_image_upload_preview" src="<?php echo $companyLogoPath;?>" style="width:170px;height:170px;float:left" /> 
                                                    </div>
                                                </div>
                                                <div class="add_info">
                                                    <p><?php echo $CompanyData->Name ?></p>
                                                    <?php

                                                    if(!empty($CompanyAddresses)){
                                                        $j=1;
                                                        $countnumadd='';
                                                        foreach($CompanyAddresses as $comp_add){ ?>
                                                            <p><?php echo $comp_add['AddressLine1'] ?></p>
                                                            <p><?php echo $comp_add['City'] ?>,<?php echo $comp_add['State'] ?> <?php echo $comp_add['Zip'] ?></p>
                                                        <?php $countnumadd = $j;
                                                        $j++; 
                                                        } $countnumadd = $countnumadd+1; 
                                                    } ?>

                                                    <?php
                                                        if(!empty($CompanyPhoneNumbers)){
                                                            $i=1;
                                                            $countnum='';
                                                            foreach($CompanyPhoneNumbers as $phone_num){ ?>
                                                            <p><span class="t-border">(<?php echo $phone_num['AreaCode'] ?>)</span> - <span class="t-border"><?php echo $phone_num['Number'] ?></span></p>
                                                            <?php $countnum = $i; $i++; 
                                                            } $countnum = $countnum+1; 
                                                        }
                                                        ?>
                                                </div>
                                                
                                            </div>
                                            <div class="col-md-50 right top_right">
                                                <div class="row">
                                                    <div class="col-md-27 cstm_offset2">
                                                        <label>Date :<span class="text-danger">*</span></label>
                                                    </div>
                                                    <div class="col-md-50 datepicker_field">
                                                        <div class="slider_txt ">
                                                            <input type="text" data-parsley-required="true" class="form-control datepicker_field_input" name="payment_date" id="payment_date_add"  value="<?php echo (($date != '') ? $date : ''); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-27 cstm_offset2">
                                                        <label>Project / Job # :</label>
                                                    </div>
                                                    <div class="col-md-73">
                                                        <div class="slider_txt ">
                                                            <?php 
                                                            echo $infoJobRecord[0]['JobPreset'].' - '. $infoJobRecord[0]['JobNumber']; ?>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-27 cstm_offset2">
                                                        <label class="control-label" style="width: auto;" >Contact :<span class="text-danger">*</span> </label>
                                                    </div>
                                                    <div class="col-md-50">
                                                        <div class="slider_txt">
                                                            <?php
                                                            $reciArr = array();
                                                            foreach ($recipitent_list as $res) {
                                                                $reciArr[$res["UserRole"]][] = $res;
                                                            }
                                                            //echo $billedto; die;
                                                            ?>
                                                            <select id='billedto' name='billedto' class='form-control  select_dropdown parsley-error' data-parsley-error-message="Please select Contact" data-parsley-required="true" >
                                                                <option value=''>Select Contact</option>
                                                                <?php $contractlaourcogs = array('');

                                                                foreach ($reciArr as $ckey => $recipitent_list) {
                                                                    if ($ckey == 'Administrator' OR $ckey == '') {
                                                                        continue;
                                                                    }

                                                                    sort($recipitent_list);
                                                                    /*if ($ckey != '') {
                                                                        echo '<optgroup label="' . $ckey . '">';
                                                                    }*/

                                                                    foreach ($recipitent_list as $res) {
                                                                        $selectedtextpayee = '';

                                                                        if(!empty($billedto)){
                                                                            if($res['PersonID'] == $billedto ){
                                                                                $selectedtextpayee = "selected";
                                                                            }
                                                                        }
                                                                        ?>
                                                                        <option class="misc_data" value='<?php echo $res["PersonID"] ?>' <?php echo $selectedtextpayee; ?>><?php echo $res['FirstName'].' '.$res['LastName']; ?></option>
                                                                    <?php } ?>
                                                                <?php } ?>
                                                            </select>
                                                            <?php echo form_error('billedto','<p class="error">','</p>');?>
                                                            </div>
                                                        </div>
                                                    </div>                                                    
                                                    <div class="row">
                                                        <div class="col-md-27 cstm_offset2">
                                                            <label>Phone :</label>
                                                        </div>
                                                        <div class="col-md-50">
                                                        <?php
                                                        //pr($ClientsDetail);
                                                        $loadPath =  base_url().'assets/small-loading.gif'; ?>
                                                        <img id="loading_image" src="<?php echo $loadPath;?>" style="height:40px;display: none;" />
                                                            <div class="slider_txt ">
                                                                <div id="rep_phone"><?php echo $recipitent_phone; ?></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-50">
                                                <div class="add_info">
                                                    <p class="client_title">Client Info</p>
                                                    <p><?php echo $ClientsDetail[0]['FirstName'].' '.$ClientsDetail[0]['LastName'] ?></p>
                                                    <p><?php echo $ClientsDetail[0]['AddressLine1'].' '.$ClientsDetail[0]['AddressLine2']  ?></p>
                                                    <p><?php 
                                                            echo $ClientsDetail[0]['City'].', '.$ClientsDetail[0]['State'].' '.$ClientsDetail[0]['Zip']  ?></p>
                                                    <p>TEL: <?php 
                                                            echo $ClientsDetail[0]['AreaCode'].'-'.$ClientsDetail[0]['Number'] ?></label><p>
                                                    <p><?php echo $ClientsDetail[0]['Email']  ?></p>
                                                </div>
                                                <!-- <div class="row">
                                                    <div class="col-md-60">
                                                        <div class="slider_txt ">
                                                            <label><?php 
                                                            //echo $ClientsDetail[0]['FirstName'].' '.$ClientsDetail[0]['LastName'] ?></label>
                                                        </div>
                                                    </div>
                                                </div> -->
                                                <!-- <div class="row">
                                                    <div class="col-md-60">
                                                        <div class="slider_txt ">
                                                            
                                                        </div>
                                                    </div>
                                                </div> -->
                                                <!-- <div class="row">
                                                    <div class="col-md-60">
                                                        <div class="slider_txt ">
                                                            
                                                        </div>
                                                    </div>
                                                </div> -->
                                                <!-- <div class="row">
                                                    <div class="col-md-60">
                                                        <div class="slider_txt ">
                                                        </div>
                                                    </div>
                                                </div> -->
                                                <!-- <div class="row">
                                                    <div class="col-md-60">
                                                        <div class="slider_txt ">
                                                            
                                                        </div>
                                                    </div>
                                                </div> -->
                                            </div>
                                            <div class="col-md-50">
                                                <div class="row hidden_print">
                                                    <a href="javascript:void(0)" id="browseItems" onclick="browseInvoiceItems()"><i class="table_ico fa fa-check green_ico" aria-hidden="true"></i> <span class="colorblack"  >Add Line Items to Invoice</span></a>
                                                    <span id="selected-cat" data-id=""></span>
                                                </div>
                                            </div>
                                        </div>                                                                         
                                        <div class="row"> &nbsp; </div> 
                                        <div class="slider_content_row slideroverload">
                                            <div class="modal fade" id="myModal_Browse_InvoiceItems" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
                                            <div class="modal fade" id="myModal_Browse_InvoiceCategories" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>     
                                            <table class="item_table cstm_tbl2 invoiceItemSlider" id="slider_table">
                                                <thead>
                                                    <tr class="modified_head_tbl">
                                                        <th>Line # </th>
                                                        <th>Qty </th>
                                                        <th>Item </th>
                                                        <th>Description </th> 
                                                        <th>Price Per </th>
                                                        <th>Amount </th>
                                                        <th class="hidden_print">Action </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php                                                    
                                                        if(!empty($code)){
                                                            foreach ($code as $k_code => $v_code) {
                                                                ?>
                                                                <tr class="middle_row" id="itemId_<?php echo $item[$k_code]; ?>">
                                                                    <td><div class="slider_txt serial_no"><?php echo $k_code+1; ?></div><input type="hidden" name="item[]" class="form-control" value="<?php echo $item[$k_code]; ?>" ></td>
                                                                    <td><div class="slider_txt"><input class="form-control quantity" data-parsley-type="number" type="text" name="qty[]" id="qty<?php echo $item[$k_code]; ?>" class="form-control" value="<?php echo $qty[$k_code]; ?>" onchange = "calculateperinvoice(this)" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calculateperinvoice(this); calulateInvoiceAmount(this)" data-parsley-required="true" ></div></td>
                                                                    <td class="payment_category_column"><div class="slider_txt"><?php echo $v_code; ?><input type="hidden" id="code<?php echo $item[$k_code]; ?>" name="code[]" value="<?php echo $v_code; ?>" class="form-control"></div></td>

                                                                    <td><div class="slider_txt"><textarea name="description[]" id="description<?php echo $item[$k_code]; ?>" class="form-control" value="<?php echo $description[$k_code]; ?>" data-parsley-required="true"><?php echo $description[$k_code]; ?></textarea>

                                                                    </div></td>
                                                                    <td><div class="slider_txt"><input type="text" name="per[]" id="per<?php echo $item[$k_code]; ?>" class="curMask per_amount amount_text form-control" value="$<?php echo $per[$k_code]; ?>"  onchange = "calculateperinvoice(this)" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calculateperinvoice(this);  calulateInvoiceAmount(this)" data-parsley-required="true" ></div></td>
                                                                    <td><div class="slider_txt"><span id="tot_amt<?php echo $item[$k_code]; ?>">$<?php echo $amount[$k_code]; ?></span><input type="hidden" name="amount[]" id="amount<?php echo $item[$k_code]; ?>" class="curMask totalamountinvoice amount_text form-control" value="<?php echo $amount[$k_code]; ?>" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)" data-parsley-required="true" ></div></td>
                                                                    <td class="firstcolwidth hidden_print"><a href="javascript:void(0)" class="fa fa-close table_ico red_ico open_modal_popup colorblack" onclick="remove_invoice_table_row(this);calulateInvoiceAmount(this)"></a></td>
                                                                </tr>
                                                                <?php
                                                                #$paymentAmt += $amount[$k_code];
                                                            }

                                                        }else{
                                                        ?>
                                                            <tr class="middle_row no_result_found">
                                                                <td id="no_invoice_found" colspan="7">No Items Found!</td>
                                                            </tr>
                                                        <?php

                                                        }
                                                        $paymentAmt = $subtotal;                                   
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                            <div class=""> 
                                                <div class="slider_content_row">
                                                    <div class="row">
                                                    <div class="col-md-45">
                                                        <label>Note</label>
                                                        <div class="slider_txt">
                                                            <textarea class="form-control" name="note" id="note" rows="5"><?php echo ($note != '')?$note:'Thank you for your business' ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-55 col-xs-100">
                                                        <div class="invoice_result widthinvoice">
                                                            <div class="slider_content_row" > 
                                                                <div class="col-md-40 col-xs-50">
                                                                    <label class="invoice_label" >Subtotal : </label></div>
                                                                <div class="col-md-60 col-xs-50">
                                                                    <div class=" slider_txt">
                                                                        <span id="totalamount">$<?php echo number_format($paymentAmt, 2); ?> </span>
                                                                        <input id="subtotal" name="subtotal" type="hidden" value="$<?php echo number_format($paymentAmt, 2); ?>">
                                                                        <?php echo form_error('subtotal','<p class="error" style="color: #b51900;">','</p>');?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="slider_content_row">
                                                                <div class="col-md-40 col-xs-50">
                                                                    <label>Discount : </label>
                                                                </div>
                                                                <div class="col-md-60 col-xs-50">
                                                                    <div class=" slider_txt">
                                                                        <input type="text" class="curMask  amount_text form-control" name="discount" id="discount"  value="<?php echo $discount != 0.00 ? '$' . $discount : '$0.00'; ?>" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)">
                                                                        <?php echo form_error('discount','<p class="error">','</p>');?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="slider_content_row" > 
                                                                <div class="col-md-40 col-xs-50">
                                                                    <label class="invoice_label" >Tax : </label></div>
                                                                <div class="col-md-60 col-xs-50">
                                                                    <div class=" slider_txt">
                                                                        <input type="text" class="curMask  amount_text form-control" name="tax" id="tax"  value="<?php echo $tax != 0.00 ? '$' . $tax : '$0.00'; ?>" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)" >
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <input type="hidden" class="curMask amount_text form-control" name="previous_paid" id="previous_paid"  value="<?php echo $previous_paid != 0.00 ? '$' . $previous_paid : '$0.00'; ?>" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)" />
                                                            <div class="slider_content_row" >
                                                                <div class="col-md-40 col-xs-50">
                                                                    <label>Amount Due : </label>
                                                                </div>
                                                                <div class="col-md-60 col-xs-50">
                                                                    <div class=" slider_txt">
                                                                        <?php if (!empty($paymentAmt)) { ?>
                                                                            <div class="due_amount_div">$<?php echo number_format((($paymentAmt + $tax) + $discount ), 2); ?></div>
                                                                        <?php } else { ?>
                                                                            <div class="due_amount_div">$0.00</div>
                                                                        <?php } ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                                
 
                                                
                                            <div class="slider_content_row job_role_slide hidden_print">
                                                <!-- <input type="hidden" name="paramvalue" id="paramvalue" value="<?php //echo $_GET["param"]; ?>"> -->
                                                
                                                <button class="double_btn greenbtn" name="submit_btn" value="save_n_close" type="submit">Update</button>
                                                <a target="_blank" href="<?php echo base_url();?>invoices/print_pdf?invoice_id=<?php echo $invoice_id; ?>&job_id=<?php echo $job_id; ?>" class="btn blackbtn top-margin desktop_only" title="Print Invoice">Print</a> 
                                                <a href="javascript:void(0)" data-toggle="modal" data-target="#myModal_Send_Email" class="btn blackbtn top-margin desktop_only" title="Send invoice by Email ">Send invoice by Email</a> 
                                                <!-- <a href="javascript:void(0)" onclick="pdf_option_invoice('print')" class="btn blackbtn top-margin desktop_only" id="PrintExpensesJobs" title="Print Check">Print</a> -->
                                                <!-- <input type="hidden" name="print_action" id="print_action" value=""  />
                                                <input type="hidden" name="method" id="method" value="<?php echo $method; ?>"  />
                                                <input type="hidden" name="invoiceID" id="invoiceID" value="<?php //echo $invoiceData[0]['ID'] != '' ? $invoiceData[0]['ID'] : ''; ?>"  /> -->
                                                <input type="hidden" name="invoiceID" id="invoiceID" value="<?php echo $invoice_id != '' ? $invoice_id : ''; ?>"  />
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

        <div class="modal fade" id="myModal_Send_Email" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
                        <h4 id="myModalLabel" class="modal-title">Send Invoice by Email</h4>
                    </div>
                    <div class="modal-body">
                        <form name="sendInvoiceByEmail" id="sendInvoiceByEmail" method="post" action="" data-parsley-validate>
                            <div class="slider_content_row_2">
                                <div class="clearfix col-md-50">
                                    <div id="resp_msg"></div>
                                </div>
                            </div>
                            <div class="slider_content_row_2">
                                <div class="clearfix col-md-60 col-sm-60 col-xs-60">
                                    <div class="slider_content_row_2">
                                        <div class="slider_txtfield">                                            
                                            <input data-parsley-required="true" data-parsley-type="email" type="email" class="form-control " name="Email" id="invoice_email" value="<?php echo $ClientsDetail[0]['Email']  ?>" placeholder="Email"">
                                            <input type="hidden" name="invoice_id" value="<?php echo $invoice_id != '' ? $invoice_id : ''; ?>">
                                            <input type="hidden" name="job_id" value="<?php echo $job_id != '' ? $job_id : ''; ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-35 col-sm-35 col-xs-35">
                                    <span id="sendmailloader" style="display:none;">
                                        <i class="fa fa-spinner fa-spin"></i></span>
                                    <input type="submit" class="btn redbtn btn-action" id="SendEmail" value="Send">
                                </div>
                            </div>
                        </form>
                        <script>
                          $('#sendInvoiceByEmail').parsley();
                        </script>
                    </div>
                </div>
            </div>
        </div>