<!---- Quick Add ------>

<div class="modal-dialog">
  <div class="modal-content">
    <div class="modal-header">
      <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
      <h4 id="myModalLabel" class="modal-title">Edit Task</h4>
    </div>
    <div class="modal-body">
      <form role="form" data-toggle="validator">
        <div class="row">
          <div class="form-group">
            <label>Task Name <span class="color-red">*</span></label>
            <input type="text" class="form-control" id="task_name" name="task_name" placeholder="Task Name" >
            <div class="help-block with-errors"></div>
          </div>
          <div class="form-group">
            <label>Task Desription<span class="color-red">*</span></label>
            <textarea class="form-control" name="task_description" id="task_description" placeholder="Task Description"  ></textarea>
            <div class="help-block with-errors"></div>
          </div>
          <div class="form-group">
            <label>Start Date<span class="color-red">*</span></label>
            <input type="text" class="form-control datepicker" id="edit_task_start_date"  name="task_start_date" placeholder="Task Start Date" >
            <div class="help-block with-errors"></div>
          </div>
          <div class="form-group">
            <label>Due Date<span class="color-red">*</span></label>
            <input type="text" class="form-control" id="edit_task_due_date" name="task_due_date" placeholder="Task Due Date" >
            <div class="help-block with-errors"></div>
          </div>
          <div class="form-group">
            <label>Assign to</label>
            <input type="text" class="form-control" id="assign_user" name="assign_user" placeholder="Assing to" >
            <input type="hidden" name="assign_to" id="assign_to">
            <?php /*<select class="form-control" name="assign_to" id="assign_to" >



                        <?php foreach($AssigneList as $record) { ?>



							<option value="<?php echo $record['ID'];?>" ><?php echo $record['Username'];?></option>



						<?php } ?>











                     </select>*/?>
            <div class="help-block with-errors"></div>
          </div>
          <div class="form-group">
            <label>Comment<span class="color-red">*</span></label>
            <textarea class="form-control" name="task_comment" id="task_comment" placeholder="Comments"  ></textarea>
            <div class="help-block with-errors"></div>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <input class="btn btn-success mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
      <input class="btn btn-success mrg_btn_top" type="button" value="Save" id="QuickAddSave">
    </div>
  </div>
</div>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-1.10.2.js"></script> 
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css">
<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css" >
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script> 
<script type="text/javascript">







$(document).ready(function (){



	



	$('#assign_user').autocomplete({



		source: function( request, response ) {



  		$.ajax({



  			url : '<?php echo site_url('dashboard/get_assignee_list');?>',



  			dataType: "json",



  			method: 'post',



			data: {



			   assign_user: request.term,



			},



			 success: function( data ) {



				 response( $.map( data, function( item ) {



					 //alert(item.Username);



							return {



						label: item.Username  ,



						value: item.Username ,



						data : item



					}



				}));



			}



  		});



  	},



  	autoFocus: true, 



  	minLength: 0,



  	select: function( event, ui ) {	



			$('#assign_to').val(ui.item.data.ID);	



	}		      	



  });



  	$(document).on("click", ".open-AddDialog", function () {



  			$("#task_name").val('');



            $("#task_description").val('');



            $("#assign_user").val('');



			$("#assign_to").val('');



			$("#task_start_date").val('');



			$("#task_due_date").val('');



			$("#task_comment").val('');



           



	});



	



	$(function() {	



//	$("#task_start_date").datepicker( startDate: date );



		$( "#edit_task_start_date" ).datepicker( {



				minDate: 0,



				dateFormat : "dd/mm/y"



        } );



		$( "#edit_task_due_date" ).datepicker( {



				minDate: 0,



				dateFormat : "dd/mm/y"



        } );



		



	//	$( "#task_due_date" ).datepicker( "option", "dateFormat", "dd/mm/y" );



	});



	$('#QuickAddSave').click( function() {



			



			var task_name = $("#task_name").val();



			var task_description = $( "#task_description").val();



			var task_start_date = $("#task_start_date").val();



			var task_due_date = $( "#task_due_date").val();



			var task_comment = $( "#task_comment").val();



			var assign_to = $("#assign_to").val();



		



			if(task_name == ''){



				$('#task_name').css('border-color','red');



				return false;



			}else{



				$('#task_name').css('border-color','');



			}



			if(task_start_date == ''){



				$('#task_start_date').css('border-color','red');



				return false;



			}else{



				$('#task_start_date').css('border-color','');



			}



			if(task_due_date == ''){



				$('#task_due_date').css('border-color','red');



				return false;



			}else{



				$('#task_due_date').css('border-color','');



			}



			if(task_description == ''){



				$('#task_description').css('border-color','red');



				return false;



			}else{



				$('#task_description').css('border-color','');



			}



			



			if (assign_to=='') {



		       $('#assign_user').css('border-color','red');



		       $( "#assign_to" ).focus();



		       return false;



      		}else{



      			$('#assign_user').css('border-color','');



      		}



			



      		$.ajax({    type: "POST",



          				url:  "<?php echo site_url('dashboard/savetask');?>",



          				data: {task_name : task_name,task_description : task_description,assign_to : assign_to,task_start_date : task_start_date,task_due_date : task_due_date,task_comment : task_comment},



          				dataType: "json",					



          				success: function(resp){



					



								var trHTML = '';



								$.each(resp, function (i, item) {



									trHTML += '<tr><td>' + item.AssignToName + '</td><td>' + item.DueDate + '</td><td>' + item.Name + '</td><td>' + item.Description + '</td><td><a href="">Write Comment</a></td><</tr>';



								});



								$('#viewtasklist').html(trHTML);



				



						}



          		});



			  



			$('#myModal_1').modal('hide');



			jQuery(document).ajaxStart(function () {	  //show ajax indicator



					ajaxindicatorstart('loading data.. please wait..');



			  }).ajaxStop(function () {	  //hide ajax indicator



					ajaxindicatorstop();



			  });



      		//e.preventDefault();



		});



  });



  



 function ajaxindicatorstart(text){



		if(jQuery('body').find('#resultLoading').attr('id') != 'resultLoading'){



		jQuery('body').append('<div id="resultLoading" style="display:none"><div><img src="<?php echo SITE_THEME;?>default/assets/img/ajax-loader.gif"><div>'+text+'</div></div><div class="bg"></div></div>');		}



		jQuery('#resultLoading').css({



			'width':'100%',



			'height':'100%',



			'position':'fixed',



			'z-index':'10000000',



			'top':'0',



			'left':'0',



			'right':'0',			'bottom':'0',



			'margin':'auto'



		});



		jQuery('#resultLoading .bg').css({			'background':'#000000',



			'opacity':'0.7',



			'width':'100%',



			'height':'100%',



			'position':'absolute',



			'top':'0'



		});		



		jQuery('#resultLoading>div:first').css({



			'width': '250px',



			'height':'75px',



			'text-align': 'center',



			'position': 'fixed',



			'top':'0',



			'left':'0',



			'right':'0',



			'bottom':'0',



			'margin':'auto',



			'font-size':'16px',



			'z-index':'10',



			'color':'#ffffff'



		});



	    jQuery('#resultLoading .bg').height('100%');



        jQuery('#resultLoading').fadeIn(300);



	    jQuery('body').css('cursor', 'wait');



	}



	function ajaxindicatorstop(){



	    jQuery('#resultLoading .bg').height('100%');



        jQuery('#resultLoading').fadeOut(300);



	    jQuery('body').css('cursor', 'default');



	}



	



	function edit_task_section(task_id){



				$.ajax({



					type: "POST",



					url:  "<?php echo site_url('dashboard/edit_task');?>",



					data: {user_id : user_id,role_id:role_id,category_id:category_id},	



					success: function(resp){



						$('#myModal_1').html(resp).modal();	



						



					}	



			});







}



 



	</script>