<script type="text/javascript">
$(document).ready(function (){
  		$(document).on("click", ".open-AddSales", function () {
		
			$("#FirstName").val('');
            $("#LastName").val('');
            $("#EmailAddress").val('');
			var formtype = $(this).data('id');
     		$("#myModal_AddSalesRep .modal-body #addtype").val(formtype);
     	 
	});
	$('#QuickAddSales').click( function() {
			var filter = /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;
			var AddPeopleType = $("#addtype").val();
			var EmailAddress = $( "#EmailAddress").val();
			var LastName = $("#LastName").val();
			var FirstName = $("#FirstName").val();
			if(FirstName == ''){
				$('#FirstName').css('border-color','red');
				return false;
			}else{
				$('#FirstName').css('border-color','');
			}
			if(LastName == ''){
				$('#LastName').css('border-color','red');
				return false;
			}else{
				$('#LastName').css('border-color','');
			}
			if (EmailAddress!='' && !filter.test(EmailAddress)) {
		       $('#EmailAddress').css('border-color','red');
		       $( "#EmailAddress" ).focus();
		       return false;
      		}else{
      			$('#EmailAddress').css('border-color','');
      		}
      		$.ajax({    
						type: "POST",
          				url:  "<?php echo site_url('jobs/addpeople');?>",
          				data: {FirstName : FirstName,LastName : LastName,EmailAddress : EmailAddress, PeopleType : AddPeopleType},
          				dataType: "json",					
          				success: function(data){ 
							if(AddPeopleType == 'Salesperson'){
          						$('#sales_person_popup').append($('<option>', {
	                            	value: data,
	                            	text: FirstName+' '+LastName, 
	                        	}));
								$('#recipient').val(data);
								$('#sales_person').val(FirstName+' '+LastName);
          					} 
          				}
          		});
			$('#myModal_AddSalesRep').modal('hide');
      		
		});
  });
	</script>