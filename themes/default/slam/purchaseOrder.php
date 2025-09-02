
<style>

.purchase_order {
	margin:0 auto;
	width:900px;
	background:#fff;
	padding:20px;
	overflow:hidden;
}
.purchase_order_title {
	
}

.purchase_order table.main_table {
	border-collapse:collapse;
	margin-top:20px;
}
.purchase_order table.stable {
	border-bottom:1px solid rgba(0,0,0,0.4);
}
.purchase_order table.main_table tr th {
	background:#b51900;
	color:#fff;
	text-transform:uppercase;
	font:700 12px/14px arial;
	border:1px solid rgba(0,0,0,0.6);
	padding:10px 0;
}
.purchase_order table.main_table tr td {
	border:1px solid rgba(0,0,0,0.4);
	height:35px;
	padding:10px;
	color:#666;
	font:12px/16px arial;
	border-bottom:0;
	border-top:0;
}
.purchase_order table.main_table tr.leaset td.totals {
	border-top:1px solid rgba(0,0,0,0.4);
	border-bottom:1px solid rgba(0,0,0,0.4);
}
.purchase_order table.main_table tr.leaset td.totals2 {
	border-top:1px solid rgba(0,0,0,0.4);
}
.purchase_order table.main_table tr.leaset td.short {
	border-top:1px solid rgba(0,0,0,0.4);border-left:none;
}
.full_details {
	float:left;
	width:250px;
	margin-top:20px;
}
.full_details label {
	display:block;
	float:left;
	width:22%;
	text-transform:uppercase;
	font:700 12px/18px arial;
	color:#333;
}
.full_details .details {
	float:right;
	width:76%;
	color:#666;
	font:12px/17px arial;
}
.ship_to {
	float:right;
}
.purchase_order_row {
	float:left;
	width:100%;
}
.company_details {
	float:left;
	font:12px/18px arial;
	color:#333;
}
.company_address label, .dates label {
	font-weight:700;
	text-transform:uppercase;
}
.company_logo {
	float:left;
	width:100%;
	margin:0 0 10px 0;
}

.company_logo h1
{}
.dates {
	float:right;
	font:12px/18px arial;
	color:#333;
	text-align:right;
}
.instructions {
	float:left;
	margin-left:15px;
	margin-top:20px;
	color:#333;
	font:12px/16px open sans;
	width:100%;
}
.instructions li {
	margin-bottom:8px;
}
.signs {
	float:right;
	width:90%;
	border-top:1px solid #ccc;
	font:italic 12px/14px open sans;
	color:#000;
	padding-top:3px;
}
.signs label {
	float:right;
	padding:0 50px 0 0;
}
table.bottom_area, table.bottom_area tr td {
	border:none !important;
}
table.bottom_area tr td {
	vertical-align:bottom;
	height:80px;
}
.navbar {
	display:none;
}
</style>
<div class="purchase_order">
  <table cellpadding="0" cellspacing="0" width="100%" border="0">
    <tr>
      <td><div class="company_details">
          <div class="company_logo">
            <?php
		  $companyName='';
		if($locationDetail['company_name']!=""){
			$companyName=$locationDetail['company_name'];
		}
		?>
            <h1 style="font-size:18px; line-height:26px;"><?php echo $companyName?></h1> <br />
          </div>
          <?php
		$companyAddress = '';
		$companyPhone='';
		if($locationDetail['AddressLine1']!=""){
			$companyAddress.=$locationDetail['AddressLine1'].",";
		}
		if($locationDetail['City']!=""){
			$companyAddress.=$locationDetail['City'].",";
		}
		if($locationDetail['State']!=""){
			$companyAddress.=$locationDetail['State'].",";
		}
		if($locationDetail['Zip']!=""){
			$companyAddress.=$locationDetail['Zip'].",";
		}
		$companyAddress = rtrim($companyAddress,",");
	  ?>
          <div class="company_address">
            <p><?php echo $companyAddress?></p>
            <p>
              <?php if($locationDetail['phoneOffice']){ ?>
              <label>Phone:</label>
              <?php
		  //echo "<pre>";print_r($locationDetail['phoneFax']);
		
		if($locationDetail['phoneOffice']!=""){
				$companyPhone=$locationDetail['phoneOffice']['AreaCode']."-".$locationDetail['phoneOffice']['Number'];
		}?>
              <?php echo $companyPhone;}?>
              <?php 
			$companyFax='';
			if($companyPhone){
				echo ",";
			}
			if($locationDetail['phoneFax']!=""){
			$companyFax=$locationDetail['phoneFax']['AreaCode']."-".$locationDetail['phoneFax']['Number'];?>
              Fax: <?php echo $companyFax?></p>
            <?php } ?>
            <p style="display:none;">
              <label>Email:</label>
              abc@gmail.com</p>
          </div>
        </div></td>
      <td align="right"><h1 style="text-align:right;
	color:#b51900;
	font:700 22px/30px arial;
	text-transform:uppercase;
	margin-bottom:20px;" class="purchase_order_title"><?php echo @$result[0]['name']?> purchase order <br />
          <span style="text-align:right;
	font-size:11px;
	color:#666;
	text-transform:none;
	line-height:10px;">
          <label style="color:#000;">Job ID:</label>
          <strong><?php echo @$jobDetail->ID?></strong></span><br />
          <span style="text-align:right;
	font-size:11px;
	color:#666;
	text-transform:none;
	line-height:10px;">
          <label style="color:#000;">Job Name:</label>
          <strong><?php echo @$jobDetail->JobLabel?></strong></span> </h1></td>
    </tr>
  </table>
  <div class="purchase_order_row">
    <div class="dates">
      <p style="text-align:right;
	font-size:11px;
	color:#666;
	text-transform:none;
	line-height:10px;">
        <label style="color:#000;">DATE:</label>
        <strong><?php echo date('F d, Y')?></strong></p>
    </div>
  </div>
  <div class="purchase_order_row" style="display:none;">
    <div class="full_details vendor">
      <label>vendor:</label>
      <div class="details">
        <p>Name</p>
        <p>Company Name</p>
        <p>Street Address</p>
        <p>City,ST, ZIP Code</p>
        <p>Phone</p>
        <p>Customer ID</p>
      </div>
    </div>
    <div class="full_details ship_to">
      <label>SHip to:</label>
      <div class="details">
        <p>Name</p>
        <p>Company Name</p>
        <p>Street Address</p>
        <p>City,ST, ZIP Code</p>
        <p>Phone</p>
        <p>Customer ID</p>
      </div>
    </div>
  </div>
  <div class="purchase_order_row">
    <table cellpadding="0" cellspacing="0" border="0" width="100%" class="main_table">
      <tr>
        <th align="center">DESCription</th>
        <th align="right">unit price</th>
        <th align="center">QTY</th>
        <th align="right">line total</th>
      </tr>
      <?php //echo "<pre>";print_r($locationDetail);die;?>
      <?php
	  if(!empty($result)){
		foreach($result as $purchase){ ?>
      <tr>
        <td width="65%"><?php echo $purchase['work_description']?></td>
        <td width="15%" align="right"><?php if(!empty($purchase['price'])) { echo number_format($purchase['price'],2); }?></td>
        <td width="5%"><?php echo $purchase['qty']?></td>
        <td width="15%" align="right"><?php
			$total+=$purchase['Cost'];
			if(!empty($purchase['price'])) {
			echo "$".$purchase['Cost'];
			} ?></td>
      </tr>
      <?php } } ?>
      <tr class="leaset">
        <td align="right" colspan="3" class="short">TOTAL</td>
        <td class="totals" style="color:#000;" align="right"><b><?php echo @number_format($total,2)?></b></td>
      </tr>
    </table>
  </div>
  <div class="purchase_order_row">
    <table class="bottom_area" width="100%" border="0">
      <tr>
        <td width="55%">&nbsp;</td>
        <td width="40%" class="sign"><div style="width:100%; text-align:right;">Authorized by: <?php echo $this->session->all_userdata()['user_name'];?> 
            <!--<label>Date</label>--> 
          </div></td>
      </tr>
    </table>
  </div>
</div>
