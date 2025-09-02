<?php // start code for Add Document ?>
<script type="text/javascript">
			
			function ShowDialogDocument(modal)
        {
            $("#overlay_document").show();
            $("#dialog_document").fadeIn(300);
            if (modal)
            {
                $("#overlay_document").unbind("click");
            }else
            {
                $("#overlay_document").click(function (e)
                {
                    HideDialogDocument();
                });
            }
        }
		function HideDialogDocument()
        {
            $("#overlay_document").hide();
            $("#dialog_document").fadeOut(300);
        } 
		
		$(document).ready(function (e) {
	$("#uploadForm").on('submit',(function(e) {
		e.preventDefault();
                
                
                
		$.ajax({
        	url: "<?php echo site_url('jobs/upload_document');?>",
			type: "POST",
			data:  new FormData(this),
			contentType: false,
                        cache: false,
			processData:false,
			success: function(data)
                        {
                        $('#DocumentTable tbody #Document_TR_No_Documents').remove();
                        $('#DocumentTable').append(data);  
							HidePopDialogAddNote();
                        },
		  	error: function() 
                        {
                        } 	        
	   });
	}));
        
});
        function HidePopDialogAddNote()
        {            
            $("#overlay_document").hide();            
            $("#dialog_document").fadeOut(300);
        } 
			</script>

<div id="output"></div>
<div id="overlay_document" class="web_dialog_overlay"></div>
<div id="dialog_document" class="web_dialog">
  <form id="uploadForm" action="upload.php" method="post">
    <table style="width: 100%; border: 0px;" cellpadding="3" cellspacing="0">
      <tr>
        <td class="web_dialog_title">Add Document </td>
        <td class="web_dialog_title align_right"><a href="#" id="btnCloseDocument">Close</a></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" style="text-align: center;"><div class="slider_content_row_2">
            <div class="slider_txtfield">
              <div class="upload">
                <input name="userImage" type="file" class="inputFile" />
              </div>
            </div>
            <input type="hidden" name="JobDocumentJobID" id="JobDocumentJobID" value="<?php echo $JobRecord[0]['JobID'];?>">
          </div></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" style="text-align: center;"><input type="submit" id="btnSubmit" value="Uplaod Document" class="btnSubmit" /></td>
      </tr>
    </table>
  </form>
</div>
<?php // end code for Add Document ?>
