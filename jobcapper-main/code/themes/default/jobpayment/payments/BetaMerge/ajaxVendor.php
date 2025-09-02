<?php include 'quickadd.php'?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>
<script type="text/javascript">
$(function(){        
$(".phone_number").mask("(999)-999-9999");        
});
$(document).ready(function(){
	$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {
		
		
		$(this).closest('.slider_content_row').addClass("focused");
	});
	
	$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {
		
		$(this).closest('.slider_content_row').removeClass("focused");
	});
});


</script>

<div class="slider_content_row">
	<div class="slider_txtfield">
		<label class="control-label">Vendor:<span class="text-danger">*</span> &nbsp;<i class="fa fa-plus"></i></label>
		<select class="form-control" name="recipient" id="recipient" data-parsley-required data-parsley-error-message="The Vendor field is required">
			
			<?php 
				if(!empty($vendor)){
					
					foreach($vendor as $key => $vendors){
						echo '<option value="'.$vendors['VendorID'].'" >'.ucfirst($vendors['Name']).'</option>';
					}
				}?>
        </select>
    </div>
</div>
   <!--<div class="slider_content_row">
      
      <?php 

		//if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>
      <a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('Vendor')" class="full_btn greenbtn" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add</a>
      <?php //}else{ ?>
      <a id="row_modal_1" href="#" class="full_btn greenbtn" data-id="Vendor" data-toggle="modal" data-target="#myModal_Addvendor">Add</a>
      <?php //} ?>
    </div>-->
  
<!--<div class="form-group col-md-20">
			<label class="control-label">Expense Category:<span class="text-danger">*</span></label>
			
			<!--<input type="text" class="form-control expense_account" name="expense_account_id" placeholder="Select expense" data-parsley-required data-parsley-error-message="Expense account field is required">			
			<input type="hidden" class="form-control" name="Account_id" id="Account_id">
			
			 <select name="Account_id" class="form-control">
                   <option value="">Select</option>
                   <?php //foreach($expense_cat as $expense_key=>$expenseval){  ?>
                   <option value="<?php //echo $expenseval['EntityID'] ?>"><?php //echo $expenseval['Name'] ?></option>
                   
                   <?php //} ?>
                  </select>
			
		</div>--> 
<!-- Add Vendor -->
<div class="modal fade" id="myModal_Addvendor" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel" class="modal-title">Add-Vendor</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="form-group col-md-50">
            <label>Vendor Name <span class="color-red">*</span> </label>
            <input type="text" class="form-control" id="VendorName" placeholder="Vendor Name" >
            <div class="help-block with-errors error" id="vendor_name_error" ></div>
          </div>
          <div class="form-group col-md-50">
            <label>Nick Name <span class="color-red">*</span> </label>
            <input type="text" class="form-control" id="NickName" placeholder="Nick Name" >
            <div class="help-block with-errors error" id="nick_name_error" ></div>
          </div>
          <div class="form-group col-md-50">
            <label>Email Address</label>
            <input type="type" class="form-control" id="EmailAddress" placeholder="Email Address" >
            <div class="help-block with-errors"></div>
          </div>
          <div class="form-group col-md-50">
            <label>Address Line 1 </label>
            <input type="text" class="form-control" id="Address1" placeholder="Address Line 1" >
            <div class="help-block with-errors"></div>
          </div>
          <div class="form-group col-md-50">
            <label>Address Line 2 </label>
            <input type="text" class="form-control" id="Address2" Name="Address2" placeholder="Address Line 2" >
            <div class="help-block with-errors"></div>
          </div>
          <div class="form-group col-md-50">
            <label>City </label>
            <input type="text" class="form-control" id="City" name="City" placeholder="City" >
            <div class="help-block with-errors"></div>
          </div>
          <div class="form-group col-md-50">
            <label>State </label>
            <select name="VendorState" id="VendorState" class="form-control">
              <?php foreach($States as $state) { ?>
              <option value="<?php echo $state['state_code'];?>"<?php if(@$_POST['VendorState'] == $state['state_code']){ echo 'selected';} ?>><?php echo $state['state_code'];?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group col-md-50">
            <label>Zip </label>
            <input type="text" class="form-control" id="Zip" placeholder="Zip Code" >
          </div>
          <div class="form-group col-md-50">
            <label>Phone Number </label>
            <input type="text" class="form-control phone_number" id="vendor_phone_number" placeholder="Phone Number" >
          </div>
          <?php /*<div class="form-group">
              <label>Vendor Role</label>
              <select class="form-control" name="VendorRole" id="VendorRole" >
                <?php foreach($Vendorrole as $record) {   ?>
                <option value="<?php echo $record['ID'];?>"><?php echo $record['Name'];?></option>
                <?php } ?>
              </select>
              <div class="help-block with-errors"></div>
            </div>*/?>
          <input type="hidden" id="VendorRole" name="VendorRole" value="1">
        </div>
        <input type="hidden" id="addtype" name="addtype" value="">
      </div>
      <div class="modal-footer">
        <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
        <input class="btn greenbtn mrg_btn_top" type="button" value="Save" id="QuickAddVendor">
      </div>
    </div>
  </div>
</div>
<!-- ends Add Vendor Form --> 
<!-- Free User Add Limit -->
<div class="modal fade" id="myModal_Add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> </div>
<script>

  function checkuniquename(name,vendorid){
		var response = true;	
		$.ajax({
         		type: "POST",
         		url:  "<?php echo site_url('vendor/uniquename');?>",
         		data: {name : name,vendorid:vendorid},
         		async: false,
         		dataType: "json",					
         		success: function(data){
         			if(data == true){
						$("#vendor_name_error").text('The Vendor Name is already exists.');
						response = false;
					}
        		}
          	});
		return response ; 
}

$(function(){
$("input[name='expense_account_id']").val('Materials and Supplies');
$('#Account_id').val('<?php echo PAYMENT_CATEGORY_DEFAULT_MATERIALS_PAYMENT_ID;?>');
});
/*
$.widget( "custom.expenseaccount", $.ui.autocomplete, {
    
     _create: function() {
        this._super();
        this.widget().menu( "option", "items", "> :not(.ui-autocomplete-category)" );
    },

     _resizeMenu: function() {
        // this.menu.element.outerWidth(470).outerHeight(300);
     },
     
     _renderMenu: function( ul, items ) {
    
         var that = this,
        currentCategory = "";
    
         $.each( items, function( index, item ) {
		 
		//item.category =  item.data.category;
            var li;
           // if ( item.category != currentCategory ) {
               // ul.append( "<li class='ui-autocomplete-category " + item.category + "'>" + item.category + "</li>" );
            //    currentCategory = item.category;
           // }
             
            li = that._renderItemData( ul, item );
             
            if ( item.category ) {
                li.attr( "aria-label", item.category + " : " + item.label );
            }
        });
    },
     
     _renderItem: function( ul, item ) {
		return $( "<li>" )
		.addClass(item.category)
		.attr( "data-value", item.value )
		.append( $( "<a>" ).text( item.label ) )
		.appendTo( ul );
	}
});
var SUBCONTRACTORAUTO='';
$.ajax({
  			url : '<?php echo site_url('payments/expense_autocomplete');?>',
  			dataType: "json",
			data: {
			   entity_name: '',
			   paramType: '<?php echo ROLE_VENDOR?>',
			   
			},
			 success: function( data ) {
				if(data!=null){
					SUBCONTRACTORAUTO=data;
					console.log(SUBCONTRACTORAUTO);
				}
			}
  		});
$('.expense_account').expenseaccount({
		
		source: function( request, response ) {
        var matcher = new RegExp( $.ui.autocomplete.escapeRegex( request.term ), "i" );
        response( $.grep( SUBCONTRACTORAUTO, function( value ) {
			
          value = value.label || value.value || value;
          return matcher.test( value );
        }) );
      },
  	autoFocus: true,	      	
  	minLength: 0,
  	select: function( event, ui ) {	
			console.log(ui);
			$('#Account_id').val(ui.item.EntityID);		
	},
	change: function (event, ui) {

         if (ui.item === null) {              
              $('#Account_id').val('');
         }
       }
		
  }).focus(function(){            
     $(this).expenseaccount("search");
  });*/
  
  
</script> 
