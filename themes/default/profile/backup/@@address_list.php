<div class="greybg">
                     <div class="top-margin clearfix">
                        <label class="col-md-24">Address:</label>
                        <div class="col-md-76">													<div id="address_msg">
                              <?php
                                 if(!empty($PersonAddresses)){
                                 $j=1;
                                 $countnumadd='';
                                     foreach($PersonAddresses as $person_add){
                                 //echo '<pre>';print_r($person_add);?>
                              <div id="add_<?php echo $j ?>" class="clas_colrmd col-md-100">
                                 <input type="hidden" id="address_id<?php echo $j ?>" name="address_id[<?php echo $j ?>]" value="<?php echo $person_add['AddressID'] ?>">
                                 <div class="col-md-20"><input type="hidden" id="addressline1<?php echo $j ?>" name="addressline1[<?php echo $j ?>]" value="<?php echo $person_add['AddressLine1'] ?>"><?php echo $person_add['AddressLine1'] ?></div>
                                 <div class=" col-md-20 "><input type="hidden" id="cities<?php echo $j ?>" name="cities[<?php echo $j ?>]" value="<?php echo $person_add['City'] ?>"><?php echo $person_add['City'] ?></div>
                                 <div class="col-md-5"><input type="hidden" id="states<?php echo $j ?>" name="states[<?php echo $j ?>]" value="<?php echo $person_add['State'] ?>"><?php echo $person_add['State'] ?></div>
                                 <div class="col-md-55">
                                    <div class="col-md-20 "><input type="hidden" id="zipcode<?php echo $j ?>" name="zipcode[<?php echo $j ?>]" value="<?php echo $person_add['Zip'] ?>"><?php echo $person_add['Zip'] ?></div>
                                    <div class="col-md-32"><input type="hidden" id="addresstype<?php echo $j ?>" name="addresstype[<?php echo $j ?>]" value="<?php echo $person_add['AddressType'] ?>"><?php echo $person_add['AddressType'] ?></div>
                                    <div class="col-md-48"><a class="btn btn-info btn-xs" id="edit_<?php echo $j ?>" href="javascript:void(0)" onclick="edit_add(<?php echo $j ?>)" >Edit</a> <a id="deladdress_<?php echo $j ?>" class="btn btn-danger btn-xs" href="javascript:void(0)" onclick="remove_add(<?php echo $j ?>)">Delete</a></div>
                                 </div>
                              </div>
                              <?php 
                                 $countnumadd = $j; 
                                 
                                 $j++; } $countnumadd = $countnumadd+1; } 
                                 
                                 // echo '<pre>';print_r($countnum);die;
                                 
                                 ?>
                           </div>
                        </div>
                     </div>
                     <div class="top-margin clearfix">
                        <div class="col-md-24"><label>Add New Address:</label></div>
                        <div class="col-md-35"><input type="text" class="form-control" name="address_line1" id="address_line1" onkeyup="changeC('address_line1')"></div>
                     </div>
                     <div class="top-margin clearfix">
                        <div class="col-md-24"><label>City:</label></div>
                        <div class="col-md-35"> <input type="text" class="form-control" name="city" id="city" onkeyup="changeC('city')"></div>
                     </div>
                     <div class="top-margin clearfix">
                        <div class="col-md-24"><label>State:</label></div>
                        <div class="col-md-35">
                                                      <select name="state" id="state" class="form-control">
                                                         
                              <?php foreach($States as $state) { ?>
                              <option value="<?php echo $state['state_code'];?>"><?php echo $state['state_code'];?></option>
                              <?php } ?>
                                         </select>
                        </div>
                     </div>
                     <div class="top-margin clearfix">
                        <div class="col-md-24"><label>Zip:</label></div>
                        <div class=" col-md-35"> <input type="text" class="form-control" name="zip" id="zip" maxlength="12" onkeyup="changeC('zip')"></div>
                     </div>
                     <div class="top-margin clearfix">
                        <div class="col-md-24"><label>Type:</label></div>
                        <div class="col-md-35">
                           <select name="address_type" id="address_type" class="form-control">
                                                           <?php foreach($AddressTypes as $type) { ?>
                              <option value="<?php echo $type['Name'];?>"><?php echo $type['Name'];?></option>
														   <?php } ?>
                                                         </select>
                        </div>
                     </div>
                     <input type="hidden" id="countnumadd" name="countnumadd" value="1">
                     <div class="top-margin clearfix">
                        <div class="col-md-24"><label class="col-md-20">&nbsp;</label></div>
                        <div class="col-md-40">
                           <input type="hidden" name="addressID" id="addressID">
                           <input type="button" id="address_submit" class="btn btn-action redbtn" value="Save Address" onclick="address_save()">   
                           <input type="button" id="cancel_address" class="btn btn-action blackbtn" value="Clear"> 
                        </div>
                     </div>
                                          </div>