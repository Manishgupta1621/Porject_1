<script language="JavaScript">
	function generateCC(){
		var cc_number = new Array(16);
		var cc_len = 16;
		var start = 0;
		var rand_number = Math.random();
		switch(document.DoDirectPaymentForm.creditCardType.value)
        {
			case "Visa":
				cc_number[start++] = 4;
				break;
			case "Discover":
				cc_number[start++] = 6;
				cc_number[start++] = 0;
				cc_number[start++] = 1;
				cc_number[start++] = 1;
				break;
			case "MasterCard":
				cc_number[start++] = 5;
				cc_number[start++] = Math.floor(Math.random() * 5) + 1;
				break;
			case "Amex":
				cc_number[start++] = 3;
				cc_number[start++] = Math.round(Math.random()) ? 7 : 4 ;
				cc_len = 15;
				break;
        }
        for (var i = start; i < (cc_len - 1); i++) {
			cc_number[i] = Math.floor(Math.random() * 10);
        }

		var sum = 0;
		for (var j = 0; j < (cc_len - 1); j++) {
			var digit = cc_number[j];
			if ((j & 1) == (cc_len & 1)) digit *= 2;
			if (digit > 9) digit -= 9;
			sum += digit;
		}
		var check_digit = new Array(0, 9, 8, 7, 6, 5, 4, 3, 2, 1);
		cc_number[cc_len - 1] = check_digit[sum % 10];
		document.DoDirectPaymentForm.creditCardNumber.value = "";
		for (var k = 0; k < cc_len; k++) {
			document.DoDirectPaymentForm.creditCardNumber.value += cc_number[k];
		}
	}
</script>

<div id="add_clientpage">
  <div class="table-responsive">
    <div class="allpage_padd">
      <div class="col-md-100 col-md-offset-0 col-sm-offset-0 signup_area">
        <div class="panel">
          <div class="panel-body">
            <ul class="top_steps">
              <li class="done"><a href="#"><span class="number">1</span>
                <div class="step_name"><span>Step one</span>Signup</div>
                </a></li>
              <li class="done"><a href="#"> <span class="number">2</span>
                <div class="step_name"><span>Step two</span>Verify</div>
                </a></li>
              <li class="done"><a href="#"> <span class="number">3</span>
                <div class="step_name"><span>Step three</span>Account Info</div>
                </a></li>
              <li class="done"><a href="#"><span class="number">4</span>
                <div class="step_name"><span>Step four</span>Plan</div>
                </a></li>
              <li class="active"><a href="#"><span class="number">5</span>
                <div class="step_name"><span>Step five</span>Payment</div>
                </a></li>
              <li><a href="#"> <span class="number">6</span>
                <div class="step_name"><span>Step six</span>Live</div>
                </a></li>
            </ul>
            <h3 class="main_title">Billing Address</h3>
            <div class="confirm_code_box">
              <form name="DoDirectPaymentForm" id="DoDirectPaymentForm" method="post" action="" class="half_label">
                <input type="hidden" name="amount" value="<?php echo $planInfo['Price'];?>">
                <input type="hidden" name="planID" value="<?php echo $planInfo['ID'];?>">
                <div class="row">
                  <div class="col-md-100">
                    <div class="col-md-100">
                      <?php if(isset($PaypalResponce)){
					  //pr($PaypalResponce);
					 if($PaypalResponce['ACK']=='Success'){						 
						 echo "Congratulation . You have successfully done the payment . ";
					 }else {
						echo urldecode($PaypalResponce['L_LONGMESSAGE0']);
					 }
				  }
				  
				  ?>
                      <div class="top-margin clearfix">
                        <label class="col-md-35" class="text-right">
                        <div class="col-md-100">
                        Plan Name: <span class="text-danger">*</span></div>
                        </label>
                        <div class="col-md-65 padding-12">   <div class="col-md-100">    <?php echo $planInfo['Name'];?> </div></div>
                      </div>
                      <div class="top-margin clearfix">
                        <label class="col-md-35" class="text-right"><div class="col-md-100">
                        Credit Card Number: <span class="text-danger">*</span></div>
                        </label>
                        <div class="col-md-65">
                        <div class="col-md-100">
                          <input type="text" name="creditCardNumber" id="creditCardNumber" maxlength = "100" class="form-control" value="4012888888881881">
                        </div>     </div>
                      </div>
                      <div class="top-margin clearfix">
                        <label class="col-md-35" class="text-right"><div class="col-md-100">
                        Credit Type: <span class="text-danger">*</span></div>
                        </label>
                        <div class="col-md-65">
                        
                          <div class="col-md-100">
                          <select name="creditCardType" onChange="javascript:generateCC(); return false;" class="form-control">
                            <option value="Visa" selected="selected">Visa</option>
                            <option value="MasterCard">MasterCard</option>
                            <option value="Discover">Discover</option>
                            <option value="Amex">American Express</option>
                          </select>
                        </div></div>
                      </div>
                      <div class="top-margin clearfix">
                        <label class="col-md-35" class="text-right"><div class="col-md-100">
                        Expiry Date: <span class="text-danger">*</span></div>
                        </label>
                        <div class="col-md-65">
                          <div class="col-md-30 res_space">
                            <select name="expiry_month" class="form-control">
                              <?php for($i = 1;$i<=12;$i++) { ?>
                              <option value="<?php echo sprintf("%02d", $i);?>"><?php echo sprintf("%02d", $i);?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="col-md-50 res_space">
                            <select name="expiry_year" class="form-control">
                              <?php for($i = 2015;$i<=2025;$i++) { ?>
                              <option value="<?php echo $i;?>" <?php if($i=='2021'){echo 'selected="selected"';} ?>><?php echo $i;?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="col-md-20 res_space">
                            <input type="text" name="cvv" id="cvv" maxlength = "5" class="form-control" value="123">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-100 text-center padding-left-right">
                    <button class="btn arrow_btn" type="submit" onclick="return checkvalid();">Next </button>
                    <!-- <button class="btn btn-action smallbtn marleft blackbtn backScreen" type="button" cla>Cancel</button>--> 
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
