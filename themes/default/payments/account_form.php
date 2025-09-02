
	
<?php 

/* Code to make an array for "Types" having there corresponding "Categories" 
   Shakti 21- 12 - 2017 */

$All_Accounts_List_Array = array();

	if(!empty($All_Accounts))
	{
		foreach($All_Accounts as $All_Accountslist)
		{
			$All_Accounts_List_Array[$All_Accountslist['Type']][$All_Accountslist['Category']][]= $All_Accountslist;
		}
	}
	

$outside = array(); // array for Type
$inside = array();  // array for Categories

foreach($All_Accounts_List_Array as $key=>$value)
{
	$inside = array();
	if($key!='')
	{
		foreach($value as $k=>$v)
		{	
			
			$inside[$k] = $k;  // Adding Bunch of Categories in Key => Value pair
			
		}
		$outside[$key] = $inside; // Adding Categories to its associated Type
	}
	
}

/* Code End */

?>

<div class="modal fade" id="ajax_account_form" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel1" class="modal-title">Add Account</h4>
      </div>
      <div class="modal-body">
        <form name="account_data_form_edit" action="" method="post" id="account_data_form_edit" data-toggle="validator">
          <input type="hidden" name="accountID" id="accountID" >
		  <input type="hidden" name="accountPaymentID" id="accountPaymentID" value="">
          <input type="hidden" name="accountactionType" id="accountactionType" value="add" >
		  <input type="hidden" name="urlaccountid" id="urlaccountid" value="<?php echo $this->input->get('AccountID');?>" >
          <div class="row">
            <div class="form-group col-md-50">
              <div class="slider_content_row_2">
                <label>Name<span class="color-red">*</span></label>
                <div class="slider_txtfield">
                  <input type="text" class="form-control account_name" name="account_name" id="account_name"  value="">
                </div>
                <div class="help-block with-errors"></div>
              </div>
            </div>
            <div class="form-group col-md-50">
              <div class="slider_content_row_2">
                <label>Balance<span class="color-red">*</span></label>
                <div class="slider_txtfield">
                  <input type="text" name="account_balance" id="account_balance" placeholder="$" maxlength="15" class="form-control curMask account_balance" value="">
                </div>
                <div class="help-block with-errors"></div>
              </div>
            </div>
			
			<div class="form-group col-md-50">
              <div class="slider_content_row_2">
                <label>Date<span class="color-red">*</span></label>
                <div class="slider_txtfield">
                  <input type="text" name="date" id="account_create_date" placeholder="" maxlength="15" class="form-control " value="">
                </div>
                <div class="help-block with-errors"></div>
              </div>
            </div>
			
			
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="slider_content_row_2">
          <input class="single_btn redbtn" type="button" value="Delete Account" id="QuickAccountDelete" >
        </div>
        <div class="slider_content_row_2">

          <input class="double_btn redbtn" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
          <input class="double_btn greenbtn" type="button" value="Save" id="QuickAccountAddSave">
		  
        </div>
		
		
      </div>
    </div>
  </div>
</div>
<!--- Add Account Modal -->

<div class="modal fade" id="ajax_account_form_add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel2" class="modal-title">Add Account</h4>
      </div>
	  
      <form name="account_data_form" action="" method="post" class="payment_common_slide_hide" id="account_data_form" data-toggle="validator">
		  <input type="hidden" name="accountID" id="accountID" >
		  <input type="hidden" name="accountactionType" id="accountactionType" value="add" >
		  <div class="row">
      <div class="modal-body">
	  
		    <div class="slider_content_row">
		      <label>Name<span class="color-red">*</span></label>
		      <div class="slider_txtfield">
		        <input type="text" class="form-control account_name" name="account_name" id="account_name_add"  value=""/>
				<p class="red" id="jobCapperAddAccountError"></p>
		      </div>
		      <div class="help-block with-errors"></div>
		    </div>
			
			
			<div class="slider_content_row">
		      <label>Account Type<span class="color-red">*</span></label>
		      <div class="slider_txtfield">
			<select name="account_category" id="AccountTypePop" class="form-control select_dropdown paymentaccount_dropdown" ><option value="">Select Type</option>
			<?php
				
				foreach($outside as $AccountGroupkey => $AccountGroupValue){ ?>
				<optgroup label="<?php echo $AccountGroupkey ?>">
				<?php 
					foreach($AccountGroupValue as $acCat=>$accountList){ 
						$selectedtext =  "";
						
						if($acCat==$_GET['AccountType']){
							$selectedtext = "selected" ;
						}
					?>
					<option value="<?php echo $acCat;?>" data-acType="<?php echo $AccountGroupkey ?>" <?php echo $selectedtext;?> <?php echo $selectedtext;?>  ><?php echo $accountList;?></option>
				<?php } ?>
				
				</optgroup>
			<?php } ?>
			</select>
			</div>
			</div>
			
			<div class="slider_content_row">
		      <label>Date<span class="color-red">*</span></label>
		      <div class="slider_txtfield">
				<input type="text" name="date" id="accountDate_add"/>
		      </div>
		      <div class="help-block with-errors"></div>
		    </div>
		    <div class="slider_content_row">
		      <label>Balance<span class="color-red">*</span></label>
		      <div class="slider_txtfield">
		        <input type="text" name="account_balance" id="account_balance_add" placeholder="$" maxlength="15" class="form-control curMask" value="">
		      </div>
		      <div class="help-block with-errors"></div>
		    </div>


        
      </div>
      <div class="modal-footer">

		    <div class="slider_content_row">
		      	<input class="double_btn greenbtn" type="button" value="Save" id="QuickJobCapperAccountAddSave">
          		<input class="double_btn redbtn" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
		      <!-- <button class="double_btn  redbtn" type="button">Cancel</button> -->
		    </div>
      <!--   <div class="slider_content_row_2">
          <input class="single_btn redbtn" type="button" value="Delete Account" id="QuickAccountDelete" >
        </div>
        <div class="slider_content_row_2">

          <input class="double_btn redbtn" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
          <input class="double_btn greenbtn" type="button" value="Save" id="QuickAccountAddSave">
		  
        </div> -->
		
		
      </div>

		  </div>
		</form>
    </div>
  </div>
</div>
<!-- Add Account Form -->
<!--Start Transfer Payment Account Form-->
<div class="modal fade" id="ajax_tranfer_payment_form" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel1" class="modal-title">Transfer Payment</h4>
      </div>
      <div class="modal-body">
        <form name="account_data_form" action="" method="post" id="tranfer_payment_form" data-toggle="validator">
          <div class="row">
            <div class="form-group col-md-50">
              <label>Accounts<span class="color-red">*</span></label>
              <select name="trasfer_payment_account_id" id="trasfer_payment_account_id"  class="form-control ">
                <option value="">Select Account</option>
                <?php 
				  foreach($AccountOption as $rec) {
				  ?>
                <option value="<?php echo $rec['AccountID'];?>" ><?php echo $rec['Name'];?> <?php echo ($rec['Balance']=='')?'$0.00':'$'.$rec['Balance']?></option>
                <?php } ?>
              </select>
              <div class="help-block with-errors"></div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="col-md-100">
          <div class="col-md-78">
            <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
            <input class="btn greenbtn mrg_btn_top" type="button" value="Transfer Payment" id="QuickTransferPaymentAccount">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!--End Transfer Payment Account Form--> 

