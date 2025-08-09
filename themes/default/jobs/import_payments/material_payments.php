<div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title" style='text-align:center;'>Import List</h4>
        </div>
        <div class="modal-body">
        <table class='priv_table'>
        <thead>
			<tr>
			 <th>Action</th>			
			 <th>Date</th>
			 <th>Amount</th>
			 <th>Note</th>			 
			</tr>
         </thead>
        <tbody>
	<?php foreach($import_csv_list as $key=>$list) { ?>
           <tr>
			 <?php if($list[0] !=''){  ?>
			   <td><a class="fa fa-edit table_ico yellow_ico" href='javascript:void(0);'></a></td>
			 <?php } else { ?>
			   <td><img src='<?php echo $_SESSION['DOCUMENT_ROOT'] ?>assets/addimport.png'></td>
			   <?php } ?>	 
			
           <td><?php echo $list[0] ?></td>
			 <td><?php echo $list[1] ?></td>
			 <td><?php echo $list[2] ?></td>
			
					
           </tr>
        <?php } ?>
        </tbody>
        
        </table>
          
        </div>
        <div class="modal-footer">
		  <button type="button" class="btn greenbtn" id='add_import_data'>Add Import</button>
          <button type="button" class="btn  redbtn" data-dismiss="modal">Cancel Import</button>
        </div>
      </div>
      
    </div>
  </div>
  
  <script>
  $('#add_import_data').click(function(){
	 
	 var importdata='<?php echo json_encode($import_csv_list,JSON_HEX_APOS);  ?>';	
	 $.ajax({
		 
		   url:'<?php echo site_url('jobs/add_import_materialPays/'.$jobaseid.'');  ?>',
		   type:'POST',
		    dataType: "json",
		   data:{import_data:importdata},
		   success:function(res)
		   {
			   console.log(res);
			   
			  window.location.href='<?php  echo base_url() ?>view-job/<?php echo $jobaseid ?>';
			     
			}
		 
		 
		 });
	  
  });
  
  </script>
  
