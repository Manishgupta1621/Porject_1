<?php //pr($UserSubscriptionInfo);?>

<div class="container custmWrper">
<div class="col-md-100">
  <div class="col-md-100 margin-top-10">
    
    <div class="table-responsive cstmDashboardTable">
      <div>
        <p class="succeess" id='friend_request_succeess_msg'></p>
      </div>
      <?php if($this->session->flashdata('subscription_message')){ ?>
      <div><?php echo '<p class="succeess">' .$this->session->flashdata('subscription_message').'</p>'; ?></div>
      <?php } ?>
      
      <h2 class="title"><span>Subscription Log</span></h2>
      <table class="table table-striped custab mobiletable">
        <thead>
          <tr>
            <th>Plan Name</th>
            <th>Price</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Location</th>
            <th>Keys</th>
          </tr>
        </thead>
        <tbody id=''>
          <?php 
			
				if(isset($UserSubscriptionInfo) && count($UserSubscriptionInfo)>0 && is_array($UserSubscriptionInfo)){
				$i = 1;
				foreach($UserSubscriptionInfo as $record){ ?>
          <tr>
            <td><?php echo $record['Name'];?></td>
            <td>$<?php echo $record['Price'];?></td>
            <td><?php echo mdate($this->config->item('dateFormatString'),strtotime($record['StartDate']));?></td>
            <td><?php echo mdate($this->config->item('dateFormatString'),strtotime($record['EndDate']));?></td>
            <td><?php echo $record['LocationLimit'];?></td>
            <td><?php echo $record['KeyLimit'];?></td>
          </tr>
          <?php }
				
				}else { ?>
          <tr>
            <td colspan="6" align="center">No Record(s) found.</td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</div>
<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<script>
	function ajaxindicatorstart(text){
	if(jQuery('body').find('#resultLoading').attr('id') != 'resultLoading'){
		jQuery('body').append('<div id="resultLoading" style="display:none"><div><img src="<?php echo SITE_THEME;?>default/assets/img/ajax-loader.gif"><div>'+text+'</div></div><div class="bg"></div></div>');
		}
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
</script>