<div class="modal fade" id="ajax_trasfer_fund_form" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel1" class="modal-title">Transfer Fund</h4>
      </div>
      <div class="modal-body">
        <form name="trasfer_fund_data_forms" action="" method="post" id="trasfer_fund_data_forms" data-toggle="validator">
          <div class="row">
            <div class="slider_content_row">
              <label>From<span class="color-red">*</span></label>
              <div class="slider_txtfield">
                <select class="form-control" name="from_accounts" id="from_accounts" onchange="fromAccount(this.value)">
                  <option value=""></option>
                  <?php foreach($AccountOption as $option){ ?>
                  <option value="<?php echo $option['ID'];?>"><?php echo $option['Name'];?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="help-block with-errors"></div>
            </div>
            <div class="slider_content_row">
              <label>To<span class="color-red">*</span></label>
              <div class="slider_txtfield">
                <select class="form-control" name="to_account" id="to_account">
                  <option value=""></option>
                  <?php foreach($AccountOption as $option){ ?>
                  <option value="<?php echo $option['ID'];?>"><?php echo $option['Name'];?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="help-block with-errors"></div>
            </div>
            <div class="slider_content_row">
              <label>Balance<span class="color-red">*</span></label>
              <div class="slider_txtfield">
                <input type="text" name="balance_account" id="balance_account" placeholder="$" maxlength="15" class="form-control curMask" value="">
              </div>
              <div class="help-block with-errors"></div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <input class="btn btn-success mrg_btn_top redbtn" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
        <input class="btn btn-success mrg_btn_top greenbtn" type="button" value="Save" id="QuickFundTrasfer">
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
function fromAccount(val){
	$("#to_account option[value!='"+val+"']").prop('disabled',false);
	$("#to_account option[value*='"+val+"']").prop('disabled',true);
}
$(document).ready(function (){
  	$(document).on("click", ".open-AddDialogTrasferFund", function () {			
  			$("#balance_account").val('$0.00');
            $("#to_account").val(''); 
			$("#from_account").val('');  	
			
	});
	

	$('#QuickFundTrasfer').click( function() {		
			var balance_account = $("#balance_account").val();
			var to_account = $( "#to_account").val();
			var from_account = $( "#from_account").val();
			$('#balance_account').css('border-color','');
			$('#to_account').css('border-color','');
			$('#from_account').css('border-color','');
			var countError = 0;
			
			if(balance_account == ''){
				$('#balance_account').css('border-color','red');
				countError = countError+1;
			}
			if(to_account == ''){
				$('#to_account').css('border-color','red');
				countError = countError+1;
			}
			if(from_account == ''){
				$('#from_account').css('border-color','red');
				countError = countError+1;
			}
			if(countError > 0) {
				return false
			}
			
			
      		$.ajax({    type: "POST",
						data: $("#trasfer_fund_data_form").serialize(),
          				url:  jobCapperBaseUrl+"payments/fund_transfer",
          				dataType: "json",					
          				success: function(resp){
							//window.location.href = jobCapperBaseUrl+'payments/index';
							getAccountPayments();
								
						}
          		});
			  
			$('#ajax_trasfer_fund_form').modal('hide');
			hideRightSlide();
			return false;
			jQuery(document).ajaxStart(function () {	  //show ajax indicator
					ajaxindicatorstart('loading data.. please wait..');
			  }).ajaxStop(function () {	  //hide ajax indicator
					ajaxindicatorstop();
			  });
      		//e.preventDefault();
		});
  });
    
	</script>