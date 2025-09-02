
<?php
    if (!empty($ItemRecords)) {
        foreach ($ItemRecords as $items) {
            ?>
           <tr id="row_<?php echo $items['ID']; ?>">                
                <td style="line-height: 1px;" ><a class="table_ico fa fa-check-circle green_ico" href="javascript:void(0)" onclick="addItemsInslider('<?php echo $items['ID']; ?>', '<?php echo $items['CategoryName'].' - '.$items['Code']; ?>', '<?php echo htmlspecialchars_encode($items['Description']); ?>','<?php echo $items['Multiplier']; ?>' ,'<?php echo $items['Price']; ?>' ,'custom_item')" ></a></td>
                <td class="text-left"><?php echo $items['CategoryName'].' - '.$items['Code']; ?></td>
                <td class="text-left"><?php echo $items['Description']; ?></td>
                <td class="text-left"><?php echo $items['Multiplier']; ?></td>
                <td class="inv_list_amt"><?php echo '$'.$items['Price']; ?></td>
                <td class="text-right"  style="width: 60px;"> 
                    <a href="javascript:void(0)" 
                        onclick='editCustomItem({
                            ID: <?php echo json_encode($items["ID"]); ?>,
                            CategoryID: <?php echo json_encode($items["CategoryID"]); ?>,
                            Code: <?php echo json_encode($items["Code"]); ?>,
                            Description: <?php echo json_encode($items["Description"]); ?>,
                            Per: <?php echo json_encode($items["Multiplier"]); ?>,
                            Price: <?php echo json_encode($items["Price"]); ?>
                        })' 
                        class="fa fa-edit table_ico yellow_ico" 
                        title="Edit">
                    </a>

                    <a class="fa fa-close table_ico red_ico deleteAction" title="Delete Job" href="javascript:void(0)" onclick="deleteCustomItem('<?php echo $items['ID'];?>',  '<?= site_url('Itemcustomlist/deleteAjax'); ?>')" >
                
                </td>
            </tr>
        <?php }
    }else{ ?>
        <tr> 
            <!-- <td colspan="5" style="text-align: center;">No Record Found</td> -->
        </tr>
<?php 
	} ?>