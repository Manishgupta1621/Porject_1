<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class Slam extends MY_Controller {

	var $data = array();

	var $error = array();

	var $template = array();

	var $middle = '';

	var $left = '';

	var $right = '';

	public function __construct() {

		parent::__construct();

		parent::gettheme();

		parent::validateUserLogin();

		$this->load->helper('general');

		$this->load->model(array('SlamModel','JobModel'));
        /*
          @added by ahan kumar
          @added on 30-08-2019
        */
		if(check_privileges('slam-page')==false){
					redirect("dashboard/nopermisson");
			}

	  }

	/**

	* Function Name - index()

	* Function Description  -   Show Slam Details (Search and Sort)

	*/

	public function index(){

		$this->data['estimateDetail']=$this->SlamModel->getEstimatedDetail();

		$this->load->view('slam/index',$this->data);

	}

	

	/**

	* Function Name - add()

	* Function Description  -   Add Slam Details

	*/

	public function add(){

		if(check_privileges('add-slam')==false){
					redirect("dashboard/nopermisson");
		}

		$this->data['client'] = $this->JobModel->getClient();

		$this->load->view('slam/add',$this->data);



	}

	

	/**

	* Function Name - addSlam()

	* Function Description  -   add slam job detail

	*/

	public function addSlam($jobId=''){

		 if(check_privileges('edit-slam')==false){
					redirect("dashboard/nopermisson");
		}

		if(!empty($jobId)) {

			$this->data['trades']=$this->SlamModel->getTrades();//call model method

			$this->data['tradesScope']=$this->SlamModel->getTradesScope('M',$jobId);//call model method

			

			$this->session->set_userdata('SlamID',$result->ID);

			echo $this->session->userdata('SlamID');

		}

		$newJObAdded=0;

		//new job section

		if($this->input->post() || $this->input->get()) {

			if($this->input->get('client')!=0){

					$UserId = $this->session->userdata('user_id');

					$entityDataJob = array(

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

					);

					

					//entity save

					$entity = $this->UniversalModel->save(TABLE_ENTITY,$entityDataJob);

					

					//job base save

					$JobBaseData = array(	

						'Name'=>'', 		

						'PaymentSettingsID'=>'0',

						'EntityID'=>$entity,

						'ContractAmount'=>'0.00',

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId		

					);

					$this->db->query("SET FOREIGN_KEY_CHECKS=0");

					$jobbase =  $this->UniversalModel->save(TABLE_JOB_BASE,$JobBaseData);

					$this->db->query("SET FOREIGN_KEY_CHECKS=0");

					//job address save

					$JobAddressData = array(

						'AddressLine1'=>$this->input->post('Jobaddress1'),

						'AddressLine2'=>$this->input->post('Jobaddress2'),

						'City'=>$this->input->post('Jobcity'),

						'State'=>$this->input->post('Jobstate'),						

						'Zip'=>$this->input->post('Jobzip'),

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

					);

					$JobAddress =  $this->UniversalModel->save(TABLE_ADDRESS,$JobAddressData);

					

					//job table insertion

					$JobData = array(	

						'JobBaseID'=>$jobbase, 

						'JobNumber'=>'0',

						'JobLabel'=>'',

						'JobAddress'=>$JobAddress,

						'ClientID'=>$this->input->post('client'),

						'JobPreset'=>'',

						'CompanyID'=>'0',

						'ClaimNumber'=>'0',

						'JobStatus_ID'=>'8',

					);

					$job =  $this->UniversalModel->save(TABLE_JOB,$JobData);

					

					$data['jobID']=$job;

					$data['Estimate']=$this->input->get('Estimate');

					if($lastInsertId=$this->SlamModel->addSlam($data)){

						$this->session->set_userdata('SlamID',$lastInsertId);

						$this->session->set_userdata('SlamEstimate',$data['Estimate']);

							$dataforSalesPerson['JobID'] 	=  $job; 

							$dataforSalesPerson['PersonID'] =  '36'; 

							$dataforSalesPerson['RoleID'] 	='1'; 

							$this->UniversalModel->save(TABLE_JOB_ASSIGNMENT,$dataforSalesPerson);

							echo $data['jobID'];die;

					}

				}

		

				if($this->input->post('JobID')) {

					$data['jobID']=$this->input->post('JobID');

					$data['Estimate']=$this->input->post('Estimate');

					if($lastInsertId=$this->SlamModel->addSlam($data)){

						$this->session->set_userdata('SlamID',$lastInsertId);

						$this->session->set_userdata('SlamEstimate',$data['Estimate']);

					}

				}

		

				

		}

		else{

			if(!empty($jobId)) {

				$query=$this->db->get_Where('slam',array('JobID'=>$jobId));

				$result=$query->row();

				$this->session->set_userdata('SlamID',$result->ID);

			}

		}

		$this->load->view('slam/addSlam',$this->data);

	}

	

	

	

	

	

	

	

	/**

	* Function Name - addMaterial()

	* Function Description  -   add labour detail

	*/

	public function addMaterial(){

	

		//echo "<pre>";print_r($_POST);

		if($this->input->post()){

			$data['SlamID']=$this->session->userdata('SlamID');

			$data['Type']='M';

			$data['TradeID']=$this->input->post('TradeID');;

			$postData=$this->input->post();

			if($this->input->post('posttype')=='blank'){

				$data['Details']='';

				$data['Cost']=$postData['Cost'];

				

			}else{

				

				$jsonData['work_description']=$postData['work_description'];

				$jsonData['qty']=$postData['qty'];

				$jsonData['price']=$postData['price'];

				$jsonData['product_id']=$postData['product_id'];

				$jsonData['waste']=empty($postData['waste'])?'0':$postData['waste'];

				$jsonData['tax']=empty($postData['tax'])?'0':$postData['tax'];

				$jsonData['subtotal']=$postData['Cost'];

				$data['Details']=json_encode($jsonData);

				$data['Cost']=$postData['Cost']*(1+($postData['waste']/100))*(1+($postData['tax']/100));

				

			}

						

			$lastInsertId=$this->SlamModel->addLabourMaterial($data);

				

			$row=$this->getLastRecord($lastInsertId);//call last added record

			$jTableResult = array();

			$jTableResult['Result'] = "OK";

			$jTableResult['Record'] = $row;

			print json_encode($jTableResult);die;

		}

	}

	

	//get last added or updated record

	function getLastRecord($id=''){

		$row=$this->SlamModel->getLastInsertedRecord($id);

			//echo "<pre>";print_r($row);

			if(!empty($row)){

				$data=$row[0];

				$details=json_decode($row[0]['Details']);

				$data['work_description']=$details->work_description;

				$data['qty']=$details->qty;

				$data['price']=number_format($details->price,2);

				if($row[0]['Type']=='M'){

					$data['product_id']=$details->product_id;

					$data['waste']=number_format($details->waste,2);

					$data['tax']=number_format($details->tax,2);

				}

				unset($data['Details']);

				//echo "<pre>";print_r($data);die;

			}

			return $data;

	}

	

	/**

	* Function Name - materialList()

	* Function Description  -   scope detail for material

	*/

	function materialList($id='',$type=''){

		$rows=$this->SlamModel->getAllScopeData($id);

		//echo "<pre>";print_r($rows);die;

		if(!empty($rows)){

			$totalTrade=0;

			foreach($rows as $key=>$val){

				$data[$key]=$val;

				$details=json_decode($val['Details']);

			

				$data[$key]['work_description']=$details->work_description;

				$data[$key]['qty']=$details->qty;

				$data[$key]['price']=number_format($details->price,2);

				$data[$key]['product_id']=$details->product_id;

				$data[$key]['waste']=number_format($details->waste,2);

				$data[$key]['tax']=number_format($details->tax,2);

				$totalTrade+=$val['Cost'];

				unset($data[$key]['Details']);

				

			}

			$data[0]['totalTrade']=$totalTrade;

		}

		$jTableResult = array();

		$jTableResult['Result'] = "OK";

		$jTableResult['Records'] = $data;

		if($type){

			return $data;

		}

		echo json_encode($jTableResult);die;

	}

	

	function delete(){

		$id=$this->input->post('ID');

		$deleted=$this->SlamModel->delete($id);

		if($deleted){

			$jTableResult = array();

			$jTableResult['Result'] = "OK";

			print json_encode($jTableResult);

		}

	}

	

	//edit scope material

	function editSCope(){

		$id=$this->input->post('ID');

		if($id){

			$edit=$this->SlamModel->editScopeM($id);

			$row=$this->getLastRecord($id);//call last added record

			$jTableResult = array();

			$jTableResult['Result'] = "OK";

			$jTableResult['Record'] = $row;

			print json_encode($jTableResult);die;

		}

	}

	

	

	

	/**



	* Function Name - getJobs()



	* Function Description  -   get all jobs



	*/



	public function getJobs(){					

		if($allJobs=$this->SlamModel->getJObs($this->input->get('term'))){

			$data['suggestions']=$allJobs;

			echo json_encode($allJobs);die;

		}

	}

	

	public function addLabour($jobId=''){

		$this->data['trades']=$this->SlamModel->getTrades();//call model method

		$this->data['tradesScope']=$this->SlamModel->getTradesScope('L',$jobId);//call model method

		$this->load->view('slam/addLabour',$this->data);	

	}

	

	

	

	/**

	* Function Name - addLabourInfo()

	* Function Description  -   addLabourInfo detail

	*/

	public function addLabourInfo(){

		//echo "<pre>";print_r($_POST);die;

		$query=$this->db->get_Where('slam',array('JobID'=>$jobId));

		//echo $this->db->last_query();die;

		$result=$query->row();

		if($this->input->post()){

			$data['SlamID']=$this->session->userdata('SlamID');

			

			$data['Type']='L';

			$data['TradeID']=$this->input->post('TradeID');;

			$postData=$this->input->post();

			$jsonData['work_description']=$postData['work_description'];

			$jsonData['qty']=$postData['qty'];

			$jsonData['price']=$postData['price'];

			$jsonData['Cost']=$postData['qty']*$postData['price'];

			//echo "<pre>";print_r($jsonData);die;

			$data['Details']=json_encode($jsonData);

			$data['Cost']=$postData['qty']*$postData['price'];

			$lastInsertId=$this->SlamModel->addLabourMaterial($data);

				

			$row=$this->getLastRecord($lastInsertId);//call last added record

			$jTableResult = array();

			$jTableResult['Result'] = "OK";

			$jTableResult['Record'] = $row;

			print json_encode($jTableResult);die;

		}

	}

	

	/**

	* Function Name - labourList()

	* Function Description  -   scope detail for material

	*/

	function labourList($id='',$type=''){

		$rows=$this->SlamModel->getAllScopeLabur($id);

		//echo "<pre>";print_r($rows);die;*/

		if(!empty($rows)){

			foreach($rows as $key=>$val){

				$data[$key]=$val;

				$details=json_decode($val['Details']);

			

				$data[$key]['work_description']=$details->work_description;

				$data[$key]['qty']=$details->qty;

				$data[$key]['price']=number_format($details->price,2);

				unset($data[$key]['Details']);

				

			}

			

		}

		$jTableResult = array();

		$jTableResult['Result'] = "OK";

		$jTableResult['Records'] = $data;

		if($type){

			return $data;

		}

		echo json_encode($jTableResult);die;

	}

	

	/**

	* Function Name - deleteTrade()

	* Function Description  -   delete trade

	*/

	function deleteTrade($id){

		$this->SlamModel->deleteTrade($id,'M');

	}

	

	/**

	* Function Name - deleteTradeLabour()

	* Function Description  -   delete trade

	*/

	function deleteTradeLabour($id){

		$this->SlamModel->deleteTrade($id,'L');

	}

	

	/**

	* Function Name - updateEstimate()

	* Function Description  -   updateEstimate for slam

	*/

	function updateEstimate(){

		if($updated=$this->SlamModel->updateEstimate()){

			$this->session->set_userdata('SlamEstimate',$updated);

			echo number_format($updated,2);die;

		}else{

			echo "";die;

		}

	}

	

	/*

		empty purchase_order

	*/

	function purchase_order($id=''){

		$result=$this->materialList($id,'print');

		$this->data=array();

		if(!empty($result)){

			$jobDetail=$this->SlamModel->getJobDetail(@$result[0]['SlamID']);

			$this->data['jobDetail']=$jobDetail;

			$locationDetail=$this->SlamModel->getLocationDetail(@$jobDetail->ID);

			$this->data['locationDetail']=$locationDetail;

			$this->data['result']=$result;

		}

		$html=$this->load->view('slam/purchaseOrder',$this->data,true);

		$filename = time()."-".$jobDetail->ID."-purchase";

		$pdfFilePath = FCPATH."downloads/slamPurchase/$filename.pdf";

		if (file_exists($pdfFilePath) == FALSE){

			ini_set('memory_limit','64M');

			$this->load->library('pdf');

			$pdf = $this->pdf->load();

			$pdf->SetFooter('Copyright JobCapper LLC'.'|{PAGENO} of {nb}|'.date("m/d/Y"));

			$pdf->WriteHTML($html); // write the HTML into the PDF

			$pdf->Output($filename.'.pdf', 'I'); // save to file because we can

		}

	}

	

	/*

		empty work_order

	*/

	function work_order($id=''){

		$result=$this->labourList($id,'print');

		$this->data=array();

		//echo "<pre>";print_r($result);die;

		if(!empty($result)){

			$jobDetail=$this->SlamModel->getJobDetail(@$result[0]['SlamID']);

			$this->data['jobDetail']=$jobDetail;

			$locationDetail=$this->SlamModel->getLocationDetail(@$jobDetail->ID);

			$this->data['locationDetail']=$locationDetail;

			$this->data['result']=$result;

		}

		$html=$this->load->view('slam/workOrder',$this->data,true);

		$filename = time()."-".$jobDetail->ID."-work";

		$pdfFilePath = FCPATH."downloads/slamPurchase/$filename.pdf";

		if (file_exists($pdfFilePath) == FALSE){

			ini_set('memory_limit','64M');

			$this->load->library('pdf');

			$pdf = $this->pdf->load();

			$pdf->SetFooter('Copyright JobCapper LLC'.'|{PAGENO} of {nb}|'.date("m/d/Y"));

			$pdf->WriteHTML($html); // write the HTML into the PDF

			$pdf->Output($filename.'.pdf', 'I'); // save to file because we can

		}

	}

	

}







/* End of file slam.php */



/* Location: ./application/controllers/slam.php */