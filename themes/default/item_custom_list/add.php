<div id="add_venderpage">
	<div class="container">
	  	<div class="col-md-100">
	  		<hr>
	  		<form name="addItem" id="addItem" method="post" action="<?php echo site_url('custom-items-add-item')?>" class="small_row_release">
	  			<div class="row">
	  				<h3 class="title"><?php echo $title; ?></h3>
	  				<div class="form-container">
	  					<div class="col-md-100">
	  						<div class="form-group col-md-100">
	  							<div class="slider_content_row_2">
	  								<label class="control-label">Code: <span class="required">*</span></label>
	  								<div class="slider_txtfield">
	  									<input type="text" name="Code" id="Code" maxlength = "100" class="form-control" value="<?php echo set_value('Code'); ?>">
	  								</div>
	  								<?php echo form_error('Code','<p class="error">','</p>');?> 
	  							</div>
	  						</div>
	  					</div>
	  					<div class="col-md-100">
	  						<div class="form-group col-md-100">
	  							<div class="slider_content_row_2">
	  								<label class="control-label">Description: <span class="required">*</span></label>
	  								<div class="slider_txtfield">
	  									<textarea name="Description" id="Code" maxlength = "100" class="form-control"><?php echo set_value('Description'); ?></textarea>
	  								</div>
	  								<?php echo form_error('Description','<p class="error">','</p>');?> 
	  							</div>
	  						</div>
	  					</div>
	  					<div class="col-md-100">
	  						<div class="form-group col-md-100">
	  							<div class="slider_content_row_2">
	  								<label class="control-label">Price: <span class="required">*</span></label>
	  								<div class="slider_txtfield">
	  									<input type="text" name="Price" id="Price" maxlength = "100" class="form-control" value="<?php echo set_value('Price'); ?>">
	  								</div>
	  								<?php echo form_error('Price','<p class="error">','</p>');?> 
	  							</div>
	  						</div>
	  					</div>
	  					<div class="col-md-100">
	  						<div class="form-group col-md-100">
	  							<div class="slider_content_row_2">
	  								<label class="control-label">Category:  <span class="required">*</span></label>

		  							<div class="slider_txtfield">
					                    <select class="form-control" name="CategoryID">
					                    	<option value="">Select Category</option>
						                    <?php foreach($Categories as $Category) { 
						                    	?>
						                    <option value="<?php echo $Category['ID'];?>"<?php if($_POST){ if($_POST['CategoryID'] == $Category['ID']){ echo 'selected';} } ?>><?php echo $Category['Name'];?></option>
						                    <?php } ?>
						                </select>
		  							</div>
	  							</div>
	  						</div>
	  					</div>
	  				</div>
	  			</div>
				<hr>
				<div class="clearfix rowsep">&nbsp;</div>
				<div class="row">
					<div class="col-lg-100 text-center">
						<button class="btn smallbtn greenbtn btn-action" type="submit">Save</button>
						<button class="btn smallbtn redbtn btn-action" type="button" onclick="window.location.href='<?php echo base_url();?>items'">Cancel</button>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>