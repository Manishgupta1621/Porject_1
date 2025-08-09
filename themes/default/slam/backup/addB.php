<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/form-wizard/jquery.form.js"></script> 
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/form-wizard/jquery.validate.js"></script> 
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/form-wizard/bbq.js"></script> 
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/form-wizard/jquery-ui-1.8.5.custom.min.js"></script> 
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/form-wizard/jquery.form.wizard.js"></script> 
<script type="text/javascript">
			$(function(){
				$("#demoForm").formwizard({ 
				 	formPluginEnabled: true,
				 	validationEnabled: true,
				 	focusFirstInput : true,
				 	formOptions :{
						success: function(data){$("#status").fadeTo(500,1,function(){ $(this).html("You are now registered!").fadeTo(5000, 0); })},
						beforeSubmit: function(data){$("#data").html("data sent to the server: " + $.param(data));},
						dataType: 'json',
						resetForm: true
				 	}	
				 }
				);
  		});
    </script>
<div class="table-responsive">
    <div class="col-md-100 col-md-offset-0 col-sm-8 col-sm-offset-2">

<h5 id="status"></h5>
 <hr>
 <form action="" method="post" id="demoForm" name="addPeople">
  <div class="row">
   <div class="col-md-100">
               <div class="workorder col-md-30" style="margin:auto; float:none;">
               <h3 class="title">Work Order</h3>
               <div class="clearfix">
                        <label class="col-md-30 col-md-offset-10">Type: </label>
                        <div class=" col-md-40"><select onchange="show_commission(this.value);" id="people_type" name="people_type" class="form-control">
                              <option value=""></option>
                             <option value="1">Roof Order</option>
							 <option value="2">Misc</option>                              
                           </select></div>
                     </div></div>
                     	<hr>
                     </div>
					 
					 
<div id="fieldWrapper">
<div class="step" id="first">
	<?php include 'step_one.php';?>
 
</div>
<div id="finland" class="step"> 
	<?php include 'step_two.php';?>
</div>

</div></div>
<div id="demoNavigation">
<input class="btn smallbtn marleft blackbtn btn-action" id="back" value="Back" type="reset" />
<input class="btn smallbtn marleft blackbtn btn-action" id="next" value="Next" type="submit" />
</div>


</form>
<hr />
<p id="data"></p>
</div>	
</div>	
