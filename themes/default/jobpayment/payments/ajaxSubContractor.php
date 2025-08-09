<div class="slider_content_row">
	<div class="row">
	<div class="col-md-30 cstm_offset2">
		<label class="control-label">Payee:<span class="text-danger">*</span> &nbsp;<i class="fa fa-plus"data-id="Salesperson" data-toggle="modal" data-target="#myModal_AddSubContractor"></i></label>
		</div>
		<div class="col-md-70">
		<div class="slider_txtfield">
		<select class="form-control" name="recipient" id="recipient_rr" data-parsley-required data-parsley-error-message="The SubContractor field is required">
		<optgroup label="Sub Contractors">
		<?php 
		$entityArr = array();
			if(!empty($subcontractor)){
				foreach($subcontractor as $key => $subcontractors){
				$selected = '';
					$entityArr[] = $subcontractors['EntityID'];
				
					if($paymentRecord->EntityID == $subcontractors['EntityID'] ){
											$selected = 'selected="selected"';					
										}
					echo '<option value="'.$subcontractors['EntityID'].'" '.$selected.' >'.$subcontractors['SubcontractorName'].' [Subcontractor]</option>';
					
					
					
				}
			}
			echo '</optgroup>';
			
			if(!empty($RecList['Vendor'])){
			echo '<optgroup label="Vendors">';
				
				
											foreach($RecList['Vendor'] as $vendor){	
											$selected = '';
										
										if($paymentData[0]['EntityID']==$vendor["EntityID"]){
											$selected = 'selected="selected"';
										}	
										if($paymentRecord->EntityID==$vendor["EntityID"]){
											$selected = 'selected="selected"';
										}
										echo '<option data-tbl="Vendor" value="'.$vendor['EntityID'].'" '.$selected.'>'.$vendor['label'].'  [Vendor]</option>';
										}
										
										echo '</optgroup>';
										}
										
										
			if(!empty($dataClientRecords)){
				echo '<optgroup label="Clients">';
				
											foreach($dataClientRecords as $key => $clients){	
											
										$selected = '';
										if($paymentRecord->EntityID == $clients['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										
										echo '<option data-tbl="Client" value="'.$clients['EntityID'].'" '.$selected.'>'.$clients['ClientName'].'  [Client]</option>';
										}
										
										echo '</optgroup>';
										}
										
				if(!empty($salesperson)){
					echo '<optgroup label="Sales Reps">';
				
											foreach($salesperson as $key => $salespersons){	
											
										$selected = '';
										if($paymentRecord->EntityID == $salespersons['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										
										echo '<option data-tbl="Salesrep" value="'.$salespersons['EntityID'].'" '.$selected.'>'.$salespersons['SalePersonName'].'  [Sales Rep]</option>';
										}
										
										echo '</optgroup>';
										}
										
				if(!empty($manager)){
					echo '<optgroup label="Sales Managers">';
				
											foreach($manager as $key => $managers){	
											
										$selected = '';
										if($paymentRecord->EntityID == $managers['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										
										echo '<option data-tbl="SalesManager" value="'.$managers['EntityID'].'" '.$selected.'>'.$managers['ManagerName'].'  [Sales Manager]</option>';
										}
										
										echo '</optgroup>';	
										}
										
				if(!empty($insuranceAdjustors)){
					echo '<optgroup label="Insurance Adjusters">';
				
										foreach($insuranceAdjustors as $key => $insuranceAdjustor){	
											
										$selected = '';
										if($paymentRecord->EntityID == $insuranceAdjustor['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										
										echo '<option data-tbl="InsuranceAdjuster" value="'.$insuranceAdjustor['EntityID'].'" '.$selected.'>'.$insuranceAdjustor['InsuranceAdjusterName'].'  [Insurance Adj]</option>';
										}
										
										echo '</optgroup>';
										}
										
				if(!empty($owner)){		
				
				echo '<optgroup label="Owners">';
				
										foreach($owner as $key => $owners){	
											
										$selected = '';
										if($paymentRecord->EntityID == $owners['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										
										echo '<option data-tbl="Owner" value="'.$owners['EntityID'].'" '.$selected.'>'.$owners['OwnerName'].'  [Owner]</option>';
										}
										
										echo '</optgroup>';
										}	

				if(!empty($generalManager)){
					echo '<optgroup label="General Managers">';
				
											foreach($generalManager as $key => $generalManagers){	
											
										$selected = '';
										if($paymentRecord->EntityID == $generalManagers['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										
										echo '<option data-tbl="GeneralManager" value="'.$generalManagers['EntityID'].'" '.$selected.'>'.$generalManagers['ManagerName'].'  [Gen Manager]</option>';
										}
										
										echo '</optgroup>';	
										}

				if(!empty($accountant)){
					echo '<optgroup label="Accountants">';
				
											foreach($accountant as $key => $accountants){	
											
										$selected = '';
										if($paymentRecord->EntityID == $accountants['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										
										echo '<option data-tbl="Accountant" value="'.$accountants['EntityID'].'" '.$selected.'>'.$accountants['AccountantName'].'  [Accountant]</option>';
										}
										
										echo '</optgroup>';
										}	

				if(!empty($viewonly)){
					echo '<optgroup label="View Only">';
				
											foreach($viewonly as $key => $viewonlys){	
											
										$selected = '';
										if($paymentRecord->EntityID == $viewonlys['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										
										echo '<option data-tbl="ViewOnly" value="'.$viewonlys['EntityID'].'" '.$selected.'>'.$viewonlys['ViewOnlyName'].'  [View Only]</option>';
										}
										
										echo '</optgroup>';
										}										
			/*echo '<optgroup label="Person">';
				if(!empty($RecList['Person'])){
				
											foreach($RecList['Person'] as $person){	
											$selected = '';		
										if(!in_array($person['EntityID'],$entityArr)) {
										if($paymentRecord->EntityID == $person['EntityID'] ){
											$selected = 'selected="selected"';					
										}	
										
										echo '<option data-tbl="Person" value="'.$person['EntityID'].'" '.$selected.'>'.$person['label'].'  [Person]</option>';
										}
										}
										}
										echo '</optgroup>';*/
			
										/*echo '<optgroup label="Client">';
										if(!empty($RecList['Client'])){
											foreach($RecList['Client'] as $client){	
											$selected = '';
										
										if($this->input->get('entityid')==$client["EntityID"]){
											$selected = 'selected="selected"';
										}	
										
										if($paymentRecord->EntityID==$client["EntityID"]){
											$selected = 'selected="selected"';
										}
										echo '<option data-tbl="Client" value="'.$client['EntityID'].'" '.$selected.'>'.$client['label'].' [Client]</option>';
										}
										}
										echo '</optgroup>';*/
			?>
		</select>
	</div>
</div>
</div>
</div>

<!-- Add Labor/SubContractor -->
<div class="modal fade" id="myModal_AddSubContractor" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel" class="modal-title">Add Labor/Subscontractor</h4>
      </div>
       <?php include(SITE_DOCUMENT_THEME_PATH.'/jobs/quick_add_person.php');?>
      <div class="modal-footer">
        <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
        <input class="btn greenbtn mrg_btn_top" type="button" value="Save" id="QuickAddSubContractor">
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
var SUBCONTRACTORAUTO=0;
$(document).ready(function (){
  		$(document).on("click", ".open-AddSales", function () {
			$("#PeopleType").val('');
			$("#Person-Commission-Option").hide();
			$("#FirstName").val('');
			$("#LastName").val('');
			$("#EmailAddress").val('');
			$("#PeopleType").val('SubContractor');
			
     	 
	});
	$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {
		
		
		$(this).closest('.slider_content_row').addClass("focused");
	});
	
	$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {
		
		$(this).closest('.slider_content_row').removeClass("focused");
	});
	
$(function(){
	$("input[name='expense_account_id']").val('Contract Labor');
	$('#Account_id').val('<?php echo PAYMENT_CATEGORY_DEFAULT_SUBCONTROCTOR_PAYMENT_ID;?>');
});
	$('#QuickAddSubContractor').click( function() {
			var formId=$(this).parents('form').attr('id');			
			var filter = /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;
			var AddPeopleType = 'SubContractor';
			$("form#"+formId+" input#PeopleType").val(AddPeopleType)
			var EmailAddress = $("form#"+formId+" input#EmailAddress").val();
			var LastName = $("form#"+formId+" input#LastName").val();
			var FirstName = $("form#"+formId+" input#FirstName").val();
			var Address1= $("form#"+formId+" input#Address1").val();
			var Address2= $("form#"+formId+" input#Address2").val();
			var City= $("form#"+formId+" input#City").val();
			var PeopleType= $("form#"+formId+" input#PeopleType").val();
		    
			if(FirstName == ''){
				$("form#"+formId+" input#FirstName").css('border-color','red');
				return false;
			}else{
				$("form#"+formId+" input#FirstName").css('border-color','');
			}
			if(LastName == ''){
				$("form#"+formId+" input#LastName").css('border-color','red');
				return false;
			}else{
				$("form#"+formId+" input#LastName").css('border-color','');
			}
			
			if (EmailAddress!='' && !filter.test(EmailAddress)) {
			   $("form#"+formId+" input#EmailAddress").css('border-color','red');
			   $("form#"+formId+" input#EmailAddress").next().text('Please enter valid email');
			   $("form#"+formId+" input#EmailAddress").next().css('color','red');
		       $( "#EmailAddress" ).focus();
		       return false;
      		}else{
      			$("form#"+formId+" input#EmailAddress").css('border-color','');
				$("form#"+formId+" input#EmailAddress").next().text('');
      		}
      		$.ajax({    
						type: "POST",
          				url:  "<?php echo site_url('jobs/addpeople');?>",
          				data: {FirstName:FirstName,LastName : LastName,EmailAddress:EmailAddress,Address1:Address1,Address2:Address2,PeopleType :PeopleType,VendorRoleID:2},
						//data: $("#form-quick-add-person").serialize(),						
          				dataType: "json",					
          				success: function(data){ 
								$('#recipient').append($('<option>', {
	                            	value: data,
	                            	text: FirstName+' '+LastName, 
	                        	}))
								$('#recipient').val(data);
          				}
          		});
			$('#myModal_AddSubContractor').modal('hide');
      		
		});
		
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

$.ajax({
  			url : '<?php echo site_url('payments/expense_autocomplete');?>',
  			dataType: "json",
			data: {
			   entity_name: '',
			     paramType: '<?php echo COMPANY_ROLE_SUBCONTRACTOR?>',
			},
			 success: function( data ) {
				if(data!=null){
					SUBCONTRACTORAUTO=data; 
				}
			}
  		});
		    
$('.expense_account').expenseaccount({
		
		source: function( request, response ) {
			console.log(request.term);
        var matcher = new RegExp( $.ui.autocomplete.escapeRegex( request.term ), "i" );
        response( $.grep( SUBCONTRACTORAUTO, function( value ) {
			console.log(value);
          value = value.label || value.value || value;
          return matcher.test( value );
        }) );
      },
  	autoFocus: true,	      	
  	minLength: 0,
  	select: function( event, ui ) {	
			$('#Account_id').val(ui.item.EntityID);			
	},
	change: function (event, ui) {

         if (ui.item === null) {              
              $('#Account_id').val('');
         }
       }
		
  }).focus(function(){            
     $(this).expenseaccount("search");
  });
  
  
  });
	</script>
