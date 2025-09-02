<script type="text/javascript">

	$(document).ready(function(e){
	
		hideSlideAll();//hide all slides
		getClientPayments(JOBID,'client');
		getMaterialPayments(JOBID,'material');
		getLaborPayments(JOBID,'labor');
		getMiscPayments(JOBID,'misc');
		getSalesPayments(JOBID,'salesrep');
		getManagerPayments(JOBID,'manager');
		getPaymentsAjax(JOBID,'invoice');
		//save note click event
		$("#AddNewNote").click(function (e){
			var dt = new Date();
			var h =  dt.getHours();
			var m = dt.getMinutes();
			var Ntime = (h > 12) ? (h-12 + ':' + m +' PM') : (h + ':' + m +' AM');
			$('#error_msg_note_add').text('');
			var JobNoteVal = $("#JobNote_ADD").val()
			var JobNoteJobID =   $("#JobNoteJobID").val();
			var dateNote = '<?php echo date("m/d/y");?>';
			var TimeNote = Ntime;	
            var UploadBy = '<?php echo $this->session->userdata('user_name');?>';
			if(JobNoteVal == '' || JobNoteJobID=='' || dateNote=='' ){
				$('#error_msg_note_add').text('Please enter note');
				return false;
			}
			
			//ajax section
			$.ajax({
				type: "POST",
				url:  "<?php echo site_url('jobs/addnote');?>",
				data: {JobNoteVal : JobNoteVal,JobNoteJobID:JobNoteJobID},
				dataType: "json",	
				success: function(resp){
				$('#NoteTable tbody #Note_TR_No_Notes').remove();
					$('#NoteTable').append('<tr id="Note_TR_'+resp+'"><td width="25%"><div id="Note_'+resp+'">'+JobNoteVal+'</div><input type="hidden" id="NoteValue_'+resp+'" name="NoteValue_'+resp+'" value="'+JobNoteVal+'"></td><td width="16%">'+dateNote+'</td><td width="16%">'+TimeNote+'</td><td width="17%">'+UploadBy+'</td><td width="26%"><a onclick="edit_job_note('+resp+');" href="javascript:void(0)"><span class="fa fa-edit table_ico yellow_ico"></span></a> <a onclick="delete_job_note('+resp+');" href="javascript:void(0)" ><span class="fa fa-close table_ico red_ico"></span></td></tr>');
					hideRightSlide();
					$('#JobNote_ADD').val(' ');
					hideSlideAll();
				}
			}); 
		});
		
		//add note click event
		$(".right_panel_trigger").click(function(){
			showRightSlide();
			$('.show_right_panel h1.panel_title').text('Add Note');
			$('#noteSectionSlideAdd').show();
		});
		
		//close slide section
		$(".right_panel_close_trigger").click(function(){
			hideRightSlide();
			hideSlideAll();
		});
		
		
	});
	
</script>
	