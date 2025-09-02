<div id="add_venderpage">
<div class="table-responsive">
		<h2 class="thin">Categories Management - <?php echo $title; ?></h2>
        <div class="col-md-100 col-md-offset-0 col-sm-8 col-sm-offset-2">
					<div class="panel panel-default">
						<div class="panel-body">
							<p>* Indicates field is required</p>
							<hr>							
							<form name="addvendor" id="addvendor" method="post" action="<?php echo site_url('add-category');?>">
								<div class="row">
									<div class="col-md-100">
										<div class="top-margin clearfix">
											<label class="col-md-20 col-md-offset-10">Category Name: <span class="text-danger">*</span></label>
											<div class=" col-md-40"><input type="text" name="name" id="name" maxlength = "100" class="form-control" value="<?php echo @$_POST['name'] ?>"><?php echo form_error('name','<p class="error">','</p>');?></div>
										</div>	
									</div>
                                </div>
								<hr>
								<div class="row">
									<div class="col-lg-78 text-center col-sm-offset-3">
				<button class="btn btn-action" type="submit" onclick="return checkvalid();">Save</button>
				<button class="btn btn-action" type="button" onclick="window.location.href='<?php echo base_url();?>business-card-categories'">Cancel</button>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
        </div>
        <div class="container text-center"></div>
    </div>