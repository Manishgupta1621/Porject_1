<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
            <h4 id="myModalLabel" class="modal-title">Invoice Items</h4>
        </div>
        <div class="modal-body">

            <div class="slider_content_row_2 form-row">
                <div class="col-md-30 col-sm-30 col-xs-30">
                    Category :
                </div> 

                <div class="clearfix col-md-30 col-sm-30 col-xs-30">
                    <?php
                    if (!empty($CategoryRecords)) { 
                        $select_invoice_category_id = '' ;
                        if(isset($_invoice_category_id) && $_invoice_category_id!=''){
                            $select_invoice_category_id = $_invoice_category_id;
                        }
                        ?>
                        <select id="categorySelection" class="form-control">
                            <option value="">Select Category</option>
                            <?php
                            foreach ($CategoryRecords as $categories) {
                                ?>
                                <option <?php echo ($categories['ID'] == $select_invoice_category_id)?'selected':""; ?> value="<?php echo $categories['ID']; ?>"><?php echo $categories['Name']; ?></option>
                            <?php } ?>
                        </select>
                    <?php }
                    ?>
                </div>

            </div>  
            <div class="slider_content_row_2 form-row" style="margin:15px 0 !important;">

                <div class="clearfix col-md-60 col-sm-60 col-xs-60">
                    <div class="slider_content_row_2">
                        <div class="slider_txtfield">
                        <?php
                            /*$select_invoice_item_id = '' ;
                            if(isset($_invoice_item_id) && $_invoice_item_id!=''){
                                $select_invoice_item_id = $ItemRecords[0]['Code'];
                            }*/
			            ?>
                            <input type="text" class="form-control invoice_item_search ui-autocomplete-input" name="invoice_item_search" id="invoice_item_search" value="<?php echo $_invoice_item_search; ?>" placeholder="Search By Code and Description" autocomplete="off">
                            <input type="hidden" name="invoice_item_id" id="invoice_item_id" class="invoice_item_id">
                        </div>
                    </div>
                </div>
                <div class="col-md-35 col-sm-35 col-xs-35">
			        <input type="button" class="btn redbtn btn-action" id="searchInvoiceItems" value="Search">
			    </div> 

            </div>   

				<!--	
					@Developer: Ahan
					@Method: browse-invoice-items.php
					@Params: 
					@Creation Date: 12/8/2018
					@Description: correct table structure with correct values which is dynamically created when load item button on invoice page is clicked.
				-->

                <table class=" cstm_tbl2 jobpopup_modal table-data-text"> 
                    <thead>
                        <tr class="modified_head_tbl less-space">
                            <th>Select</th>
                            <th>Item</th>
                            <th>Description</th>
							<th>Per</th>
                            <th class="text-right">Price</th>                            
                        </tr>
                    </thead>
                    <tbody id="all_items">
                        <tr id="item_loading_image" style="display:none;">
                        <?php
                            $loadPath =  base_url().'assets/small-loading.gif'; ?>
                            <td colspan="5"><img  src="<?php echo $loadPath;?>" style="height:40px;" /></td>
                        </tr>
                        <?php
                        if (!empty($ItemRecords)) {
                            foreach ($ItemRecords as $items) {
                                ?>
                                <tr>                
                                    <td style="line-height: 1px;">
                                        <a 
                                            class="table_ico fa fa-check-circle green_ico" 
                                            href="javascript:void(0)" 
                                            onclick="addItemsInslider(
                                                '<?php echo $items['ID']; ?>',
                                                '<?php echo $items['CategoryName'].' - '.$items['Code']; ?>',
                                                '<?php echo htmlspecialchars_encode($items['Description']); ?>',
                                                '<?php echo $items['Multiplier']; ?>',
                                                '<?php echo $items['Price']; ?>',
                                                'default_item')">
                                        </a>
                                    </td>
                                    <td class="text-left"><?php echo $items['CategoryName'].' - '.$items['Code']; ?></td>
                                    <td class="text-left"><?php echo $items['Description']; ?></td>
									<td class="text-left"><?php echo $items['Multiplier']; ?></td>
                                    <td class="inv_list_amt"><?php echo $items['Price']; ?></td>                                    
                                </tr>
                            <?php }
                        }else{ ?>
                            <tr> 
                                <td colspan="5">No Record Found</td>
                            </tr>
                        <?php }
                        ?>
                    </tbody>
                </table>           

            </div>

        </div>  
    </div>
</div>    