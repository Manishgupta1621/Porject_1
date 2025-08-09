

<table style="width: 100%; border: 0px;" cellpadding="3" cellspacing="0" id="noteSectionSlideAdd">

  <tr>

    <td>&nbsp;</td>

    <td>&nbsp;</td>

  </tr>

  <tr>

    <td colspan="2"  style="padding-left:10px;padding-right:10px;">

    <div class="slider_content_row_2">

    <div class="slider_txtfield"><textarea class="form-control" id="JobNote_ADD" name="JobNote" ></textarea></div>

      <input type="hidden" name="JobNoteJobID" id="JobNoteJobID" value="<?php echo $JobRecord[0]['JobID'];?>">

      <p id="error_msg_note_add" style="color:red"></p></div></td>

  </tr>

  <tr>

    <td>&nbsp;</td>

    <td>&nbsp;</td>

  </tr>

  <tr>

    <td colspan="2"  style="padding-left:10px;padding-right:10px;"><input id="AddNewNote" type="button" value="Submit" class="greenbtn" /></td>

  </tr>

</table>

<table style="width: 100%; border: 0px;" cellpadding="3" cellspacing="0" id="noteSectionSlideEdit">

  <tr>

    <td>&nbsp;</td>

    <td>&nbsp;</td>

  </tr>

  <tr>

    <td colspan="2"  style="padding-left:10px;padding-right:10px;">

    <div class="slider_content_row_2"> <div class="slider_txtfield">

    <textarea class="form-control" id="JobNote" name="JobNote" ></textarea></div>

      <input type="hidden" name="JobNoteID" id="JobNoteID">

      <p id="error_msg_note_edit" style="color:red"></p></div></td>

  </tr>

  <tr>

    <td>&nbsp;</td>

    <td>&nbsp;</td>

  </tr>

  <tr>

    <td colspan="2" style="text-align: center;"><input id="btnSubmitNote" type="button" value="Update" class="greenbtn" /></td>

  </tr>

</table>

<form id="uploadForm" action="upload.php" method="post" class="docSectionSlideAdd">

  <table style="width: 100%; border: 0px;" cellpadding="3" cellspacing="0">

    <tr>

      <td>&nbsp;</td>

      <td>&nbsp;</td>

    </tr>

    <tr>

      <td colspan="2" style="text-align: center;"><input name="userImage" type="file" id="jobViewDocFile" class="inputFile"  style="padding-left:25%;"/>

        <input type="hidden" name="JobDocumentJobID" id="JobDocumentJobID" value="<?php echo $JobRecord[0]['JobID'];?>">

        <p style="color:red" id="error_msg_document_add"></p></td>

    </tr>

    <tr>

      <td>&nbsp;</td>

      <td>&nbsp;</td>

    </tr>

    <tr>

      <td colspan="2" style="text-align: center;"><input type="submit" id="btnSubmit" value="Uplaod Document" class="btnSubmit greenbtn" /></td>

    </tr>

  </table>

</form>

<div id="assignedSalesPersonJob">



  <select class="form-control" name="sales_person[]" id="sales_person_job_view" onchange=""  >

    <option value="unassigned">Unassigned</option>

    <?php foreach($Salesperson as $record) {

		$selectedperson='' ;

		$Classperson = '';

		$selectedSalesPersonID  = '';

		foreach($getAssignedPerson as $assign) {

			if($assign['PersonID'] == $record['PersonID'] && $assign['RoleID']== COMPANY_ROLE_SALEPERSON ) {

			$selectedperson='selected="selected"';	

			$selectedSalesPersonID = $record['PersonID'];

				$Classperson='selected';

			}	
		}

	?>

    <option value="<?php echo $record['PersonID'];?>" <?php echo $selectedperson;?> class="<?php echo $Classperson;?>"><?php echo $record[ 'SalePersonName'];?></option>

    <?php } ?>

  </select>

  <button onclick="assignedSalesPerson();" type="button" class="btn btn-action smallbtn redbtn">Assign Sales</button>

</div>



<table style="width: 100%; border: 0px;" cellpadding="3" cellspacing="0" id="crewSectionAdd">

  <tr>

 <td colspan="2"  style="padding-left:10px;padding-right:10px;">

		<div class="slider_content_row_2"> 

			<div class="slider_txtfield">

				<label>Role</label>

				<select class="form-control" id="crewAssignmentDropdown" onclick="getPeopleList(this)">

					<option>Role</option><?php

					if(!empty($CompanyRole)){

						foreach($CompanyRole as $role){

							if($role['ID']==COMPANY_ROLE_OWNER){

								continue;

							}

							echo "<option value='".$role['ID']."'>".$role['Name']."</option>";

						}

					}?>

				</select>

				<input type="hidden" name="JobCrewJobID" id="JobCrewJobID" value="<?php echo $JobRecord[0]['JobID'];?>">

				<input type="hidden" name="JobCrewID" id="JobCrewID" value=""/>

				<input type="hidden" name="JobCrewPeopleHidden" id="JobCrewPeopleHidden" value=""/>

				<input type="hidden" name="paymentSettingsID" id="paymentSettingsID" value=""/>

				<p id="crewAssignmentDropdownError" class="red"></p>

			</div>

				

      </div>

	</td>

  </tr>

  <tr>

 

    <td colspan="2"  style="padding-left:10px;padding-right:10px;">

		<div class="slider_content_row_2"> 

			<div class="slider_txtfield">

				<label>Person</label>

				<select class="form-control" id="crewPeopleDropdown">

					<option>Select Person</option><?php

					if(!empty($PeopleList)){

						foreach($PeopleList as $people){

							echo "<option data-value='".$people->CompanyRoleID."' value='".$people->PersonID."'>".$people->FirstName." ".$people->LastName."</option>";

						}

					}?>

				</select>

				<p id="crewPeopleDropdownError" class="red"></p>

			</div>

				

      </div>

	</td>

  </tr>

  <tr>

 

    <td colspan="2"  style="padding-left:10px;padding-right:10px;">

		<div class="slider_content_row_2"> 

			<div class="slider_txtfield">

				<div class="row">

					<label>Commission Option</label>

					<select id="crewCommissionType" class="crewCommissionType" name="crewCommissionType">

						<option value="">Select Choice</option>

						<option value="no">No</option>

						<option value="default">Default</option>

						<option value="custom">Custom</option>

					</select>

				<!--<input type="radio"  name="crewCommissionType" value="no"/>

				&nbsp;&nbsp;

				<label>No Commission</label>

				<input type="radio" class="crewCommissionType" name="crewCommissionType" value="default"/>

				&nbsp;&nbsp;

				<label>Default Commission</label>

				<input type="radio" class="crewCommissionType" name="crewCommissionType" value="custom"/>

				&nbsp;&nbsp;

				<label>custom Commission</label>-->

				</div>

			</div>

			<p id="crewComissionDropdownError" class="red"></p>	

      </div>

	</td>

  </tr>

  <tr>

    <td colspan="2"  style="padding-left:10px;padding-right:10px;">

	  <!--Commission-->

		<div class="row" id="crewCommissionSales" style="display:none;">

			<form id="crewCommissionSalesForm">

			<div class="col-md-33 top-margin">

				<label class="fleft col-md-100 small_label full_label">Commission on Profit: </label>

				<div class="col-md-100 small_row_release">

					<div class="row">

						<div class="col-md-50 col-sm-50 col-xs-49">

							<div class="slider_content_row_2">

								<label class="fleft small_label"><strong>Percentage: </strong></label>

								<div class="slider_txtfield">

									<input type="text" class="form-control perMask" name="CommissionOnProfit" value="0.00 %" id="CommissionOnProfit">

								</div>

							</div>

						</div>

						<div class="col-md-50 col-sm-50 col-xs-49 col-xs-offset-2 col-sm-offset-0">

							<div class="slider_content_row_2">

								<label class="fleft small_label">Flat: </label>

								<div class="slider_txtfield">

									<input type="text" class="form-control curMask" name="FlatCommOnProfit" value="$0.00" id="FlatCommOnProfit">

								</div>

							</div>

						</div>

						<input type="hidden" class="form-control perMask" name="ManagementFee" value="0.00 %" id="ManagementFee">

					</div>

				</div>

			</div>

			<div class="col-md-33 top-margin">

				<label class="fleft col-md-100 small_label full_label">Commission on Gross:</label>

				<div class="col-md-100 small_row_release">

					<div class="row">

						<div class="col-md-50 col-sm-50 col-xs-49">

							<div class="slider_content_row_2">

								<label class="fleft small_label"><strong>Percentage: </strong></label>

								<div class="slider_txtfield">

									<input type="text" class="form-control perMask" name="CommissionOnGross" value="$0.00" id="CommissionOnGross">

								</div>

							</div>

						</div>

						<div class="col-md-50 col-sm-50 col-xs-49 col-xs-offset-2 col-sm-offset-0">

							<div class="slider_content_row_2">

								<label class="fleft small_label">Flat: </label>

								<div class="slider_txtfield">

									<input type="text" class="form-control curMask" name="FlatCommOnGross" value="$0.00" id="FlatCommOnGross">

								</div>

							</div>

						</div>

					</div>

				</div>

			</div>

			<div class="col-md-33 top-margin">

				<label class="fleft col-md-100 small_label full_label">Company Overhead:</label>

				<div class="col-md-100 small_row_release">

					<div class="row">

						<div class="col-md-50 col-sm-50 col-xs-49">

							<div class="slider_content_row_2">

								<label class="fleft small_label"><strong>Percentage: </strong></label>

								<div class="slider_txtfield">

									<input type="text" class="form-control perMask" name="OverheadCosts" value="0.00 %"  id="OverheadCosts">

								</div>

							</div>

						</div>

						<div class="col-md-50 col-sm-50 col-xs-49 col-xs-offset-2 col-sm-offset-0">

							<div class="slider_content_row_2">

								<label class="fleft small_label">Flat: </label>

								<div class="slider_txtfield">

									<input type="text" class="form-control curMask" name="FlatOverheadCosts" value="$0.00" id="FlatOverheadCosts">

								</div>

							</div>

						</div>

					</div>

				</div>

			</div>

			<div class="col-md-33 top-margin">

				<label class="fleft col-md-100 small_label full_label">Draw on Client Payments:</label>

					<div class="col-md-100 small_row_release">

						<div class="row">

							<div class="col-md-50 col-sm-50 col-xs-49">

								<div class="slider_content_row_2">

								  <label class="fleft small_label"><strong>Percentage: </strong></label>

								  <div class="slider_txtfield">

									<input type="text" class="form-control perMask" name="DrawOnClientPayments"  value="0.00 %" id="DrawOnClientPayments">

								  </div>

								</div>

							</div>

							<div class="col-md-50 col-sm-50 col-xs-49 col-xs-offset-2 col-sm-offset-0">

								<div class="slider_content_row_2">

								  <label class="fleft small_label">Flat: </label>

								  <div class="slider_txtfield">

									<input type="text" class="form-control curMask" name="FlatDrawOnClientPayments" value="$0.00" id="FlatDrawOnClientPayments">

								  </div>

								</div>

							</div>

						</div>

					</div>

			</div>

			<div class="col-md-33 top-margin">

				<input type="hidden" class="form-control perMask" name="ManagementFee" id="ManagementFee"  value="">

				<label class="fleft col-md-100 small_label full_label">Draw on Contract Amount :</label>

				<div class="col-md-100 small_row_release">

					<div class="row">

						<div class="col-md-50 col-sm-50 col-xs-49">

							<div class="slider_content_row_2">

								<label class="fleft small_label"><strong>Percentage: </strong></label>

								<div class="slider_txtfield">

									<input type="text" class="form-control perMask" name="DrawOnContractAmount" value="0.00 %" id="DrawOnContractAmount">

								</div>

							</div>

						</div>

						<div class="col-md-50 col-sm-50 col-xs-49 col-xs-offset-2 col-sm-offset-0">

							<div class="slider_content_row_2">

								<label class="fleft small_label">Flat: </label>

								<div class="slider_txtfield">

									<input type="text" class="form-control curMask" name="FlatDrawOnContractAmount" value="$0.00" id="FlatDrawOnContractAmount">

								</div>

							</div>

						</div>

					</div>

				</div>

			</div>

			</form>

		</div>

	  <!--Commission-->

	</td>

  </tr>

  

  

  <tr>

    <td colspan="2" style="text-align: center;"><input id="btnSubmitCrew" type="button" value="Add" class="btn greenbtn top-margin" /></td>

  </tr>

</table>

