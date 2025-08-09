<script>

function deleteKey(KeyID) {



		if (confirm("Are you sure you want to delete this key?")) {

				jQuery(document).ajaxStart(function () {   		

					ajaxindicatorstart('loading data.. please wait..');

				}).ajaxStop(function () {

					ajaxindicatorstop();

				});

			$.ajax({

					type: "POST",

					url:  "<?php echo site_url('dashboard/deletekey');?>",

					data: {KeyID : KeyID},

					dataType: "json",

					success: function(resp){	

					var trHTML = '';

					i = 1

						$.each(resp.KeyRecords, function(a, item) {

							if(i == '0'){

								i = 1;

							}

							

							if(item.Username == '' || item.Username == null){

								Uname = 'Not assigned';

							}else {

								Uname = item.Username

							}

							if(item.CompanyName == '' || item.CompanyName == null){

								companyName = '';

							}else {

								companyName = item.CompanyName

							}



								

							

								trHTML += '<tr><td>' + i + '</td><td>'+Uname+'</td><td>'+companyName+'</td><td >';

								

								if(item.IssuedTo!="" && item.IssuedTo!=null){

									trHTML += '<a href="javascript:void(0)" onclick="ChangeKey('+item.BusinessCardUserID+','+item.CompanyKeyID+')"  id="'+item.BusinessCardUserID+'-key_permission" class="" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Change Key</a>';

								}

								

								

								trHTML +='<a href="javascript:void(0)" onclick="deleteKey('+item.KeyID+')">Delete Key</></td></tr>';

							i++;

							i++;

						

						});

							$('#key_available_list').html(trHTML);

							$("#key_status_succeess_msg").html("key record(s) deleted sucessfully")

					}

				});

		}

		return false;

	}

	

	function ChangeKey(to_user_id,CompanyKeyID){

				$.ajax({

					type: "POST",

					url:  "<?php echo site_url('cards/change_key_permission');?>",

					data: {from_user_id : <?php echo $this->session->userdata('user_id');?>,to_user_id:to_user_id,CompanyKeyID:CompanyKeyID},	

					success: function(resp){

					

					//	alert("ddd");

						$('#myModal_1').html(resp).modal();	

						$('.modal-dialog').css('width', '1000px');

					}	

				});

				$('.iconcard_give_key').hide();



	}



</script>



<div class="container custmWrper">

  <div class="col-md-100">

    

    <div class="col-md-2 margin-top-10"></div>

    <div class="col-md-48 margin-top-10">

      <h2 class="title title_red text-right"><span>Keys</span><a class="btn greenbtn" href="#"><i aria-hidden="true" class="fa fa-plus"></i>&nbsp; Add Key</a></h2>

      <div class="table-responsive cstmDashboardTable">

        <div>

          <p class="succeess" id='key_status_succeess_msg'></p>

        </div>

        <table class="table table-striped custab mobiletable">

          <thead>

            <tr>

              <th>S.no</th>

              <th>Issued To</th>

              <th>Company</th>

              <th >Action </th>

            </tr>

          </thead>

          <tbody id="key_available_list">

            <?php

//pr($getCompanyKeys);die;

				if(isset($getCompanyKeys) && count($getCompanyKeys)>0 && is_array($getCompanyKeys)){

				$i = 1;

				foreach($getCompanyKeys as $record){ ?>

            <?php if($record['FirstName'] != ''){ ?>

            <tr>

              <td><?php echo $i;?></td>

              <td><?php if($record['FirstName'] == ''){ echo 'Not assigned';} else { echo $record['FirstName']." ".$record['LastName']; } ?></td>

              <td><?php echo $record['CompanyName'];?></td>

              <td ><?php if($record['IssuedTo']!="" && $record['IssuedTo']!=NULL) { ?>

                <a href="javascript:void(0)" onclick="ChangeKey('<?php echo $record['BusinessCardUserID'];?>','<?php echo $record['CompanyKeyID'];?>')"  id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="fa fa-key table_ico yellow_ico editAction" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1" title="Change Key"></a>

                <?php } ?>

                <a class="fa fa-key table_ico red_ico editAction" href="javascript:void(0)" onclick="deleteKey(<?php echo $record['KeyID'];?>)" title="Delete Key"></a></td>

            </tr>

            <?php } ?>

            <?php $i++; } }else { ?>

            <tr class="no_data_found">

              <td colspan="4">No Keys available.</td>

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