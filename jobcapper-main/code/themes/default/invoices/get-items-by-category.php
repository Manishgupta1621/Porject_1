
<?php
    if (!empty($ItemRecords)) {
        foreach ($ItemRecords as $items) {
            ?>
           <tr id="row_<?php echo $items['ID']; ?>">                
                <td style="line-height: 1px;" ><a class="table_ico fa fa-check-circle green_ico" href="javascript:void(0)" onclick="addItemsInslider('<?php echo $items['ID']; ?>', '<?php echo $items['CategoryName'].' - '.$items['Code']; ?>', '<?php echo htmlspecialchars_encode($items['Description']); ?>','<?php echo $items['Multiplier']; ?>' ,'<?php echo $items['Price']; ?>' ,'default_item')" ></a></td>
                <td class="text-left"><?php echo $items['CategoryName'].' - '.$items['Code']; ?></td>
                <td class="text-left"><?php echo $items['Description']; ?></td>
                <td class="text-left"><?php echo $items['Multiplier']; ?></td>
                <td class="inv_list_amt"><?php echo '$'.$items['Price']; ?></td>
            </tr>
        <?php }
    }else{ ?>
        <tr> 
            <td colspan="5">No Record Found</td>
        </tr>
<?php 
	} ?>