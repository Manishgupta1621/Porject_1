<div class="modal-dialog">
<div class="modal-content">
			<div class="modal-header">
				<button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
				<h4 id="myModalLabel" class="modal-title">New Key Request</h4>
				<p id="key_status_succeess_msg" class="success_jc_msg"></p>
			</div>
 <div class="modal-body">
  <table class="table zredstyle mobiletable"> <thead>
    <tr>
		<th >Company Name</th>		
		<th>Issued By</th>		
		<th >Action </th>
    </tr>
    </thead>
    <tbody id="key_request_list">
        
        
		<?php if(isset($getKeyList) && count($getKeyList)>0 && is_array($getKeyList)){
				foreach($getKeyList as $record){ ?>
			<tr>	          
	         	 <td >   <?php echo $record['CompanyName'];?></td> 
				  <td >   <?php echo $record['IssuedByName'];?></td> 
				  <td class="business-card-list-action">
					<a class="btn-small-black bg2" onclick="ActionkeyRequest(<?php echo $record['ID']?>,'approve')" href="javascript:void(0)"> Approve</a>
					<a class="btn-small-black bg" onclick="ActionkeyRequest(<?php echo $record['ID']?>,'reject')" href="javascript:void(0)"> Reject</a>
					</td>
	       
	        </tr>
			<?php } }else { ?>
				<tr class="no_data_found">
	          <td class="text-success" colspan="8" align="center" style="text-align:center">No Records found in database </td>
	        </tr>
			<?php } ?>
    </tbody>
</table></div>
<div id="orderModal" class="modal hide fade" role="dialog" aria-labelledby="orderModalLabel" aria-hidden="true">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
         <h3>Order</h3>

    </div>
    <div id="orderDetails" class="modal-body"></div>
    <div id="orderItems" class="modal-body"></div>
    <div class="modal-footer">
        <button class="btn" data-dismiss="modal" aria-hidden="true">Close</button>
    </div>
</div>
	<div class="modal-footer">
										
				
			</div>
	</div>
	
	<script type="text/javascript">
function ActionkeyRequest(id,status){
		
		url =  "<?php echo site_url('activity/change_key_status');?>";
			
		$.ajax({
			type: "POST",
			url:url,
			dataType: "json",
			data: {company_key_id : id,requeststatus:status},
			success: function(resp){
					
						var trHTML = '';
						$.each(resp, function (i, item) {
							trHTML += '<tr><td>' + item.CompanyName + '</td><td>' + item.IssuedByName + '</td><td><a class="btn blackbtn btn-action" href="javascript:void(0)" onclick="ActionkeyRequest('+ item.ID +',\'approve\')" > Approve</a> <a href="javascript:void(0)" class="btn redbtn btn-action" onclick="ActionkeyRequest('+ item.ID +',\'reject\')" > Reject</a></td></tr>';
							
							
						});
						if(trHTML==""){
									trHTML +='<tr><td colspan="3">No record(s) found</td></tr>';
								}
						$('#key_request_list').html(trHTML);
					
					if(status=='approve'){
						$('#key_status_succeess_msg').text("Approved successfully!");
						window.location.reload();
					}else if(status=='reject'){
						$('#key_status_succeess_msg').text("Rejected successfully!");
					}
				
				}	
			});
		
	}
	function ajaxindicatorstart(text){
		if(jQuery('body').find('#resultLoading').attr('id') != 'resultLoading'){
		jQuery('body').append('<div id="resultLoading" style="display:none"><div><img src="<?php echo SITE_THEME;?>default/assets/img/ajax-loader.gif"><div>'+text+'</div></div><div class="bg"></div></div>');		}
		jQuery('#resultLoading').css({
			'width':'100%',
			'height':'100%',
			'position':'fixed',
			'z-index':'10000000',
			'top':'0',
			'left':'0',
			'right':'0',			'bottom':'0',
			'margin':'auto'
		});
		jQuery('#resultLoading .bg').css({			'background':'#000000',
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
  jQuery(document).ajaxStart(function () {	  //show ajax indicator
		ajaxindicatorstart('loading data.. please wait..');
  }).ajaxStop(function () {	  //hide ajax indicator
		ajaxindicatorstop();
  });
	</script>