<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	http://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There area two reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router what URI segments to use if those provided
| in the URL cannot be matched to a valid route.
|
*/
$route['login'] = 'login/index';
$route['signup'] = 'signup/index';
$route['confirmation'] = 'signup/confirmation';
$route['set-details'] = 'signup/set_details';
$route['default_controller'] = "home";
$route['404_override'] = '';
$route['resend-code'] = 'signup/resend_code';

/*Jobs Routing */
$route['jobs'] = 'jobs/index';
// $route['add-job'] = 'jobs/add'; 
$route['edit-job/(:num)'] = 'jobs/edit/$1';
$route['edit-job/(:num)/(.*)'] = 'jobs/edit/$1/$2';
$route['view-job/(:num)'] = 'jobs/viewjob/$1';



/*Scenarios Routing */
$route['scenarios'] = 'scenarios/index';
$route['edit-scenario/(:num)'] = 'scenarios/edit/$1';
$route['add-scenario'] = 'scenarios/add';
$route['add-scenario/(:num)'] = 'scenarios/add/$1';/*Payment Routing */
$route['payments'] = 'payments/index';
$route['edit-payment/(:num)'] = 'payments/edit/$1';
$route['add-payment'] = 'payments/add';
$route['add-payment/(:num)'] = 'payments/add/$1';
$route['view-payment/(:num)'] = 'payments/view/$1';
$route['viewexpenses'] = 'payments/viewexpenses';
$route['viewpaybalance'] = 'payments/viewpaybalance';
$route['viewprintjobs'] = 'payments/viewprintjobs';



/*Reports Routing */
$route['reports'] = 'reports/index';



/*Company and Accounting Routing */
$route['company-settings'] = 'company/index';
$route['accounting-defaults'] = 'accounting/index';




/*Vendor Routing */
$route['vendor-management'] = 'vendor/index';
$route['add-vendor'] = 'vendor/add';
$route['edit-vendor/(:num)'] = 'vendor/edit/$1';
$route['view-vendor/(:num)'] = 'vendor/view/$1';


/*Client Routing Added, Pran 2-14-15*/
$route['client-management'] = 'client/index';
$route['add-client'] = 'client/add';
$route['edit-client/(:num)'] = 'client/edit/$1';
$route['view-client/(:num)'] = 'client/view/$1';



/*People Routing Added, Pran 3-30-15*/
$route['people-management'] = 'people/index';
$route['add-people'] = 'people/add';
$route['edit-people/(.*)'] = 'people/edit/$1';
$route['view-people/(.*)'] = 'people/view/$1';

/*Invoice Catergory Routing Added, Priyanka 23-08-18*/
$route['categories'] = 'invoicecategory/index';
$route['add-invoice-category'] = 'invoicecategory/add';
$route['edit-invoice-category/(.*)'] = 'invoicecategory/edit/$1';

/*Item List Routing Added, Priyanka 241-08-18*/
$route['items'] = 'itemlist/index';
$route['add-item'] = 'itemlist/add';
$route['edit-item/(.*)'] = 'itemlist/edit/$1';

/*Custom Item List Routing Added, Nishit 241-08-18*/
$route['custom-items'] = 'Itemcustomlist/index';
$route['custom-items-add-item'] = 'Itemcustomlist/add';
$route['custom-items-add-item-ajax'] = 'Itemcustomlist/addajax';
$route['custom-items-edit-item/(.*)'] = 'Itemcustomlist/edit/$1';

/*Forgot Password and Reset password Routing */
$route['lost-password'] = 'login/password_forgot';
$route['reset-password'] = 'login/resetpassword';
$route['set-password'] = 'login/setpassword';



/*User  Routing Added, Pran 4-07-15*/
$route['administration/user-management'] = 'users/index';
$route['administration/add-user'] = 'users/add';
$route['administration/edit-user/(:num)'] = 'users/edit/$1';
$route['administration/user-management/reset-password/(:num)'] = 'users/resetpassword/$1';


/*subscription report*/
$route['administration/subscription-report'] = 'users/subscription_report';


/*Company Routing Added, Pran 4-08-15*/
$route['administration/company-management'] = 'company/company_management';
$route['administration/add-company'] = 'company/company_add';
$route['administration/edit-company/(:num)'] = 'company/company_edit/$1';




/*Privileges Routing Added, Pran 4-09-15*/
$route['administration/privileges'] = 'privileges/index';/*Business Card Categories Routing Added, Pran 4-30-15*/



$route['business-card-categories'] = 'cardcategories/index';
$route['add-category'] = 'cardcategories/add';
$route['edit-category/(:num)'] = 'cardcategories/edit/$1';

/*Insurence Company  Routing Added, Pran 29-09-15*/
$route['insurance-company-management'] = 'insurancecompany/index';/*Business Card Categories Routing Added, Pran 4-30-15*/
$route['add-insurance-company'] = 'insurancecompany/add';
$route['edit-insurance-company/(:num)'] = 'insurancecompany/edit/$1';

/*Cards Routing */
$route['list-business-cards'] = 'cards/list_business_cards';

/*Admin Tools  Routing */
$route['admin-tools'] = 'tools/index';
$route['admin-tools/cbc'] = 'tools/business_card';

/*Pricing  Routing */

$route['price'] = 'home/price';
$route['pricing'] = 'pricing/index';

/*Announcement  Routing Added, Pran 02-12-15*/
$route['administration/announcement-management'] = 'announcements/index';
$route['administration/add-announcement'] = 'announcements/add';
$route['administration/edit-announcement/(:num)'] = 'announcements/edit/$1';

/*Privacy , Terms and Support*/
$route['privacy'] = 'home/privacy';
$route['terms'] = 'home/terms';
$route['support'] = 'home/support';
$route['marketing'] = 'home/marketing';
$route['forums'] = 'pages/forum';
$route['contact-us'] = 'home/contact_us';

/*Invoice Routing */
#$route['invoice'] = 'invoices/index';
$route['invoice/(:num)'] = 'invoices/index/$1';
$route['create-invoice'] = 'invoices/createInvoice';
$route['create-invoice/(:num)'] = 'invoices/createInvoice/$1';
$route['create-invoice/(:num)/(:num)'] = 'invoices/createInvoice/$1/$2';
$route['edit-invoice/(:num)/(:num)'] = 'invoices/editInvoice/$1/$2';
/*  
	@Developer: Ahan
	@Method: from routes.php
	@Params: 
	@Creation Date: 12/8/2018
	@Description: provide routes for delete invoice funcion
*/
$route['delete-invoice/(:num)/(:num)'] = 'invoices/deleteInvoice/$1/$2';

// Assets Routing Pran 
$route['assets/Jobs/:any'] = 'login/accessDocument/$1';
/* End of file routes.php */
/* Location: ./application/config/routes.php */