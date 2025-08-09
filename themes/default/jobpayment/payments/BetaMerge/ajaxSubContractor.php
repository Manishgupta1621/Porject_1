<div class="slider_content_row">

<div class="slider_txtfield">
<label class="control-label">Subcontractor:<span class="text-danger">*</span></label>
<select class="form-control" name="recipient" id="recipient" data-parsley-required data-parsley-error-message="The SubContractor field is required">

			<?php 
			if(!empty($subcontractor)){
				foreach($subcontractor as $key => $subcontractors){
					echo '<option value="'.$subcontractors['PersonID'].'" >'.$subcontractors['SubcontractorName'].'</option>';
				}
			}?>
</select>
</div>
</div>
<!--<div class="slider_content_row">
<a id="row_modal_1" href="#" class="greenbtn full_btn" data-id="Salesperson" data-toggle="modal" data-target="#myModal_AddSubContractor">Add</a>
	</div>-->



<!--
<div class="form-group col-md-20">
			<label class="control-label">Expense Category:<span class="text-danger">*</span></label>
			<input type="text" class="form-control expense_account" name="expense_account_id" placeholder="Select expense" data-parsley-required data-parsley-error-message="Expense account field is required">
			<input type="hidden" class="form-control" name="Account_id" id="Account_id">
		</div>-->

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
			/*if (EmailAddress==''){
				$("form#addpayment input#EmailAddress").css('border-color','red');
				return false;
			}else{
				$("form#addpayment input#EmailAddress").css('border-color','');
			}*/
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
          				data: {FirstName:FirstName,LastName : LastName,EmailAddress:EmailAddress,Address1:Address1,Address2:Address2,PeopleType :PeopleType},											
          				dataType: "json",					
          				success: function(data){ 
							console.log(data);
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
