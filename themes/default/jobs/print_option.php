

<div id="myModal_Print_Option" class="modal fade " role="dialog">

  <div class="modal-dialog modal-sm">

    <!-- Modal content-->

    <div class="modal-content ">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal">&times;</button>

        <h4 class="modal-title">PDF Option</h4>

      </div>

      <div class="modal-body">

	  <p id="mail_success_msg" class="success_jc_msg"></p>

        <p>

		<select name="pdf_option" id="jobCapperPrintOption" class="form-control" onchange="pdf_option(this.value)">

		<option value="">Select Option</option>

			<option value="view">Print</option>

			<option value="download">Download</option>

			<option value="archive">Archive</option>

			<option value="email">Email </option>

		</select></p>

		

		<p id="OptionEmail" style="display:none;"><input type="text" name="user_email_address" id="user_email_address" value="" class="form-control" placeholder="Email Address"></p>

		<p id="OptionEmailSend" style="display:none;">

		<a href="javascript:void(0)" name="SendEmail" id="SendEmail" onclick="sendPDF();" class="btn greenbtn btn-action btn-mngnno jobbtn">Send Email</a></p>

      </div>

      <div class="modal-footer">

        <button type="button" class="btn redbtn" data-dismiss="modal">Close</button>

      </div>

    </div>



  </div>

</div>

