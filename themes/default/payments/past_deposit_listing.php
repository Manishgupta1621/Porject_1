<?php

if(check_privileges('payments')==true){
		if(isset($getRecordsDeposited) && $getRecordsDeposited!="") {
			
			foreach($getRecordsDeposited as $record){ 
			
			$record['Date'] = date("m/d/Y",strtotime($record['Date']));
			
			?>
            
	<?php
	pr($getRecordsDeposited);
						
					}
				}
			}
		?>
		
        