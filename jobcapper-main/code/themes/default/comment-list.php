<?php //pr($this->session->userdata);?>
<div class="container custmWrper">
<div class="col-md-100 margin-top-10">	
	<div class="actionSection">
		<div class="borderHolder">
			<div class="borderRedRight"></div>
			<span class="glyphicon glyphicon-tasks glyphiconCstm"></span>
		</div>
		<div class="actionName">
		
		
			<h3>TASK - <?php echo $taskDetail['Name'];?> </h3>
				
			</div>
			 <div class="wright_btn">	<a id="row_modal_1" href="#" class="open-AddDialog btn bluebtn btn-primary btn-xs pull-left" data-id="Salesperson" data-toggle="modal" data-target="#myModal_1"> Write Comment</a></div>
			
		</div>      
	</div>    

    <div class="clear"></div>    
	
    <div class="user_comment_blog" id="user_comment_box_task">
	<?php if(isset($taskNoteDetail) && count($taskNoteDetail)>0 && is_array($taskNoteDetail)){
					
				foreach($taskNoteDetail as $record){ ?>
        
        <div class="media">
      <div class="media-left">
        <a href="#"><i class="fa fa-user"></i></a>
      </div>
      <div class="media-body">
        <h4 class="media-heading"><?php echo $record['Username'];?></h4>
        <span class="date">Date: <?php echo mdate($this->config->item('dateFormatString_US'),strtotime($record['CreatedAt']));?></span>
        <div class="clear"></div>
        <p><?php echo $record['Note'];?></p>
      </div>
    </div>
	<?php } }?>
       
        
        
		
        </div>
		<div>&nbsp;</div>
		 
	
    
</div>




</div>



<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
            <h4 id="myModalLabel" class="modal-title">Write Comment</h4>
         </div>
         <div class="modal-body">
            <form role="form" data-toggle="validator">
			<input type="hidden" name="task_id" id="task_id" value="<?php echo $task_id;?>" >
               <div class="row">
				  
				  <div class="form-group" id="comment_section">
                     <label>Comment<span class="color-red">*</span></label>
                     <textarea class="form-control" name="task_comment" id="task_comment" placeholder="Comments"  ></textarea>  
                     <div class="help-block with-errors"></div></div>
               </div>
              
            </form>
         </div>
         <div class="modal-footer">
            <input class="btn btn-success mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
            <input class="btn btn-success mrg_btn_top" type="button" value="Save" id="QuickAddSave">    
         </div>
      </div>
   </div>
   </div>


</div>
<script type="text/javascript">

$(document).ready(function (){
  	$(document).on("click", ".open-AddDialog", function () {
  			$("#task_comment").val('');
	});
	$('#QuickAddSave').click( function() {
			var task_comment = $("#task_comment").val();
			var task_id = $("#task_id").val();
      		$.ajax({    type: "POST",
          				url:  "<?php echo site_url('dashboard/save_comment');?>",
          				data: {task_id:task_id,task_comment:task_comment},
          				dataType: "json",					
          				success: function(resp){					
								var trHTML = '';
								$.each(resp, function (i, item) {
									trHTML += '<div class="media"><div class="media-left"><a href="#"><i class="fa fa-user"></i></a></div><div class="media-body"><h4 class="media-heading">'+item.Username+'</h4><span class="date">Date:'+item.CreatedAt+'</span><div class="clear"></div><p>'+item.Note+'</p></div></div>';
								});								
								$('#user_comment_box_task').html(trHTML);				
						}
					});
			  
			$('#myModal_1').modal('hide');
			
      		//e.preventDefault();
		});
  });
  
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