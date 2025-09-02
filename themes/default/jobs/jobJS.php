<script type="text/javascript" >

jQuery(document).ready(function() {

	$('#cancel_note').click(function() {

	$('#note').val('');

	enable_save();

	});	

	$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {

		$(this).closest('.slider_content_row,.slider_content_row_2').addClass("focused");
	});	

	$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {		

		$(this).closest('.slider_content_row,.slider_content_row_2').removeClass("focused");

	});

});

function show_commission(type){

  if(type== 1){

	$('#commission_div').show();

   }else{

	$('#commission_div').hide();

   }

}

function updateCapjob(jobid){

	$.ajax({type: "POST",url:  "<?php echo site_url('jobs/updateCapjob');?>",data: {JobBaseID : jobid},ddataType: "json",success: function(resp){if(resp == 1){jQuery("#capjob_div").show();	$('#capjob_div').html('Cap job updated successfully').show();	setTimeout(function(){ jQuery("#capjob_div").hide(); }, 3000);}else{	$('#capjob_div').html('Cap job not updated').show();	setTimeout(function(){ jQuery("#capjob_div").hide(); }, 3000);}}})}
	
		

	function updatejobCapbyView(jobid){ 

		$("#cap_create_date").datepicker();

		$("#cap_create_date" ).datepicker( "option", "dateFormat", "m/d/y" );

		$("#cap_create_date").datepicker('setDate', new Date());

		jQuery("#jobid_forcap").val(jobid);

		$('#ajax_cap_date_form').modal('show');		

	}

	

function refundpayment() {

	if (confirm("Are you sure you want to refund this payment?")) {

		return true;

		}

		return false;

}

function deletePaymentByID() {

	if (confirm("Are you sure you want to delete this payment?")) {

		return true;

		}

		return false;

		}

function remove_rec(num){

	if (confirm("Are you sure you want to delete?")) {

		$("#note_"+num).remove();$('#note').val('');enable_save();

	}
		return false;
}

function remove_rec_update(num,id){

	if (confirm("Are you sure you want to delete?")) {

		$('#delete_notes'+id).val(id);

		$("#note_"+num).remove();

		$('#note').val('');

		enable_save();

		}return false;
}

function temp_save(){

	var note = $('#note').val();

	var countnum = $('#countnum').val();

	if(note == ''){

		$('#note').css('border-color','red');

		return false;

		}else{

			$('#note').css('border-color','');

			}

			var note_date = '<?php echo date('m/d/y h:i A')?>';

			var username = '<?php echo $this->session->userdata('user_name')?>';

			$('#msgNote').append('<div id="note_'+countnum+'" class="clas_colrmd PhoneNumberOuter NotesOuter text-left"><div class="col-md-80 PhoneNumber small_row_release"><div class="row"><div class="col-xs-60 col-sm-60"><input type="hidden" id="notes'+countnum+'" name="note_new['+countnum+']" value="'+note+'">'+note+'</div><div class="col-xs-38 col-sm-40 text-right">'+username+'<br/> '+note_date+'</div></div></div><div class="col-md-20 col-sm-20 col-xs-20 PhoneNumber text-right"><a id="edit_'+countnum+'" href="javascript:void(0)" onclick="edit_note('+countnum+')" class="fa fa-edit table_ico yellow_ico" data-id="NotesModel" data-toggle="modal" data-target="#myModal_Notes"></a> <a id="delphone_'+countnum+'" class="fa fa-close table_ico red_ico" href="javascript:void(0)" onclick="remove_rec('+countnum+')"></a></div></div>');

			countnum ++;

			$('#countnum').val(countnum);

			$('#note').val('');

			$('#myModal_Notes').modal('hide');

			}

function edit_note(pos) {

	var note = jQuery('#note');

	var edit_note = jQuery('#notes'+pos);

	note.val(edit_note.val());

	enable_edit(pos);

	}

function update_edit_note(pos) {

	var note = jQuery('#note');

	var edit_note = jQuery('#notes'+pos);

	note.val(edit_note.val());

	update_enable_edit(pos);

	}

function edit_temp_save(pos) {

	var note = jQuery('#note');

		if(note.val() == ''){

		$('#note').css('border-color','red');

			return false;

		}else{

			$('#note').css('border-color','');

		}	

			var note_date = '<?php echo date('m/d/y h:i A')?>';

			var username = '<?php echo $this->session->userdata('user_name')?>';

			var edit_note = jQuery('#notes'+pos);

			edit_note.parent().html('<input type="hidden" id="notes'+pos+'" name="note_new['+pos+']" value="'+note.val()+'">'+username+' '+note_date+''+note.val()+'');

			$('#note').val('');

			enable_save(pos);

	}

function update_edit_temp_save(pos) {

	var note = jQuery('#note');

	if(note.val() == ''){

		$('#note').css('border-color','red');

			return false;

		}else{

			$('#note').css('border-color','');

		}

	var edit_note = jQuery('#notes'+pos);

	var note_date = '<?php echo date('m/d/y h:i A')?>';

	var username = '<?php echo $this->session->userdata('user_name')?>';

	//edit_note.parent().html('<input type="hidden" id="notes'+pos+'" name="notes['+pos+']" value="'+note.val()+'"> '+username+' '+note_date+''+note.val()+'');

	edit_note.parent().find('.col-xs-60.col-sm-60').text(note.val());	

	$('#note').val('');

	enable_save(pos);

	}

function enable_edit(pos){

	jQuery('.notes_title').text('Edit Note');

	jQuery('#submit_note').val('Update');

	jQuery('#cancel_note').hide();

	jQuery('#submit_note').attr('onclick', "edit_temp_save('"+pos+"')");

	}

function update_enable_edit(pos){

	jQuery('.notes_title').text('Edit Note');

	jQuery('#submit_note').val('Update');

	jQuery('#cancel_note').hide();

	jQuery('#submit_note').attr('onclick', "update_edit_temp_save('"+pos+"')");

	}

function enable_save(){

	jQuery('#cancel_note').show();

	jQuery('.notes_title').text('Add Note');

	jQuery('#submit_note').val('Save');

	jQuery('#submit_note').attr('onclick', "temp_save()");

	jQuery('#myModal_Notes').modal('hide');

	}

function remove_error_msg(id){

	$('#'+id).css('border-color','');

	}

function checkuniqueJobNumber(jobnumber,jobid){ 

		var response = true;	

		$.ajax({

         		type: "POST",

         		url:  "<?php echo site_url('jobs/uniqueJobNumber');?>",

         		data: {jobnumber : jobnumber,jobid:jobid},

         		async: false,

         		dataType: "json",

         		success: function(data){

         			if(data == true){

         				$('#job').css('border-color','red');

						$( "#job" ).focus();

						$("#job_number_error").text('This Job Number address already exists in this database . please try other one.');

						alert('This Job Number address already exists in this database . please try other one.');

						$("#job_number_error").show();

						response = false;

					}

        		}

          	});

		return response ; 

}

function job_form_submit(){var job = $('#job').val();

var jobID = $('#jobID').val();

var name = $('#name').val();

var client = $('#client').val();

var contract_amt = $('#contract_amt').val();

var permit_cost = $('#permit_cost').val();

var fixed_lead_cost = $('#fixed_lead_cost').val();

var gross_lead_cost = $('#gross_lead_cost').val();

var error = false;

if(job == ''){

$('#job').css('border-color','red');

$( "#job" ).focus();

error = true;	

	 }else{

	}


	if(permit_cost == ''){

	$('#permit_cost').css('border-color','red');

	$( "#permit_cost" ).focus();error = true;

	}

	/*if(contract_amt == ''){$('#contract_amt').css('border-color','red');$( "#contract_amt" ).focus();error = true;	}if(fixed_lead_cost == ''){$('#fixed_lead_cost').css('border-color','red');$( "#fixed_lead_cost" ).focus();error = true;}if(gross_lead_cost == ''){$('#gross_lead_cost').css('border-color','red');$( "#gross_lead_cost" ).focus();error = true;	}*/

	if(error==true){

	return false;

	}else {

	return true;

	}

	}
</script>