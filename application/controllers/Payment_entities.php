<?php

function entity_dropdown(){
	
	
	echo "eqewq"; die;
		
			
			//$data = array();
			//$searchData['entity_name'] = $this->input->post('entity_name');
			$dataRecords = $this->PaymentModel->searchEntityData('',0,100);
			$i = 0;
		//	echo $this->db->last_query();
			foreach($dataRecords as $record){			
				if($record['ClientName']!=NULL){
					$data[$i]['label'] = htmlspecialchars_decode($record['ClientName']." ");
					$data[$i]['Name'] = htmlspecialchars_decode($record['ClientName']);
					$data[$i]['category'] = htmlspecialchars_decode("Client");
				}elseif($record['PersonName']!=NULL){
					$data[$i]['label'] = htmlspecialchars_decode($record['PersonName']." ");
					$data[$i]['Name'] = htmlspecialchars_decode($record['PersonName']);
					$data[$i]['category'] = htmlspecialchars_decode("People");
				}elseif($record['VendorName']!=NULL){
				$data[$i]['label'] = htmlspecialchars_decode($record['VendorName']." ");
					$data[$i]['Name'] = htmlspecialchars_decode($record['VendorName']);
					$data[$i]['category'] = htmlspecialchars_decode("Vendor");
				}elseif($record['Name']!=NULL){
					$data[$i]['label'] = htmlspecialchars_decode($record['Name']." ");
					$data[$i]['Name'] = htmlspecialchars_decode($record['Name']." ");
					$data[$i]['category'] = htmlspecialchars_decode("Micellaneous");
					
				}else {
					$data[$i]['Name'] = '';
				}
				
				
				
				$data[$i]['EntityID'] =  htmlspecialchars_decode($record['EntityID']);
				$i++;	
		
			echo json_encode($data);
		
		
		}
	
	}
	




?>
