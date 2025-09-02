<?php include 'paymentJS.php';

$pageFrom = $this->input->get('param');
$actionUrl = site_url('add-payment/'.$job_id);
if(isset($pageFrom) && $pageFrom!="") {
	if($pageFrom==ROLE_CLIENT) { ?>
<script type="text/javascript">	
		$(function() {	
		validateDirection('Received');
		});	
		</script>
<?php
		$_POST['direction'] = 'Received';
		$_POST['recipient_type'] = $pageFrom;
	}else {	
		$_POST['direction'] = 'Paid';
		$_POST['recipient_type'] = $pageFrom;
	}
	$actionUrl = site_url('add-payment/'.$job_id.'?param='.$pageFrom);
	?>
<script type="text/javascript">	
$(function() {
getEmpType(<?php echo $_POST['recipient_type'];?>);
});	
</script>
<?php }else {	
	if(isset($_POST['recipient_type']) && $_POST['recipient_type']!="") { ?>
<script type="text/javascript">
			$(function() {
			getEmpType(<?php echo $_POST['recipient_type'];?>);
			});	
		</script>
<?php 	}else { ?>
<script type="text/javascript">		
				$(function() {
				getEmpType(1);
				});
			</script>
<?php   }  } ?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script type="text/javascript">
	 $(function(){
			$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
			$(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: ' $'});
			$("#statustxt").val('');
		});
	</script>

<div id="add_venderpage">
  <div class="maintopbg paymentbg1">
    <div class="zspacer mobile"></div>
    <div class="ztitlesep bgblue col-md-31">
      <h2><?php echo $title; ?></h2>
    </div>
    <div class="clear invis"></div>
  </div>
  <div class="table-responsive">
    <div class="col-md-100 col-md-offset-0  col-sm-offset-2">
      <div class="panel panel-default">
        <div class="panel-body">
          <p>* Indicates field is required</p>
          <form name="addpayment" id="addpayment" method="post" action="<?php echo  $actionUrl  ?>">
            <div class="row">
              <div class="col-md-100">
                <input type="hidden" name="jobtype" value="<?php echo $job_id;?>">
                <input type="hidden" name="direction" value="<?php echo $this->input->post('direction');?>">
                <input type="hidden" name="recipient_type" value="<?php echo $this->input->post('recipient_type');?>">
                <div class="top-margin clearfix">
                  <label class="col-md-20 col-md-offset-10">Client Name:<span class="text-danger">*</span></label>
                  <div class=" col-md-40"><?php echo getClientJobID($job_id);?></div>
                </div>
                <div class="top-margin clearfix">
                  <label class="col-md-20 col-md-offset-10">Date:<span class="text-danger">*</span></label>
                  <div class=" col-md-40">
                    <input type="text" class="form-control" name="payment_date" id="payment_date_add"  value="<?php echo $this->input->get('job_date');?>">
                    <?php echo form_error('payment_date','<p class="error">','</p>');?></div>
                </div>
                <div class="top-margin clearfix">
                  <label class="col-md-20 col-md-offset-10">Amount:<span class="text-danger">*</span></label>
                  <div class=" col-md-40">
                    <input type="text" name="amount" id="amount"  maxlength="15" class="form-control curMask" value="<?php if($this->input->post('amount')) { echo $this->input->post('amount');}elseif(isset($DefaultSalePersonDrawAmount)){										echo '$'.$DefaultSalePersonDrawAmount;									} else { echo ' $0.00'; }  ?>">
                    <?php echo form_error('amount','<p class="error">','</p>');?></div>
                  <div class=" col-md-20"> </div>
                </div>
                <div class="top-margin clearfix">
                  <label class="col-md-20 col-md-offset-10">Return Amount:<span class="text-danger">*</span></label>
                  <div class=" col-md-40">
                    <input type="checkbox" name="return_amount" >
                  </div>
                </div>
                <?php include 'payment_type.php';?>
                <div id="People_div"> </div>
                <div class="top-margin clearfix">
                  <label class="col-md-20 col-md-offset-10">Note :</label>
                  <div class=" col-md-40">
                    <textarea class="form-control" name="note" id="note"><?php echo @$_POST['note'] ?></textarea>
                  </div>
                </div>
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-lg-78 text-center col-sm-offset-3">
                <button class="btn btn-action" type="submit">Add Payment</button>
                <button class="btn btn-action" type="button" onclick="window.location.href='<?php echo base_url();?>view-job/<?php echo $job_id;?>'">Cancel</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <div class="container text-center"> </div>
</div>
<script>

	function getEmpType(empid){
  			$.ajax({
		type: "POST",
		url:  "<?php echo site_url('jobpayment/getRecipient/');?>/"+empid,
		data: {job_base_id : '<?php echo $job_id;?>'},
		//dataType: "json",
		success: function(resp){
		$('#People_div').html(resp);	
		}
	    });

  }

	</script>