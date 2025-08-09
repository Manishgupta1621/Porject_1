<script type="text/javascript" >jQuery(document).ready(function() {
$('#cancel_note').click(function() {
$('#note').val('');
enable_save();});});function show_commission(type){//alert(type);
  if(type== 1){$('#commission_div').show();}else{$('#commission_div').hide();}}function updateCapjob(jobid){$.ajax({type: "POST",url:  "<?php echo site_url('jobs/updateCapjob');?>",data: {JobBaseID : jobid},ddataType: "json",success: function(resp){if(resp == 1){jQuery("#capjob_div").show();	$('#capjob_div').html('Cap job updated successfully').show();	setTimeout(function(){ jQuery("#capjob_div").hide(); }, 3000);}else{	$('#capjob_div').html('Cap job not updated').show();	setTimeout(function(){ jQuery("#capjob_div").hide(); }, 3000);}}})}
function updatejobCapbyView(jobid){
$.ajax({
type: "POST",
url:  "<?php echo site_url('jobs/updateCapjobView');?>",
data: {JobBaseID : jobid},
ddataType: "json",
success: function(resp){
if(resp == 1){
//jQuery("#capjob_div").show();
	window.location.reload();
}else{
	$('#capjob_div').html('Cap job not updated').show();
	setTimeout(function(){ jQuery("#capjob_div").hide(); }, 3000);
}
}
})
}function refundpayment() {	if (confirm("Are you sure you want to refund this payment?")) {		return true;		}		return false;}function deletePaymentByID() {	if (confirm("Are you sure you want to delete this payment?")) {		return true;		}		return false;		}function remove_rec(num){	if (confirm("Are you sure you want to delete?")) {		$("#note_"+num).remove();$('#note').val('');enable_save();	}		return false;}function remove_rec_update(num,id){	if (confirm("Are you sure you want to delete?")) {		$('#delete_notes'+id).val(id);		$("#note_"+num).remove();		$('#note').val('');		enable_save();		}return false;}function temp_save(){	var note = $('#note').val();	var countnum = $('#countnum').val();	if(note == ''){		$('#note').css('border-color','red');		return false;		}else{			$('#note').css('border-color','');			}			var note_date = '<?php echo date('m/d/y')?>';			$('#msgNote').append('<div id="note_'+countnum+'" class="clas_colrmd col-md-100"><div class=" col-md-50 "><input type="hidden" id="notes'+countnum+'" name="note_new['+countnum+']" value="'+note+'">'+note+'</div><div class=" col-md-30 ">'+note_date+'</div><div class=" col-md-20"><a id="edit_'+countnum+'" href="javascript:void(0)" onclick="edit_note('+countnum+')" class="btn btn-info btn-xs">Edit</a> <a id="delphone_'+countnum+'" class="btn btn-danger btn-xs" href="javascript:void(0)" onclick="remove_rec('+countnum+')">Delete</a></div></div>');countnum ++;$('#countnum').val(countnum);$('#note').val('');			}function edit_note(pos) {	var note = jQuery('#note');	var edit_note = jQuery('#notes'+pos);	note.val(edit_note.val());	enable_edit(pos);	}function update_edit_note(pos) {	var note = jQuery('#note');	var edit_note = jQuery('#notes'+pos);	note.val(edit_note.val());	update_enable_edit(pos);	}function edit_temp_save(pos) {	var note = jQuery('#note');	var edit_note = jQuery('#notes'+pos);	edit_note.parent().html('<input type="hidden" id="notes'+pos+'" name="note_new['+pos+']" value="'+note.val()+'">'+note.val()+'');$('#note').val('');enable_save(pos);	}function update_edit_temp_save(pos) {	var note = jQuery('#note');	var edit_note = jQuery('#notes'+pos);	edit_note.parent().html('<input type="hidden" id="notes'+pos+'" name="notes['+pos+']" value="'+note.val()+'">'+note.val()+'');$('#note').val('');enable_save(pos);	}function enable_edit(pos){	jQuery('#submit_note').val('Update');	jQuery('#cancel_note').hide();	jQuery('#submit_note').attr('onclick', "edit_temp_save('"+pos+"')");	}function update_enable_edit(pos){	jQuery('#submit_note').val('Update');	jQuery('#cancel_note').hide();	jQuery('#submit_note').attr('onclick', "update_edit_temp_save('"+pos+"')");	}function enable_save(){	jQuery('#cancel_note').show();	jQuery('#submit_note').val('Save');	jQuery('#submit_note').attr('onclick', "temp_save()");	}function remove_error_msg(id){	$('#'+id).css('border-color','');	}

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
						$("#job_number_error").show();
						response = false;
					}
        		}
          	});
		return response ; 
}
function job_form_submit(){var job = $('#job').val();
var jobID = $('#jobID').val();var name = $('#name').val();var client = $('#client').val();var contract_amt = $('#contract_amt').val();var permit_cost = $('#permit_cost').val();var fixed_lead_cost = $('#fixed_lead_cost').val();var gross_lead_cost = $('#gross_lead_cost').val();var error = false;if(job == ''){$('#job').css('border-color','red');$( "#job" ).focus();error = true;		 }else{
	
			var check = checkuniqueJobNumber(job,jobID);
			if(check == false){
				return false;
			}else{
				$('#job').css('border-color','');
			}
	}
if(name == ''){$('#name').css('border-color','red');$( "#name" ).focus();error = true;	}if(client == ''){$('#client').css('border-color','red');$( "#client" ).focus();error = true;	}if(permit_cost == ''){$('#permit_cost').css('border-color','red');$( "#permit_cost" ).focus();error = true;	}/*if(contract_amt == ''){$('#contract_amt').css('border-color','red');$( "#contract_amt" ).focus();error = true;	}if(fixed_lead_cost == ''){$('#fixed_lead_cost').css('border-color','red');$( "#fixed_lead_cost" ).focus();error = true;}if(gross_lead_cost == ''){$('#gross_lead_cost').css('border-color','red');$( "#gross_lead_cost" ).focus();error = true;	}*/if(error==true){return false;}else {return true;}}</script>  