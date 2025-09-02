<link href="<?php echo SITE_THEME;?>/default/assets/jtable/css/jquery-ui-1.8.16.custom.css" rel="stylesheet" type="text/css" />
<link href="<?php echo SITE_THEME;?>/default/assets/jtable/css/jtable.css" rel="stylesheet" type="text/css" />
<link href="<?php echo SITE_THEME;?>/default/assets/jtable/css/validationEngine.jquery.css" rel="stylesheet" type="text/css" />
<script src="//code.jquery.com/jquery-1.12.0.min.js"></script>
<script src="//code.jquery.com/ui/1.11.1/jquery-ui.min.js"></script>
<script src="<?php echo SITE_THEME;?>/default/assets/jtable/js/jquery.jtable.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>/default/assets/jtable/js/jquery.validationEngine.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>/default/assets/jtable/js/jquery.validationEngine-en.js" type="text/javascript"></script>
<?php
 $link = current_url();
    $link_array = explode('/',$link);
    $swithUrl = end($link_array);
?>
<div class="container container-slam">
  <h3 class="subtitle-changeestimate">Estimate <span class="changeEstimateSlam">($<?php echo number_format($this->session->userdata('SlamEstimate'),2)?>)</span> </h3>
  <h3 class="subtitle-changeestimate">Materials Estimate <span class="material_estimate_span">($1050.00)</span></h3>
  <div class="addition_btns"><a class="add_trade js-open" data-toggle="modal" data-target="#example-content"><img src="<?php echo SITE_THEME;?>/default/assets/images/tradeimages/plus.png" alt="" />Add Trade</a> <a class="" href="javascript:void(0);" onclick="purchase_order();">Create Purchase Order</a> <a class="switchSlam" href="<?php echo base_url()?>slam/addLabour/<?php echo $swithUrl?>">Go To Labor</a> </div>
  <div class="ui-tabs-panel">
    <div class="mobile_only_table mobile_accordian">
      <div class="table_head_parent">
        <div class="table_row">
          <div class="table_head">Product Id</div>
          <div class="table_head">Product Description</div>
          <div class="table_head">Qty</div>
          <div class="table_head">Waste(%)</div>
          <div class="table_head">Price($)</div>
          <div class="table_head">Tax(%)</div>
          <div class="table_head">Total($)</div>
          <div class="table_head">Action</div>
        </div>
      </div>
      <div class="table_data_parent">
        <div class="accordion">
          <h3><span>SLAM Title</span></h3>
          <div class="table_row">
            <div class="table_data">309834908</div>
            <div class="table_data">This si a pipe</div>
            <div class="table_data">9</div>
            <div class="table_data">9.00</div>
            <div class="table_data">9.00</div>
            <div class="table_data">9.00</div>
            <div class="table_data">96.24</div>
            <div class="table_data"><a href="" title="Edit Job" class="fa fa-edit table_ico yellow_ico"></a> <a href="" title="Delete Job" class="fa fa-close table_ico red_ico"></a> </div>
          </div>
        </div>
        
        <div class="accordion">
          <h3><span>SLAM Title2</span></h3>
          <div class="table_row">
            <div class="table_data">309834908</div>
            <div class="table_data">This si a pipe</div>
            <div class="table_data">9</div>
            <div class="table_data">9.00</div>
            <div class="table_data">9.00</div>
            <div class="table_data">9.00</div>
            <div class="table_data">96.24</div>
            <div class="table_data"><a href="" title="Edit Job" class="fa fa-edit table_ico yellow_ico"></a> <a href="" title="Delete Job" class="fa fa-close table_ico red_ico"></a> </div>
          </div>
        </div>
        
        <div class="accordion">
          <h3><span>SLAM Title3</span></h3>
          <div class="table_row">
            <div class="table_data">309834908</div>
            <div class="table_data">This si a pipe</div>
            <div class="table_data">9</div>
            <div class="table_data">9.00</div>
            <div class="table_data">9.00</div>
            <div class="table_data">9.00</div>
            <div class="table_data">96.24</div>
            <div class="table_data"><a href="" title="Edit Job" class="fa fa-edit table_ico yellow_ico"></a> <a href="" title="Delete Job" class="fa fa-close table_ico red_ico"></a> </div>
          </div>
        </div>
      </div>
      
      
    </div>
  </div>
  <div id="trade_tabs">
    <ul style="display:none">
    </ul>
    <div id="dynamicTrades"></div>
  </div>
</div>

<!-- trade pop up -->
<div id="example-content" class="trades_area modal fade" role="dialog">
  <div class="modal-dialog"> 
    
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h3>select TRADE CATEGORIES</h3>
      </div>
      <div class="modal-body">
        <ul>
          <?php
			if(!empty($trades)){
				foreach($trades as $trade){?>
          <li class="tradepopupname" id="trade_<?php echo $trade->ID?>"> <a><img src="<?php echo SITE_THEME;?>/default/assets/images/tradeimages/<?php echo $trade->Label?>" alt="" /></a><span><?php echo $trade->Name?></span> </li>
          <?php } } ?>
        </ul>
        <!--<a>Add category</a> --> 
      </div>
    </div>
  </div>
</div>

<!--Estimate popup-->
<div id="estimate-update" class="trades_area modal fade" role="dialog">
  <div class="modal-dialog"> 
    
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h3>Estimate Update</h3>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="inputEmail3" class="col-sm-21 control-label">Estimate</label>
          <br>
          <div class="col-sm-60">
            <input type="text" placeholder="Estimate" id="estimate-update-txt" class="form-control" value="<?php echo number_format($this->session->userdata('SlamEstimate'),2)?>">
            <input type="hidden" id="estimate-slam-id" class="form-control" value="<?php echo $this->session->userdata('SlamID')?>">
          </div>
        </div>
        <div class="form-group form-group-custom">
          <button class="btn-estimate" type="button"> Update </button>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
<?php
include 'slamJtableJs.php'
?>
