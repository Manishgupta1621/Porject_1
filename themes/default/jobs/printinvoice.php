
<?php /*<link rel="stylesheet" href="http://code.jquery.com/ui/1.11.0/themes/smoothness/jquery-ui.css">*/ ?>
<style type="text/css"> @import url("../../themes/default/assets/css/jobprintview.css"); </style>
<?php include('jobJS.php');?>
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
						<span style="width:100%; float:left; vertical-align;top; width:auto; margin-right:10px">
						<?php if($companyLogoPath!=''){ ?>
                        <img  id="location_image_upload_preview" src="<?php echo $companyLogoPath;?>" style="float:left; margin-top:-30px;width:auto;height:90px; margin-right:10px" />
						<?php }else{
						
						}?>&nbsp;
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
//pr($NameEmails);
		$name	= '';
		$email	= '';
		$phone	= '';
		foreach($NameEmails as $NameEmail){
			if(!empty($NameEmail['ClientName']) && trim($NameEmail['ClientName'])!=''){
			$name=$NameEmail['ClientName'];
			$email=$NameEmail['ClientEmail'];
			$phone=$NameEmail['ClientPhoneAreaCode'].'-'.$NameEmail['ClientPhoneNumber'] .'('.$NameEmail['ClientPhoneType'].')';
			$address=$NameEmail['ClientAddress'];
			}elseif(!empty($NameEmail['PeopleName']) && trim($NameEmail['PeopleName'])!=''){
			$name=$NameEmail['PeopleName'];
			$email=$NameEmail['PeopleEmail'];
			$phone=$NameEmail['PersonPhoneAreaCode'].'-'.$NameEmail['PersonPhoneNumber'] .'('.$NameEmail['PersonPhoneType'].')';
			$address=$NameEmail['PersonAddress'];
			}
			elseif(!empty($NameEmail['VendorName']) && trim($NameEmail['VendorName'])!=''){
			$name=$NameEmail['VendorName'];
			$email=$NameEmail['VendorEmail'];
			$phone=$NameEmail['VendorPhoneAreaCode'].'-'.$NameEmail['VendorPhoneNumber'] .'('.$NameEmail['VendorPhoneType'].')';
			$address=$NameEmail['VendorAddress'];
			}
		}
?>
<div class="row">	
<div class="col-md-50">
<table>
<tr>
<td ><span style="font-size:18px">BILL TO:</span> </td>
<td  ><span ><?php echo $name;?></span></td>
<td ></td>
<td>&nbsp;</td>


</tr>
<tr>
<td>&nbsp; </td>
<td><p style="font-size:12px;"><?php echo $address;?></p></td>
<td>

</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
</tr>
</table>
</div>

<div class="col-md-50">
<table>
<tr>
<td  >
<br/>
</td>
</tr>
<tr>
<td>
<span style="font-size:12px; margin-top:20px" ><?php echo $email; ?></span></td>
</tr>

<tr><td>
<span style="font-size:12px"><?php echo $phone; ?></span></td>
<td>&nbsp;</td>
</tr>
</table>


</div>

</div>

<div class="row">
<p ><center><h3 style="text-align:center">Invoice #:<?php echo $Results[0]["InvoiceNumber"]; ?></h3></center></p>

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
		//pr($Results);die();
		if(!empty($Results)){
		foreach($Results as $Result){
		if($Result['EntityType']=='Invoice'){
		//pr($Paydata);
		?>
		<tr class="middle_row">
		<td> <?php
		if(isset($Result['JobNumber']) && $Result['JobNumber']!=''){
		echo $Result['JobPreset'].'-'.$Result['JobNumber'].' '.$Result['JobClientName'];
		}
		?>
		</td>
		<td class="payment_category_column"> 
		<?php echo $Result['Code']; ?>

	  </td>
	  <td><?php echo $Result['Desc']; ?> </td>
		<td><?php echo $Result['Qty']; ?></td>
		<td><?php echo $Result['Per']!=''?'$'.$Result['Per']:'$0.00'; ?></td>
		<td><?php echo $Result['Amount']!=''?'$'.$Result['Amount']:'$0.00'; ?></td>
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

<div class="row">&nbsp;</div>
<div class="row">
<div class="col-md-50">&nbsp;</div>

<div class="col-md-50">
<table class="" id="slider_table" style="border:0px;  " cellpadding="20" cellspacing="20" >
<tr>
	<td style="width:70%; margin:10px; padding:5px;" >Subtotal : </td>
	<td><?php echo $paymentAmt!=''?'$'.$paymentAmt:'$0.00'; ?></td>
</tr>
<tr>
	<td style="width:70%; margin:10px; padding:5px;">Tax :  </td>
	<td><?php echo $Result['Tax']!=''?'$'.$Result['Tax']:'$0.00'; ?></td>
</tr>

<tr>
	<td style="width:70%; margin:10px; padding:5px;">Discount :  </td>
	<td><?php echo $Result['Discount']!=''?'$'.$Result['Discount']:'$0.00'; ?></td>
</tr>
<tr>
	<td style="width:70%; margin:10px; padding:5px;">Previous Paid :  </td>
	<td><?php echo $Result['Previous_Paid']!=''?'$'.$Result['Previous_Paid']:'$0.00'; ?></td>
</tr>

<tr>

<?php 
$tax_amount=$Result['Tax']+$Result['Discount']+$Result['Previous_Paid'];
$amount_due=$paymentAmt-$tax_amount;?>
	<td style="width:70%; margin:10px; padding:10px;">Amount Due :  </td>
	<td><?php echo $amount_due!=''?'$'.$amount_due:'$0.00'; ?></td>
</tr>
</table>

</div>

</div>

<h2><?php //var_dump($JobRecord) ?></h2>

