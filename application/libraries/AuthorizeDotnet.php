<?php
  require APPPATH.'/third_party/authorozeDotNet/vendor/autoload.php';

  use net\authorize\api\contract\v1 as AnetAPI;

  use net\authorize\api\controller as AnetController;



  define("AUTHORIZENET_LOG_FILE", "phplog");

   //



  class AuthorizeDotnet{

  

  
  

  

  public function createCustomerProfile($cardnumber, $expiredate,  $email, $firstname, $lastname, $company, $address, $city, $state, $zip, $country, $description, $merchatCustId ){

	

	/* $numargs = func_num_args();

	$arg_list = func_get_args();

    for ($i = 0; $i < $numargs; $i++) {

        echo "Argument $i is: " . $arg_list[$i] . "\n";

    }die(); */

	  // 

      // Common setup for API credentials

      $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();

      $merchantAuthentication->setName(\SampleCode\Constants::MERCHANT_LOGIN_ID);

      $merchantAuthentication->setTransactionKey(\SampleCode\Constants::MERCHANT_TRANSACTION_KEY);

      $refId = 'ref' . time();



		// Create the payment data for a credit card

	  $creditCard = new AnetAPI\CreditCardType();

	  $creditCard->setCardNumber(  $cardnumber);

	  $creditCard->setExpirationDate( $expiredate);

	  $paymentCreditCard = new AnetAPI\PaymentType();

	  $paymentCreditCard->setCreditCard($creditCard);



	  // Create the Bill To info

	  $billto = new AnetAPI\CustomerAddressType();

	  $billto->setFirstName($firstname);

	  $billto->setLastName($lastname);

	  $billto->setCompany($company);

	  $billto->setAddress($address);

	  $billto->setCity($city);

	  $billto->setState($state);

	  $billto->setZip($zip);

	  $billto->setCountry($country);

	  

	 // Create a Customer Profile Request

	 //  1. create a Payment Profile

	 //  2. create a Customer Profile   

	 //  3. Submit a CreateCustomerProfile Request

	 //  4. Validate Profiiel ID returned



	  $paymentprofile = new AnetAPI\CustomerPaymentProfileType();



	  $paymentprofile->setCustomerType('individual');

	  $paymentprofile->setBillTo($billto);

	  $paymentprofile->setPayment($paymentCreditCard);

	  $paymentprofiles[] = $paymentprofile;

	  $customerprofile = new AnetAPI\CustomerProfileType();

	  $customerprofile->setDescription($description);



	  $customerprofile->setMerchantCustomerId($merchatCustId);

	  $customerprofile->setEmail($email);

	  $customerprofile->setPaymentProfiles($paymentprofiles);



	  $request = new AnetAPI\CreateCustomerProfileRequest();

	  $request->setMerchantAuthentication($merchantAuthentication);

	  $request->setRefId( $refId);

	  $request->setProfile($customerprofile);

	  $controller = new AnetController\CreateCustomerProfileController($request);

	  $response = $controller->executeWithApiResponse( \net\authorize\api\constants\ANetEnvironment::SANDBOX);

	  $respArr = array();

	  if (($response != null) && ($response->getMessages()->getResultCode() == "Ok") )

	  {	

		$respArr["ProfileId"] = $response->getCustomerProfileId() ;

		  //echo "Succesfully create customer profile : " . $response->getCustomerProfileId() . "\n";

		  $paymentProfiles = $response->getCustomerPaymentProfileIdList();

		  //echo "SUCCESS: PAYMENT PROFILE ID : " . $paymentProfiles[0] . "\n";

		  $respArr["PaymentProfileId"] = $paymentProfiles[0];

	   }

	  else

	  {

		  /* echo "ERROR :  Invalid response\n";*/

		  $errorMessages = $response->getMessages()->getMessage();

         // echo "Response : " . $errorMessages[0]->getCode() . "  " .$errorMessages[0]->getText() . "\n"; 

		  $respArr["errorCode"] = $errorMessages[0]->getCode();

		  $respArr["errorText"] = $errorMessages[0]->getText();

	  } 

	  return $respArr;

	  //return $response;

  }

  

  

  public function chargeCustomerProfile($profileid, $paymentprofileid, $amount){

    // Common setup for API credentials

    $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();

    $merchantAuthentication->setName(\SampleCode\Constants::MERCHANT_LOGIN_ID);

    $merchantAuthentication->setTransactionKey(\SampleCode\Constants::MERCHANT_TRANSACTION_KEY);

    $refId = 'ref' . time();



    $profileToCharge = new AnetAPI\CustomerProfilePaymentType();

    $profileToCharge->setCustomerProfileId($profileid);

    $paymentProfile = new AnetAPI\PaymentProfileType();

    $paymentProfile->setPaymentProfileId($paymentprofileid);

    $profileToCharge->setPaymentProfile($paymentProfile);



    $transactionRequestType = new AnetAPI\TransactionRequestType();

    $transactionRequestType->setTransactionType( "authCaptureTransaction"); 

    $transactionRequestType->setAmount($amount);

    $transactionRequestType->setProfile($profileToCharge);



    $request = new AnetAPI\CreateTransactionRequest();

    $request->setMerchantAuthentication($merchantAuthentication);

    $request->setRefId($refId);

    $request->setTransactionRequest( $transactionRequestType);

    $controller = new AnetController\CreateTransactionController($request);

    $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);

    // pr($response); die;

	$resArr = array();

	

    if ($response != null)

    {

      if($response->getMessages()->getResultCode() == \SampleCode\Constants::RESPONSE_OK)

      {

        $tresponse = $response->getTransactionResponse();

        

	      if ($tresponse != null && $tresponse->getMessages() != null)   

        {

          $resArr["ResponseCode"] = $tresponse->getResponseCode();

          $resArr["AuthCode"] = $tresponse->getAuthCode();

          $resArr["TransId"] = $tresponse->getTransId();

          $resArr["Code"] = $tresponse->getMessages()[0]->getCode(); 

	      $resArr["Description"] = $tresponse->getMessages()[0]->getDescription();

        }

        else

        {

       

          if($tresponse->getErrors() != null)

          {

            $resArr["ErrorCode"] = $tresponse->getErrors()[0]->getErrorCode();

            $resArr["ErrorText"] = $tresponse->getErrors()[0]->getErrorText();            

          }

        }

      }

      else

      {

        $tresponse = $response->getTransactionResponse();

        if($tresponse != null && $tresponse->getErrors() != null)

        {

          $resArr["ErrorCode"] = $tresponse->getErrors()[0]->getErrorCode();

          $resArr["ErrorText"] = $tresponse->getErrors()[0]->getErrorText();                      

        }

        else

        {

          $resArr["ErrorCode"] = $response->getMessages()->getMessage()[0]->getCode();

          $resArr["ErrorText"] = $response->getMessages()->getMessage()[0]->getText();

        }

      }

    }

    else

    {

     $resArr["ErrorCode"] = "0";

     $resArr["ErrorText"] =  "No response returned";

    }



    return $resArr;

  }

  
  public function chargeAfterCreatingCustomerProfile($profileid, $paymentprofileid, $amount){
    // Common setup for API credentials
    $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
    $merchantAuthentication->setName(\SampleCode\Constants::MERCHANT_LOGIN_ID);
    $merchantAuthentication->setTransactionKey(\SampleCode\Constants::MERCHANT_TRANSACTION_KEY);
    $refId = 'ref' . time();

    $profileToCharge = new AnetAPI\CustomerProfilePaymentType();
    $profileToCharge->setCustomerProfileId($profileid);
    $paymentProfile = new AnetAPI\PaymentProfileType();
    $paymentProfile->setPaymentProfileId($paymentprofileid);
    $profileToCharge->setPaymentProfile($paymentProfile);

    $transactionRequestType = new AnetAPI\TransactionRequestType();
    $transactionRequestType->setTransactionType( "authOnlyTransaction"); 
    $transactionRequestType->setAmount($amount);
    $transactionRequestType->setProfile($profileToCharge);

    $request = new AnetAPI\CreateTransactionRequest();
    $request->setMerchantAuthentication($merchantAuthentication);
    $request->setRefId( $refId);
    $request->setTransactionRequest( $transactionRequestType);
    $controller = new AnetController\CreateTransactionController($request);
    $response = $controller->executeWithApiResponse( \net\authorize\api\constants\ANetEnvironment::SANDBOX);
    // pr($response); die;
	$resArr = array();
	
    if ($response != null)
    {
      if($response->getMessages()->getResultCode() == \SampleCode\Constants::RESPONSE_OK)
      {
        $tresponse = $response->getTransactionResponse();
        
	      if ($tresponse != null && $tresponse->getMessages() != null)   
        {
          $resArr["ResponseCode"] = $tresponse->getResponseCode();
          $resArr["AuthCode"] = $tresponse->getAuthCode();
          $resArr["TransId"] = $tresponse->getTransId();
          $resArr["Code"] = $tresponse->getMessages()[0]->getCode(); 
	      $resArr["Description"] = $tresponse->getMessages()[0]->getDescription();
        }
        else
        {
       
          if($tresponse->getErrors() != null)
          {
            $resArr["ErrorCode"] = $tresponse->getErrors()[0]->getErrorCode();
            $resArr["ErrorText"] = $tresponse->getErrors()[0]->getErrorText();            
          }
        }
      }
      else
      {
        $tresponse = $response->getTransactionResponse();
        if($tresponse != null && $tresponse->getErrors() != null)
        {
          $resArr["ErrorCode"] = $tresponse->getErrors()[0]->getErrorCode();
          $resArr["ErrorText"] = $tresponse->getErrors()[0]->getErrorText();                      
        }
        else
        {
          $resArr["ErrorCode"] = $response->getMessages()->getMessage()[0]->getCode();
          $resArr["ErrorText"] = $response->getMessages()->getMessage()[0]->getText();
        }
      }
    }
    else
    {
     $resArr["ErrorCode"] = "0";
     $resArr["ErrorText"] =  "No response returned";
    }
    return $resArr;
  }
 
 

  public function deleteCustomerProfile($customerProfileId)

  {

	  // Common setup for API credentials

	  $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();

	  $merchantAuthentication->setName(\SampleCode\Constants::MERCHANT_LOGIN_ID);

      $merchantAuthentication->setTransactionKey(\SampleCode\Constants::MERCHANT_TRANSACTION_KEY);

      $refId = 'ref' . time();



	  // Delete an existing customer profile  

	  $request = new AnetAPI\DeleteCustomerProfileRequest();

	  $request->setMerchantAuthentication($merchantAuthentication);

	  $request->setCustomerProfileId( $customerProfileId );



	  $controller = new AnetController\DeleteCustomerProfileController($request);

	  $response = $controller->executeWithApiResponse( \net\authorize\api\constants\ANetEnvironment::SANDBOX);

	  $resArr = array();

	  

	  if (($response != null) && ($response->getMessages()->getResultCode() == "Ok") )

	  {

		$resArr["ResponseCode"] = $response->getMessages()->getResultCode();

		//echo "DeleteCustomerProfile SUCCESS : " .  "\n";

	  

	  }else{

	  

		//echo "ERROR :  DeleteCustomerProfile: Invalid response\n";

		$errorMessages = $response->getMessages()->getMessage();

		

		$resArr["errorCode"] = $errorMessages[0]->getCode();

		$resArr["errorCode"] = $errorMessages[0]->getCode();

		

		//echo "Response : " . $errorMessages[0]->getCode() . "  " .$errorMessages[0]->getText() . "\n";

	  }



	  return $response;

  }

	

	

	

	

	

	public function updateCustomerPaymentProfile($customerProfileId,

      $customerPaymentProfileId, $creditCardNumber, $expirationDate,  $email_address, $firstName, $lastName, $companyName, $customerAddress, $customerCity, $customerState, $customerZip, $country, $description )

	{

	  // Common setup for API credentials

	  $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();

	  $merchantAuthentication->setName(\SampleCode\Constants::MERCHANT_LOGIN_ID);

      $merchantAuthentication->setTransactionKey(\SampleCode\Constants::MERCHANT_TRANSACTION_KEY);

      $refId = 'ref' . time();



	  //Set profile ids of profile to be updated

	  $request = new AnetAPI\UpdateCustomerPaymentProfileRequest();

	  $request->setMerchantAuthentication($merchantAuthentication);

	  $request->setCustomerProfileId($customerProfileId);

	  $controller = new AnetController\GetCustomerProfileController($request);





	  // We're updating the billing address but everything has to be passed in an update

	  // For card information you can pass exactly what comes back from an GetCustomerPaymentProfile

	  // if you don't need to update that info

	  $creditCard = new AnetAPI\CreditCardType();

	  $creditCard->setCardNumber( $creditCardNumber );

	  $creditCard->setExpirationDate( $expirationDate);

	  $paymentCreditCard = new AnetAPI\PaymentType();

	  $paymentCreditCard->setCreditCard($creditCard);

	  //$email_address,$companyName, $description



	  // Create the Bill To info for new payment type

	  $billto = new AnetAPI\CustomerAddressType();

	  $billto->setFirstName($firstName);

	  $billto->setLastName($lastName);

	  $billto->setAddress($customerAddress);

	  $billto->setCity($customerCity);

	  $billto->setState($customerState);

	  $billto->setZip($customerZip);

	  /* $billto->setPhoneNumber("000-000-0000");

	  $billto->setfaxNumber("999-999-9999"); */

	  $billto->setCountry($country);

	  



	  // Create the Customer Payment Profile object

	  $paymentprofile = new AnetAPI\CustomerPaymentProfileExType();

	  $paymentprofile->setCustomerPaymentProfileId($customerPaymentProfileId);

	  $paymentprofile->setBillTo($billto);

	  $paymentprofile->setPayment($paymentCreditCard);



	  // Submit a UpdatePaymentProfileRequest

	  $request->setPaymentProfile( $paymentprofile );



	  $controller = new AnetController\UpdateCustomerPaymentProfileController($request);

	  $response = $controller->executeWithApiResponse( \net\authorize\api\constants\ANetEnvironment::SANDBOX);

	  if (($response != null) && ($response->getMessages()->getResultCode() == "Ok") )

	  {

		// echo "Update Customer Payment Profile SUCCESS: " . "\n";

		 

		 // Update only returns success or fail, if success

		 // confirm the update by doing a GetCustomerPaymentProfile

		 $getRequest = new AnetAPI\GetCustomerPaymentProfileRequest();

		 $getRequest->setMerchantAuthentication($merchantAuthentication);

		 $getRequest->setRefId( $refId);

		 $getRequest->setCustomerProfileId($customerProfileId);

		 $getRequest->setCustomerPaymentProfileId($customerPaymentProfileId);



		 $controller = new AnetController\GetCustomerPaymentProfileController($getRequest);

		 $response = $controller->executeWithApiResponse( \net\authorize\api\constants\ANetEnvironment::SANDBOX);

		 $respArr = array();

		 if(($response != null)){

			  if ($response->getMessages()->getResultCode() == "Ok")

			  {

			  		$respArr['ProfileId'] = $response->getPaymentProfile()->getCustomerProfileId();

			  		$respArr['PaymentProfileId'] = $response->getPaymentProfile()->getCustomerPaymentProfileId();

			  		// $paymentProfiles = $response->getPaymentProfile()->getCustomerPaymentProfileIdList();

					//echo "SUCCESS: PAYMENT PROFILE ID : " . $paymentProfiles[0] . "\n";

					// $response["PaymentProfileId"] = $paymentProfiles[0];

				  // echo "Customer Payment Profile Id: " . $response->getPaymentProfile()->getCustomerPaymentProfileId() . "\n";

				  // echo "Customer Payment Profile Billing Address: " . $response->getPaymentProfile()->getbillTo()->getAddress(). "\n";

			  }

			  else

			  {
				  // echo "GetCustomerPaymentProfile ERROR :  Invalid response\n";
				  // $errorMessages = $response->getMessages()->getMessage();
		    //       echo "Response : " . $errorMessages[0]->getCode() . "  " .$errorMessages[0]->getText() . "\n";

		            $resArr["ErrorCode"] = $response->getMessages()->getMessage()[0]->getCode();
		            $resArr["ErrorText"] = $response->getMessages()->getMessage()[0]->getText(); 
			  }

		  }

		  else{

			  echo "NULL Response Error";

		  }



	   }

	  else

	  {

		  // echo "Update Customer Payment Profile: ERROR Invalid response\n";

		  // $errorMessages = $response->getMessages()->getMessage();

		  // echo "Response : " . $errorMessages[0]->getCode() . "  " .$errorMessages[0]->getText() . "\n";
// pr($response->getErrors); die;
	        $resArr["ErrorCode"] = $response->getMessages()->getMessage()[0]->getCode();
	        $resArr["ErrorText"] = $response->getMessages()->getMessage()[0]->getText(); 
	  }

	  // pr($respArr); die;

	  return $respArr;

  }

  

  

  

  

  }

 /*  if(!defined('DONT_RUN_SAMPLES'))

    echo  createCustomerProfile("tsharm@gmail.com"); */

	//Succesfully create customer profile : 1811377159 SUCCESS: PAYMENT PROFILE ID : 1805933680 

	//Succesfully create customer profile : 1811377633 SUCCESS: PAYMENT PROFILE ID : 1805934064