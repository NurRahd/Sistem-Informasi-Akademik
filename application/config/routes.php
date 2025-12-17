<?php
defined('BASEPATH') OR exit('No direct script access allowed');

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
$route['default_controller'] = 'auth';

// Common shortcuts
$route['login'] = 'auth';
$route['logout'] = 'auth/logout';


// Password reset with token
$route['reset_password/(:any)'] = 'auth/reset_password/$1';

// Keep 404 and dash translation defaults
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// API routing 
// ===== ROUTE API MAHASISWA =====
$route['api/mahasiswa']['GET'] = 'api/mahasiswa/index';
$route['api/mahasiswa/create']['POST'] = 'api/mahasiswa/create';
$route['api/mahasiswa/update/(:any)']['PUT'] = 'api/mahasiswa/update/$1';
$route['api/mahasiswa/delete/(:any)']['DELETE'] = 'api/mahasiswa/delete/$1';
$route['api/mahasiswa/(:any)']['GET'] = 'api/mahasiswa/detail/$1';

// ===== ROUTE API DOSEN =====
$route['api/dosen']['GET'] = 'api/dosen/index';
$route['api/dosen/create']['POST'] = 'api/dosen/create';
$route['api/dosen/update/(:any)']['PUT'] = 'api/dosen/update/$1';
$route['api/dosen/delete/(:any)']['DELETE'] = 'api/dosen/delete/$1';
$route['api/dosen/(:any)']['GET'] = 'api/dosen/index/$1';

// ===== ROUTE API MATA KULIAH =====
$route['api/mata_kuliah']['GET'] = 'api/mata_kuliah/index';
$route['api/mata_kuliah/create']['POST'] = 'api/mata_kuliah/create';
$route['api/mata_kuliah/update/(:num)']['PUT'] = 'api/mata_kuliah/update/$1';
$route['api/mata_kuliah/delete/(:num)']['DELETE'] = 'api/mata_kuliah/delete/$1';
$route['api/mata_kuliah/(:num)']['GET'] = 'api/mata_kuliah/detail/$1';

// ===== ROUTE API RUANGAN =====
$route['api/ruangan']['GET'] = 'api/ruangan/index';
$route['api/ruangan/create']['POST'] = 'api/ruangan/create';
$route['api/ruangan/update/(:num)']['PUT'] = 'api/ruangan/update/$1';
$route['api/ruangan/delete/(:num)']['DELETE'] = 'api/ruangan/delete/$1';
$route['api/ruangan/(:num)']['GET'] = 'api/ruangan/detail/$1';

// ===== ROUTE API JADWAL =====
$route['api/jadwal']['GET'] = 'api/jadwal/index';
$route['api/jadwal/create']['POST'] = 'api/jadwal/create';
$route['api/jadwal/update/(:num)']['PUT'] = 'api/jadwal/update/$1';
$route['api/jadwal/delete/(:num)']['DELETE'] = 'api/jadwal/delete/$1';
$route['api/jadwal/(:num)']['GET'] = 'api/jadwal/detail/$1';

// ===== ROUTE API RENCANA STUDI =====
$route['api/rencana_studi']['GET'] = 'api/rencana_studi/index';
$route['api/rencana_studi/create']['POST'] = 'api/rencana_studi/create';
$route['api/rencana_studi/update/(:num)']['PUT'] = 'api/rencana_studi/update/$1';
$route['api/rencana_studi/delete/(:num)']['DELETE'] = 'api/rencana_studi/delete/$1';
$route['api/rencana_studi/(:num)']['GET'] = 'api/rencana_studi/detail/$1';

// ===== ROUTE API NILAI MUTU =====
$route['api/nilai_mutu']['GET'] = 'api/nilai_mutu/index';
$route['api/nilai_mutu/create']['POST'] = 'api/nilai_mutu/create';
$route['api/nilai_mutu/update/(:num)']['PUT'] = 'api/nilai_mutu/update/$1';
$route['api/nilai_mutu/delete/(:num)']['DELETE'] = 'api/nilai_mutu/delete/$1';
$route['api/nilai_mutu/(:num)']['GET'] = 'api/nilai_mutu/detail/$1';

