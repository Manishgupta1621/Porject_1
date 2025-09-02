
<?php /*<link rel="stylesheet" href="http://code.jquery.com/ui/1.11.0/themes/smoothness/jquery-ui.css">*/ ?>
<style type="text/css"> @import url("../../themes/default/assets/css/jobprintview.css"); </style>

<script type='text/javascript'>
function printJob(){
	window.print();
	//window.close();	
}
function CloseJob(){	
	window.close();	
}
  </script>

<div class="jobprintview">
<div id="vendorpage" class="container">
	<div class="row">	
	  <div class="border-outer-table viewjobsales">
	   <div style="text-align:left;">
       
	   <?php 
	  // pr($LocationCompanyData);
	  
	  //pr($CompanyData);
	  
	   if($CompanyData->Logo!="" && $CompanyData->Logo!=NULL && file_exists(SITE_DOCUMENT_ROOT."assets/Locations/".$CompanyData->ID."/".$CompanyData->Logo)){
		  $companyLogoPath = base_url().'assets/Locations/'.$CompanyData->ID."/".$CompanyData->Logo;
		}else {
		  $companyLogoPath =  '';//base_url().'themes/default/assets/images/jobcap-report.jpg';
		} ?>
						<div style=" width:100%; float:left;">
						<span style="float:left; vertical-align;top; width:auto">
						<?php if($companyLogoPath!=''){ ?>
                        <img  id="location_image_upload_preview" src="<?php echo $companyLogoPath;?>" style="float:left; margin-top:-30px;width:auto;height:90px;" />
						<?php }else{
						
						}?>
						</span>
						 <span style="float:left; vertical-align;top; width:auto" >
						<?php
						  if(!empty($LocationCompanyData)){
                                 $j=1;
                                 $countnumadd='';

                                     foreach($LocationCompanyData as $comp_add){

                                 //echo '<pre>';print_r($comp_add);?>

                   
                      <br />

                      <span><?php echo $comp_add['AddressLine1'] ?></span><br />

                      <span><?php echo $comp_add['City'] ?></span>

                      <span><?php echo $comp_add['State'] ?></span>

                      <span><?php echo $comp_add['Zip'] ?></span>

                      <div class="clear"></div>

                    

                    <?php 
					$countnumadd = $j;
                                 $j++; } $countnumadd = $countnumadd+1; } 
								 ?></span></div>
						
</div>
<?php 
$totalrows = 3;
?>


 </div>
 
</div>

<div class="row">	
<div class="col-md-50">
<span>BILL TO: Emma Frost</span>
<address> </address>
</div>

<div class="col-md-50">
	<p>EmmaS@hotmail.com</p>
	<p>254-629-6548 (HOME) </p>
</div>

</div>

<div class="row">
<p><center><h2>Invoice #:1003</h2></center></p>

	<table class="cstm_tbl2" id="slider_table">
		<thead>
		<tr class="modified_head_tbl">
		<th>Job </th><th>Code </th><th>Desc </th>
		<th>Qty </th>
		<th>Per </th>
		<th>Amount </th>
		
		</tr>
		</thead>
		<tbody>
		<?php
		
		//pr($paymentAllData);	
		$tri  = 1;
		if(!empty($paymentAllData)){
		foreach($paymentAllData as $Paydata){
		//pr($Paydata);
		
		?>
		<tr class="middle_row">
		
		<a class="table_ico fa fa-search green_ico" href="<?php echo site_url('view-job/'.$Paydata["infoJobRecord"][0]['JobBaseID']);?>" ></a>   </td>
		<a class="table_ico fa fa-search green_ico" href="<?php echo site_url('view-job/'.$Paydata["infoJobRecord"][0]['JobBaseID']);?>" ></a>   </td>
		<td> <?php
		if(isset($Paydata["infoJobRecord"][0]['JobNumber']) && $Paydata["infoJobRecord"][0]['JobNumber']!=''){
		echo $Paydata["infoJobRecord"][0]['JobPreset'].'-'.$Paydata["infoJobRecord"][0]['JobNumber'].' '.$Paydata["infoJobRecord"][0]['ClientName'];
		}else{
		echo 'No Job';
		}
		?></td>
		<td class="payment_category_column"> 
		AO9834

	  </td>
	  <td>
		Remove Roof </td>
		<td>30</td>
		<td>$50.00</td>
		<td>$1500.00</td>
		
		</tr>
		<?php
		
		$paymentAmt += $Paydata["Amount"];
		
		} 
		}else{
		
		////single record
		?>
		<tr class="middle_row">
		
		<td> <?php 
		
		if(isset($infoJobRecord[0]['JobPreset']) && $infoJobRecord[0]['JobPreset']!=''){
		echo $infoJobRecord[0]['JobPreset'].'-'.$infoJobRecord[0]['JobNumber'].' '.$infoJobRecord[0]['ClientName'];
		}else{
		echo 'No Job';
		}
		
		?></td>
		
		<td class="payment_category_column"> 
		AO9834

	  </td>
	  <td>
		Remove Roof </td>
		<td>30</td>
		<td>$50.00</td>
		<td>$1500.00</td>
		
		</tr>
		<tr class="middle_row">
		
		<td> <?php 
		
		if(isset($infoJobRecord[0]['JobPreset']) && $infoJobRecord[0]['JobPreset']!=''){
		echo $infoJobRecord[0]['JobPreset'].'-'.$infoJobRecord[0]['JobNumber'].' '.$infoJobRecord[0]['ClientName'];
		}else{
		echo 'No Job';
		}
		
		?></td>
		
		<td class="payment_category_column"> 
		AO9834
	  </td>
	  <td>
		Remove Roof </td>
		<td>30</td>
		<td>$50.00</td>
		<td>$1500.00</td>
		
		</tr>
		<?php
		$paymentAmt += $paymentData[0]["Amount"];
		}
		?>
	</tbody>
</table>
</div>


<div class="row">
<div class="col-md-50"></div>

<div class="col-md-50">
<table class="cstm_tbl2" id="slider_table">
<tr>
	<td>Subtotal :  </td>
	<td>$ 3645.00</td>
</tr>
<tr>
	<td>Tax :  </td>
	<td>$ 0.00</td>
</tr>

<tr>
	<td>Discount :  </td>
	<td>$ 0.00</td>
</tr>
<tr>
	<td>Previous Paid :  </td>
	<td>$ 0.00</td>
</tr>

<tr>
	<td>Amount Due :  </td>
	<td>$ 3645.00</td>
</tr>
</table>

</div>

</div>

<h2><?php //var_dump($JobRecord) ?></h2>

