<?php    

include 'paymentJS.php'; 

   $pageFrom = $this->input->get('param');

   $actionUrl = site_url('jobs/addinvoice/'.$job_id);

   

  

   

?>



<div id="add_venderpage">

  <div class="container">

    <div class="container">

      <div class="col-md-100">

        <div class="panel panel-default">

			<!--<div id="" class="scrollable_tabs">

			  <ul class="rtabs rollable" role="tablist" >

				<li class="active"><a data-toggle="tab" href="#tabs-1">Payment</a></li>

				<li><a data-toggle="tab" href="#tabs-2">Split Check</a></li>

				<li><a data-toggle="tab" href="#tabs-3">Invoice</a></li>

			  </ul>

			</div>-->

			<div id="PrintJobsShow" >

<?php

//pr($infoJobRecord);

//pr($invoiceData);

?>

			<form name="addInvoice" class="commen_invoice_form" id="addInvoice" method="post" action="<?php echo  $actionUrl  ?>" data-parsley-validate>

			<!--<h3 class="title-sub-head">Payment Details</h3>-->

		  

			<div class="slider_content tab-content">

			<div id="tabs-1" class="tab-pane active">

			<input type="hidden" name="jobtype" id="main_job_id" value="<?php echo $infoJobRecord[0]['JobBaseID'];?>" />

			<input type="hidden" name="direction" value="<?php echo $this->input->post('direction');?>"/>

			<input type="hidden" name="maininvoice_id" id="maininvoice_id" value="<?php echo $maininvoice_id;?>"/>

			<input type="hidden" name="recipient_type" value="<?php echo $this->input->post('recipient_type');?>"/>

			

			<?php

			if(isset($_GET["paymentsubmittype"]) && $_GET["paymentsubmittype"]=='paybalance'){

			?>

			<input type="hidden" name="paymentsubmittype_balance" id="paymentsubmittype_balance" value="<?php echo $_GET["paymentsubmittype"];?>"/>

			<?php } ?>

				

				<div class="slider_content_row">

                

                <div class="row">

                

				<div class="col-md-65 ">

				<div class=" ">

                        <div class=" cstm_offset2">

						<label class="control-label" style="width: auto;" >Billed TO :<span class="text-danger">*</span> &nbsp;<i data-target="#myModal_Addvendor" data-toggle="modal" data-id="Vendor" class="fa fa-plus"></i></label>

                       

                        </div>

						

                        <div class="col-md-65 ">

                        <div class="slider_txt">

							<?php

							$reciArr = array();

							

							foreach($recipitent_list as $res){

							$reciArr[$res["category"]][] = $res;

							}

							// echo $ClientEntity[0]['ClientEntity'];

							//pr($infoJobRecord[0]);

							?>

							<select id='billedto' name='billedto' class='form-control  select_dropdown parsley-error' data-parsley-error-message="" data-parsley-required="true" >

							  <option value=''>Select Payee</option>

							  <?php 

							  

							  $contractlaourcogs = array('');

							  foreach($reciArr as $ckey=>$recipitent_list){

							  if($ckey=='Micellaneous' or $ckey==''){

							  continue;

							  }

							  sort($recipitent_list);

							  if($ckey!=''){

							  echo '<optgroup label="'.$ckey.'">';

							  }

							  foreach($recipitent_list as $res){

							  $selectedtextpayee = '';

							  

							  if(isset($action) && $action=='add'){

							 

								if($res['EntityID']==$infoJobRecord[0]['ClientEntity']){ 

								 $selectedtextpayee =  "selected" ;

								}

							  }elseif($res['EntityID']==$invoiceData[0]['EntityID']){ 

								 $selectedtextpayee =  "selected" ;

								}

							  ?>

							  <option class="misc_data <?php echo $res["TableName"];?>data" data-tbl="<?php echo $res["TableName"];?>" value='<?php echo $res['Name'].'~'.$res['EntityType'].','.$res['EntityID'] ?>' <?php echo $selectedtextpayee;?>><?php echo $res['Name']; ?> [<?php echo $res["TableName"];?>]</option>

							  <?php  } ?>

							  <?php  } ?>

							  

							</select>

						  </div>

						</div>

					</div>

				</div>

				

				<div class="col-md-35">

                	

                    <div class="row">

                    

                    <div class="col-md-27 cstm_offset2">

                    

                    <label>Date<span class="text-danger">*</span></label>

                    

                    </div>

                    

                    <div class="col-md-73 datepicker_field">

                    <?php //pr($paymentData);

					//echo $paymentData[0]['Date'];

					if(isset($invoiceData[0]['Date']) && $invoiceData[0]['Date']!=''){

					?>

					<input type="hidden" name="save_payment_type" id="save_payment_type" value="edit" />

					<input type="hidden" name="invoice_id" id="invoice_id" value="<?php echo $invoice_id;?>" />

					<?php } ?>

					

                    <div class="slider_txt ">

						<input type="text" class="form-control datepicker_field_input" name="payment_date" id="payment_date_add"  value="<?php echo (isset($invoiceData[0]['Date']) && $invoiceData[0]['Date']!='')?mdate($this->config->item('dateFormatString'),strtotime($invoiceData[0]['Date'])):$this->input->get('payment_date');?>">

					</div>

                    </div>

                    </div>

				

                </div>

				</div>

                

				

				<div class="row">

					<div class="col-md-15 cstm_offset2">

					<label>Email: <span class="text-danger">*</span></label></div>

					<div class="col-md-85 cstm_offset2">

						<div class="slider_txt ">

						<input type="text" class="form-control" name="email" id="email"  value="<?php echo (isset($invoiceData[0]['Email']) && $invoiceData[0]['Email']!='')?$invoiceData[0]['Email']:$infoJobRecord[0]['ClientEmail']; ?>">

					</div>

					</div>

				</div>

				

				

				<div class="row">

					<div class="col-md-15 cstm_offset2">

					<label>CC: </div>

					<div class="col-md-85 cstm_offset2">

						<div class="slider_txt ">

						<input type="text" class="form-control" name="ccmail" id="ccmail"  value="">

					</div>

					</div>

				</div>

				

				<div class="row"> &nbsp; </div>

					

				<div class="slider_content_row">

				<?php //pr($infoJobRecord);?>

				

				<div class="modal fade" id="myModal_Browse_Jobs" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>		

				<table class="cstm_tbl2" id="slider_table">

				<thead>

				<tr class="modified_head_tbl">

				<th>Action </th><th>Job </th><th>Code </th><th>Desc </th>

				<th>Qty </th>

				<th>Per </th>

				<th>Amount </th>

				

				</tr>

				</thead>

				<tbody>

				<?php

				

				//pr($invoiceData[0]["EntityID"]);	

				$tri  = 1;

				if(!empty($invoiceData)){

				foreach($invoiceData as $Paydata){

				//pr($Paydata);

				?>

				<tr class="middle_row">

				<td class="firstcolwidth"> 

				<?php 

				/* if($this->input->get('param')!=ROLE_CLIENT){

				?><a href="javascript:void(0)" id="open_modal_popup" class="open_modal_popup colorblack" onclick="getJobs(this,'<?php echo $Paydata["ID"];?>','invoice')" tabindex="-1" >Browse</a><?php } */ ?>

				

				<a href="javascript:void(0)" class="open_modal_popup colorblack" onclick="invoiceremovethisrow(this);calulateInvoiceAmount(this)">Remove</a>

			

				<a class="table_ico fa fa-search green_ico" href="<?php echo site_url('view-job/'.$Paydata['JobBaseID']);?>" ></a>   </td>

				<td> <?php

				if(isset($Paydata['JobNumber']) && $Paydata['JobNumber']!=''){

				echo $Paydata['JobPreset'].'-'.$Paydata['JobNumber'].' '.$Paydata['JobClientName'];

				}else{

				echo 'No Job';

				}

				?></td>

				<td class="payment_category_column">  <div class="slider_txt">

				<input type="text" name="code[]" id="code<?php echo $Paydata['JobBaseID'];?>" value="<?php echo $Paydata['Code'];?>" class="form-control"></div><!--AO9834-->

			  </td>

			  

			  <td>

				<div class="slider_txt">

				<input type="text" name="description[]" id="description<?php echo $Paydata['JobBaseID'];?>" class="form-control" rows="" value="<?php echo $Paydata["Desc"];?>" ></div> </td>

				<td><div class="slider_txt"><input class="form-control quantity " data-parsley-type="number" type="text" name="qty[]" id="qty<?php echo $Paydata['JobBaseID'];?>" class="form-control" value="<?php echo $Paydata["Qty"];?>" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)" data-parsley-required="true" ></div></td>

				<td><div class="slider_txt"><input type="text" name="per[]" id="per<?php echo $Paydata['JobBaseID'];?>" class="curMask per_amount amount_text form-control" value="<?php echo (isset($Paydata["Per"]) && $Paydata["Per"]!='')?'$'.$Paydata["Per"]:'$0.00';?>" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)" data-parsley-required="true" ></div></td>

				<td><div class="slider_txt"><input type="text" name="amount[][<?php echo $Paydata['JobBaseID'];?>]" id="amount<?php echo $Paydata['JobBaseID'];?>" class="curMask totalamountinvoice amount_text form-control" value="<?php echo (isset($Paydata["Amount"]) && $Paydata["Amount"]!='')?'$'.$Paydata["Amount"]:'$0.00';?>" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)" data-parsley-required="true" ></div>

				<input name="addamount[][<?php echo $Paydata['JobBaseID'];?>]" value="<?php echo $Paydata["InvoiceID"];?>" type="hidden"  />

				</td>

				

				</tr>

				

				<?php

				

				$paymentAmt += $Paydata["Amount"];

				

				} 

				}else{

				

				////single record

				?>

				<tr class="middle_row">

				<td class="firstcolwidth">

				<a class="table_ico fa fa-search green_ico" href="<?php echo site_url('view-job/'.$infoJobRecord[0]['JobBaseID']);?>" tabindex="-1" ></a>  

				<a href="javascript:void(0)" class="open_modal_popup colorblack" onclick="invoiceremovethisrow(this)">Remove</a>

				</td>

				<td> <?php 

				

				if(isset($infoJobRecord[0]['JobPreset']) && $infoJobRecord[0]['JobPreset']!=''){

				echo $infoJobRecord[0]['JobPreset'].'-'.$infoJobRecord[0]['JobNumber'].' '.$infoJobRecord[0]['ClientName'];

				}else{

				echo 'No Job';

				}

				

				?></td>

				

				<td class="payment_category_column">  <div class="slider_txt">

				<input type="text" name="code[]" id="code<?php echo $infoJobRecord[0]['JobBaseID'];?>" class="form-control"></div><!--AO9834-->



			  </td>

			  <td >

			  <div class="slider_txt">

				<input type="text" name="description[]" id="description<?php echo $infoJobRecord[0]['JobBaseID'];?>" class="form-control" rows="2" ></div> </td>

				<td><div class="slider_txt"><input class="form-control" type="text" data-parsley-type="number" name="qty[]" id="qty<?php echo $infoJobRecord[0]['JobBaseID'];?>" class="form-control quantity" value="1" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)" data-parsley-required="true" ></div></td>

				<td><div class="slider_txt"><input type="text" name="per[]" id="per<?php echo $infoJobRecord[0]['JobBaseID'];?>" class="curMask per_amount amount_text form-control" value="$0.00" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)" data-parsley-required="true" ></div></td>

				<td><div class="slider_txt"><input type="text" name="amount[][<?php echo $infoJobRecord[0]['JobBaseID'];?>]" id="amount<?php echo $infoJobRecord[0]['JobBaseID'];?>" class="curMask totalamountinvoice amount_text form-control"  value="$0.00" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)" data-parsley-required="true" ></div></td>

				

				</tr>

				

				<?php

				$paymentAmt = 0.00;

				}

				?>

				</tbody>

				</table>

				</div>

				

				<div class="slider_content_row" > 

				<div class="col-md-30">

				<?php 

				

				if($this->input->get('param')!=ROLE_CLIENT){

				?>

				<a href="javascript:void(0)" onclick="addjob_invoiceslider('<?php echo $infoJobRecord[0]["JobBaseID"];?>','<?php echo $infoJobRecord[0]["JobPreset"].' '.$infoJobRecord[0]["JobNumber"].' '.$infoJobRecord[0]["ClientName"]; ?>','','new')" tabindex="-1" ><i class=" colorgreen fa fa-sort-desc droparrow" aria-hidden="true"></i> <span class="colorblack"  >Add Line Item</span></a>&nbsp;  

				<?php } ?> </div> 

				

				<div class="col-md-35">Job Subtotal : <span id="jobamount" >$<?php echo number_format($paymentAmt,2); ?></span></div> 

				<div class="col-md-35">Subtotal : <span id="totalamount">$<?php echo number_format($paymentAmt,2); ?> </span> </div>

				</div>

				

				<!--addjobrow()-->

				<div class=""> 

				

						<div class="slider_content_row">

                        <div class="row">

                        <div class="col-md-45">

                        <label>Note</label>

                        <div class="slider_txt">

							<textarea class="form-control" name="note" id="note" rows="5"><?php echo $invoiceData[0]['Note'] ?></textarea>

						  </div>

                        </div>

                        

                        <div class="col-md-55">

						

							<div class="slider_content_row" > 

							<div class="col-md-40">

							<label class="invoice_label" >Tax : </label></div>

							<div class="col-md-60 ">

							<div class=" slider_txt">

							<input type="text" class="curMask  amount_text form-control" name="tax" id="tax"  value="<?php echo $invoiceData[0]['Tax']!=''?'$'.$invoiceData[0]['Tax']:'$0.00'; ?>" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)" >

							</div>

							</div>

							</div>

						

							<div class="slider_content_row" >

							<div class="col-md-40">

							<label>Discount : </label></div>

							

							<div class="col-md-60 ">

							<div class=" slider_txt">

							<input type="text" class="curMask  amount_text form-control" name="discount" id="discount"  value="<?php echo $invoiceData[0]['Discount']!=''?'$'.$invoiceData[0]['Discount']:'$0.00'; ?>" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)">

							</div>

							</div>

							</div>

						

							<div class="slider_content_row" > 

							<div class="col-md-40" > 

							<label>Previous Paid : </label></div>

							<div class="col-md-60 ">

							<div class=" slider_txt">

							<input type="text" class="curMask amount_text form-control" name="previous_paid" id="previous_paid"  value="<?php echo $invoiceData[0]['Previous_Paid']!=''?'$'.$invoiceData[0]['Previous_Paid']:'$0.00'; ?>" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)" />

							</div>

							</div>

							</div>

						

							<div class="slider_content_row" > 

							<div class="col-md-40" > 

							<label>Amount Due : </label></div>

							<div class="col-md-60 ">

							<div class=" slider_txt">

							<?php if(!empty($invoiceData)){ ?>
							<div class="due_amount_div">$<?php echo number_format($paymentAmt - ($invoiceData[0]['Tax']+$invoiceData[0]['Discount']+$invoiceData[0]['Previous_Paid']),2); ?></div>
							<?php }else{ ?>
							<div class="due_amount_div">$0.00</div>
							<?php } ?>

							</div>

							</div>

							</div>

                        </div>

                        </div>

						</div>

                        

						<div class="slider_content_row job_role_slide">

						<input type="hidden" name="paramvalue" id="paramvalue" value="<?php echo $_GET["param"];?>">

						

						<button class="double_btn greenbtn" type="submit">Save & Close</button>

						<button class="single_btn greenbtn" type="submit">Save & Add</button>

						

						<!--<div class="slider_content_row print_check" align="right">  </div>-->

						<a href="javascript:void(0)" onclick="pdf_option_invoice('print')" class="btn blackbtn top-margin desktop_only" id="PrintExpensesJobs" title="Print Check">Print</a>

						<input type="hidden" name="print_action" id="print_action" value=""  />

						<input type="hidden" name="method" id="method" value="<?php echo $method;?>"  />

						<input type="hidden" name="invoiceNum" id="invoiceNum" value="<?php echo $invoiceData[0]['InvoiceNumber']!=''?$invoiceData[0]['InvoiceNumber']:''; ?>"  />

						<button class="double_btn redbtn" type="button">Cancel</button> 

						

						</div>

						

						<div class="slider_content_row job_role_slide">

							<?php if(!empty($invoiceData)){ ?>

						<div class="col-md-50">

						<button class=" redbtn invoice_delete" type="button">Delete</button>

						</div>
						<?php } ?>

						

						<div class="col-md-50">

						<button class=" redbtn invoice_reminder" type="button">Send Reminder</button> 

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

</div>