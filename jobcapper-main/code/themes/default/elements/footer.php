<div class="modal fade" id="myModal_makepayment" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
				<h4 id="myModalLabel" class="modal-title"></h4>
			</div>
			<div class="modal-body">
			<?php 
			if ($this->session->userdata('UserRoleID') == USER_ROLE_FREE_USER) { ?>
				You(<?php echo $this->session->userdata('useremail'); ?>) have an outstanding balance of $<?php echo number_format($this->session->userdata('makePaymentAmount'), 2); ?> due. Please <a href="<?php echo site_url('pricing');?>" class="">Reactivate Subscription</a>
			<?php } else { ?>
				You have an outstanding balance of $<?php echo number_format($this->session->userdata('makePaymentAmount'), 2); ?> due as of the 1st. Please verify your payment soon or your service may be interrupted. Please check and update your payment details on the <a href="<?php echo site_url('pricing');?>" class="">Pricing Page</a>
			<?php } ?>
			</div>
		</div>
	</div>
</div>

<?php

	if (!empty($this->session->userdata('user_id'))) {
		// echo $this->session->userdata('totalRecords'); die;
		echo '<div class="total_records"><div class="container">Total No. Of Records '. $this->session->userdata('totalRecords') . '</div></div>';
	}
?>
<?php // echo $this->session->userdata('makePaymentMessage'); ?>

<!-- *********** -->


<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/dist/css/bootstrap-multiselect.css" type="text/css">


<footer id="footer" class="top-space"> <a href="#" class="scrollup"><i class="fa fa-long-arrow-up"></i></a>

  <div class="footer2">

    <div class="container">

      <div class="">

        <?php if($this->session->userdata('user_id') != '') { ?>

        <div class="feedback-bottom"><a href="javascript:void( window.open('//www.formpl.us/form/0B7TjfT0-V6vCSUk0SlBITHZpZnc/', 'blank','scrollbars=yes,toolbar=no,width=700,height=600'))">Give Feedback</a></div>

        <?php } ?>

        <div class="col-md-100 widget">

          <div class="widget-body">

            <p class="footer-copy-text"><span class="copyright-text">Copyright 2016,</span>

             <img src="<?php echo SITE_THEME;?>default/assets/images/footer-logo.png" width="140px" alt="" /><i>&nbsp;LLC</i>

             <span class="versionDetails">Version 0.10

              <?php 

	if($this->session->userdata('desktop')==true){ ?>

              <a href="<?php echo site_url('home/swaptheme/mobile');?>" class="">Mobile View</a>

              <?php }else { ?>

              <span class="desktop-view"><a href="<?php echo site_url('home/swaptheme/desktop');?>" class="">| Desktop View</a></span>

              <?php }   ?>

             

              </span> </p>

          </div>

        </div>

      </div>

    </div>

  </div>

  

</footer>
<script src="<?php echo SITE_THEME;?>default/assets/wizard-plugin/bootstrap/js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){
	var checkSession = '<?php echo $this->session->userdata('makePaymentMessage'); ?>';
	if (checkSession != '') {
		$('#myModal_makepayment').modal();
	}
});

$(document).ready(function(){
	if($(document).width()>768){

		$('#table-container .row').each(function(){

		console.log($(document).width());
			$(this).find('.action_height').css("height",$(this).height());
		});
	}
});

</script>

<script type="text/javascript"> 
$(document).ready(function(){
	$(document).bind("mobileinit", function () {
        // jQuery Mobile's Ajax navigation does not work in all cases (e.g.,
        // when navigating from a mobile to a non-mobile page), especially when going back, hence disabling it.
        $.extend($.mobile, {
            ajaxEnabled: false
        });
    });
});
	
</script>

<?php
  include('themes/default/assets/js/navigationJs.php');
?>
<!--script src="<?php //echo SITE_THEME;?>default/assets/js/responsive-tabs.js" type="text/javascript"></script--> 


<script>
	
// $(document).ready(function(){
     
//       var jobStatus = "<?php echo $this->input->post('jobStatus'); ?>";     
//       if(jobStatus && $('#job_status_modal').length){
//         alert($('#job_status_modal').val());
//         $('#job_status_modal').val(jobStatus.trim().toString());
//         alert($('#job_status_modal').val());
//       }
//   });
</script>