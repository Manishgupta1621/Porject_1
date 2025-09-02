<?php 

//pr($JobRecord);die;

$pageFrom = $this->input->get('param');

$actionUrl = site_url('jobpayment/add/'.$job_id);

if(isset($pageFrom) && $pageFrom!="") {

	if($pageFrom==ROLE_CLIENT) { ?>



<?php

		$_POST['direction'] = 'Received';

		$_POST['recipient_type'] = $pageFrom;

	}else {	

		$_POST['direction'] = 'Paid';

		$_POST['recipient_type'] = $pageFrom;

	}

	$actionUrl = site_url('jobpayment/add/'.$job_id.'?param='.$pageFrom);

	 } ?>









<?php  





?>



           

			<!--<div id="" class="scrollable_tabs">

			  <ul class="rtabs rollable" role="tablist" >

				<li class="active"><a data-toggle="tab" href="#tabs-1">Payment</a></li>

				<li><a data-toggle="tab" href="#tabs-2">Split Check</a></li>

				<li><a data-toggle="tab" href="#tabs-3">Invoice</a></li>

			  </ul>

			</div>-->

			

		

			

          <form style=" float: left;

    padding: 20px;

    width: 100%;" name="addpayment" id="addpayment_balance" style="display:none" method="post" action="<?php echo  $actionUrl  ?>" data-parsley-validate>

            <!--<h3 class="title-sub-head">Payment Details</h3>-->

			<div class="top-margin">

				<input type="hidden" name="actionType" id="actionType" value="add">

				<input type="hidden" name="jobtype" value="<?php echo $job_id;?>" />

				<input type="hidden" name="direction" value="<?php echo $this->input->post('direction');?>"/>

				<input type="hidden" name="recipient_type" value="<?php echo $this->input->post('recipient_type');?>"/>

				<div class="slider_content_row print_check" align="right">

 <a href="javascript:void(0)" class="btn blackbtn top-margin desktop_only" id="PrintExpenses1" title="Print Check"><i class="fa fa-print"></i> &nbsp;Print Check</a>

  </div>		

				<?php 

				if($this->input->get('entityid')!=''){

				?>

				<div class="due_balance"><h4>Balance Due : $<?php echo number_format($dueBalanceAmount,2);?></h4></div>

				<?php } ?>

				<div class="slider_content_row">

				<div class="slider_content_row slider_content_row_50">

					<label>amount<span class="text-danger">*</span></label>

					<div class="slider_txtfield">

						<input type="text" name="amount" id="amount"  maxlength="15" class="form-control curMask" value="<?php if($this->input->post('amount')) { echo $this->input->post('amount');}elseif(isset($DefaultSalePersonDrawAmount)){ echo '$'.$DefaultSalePersonDrawAmount;} else { echo ' $0.00'; }  ?>"/>

					</div>

					<?php 

					echo '<input type="checkbox" id="check_refund" name="check_refund" value="1"> &nbsp; <span class="redtext">Refund Payment</span>';

					?>

					<input type="hidden" id="exiting_balance" name="exiting_balance" value="<?php echo $DefaultSalePersonDrawAmount;?>">

				</div>

				<div class="slider_content_row slider_content_row_50 right">

					<label>Date<span class="text-danger">*</span></label>

					<div class="slider_txtfield">

						<input type="text" class="form-control payment_date_add" name="payment_date" id="payment_date_add"  value="<?php echo $this->input->get('payment_date');?>">

					</div>

				</div>

				</div>

				<?php 

				$tabtype = 'payment';

				include 'payment_type_balance.php';?>

				

				<?php

				if($this->input->get('entity')!='' && $this->input->get('entityid')!=''){?>

				<div id="People_div" style="clear:both;"> </div>

				<?php }else{

				?>

				<div class="slider_content_row">

				  <label>Recipient<span class="text-danger">*</span></label>

				  <div class="slider_txtfield">

				

				  <select id="recipient_balance" name="recipient_balance" class="form-control">

					<?php 

					foreach($recipient_list as $paylist){

					?>

					<option value="<?php echo $paylist["EntityID"]; ?>"><?php echo $paylist["Name"]; ?></option>

					

					<?php } ?>

					</select>

				  </div>

				</div>

				<?php } ?>

				

				

				<div class="slider_content_row" id="makeDepositClientPayment"> 

					<a class="single_btn greenbtn">Make Deposit</a>

				</div>

				<div class="slider_content_row">

				  

				  <div class="slider_txtfield">

					<label>Note</label>

					<textarea class="form-control" name="note" id="note"><?php echo @$_POST['note'] ?></textarea>

				  </div>

				</div>

				<div class="slider_content_row">

					<input type="hidden" name="paramvalue" id="paramvalue" value="<?php echo $_GET["param"];?>">

					<button class="double_btn greenbtn" id="QuickPaymentAddSave1" type="button">Save Payment</button>

					<button class="double_btn redbtn" type="button">Cancel</button>

				</div>

				<div class="slider_content_row">

					<button class="single_btn greenbtn" type="submit">Save and Add another Payment</button>

				</div>

				</div>



			

  <div id="myModal_allchecknum_Option" class="modal fade " role="dialog">

  <div class="modal-dialog modal-lg">

    <!-- Modal content-->

    <div class="modal-content ">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal">&times;</button>

        <h4 class="modal-title">All CheckNum </h4>

      </div>

      <div class="modal-body">

	  <p id="mail_success_msg" class="success_jc_msg"></p>

        <p>

		

		<div class="col-md-100 col-md-offset-0" id="">

	 

	  

	  <?php 

		//pr($splitpaymentlist);

		if($splitCheckNumAllList){

		foreach($splitCheckNumAllList as $splitdataArr){

		$amounttot = '';

		if($splitdataArr){

		foreach($splitdataArr as $splitdata){

		$amounttot +=$splitdata["Amount"];

		}

		}

		

		?> 

	<table width="100%" cellspacing="0" cellpadding="0" id="laborpayment" class="common_table tbl-accordion-nested">

      <thead class="modified_head ">

        <tr>

          <th class="col-md-20">Date</th>

          <th class="col-md-20">Check <?php echo $splitdataArr[0]["CheckNum"];?></th>

         

          <th >Notes</th>

          <th ><?php echo ($amounttot!='')?'$'.number_format($amounttot,2):'Amount';?> </th>

          <th >Option</th>

        </tr>

	  

		</thead>

     

		<?php  //<th class="col-md-30">Paid to </th>

		//pr($splitpaymentlist);

		if($splitdataArr){

		echo '<tbody>';

		foreach($splitdataArr as $splitdata){

		 /* <td class="col-md-30"><?php echo $splitdata["Ename"]  ;?></td> */

		?>

		

		<tr>

		  <td class="col-md-20"><?php echo date('m/d/Y',strtotime($splitdata["Date"]));?></td>

          <td class="col-md-20"><?php echo $splitdata["CheckNum"];?> </td>

         

          <td ><?php echo $splitdata["Note"];?></td>

          <td >$<?php echo $splitdata["Amount"];?></td>

		  <td style="width:18%"><a onclick="editClientPayment('<?php echo site_url();?>jobpayment/edit/<?php echo $splitdata["PaymentID"];?>?from=viewjob&param=<?php echo $_GET['param'];?>','Client','jobViewClientPayment','<?php echo $splitdata["PaymentID"];?>',this)" href="javascript:void(0);" title="Edit payment" class="editAction"><span class="fa fa-edit table_ico yellow_ico"></span></a>

		  <a onclick="deleteSlidePayment(this,'<?php echo site_url();?>jobpayment/delete_spilit_payment/<?php echo $splitdata["PaymentID"];?>?from=viewjob&param=<?php echo $_GET['param'];?>')" class="deleteAction" title="Delete payment" href="javascript:void(0);"><span class="fa fa-close table_ico red_ico"></span></a>

		  <a onclick="deleteSlidePayment(this,'<?php echo site_url();?>jobpayment/delete_spilit_payment/<?php echo $splitdata["PaymentID"];?>?from=viewjob&param=<?php echo $_GET['param'];?>&paymentalso=yes')" class="deleteAction" title="Delete payment" href="javascript:void(0);"><span class="fa fa-close table_ico red_ico"></span></a>

		  </td>

		</tr>

		<?php } 

		echo '</tbody>';

		}else{

		echo '<thead><tr><th colspan="6">No Record(s) found</th></tr></thead>';

		}?>

	   </table>

	  <?php } }?>



	</div>



      </div>

      <div class="modal-footer">

        <button type="button" class="btn redbtn" data-dismiss="modal">Close</button>

      </div>

    </div>



  </div>

</div>

 </form>

    <div id="PrintExpensesShow1" class="modal fade " role="dialog">

<div class="modal-dialog modal-sm">

    <!-- Modal content-->

    <div class="modal-content ">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal">&times;</button>

        <h4 class="modal-title">Print Pay Balance</h4>

      </div>

      <div class="modal-body">

	  <p id="mail_success_msg" class="success_jc_msg"></p>

        <p>

		<select name="pdf_option1" id="jobCapperPrintOption" class="form-control" onchange="pdf_option1(this.value)">

		    <option value="" selected="selected">Select Option</option>

			<option value="viewpaybalance">Print</option>

			<option value="email">Email </option>

		</select></p>

		

		<p id="OptionEmail" style="display:none;"><input type="text" name="user_email_address" id="user_email_address" value="" class="form-control" placeholder="Email Address"></p>

		<p id="OptionEmailSend" style="display:none;">

		<a href="javascript:void(0)" name="SendEmail" id="SendEmail" onclick="sendPDF();" class="btn greenbtn btn-action btn-mngnno jobbtn">Send Email</a></p>

      </div>

      <div class="modal-footer">

        <button type="button" class="btn redbtn" data-dismiss="modal">Close</button>

      </div>

    </div>



  </div></div>    



