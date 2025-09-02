<script type="text/javascript">
$(document).ready(function (){
  	$(document).on("click", ".open-AddDialog", function () {
  			$("#FirstName").val('');
            $("#LastName").val('');
            $("#EmailAddress").val('');
            $("#Modal_InsuranceCompany").hide();
    		var formtype = $(this).data('id');
     		$(".modal-body #addtype").val(formtype);
     		$("#myModalLabel").text('Add -'+formtype); 
     	if(formtype=='InsuranceAdjustor'){
     		$("#myModalLabel").text('Add - Insurance Adjustor');
     		$(".modal-body #Modal_InsuranceCompany").show();
    	}
	});
	$('#QuickAddSave').click( function() {
			var filter = /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;
			var AddPeopleType = $("#addtype").val();
			var EmailAddress = $( "#EmailAddress").val();
			var LastName = $("#LastName").val();
			var FirstName = $("#FirstName").val();
				if(AddPeopleType == 'InsuranceAdjustor'){
					var InsuranceCompany = $( "#InsuranceCompany option:selected" ).val();
				}else{
					var InsuranceCompany = '';
				}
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
      		$.ajax({          				type: "POST",
          				url:  "<?php echo site_url('Jobs/addpeople');?>",
          				data: {FirstName : FirstName,LastName : LastName,EmailAddress : EmailAddress, PeopleType : AddPeopleType,InsuranceCompany:InsuranceCompany},
          				dataType: "json",					
          				success: function(data){     
          					if(AddPeopleType == 'Client'){
          						$('#client').append($('<option>', {
		                            value: data,
		                            text: FirstName+' '+LastName, 
	                        	}));
          					}else if(AddPeopleType == 'Salesperson'){
          						$('#sales_person').append($('<option>', {
	                            	value: data,
	                            	text: FirstName+' '+LastName, 
	                        	}));
          					}else if(AddPeopleType == 'Manager'){
          						 $('#manager').append($('<option>', {
		                            value: data,
		                            text: FirstName+' '+LastName, 
	                       	 	}));
          					}else{
	          					$('#insurance').append($('<option>', {
		                            value: data,
		                            text: FirstName+' '+LastName, 
		                        }));
          					}  
          				}
          		});
			$('#myModal_1').modal('hide');
      		e.preventDefault();
		});
  });
	</script>