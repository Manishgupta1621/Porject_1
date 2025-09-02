<div class="modal fade" id="customItemModal" tabindex="-1" role="dialog" aria-labelledby="customItemLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
				<h4 id="customItemLabel" class="modal-title">Add/Edit Custom Item</h4>
			</div>
			<div class="modal-body">
				<form id="customItemForm" method="post" action="<?php echo site_url('custom-items-add-item-ajax') ?>" class="small_row_release">
					<input type="hidden" name="ID" id="ItemID">
					<div>
						<div class="row">
							<div class="form-container">
								<div class="col-md-100">
									<div class="form-group col-md-100">
										<div class="slider_content_row_2">
											<label class="control-label">Category: <span class="required">*</span></label>
											<div class="slider_txtfield">
												<select class="form-control" name="CategoryID" id="CategoryID">
													<option value="">Select Category</option>
													<?php foreach ($Categories as $Category) { ?>
														<option value="<?php echo $Category['ID']; ?>"><?php echo $Category['Name']; ?></option>
													<?php } ?>
												</select>
												<p class="error errormsg" id="error_CategoryID"></p>
											</div>
										</div>
									</div>
								</div>

								<div class="col-md-100">
									<div class="form-group col-md-100">
										<div class="slider_content_row_2">
											<label class="control-label">Item Name: <span class="required">*</span></label>
											<div class="slider_txtfield">
												<input type="text" name="Code" id="Code" maxlength="100" class="form-control">
											</div>
											<p class="error errormsg" id="error_Code"></p>
										</div>
									</div>
								</div>

								<div class="col-md-100">
									<div class="form-group col-md-100">
										<div class="slider_content_row_2">
											<label class="control-label">Description: <span class="required">*</span></label>
											<div class="slider_txtfield">
												<textarea name="Description" id="Description" maxlength="100" class="form-control"></textarea>
											</div>
											<p class="error errormsg" id="error_Description"></p>
										</div>
									</div>
								</div>

								<div class="col-md-100">
									<div class="form-group col-md-100">
										<div class="slider_content_row_2">
											<label class="control-label">Per: <span class="required">*</span></label>
											<div class="slider_txtfield">
												<select class="form-control" name="Per" id="Per">
													<option value="">Select Per</option>
													<?php foreach ($UniqueMultiplier as $Per) { ?>
														<option value="<?php echo $Per; ?>"><?php echo $Per; ?></option>
													<?php } ?>
												</select>
												<p class="error errormsg" id="error_Per"></p>
											</div>
										</div>
									</div>
								</div>

								<div class="col-md-100">
									<div class="form-group col-md-100">
										<div class="slider_content_row_2">
											<label class="control-label">Price: <span class="required">*</span></label>
											<div class="slider_txtfield">
												<input type="text" name="Price" id="Price" maxlength="100" class="form-control">
											</div>
											<p class="error errormsg" id="error_Price"></p>
										</div>
									</div>
								</div>

								<div class="col-lg-100 text-center">
									<button class="btn smallbtn greenbtn btn-action" type="submit">Save</button>
								</div>

							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>


<script type="text/javascript">
	$(document).ready(function () {
		// Submit event for Add/Edit Custom Item form
		$("#customItemForm").submit(function (e) {
			e.preventDefault();

			var form = $(this);
			var url = form.attr("action");

			$.ajax({
				type: "POST",
				url: url,
				data: form.serialize(),
				success: function (response) {
					let JsonData = JSON.parse(response);

					if (JsonData.status === "success") {
						$('#categorySelection').val('');
						$('#invoice_item_search').val('');

						// Refresh item list
						getCustomItemByDescription();

						// Close modal
						$("#customItemModal").modal("hide");

						$('#custom_item_msg').html('');
						$('#custom_item_msg').html(
							`<p class="succeess">${JsonData.message}</p>`
						);
					} else if (JsonData.status === "error") {
						// Fields to validate
						let fields = ["Code", "Description", "Price", "CategoryID", "Per"];
						
						$.each(fields, function (index, field) {
							if (JsonData.errors[field] !== undefined) {
								$("#error_" + field).html(JsonData.errors[field]);
							} else {
								$("#error_" + field).html('');
							}
						});
					}
				}
			});
		});
	});
</script>