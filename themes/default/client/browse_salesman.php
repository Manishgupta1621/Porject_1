<!---- Browse Sales Rep ------>

<div class="modal fade" id="myModal_browse_salesman" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel" class="modal-title">Browse Sales Rep</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="form-group" >
            <label>Sales Rep </label>
            <select class="form-control" name="sales_person_popup" id="sales_person_popup" multiple>
              <?php 



										if(!empty($Salesperson)){



											foreach($Salesperson as $key => $saleperson){	$selected = '';



											if($this->input->post('sales_person_popup') == $saleperson['PersonID'] ){



												$selected = 'selected="selected"';



											}					



										echo '<option value="'.$saleperson['PersonID'].'" '.$selected.'>'.$saleperson['SalePersonName'].'</option>';



										}



										}?>
            </select>
            <div class="help-block with-errors"></div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <input class="btn btn-success mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
        <input class="btn btn-success mrg_btn_top" type="button" value="Save" id="QuickBrowseSalePersonAddSave">
      </div>
    </div>
  </div>
</div>

<!--ends Browse Sale Rep Form--> 

<!-- <script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/bootstrap-3.3.2.min.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/dist/css/bootstrap-multiselect.css" type="text/css">
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/dist/js/bootstrap-multiselect.js"></script>  -->
<script type="text/javascript">







$(document).ready(function (){	



	$('#sales_person_popup').multiselect({



							nonSelectedText: 'Un-Assigned'



						});



	$('#QuickBrowseSalePersonAddSave').click( function() {



		$('#sales_person_popup :selected').each(function(i, selectedAc) {



					 $("#sales_person").trigger("addItem",[{"title":$(selectedAc).text(), "value": $(selectedAc).val()}]);



			});



			$('#myModal_browse_salesman').modal('hide');      	



		});



  });



	</script> 
