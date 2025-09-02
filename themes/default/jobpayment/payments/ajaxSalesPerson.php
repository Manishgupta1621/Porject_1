<div class="slider_content_row">
  <label>Salesperson<span class="text-danger">*</span></label>
  <div class="slider_txtfield">
  <select class="form-control" name="recipient" id="recipient">
    <?php 
			if(!empty($salesperson)){
				foreach($salesperson as $key => $saleperson){					$selected = '';					if($JobSalesPersonId == $saleperson['PersonID'] ){						$selected = 'selected="selected"';					}	

				if($this->input->get('entityid')!=''){
				
					if($this->input->get('entityid')==$saleperson['EntityID']){
					echo '<option value="'.$saleperson['EntityID'].'" '.$selected.'>'.$saleperson['SalePersonName'].'</option>';
					}
					
					}else{
					echo '<option value="'.$saleperson['PersonID'].'" '.$selected.'>'.$saleperson['SalePersonName'].'</option>';
					}
					
				}
			}?>
  </select>
  </div>
</div>
<script>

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
			   paramType: '<?php echo COMPANY_ROLE_SALEPERSON?>',
			   
			},
			 success: function( data ) {
				if(data!=null){
					SUBCONTRACTORAUTO=data; 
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
			$('#Account_id').val(ui.item.data.EntityID);		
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
