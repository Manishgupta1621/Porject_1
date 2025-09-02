<?php if($this->session->userdata('UserRoleID')!=USER_ROLE_ADMINISTRATOR) { ?>
		<div class="activity_block">
            <div class="col-md-100">
            <div class="actionSection">
		<div class="borderHolder">
			<div class="borderRedRight"></div>
			<span class="glyphicon glyphicon-time glyphiconCstm"></span>
		</div>
		<div class="actionName">
			<h3>Subscription </h3>
		</div>
	</div>
            <table class="table table-striped custab">
				<tr><td align="left" colspan="2">
				Subscription Plan  : <?php 
				if($this->session->userdata('UserRoleID')==USER_ROLE_FREE_USER){
				echo getUserRoleName($this->session->userdata('UserRoleID'));
				}else { echo $UserSubscription['Name']; };?> 
			
				
				</td></tr>
				<tr><td align="left" colspan="2">
				Subscription Price : $<?php  if($this->session->userdata('UserRoleID')==USER_ROLE_FREE_USER){ echo '0.00'; } else { echo $UserSubscription['Price']; };?>/Month 
			
				
				</td></tr>
				<?php if($this->session->userdata('UserRoleID')!=USER_ROLE_FREE_USER){ ?>
				<tr><td align="left" >
				Subscription End Date : <?php echo mdate($this->config->item('dateFormatString'),strtotime($UserSubscription['EndDate']));?> 
				</td><td align="right">
				<a href="<?php echo site_url('dashboard/manage');?>" >Manage</a>
				</td></tr>
				<?php } ?>	
              
			</table>
			
			</div>		
			
        </div>
		<?php } ?>