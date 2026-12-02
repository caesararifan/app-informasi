<?php
defined('BASEPATH') or exit('No direct script access allowed');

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
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'customer';
$route['404_override'] = '';
$route['tabungan/(:num)'] = 'reseller/tabqurban/$1';
$route['katalog/(:num)'] = 'katalog/reseller/$1';
$route['katalog/(:any)'] = 'katalog/katalogmitra/$1';
$route['katalog/(:any)/page/(:num)'] = 'katalog/katalogmitra/$1/page/$2';
$route['katalog/(:any)/page'] = 'katalog/katalogmitra/$1';
$route['katalog/k/(:any)'] = 'katalog/$1';
$route['web/(:any)/(:any)'] = 'reseller/webreplika/$1/$2';
$route['qurban/(:any)/(:any)'] = 'reseller/webreplikaqurban/$1/$2';
$route['katalog/p/(:any)'] = 'katalog/$1';
$route['katalog/p/search'] = 'katalog/search';
$route['daftar-reseller'] = 'auth/daftar_reseller/';
$route['daftar-driver'] = 'auth/daftar_driver/';
$route['sembelihhalal'] = 'auth/sembelihhalal/';
$route['sapibaliciseeng'] = 'katalog/sapibaliciseeng/';
$route['inforeseller'] = 'reseller/inforeseller/';
$route['sapibalitajurhalang'] = 'katalog/sapibalitajurhalang/';
$route['login/mapkandang'] = 'auth/mapkandang/';
$route['syarat-dan-ketentuan'] = 'auth/syaratketentuan/';
$route['syarat-dan-ketentuan/(:any)'] = 'auth/syaratketentuan/$1';
$route['translate_uri_dashes'] = FALSE;
$route['formtabqur/form'] = 'formtabqur/index';
$route['formtabqur/formposdigi'] = 'formtabqur/form';



$route['contract'] = 'Contract/index'; // To display the list of contracts (Read)

$route['contract/create'] = 'Contract/create'; // To create a new contract (Create)
$route['contract/edit'] = 'Contract/edit'; // To create a new contract (Create)

	$route['contract/view/(:num)'] = 'Contract/view/$1';
	$route['contract/view2/(:num)'] = 'Contract/view2/$1';

$route['contract/update/(:num)'] = 'Contract/update/$1'; // To update a contract (Update)
$route['contract/delete/(:num)'] = 'Contract/delete/$1'; // To delete a contract (Delete)
$route['tamu/store'] = 'tamu/store';
$route['menu/get_provinces'] = 'Menu/get_provinces';
$route['menu/get_cities/(:num)'] = 'Menu/get_cities/$1';
$route['menu/get_districts/(:num)'] = 'Menu/get_districts/$1';
$route['menu/get_villages/(:num)'] = 'Menu/get_villages/$1';
$route['menu/search'] = 'Menu/search';
$route['menu/insert'] = 'Menu/insert';
$route['menu/get_customer_details'] = 'Menu/get_customer_details';
$route['menu/save_customer'] = 'Menu/save_customer';
$route['pelayanan-tamu'] = 'Menu/index';

$route['payment/callback'] = 'payment/callback'; //callback endpoint for payment gateway
$route['payment/status'] = 'payment/status'; //status page after payment process

$route['sistem-pengiriman'] = 'SistemPengiriman/index';

$route['sistem-pengiriman/(:any)'] = 'SistemPengiriman/$1';
$route['sistem-pengiriman/(:any)/(:any)'] = 'SistemPengiriman/$1/$2';

// --- ROUTES WA COMMAND CENTER ---
$route['lognotifikasi'] = 'TrackerWaLogs/index';

// Halaman login & proses
$route['lognotifikasi/login'] = 'TrackerWaLogs/login';
$route['lognotifikasi/proses_login'] = 'TrackerWaLogs/proses_login';
$route['lognotifikasi/logout'] = 'TrackerWaLogs/logout';

// Endpoint DataTables & Webhook
$route['lognotifikasi/ajax_list'] = 'TrackerWaLogs/ajax_list';
$route['lognotifikasi/webhook_receiver'] = 'TrackerWaLogs/webhook_receiver';

// Fallback untuk method lainnya di controller ini
$route['lognotifikasi/(:any)'] = 'TrackerWaLogs/$1';