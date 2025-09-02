<?php 

$showSearchForm = 0;

if(isset($_GET['submit']) && $_GET['submit']!="" && $_GET['formtype']!="bottom"){

	$showSearchForm = true;

	}

$showSearchFormBottom = 0;

if(isset($_GET['submit']) && $_GET['submit']!="" && $_GET['formtype']=="bottom"){

	$showSearchFormBottom = true;

}

?>

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-1.10.2.js"></script>

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.js"></script>

<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css"/>

<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css"/>

<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script>

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script type="text/javascript">
	
	 $(function(){
			$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
			$(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: ' $'});
			$("#statustxt").val('');
		});
	</script>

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


// Datepicker Popups calender to Choose date.

	$(function() {		$("#start_date").datepicker();

		$( "#start_date" ).datepicker( "option", "dateFormat", "dd/mm/y" );

		$("#end_date").datepicker();

		$( "#end_date" ).datepicker( "option", "dateFormat", "dd/mm/y" );

	});

	$(function(){		var showSearch = '<?php echo $showSearchForm;?>';

		var showSearchBottom = '<?php echo $showSearchFormBottom;?>';

		if(showSearch==1){

			$( "#SearchFormArea" ).show();

			$( ".advance-search" ).hide();

		}else{

			$( "#SearchFormArea" ).hide();

		}





	$( "#SearchFormShow, .shprc" ).click(function() {



			$( "#SearchFormAreaBottom" ).slideToggle( "slow" );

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

		if(showSearchBottom==1){

			$( "#SearchFormAreaBottom" ).show();

			$( ".advance-search-bottom" ).hide();

			$( ".SearchFormAreaBottom2" ).hide();

		}else{

			$( "#SearchFormAreaBottom" ).hide();

			$( ".SearchFormAreaBottom2" ).hide();

		}



		$( ".shprc,.SearchCancelBottom" ).click(function() {

			

				$( "#SearchFormAreaBottom" ).slideToggle( "slow" );

					$( ".advance-search-bottom" ).slideToggle("slow" );

					$('html,body').animate({

							scrollTop: $("#JobsSearchFormBottom").offset().top},

							'slow');

			

		});

		$( ".searchjobFormSecond input#SearchFormShowBottom" ).click(function() {

			//$( ".SearchFormAreaBottom2" ).hide();

				$( "#SearchFormAreaBottom" ).slideToggle( "slow" );

					$( ".advance-search-bottom" ).slideToggle("slow" );

					$('html,body').animate({

							scrollTop: $("#JobsSearchFormBottom").offset().top},

							'slow');

			

		});

		$(".remove_advance div input#SearchFormShowBottom").click(function() {

		

			$( "#SearchFormAreaBottom" ).hide();

			

				$( ".SearchFormAreaBottom2" ).slideToggle( "slow");

				$('html,body').animate({

						scrollTop: $("#JobsSearchFormBottom2").offset().top},

						'slow');

			

			

				 

		});

		//SearchFormAreaBottom2



		$( "#SearchFormHideBottom, .shprc" ).click(function() {

			$( "#SearchFormAreaBottom" ).slideToggle( "slow" );	

			if(showSearch==0){

				$( ".advance-search-bottom" ).slideToggle("slow" );

			}else{

				$( ".advance-search-bottom" ).slideDown();

			}

		});

$('.job_name').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('jobs/autocomplete');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   job_name: request.term,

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

			$('.job_no').val(ui.item.data.JobNumber);	

	}		      	

  });

  



$('.job_no').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('jobs/autocomplete');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   job_no: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {

					return {

						label: item.JobNumber  ,

						value: item.JobNumber ,

						data : item

					}

				}));

			}

  		});

  	},

  	autoFocus: true, 

  	minLength: 0,

  	select: function( event, ui ) {	

		$('.job_name').val(ui.item.data.Name);		

	}	

  });











 

$('.client_first_name').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('jobs/auto_complete_client');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   client_first_name: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {

					return {

						label: item.Name  ,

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

		/*$('.job_client').val(ui.item.data.Name);	

		$('.client').val(ui.item.data.ClientID);	*/

		$('.client_last_name').val(ui.item.data.LastName);

		

	}	

  }); 

$('.client_last_name').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('jobs/auto_complete_client');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   client_last_name: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {

				 return {

						label: item.LastName + ' '+item.FirstName  ,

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

		/*$('.job_client').val(ui.item.data.Name);

		$('.client').val(ui.item.data.ClientID);	*/

		$('.client_first_name').val(ui.item.data.FirstName);

	

	}

  });



/*$(function(){



$(".jobListTable td").click(function(){

	 var cid = $(this).attr('id');	 

	 if(cid!="" && cid!=undefined) {

		  window.location='<?php echo site_url('view-job/');?>'+'/'+cid;

	 }

});

})*/









<!--Quick Search Client Name and Job# --> 
var isClicked = false;
$('.job_client_index').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('jobs/auto_complete_client');?>',

  			dataType: "json",

  			method: 'post',

			data: {
				job_client: isClicked?'':request.term,
			 },

			 success: function( data ) {

				 response( $.map( data, function( item ) {

					return {

						label: item.Name  ,

						value: item.Name ,

						data : item

					}

				}));
				isClicked = false;
			}



  		});



  	},

 	autoFocus: true, 
	minLength: 0,
  	
  	select: function( event, ui ) {	
		$('.job_client').val(ui.item.data.Name);	
		$('.client').val(ui.item.data.ClientID);		
	},
	/* create: function () {
            $(this).autocomplete(".client", '');
        }, */
	change: function (event, ui) {
         if (ui.item === null) {              
              $('#client').val('');
         }
       }	



  }).click(function (request) {
		isClicked = true;
		$('.job_client_index').autocomplete('search').addClass('dropdown_arrow_client_search');
	});



  
var isClicked = false;
$('.job_client_index_bottom').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('jobs/auto_complete_client');?>',

  			dataType: "json",

  			method: 'post',

			data: {
				job_client: isClicked?'':request.term,
			 },

			 success: function( data ) {

				 response( $.map( data, function( item ) {

					return {

						label: item.Name  ,

						value: item.Name ,

						data : item

					}

				}));
				isClicked = false;
			}



  		});



  	},

 	autoFocus: true, 
	minLength: 0,
 	
  	select: function( event, ui ) {	
		$('.job_client').val(ui.item.data.Name);	
		$('.client').val(ui.item.data.ClientID);		
	},
	 /* create: function () {
            $(this).autocomplete(".client", '');
        }, */
	change: function (event, ui) {
         if (ui.item === null) {              
              $('#client').val('');
         }
       }	



  }).click(function (request) {
		isClicked = true;
		$('.job_client_index_bottom').autocomplete('search').addClass('dropdown_arrow_client_search');
	});


$('.job_number').autocomplete({



		source: function( request, response ) {



  		$.ajax({



  			url : '<?php echo site_url('jobs/autocomplete');?>',



  			dataType: "json",



  			method: 'post',



			data: {



			   job_no: request.term,



			},



			 success: function( data ) {



				 response( $.map( data, function( item ) {



					return {



						label: item.JobNumber  ,



						value: item.JobNumber ,



						data : item



					}



				}));



			}



  		});



  	},



  	autoFocus: true, 



  	minLength: 0,



  	select: function( event, ui ) {	



		//$('.job_name').val(ui.item.data.Name);		



	}	



  });



<!--End Quick Search Client Namr and Job#-->  

  

	 });









	function deleteJob() {

		if (confirm("Are you sure you want to delete this job?")) {

		return true;

		}

		return false;

	}





	function changeJobStatus(status_id, job_id){

		jQuery(document).ajaxStart(function () {

   		//show ajax indicator

		ajaxindicatorstart('loading data.. please wait..');

		}).ajaxStop(function () {

		//hide ajax indicator

		ajaxindicatorstop();

  });	





		if (confirm("Are you sure you want to change the  job status this job?")) {

			$.ajax({

			type: "POST",

			url:  "<?php echo site_url('jobs/updatejobstatus');?>",

			data: {status_id : status_id,job_id:job_id},				

			success: function(resp){





			}

		});

		}	

	}



	



	 function jobSalePersonList(jobID){  





		$.ajax({

      type: "POST",

      url:  "<?php echo site_url('jobs/jobSalePersonList');?>",

      data: {jobID : jobID},  



      success: function(resp){

        $('#myModal_1').html(resp).modal();

       

      }

    });

   }

   

   function jobpaymentList(JobBaseEntityID,JobPreset,JobNumber,JobBaseId){  



jQuery(document).ajaxStart(function () {

   		//show ajax indicator
		//<?php echo site_url('jobs/delete/'.$record['JobBaseID']);?>
		ajaxindicatorstart('loading data.. please wait..');

  }).ajaxStop(function () {

		//hide ajax indicator

		ajaxindicatorstop();

  });	



		$.ajax({

      type: "POST",

      url:  "<?php echo site_url('jobs/paymentlist');?>",

      data: {JobBaseEntityID : JobBaseEntityID,JobPreset:JobPreset,JobNumber:JobNumber,JobBaseId:JobBaseId},  



      success: function(resp){
		
		if(resp=='deletejob'){
		
			if (confirm("Are you sure you want to delete this job?")) {

			location.href='<?php echo site_url('jobs/delete');?>/'+JobBaseId;
			
			}
		
		}else{
		
        $('#myModal_1').html(resp).modal();
		}
       // $('.modal-dialog').css('width', '70%');

      }

    });

   }

   $(function(){   

	   $("#show-hide-google-map").click(function(){

	  loadgoogleMap();

	

		if ($.trim($(this).text()) === 'Show Map') {

		

			

			$("#parent-google-map").slideDown('slow');

			

			$(this).text('Hide Map');

		} else {

			$(this).text('Show Map'); 

			$("#parent-google-map").slideUp('slow');	

		} 

			return false; 

		});

		

		

   })

	</script>

<div id="vendorpage">

  <!--<div class="container text-center" style="margin-bottom:0;"> <a id="show-hide-google-map" href="javascript:void(0)" >Show Map</a> </div>-->

  <div id="parent-google-map" style="display:none;">

    <div class="map_google_dsply" id="gmap-dropdown" style="width:100%;height:300px;"> <a id="jobCapperFullScreen" href="javascript:void(0);">Full screeen</a>

      <div class="loader_map">

        <div class="table">

          <div class="table_cell">

            <div class="three-quarters-loader"> Loading… </div>

          </div>

        </div>

      </div>

      <!--<div class="container">

<div class="ztitlesep bgblue col-md-28"><h2>Jobs Management</h2>

<input type="button" name="SearchFormShow" id="SearchFormShow" value="Advanced Search" class="btn redbtn btn-action">

</div>

<div class="clear invis"></div>col-md-40

</div>--> 

    </div>

  </div>

  <div class="custom-change-width clearfix">

    <div class="add_deletepaging row col-md-100 postnRelatve">
		
      <?php include 'searchjobform.php';
	  
	  ?>

    </div>

  </div>

  <div class="container text-center">

    <div class="adminOuter">

      <?php if($this->session->flashdata('message')){ ?>

      <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>

      <?php } ?>

      <div class="row">
      	<div class="col-sm-25">
        <div class="job_upper_btn">

          <?php if($this->input->get('showalljob')=='on') { ?>

          <!--Active Jobs Button-->

          <form name="show_active_form" id="show_active_form" method="post" action="jobs?showactives=on">

            <input type="submit" name="showactives" id="showactives" <?php if($this->input->get('showactives')=='') { echo "value='$TotalActives Active Jobs' class='redbtn nomar btn btn-action'";} ?> >

          </form>

          <?php /*<form name="show_active_form" id="show_active_form" method="post" action="<?php echo site_url('jobs');?>">

<input type="submit" name="showleads" id="showleads" value="Hide Active Jobs" class="blackbtn btn nomar btn-action" >

</form>*/ ?>

          <?php  } else { ?>

          <!--All Jobs Button-->

          <form name="show_active_form" id="show_active_form" method="post" action="jobs?showalljob=on">

            <input type="submit" name="showactives" id="showactives"  value='All Jobs' class='redbtn nomar btn btn-action' >

          </form>

          <?php } ?>

        </div>

        <div class="job_upper_btn">

          <?php if($this->input->get('showleads')=='on') { ?>

          <form name="show_lead_form" id="show_lead_form" method="post" action="<?php echo site_url('jobs');?>">

            <input type="submit" name="showleads" id="showleads" value="Hide Leads" class="blackbtn btn nomar btn-action" >

          </form>

          <?php  } else { ?>

          <form name="show_lead_form" id="show_lead_form" method="post" action="jobs?showleads=on">

            <input type="submit" name="showleads" id="showleads" <?php if($this->input->get('showleads')=='on') { echo "value='Hide Leads' class='blackbtn'";} ?> <?php if($this->input->get('showleads')=='') { echo "value='$TotalLeads Job Leads' class='redbtn btn nomar btn-action'";} ?> >

          </form>

          <?php } ?>

        </div>

        <!--Capped Jobs Button-->

        <div class="job_upper_btn">

          <?php if($this->input->get('showcappeds')=='on') { ?>

          <form name="show_lead_form" id="show_lead_form" method="post" action="<?php echo site_url('jobs');?>">

            <input type="submit" name="showleads" id="showleads" value="Hide capped" class="blackbtn btn nomar btn-action" >

          </form>

          <?php  } else { ?>

          <form name="show_lead_form" id="show_lead_form" method="post" action="jobs?showcappeds=on">

            <input type="submit" name="showcappeds" id="showcappeds" <?php if($this->input->get('showcappeds')=='') { echo "value='$Totalcappeds Capped Jobs' class='redbtn nomar btn btn-action'";} ?> >

          </form>

          <?php } ?>

        </div>
        </div>
        <div class="col-sm-50">
        	<form name="search" id="search" method="get" action="">

                <div class="clearfix col-md-60 col-sm-60 col-xs-60">

                 <div class="slider_content_row_2">

              <div class="slider_txtfield">

                  <input type="text"  class="form-control job_client_index " name="client_job" id="client_job" value="<?php echo $this->input->get('client_job');?>" placeholder ="Search By Client, Job Number" >

                  <input type="hidden" name="client" id="client" class="client" value="<?php echo $this->input->get('client');?>">

                  </div></div>

                </div>
				<div class="col-md-35 col-sm-35 col-xs-35">

                  <input type="submit" class="btn redbtn btn-action" value="Search" >
               
                </div>

                <?php /*<div class=" col-md-30 fromMrgnBtom">

      <input type="text" class="form-control job_number" name="job_number" id="job_number"  value="<?php echo $this->input->get('job_number');?>" placeholder ="Search Job#">

    </div>*/?>
				<?php if($_GET['debug']==1){?>
                <div class="col-md-35 col-sm-35 col-xs-35">

                  <input type="submit" class="btn redbtn btn-action" value="Search" >
                  <input type="button" name="SearchFormShow" id="SearchFormShow" value="Advanced Search" class="btn redbtn smallbtn btn-action">
                </div>
				<?php } ?>
              </form>
        </div>
        <div class="col-sm-25 text-right">
        	<?php if(check_privileges('Add-Job')==true){ 

			if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>

            <a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('Job')" class="btn greenbtn smallbtn btn-action" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add Job</a>

            <?php }else{ ?>

            <a href="<?php echo site_url('client/client_option?action=addjob');?>" class="btn greenbtn smallbtn btn-action">Add Job</a>

            <?php } } ?>
        </div>
      </div>

        <div class="row">

          <div class="col-sm-25">

            <div class="job_upper_btn full_area">

              <form name="job_status_form" id="job_status_form" method="get" action="">

              <div class="slider_content_row_2">

              <div class="slider_txtfield">

                <select class="form-control custom_view" name="job_status" id="job_status" onchange="this.form.submit()">

                  <option value="Filter Job Status" selected="selected">Job Status</option>

                  <?php    

foreach($JobStatus as $status) { 

$selectedJobStatus = '';  

if($this->input->get('job_status') == $status['JobStatusID'] ) {

$selectedJobStatus = 'selected="selected"';  

}  

?>

                  <option value="<?php echo $status['JobStatusID'];?>" <?php echo $selectedJobStatus;?>><?php echo $status['JobStatusName'];?> </option>

                  <?php } ?>

                </select></div>

                </div>

              </form>

            </div>

            <div class="job_upper_btn full_area">

              

            </div>

          </div>
		  <?php if($_GET['debug']==1){ ?>
          <div class="col-sm-50">
          	<div class="aplhaAbhtsSort">

              <?php 

					foreach (range('A', 'Z') as $char) { 

						$seletedAlphaclass = 'Alpha';

						if($this->input->get('keyword')==$char){

							$seletedAlphaclass ="Alphaactive";

						}

				?>

              <a href="<?php echo site_url('jobs'.$SearchPaging."&keyword=".$char);?>" class="<?php echo $seletedAlphaclass;?>"> <?php echo $char;?></a>

              <?php };?>

            </div>
          </div>
		  <?php } ?>
          <div class="col-sm-17" style="text-align:right">
          <div class="display_paging regular_font">
          	<?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?>
          </div>
          </div>
          <div class="col-sm-8"><?php echo paginationDropdown();?></div>

        </div>
<?php echo $paginglinks;?><br /><br />
      <?php include 'quicksearch.php';?>

      <?php include 'searchjobformbottom.php';?>

      <div class="clear"></div>

        <div class="table-responsive">

          <div class="mobile_only_table mobile_accordian">

            <div class="table_head_parent">

              <div class="txtalighright table_row"> 

                <!--<th>View</th>

                <div class="table_head">Route</div>

                <div class="table_head">Hide</div>-->

                <!--<th style="min-width:100px;"><a  class="jc_black_link" href="<?php /* echo site_url('jobs/index'.$SearchPaging.'&sortfield=job&sortorder='.$sortOrderJob);?>" title="Click to Sort By Job" > Job Name <?php if($sortOrderJob=='asc' && $showCursor=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderJob=='desc' && $showCursor=='on')  { ?><i class="fa fa-caret-up"></i> <?php } else {}  */?></a></th>-->

                <div class="table_head"><a  class="jc_black_link" href="<?php echo site_url('jobs/index'.$SearchPaging.'&sortfield=job&sortorder='.$sortOrderJob);?>" title="Click to Sort By Job" > Job#

                  <?php if($sortOrderJob=='asc' && $showCursor=='on') { ?>

                  <i class="fa fa-sort-asc text-right"></i>

                  <?php } elseif($sortOrderJob=='desc' && $showCursor=='on')  { ?>

                  <i class="fa fa-caret-up"></i>

                  <?php } else {} ?>

                  </a></div>

                

                <!--<th  style="min-width:70px;"><a  class="jc_black_link" href="<?php /* echo site_url('jobs/index'.$SearchPaging.'&sortfield=claim&sortorder='.$sortOrderClaim);?>" title="Click to Sort By Claim" > Claim  <?php if($sortOrderClaim=='asc' && $showCursorClaim=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderClaim=='desc' && $showCursorClaim=='on')  { ?><i class="fa fa-caret-up"></i> <?php } else {} */ ?> </th>-->

                

                <div class="table_head" style="min-width:130px;"> <a  class="jc_black_link" href="<?php echo site_url('jobs/index'.$SearchPaging.'&sortfield=client&sortorder='.$sortOrderClient);?>" title="Click to Sort By Client" > Client Name

                  <?php if($sortOrderClient=='asc' && $showCursorClient=='on') { ?>

                  <i class="fa fa-sort-asc text-right"></i>

                  <?php } elseif($sortOrderClient=='desc' && $showCursorClient=='on')  { ?>

                  <i class="fa fa-caret-up"></i>

                  <?php } else {} ?>

                  </a> </div>

                <div class="table_head"><a  class="jc_black_link" href="<?php echo site_url('jobs/index'.$SearchPaging.'&sortfield=salesperson&sortorder='.$sortOrderSalePerson);?>" title="Click to Sort By Sales Person" > Sales Person

                  <?php if($sortOrderSalePerson=='asc' && $showCursorSalePerson=='on') { ?>

                  <i class="fa fa-sort-asc text-right"></i>

                  <?php } elseif($sortOrderSalePerson=='desc' && $showCursorSalePerson=='on')  { ?>

                  <i class="fa fa-caret-up"></i>

                  <?php } else {} ?>

                  </a> </div>

                <div class="table_head" style="text-align:right;"> <a  class="jc_black_link" href="<?php echo site_url('jobs/index'.$SearchPaging.'&sortfield=amount&sortorder='.$sortOrderAmount);?>" title="Click to Sort By Contract Amount" > Contract $

                  <?php if($sortOrderAmount=='asc' && $showCursorAmount=='on') { ?>

                  <i class="fa fa-sort-asc text-right"></i>

                  <?php } elseif($sortOrderAmount=='desc' && $showCursorAmount=='on')  { ?>

                  <i class="fa fa-caret-up"></i>

                  <?php } else {} ?>

                  </a> </div>

                <div class="table_head" style=" text-align:right;">Paid</div>

                <div class="table_head">Job Status</div>

                <div class="table_head"><a  class="jc_black_link" href="<?php echo site_url('jobs/index'.$SearchPaging.'&sortfield=notes&sortorder='.$sortOrderNote);?>" title="Click to Sort By Note" > Notes

                  <?php if($sortOrderNote=='asc' && $showCursorNote=='on') { ?>

                  <i class="fa fa-sort-asc text-right"></i>

                  <?php } elseif($sortOrderNote=='desc' && $showCursorNote=='on')  { ?>

                  <i class="fa fa-caret-up"></i>

                  <?php } else {} ?>

                  </a> </div>

                <div class="table_head" style="min-width:130px;">Action</div>

              </div>

            </div>

            <div class="table_data_parent">

              <div class="accordion">

                <?php 





			//pr($JobRecords);die;

		if(check_privileges('jobs')==true){



			if(isset($JobRecords) && $JobRecords!="") {

				$jhi=0;

				foreach($JobRecords as $record){ ?>

                <h3>

                

                

                <span class="" id="<?php echo $record['JobBaseID']?>" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="" href="<?php  echo site_url('edit-client/'.$record['ClientID']);?>"> <?php echo $record['ClientName'];?></a></span>

                

                

                 

                <div class="actions"><a href="<?php echo site_url('view-job/'.$record['JobBaseID']);?>" class="table_ico fa fa-search green_ico" title="view job"></a>

                    <?php 

			  

			  

			  if(check_privileges('edit-job')==true){ ?>

                    <a class="fa fa-edit table_ico yellow_ico editAction" title="Edit Job" href="<?php echo site_url('edit-job/'.$record['JobBaseID']);?>" > </a>

                    <?php } ?>

                    <?php if(check_privileges('delete-job')==true){ ?>

                    <a class="fa fa-close table_ico red_ico deleteAction" title="Delete Job" href="javascript:void(0)" onclick="jobpaymentList('<?php echo $record['EntityID'];?>','<?php echo $record['JobPreset'];?>','<?php echo $record['JobNumber'];?>','<?php echo $record['JobBaseID'];?>')" >

                    <?php /*<a href="<?php echo site_url('jobs/delete/'.$record['JobBaseID']);?>" onclick="return deleteJob();" >*/?>

                    </a>

                    <?php } ?>

                    <?php /*if(check_privileges('Add-Job')==true){ ?>

                <a class="add_ico table_ico " href="<?php echo site_url('client/addjob?client='.$record['ClientID']);?>" >

                <?php } */?>

                    </a></div>

                    <i class="" id="<?php echo $record['JobBaseID']?>" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>"><?php echo $record['JobPreset']."-".$record['JobNumber'];?></a> </i>

                

                  </h3>

                <div class="table_row">

                  <?php /*<td scope="row" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><?php if(check_privileges('view-job-page')==true){ ?>

                <a href="<?php  //echo site_url('view-job/'.$record['JobBaseID']);?>"><i class="fa fa-search fa-search-color"></i></a>

                <?php }else { echo "";} ?></td >*/?>

                  <div class="table_data" id="<?php echo $record['JobBaseID']?>" >

                   <input type="checkbox" id="<?php echo $record['ID']?>" class="routeJobCheckbox"/> 

                  </div>

                  <div class="table_data" id="<?php echo $record['JobBaseID']?>">

                    <input type="checkbox" id="hide_<?php echo $jhi?>" class="routeJobCheckboxHide" checked/>

                  </div>

                  <div class="table_data text-success" id="<?php echo $record['JobBaseID']?>" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>"><?php echo $record['JobPreset']."-".$record['JobNumber'];?></a> </div>

                  <div class="table_data text-success" id="<?php echo $record['JobBaseID']?>" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('edit-client/'.$record['ClientID']);?>"> <?php echo $record['ClientName'];?></a></div>

                  <div class="table_data text-success" id="<?php echo $record['JobBaseID']?>" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a href="<?php  echo site_url('edit-people/'.$record['SalePersonID']);?>" data-toggle="tooltip" title="<?php echo $record['AssignedSalePersonName'];?>"><?php echo $record['SalePersonName'];?></a>

                    <?php 



				if($record['SalesPersonCount']>1) {



				?>

                    <a href="javascript:void(0)" onclick="jobSalePersonList('<?php echo $record['JoBID'];?>')">(<?php echo $record['SalesPersonCount'];?>) </a>

                    <?php } ?>

                  </div>

                  <div class="table_data text-success clearfix" id="<?php echo $record['JobBaseID']?>" style="text-align: right;" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>">$<?php echo $record['ContractAmount'];?></a></div>

                  <div class="table_data text-success" id="<?php echo $record['JobBaseID']?>" style="text-align: right;" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>">$<?php  if($record['ClientPayment']) {echo number_format($record['ClientPayment'],2,'.',','); } else { echo '0.00';}?>

                    </a></div>

                  <div class="table_data text-success clearfix">

                    <?php if(check_privileges('job-list-job-status')==true){ ?>

                    <div class="slider_content_row_2">

              <div class="slider_txtfield"> <select class="form-control custom_view" name="JobStatus_ID" id="JobStatus_ID" onchange="changeJobStatus(this.value,'<?php echo $record['JoBID']?>')">

                      <?php      foreach($JobStatus as $status) { 



				$selectedJobStatus = '';        if( $record['JobStatus_ID']==$status['JobStatusID']) {$selectedJobStatus = 'selected="selected"';   }   ?>

                      <option value="<?php echo $status['JobStatusID'];?>" <?php echo $selectedJobStatus;?>><?php echo $status['JobStatusName'];?> </option>

                      <?php } ?>

                    </select></div></div>

                    <?php } else {



					  foreach($JobStatus as $status) { 



						$selectedJobStatus = '';

						if( $record['JobStatus_ID']==$status['JobStatusID']) {



							echo $status['JobStatusName'];



						}				



					  }



				  } ?>

                  </div>

                  <div class="table_data text-success clearfix"  id="<?php echo $record['JobBaseID']?>" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" onclick="getAllNotes('<?php echo $record['ID']?>')"href="javascript:void(0);" data-toggle="tooltip" title="<?php echo $record['Note'];?>">

                    <?php   

				  if(!empty($record['Note'])){

					  if(strlen($record['Note'])>50){

						//echo substr($record['Note'],0,50)."...";

						echo '<span class="counter_note"><label>'.$record['jobTotalNote'].'</label><img src="'.SITE_THEME.'default/assets/images/note_icon_job.png" width="30" height="30"/></span>';

					  }else {

						echo '<span class="counter_note"><label>'.$record['jobTotalNote'].'</label><img src="'.SITE_THEME.'default/assets/images/note_icon_job.png" width="30" height="30"/></span>';

					  } 

				  }?>

                    </a></div>

                  <div class="table_data text-success clearfix"  style="text-align:right;" ><a href="<?php echo site_url('view-job/'.$record['JobBaseID']);?>" class="table_ico fa fa-search green_ico" title="view job"></a>

                    <?php 

			  

			  

			  if(check_privileges('edit-job')==true){ ?>

                    <a class="fa fa-edit table_ico yellow_ico editAction" title="Edit Job" href="<?php echo site_url('edit-job/'.$record['JobBaseID']);?>" > </a>

                    <?php } ?>

                    <?php if(check_privileges('delete-job')==true){ ?>

                    <a class="fa fa-close table_ico red_ico deleteAction" title="Delete Job" href="javascript:void(0)" onclick="jobpaymentList('<?php echo $record['EntityID'];?>','<?php echo $record['JobPreset'];?>','<?php echo $record['JobNumber'];?>','<?php echo $record['JobBaseID'];?>')" >

                    <?php /*<a href="<?php echo site_url('jobs/delete/'.$record['JobBaseID']);?>" onclick="return deleteJob();" >*/?>

                    </a>

                    <?php } ?>

                    <?php /*if(check_privileges('Add-Job')==true){ ?>

                <a class="add_ico table_ico " href="<?php echo site_url('client/addjob?client='.$record['ClientID']);?>" >

                <?php } */?>

                    </a></div>

                </div>

                <?php 

			$jhi++;

			} }else { ?>

                <h3>No data found</h3>

                <div class="no_data_found table_row">

                  <div class="table_data text-success">No Records found in database </div>

                </div>

                <?php } ?>

                <?php } ?>

              </div>

            </div>

          </div>

        </div>
	<div id="table-container">
        <table class="table zredstyle nomar table-bordered table-striped font-table job_table jobListTable desktop_table" id="vendorpagetop">

          <thead>

            <tr class="txtalighright"> 

              <!--<th>View</th>-->

              <!--<th>Route</th>-->

              <!--<th>Hide</th>-->

              <!--<th style="min-width:100px;"><a  class="jc_black_link" href="<?php /* echo site_url('jobs/index'.$SearchPaging.'&sortfield=job&sortorder='.$sortOrderJob);?>" title="Click to Sort By Job" > Job Name <?php if($sortOrderJob=='asc' && $showCursor=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderJob=='desc' && $showCursor=='on')  { ?><i class="fa fa-caret-up"></i> <?php } else {}  */?></a></th>-->

              <th style=""><a  class="jc_black_link" href="<?php echo site_url('jobs/index'.$SearchPaging.'&sortfield=job&sortorder='.$sortOrderJob);?>" title="Click to Sort By Job" > Job #

                <?php if($sortOrderJob=='asc' && $showCursor=='on') { ?>

                <i class="fa fa-sort-asc text-right"></i>

                <?php } elseif($sortOrderJob=='desc' && $showCursor=='on')  { ?>

                <i class="fa fa-caret-up"></i>

                <?php } else {} ?>

                </a></th>

              

              <!--<th  style="min-width:70px;"><a  class="jc_black_link" href="<?php /* echo site_url('jobs/index'.$SearchPaging.'&sortfield=claim&sortorder='.$sortOrderClaim);?>" title="Click to Sort By Claim" > Claim  <?php if($sortOrderClaim=='asc' && $showCursorClaim=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderClaim=='desc' && $showCursorClaim=='on')  { ?><i class="fa fa-caret-up"></i> <?php } else {} */ ?> </th>-->

              

              <th style="min-width:130px;"><a  class="jc_black_link" href="<?php echo site_url('jobs/index'.$SearchPaging.'&sortfield=client&sortorder='.$sortOrderClient);?>" title="Click to Sort By Client" > Client Name

                <?php if($sortOrderClient=='asc' && $showCursorClient=='on') { ?>

                <i class="fa fa-sort-asc text-right"></i>

                <?php } elseif($sortOrderClient=='desc' && $showCursorClient=='on')  { ?>

                <i class="fa fa-caret-up"></i>

                <?php } else {} ?>

                </a> </th>

              <th style=""><a  class="jc_black_link" href="<?php echo site_url('jobs/index'.$SearchPaging.'&sortfield=salesperson&sortorder='.$sortOrderSalePerson);?>" title="Click to Sort By Sales Person" > Sales Rep

                <?php if($sortOrderSalePerson=='asc' && $showCursorSalePerson=='on') { ?>

                <i class="fa fa-sort-asc text-right"></i>

                <?php } elseif($sortOrderSalePerson=='desc' && $showCursorSalePerson=='on')  { ?>

                <i class="fa fa-caret-up"></i>

                <?php } else {} ?>

                </a> </th>

              <th style="text-align:right;" align="right"><a  class="jc_black_link" href="<?php echo site_url('jobs/index'.$SearchPaging.'&sortfield=amount&sortorder='.$sortOrderAmount);?>" title="Click to Sort By Contract Amount" > Contract $

                <?php if($sortOrderAmount=='asc' && $showCursorAmount=='on') { ?>

                <i class="fa fa-sort-asc text-right"></i>

                <?php } elseif($sortOrderAmount=='desc' && $showCursorAmount=='on')  { ?>

                <i class="fa fa-caret-up"></i>

                <?php } else {} ?>

                </a> </th>

              <th style=" text-align:right;">
			  <a  class="jc_black_link" href="<?php echo site_url('jobs/index'.$SearchPaging.'&sortfield=paid&sortorder='.$sortOrderPaid);?>" title="Click to Sort By Contract Amount" > Paid

                <?php if($sortOrderPaid=='asc' && $showCursorPaid=='on') { ?>

                <i class="fa fa-sort-asc text-right"></i>

                <?php } elseif($sortOrderPaid=='desc' && $showCursorPaid=='on')  { ?>

                <i class="fa fa-caret-up"></i>

                <?php } ?>

                </a>
			  
			  </th>

              <th style="">
			  <a  class="jc_black_link" href="<?php echo site_url('jobs/index'.$SearchPaging.'&sortfield=status&sortorder='.$sortOrderStatus);?>" title="Click to Sort By Contract Amount" > Job Status<?php if($sortOrderStatus=='asc' && $showCursorStatus=='on') { ?>
                <i class="fa fa-sort-asc text-right"></i>
                <?php } elseif($sortOrderStatus=='desc' && $showCursorStatus=='on')  { ?>
                <i class="fa fa-caret-up"></i>
                <?php } ?>
                </a>
			  </th>

              <th style=""><a  class="jc_black_link" href="<?php echo site_url('jobs/index'.$SearchPaging.'&sortfield=notes&sortorder='.$sortOrderNote);?>" title="Click to Sort By Note" > Notes

                <?php if($sortOrderNote=='asc' && $showCursorNote=='on') { ?>

                <i class="fa fa-sort-asc text-right"></i>

                <?php } elseif($sortOrderNote=='desc' && $showCursorNote=='on')  { ?>

                <i class="fa fa-caret-up"></i>

                <?php } else {} ?>

                </a> </th>

              <th style="min-width:130px;">Action</th>

            </tr>

          </thead>

          <tbody>

            <?php 





			//pr($JobRecords);die;

		if(check_privileges('jobs')==true){



			if(isset($JobRecords) && $JobRecords!="") {

				$jhi=0;

				foreach($JobRecords as $record){ ?>

            <tr >

              <?php /*<td scope="row" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><?php if(check_privileges('view-job-page')==true){ ?>

                <a href="<?php  //echo site_url('view-job/'.$record['JobBaseID']);?>"><i class="fa fa-search fa-search-color"></i></a>

                <?php }else { echo "";} ?></td >*/?>

              <!--<td id="<?php echo $record['JobBaseID']?>" ><input type="checkbox" id="<?php echo $record['ID']?>" class="routeJobCheckbox"/></td> -->

              <!-- <td id="<?php echo $record['JobBaseID']?>"><input type="checkbox" id="hide_<?php echo $jhi?>" class="routeJobCheckboxHide" checked/></td> -->

              <td id="<?php echo $record['JobBaseID']?>" class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>"><?php echo $record['JobPreset']."-".$record['JobNumber'];?></a></td>

              <td id="<?php echo $record['JobBaseID']?>" class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('edit-client/'.$record['ClientID']);?>"> <?php echo $record['ClientName'];?></a></td>

              <td id="<?php echo $record['JobBaseID']?>" class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a href="<?php  echo site_url('edit-people/'.$record['SalePersonID']);?>" data-toggle="tooltip" title="<?php echo $record['AssignedSalePersonName'];?>"><?php echo $record['SalePersonName'];?></a>

                <?php 



				if($record['SalesPersonCount']>1) {



				?>

                <a href="javascript:void(0)" onclick="jobSalePersonList('<?php echo $record['JoBID'];?>')">(<?php echo $record['SalesPersonCount'];?>) </a>

                <?php } ?></td>

              <td id="<?php echo $record['JobBaseID']?>" class="text-success" style="text-align: right;" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')">
			  <div class="contract_bal" id="contract_bal<?php echo $jhi?>">
			  <a class=" amount nocolor" href="javascript:void(0)" onclick="open_contract_balance('<?php echo $jhi?>','<?php echo $record['JobBaseID']?>')">$<?php echo number_format($record['ContractAmount'],2,'.',',');?></a>
			  <a class="fa fa-edit table_ico yellow_ico editAction" title="Edit Contract Balance" href="javascript:void(0)" onclick="open_contract_balance('<?php echo $jhi?>','<?php echo $record['JobBaseID']?>')" > </a>
			  </div>
			  
			  <div style="display:none" class="contract_bal_inp" id="contract_bal_inp<?php echo $jhi?>">
			  <input type="text" class="curMask amount" name="contract_amount<?php echo $jhi?>" id="contract_amount<?php echo $jhi?>" value="<?php echo number_format($record['ContractAmount'],2,'.',',');?>" ><a class="fa fa-floppy-o table_ico green_ico editAction" href="javascript:void(0)" title="Edit Job" onclick="save_contract_balance('<?php echo $jhi?>','<?php echo $record['JobBaseID']?>')"> </a>
			  </div>
			  
			  </td>

              <td id="<?php echo $record['JobBaseID']?>"  class="text-success" style="text-align: right;" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>">$<?php  if($record['ClientPayment']) {echo number_format($record['ClientPayment'],2,'.',','); } else { echo '0.00';}?>

                </a></td>

              <td  class="text-success" ><?php if(check_privileges('job-list-job-status')==true){ ?>

               <div class="slider_content_row_2">

              <div class="slider_txtfield">

                <select class="form-control custom_view" name="JobStatus_ID" id="JobStatus_ID" onchange="changeJobStatus(this.value,'<?php echo $record['JoBID']?>')">

                  <?php      foreach($JobStatus as $status) { 



				$selectedJobStatus = '';        if( $record['JobStatus_ID']==$status['JobStatusID']) {$selectedJobStatus = 'selected="selected"';   }   ?>

                  <option value="<?php echo $status['JobStatusID'];?>" <?php echo $selectedJobStatus;?>><?php echo $status['JobStatusName'];?> </option>

                  <?php } ?>

                </select></div></div>

                <?php } else {



					  foreach($JobStatus as $status) { 



						$selectedJobStatus = '';

						if( $record['JobStatus_ID']==$status['JobStatusID']) {



							echo $status['JobStatusName'];



						}				



					  }



				  } ?></td>

              <td id="<?php echo $record['JobBaseID']?>" class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" onclick="getAllNotes('<?php echo $record['ID']?>')"href="javascript:void(0);" data-toggle="tooltip" title="<?php echo $record['Note'];?>">

                <?php   

				  if(!empty($record['Note'])){

					  if(strlen($record['Note'])>50){

						//echo substr($record['Note'],0,50)."...";

						echo '<span class="counter_note"><label>'.$record['jobTotalNote'].'</label><img src="'.SITE_THEME.'default/assets/images/note_icon_job.png" width="30" height="30"/></span>';

					  }else {

						echo '<span class="counter_note"><label>'.$record['jobTotalNote'].'</label><img src="'.SITE_THEME.'default/assets/images/note_icon_job.png" width="30" height="30"/></span>';

					  } 

				  }?>

                </a></td>

              <td  class="text-success" style="text-align:right;" ><a href="<?php echo site_url('view-job/'.$record['JobBaseID']);?>" class="" title="view job"><img class="view_job_img" src="<?php echo SITE_THEME;?>default/assets/images/30x30.jpg" width="30" height="30"/></a>
              <?php 

			  

			  

			  if(check_privileges('edit-job')==true){ ?>

                <a class="fa fa-edit table_ico yellow_ico editAction" title="Edit Job" href="<?php echo site_url('edit-job/'.$record['JobBaseID']);?>" > </a>

                <?php } ?>

                <?php if(check_privileges('delete-job')==true){ ?>

                <a class="fa fa-close table_ico red_ico deleteAction" title="Delete Job" href="javascript:void(0)" onclick="jobpaymentList('<?php echo $record['EntityID'];?>','<?php echo $record['JobPreset'];?>','<?php echo $record['JobNumber'];?>','<?php echo $record['JobBaseID'];?>')" >

                <?php /*<a href="<?php echo site_url('jobs/delete/'.$record['JobBaseID']);?>" onclick="return deleteJob();" >*/?>

                </a>

                <?php } ?>

                <?php /*if(check_privileges('Add-Job')==true){ ?>

                <a class="add_ico table_ico " href="<?php echo site_url('client/addjob?client='.$record['ClientID']);?>" >

                <?php } */?>

                </a></td>

            </tr>

            <?php 

			$jhi++;

			} }else { ?>

            <tr class="empty_row_payment">

              <td  class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>

            </tr>

            <?php } ?>

            <?php } ?>

          </tbody>

        </table>
<div id="bottom_anchor"></div>
      </div>
      </div>

      <div class="clear"></div>

      <div>

	 
<?php echo $paginglinks;?>
 <div class="row top-margin"> 
    <div class="col-sm-25">
    	<div class="job_upper_btn full_area">

              <form name="job_status_form" id="job_status_form" method="get" action="">

               <div class="slider_content_row_2">

              <div class="slider_txtfield">

                <select class="form-control custom_view" name="job_status" id="job_status" onchange="this.form.submit()">

                  <option value="Filter Job Status" selected="selected">Job Status</option>

                  <?php    

foreach($JobStatus as $status) { 

$selectedJobStatus = '';  

if($this->input->get('job_status') == $status['JobStatusID'] ) {

$selectedJobStatus = 'selected="selected"';  

}  

?>

                  <option value="<?php echo $status['JobStatusID'];?>" <?php echo $selectedJobStatus;?>><?php echo $status['JobStatusName'];?> </option>

                  <?php } ?>

                </select></div></div>

              </form>

            </div>
    </div>
	<?php if($_GET['debug']==1){ ?>
    <div class="col-sm-50">
        <div class="aplhaAbhtsSort">

              <?php 

					foreach (range('A', 'Z') as $char) { 

						$seletedAlphaclass = 'Alpha';

						if($this->input->get('keyword')==$char){

							$seletedAlphaclass ="Alphaactive";

						}

				?>

              <a href="<?php echo site_url('jobs'.$SearchPaging."&keyword=".$char);?>" class="<?php echo $seletedAlphaclass;?>"> <?php echo $char;?></a>

              <?php };?>

            </div>
    </div>
	<?php } ?>
    <div class="col-sm-25" style="text-align:right">
        <div class="display_paging regular_font">
        	<?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?>
        </div>
    </div>

    </div>
    <div class="row">
	    <div class="col-sm-25">
	        <div class="job_upper_btn">

	          <?php if($this->input->get('showalljob')=='on') { ?>

	          <!--Active Jobs Button-->

	          <form name="show_active_form" id="show_active_form" method="post" action="jobs?showactives=on">

	            <input type="submit" name="showactives" id="showactives" <?php if($this->input->get('showactives')=='') { echo "value='$TotalActives Active Jobs' class='redbtn nomar btn btn-action'";} ?> >

	          </form>

	          <?php /*<form name="show_active_form" id="show_active_form" method="post" action="<?php echo site_url('jobs');?>">

	<input type="submit" name="showleads" id="showleads" value="Hide Active Jobs" class="blackbtn btn nomar btn-action" >

	</form>*/ ?>

	          <?php  } else { ?>

	          <!--All Jobs Button-->

	          <form name="show_active_form" id="show_active_form" method="post" action="jobs?showalljob=on">

	            <input type="submit" name="showactives" id="showactives"  value='All Jobs' class='redbtn nomar btn btn-action' >

	          </form>

	          <?php } ?>

	        </div>

	        <div class="job_upper_btn">

	          <?php if($this->input->get('showleads')=='on') { ?>

	          <form name="show_lead_form" id="show_lead_form" method="post" action="<?php echo site_url('jobs');?>">

	            <input type="submit" name="showleads" id="showleads" value="Hide Leads" class="blackbtn btn nomar btn-action" >

	          </form>

	          <?php  } else { ?>

	          <form name="show_lead_form" id="show_lead_form" method="post" action="jobs?showleads=on">

	            <input type="submit" name="showleads" id="showleads" <?php if($this->input->get('showleads')=='on') { echo "value='Hide Leads' class='blackbtn'";} ?> <?php if($this->input->get('showleads')=='') { echo "value='$TotalLeads Job Leads' class='redbtn btn nomar btn-action'";} ?> >

	          </form>

	          <?php } ?>

	        </div>

	        <!--Capped Jobs Button-->

	        <div class="job_upper_btn">

	          <?php if($this->input->get('showcappeds')=='on') { ?>

	          <form name="show_lead_form" id="show_lead_form" method="post" action="<?php echo site_url('jobs');?>">

	            <input type="submit" name="showleads" id="showleads" value="Hide capped" class="blackbtn btn nomar btn-action" >

	          </form>

	          <?php  } else { ?>

	          <form name="show_lead_form" id="show_lead_form" method="post" action="jobs?showcappeds=on">

	            <input type="submit" name="showcappeds" id="showcappeds" <?php if($this->input->get('showcappeds')=='') { echo "value='$Totalcappeds Capped Jobs' class='redbtn nomar btn btn-action'";} ?> >

	          </form>

	          <?php } ?>

	        </div>
	    </div>
	    <div class="col-sm-50">
	        <div class="full_area">

              <form name="search" id="search" method="get" action="">

                <div class="clearfix col-md-60 col-sm-60 col-xs-60"> <div class="slider_content_row_2">

              <div class="slider_txtfield">

                  <input type="text"  class="form-control job_client_index_bottom" name="client_job" id="client_job" value="<?php echo $this->input->get('client_job');?>" placeholder ="Search By Client, Job Number" >

                  <input type="hidden" name="client" id="client" class="client" value="<?php echo $this->input->get('client');?>"></div></div>

                </div>

                <?php /*<div class=" col-md-30 fromMrgnBtom">

      <input type="text" class="form-control job_number" name="job_number" id="job_number"  value="<?php echo $this->input->get('job_number');?>" placeholder ="Search Job#">

    </div>*/?>

                <div class="col-md-35 col-sm-35 col-xs-35">

                  <input type="submit" class="btn redbtn btn-action" value="Search" >

                </div>

              </form>

            </div>
	    </div>
	    <div class="col-sm-25 text-right">
	        <?php if(check_privileges('Add-Job')==true){ 

			if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>

            <a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('Job')" class="btn greenbtn smallbtn btn-action" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add Job</a>

            <?php }else{ ?>

            <a href="<?php echo site_url('client/client_option?action=addjob');?>" class="btn greenbtn smallbtn btn-action">Add Job</a>

            <?php } } ?>
	    </div>
	</div>


      </div>

      <?php include 'quicksearch.php';?>

      <?php include 'searchjobformbottom.php';?>

      <div class="clear invis">&nbsp;</div>

  </div>

</div>

</div>

</div>

<div id="fullscreenMap"> </div>

<div id="notesContentModal" class="trades_area modal fade" role="dialog">

  <div class="modal-dialog"> 

    

    <!-- Modal content-->

    <div class="modal-content">

      <div class="modal-header">

        <h3>Notes

          <button type="button" class="close" data-dismiss="modal">&times;</button>

        </h3>

      </div>

      <div class="modal-body">

        <table id="NoteTable" class="table zredstyle table-bordered nomar">

          <thead>

            <tr class="header">

              <th> Note </th>

              <th> Date Added </th>

              <th> Time Added </th>

              <th> Uploaded By </th>

            </tr>

          </thead>

          <tbody id="notesContentDiv">

          </tbody>

        </table>

      </div>

    </div>

  </div>

</div>


<div id="delContentModal" class="trades_area modal fade" role="dialog">
  <div class="modal-dialog"> 
    
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
	   <button type="button" class="close" data-dismiss="modal" style="color:red;font-size:33px">&times;</button>
        <h3>Payments</h3>
		<div id="alert_msg"> </div>
      </div>
      <div class="modal-body" >
        <table id="NoteTable" class="table zredstyle table-bordered nomar">
          <thead>
            <tr class="header">
              <th class="col-md-20">Date</th>
			  <th class="col-md-20">Check</th>
			  <th class="col-md-20" >Amount</th>
            </tr>
          </thead>
          <tbody id="delContentDiv" id="delContentDiv">
          </tbody>
        </table>
      </div>
	  
	  <div class="modal-footer">
		<button type="button" data-dismiss="modal" class="btn btn-primary" id="delete">Delete</button>
		<button type="button" data-dismiss="modal" class="btn">Cancel</button>
	  </div>
	  
    </div>
  </div>
</div>




<script type="text/javascript">

function open_contract_balance(num){
	$(".contract_bal_inp").hide();
	$(".contract_bal").show();
	$("#contract_bal"+num).hide();
	$("#contract_bal_inp"+num).show();
	


}


function save_contract_balance(num,jbid){

		$.ajax({
			type:'post',
			url:'<?php echo base_url()?>jobs/update_contract_amt',
			dataType:'json',
			/* beforeSend:function(){
				$('.loader_map').css('display','block');
			}, */
			data: {
			   amount: $("#contract_bal_inp"+num+" input").val(),
			   jobbaseid: jbid
			},
			success:function(response){
			
			if(response.msg=='success'){
				$("#contract_bal"+num+" a.amount").html($("#contract_bal_inp"+num+" input").val());
				$("#contract_bal"+num).show();
				$("#contract_bal_inp"+num).hide();
			
			}else if(response.msg=='fail'){
			alert(response.error);
			}
			
			}
		});
		
	}

	    $('.jobaction').on('change', function() {



			  var action = this.value ;



			  var count = $(".jobcheckbox:checked").length;



			  if(action!='' && count >0 ){



			  		if(count > 1){



					 	alert('You may perform action only one record at a time');



					}else{



						var jobid = $( ".jobcheckbox:checked").val();



						if(action=='edit'){

							location.href="<?php echo site_url('edit-job');?>/"+jobid;



						}else if(action=='delete'){

							if (confirm("Are you sure you want to delete this job?")) {



								location.href="<?php echo site_url('jobs/delete');?>/"+jobid;





							}



							return false;



						}else{

							location.href="<?php echo site_url('add-scenario');?>/"+jobid;





						}

					}

			 }else{

			 	alert('Please chose any one action and checked one checkbox');

			 }

		});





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





	$(document).ready(function(){



    $("#show_lead_form").on("change", "input:checkbox", function(){

        $("#show_lead_form").submit();



    });



	  $('[data-toggle="tooltip"]').tooltip(); 





});





  	





    </script>

<?php //echo "<pre>";print_r($jobMarkerAddress);die;?>

<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>

<script src="//maps.google.com/maps/api/js?sensor=false&libraries=geometry&v=3.7&waypoints=optimize:true"></script> 

<script src="<?php echo SITE_THEME;?>default/assets/js/mapplace.js"></script> 

<script type="text/javascript">

	var LocsA='<?php echo $jobMarkerAddress?>';

	var NOMARKER=0;

	var FULLSCREENCHECK=0;

	var FULLSCREENCHECKDATA=[];

	var allLocArray=[];

	if(LocsA!=null){

		NOMARKER=0;

		LocsA=$.parseJSON(LocsA);

		if(LocsA[0].lat!='' || LocsA[0].lon!=''){

			$(LocsA).each(function(index,value){

				if(LocsA[index].lat!=''){

					allLocArray.push(LocsA[index]);

					

				}else{

					$('#hide_'+index).addClass('emptyLocJob');

					$('#hide_'+index).prop('checked',false);

				}

			});

			LocsA=allLocArray;

		}else{

			NOMARKER=1;

			LocsA='';

		}

	}else{

		NOMARKER=1;

		LocsA='';

	}

    var LocsD=[];

	

	

	function loadgoogleMap(){

	

		var LocsA='<?php echo $jobMarkerAddress?>';

	var NOMARKER=0;

	var FULLSCREENCHECK=0;

	var FULLSCREENCHECKDATA=[];

	var allLocArray=[];

	if(LocsA!=null){

		NOMARKER=0;

		LocsA=$.parseJSON(LocsA);

		if(LocsA[0].lat!='' || LocsA[0].lon!=''){

			$(LocsA).each(function(index,value){

				if(LocsA[index].lat!=''){

					allLocArray.push(LocsA[index]);

					

				}else{

					$('#hide_'+index).addClass('emptyLocJob');

					$('#hide_'+index).prop('checked',false);

				}

			});

			LocsA=allLocArray;

		}else{

			NOMARKER=1;

			LocsA='';

		}

	}else{

		NOMARKER=1;

		LocsA='';

	}

    var LocsD=[];

		if(NOMARKER==0){

			var map=new Maplace({

				locations: LocsA,

				map_div: '#gmap-dropdown',

				<?php if($this->input->get('client_job')){?>

					show_markers: true,

					map_options: {

						zoom: 6,

						set_center: [LocsA[0].lat, LocsA[0].lon]

					}

				<?php }else{?>

					show_markers: true

				<?php } ?>

			

			}).Load();

		}else{

			var map=new Maplace({

				locations: LocsA,

				map_div: '#gmap-dropdown',

				map_options: {

					zoom: 6,

					set_center: [32.3995714, -98.836391]

				}

			}).Load();

		}

	}



$(function() {

    

	//all marker map

	//loadgoogleMap();

	

	

	//Route map

	$('.routeJobCheckbox').click(function(event){

		FULLSCREENCHECK=1;

		$('#gmap-dropdown').prepend('<div class="loader_map"><div class="table"><div class="table_cell"><div class="three-quarters-loader">Loading…</div></div></div></div>');

		event.preventBubble=true;

		var th=$(this);

		if($(this).prop('checked')){

			LocsD.push($(this).attr('id'));

		}else{

			LocsD.pop($(this).attr('id'));

		}

		var LocsDString = LocsD.join();

		if(LocsDString!=''){

		$.ajax({

			type:'post',

			url:'<?php echo base_url()?>jobs?routeJObId='+LocsDString,

			dataType:'json',

			beforeSend:function(){

				$('.loader_map').css('display','block');

			},

			success:function(response){

			

			if($.trim(response)!='false') {

				FULLSCREENCHECK=1;

				FULLSCREENCHECKDATA=response;

				$('#gmap-dropdown').empty();

					if(response.length==1){

						new Maplace({

							locations: response,

							

							map_div: '#gmap-dropdown',

							show_markers: true,

							map_options: {

								zoom: 2,

								set_center: [response[0].lat, response[0].lon],

								mapTypeId: google.maps.MapTypeId.ROADMAP

							},

							show_infowindow:false

						}).Load();

					}else{

						new Maplace({

							locations: response,

							map_div: '#gmap-dropdown',

							type: 'directions',

							show_markers: true,

							map_options: {

								mapTypeId: google.maps.MapTypeId.ROADMAP

							},

							directions_options:{

								travelMode: google.maps.TravelMode.DRIVING,

								unitSystem: google.maps.UnitSystem.METRIC,

								optimizeWaypoints: false,

								provideRouteAlternatives: false,

								avoidHighways: false,

								avoidTolls: false

							},

							show_infowindow:true

						}).Load();

						

					}

					$('.loader_map').css('display','none');

					$('#gmap-dropdown').prepend('<a href="javascript:void(0);" id="jobCapperFullScreen">Full screeen</a>');

			

			}else{

				$('.loader_map').css('display','none');

				alert('No result found for this job');

				$(th).prop('checked',false);

				LocsD.pop($(th).attr('id'));

			}

			

			}

		});

		}

	});

	

	//hide marker functionality

	$('.routeJobCheckboxHide').click(function(){

	if($(this).parent().prev().find('.routeJobCheckbox').prop('checked')==true){

		$(this).prop('checked',false);

		$(this).parent().prev().find('.routeJobCheckbox').prop('checked',false);

		LocsD.pop($(this).parent().prev().find('.routeJobCheckbox').attr('id'));

		var LocsDStrings = LocsD.join();

		if(LocsDStrings!=''){

		$.ajax({

			type:'post',

			url:'<?php echo base_url()?>jobs?routeJObId='+LocsDStrings,

			dataType:'json',

			beforeSend:function(){

				$('.loader_map').css('display','block');

			},

			success:function(response){

			

			if($.trim(response)!='false') {

				FULLSCREENCHECK=1;

				FULLSCREENCHECKDATA=response;

				$('#gmap-dropdown').empty();

					if(response.length==1){

						new Maplace({

							locations: response,

							

							map_div: '#gmap-dropdown',

							show_markers: true,

							map_options: {

								zoom: 2,

								set_center: [response[0].lat, response[0].lon],

								mapTypeId: google.maps.MapTypeId.ROADMAP

							},

							show_infowindow:false

						}).Load();

					}else{

						new Maplace({

							locations: response,

							map_div: '#gmap-dropdown',

							type: 'directions',

							show_markers: true,

							map_options: {

								mapTypeId: google.maps.MapTypeId.ROADMAP

							},

							directions_options:{

								travelMode: google.maps.TravelMode.DRIVING,

								unitSystem: google.maps.UnitSystem.METRIC,

								optimizeWaypoints: false,

								provideRouteAlternatives: false,

								avoidHighways: false,

								avoidTolls: false

							},

							show_infowindow:true

						}).Load();

						

					}

					$('.loader_map').css('display','none');

					$('#gmap-dropdown').prepend('<a href="javascript:void(0);" id="jobCapperFullScreen">Full screeen</a>');

			

			}else{

				$('.loader_map').css('display','none');

				alert('No result found for this job');

				$(th).prop('checked',false);

				LocsD.pop($(th).attr('id'));

			}

			

			}

		});

		}

	}else{

		var hideArray=[];

		var id=$(this).attr('id').split('_')[1];

		var clientJobGet='';

		//clientJobGet='<?php $this->input->get('client_job')?>';

		$('#gmap-dropdown').empty();

		$('#gmap-dropdown').prepend('<a href="javascript:void(0);" id="jobCapperFullScreen">Full screeen</a><div class="loader_map"><div class="table"><div class="table_cell"><div class="three-quarters-loader">Loading…</div></div></div></div>');

		 if(!$(this).hasClass('emptyLocJob')){

			delete LocsA[id];

			var ji=0;

			var alli=0;

			console.log(LocsA);

			console.log('gdfdfdfd');

			$(LocsA).each(function(index,value){

				if(typeof LocsA[alli]!='undefined'){

					hideArray[ji]=LocsA[alli];

					ji++;

				}

				alli++;

			

			});

			console.log(hideArray);

			var hideLength=hideArray.length;

			if(hideLength==1) {

				new Maplace({

					locations: hideArray,

					map_div: '#gmap-dropdown',

					show_markers: true,

					map_options: {

						zoom: 6,

						set_center: [hideArray[0].lat, hideArray[0].lon]

					}

				}).Load();

			}else{

				new Maplace({

				locations: hideArray,

				map_div: '#gmap-dropdown'

				}).Load();

			}

		 }

		 

	}	

	});

	

	$('.table_ico.fa.fa-search.green_ico,.fa.fa-edit.table_ico.yellow_ico.editAction').click(function(e) {

		e.stopPropagation();

		window.location.href=$(this).attr('href');

		return false;

	});

	$('.fa.fa-close.table_ico.red_ico.deleteAction').click(function(e) {

		e.stopPropagation();

		$(this).trigger('click');

		return false;

	});

	

});



$(document).on("click","#jobCapperFullScreen",function(){

	var hideArray=[];

	$('#fullscreenMap').empty();

	$('#fullscreenMap').show();

	if(FULLSCREENCHECK==0){

		if(NOMARKER==0){

			var ji=0;

			var alli=0;

			$(LocsA).each(function(index,value){

				if(typeof LocsA[alli]!='undefined'){

					hideArray[ji]=LocsA[alli];

					ji++;

				}

				alli++;

			});

			var hideLength=hideArray.length;

				if(hideLength==1) {

					new Maplace({

						locations: hideArray,

						map_div: '#fullscreenMap',

						show_markers: true,

						map_options: {

							zoom: 6,

							set_center: [hideArray[0].lat, hideArray[0].lon]

						}

					}).Load();

				}else{

					new Maplace({

					locations: hideArray,

					map_div: '#fullscreenMap'

					}).Load();

				}

		}else{

			new Maplace({

				locations: LocsA,

				map_div: '#fullscreenMap',

				map_options: {

					zoom: 4,

					set_center: [32.3995714, -98.836391]

				},

				show_infowindow:false

			}).Load();

		}

	}else{

		if(FULLSCREENCHECKDATA.length==1){

							new Maplace({

								locations: FULLSCREENCHECKDATA,

								map_div: '#fullscreenMap',

								show_markers: true,

								map_options: {

									zoom: 2,

									set_center: [FULLSCREENCHECKDATA[0].lat, FULLSCREENCHECKDATA[0].lon],

									mapTypeId: google.maps.MapTypeId.ROADMAP

								},

								show_infowindow:false

							}).Load();

					}else{

						new Maplace({

							locations: FULLSCREENCHECKDATA,

							map_div: '#fullscreenMap',

							type: 'directions',

							show_markers: true,

							map_options: {

								mapTypeId: google.maps.MapTypeId.ROADMAP

							},

							directions_options:{

								travelMode: google.maps.TravelMode.DRIVING,

								unitSystem: google.maps.UnitSystem.METRIC,

								optimizeWaypoints: false,

								provideRouteAlternatives: false,

								avoidHighways: false,

								avoidTolls: false

							},

							show_infowindow:true

						}).Load();

						

					}

		

	}

	$('#fullscreenMap').prepend('<a id="jobCapperLessScreen" href="javascript:void(0);">Less</a>');

});

$(document).on("click","#jobCapperLessScreen",function(){

	$('#fullscreenMap').hide();

});



function getAllNotes(id){

	//alert(id);

	$('#notesContentDiv').empty();

	$('#notesContentModal').modal('hide');

	$.ajax({

		type:'get',

		url:'<?php echo base_url()?>jobs/getJobNotes/'+id,

		datatype:'text/html',

		success:function(response){

			$('#notesContentDiv').html(response);

			$('#notesContentModal').modal('show');

		}

		});

}



</script> 

<!-- Free User Add Limit -->

<div class="modal fade" id="myModal_Add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> </div>

