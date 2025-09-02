<?php $pageFrom = $this->input->get('param');
 if($pageFrom==COMPANY_ROLE_SALEPERSON){ ?>

<div class="rep_commission_addpayment">
  <?php if(check_privileges('Job-Owner-View')==true){ ?>
  <div class="col-md-100 greybg border-outer-table">
    <table class="table zredstyle sliding_table">
      <h3 style="text-align:center">Owner View</h3>
      <tr>
        <td width="50%" style="font-weight:bold;">Company Overhead:</td>
        <td width="25%" align="right" style="font-weight:bold;"><?php echo "$". number_format($CompanyOverhead,2);?></td>
        <td width="25%" align="right" style="font-weight:bold;"><?php echo number_format($CompanyOverheadPercentage,2);?>%</td>
      </tr>
      <tr>
        <td width="50%" style="font-weight:bold;">Gross Job Profit:</td>
        <td width="25%" align="right" style="font-weight:bold;"><?php echo "$". number_format ($GrossJobProfit,2);     ?></td>
        <td width="25%" align="right" style="font-weight:bold;"><?php echo number_format($GrossJobProfitPercentage,2);?>%</td>
      </tr>
      <tr>
        <td width="50%" style="font-weight:bold;">Total Job Commissions:</td>
        <td width="25%" align="right" style="font-weight:bold;"><?php echo  "$". number_format($TotalJobCommissions,2); ?></td>
        <td width="25%" align="right" style="font-weight:bold;"><?php   echo number_format($TotalCommissionPercentage,2); ?>
          % </td>
      </tr>
      <tr>
        <td width="50%" style="font-weight:bold;">Company Share of Profit:</td>
        <td width="25%" align="right" style="font-weight:bold;"><?php echo  "$". number_format($CompanyShareProfit,2); ?></td>
        <td width="25%" align="right" style="font-weight:bold;"></td>
      </tr>
      <tr>
        <td width="50%" style="font-weight:bold;">Total Company Job Profit:</td>
        <td width="25%" align="right" style="font-weight:bold;"><?php echo  "$". number_format($TotalCompanyJobProfit,2);  ?></td>
        <td width="25%" align="right" style="font-weight:bold;"></td>
      </tr>
    </table>
  </div>
  <?php } ?>
  <?php if(check_privileges('view-rep-commission')==true) { ?>
  <div class="col-md-100  greybg border-outer-table">
    <table class="table zredstyle sliding_table">
      <h3 style="text-align:center">Rep Commissions</h3>
      <tr></tr>
      <tr>
        <td width="50%" style="font-weight:bold;">Total Job Commission Earned:</td>
        <td width="25%" align="right" style="font-weight:bold;">$
          <?php   
echo number_format($TotalRepCommission,2);?></td>
        <td width="25%" align="right" style="font-weight:bold;"><?php     echo number_format($TotalRepCommissionPercentage,2);?>
          %</td>
      </tr>
      <tr>
        <td width="50%" style="font-weight:bold;">Payments From Detail:</td>
        <td width="25%" align="right" style="font-weight:bold;"><?php  echo '$'.number_format($CommissionPaid,2);?></td>
      </tr>
      <tr>
        <td width="50%" style="font-weight:bold;">Commission Balance:</td>
        <td width="25%" align="right" style="font-weight:bold;">$<?php echo number_format($CommissionBalanceDueRep,2);?></td>
        <td width="25%" align="right" style="font-weight:bold;"><?php  
  if($CommissionBalanceDueRepPercentage > 0) {
     echo number_format($CommissionBalanceDueRepPercentage,2);
  } else { echo '0.00';} ?>
          %</td>
      </tr>
      <tr>
        <td width="50%" style="font-weight:bold;">Draw Available:</td>
        <td width="25%" align="right" style="font-weight:bold;">$
          <?php
     echo  number_format ($AvailableDrawAmount,2);  
     ?></td>
        <td width="25%" align="right" style="font-weight:bold;"><?php   echo number_format($AvailableDrawAmountnPercentage,2);?>
          %</td>
      </tr>
    </table>
  </div>
  <?php } ?>
</div>
<?php } ?>
