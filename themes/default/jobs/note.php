<?php ######################## start code for Add Note ########################################################### ?>
			<div id="output"></div> 
<div id="overlay_AddNote" class="web_dialog_overlay"></div> 
<div id="dialog_AddNote" class="web_dialog">   <table style="width: 100%; border: 0px;" cellpadding="3" cellspacing="0">
      <tr>
         <td class="web_dialog_title">Add Note</td>
         <td class="web_dialog_title align_right">
            <a href="#" id="btnCloseAddNote">Close</a>
         </td>
      </tr>
      <tr>
         <td>&nbsp;</td>
         <td>&nbsp;</td>
      </tr>
      <tr>     
         <td colspan="2"  style="padding-left:10px;padding-right:10px;">
		    <div class="slider_content_row_2"> <div class="slider_txtfield"><textarea class="form-control" id="JobNote_ADD" name="JobNote" ></textarea></div>
		 <input type="hidden" name="JobNoteJobID" id="JobNoteJobID" value="<?php echo $JobRecord[0]['JobID'];?>">
		 <p id="error_msg_note_add" style="color:red"></p></div>
		 </td>
      </tr>
	   <tr>
         <td>&nbsp;</td>
         <td>&nbsp;</td>
      </tr>
      <tr>
         <td colspan="2" style="text-align: center;">
            <input id="AddNewNote" type="button" value="Submit" />
         </td>
      </tr>
   </table>
</div>
<?php ######################## End code for Add Note ########################################################### ?>
<?php ######################## start code for Edit Note ########################################################### ?>
			<div id="output"></div>    
<div id="overlay" class="web_dialog_overlay"></div> 
<div id="dialog" class="web_dialog">
   <table style="width: 100%; border: 0px;" cellpadding="3" cellspacing="0">
      <tr>
         <td class="web_dialog_title">Edit Note</td>
         <td class="web_dialog_title align_right">
            <a href="#" id="btnClose">Close</a>
         </td>
      </tr>
      <tr>
         <td>&nbsp;</td>
         <td>&nbsp;</td>
      </tr>
      <tr>
         <td colspan="2"  style="padding-left:10px;padding-right:10px;">    <div class="slider_content_row_2">
		  <div class="slider_txtfield"><textarea class="form-control" id="JobNote" name="JobNote" ></textarea></div>
		 <input type="hidden" name="JobNoteID" id="JobNoteID">
		 <p id="error_msg_note_edit" style="color:red"></p></div>
		 </td>
      </tr>	  <tr>
         <td>&nbsp;</td>
         <td>&nbsp;</td>
      </tr>
      <tr>
         <td colspan="2" style="text-align: center;">
            <input id="btnSubmit" type="button" value="Update" />
         </td>
      </tr>
   </table>
</div>
<?php ######################## start code for Edit Note ########################################################### ?>
<?php ######################## start JS Code For Notes and Document ################################################ ?>
<script type="text/javascript">
	  $(document).ready(function ()
          {
            /*$('#uploadForm').on('submit',(function(e) {
                e.preventDefault();
                console.log('check 1');
                $.ajax({
                    type:'POST',
                    url: $(this).attr('action'),
                    data:$(this).serialize(),
                    cache:false,
                    success: function(resp){   
                      console.log('ffffffffff');  
                    }
                });
            }));   
            */  
            $("#btnClose").click(function (e)            {
                HideDialog();
                e.preventDefault();
            });
			$("#btnCloseDocument").click(function (e)            {
                HideDialogDocument();
                e.preventDefault();
            });
			$("#btnCloseAddNote").click(function (e)            {
                HideDialogAddNote();
                e.preventDefault();
            });
            $("#btnSubmit").click(function (e)            {
				var JobNoteVal = $("#JobNote").val()
				var job_note_id_update =   $("#JobNoteID").val();
				if(JobNoteVal == '' || job_note_id_update==''  ){
                            //alert('Please fill all values');
							 $('#error_msg_note_edit').text('Please enter note');
                            return false;
                 }  
				$.ajax({
				type: "POST",
				url:  "<?php echo site_url('jobs/updatenote');?>",
				data: {JobNoteVal : JobNoteVal,job_note_id:job_note_id_update},
				dataType: "json",
				success: function(resp){
					$("#Note_"+job_note_id_update).html(JobNoteVal + '<input type="hidden" id="NoteValue_'+job_note_id_update+'" name="NoteValue_'+job_note_id_update+'" value="'+JobNoteVal+'">');
				}
			});
               HideDialog();
               e.preventDefault();
            });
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
					//alert('Please fill all values');
					$('#error_msg_note_add').text('Please enter note');
					return false;
				}
				$.ajax({
				type: "POST",
				url:  "<?php echo site_url('jobs/addnote');?>",
				data: {JobNoteVal : JobNoteVal,JobNoteJobID:JobNoteJobID},
				dataType: "json",	
				success: function(resp){
				$('#NoteTable tbody #Note_TR_No_Notes').remove();
					$('#NoteTable').append('<tr id="Note_TR_'+resp+'"><td width="25%"><div id="Note_'+resp+'">'+JobNoteVal+'</div><input type="hidden" id="NoteValue_'+resp+'" name="NoteValue_'+resp+'" value="'+JobNoteVal+'"></td><td width="16%">'+dateNote+'</td><td width="16%">'+TimeNote+'</td><td width="17%">'+UploadBy+'</td><td width="26%"><a onclick="edit_job_note('+resp+');" href="javascript:void(0)"><span class="glyphicon glyphicon-edit glyphiconEditCstm"></span></a> <a onclick="delete_job_note('+resp+');" href="javascript:void(0)" ><span class="glyphicon glyphicon-trash glyphiconTrashCstm"></span></td></tr>');
				}
			}); 
               HideDialogAddNote();
               e.preventDefault();
            });
        });
		function ShowDialog(modal)        {
            $("#overlay").show();
            $("#dialog").fadeIn(300);
            if (modal)
            {
                $("#overlay").unbind("click");
            }else
            {
                $("#overlay").click(function (e)
                {
                    HideDialog();
                });
            }
        }
		function ShowDialogAddNote(modal)        {
			$("#JobNote_ADD").val('');
            $("#overlay_AddNote").show();
            $("#dialog_AddNote").fadeIn(300);
            if (modal)
            {
                $("#overlay_AddNote").unbind("click");
            }else            {
                $("#overlay_AddNote").click(function (e)
                {
                    HideDialogAddNote();
                });
            }
        }
		function HideDialog()        {
            $("#overlay").hide();
            $("#dialog").fadeOut(300);
        } 
		function HideDialogAddNote()        {
            $("#overlay_AddNote").hide();
            $("#dialog_AddNote").fadeOut(300);
        } 
	function edit_job_note(id){		var noteV = $("#NoteValue_"+id).val();
		$("#JobNote").val(noteV)
		$("#JobNoteID").val(id)
		ShowDialog(false);
	}
	
	function new_document(id){
		ShowDialogDocument(false);
	}
	function new_notes(id){
		ShowDialogAddNote(false);
	}		
	function delete_job_document(document_id){
		if (confirm("Are you sure you want to delete this document?")) {
				var document_id =   document_id;
				$.ajax({
				type: "POST",
				url:  "<?php echo site_url('jobs/deletedocument');?>",
				data: {document_id : document_id},
				dataType: "json",					
				success: function(resp){
                                        var count = $('#DocumentTable tbody').children().length;
                                        if(count == 1){
                                            $('#DocumentTable').append('<tr id="Document_TR_No_Documents"><td colspan="3"> No Documents Found</td></tr>');
                                        }
					$("#Document_TR_"+document_id).remove();
				}
			});
		}
		return false;
	}	

	// function updatejobstatus(job_id){	
		// status_id = $("#jobStatus_ID").val();	
		// $.ajax({		
			// type: "POST",	
			// url:  "<?php echo site_url('jobs/updatejobstatus');?>",
			// data: {status_id : status_id,job_id:job_id},
			// dataType: "json",	
			// success: function(resp){
					// window.location.reload();
			// }	
		// });
	// }
	function ajaxindicatorstart(text)
	{
		if(jQuery('body').find('#resultLoading').attr('id') != 'resultLoading'){
		jQuery('body').append('<div id="resultLoading" style="display:none"><div><img src="<?php echo SITE_THEME;?>default/assets/img/ajax-loader.gif"><div>'+text+'</div></div><div class="bg"></div></div>');		}
		jQuery('#resultLoading').css({
			'width':'100%',
			'height':'100%',
			'position':'fixed',
			'z-index':'10000000',
			'top':'0',
			'left':'0',
			'right':'0',
			'bottom':'0',
			'margin':'auto'
		});			
		jQuery('#resultLoading .bg').css({
			'background':'#000000',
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
  jQuery(document).ajaxStart(function () {
   		//show ajax indicator
		ajaxindicatorstart('loading data.. please wait..');
  }).ajaxStop(function () {
		//hide ajax indicator
		ajaxindicatorstop();
  });
	</script>
	<?php ######################## End JS Code For Notes and Document ################################################ ?>