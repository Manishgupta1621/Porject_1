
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
<?php 
		$name='';
		$email='';
		foreach($NameEmails as $NameEmail){
		if(!empty($NameEmail['ClientName'])){
		$name=$NameEmail['ClientName'];
		$email=$NameEmail['ClientEmail'];
		}elseif(!empty($NameEmail['PeopleName'])){
		$name=$NameEmail['PeopleName'];
		$email=$NameEmail['PeopleEmail'];
		}
		elseif(!empty($NameEmail['VenderName'])){
		$name=$NameEmail['VenderName'];
		$email=$NameEmail['VenderEmail'];
		}
		}
?>
<div class="row">	
<div class="col-md-50">

<span>BILL TO: <?php echo $name;?></span>

<address> </address>
</div>

<div class="col-md-50">
	<p><?php echo $email;?></p>
	<p>254-629-6548 (HOME) </p>
</div>

</div>

<div class="row">
<p><center><h2>Invoice #:<?php echo $invoicenumber; ?></h2></center></p>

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
		//pr($Results);
		if(!empty($Results)){
		foreach($Results as $Result){
		if($Result['EntityType']=='Invoice'){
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
		<?php echo $Result['Code']; ?>

	  </td>
	  <td><?php echo $Result['Desc']; ?> </td>
		<td><?php echo $Result['Qty']; ?></td>
		<td><?php echo $Result['Per']; ?></td>
		<td><?php echo $Result['Amount']; ?></td>
		
		</tr>
		<?php
		
		$paymentAmt += $Result["Amount"];

		}
		} 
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
	<td><?php echo $paymentAmt;?></td>
</tr>
<tr>
	<td>Tax :  </td>
	<td><?php echo $Result['Tax']; ?></td>
</tr>

<tr>
	<td>Discount :  </td>
	<td><?php echo $Result['Discount']; ?></td>
</tr>
<tr>
	<td>Previous Paid :  </td>
	<td><?php echo $Result['Previous_Paid']; ?></td>
</tr>

<tr>

<?php 
$tax_amount=$Result['Tax']+$Result['Discount']+$Result['Previous_Paid'];
$amount_due=$paymentAmt-$tax_amount;?>
	<td>Amount Due :  </td>
	<td><?php echo $amount_due;?></td>
</tr>
</table>

</div>

</div>

<h2><?php //var_dump($JobRecord) ?></h2>

