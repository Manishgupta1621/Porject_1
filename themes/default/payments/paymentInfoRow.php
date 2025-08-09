<td scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>"><?php echo $record['PaymentCategoryName'];?></td> 
          <td scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>"><?php echo $record['Direction'];?></td>  
          <td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>"> <a href="<?php echo $FromNameLink;?>"> <?php echo $FromName ."</a>"; 
		  if(strpos($record['Amount'], '-') !== false)
{
	echo '(Refund)';
}?> 

</td>
		    <td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>">  $<?php echo number_format(str_replace('-','',$record['Amount']),2);?></td>         
          <td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>"> <?php echo $record['CheckNum'];?></td>
          <td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>">
		  <a class="nocolor"  data-toggle="tooltip" title="<?php echo $record['Note'];?>">
		  <?php 
			  if(strlen($record['Note'])>50){
				echo substr($record['Note'],0,50)."...";
			  }else {
				   echo $record['Note'];
				  
			  }
			  ?>
			  </a>
		  </td>
		   
		   <td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>" ><?php  echo mdate($this->config->item('dateFormatString'),strtotime($record['Date'])); ?></td>
		   <td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>">
			$<?php echo number_format($BalanceAmount,2)?>
		  </td>
          <td style="vertical-align: middle;text-align:right;" class="text-muted">
		  <?php 

			 if(check_privileges('edit-payment')==true){ ?> 
			 <a  href="#"  onclick="edit_payment_section('<?php echo $record['PaymentID'];?>')" id="row_modal_1"  class="open-AddDialog " data-id="<?php echo $record['PaymentID'];?>" data-toggle="modal" data-target="#ajax_payment_form" title='Edit Payment'>
			 <i class="glyphicon glyphicon-edit glyphiconEditCstm" title="Edit"></i> </a>
		  <?php /*<a href="<?php echo site_url('edit-payment/'.$record['PaymentID']."?type=".$CompanyRole);?>"><i class="glyphicon glyphicon-edit glyphiconEditCstm" title="Edit"></i> </a>*/?>

		   <?php }  if(check_privileges('delete-payment')==true){ ?>
		  <a href="<?php echo site_url('payments/delete/'.$record['PaymentID']);?>" onclick="return deletePayment();"><i class="glyphicon glyphicon-trash glyphiconTrashCstm"  title="Delete"></i></a>
		   <?php }  ?>

		  </td>