<style>

body {
    height: 100%;
    margin: 0 auto;
    font-family: "Open sans", Helvetica, Arial;
}   


.invoice_result .col-md-40{ width: 40%; float:left;}
.invoice_result .slider_content_row {
  padding-bottom: 8px;
}
.tblePdf{margin-top:15px;}
.slider_content_row label {
  color: #3a3a3a;
  font-size: 14px;
  font-weight: 600;
  text-transform: uppercase;
}
.invoice_result .slider_txt > span, .due_amount_div {
  font-size: 14px;
  font-weight: bold;
}
.invoice_result .slider_txt {
  float: left;
  text-align: right;
  width: 55%;
}
</style>
<div id="add_venderpage" class="pdfVenderOuter" style="margin: 0 auto;max-width: 900px;">
    <div class="container">
        <div class="container">
            <div class="col-md-100">
                <div class="panel panel-default">
                    <div id="PrintJobsShow1" >
                        <h3 class="title" style="background: #262728 none repeat scroll 0 0;border-bottom: 3px solid #b51900;color: #fff;font-size: 16px;font-weight: 600; margin: 0 0 15px;padding:2px 0!important;text-align: center;"><?php echo $title; ?> - <span id="invoiceNumberajax"><?php echo ($invoiceNum != '')?$invoiceNum:''; ?></span>
                        </h3>
                        <div class="slider_content tab-content">
                                <div id="tabs-1" class="tab-pane active">
                                    <div class="inv_comp_details">
                                        <div class="row">
                                            <div class="col-md-50 left" style="float: left;  width:30%;">
                                                <div class="row">
                                                    <div class="col-md-100">
                                                    <?php
                                                     if($CompanyData->Logo!="" && $CompanyData->Logo!=NULL && file_exists(SITE_DOCUMENT_ROOT."assets/Locations/".$CompanyData->ID."/".$CompanyData->Logo)){

                                                          $companyLogoPath = base_url().'assets/Locations/'.$CompanyData->ID."/".$CompanyData->Logo;

                                                        }else {
                                                          $companyLogoPath =  base_url().'assets/default-logo.jpg';

                                                        } ?>
                                                        <img id="location_image_upload_preview" src="<?php echo $companyLogoPath;?>" style="width:240px;height:80px;float:left" /> 
                                                    </div>
                                                </div>
                                                <div class="add_info">
                                                    <p style="margin:5px 0 0;"><strong><?php echo $CompanyData->Name ?></strong></p>
                                                    <?php

                                                    if(!empty($CompanyAddresses)){
                                                        $j=1;
                                                        $countnumadd='';
                                                        foreach($CompanyAddresses as $comp_add){ ?>
                                                            <p style="margin:0px 0;"><?php echo $comp_add['AddressLine1'] ?></p>
                                                            <p style="margin:0px 0;"><?php echo $comp_add['City'] ?>,<?php echo $comp_add['State'] ?> <?php echo $comp_add['Zip'] ?></p>
                                                        <?php $countnumadd = $j;
                                                        $j++; 
                                                        } $countnumadd = $countnumadd+1; 
                                                    } ?>

                                                    <?php
                                                        if(!empty($CompanyPhoneNumbers)){
                                                            $i=1;
                                                            $countnum='';
                                                            foreach($CompanyPhoneNumbers as $phone_num){ ?>
                                                            <p style="margin:0px 0;"><span class="t-border">(<?php echo $phone_num['AreaCode'] ?>)</span> - <span class="t-border"><?php echo $phone_num['Number'] ?></span></p>
                                                            <?php $countnum = $i; $i++; 
                                                            } $countnum = $countnum+1; 
                                                        }
                                                        ?>
                                                </div>
                                                
                                            </div>
                                            <div class="col-md-50 right" style="float: right;width:70%;  font-size: 14px;">
												
												<table cellpadding="0" cellspacing="0" border="0" align="right">
												<tr>
													<td>
													<label>Date :</label>
													</td>
													<td>
													 <div class="slider_txt ">
                                                            <?php echo (($date != '') ? $date : ''); ?>
                                                        </div>
													</td>
													<td width="50">&nbsp;</td>	
													<td>
													 <label class="control-label" style="width: auto;" >Contact : </label>
													</td>
													<td>
													<div class="slider_txt">
                                                        <?php 
															/*  
																@Developer: Ahan
																@Method: from print-invoices.php
																@Params: recipitent_list
																@Creation Date: 12/28/2018
																@Description: fix issue related to contact person
															*/
															foreach ( $recipitent_list as $res ) {
																$selectedtextpayee = '';

																if ( !empty( $billedto ) ) {
																	if ( $res[ 'PersonID' ] == $billedto ) {
																		echo $res['PersonName'];
																	}
																}
																?>															
														<?php } ?>
                                                    </div>
													</td>
													</tr>
													<tr>
													<td> <label>Project / Job # :</label></td>
													<td> <div class="slider_txt ">
                                                            <?php 
                                                            echo $infoJobRecord[0]['JobPreset'].' - '. $infoJobRecord[0]['JobNumber']; ?>
                                                        </div></td>
													<td width="50">&nbsp;</td>	
													<td> <label>Phone :</label></td>
													<td><div class="slider_txt ">
                                                                <div id="rep_phone"><?php echo $recipitent_phone; ?></div>
                                                            </div></td>
													</tr>
												</table>

                                               <!-- added 10-07-2019 Client Info align right -->
                                                 <div class="add_info" style="text-align: right;">
                                                    <div class="client_title" style="margin:5px 0 0; color: #333333;font-size: 15px;font-weight: 700;"><strong>Client Info</strong></div>
                                                    <div style="margin:0px 0;"><?php echo $ClientsDetail[0]['FirstName'].' '.$ClientsDetail[0]['LastName'] ?></div>
                                                    <div style="margin:0px 0;"><?php echo $ClientsDetail[0]['AddressLine1'].' '.$ClientsDetail[0]['AddressLine2']  ?></div>
                                                    <div style="margin:0px 0;"><?php 
                                                            echo $ClientsDetail[0]['City'].', '.$ClientsDetail[0]['State'].' '.$ClientsDetail[0]['Zip']  ?></div>
                                                     
                                                     <?php if(!empty($ClientsDetail[0]['Number'])){?>
                                                    <div style="margin:0px 0;">TEL: <?php echo $ClientsDetail[0]['AreaCode'].'-'.$ClientsDetail[0]['Number'] ?></div>
                                                   <?php }?>
                                                    <div style="margin:0px 0;"><?php echo $ClientsDetail[0]['Email']  ?></div>
                                                    <p>&nbsp;</p>
                                                </div>
                                               <!---->
										      </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-50">
                                               <!--move Client Info top right -->
                                            </div>
                                          </div>                                                                         
                              
                                        <div class="slider_content_row tblePdf" style="float: left;width: 100%;margin-top:0px;">
                                            <table class="item_table cstm_tbl2 invoiceItemSlider" id="slider_table" style="width:100%; border-collapse: collapse; font-size: 12px;">
                                                <thead>
                                                    <tr class="modified_head_tbl">
                                                        <th style="background: rgba(0, 0, 0, 0) linear-gradient(to bottom, #b51900 0%, #a02000 100%) repeat scroll 0 0;border: 1px solid #cccccc;color: #ffffff;margin: 0;overflow: hidden;padding:3px;">Line # </th>
                                                        <th style="background: rgba(0, 0, 0, 0) linear-gradient(to bottom, #b51900 0%, #a02000 100%) repeat scroll 0 0;border: 1px solid #cccccc;color: #ffffff;margin: 0;overflow: hidden;padding:3px;">Qty </th>
                                                        <th style="background: rgba(0, 0, 0, 0) linear-gradient(to bottom, #b51900 0%, #a02000 100%) repeat scroll 0 0;border: 1px solid #cccccc;color: #ffffff;margin: 0;overflow: hidden;padding:3px;">Item </th>
                                                        <th style="background: rgba(0, 0, 0, 0) linear-gradient(to bottom, #b51900 0%, #a02000 100%) repeat scroll 0 0;border: 1px solid #cccccc;color: #ffffff;margin: 0;overflow: hidden;padding:3px;">Description </th>
														<th style="background: rgba(0, 0, 0, 0) linear-gradient(to bottom, #b51900 0%, #a02000 100%) repeat scroll 0 0;border: 1px solid #cccccc;color: #ffffff;margin: 0;overflow: hidden;padding:3px;">Price </th>
                                                        <th style="background: rgba(0, 0, 0, 0) linear-gradient(to bottom, #b51900 0%, #a02000 100%) repeat scroll 0 0;border: 1px solid #cccccc;color: #ffffff;margin: 0;overflow: hidden;padding:3px;">Per </th>
                                                        <th style="background: rgba(0, 0, 0, 0) linear-gradient(to bottom, #b51900 0%, #a02000 100%) repeat scroll 0 0;border: 1px solid #cccccc;color: #ffffff;margin: 0;overflow: hidden;padding:3px;">Amount </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
														
                                                        if(!empty($code)){
                                                            foreach ($code as $k_code => $v_code) {
                                                                ?>
                                                                <tr class="middle_row" id="itemId_<?php echo $item[$k_code]; ?>">
																   <td style="border: 1px solid #cccccc;text-align: center;padding:0px 3px;">
																	  <div class="slider_txt serial_no"><?php echo $k_code+1; ?></div>
																	  <input type="hidden" name="item[]" class="form-control" value="<?php echo $item[$k_code]; ?>" >
																   </td>
																   <td style="border: 1px solid #cccccc;text-align: center;padding:0px 3px;">
																	  <div class="slider_txt"><?php echo $qty[$k_code]; ?></div>
																   </td>
																   <td style="border: 1px solid #cccccc;text-align: left;padding:0px 3px;" class="payment_category_column"><?php echo $v_code; ?></td>
																   <td style="border: 1px solid #cccccc;text-align: left;padding:0px 3px;">
																	  <div class="slider_txt"><?php echo $description[$k_code]; ?>
																	  </div>
																   </td>
																   <td style="border: 1px solid #cccccc;text-align: left;padding:0px 3px;">
																	  <div class="slider_txt">$<?php echo $price[$k_code]; ?></div>
																   </td>
																   <td style="border: 1px solid #cccccc;text-align: left;padding:0px 3px;">
																	  <div class="slider_txt"><?php echo $per[$k_code]; ?></div>
																   </td>
																   <td style="border: 1px solid #cccccc;text-align: left;padding:0px 3px;">
																	  <div class="slider_txt"><span id="tot_amt<?php echo $item[$k_code]; ?>">$<?php echo $amount[$k_code]; ?></span></div>
																   </td>
																</tr>
                                                                <?php
                                                                #$paymentAmt += $amount[$k_code];
                                                            }

                                                        }else{
                                                        ?>
                                                            <tr class="middle_row no_result_found">
                                                                <td style="border: 1px solid #cccccc;text-align: center;padding:8px;" id="no_invoice_found" colspan="7">No Items Found!</td>
                                                            </tr>
                                                        <?php

                                                        }
                                                        $paymentAmt = $subtotal;                                   
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                            <div class=""> 
                                                <div class="slider_content_row mesgBlock" style="float: left;width: 100%;padding-top:15px;">
                                                    <div class="row">
                                                    <div class="col-md-45 bottomMegs" style="width:70%;float:left;">

                                                
                                                    <!-- removed by ahan on 10-07-2019 -->
                                                    <!-- Note option open as per client request on 05-04-2024 -->
                                                    <label style="color: #3a3a3a;font-size: 14px;font-weight: 600;text-transform: uppercase;">Note</label>
                                                    <div class="slider_txt"><?php echo ($note != '')?$note:'Thank you for your business' ?></div>
                                                 
                                                    <label style="color: #3a3a3a;font-size: 14px;font-weight: 600;text-transform: uppercase;">&nbsp;</label>
                                                    <div class="slider_txt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
                                               

                                                    </div>
                                                    <div class="col-md-55 bottomSum">
                                                        <div class="invoice_result" style="float: right;">
															<table cellpadding="0" cellspacing="0" border="0" width="100%">
																<tr>
																	<td><label style="color: #3a3a3a;font-size: 14px;font-weight: 600;text-transform: uppercase;" class="invoice_label" >Subtotal : </label></td>
																	<td align="right"> <div class=" slider_txt" style="width: auto">
                                                                        <span id="totalamount">$<?php echo number_format($paymentAmt, 2); ?> </span>
                                                                        
                                                                    </div></td>
																</tr>
																<tr>
																	<td>
																	 <label style="color: #3a3a3a;font-size: 14px;font-weight: 600;text-transform: uppercase;">Discount : </label>
																	</td>
																	<td align="right">
																	<div class=" slider_txt" style="width: auto">
                                                                        <span id="totalamount">$<?php echo number_format($discount, 2); ?> </span>
                                                                    </div>
																	</td>
																</tr>
																<tr>
																	<td>
																	 <label class="invoice_label" style="color: #3a3a3a;font-size: 14px;font-weight: 600;text-transform: uppercase;">Tax : </label>
																	</td>
																	<td align="right">
																	<div class=" slider_txt" style="width: auto">
                                                                        <span id="totalamount">$<?php echo number_format($tax, 2); ?> </span>
                                                                    </div>
																	</td>
																</tr>
																<tr>
																	<td>
																	<label style="color: #3a3a3a;font-size: 14px;font-weight: 600;text-transform: uppercase;">Amount Due : </label>
																	</td>
																	<td align="right">
																	  <div class=" slider_txt" style="width: auto">
                                                                        <?php if (!empty($paymentAmt)) { ?>
                                                                            <div class="due_amount_div">$<?php echo number_format((($paymentAmt + $tax) - $discount ), 2); ?></div>
                                                                        <?php } else { ?>
                                                                            <div class="due_amount_div">$0.00</div>
                                                                        <?php } ?>
                                                                    </div>
																	</td>
																</tr>
															</table>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>  
                        </div>
                    </div>
                </div>
            </div>
        </div>