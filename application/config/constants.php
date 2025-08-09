<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
include 'database_tables.php';
include 'local.config.php';
// PHP 8 compatibility shim for old vendor libraries (phpBB/patchwork utf8)
// Define mbstring overload constants if missing
if (!defined('MB_OVERLOAD_MAIL')) { define('MB_OVERLOAD_MAIL', 1); }
if (!defined('MB_OVERLOAD_STRING')) { define('MB_OVERLOAD_STRING', 2); }
if (!defined('MB_OVERLOAD_REGEX')) { define('MB_OVERLOAD_REGEX', 4); }
// Define namespaced constants expected by Patchwork\Utf8
if (!defined('Patchwork\\Utf8\\MB_OVERLOAD_MAIL')) { define('Patchwork\\Utf8\\MB_OVERLOAD_MAIL', 1); }
if (!defined('Patchwork\\Utf8\\MB_OVERLOAD_STRING')) { define('Patchwork\\Utf8\\MB_OVERLOAD_STRING', 2); }
if (!defined('Patchwork\\Utf8\\MB_OVERLOAD_REGEX')) { define('Patchwork\\Utf8\\MB_OVERLOAD_REGEX', 4); }
/*
|--------------------------------------------------------------------------
| File and Directory Modes
|--------------------------------------------------------------------------
|
| These prefs are used when checking and setting modes when working
| with the file system.  The defaults are fine on servers with proper
| security, but you may wish (or even need) to change the values in
| certain environments (Apache running a separate process for each
| user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
| always be used to set the mode correctly.
|
*/
define('FILE_READ_MODE', 0644);
define('FILE_WRITE_MODE', 0666);
define('DIR_READ_MODE', 0755);
define('DIR_WRITE_MODE', 0777);
define('TOTALFREE_RECORDS', 100);

define('INVOICE_NUMBER_MINIMUM',1);

if(strstr($_SERVER['HTTP_HOST'],'localhost')){
	
	define('PHPBB_ROOT_PATH', $_SERVER['DOCUMENT_ROOT'].'/P1/phpBB3/');

}elseif(strstr($_SERVER['HTTP_HOST'],'jobcapper.com')){
	
	define('PHPBB_ROOT_PATH', $_SERVER['DOCUMENT_ROOT'].'/forum/');

}elseif(strstr($_SERVER['HTTP_HOST'],'ds13.projectstatus.co.uk')){
	
	define('PHPBB_ROOT_PATH', $_SERVER['DOCUMENT_ROOT'].'/phpBB3/');

}elseif(strstr($_SERVER['HTTP_HOST'],'jobcapper.projectstatus.in')){
	
	define('PHPBB_ROOT_PATH', $_SERVER['DOCUMENT_ROOT'].'/forum/');

}

//define('PHPBB_ROOT_PATH', $_SERVER['DOCUMENT_ROOT'].'/forum/');
if(strstr($_SERVER["HTTP_HOST"],'jobcapper.com')){
	
	#define('DBNAME','jobcapperprodnew');
	#define('DBNAMELEAD','jobcapperprodnew');
	#define('DBDEMO','jobcapperprodnew');
	
	define('DBNAME','jobcapper_jcprodnew');
	define('DBNAMELEAD','jobcapper_jcprodnew');
	define('DBDEMO','jobcapper_jcprodnew');
	
}elseif(strstr($_SERVER['HTTP_HOST'], "localhost")){
	
	define('DBNAME', $db['default']['database']);
	define('DBNAMELEAD', $db['default']['database']);
	define('DBDEMO', $db['default']['database']);
	
}elseif(strstr($_SERVER['HTTP_HOST'], "jobcapper.projectstatus.in")){
	
	define('DBNAME', $db['default']['database']);
	define('DBNAMELEAD', 'bradgill_leads');
	define('DBDEMO', 'bradgill_demo');
	
}else{
	
	define('DBNAME','jobcapper');
	define('DBNAMELEAD','bradgill_leads');
	define('DBDEMO','jobcapperprodnew');
}


/*
|--------------------------------------------------------------------------
| File Stream Modes
|--------------------------------------------------------------------------
|
| These modes are used when working with fopen()/popen()
|
*/

define('FOPEN_READ',							'rb');
define('FOPEN_READ_WRITE',						'r+b');
define('FOPEN_WRITE_CREATE_DESTRUCTIVE',		'wb'); // truncates existing file data, use with care
define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE',	'w+b'); // truncates existing file data, use with care
define('FOPEN_WRITE_CREATE',					'ab');
define('FOPEN_READ_WRITE_CREATE',				'a+b');
define('FOPEN_WRITE_CREATE_STRICT',				'xb');
define('FOPEN_READ_WRITE_CREATE_STRICT',		'x+b');
// User Role
define('USER_ROLE_ADMINISTRATOR','1');
define('USER_ROLE_CONTENT_ADMIN','2');
define('USER_ROLE_FREE_USER','3');
define('USER_ROLE_PROFESSIONAL_USER','4');
define('USER_ROLE_BUSINESS_USER','5');
define('USER_ROLE_INFORMATIONAL_USER','6');
define('USER_ROLE_FREE_PROFESSIONAL','7');
define('USER_ROLE_JOBCAPPER_SALES_REP','8');
define('USER_ROLE_DEMO','9');


define('DISCOUNTDATE',date('m-d-Y').'05');

// Subscriptions Plan
define('SUBSCRIPTION_PRO_USER_PLAN','1');
define('SUBSCRIPTION_BUSINES_USER_PLAN','2');
define('SUBSCRIPTION_FREE_USER_PLAN','3');
// Auto Complete Max Limit
define('AUTO_COMPLETE_MAX',10);
// Phone Types
define('PHONE_HOME','1');
define('PHONE_OFFICE','2');
define('PHONE_CELL','3');
define('PHONE_FAX','4');
//Phone Types Values
define('PHONE_HOME_VALUE','Home');
define('PHONE_OFFICE_VALUE','Office');
define('PHONE_CELL_VALUE','Cell');
define('PHONE_FAX_VALUE','Fax');
//Company Role
define('COMPANY_ROLE_SALEPERSON','1');
define('COMPANY_ROLE_MANAGER','2');
define('COMPANY_ROLE_SUBCONTRACTOR','3');
define('COMPANY_ROLE_INSURANCEADJUSTER','4');
define('COMPANY_ROLE_OWNER','5');
define('COMPANY_ROLE_PAID_USER','6');
define('ROLE_VENDOR','7');
define('ROLE_MISCELLANEOUS','8');
define('ROLE_CLIENT','9');
define('COMPANY_ROLE_GENERAL_MANAGER','10');
define('COMPANY_ROLE_ACCOUNTANT','11');
define('COMPANY_ROLE_VIEW_ONLY','12');

// Job Status
define('JOB_STATUS_LEAD','1');
define('JOB_STATUS_CAPPED','8');
define('JOB_STATUS_NO_JOB','14');
// System Default Createy By and Updated By
define('SYSTEM_CREATED_BY','-1');
define('SYSTEM_UPDATED_BY','-1');
define('FREE_USER_COMPANY','6');
// DO DIRECT Paypal Details
define('PAYPAL_MODE','Test');
if(PAYPAL_MODE == 'Test') {
	// Test Details
	define('PAYPAL_API_USERNAME','jobcapper_api1.dotsquares.com');
	define('PAYPAL_API_PASSWORD','7FJZRWGWLXSRFS3N');
	define('PAYPAL_API_SIGNATURE','AYF7y2d-XrEU2wXYiLCo-5wWIbgXAUvMPjpsjW.gpHCngaCHKzETENMq');

	define('PAYPAL_BUSINESS_EMAIL','dspran55@gmail.com');
	define('PAYPAL_ENVIROMENT','sandbox');// sandbox or live
	// EXPRESS CHECKOUT PAYPAL URL

	define('PAYPAL_URL','https://www.sandbox.paypal.com/cgi-bin/webscr');// Test
}else {


	// Live Details(Put Live Details Here)
	define('PAYPAL_API_USERNAME','sam_api1.jobcapper.com');
	define('PAYPAL_API_PASSWORD','NQQEJFR8RP58Q4PR');
	define('PAYPAL_API_SIGNATURE','AFcWxV21C7fd0v3bYYYRCpSSRI31AaJICIcv9aGurmHIL-M1gHxmUzXj');
	define('PAYPAL_BUSINESS_EMAIL','Sam@jobcapper.com');
	define('PAYPAL_ENVIROMENT','live');// sandbox or live
	// EXPRESS CHECKOUT PAYPAL URL
	define('PAYPAL_URL','https://www.paypal.com/cgi-bin/webscr');
}

//main config
define('PAYABLEAC','Accounts Payable');


// FRIENDSHIP STATUS
define('FRIENDSHIP_PENDING','0');
define('FRIENDSHIP_APPROVE','1');
define('FRIENDSHIP_REJECT','2');
define('KEY_STATUS_PENDING','0');
define('KEY_STATUS_APPROVE','1');
define('KEY_STATUS_REJECT','2');
// Jobcapper Job STATUS
define('JOB_STATUS_CAPPED','8');
// ACTIVITY SHOW Limit
define('ACTIVITY_SHOW_LIMIT','40');
// Payment type
define('PAYMENT_TYPE_CHECK','1');
define('PAYMENT_TYPE_CHECK_NAME','Check');
define('PAYMENT_TYPE_CASH','2');
define('PAYMENT_TYPE_CREDIT_CARD','3');
define('PAYMENT_TYPE_BANK_TRANSFER','4');
define('PAYMENT_TYPE_OTHER','5');
define('PAYMENT_CHARGE_AC','7');

// DEFINE ACTIVITY TYPE
define('ACTIVITY_TYPE_LEAD', '1');
define('ACTIVITY_TYPE_HANDSHAKE', '2');
define('ACTIVITY_TYPE_KEYS', '3');
define('ACTIVITY_TYPE_ASSIGNED_JOBS', '4');
define('ACTIVITY_TYPE_CAPPED_JOB', '5');
define('ACTIVITY_TYPE_JOB_STATUS', '6');
define('ACTIVITY_TYPE_PERSON_ADDED', '7');
define('ACTIVITY_TYPE_PERSON_EDITED', '8');
define('ACTIVITY_TYPE_PERSON_DELETED', '9');
define('ACTIVITY_TYPE_CLIENT_ADDED', '10');
define('ACTIVITY_TYPE_CLIENT_EDITED', '11');
define('ACTIVITY_TYPE_CLIENT_DELETED', '12');
define('ACTIVITY_TYPE_USER_ADDED', '13');
define('ACTIVITY_TYPE_COMMISSION_SALES', '14');
define('ACTIVITY_TYPE_COMMISSION_JOBS', '15');
define('ACTIVITY_TYPE_COMMISSION_COMPANY', '16');
define('ACTIVITY_TYPE_JOB_NOTES', '17');
define('ACTIVITY_TYPE_JOB_ADD', '18');
define('ACTIVITY_TYPE_JOB_EDIT', '19');
define('ACTIVITY_TYPE_JOB_DELETE', '20');
define('ACTIVITY_TYPE_CLIENTS_PAYMENT', '21');
define('ACTIVITY_TYPE_MATERIAL_PAYMENT', '22');
define('ACTIVITY_TYPE_LABORSUB_PAYMENT', '23');
define('ACTIVITY_TYPE_MISCELLANEOUS_PAYMENT', '24');
define('ACTIVITY_TYPE_SALES_PAYMENT', '25');
define('ACTIVITY_TYPE_MANAGER_PAYMENT', '26');
define('ACTIVITY_TYPE_VENDOR', '27');
define('ACTIVITY_TYPE_ADD_DOCUMENT', '28');
define('ACTIVITY_TYPE_EDIT_DOCUMENT', '29');
define('ACTIVITY_TYPE_DELETE_DOCUMENT', '30');
// Payment Table Entity Type
define('PAYMENT_ENTITY_TYPE_SALESPERSON', 'SLR');
define('PAYMENT_ENTITY_TYPE_MANAGER', 'MGR');
define('PAYMENT_ENTITY_TYPE_SUBCONTRACTOR', 'CON');
define('PAYMENT_ENTITY_TYPE_SAL', 'SAL');
define('PAYMENT_ENTITY_TYPE_MAN', 'MAN');
define('PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR', 'INS');
define('PAYMENT_ENTITY_TYPE_MISCELLAENOUS', 'MIS');
define('PAYMENT_ENTITY_TYPE_OWNER', 'OWN');
define('PAYMENT_ENTITY_TYPE_GENERAL_MANAGER', 'GEN');
define('PAYMENT_ENTITY_TYPE_ACCOUNTANT', 'ACC');
define('PAYMENT_ENTITY_TYPE_VIEW_ONLY', 'VIE');
define('PAYMENT_ENTITY_TYPE_CLIENT', 'CLT');
define('PAYMENT_ENTITY_TYPE_VENDOR', 'VDR');
define('PAYMENT_ENTITY_TYPE_OTHER', 'OTHER');
define('PAYMENT_ENTITY_TYPE_OVERHEAD', 'OVR');
define('PAYMENT_ENTITY_TYPE_PAY_BAL', 'PAYBAL');
define('PAYMENT_ENTITY_TYPE_BEG', 'BEG'); //this is for begening balance
define('PAYMENT_ENTITY_EXPTOTAL', 'ExpTotal'); //this is for begening balance

// FAVORITE BUSINESS CARD
define('BUSINESS_CARD_FAVORITE', '1');
define('BUSINESS_CARD_UNFAVORITE', '0');
// JOBCAPPER FROM EMAIL
//define('SITE_FROM_EMAIL', 'admin@jobcapper.com.test-google-a.com');
define('SITE_FROM_EMAIL', 'support@jobcapper.com');  //added new (05-01-2024)
// DASHBORAD LEAD Limit
define('DASHBOARD_LEAD_LIMIT', '10');
// USER TABLE STATUS
define('USER_STATUS_PENDING', '0'); // NON VERIFIED
define('USER_STATUS_APPROVE', '1');// VERIFIED
define("TIME_PERIOD", "1");
define("ATTEMPTS_NUMBER", "4");
// BETA SIGN UP PASSWORD
define("BETA_SIGNUP_PASSWORD", "Roofing123!#!");
// DEFAULT ONE KEY AND Location PRICE
define("DEFAULT_ONE_KEY_PRICE", "5");
define("DEFAULT_ONE_LOCATION_PRICE", "5");
//Free User Add Vendor/Client/Job/People Limit
define("FREE_USER_ADD_LIMIT", "5");
// AUTHORIZED.NET PAYMENT GATEWAY DETAILs
// DO DIRECT Paypal Details
define('AUTHORIZED_PAYMENT_GATEWAY_MODE','Test');
if(AUTHORIZED_PAYMENT_GATEWAY_MODE == 'Test') {
	// Test Details
	/* API Login ID :  6Wn54y3JbEy
	Transaction Key : 8w2A8CjHJ38qd4PY
	Secret Key          : Simon  */                

	// define('AUTHORIZED_API_LOGIN_KEY','6Wn54y3JbEy');
	// define('AUTHORIZED_API_TRANS_KEY','8w2A8CjHJ38qd4PY');
	define('AUTHORIZED_API_POST_URL','https://test.authorize.net/gateway/transact.dll');
	//test details priti
	define('AUTHORIZED_API_LOGIN_KEY','2sgEHq383');
	define('AUTHORIZED_API_TRANS_KEY','92RHMuz3368bcC4j');
	
	/* define('AUTHORIZED_API_LOGIN_KEY','7eM36juHL');
	define('AUTHORIZED_API_TRANS_KEY','64LEj43cq7Au99Ce');
	define('AUTHORIZED_API_POST_URL','https://test.authorize.net/gateway/transact.dll'); */
}else {
	// Live Details(Put Live Details Here)
	//define('AUTHORIZED_API_LOGIN_KEY','7eM36juHL');
	//define('AUTHORIZED_API_TRANS_KEY','64LEj43cq7Au99Ce');
	define('AUTHORIZED_API_LOGIN_KEY','9Vbf75BL9');
	define('AUTHORIZED_API_TRANS_KEY','5f2r27ZcBucr25EX');
	define('AUTHORIZED_API_POST_URL','https://secure.authorize.net/gateway/transact.dll');

}

// Coupen Code
define("SIGNUP_COUPON_CODE", "bigs123");
define("DEFAULT_PAGINATION_LIMIT", "100");

// Please USE PAYPAL OR AUTHORIZED
define('ACTIVE_PAYMENT_CREDIT_CARD_PROCESSOR','AUTHORIZED');

// Free Trail Profile View limit
define('FREE_TRIAL_PROFILE_VIEW_LIMIT','30');

// Payment Entity ID for Account payment
define('PAYMENT_ENTITY_ID_ACCOUNT','1');
define('PAYMENT_CATEGORY_OTHER','5');

define('PAYMENT_CATEGORY_REVENUE','revenue');
define('PAYMENT_CATEGORY_EXPENSE','expense');


// Additional keys and Location Default ID

define('ADDITIONAL_KEY_ID','7');
define('ADDITIONAL_LOCATION_ID','6');

define('FREE_PROFESSIONAL_LOCATION_ID','6');
define('FREE_PROFESSIONAL_KEY_ID','7');
define('PROFESSIONAL_LOCATION_ID','4');
define('PROFESSIONAL_KEY_ID','5');

define('CONTENT_ADMIN_LOCATION_ID','8');
define('CONTENT_ADMIN_KEY_ID','9');
define('BUSINESS_USER_LOCATION_ID','10');
define('BUSINESS_USER_KEY_ID','11');

define('INFORMATIONAL_USER_LOCATION_ID','12');
define('INFORMATIONAL_USER_KEY_ID','13');
define('SALES_REP_LOCATION_ID','14');
define('SALES_REP_KEY_ID','15');




define('ADDITIONAL_KEY_ID_PROFESSIONAL_USER','2');
define('ADDITIONAL_LOCATION_ID_PROFESSIONAL_USER','3');
// PRICING PLANS
define('PRICING_PLAN_FREE_ACCOUNT','1');
define('PRICING_PLAN_SINGLE_ACCOUNT','2');
define('PRICING_PLAN_SMALL_BUSINESS_ACCOUNT','3');
define('PRICING_PLAN_PROFESSIONALL_ACCOUNT','4');
// PRICING PLANS TEXT

define('PRICING_PLAN_FREE_ACCOUNT_TEXT','FREE ACCOUNT');
define('PRICING_PLAN_SINGLE_ACCOUNT_TEXT','SINGLE USER');
define('PRICING_PLAN_SMALL_BUSINESS_ACCOUNT_TEXT','SMALL BUSINESS USER');
define('PRICING_PLAN_PROFESSIONALL_ACCOUNT_TEXT','PROFESSIONAL USER');

// Payment Category Receivable ID
define('PAYMENT_CATEGORY_ACCOUNT_RECEIVABLE_ID','28');
define('PAYMENT_CATEGORY_ACCOUNT_PAYABLE_ID','29');

// Payment Category Ids
define('PAYMENT_CATEGORY_MATERIALS_PAYMENTS_IDS','6');
define('PAYMENT_CATEGORY_SUBCONTROCTOR_IDS','7,8,9,10,11,12,22,29');
define('PAYMENT_CATEGORY_SALEPERSON_IDS','7,8,9,10,11,12,22,29');
define('PAYMENT_CATEGORY_MANAGER_IDS','7,8,9,10,11,12,22,29');

define('PAYMENT_CATEGORY_DEFAULT_MATERIALS_PAYMENT_ID','6');
define('PAYMENT_CATEGORY_DEFAULT_SUBCONTROCTOR_PAYMENT_ID','22');

define("PRICEKEY", 10);
define("PRICELOCATION", 25);
define("BASEPRICE", 100);
define("DEFAULTKEYS", 10);
define("DEFAULTLOCATION", 1);
define("DBDEBUG", 1);




//client smtp details
define('SMTP_USER', 'support@jobcapper.com');
define('SMTP_PASSWORD', 'oodk ouyb blcb tcsc');
define('PROTOCOL', 'smtp');
define('SMTP_CRYPTO', 'tls');
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);








/* End of file constants.php */
/* Location: ./application/config/constants.php */
