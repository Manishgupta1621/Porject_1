<!DOCTYPE html>
<html lang="en">
<?php $CI =& get_instance();
;

// Accessing current class and method using the URI class
$currentClass = $CI->uri->segment(1);  // Assuming the class is the first segment in the URI
$currentMethod = $CI->uri->segment(2);

?>

<head>
	<meta charset="utf-8">
	<?php if ($CI->session->userdata('desktop') != true) { ?>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php } ?>
	<meta name="description" content="">
	<meta name="author" content="Jobcapper (jobcapper.com)">
	<title>JobCapper.com -
		<?php if (isset($title)) {
			echo $title;
		} ?>

	</title>
	<noscript>
		<META HTTP-EQUIV="Refresh" CONTENT="0;URL=ShowErrorPage.html">
	</noscript>
	<script>
		/* 
			@Developer: Ahan
			@Method: from header.php
			@Params: sitedateslashjs
			@Creation Date: 10/25/2018
			@Description: Global Date Format variable used for js files after re-declear of config variables..
		*/
		sitedateslashjs = "<?php echo $CI->config->item('sitedateslashjs'); ?>";
	</script>

	<!--===========================FreiChat=======START=========================-->
	<?php



	$showbar = true;
	if ($currentClass == 'cards' || $currentClass == 'jobs') {
		if ($currentMethod == 'view') {
			$showbar = false;
		}
		if ($currentMethod == 'viewjobprint') {
			$showbar = false;
		}

		if ($currentMethod == 'printinvoice') {
			$showbar = false;
		}

	}


	if ($CI->session->userdata('user_id') && $showbar == true) {
		$ses = null;
		if ($CI->session->userdata('user_id')) {
			if ($CI->session->userdata('user_id') != null) // Here null is guest 
			{
				$ses = $CI->session->userdata('user_id'); //LOOK, now userid will be passed to FreiChat 
			}
		}
		if ($CI->session->userdata('user_id')) {
			sendMailTotalRecordsByUser($CI->session->userdata('user_id'));
			if ($CI->session->userdata('user_id') == 0) {
				$ses = null; //Declare him as guest 
			}
		}
		if (!function_exists("freichatx_get_hash")) {
			function freichatx_get_hash($ses)
			{
				if (is_file(SITE_DOCUMENT_ROOT . "freichat/hardcode.php")) {
					require SITE_DOCUMENT_ROOT . "freichat/hardcode.php";
					$temp_id = $ses . $uid;
					return md5($temp_id);
				} else {
					echo "<script>alert('module freichatx says: hardcode.php file not found!');</script>";
				}
				return 0;
			}
		}
		?>

		<!--<script type="text/javascript" language="javascipt" src="<?php echo base_url(); ?>freichat/client/main.php?id=<?php echo $ses; ?>&xhash=<?php echo freichatx_get_hash($ses); ?>"></script>
	<link rel="stylesheet" href="<?php echo base_url(); ?>freichat/client/jquery/freichat_themes/freichatcss.php" type="text/css"> -->
	<?php } ?> <!--Removing Freichat popup from left side //Hiding freichat popup-->

	<!--===========================FreiChatX=======END=========================-->



	<script src="//ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
	<script src="<?php echo SITE_THEME; ?>default/assets/js/jquery-ui.js"></script>



	<link rel="shortcut icon" href="<?php echo SITE_THEME; ?>default/assets/images/gt_favicon.png">
	<!-- Custom styles for our template -->
	<link rel="stylesheet" media="screen" href="//fonts.googleapis.com/css?family=Open+Sans:300,400,600,700">

	<link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
	<!-- Custom styles for our template -->
	<link rel="stylesheet" href="<?php echo SITE_THEME; ?>default/assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo SITE_THEME; ?>default/assets/css/bootstrap-theme.css" media="screen">
	<link rel="stylesheet" href="<?php echo SITE_THEME; ?>default/assets/css/bootstrap.css" media="screen">

	<link href="//cdn.datatables.net/1.10.2/css/jquery.dataTables.min.css" />
	<script src="//cdn.datatables.net/1.10.2/js/jquery.dataTables.min.js"></script>
	<link rel="stylesheet" href="<?php echo SITE_THEME; ?>default/assets/css/jquery-ui.css">
	<link rel="stylesheet" href="<?php echo SITE_THEME; ?>default/assets/css/main.css">
	<link rel="stylesheet" href="<?php echo SITE_THEME; ?>default/assets/css/custom.css">
	<!--<link rel="stylesheet" href="<?php echo SITE_THEME; ?>default/assets/css/faqs.css">-->
	<link rel="stylesheet" href="<?php echo SITE_THEME; ?>default/assets/css/jquery.tag-editor.css">
	<link rel="stylesheet" href="<?php echo SITE_THEME; ?>default/assets/css/skill-tab.css">
	<link rel="stylesheet" href="<?php echo SITE_THEME; ?>default/assets/css/styles.css">
	<?php if ($CI->session->userdata('desktop') == false) { ?>
		<link rel="stylesheet" href="<?php echo SITE_THEME; ?>default/assets/css/custom_responsive.css" id="mobile_css">
	<?php } ?>
	<link rel="stylesheet" href="<?php echo SITE_THEME; ?>default/assets/css/typicons.css">


	<script
		src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js"></script>
	<script src="<?php echo SITE_THEME; ?>default/assets/js/jquery.nice-select.js"></script>
	<script src="<?php echo SITE_THEME; ?>default/assets/js/modernizr.js"></script>
	<script src="<?php echo SITE_THEME; ?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>



	<?php /* ?><script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery.selectbox-0.1.3.js"></script><?php */?>

	<!-- REVOLUTION SLIDER START-->
	<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME; ?>default/assets/rs-plugin/revstyle.css"
		media="screen" />
	<!-- SLIDER REVOLUTION 4.x SCRIPTS  -->
	<script type="text/javascript"
		src="<?php echo SITE_THEME; ?>default/assets/rs-plugin/js/jquery.themepunch.tools.min.js"></script>
	<script type="text/javascript"
		src="<?php echo SITE_THEME; ?>default/assets/rs-plugin/js/jquery.themepunch.revolution.min.js"></script>
	<link href="<?php echo SITE_THEME; ?>default/assets/css/parsley.css" />
	<script src="<?php echo SITE_THEME; ?>default/assets/js/parsley.min.js" type="text/javascript"></script>


	<!-- SLIDER REVOLUTION 4.x CSS SETTINGS -->
	<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME; ?>default/assets/rs-plugin/extralayers.css"
		media="screen" />
	<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME; ?>default/assets/rs-plugin/css/settings.css"
		media="screen" />
	<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME; ?>default/assets/css/chosen.css"
		media="screen" />
	<script type="text/javascript" src="<?php echo SITE_THEME; ?>default/assets/js/chosen.jquery.min.js"></script>
	<!-- GOOGLE FONTS -->
	<link href='//fonts.googleapis.com/css?family=Open+Sans:300,400,700,800' rel='stylesheet' type='text/css'>


	<link rel="stylesheet" href="<?php echo SITE_THEME; ?>default/assets/dist/css/bootstrap-multiselect.css"
		type="text/css">
	<!-- <script type="text/javascript" src="<?php //echo SITE_THEME;?>default/assets/dist/js/bootstrap-multiselect.js"></script> -->

	<script src="<?php echo SITE_THEME; ?>default/assets/js/accounting.min.js"></script>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.maskedinput/1.4.1/jquery.maskedinput.js"
		type="text/javascript"></script>
	<!-- REVOLUTION SLIDER END -->
	<!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
	<!--[if lt IE 9]>
	<script src="<?php echo SITE_THEME; ?>default/assets/js/html5shiv.js"></script>
	<script src="<?php echo SITE_THEME; ?>default/assets/js/respond.min.js"></script>
	<![endif]-->



	<!--<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>-->


	<script type="text/javascript"
		src="https://cdnjs.cloudflare.com/ajax/libs/parsley.js/2.3.7/parsley.min.js"></script>
	<?php // BEGIN GOOGLE CHARTS API LOADER TEST ?>

	<script type="text/javascript">
		$(document).on('click', '.permissionbtn', function (event) {
			//google.charts.load('current', {'packages':['corechart']});
			//google.charts.setOnLoadCallback(drawChart);
		});

	</script>

	<?php // END GOOGLE CHARTS API LOADER TEST ?>




	<script>
		$(window).load(function () {
			$('#loading-jobcapper').fadeOut(1000);
		})
	</script>



	<?php /*
<script src="<?php echo SITE_THEME;?>default/assets/wizard-plugin/js/modernizr.min.js"></script>
<script src="<?php echo SITE_THEME;?>default/assets/wizard-plugin/js/mobiledevices.js"></script>
<?php if($CI->session->userdata('user_id')) { ?>
<script src="<?php echo SITE_THEME;?>default/assets/wizard-plugin/js/jquery-1.11.0.min.js"></script><script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.0.0.js"></script> 
<?php } ?>
<script src="<?php echo SITE_THEME;?>default/assets/wizard-plugin/bootstrap/js/bootstrap.min.js"></script>
<script src="<?php echo SITE_THEME;?>default/assets/wizard-plugin/js/main-v2.min.js"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/custom_internal.js"></script>
<!-- POWERTOUR CORE -->
<script src="<?php echo SITE_THEME;?>default/assets/wizard-plugin/js/powertour.2.5.1.min.js"></script>           <!-- Core jQuery file -->
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/wizard-plugin/css/powertour.2.5.1.css"/>      <!-- Core CSS file -->
<!-- POWERTOUR STYLING -->
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/wizard-plugin/css/powertour-style-clean.css"/><!-- Styling CSS file -->
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/wizard-plugin/css/powertour-connectors.css"/> <!-- Extra styling elements CSS file -->
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/wizard-plugin/css/animate.min.css"/>          <!-- Animation core CSS file -->
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/wizard-plugin/css/powertour-mobile.css"/>   
<!--[if lte IE 8]>
<script src="<?php echo SITE_THEME;?>default/assets/wizard-plugin/js/respond.js"></script> 
<![endif]-->  */
	?>

	<?php
	/*
																																																																																												  if (!empty($CI->session->userdata('user_id'))) {
																																																																																												   echo '<div class="total_records"><div class="container">Total No. Of Records '. $CI->session->userdata('totalRecords') . '</div></div>';
																																																																																												 }
																																																																																												  */
	?>
	<style>
		.textLabel {
			clear: left;
			text-align: left;
			width: 36% !important;
		}

		#keys_jc_bx,
		#location_jc_bx {
			float: left;
			width: 64%;
		}

		.hidd {
			display: block !important;
		}

		.pay_method_credit {
			max-width: 543px !important;
		}
	</style>

	<?php

	$reportActiveclass = '';
	$listCardSelected = '';
	$HomeActiveclass = '';
	$invoiceActiveclass = '';
	$JobActiveclass = '';
	$LeadActiveclass = '';
	$ScenariosActiveclass = '';
	$PaymentActiveclass = '';
	$reportActiveclass = '';
	$reportActiveclass = '';
	$adminActiveclass = '';
	$BusinessActiveclass = '';
	$showDroddownMenu = '';
	$showDroddownMenuCard = '';
	$CompanySelectedclass = '';
	$VendorSelectedclass = '';
	$ClientSelectedclass = '';
	$AccountingSelectedclass = '';
	$PeopleSelectedclass = '';
	$UserSelectedclass = '';
	$adminToolSelectedClass = '';
	$CompanyManageSelectedclass = '';
	$PrivilegesSelectedclass = '';
	$CategorySelectedclass = '';
	$cardSelectedclass = '';
	$cardViewSelectedclass = '';
	$documentSelectedclass = '';
	$AddcardSelectedclass = '';
	$systemTipSelectedclass = '';
	$insurance_company_selected_class = '';

	if ($currentClass == 'reports') {
		$reportActiveclass = 'active';
	} elseif ($currentClass == 'jobs' && $currentMethod == 'documents') {
		$documentSelectedclass = 'class="active home-top-menu"';
	} elseif ($currentClass == 'jobs') {
		$JobActiveclass = 'class="active"';
	} elseif ($currentClass == 'leads') {
		$LeadActiveclass = 'class="active"';
	} elseif ($currentClass == 'cards' && $currentMethod == 'my_business_cards') {
		$BusinessActiveclass = 'active';
		//$showDroddownMenuCard = 'style="display:block"';
		$cardSelectedclass = 'class="active"';
	} elseif ($currentClass == 'cards' && $currentMethod == 'list_business_cards') {
		$BusinessActiveclass = 'active';
		$listCardSelected = 'class="active"';
		//$showDroddownMenuCard = 'style="display:block"';
	
	} elseif ($currentClass == 'cards' && $currentMethod == 'view') {
		$BusinessActiveclass = 'active';
		//$showDroddownMenuCard = 'style="display:block"';
		$cardViewSelectedclass = 'class="active"';
	} elseif ($currentClass == 'cards' && $currentMethod == 'add') {
		$BusinessActiveclass = 'active';
		//$showDroddownMenuCard = 'style="display:block"';
		$AddcardSelectedclass = 'class="active"';
	} elseif ($currentClass == 'payments') {
		$PaymentActiveclass = 'class="active"';
	} elseif ($currentClass == 'dashboard') {
		$HomeActiveclass = 'class="active"';
	} elseif ($currentClass == 'scenarios' || $currentClass == 'slam') {
		$ScenariosActiveclass = 'class="active"';
	} elseif ($currentClass == 'itemlist') {
		$invoiceActiveclass = 'class="active"';
	} elseif ($currentClass == 'tools') {
		$adminActiveclass = 'active';
	} elseif ($currentClass == 'home') {
		$HomeActiveclass = 'class="active"';
	} elseif ($currentClass == 'jobs') {
		$reportActiveclass = 'class="active"';
	} elseif ($currentClass == 'vendor') {
		//$adminActiveclass = 'active';
		//$showDroddownMenu = 'style="display:block"';
		$VendorSelectedclass = 'class="active"';
	} elseif ($currentClass == 'cardcategories') {
		$BusinessActiveclass = 'active';
		//$showDroddownMenuCard = 'style="display:block"';
		$CategorySelectedclass = 'class="active"';
	} elseif ($currentClass == 'users') {
		$adminActiveclass = 'active';
		//$showDroddownMenu = 'style="display:block"';
		$UserSelectedclass = 'class="active"';
	} elseif ($currentClass == 'client') {
		//$adminActiveclass = 'active';
		//$showDroddownMenu = 'style="display:block"';
		$ClientSelectedclass = 'class="active"';
	} elseif ($currentClass == 'announcements') {
		$adminActiveclass = 'active';
		//$showDroddownMenu = 'style="display:block"';
		//$ClientSelectedclass = 'class="active"';
	} elseif ($currentClass == 'people') {
		$PeopleSelectedclass = 'active';
	} elseif ($currentClass == 'accounting') {
		//$adminActiveclass = 'active';
		//$showDroddownMenu = 'style="display:block"';
		$AccountingSelectedclass = 'class="active"';
	} elseif ($currentClass == 'privileges') {
		$adminActiveclass = 'active';
		//$showDroddownMenu = 'style="display:block"';
		$PrivilegesSelectedclass = 'class="active"';
	} elseif ($currentClass == 'company' && $currentMethod == 'index') {
		//$adminActiveclass = 'active';
		$CompanySelectedclass = 'class="active"';
		///$showDroddownMenu = 'style="display:block"';
	} elseif ($currentClass == 'company' && ($currentMethod == 'company_management' || $currentMethod == 'company_add' || $currentMethod == 'company_edit')) {
		//$adminActiveclass = 'active';
		$CompanyManageSelectedclass = 'class="active"';
		//$showDroddownMenu = 'style="display:block"';
	} elseif ($currentClass == 'systemtip') {
		$adminActiveclass = 'active';
		$systemTipSelectedclass = 'class="active"';
		//$showDroddownMenu = 'style="display:block"';
	} elseif ($currentClass == 'insurancecompany') {
		$adminActiveclass = 'active';
		$insurance_company_selected_class = 'class="active"';
		//$showDroddownMenu = 'style="display:block"';
	} else {

	}
	?>

	<?php if ($CI->session->userdata('desktop') == true) { ?>
		<link rel="stylesheet" href="<?php echo SITE_THEME; ?>default/assets/css/unresponsive.css" media="screen">
	<?php } ?>


	<?php
	include('themes/default/assets/js/customjs.php');
	?>


	<script src="<?php echo SITE_THEME; ?>default/assets/js/jobcapperjs.js"></script>
</head>
<input type="hidden" id="refreshed" value="no">