 Chart Goes Here
<?php 
	require ('./gChart.php');
 
	
 $pie3dChart = new gPie3DChart();
$pie3dChart->addDataSet(array(112,315,66,40));
$pie3dChart->setLegend(array("first", "second", "third","fourth"));
$pie3dChart->setLabels(array("first", "second", "third","fourth"));
$pie3dChart->setColors(array("ff3344", "11ff11", "22aacc", "3333aa"));

?>
 Chart Goes Here
	<img src="<?php print $pie3dChart->getUrl();  ?>" />				