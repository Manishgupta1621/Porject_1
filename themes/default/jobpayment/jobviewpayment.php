<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-1.10.2.js"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css">
<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css" >
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script type="text/javascript">	
	$(document).ready(function() {
	
	// Datepicker Popups calender to Choose date.
			$("#payment_date_add").datepicker();
			$( "#payment_date_add" ).datepicker( "option", "dateFormat", "m/d/y" );
			$("#payment_date_add").datepicker('setDate', new Date());
			$("#amount").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: ' $'});
		});
		</script>
<?php
	$html='';
	$type='Material';
	switch($type){
		case 'Client':
		$html.=getTitle($type);
		$html.=getPaymentType($PaymentType);
		$html.=getAccountDropdown($AccountOption);
		$html.=addAccount();
		$html.=getDateAmount();
		break;
		case 'Material':
		$html.=getTitle($type);
		$html.=getPaymentType($PaymentType);
		$html.=getAccountDropdown($AccountOption);
		$html.=addAccount();
		$html.=getDateAmount();
		$html.=getVendorDropdown($vendor);
		break;
	}
	echo $html;
	
	
	