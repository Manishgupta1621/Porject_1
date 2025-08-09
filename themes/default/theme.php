<?php include 'elements/header.php'; ?>

<body <?php if ($this->session->userdata('iswizard') == true) { ?>class="wizardon" <?php } ?>>
	<?php if ($this->session->userdata('user_name') != "" && $this->session->userdata('iswizard') == true && $currentMethod != 'viewjobprint') {

		if ($currentMethod != 'checkwizard') {
			include 'elements/leftmenu.php';
			include 'elements/rightmenu.php';
		}
	}

	?>
	<div class="wrapper container" <?php if ($this->session->userdata('user_name') != "") {
	} else { ?> id="loginpage"
		<?php } ?>>
		<?php
		$IsPrint = $this->input->get('print');
		if ($currentClass == 'jobs' && $currentMethod == 'viewjob' && $IsPrint == 'yes') {
			include 'elements/navigation-print.php';
			echo $content;
		} else if ($currentClass == 'jobs' && $currentMethod == 'printinvoice') {
			include 'elements/navigation-print.php';
			echo $content;
		} else if ($currentClass == 'slam' && ($currentMethod == 'purchase_order' || $currentMethod == 'work_order') && $IsPrint == 'yes') {
			include 'elements/navigation-print.php';
			echo $content;
		} else if ($currentClass == 'reports' && $currentMethod == 'commission' && $IsPrint == 'yes' || $currentClass == 'reports' && $currentMethod == 'jobs' && $IsPrint == 'yes') {
			include 'elements/navigation-print.php';
			echo $content;
		} else {
			include 'elements/navigation.php';
			echo $content;
			?>
					</div>
		<?php include 'elements/footer.php'; ?>

				</body>

				</html>
<?php } ?>