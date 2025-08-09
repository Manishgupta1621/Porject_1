<?php
if($record['UserType']==4){
	echo '<span class="span_aboground ">P</span>';
}elseif($record['UserType']==1){	echo '<span class="span_aboground ">O</span>';}elseif($record['UserType']==3){
	if(isset($record['BusinessCategoryName']) && $record['BusinessCategoryName'] !='' ){
		echo '<span class="span_aboground orange_clr">'.substr(trim($record['BusinessCategoryName']),0,1).'</span>';
	}else{
		echo '<span class="span_aboground orange_clr">U</span>';
	}
}elseif($record['UserType']==5){
	if(isset($record['BusinessCategoryName']) && $record['BusinessCategoryName'] !='' ){
		echo '<span class="span_aboground pink_clr">'.substr(trim($record['BusinessCategoryName']),0,1).'</span>';	}
}elseif($record['UserType']==6){
if(isset($record['BusinessCategoryName']) && $record['BusinessCategoryName'] !='' ){
	echo '<span class="span_aboground purple_clr">'.substr(trim($record['BusinessCategoryName']),0,1).'</span>';
}else{
	echo '<span class="span_aboground purple_clr">U</span>';
}
}
else{
	echo '<span class="span_aboground">'.substr(trim($record['BusinessCategoryName']),0,1).'</span>';
} 
?>