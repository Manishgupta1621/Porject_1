<div class="slider_content_row">
  <div class="slider_txtfield">
	<label>Payee:<span class="text-danger">*</span></label>
	<select onchange="updateDefaultCategory(this)" class="form-control" name="recipient" id="recipient_rr" data-parsley-required data-parsley-error-message="The Manager field is required">
	<optgroup label="Sales Managers">
	
			<?php 
			$entityArr = array();
		 	if(!empty($manager)){
				foreach($manager as $key => $managers){					
					$selected = '';					
					if($JobManagerID == $managers['PersonID'] ){						
						//$selected = 'selected="selected"';					
					}
					
					$entityArr[] = $managers['EntityID'];
					if($paymentRecord->EntityID == $managers['EntityID'] ){						
						$selected = 'selected="selected"';					
					}
					if($this->input->get('entityid')!=''){
						if($this->input->get('entityid')==$managers['EntityID']){
						echo '<option data-tbl="Manager" value="'.$managers['EntityID'].'" '.$selected.'>'.$managers['ManagerName'].' [Sales Manager]</option>';
						}
					
					}else{
					echo '<option data-tbl="Manager" value="'.$managers['EntityID'].'" '.$selected.'>'.$managers['ManagerName'].' [Sales Manager]</option>';
					}
					
				}
			} 
			echo '</optgroup>';
			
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
										
										
			echo '<optgroup label="Sub Contractors">';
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
			
			echo '<optgroup label="Vendors">';
				if(!empty($RecList['Vendor'])){
											foreach($RecList['Vendor'] as $vendor){	
											$selected = '';
										
										if($paymentRecord->EntityID == $vendor['EntityID'] ){						
						$selected = 'selected="selected"';					
					}	
										
										echo '<option data-tbl="Vendor" value="'.$vendor['EntityID'].'" '.$selected.'>'.$vendor['label'].'  [Vendor]</option>';
										}
										}
										echo '</optgroup>';
										
										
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
										echo '<option data-tbl="Vendor" value="'.$vendor['EntityID'].'" '.$selected.'>'.$person['label'].'  [Person]</option>';
										}
									}	
										
										}
			echo '</optgroup>';*/
			
			
			
			/*echo '<optgroup label="Client">'; 
										if(!empty($RecList['Client'])){
											foreach($RecList['Client'] as $client){	
										$selected = '';
									if($paymentRecord->EntityID == $client['EntityID'] ){
										$selected = 'selected="selected"';					
									}
										echo '<option data-tbl="Client" value="'.$client['EntityID'].'" '.$selected.'>'.$client['label'].' [Client] </option>';
										}
										}
										echo '</optgroup>';*/
			?>
	</select>
	</div>
</div>

<script>
$(document).ready(function(){
	$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {
		
		
		$(this).closest('.slider_content_row').addClass("focused");
	});
	
	$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {
		
		$(this).closest('.slider_content_row').removeClass("focused");
	});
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
$(function(){
$("input[name='expense_account_id']").val('Contract Labor');
						$('#Account_id').val('<?php echo PAYMENT_CATEGORY_DEFAULT_SUBCONTROCTOR_PAYMENT_ID;?>');
});
$('.expense_account').expenseaccount({
		
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('payments/expense_autocomplete');?>',
  			dataType: "json",
			data: {
			   entity_name: request.term,
			     paramType: '<?php echo COMPANY_ROLE_MANAGER?>',
			   
			},
			 success: function( data ) {
				if(data!=null){
					 response( $.map( data, function( item ) {
						 //alert(item.FirstName)
						//var code = item.split("|");
						return {
							label: item.Name  ,
							value: item.Name ,
							data : item
						}
					}));
				}else{
					$('ul.ui-autocomplete').empty();
					$("input[name='expense_account_id']").val('');
				}
			}
  		});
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
</script>