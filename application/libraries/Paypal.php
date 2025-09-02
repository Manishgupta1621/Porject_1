<?php
class Paypal{
	public $API_USERNAME;
	public $API_PASSWORD;
	public $API_SIGNATURE;
	public $API_ENDPOINT;
	
	function __construct($config = []) {
		
        if (isset($config['API_USERNAME'], $config['API_PASSWORD'], $config['API_SIGNATURE'], $config['ENVIORNMENT'])) {
            $this->API_USERNAME = $config['API_USERNAME'];
            $this->API_PASSWORD = $config['API_PASSWORD'];
            $this->API_SIGNATURE = $config['API_SIGNATURE'];
            
            if ($config['ENVIORNMENT'] == 'live') {
                $this->API_ENDPOINT = "https://api-3t.paypal.com/nvp";
            } else {
                $this->API_ENDPOINT = "https://api-3t.sandbox.paypal.com/nvp";
            }
        } else {
            exit("Invalid PayPal configuration. Please check API credentials.");
        }
    }
	function PPHttpPost($methodName_, $nvpStr_) {
		$API_UserName = urlencode($this->API_USERNAME);
		$API_Password = urlencode($this->API_PASSWORD);
		$API_Signature = urlencode($this->API_SIGNATURE);
		$API_Endpoint = $this->API_ENDPOINT;
		$version = urlencode('51.0');
	 
		// Set the curl parameters.
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $API_Endpoint);
		curl_setopt($ch, CURLOPT_VERBOSE, 1);
	 
		// Turn off the server and peer verification (TrustManager Concept).
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
	 
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_POST, 1);
	 
		// Set the API operation, version, and API signature in the request.
		/*$nvpreq = "METHOD=$methodName_&VERSION=$version&PWD=$API_Password&USER=$API_UserName&SIGNATURE=$API_Signature&BUTTONSOURCE=".urlencode("PHPMOOT_WPP_DP_US")."$nvpStr_";*/
		$nvpreq = "METHOD=$methodName_&VERSION=$version&PWD=$API_Password&USER=$API_UserName&SIGNATURE=$API_Signature"."$nvpStr_";
		// Set the request as a POST FIELD for curl.
		curl_setopt($ch, CURLOPT_POSTFIELDS, $nvpreq);
	 
		// Get response from the server.
		$httpResponse = curl_exec($ch);
	 
		if(!$httpResponse) {
			exit("$methodName_ failed: ".curl_error($ch).'('.curl_errno($ch).')');
		}
	 
		// Extract the response details.
		$httpResponseAr = explode("&", $httpResponse);
	 
		$httpParsedResponseAr = array();
		foreach ($httpResponseAr as $i => $value) {
			$tmpAr = explode("=", $value);
			if(sizeof($tmpAr) > 1) {
				$httpParsedResponseAr[$tmpAr[0]] = $tmpAr[1];
			}
		}
	 
		if((0 == sizeof($httpParsedResponseAr)) || !array_key_exists('ACK', $httpParsedResponseAr)) {
			exit("Invalid HTTP Response for POST request($nvpreq) to $API_Endpoint.");
		}
	 
		return $httpParsedResponseAr;
	}
}
?>