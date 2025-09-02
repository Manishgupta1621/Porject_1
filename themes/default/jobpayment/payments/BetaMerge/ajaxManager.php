<div class="slider_content_row">
  
  <div class="slider_txtfield">
  <label>Manager:<span class="text-danger">*</span></label>
  <select class="form-control" name="recipient" id="recipient" data-parsley-required data-parsley-error-message="The Manager field is required">
    <?php 
			if(!empty($manager)){
				foreach($manager as $key => $managers){					$selected = '';					if($JobManagerID == $managers['PersonID'] ){						$selected = 'selected="selected"';					}						
					echo '<option value="'.$managers['PersonID'].'" '.$selected.'>'.$managers['ManagerName'].'</option>';
				}
			}?>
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