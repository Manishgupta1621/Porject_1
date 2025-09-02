<?php //pr($_SERVER); 

$showSearchForm = 0;

if(isset($_GET['submit']) && $_GET['submit']!=""){

	$showSearchForm = true;

}

$showSearchFormBottom = 0;

if(isset($_GET['submitBottom']) && $_GET['submitBottom']!=""){

	$showSearchFormBottom = true;

}

?>

<!--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js" type="text/javascript"></script>-->

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>

<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css" >

<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script>

<script type="text/javascript">

function moveScroll(){
    var scroll = $(window).scrollTop();
    var anchor_top = $("#vendorpagetop").offset().top;
    var anchor_bottom = $("#bottom_anchor").offset().top;
    if (scroll>anchor_top && scroll<anchor_bottom) {
    clone_table = $("#clone");
    if(clone_table.length == 0){
        clone_table = $("#vendorpagetop").clone();
        clone_table.attr('id', 'clone');
        clone_table.css({position:'fixed',
                 'pointer-events': 'none',
                 top:0});
        clone_table.width($("#vendorpagetop").width());
        $("#table-container").append(clone_table);
        $("#clone").css({visibility:'hidden'});
        $("#clone thead").css({visibility:'visible'});
    }
    } else {
    $("#clone").remove();
    }
}
$(window).scroll(moveScroll);

	$(function(){

		var showSearch = '<?php echo $showSearchForm;?>';

		if(showSearch==1){

			$( "#SearchFormArea" ).show();

			$( ".advance-search" ).hide();

		}else{

			$( "#SearchFormArea" ).hide(); 

		}

		$( "#SearchFormShow, .shprc" ).click(function() {

			$( "#SearchFormArea" ).slideToggle( "slow" );

				$( ".advance-search" ).slideToggle("slow" );

		});

		$( "#SearchFormHide, .shprc,.SearchCancel" ).click(function() {

			$( "#SearchFormArea" ).slideToggle( "slow" );

			if(showSearch==0){

				$( ".advance-search" ).slideToggle("slow" );

			}else{

				$( ".advance-search" ).slideDown();

			}		

		});

		

		//Bottom Search Form 

		

		var showSearchBottom = '<?php echo $showSearchFormBottom;?>';

		if(showSearchBottom==1){

			$( "#SearchFormAreaBottom" ).show();

			$( ".advance-search-bottom" ).hide();

		}else{

			$( "#SearchFormAreaBottom" ).hide(); 

		}

		

		$( "#SearchFormShowBottom" ).click(function() {

			$( "#SearchFormAreaBottom" ).slideToggle( "slow" );

				$( ".advance-search-bottom" ).slideToggle("slow" );

				  $('html,body').animate({

						scrollTop: $("#SearchFormBottom").offset().top},

						'slow');

		});

		

		$( "#SearchFormHideBottom, .shprc,.SearchCancelBottom" ).click(function() {

			$( "#SearchFormAreaBottom" ).slideToggle( "slow" );	

			if(showSearchBottom==0){

				$( ".advance-search-bottom" ).slideToggle("slow" );				

			}else{

				$( ".advance-search-bottom" ).slideDown();

			}

		});

		//End Search Bottom Form

		

		$('.first_name').autocomplete({

				

			source: function( request, response ) {

				$.ajax({

					url : '<?php echo site_url('client/autocomplete');?>',

					dataType: "json",

					method: 'post',

					data: {

					   client_first_name: request.term,

					   

					},

					 success: function( data ) {

						 response( $.map( data, function( item ) {

							 

							return {

								label: item.Name,

								value: item.FirstName ,

								data : item

							}

						}));

					}

				});

			},

				autoFocus: true,	      	

				minLength: 0,

				select: function( event, ui ) {

					/*$('.search_first_name').val(ui.item.data.FirstName);

					$('.search_last_name').val(ui.item.data.LastName);*/

					$('.last_name').val(ui.item.data.LastName);		

					

					

				}     	

	    });

		

		

		

		$('.last_name').autocomplete({

				

			source: function( request, response ) {

				$.ajax({

					url : '<?php echo site_url('client/autocomplete');?>',

					dataType: "json",

					method: 'post',

					data: {

					   client_last_name: request.term,

					   

					},

					 success: function( data ) {

						 response( $.map( data, function( item ) {

							 

							return {

								label: item.LastName + ' ' + item.FirstName,

								value: item.LastName ,

								data : item

							}

						}));

					}

				});

			},

				autoFocus: true,	      	

				minLength: 0,

				select: function( event, ui ) {

					/*$('.search_first_name').val(ui.item.data.FirstName);

					$('.search_last_name').val(ui.item.data.LastName);	*/

					$('.first_name').val(ui.item.data.FirstName);

				

					

				}     	

	    });

		

		

		 $('.client_name').autocomplete({



		source: function( request, response ) {



  		$.ajax({



  			url : '<?php echo site_url('client/autocomplete');?>',



  			dataType: "json",



  			method: 'post',



			data: {



			   clientname: request.term,



			},



			 success: function( data ) {



				 response( $.map( data, function( item ) {



					return {



						label: item.Name  ,



						value: item.Name ,



						data : item



					}



				}));



			}



  		});



  	},







		autoFocus: true, 



		minLength: 0,



		select: function( event, ui ) {	



			$('.client_name').val(ui.item.data.Name);

			$('.client').val(ui.item.data.ClientID);		



			}	



		});

		

	});

		 

	function deleteItem(totaljob, total_payment) {			

			if(total_payment==''){				

				total_payment = '0';

			}			

			var msg = " This client has "+totaljob + " job(s) and  "+total_payment+ " payment(s) ";

			if (confirm("Are you sure you want to delete this client?"+msg)) {

			return true;

			}



			return false;



	}

		</script>

<div id="vendorpage">

  <div class="maintopbg clientsbg1">

    <div class="container text-center">

      <div class="page-name-display">

        <h2>Client <strong>Management</strong></h2>

      </div>
	  <?php if($_GET['debug']==1){ ?>
      <div class="text-left page-name-btns">

        <input type="button" name="SearchFormShow" id="SearchFormShow" value="Advanced Search" class="btn redbtn btn-action">

      </div>
	  <?php } ?>
      <div class="clear invis"></div>

    </div>

  </div>

  <div class="custom-change-width">

    <div class="add_deletepaging col-md-100 postnRelatve">

      <?php include 'searchclientform.php' ; ?>

    </div>

  </div>

  <div class="container text-center">

    <div class="table-responsive">

      <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>

      <div class="clear invis">&nbsp;</div>

      <div class="row text-right margin-bottom-11 ">

        <?php include 'quicksearch.php';?>

        <div class="row top-margin">

          <div class="col-sm-16" style="text-align:left"><div class="pagination-custom"><?php echo $paginglinks;?></div></div>
		 <?php if($_GET['debug']==1){ ?>
          <div class="col-sm-68 btn_group_top_job" style="text-align:center">

            <div class="aplhaAbhtsSort">

              <?php 

	foreach (range('A', 'Z') as $char) { 

	$seletedAlphaclass = 'Alpha';

			if($this->input->get('keyword')==$char){

				$seletedAlphaclass ="Alphaactive";

			}

	?>

              <a href="<?php echo site_url('client-management'.$SearchPaging."&keyword=".$char);?>" class="<?php echo $seletedAlphaclass;?>"><?php echo $char;?></a>

              <?php };?>

            </div>

          </div>
		  <?php } ?>
          <div class="col-sm-16" style="text-align:right"><div class="display_paging "><?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?></div></div>

        </div>

      </div>

      <div class="table-responsive top-margin">

  <div id="table-container">
        <div class="row people-list-row job_row_list_first">
				<div class="col-md-4 col-xs-3"></div>
				<div class="col-md-16 person_header col-xs-49"><a class="jc_black_link" href="<?php echo site_url('client-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" > Client

                <?php if($sortOrderName=='asc' &&  $showCursorName=='on' ) { ?>

                <i class="fa fa-sort-asc text-right"></i>

                <?php } elseif($sortOrderName=='desc' &&  $showCursorName=='on' ) {  ?>

                <i class="fa fa-caret-up"></i>

                <?php } else {} ?>

                </a></div>

              <div class="col-md-30 person_header col-xs-49"><a class="jc_black_link" title="Click to Sort By Name" > Details

                <?php if($sortOrderEmail=='asc' &&  $showCursorEmail=='on' ) { ?>

                <i class="fa fa-sort-asc text-right"></i>

                <?php } elseif($sortOrderEmail=='desc' &&  $showCursorEmail=='on' ) {  ?>

                <i class="fa fa-caret-up"></i>

                <?php } else {} ?>

                </a></div>

              <div class="col-md-17 person_header col-xs-49"><a class="jc_black_link" href="<?php echo site_url('client-management'.$SearchPaging.'&sortfield=jobs&sortorder='.$sortOrderjobs);?>" title="Click to Sort By Name" > Jobs <?php if($sortOrderjobs=='asc' &&  $showCursorjobs=='on' ) { ?> <i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderjobs=='desc' &&  $showCursorjobs=='on' ) {  ?><i class="fa fa-caret-up"></i><?php } ?></a></div>
				<div class="col-md-17 person_header col-xs-49"><a class="jc_black_link" href="<?php echo site_url('client-management'.$SearchPaging.'&sortfield=jobs&sortorder='.$sortOrderjobs);?>" title="Click to Sort By Name" > Job List <?php if($sortOrderjobs=='asc' &&  $showCursorjobs=='on' ) { ?> <i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderjobs=='desc' &&  $showCursorjobs=='on' ) {  ?><i class="fa fa-caret-up"></i><?php } ?></a> </div>
			
              <div class="col-md-16 person_header col-xs-49" style="min-width:175px;text-align:right;">Action</div>

            </div>

          
            <?php 

		

		if(isset($clientRecords) && $clientRecords!="") {

			foreach($clientRecords as $record){

		?>
            <div class="row people-list-row">
			<div class="col-md-4 col-xs-12"> 
			<div class="people_circle"> 
			<?php 
			echo strtoupper(substr($record['FirstName'],0,1).substr($record['LastName'],0,1));
			?>
			</div>
			</div>
			
            <!--'client/view/'.$record['ClientID'] Changed to edit client " " hlink - Changed view link to job link, added privilege check - Robert JobCapper -->
			<?php 
				//if(check_privileges('edit-client')==true){ ?>
			<div class="col-md-16 col-xs-42" onclick="selectRow('<?php echo $record['ClientID'] ?>')" id="<?php echo $record['ClientID'] ?>" ><a href="<?php echo site_url('edit-client');?>/<?php echo $record['ClientID']?>"> <?php echo $record['FirstName'] . ' '.$record['LastName'];?></a> 
			  <?php /*}*/ ?>
			  <div class="number_div">
			  <?php  
			  if($record['Number']!=""){
			  if($record['AreaCode']!=""){
				  echo '('.$record['AreaCode'].')-';
			  }
			  echo $record['Number'];
			  }
			  ?>
			  </div>
			</div>
			
			<div class="col-md-30 col-xs-46" id="<?php echo $record['ClientID'] ?>">
			<span class="addressDisplaydtls">
			<?php 
			$vendoraddress = ($record['AddressLine1']!=''?$record['AddressLine1'].', ':'').($record['City']!=''?$record['City'].', ':'').($record['State']!=''?$record['State'].', ':'').($record['Zip']!=''?$record['Zip'].', ':'');
			if(strlen($vendoraddress)>20){
			echo substr($vendoraddress,0,20).'...';
			}else{
			echo $vendoraddress;
			}
			?></span>
			<div class="mailsection"><?php echo mailto($record['Email'], $record['Email']); ?>
			</div>
			</div>

            <div class="col-md-17 col-xs-50 hidden-xs" id="<?php echo $record['ClientID'] ?>"><?php  if($record['TotalJob']==1){ echo '<a target="_blank" href="'.site_url('view-job/'.$record['JobBaseID']).'">'.$record['TotalJob'].' Job </a>'; }elseif($record['TotalJob']>1){ echo '<a target="_blank" href="'.site_url('jobs?client='.$record['ClientID'].'&submit=Search').'">'.$record['TotalJob'].' Jobs </a>'; }else { echo $record['TotalJob'].' Jobs'; }?></div>

            <div class="col-md-17 col-xs-50 hidden-xs" class="text-success" >
			  
			</div>

            <div class="col-md-16 col-xs-50 hidden-xs action_height outerOfaction" style="vertical-align: middle;text-align:right;" >
			<div class="innerOfaction">
              <?php 
				if(check_privileges('edit-client')==true){ ?>
				<!--  
					@Developer: Ahan
					@Method: from index.php
					@Params: 
					@Creation Date: 10/29/2018
					@Description: open edit mode in new tab.
				-->
                <a href="<?php echo site_url('edit-client');?>/<?php echo $record['ClientID']?>" class="fa fa-edit table_ico yellow_ico editAction" target="_blank" title="Edit Client"></a>
                <?php } ?>

                <?php 
				if(check_privileges('delete-client')==true){ ?>

                <a href="<?php echo site_url('client/delete');?>/<?php echo $record['ClientID']?>" class="fa fa-close table_ico red_ico deleteAction" title="Delete Client" onclick="return deleteItem('<?php echo $record['TotalJob'];?>','<?php echo $record['TotalPayment'];?>');"></a>

                <?php } ?>

                <?php  if(check_privileges('add-job')==true){ ?>

                <a target="_blank" href="<?php echo site_url('client/addjob?client='.$record['ClientID']);?>" class="table_ico orange_ico typcn typcn-document-add" title="Add Job"></a>

                <?php } ?>
				</div>
                <div class="clear"></div></div>

            </div>

            <?php } }else { ?>
			<div class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </div>
            <?php } ?>

<div id="bottom_anchor"></div>
      </div>
      </div>

      <div class="top-margin">

        <div class="col-sm-16" style="text-align:left"><div class="pagination-custom"><?php echo $paginglinks;?></div></div>
		<?php if($_GET['debug']==1){ ?>
        <div class="col-sm-68 btn_group_top_job" style="text-align:center">

          <div class="aplhaAbhtsSort">

            <?php 

	foreach (range('A', 'Z') as $char) { 

	$seletedAlphaclass = 'Alpha';

			if($this->input->get('keyword')==$char){

				$seletedAlphaclass ="Alphaactive";

			}

	?>

            <a href="<?php echo site_url('client-management'.$SearchPaging."&keyword=".$char);?>" class="<?php echo $seletedAlphaclass;?>"><?php echo $char;?></a>

            <?php };?>

          </div>

        </div>
		<?php } ?>
        <div class="col-sm-16" style="text-align:right"><div class="display_paging "><?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?></div></div>

      </div>

    </div>
    <div class="clear"></div>
    <div class="row add_deletepaging martop actionCstm postnRelatve">

      <div class="col-md-100 advance-search top-margin">
		<?php if($_GET['debug']==1){ ?>
        <input type="button" name="SearchFormShowBottom" id="SearchFormShowBottom" value="Advanced Search" class="btn redbtn smallbtn btn-action"/>
		<?php } ?>

        <?php if(check_privileges('Add-Client')==true){ 

		if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>

        <a id="row_modal_1" target="_blank" href="#" onclick="ShowFreeUserLimitMessage('Client')" class="pull-right btn greenbtn btn-action" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add Client</a>

        <?php }else{ ?>

        <a target="_blank" href="<?php echo site_url('add-client');?>" class="pull-right btn greenbtn smallbtn btn-action">Add Client</a>

        <?php } } ?>

      </div>

      <?php include 'searchclientformbottom.php';?>

    </div>

  </div>

</div>

</div>

<script>

$(document).ready(function(){ 

	  $('[data-toggle="tooltip"]').tooltip(); 





$(".cleintListTable td").click(function(){

	 var cid = $(this).attr('id');	 

	 if(cid!="" && cid!=undefined) {

		  window.location='<?php echo site_url('client/view/');?>'+'/'+cid;

	 }

});



});

</script> 

<!-- Free User Add Limit -->

<div class="modal fade" id="myModal_Add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> </div>

