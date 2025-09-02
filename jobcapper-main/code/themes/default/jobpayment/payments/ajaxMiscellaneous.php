<style>.ui-autocomplete {
z-index: 2150000000 !important;
}</style>
<!--
<div class="form-group col-md-20">
	<label class="control-label">Recipient:<span class="text-danger">*</span></label>
	<input type="text" class="form-control entity_name" name="recipient" id="recipient" placeholder="Select recipient" data-parsley-required data-parsley-error-message="Recipient field is required">
	<input type="hidden" class="form-control" name="entity_id" id="entity_id">
</div>-->
<!--<div class="form-group col-md-20">
	<label class="control-label">Expense Category:<span class="text-danger">*</span></label>
	<input type="text" class="form-control expense_account" name="expense_account_id" placeholder="Select expense" data-parsley-required data-parsley-error-message="Expense account field is required">
	<input type="hidden" class="form-control" name="Account_id" id="Account_id">
</div>-->




<?php /*<div class="form-group col-md-20"><label class="control-label">Miscellaneous:<span class="text-danger">*</span></label><select class="form-control" name="recipient" id="recipient">			<?php 			if(!empty($miscellaneous)){				foreach($miscellaneous as $key => $miscellaneous){					echo '<option value="'.$miscellaneous['MiscellaneousID'].'" >'.$miscellaneous['Name'].'</option>';				}			}?>			</select></div>*/?>
<SCRIPT>
var SUBCONTRACTORAUTO='';
$.widget( "custom.catcomplete", $.ui.autocomplete, {
    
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
		 
		item.category =  item.data.category;
            var li;
            if ( item.category != currentCategory ) {
                ul.append( "<li class='ui-autocomplete-category " + item.category + "'>" + item.category + "</li>" );
                currentCategory = item.category;
            }
             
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

$('.entity_name').catcomplete({
		
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('payments/entity_autocomplete');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   entity_name: request.term,
			   
			},
			 success: function( data ) {
				response( $.map( data, function( item ) {
					 //alert(item.FirstName)
				 	//var code = item.split("|");
					return {
						label: item.Name  ,
						value: item.Name ,
						data : item
					}
				}));
			}
  		});
  	},
  	autoFocus: true,	      	
  	minLength: 0,
  	select: function( event, ui ) {	
			$('.entity_id').val(ui.item.data.EntityID);		
	},
	change: function (event, ui) {
         if (ui.item === null) {              
              $('#entity_id').val('');
         }
       }
		
  }).focus(function(){
	$(this).catcomplete("search");
  });
  
  $.ajax({
  			url : '<?php echo site_url('payments/expense_autocomplete');?>',
  			dataType: "json",
			data: {
			   entity_name: '',
			   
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
