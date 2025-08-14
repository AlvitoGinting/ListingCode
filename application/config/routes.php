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
$route['default_controller'] = 'auth';
$route['404_override'] = 'Notfound';
$route['translate_uri_dashes'] = FALSE;


$route['auth'] = 'Auth';
$route['logout'] = 'Auth/logout';
$route['verification'] = 'Auth/verification';
$route['logout'] = 'Auth/logout';

// Administrator
$route['dashboard'] = 'Admin/index';
$route['change-password'] = 'Admin/change_password';

$route['pelatih'] = 'Admin/daftarPelatih';
$route['add-pelatih'] = 'Admin/addPelatih';
$route['delete-pelatih/(:num)'] = 'Admin/delPelatih/$1';
$route['update-pelatih'] = 'Admin/updatePelatih';

$route['users'] = 'Admin/users';
$route['delete-users/(:num)'] = 'Admin/delete_user/$1';
$route['update-users'] = 'Admin/update_user';

$route['read/(:any)'] = 'Admin/read/$1';
$route['contact/(:any)'] = 'Admin/contact/$1';
$route['chat'] = 'Admin/chat';

$route['atlet'] = 'Admin/tabelAtlet';
$route['add-atlet'] = 'Admin/addAtlet';
$route['delete-atlet/(:num)'] = 'Admin/delAtlet/$1';
$route['update-atlet'] = 'Admin/updateAtlet';

$route['wp'] = 'Admin/wpSetup';
$route['wp-p'] = 'Admin/wpPengalaman';
$route['update-wp'] = 'Admin/setWP';
$route['update-wp-p'] = 'Admin/setWPP';

$route['batch'] = 'Admin/tabelBatch';
$route['add-batch'] = 'Admin/addBatch';
$route['delete-batch/(:any)'] = 'Admin/delBatch/$1';
$route['set-batch/(:any)'] = 'Admin/setBatch/$1';

$route['seleksi'] = 'Admin/dataSeleksi';
$route['add-nilai'] = 'Admin/addNilai';
$route['delete-data/(:num)'] = 'Admin/delData/$1';
$route['proses-wp/(:any)'] = 'Admin/prosesWP/$1';
$route['hasil-batch/(:any)'] = 'Admin/hasilBatch/$1';


$route['seleksi-pengalaman'] = 'Admin/dataSeleksiPengalaman';

$route['verif-akun'] = 'Admin/verif';

$route['register'] = 'Auth/register';

$route['acc/(:any)'] = 'Admin/acc/$1';
$route['dec/(:any)'] = 'Admin/dec/$1';

$route['acc-berkas/(:any)'] = 'Admin/accBerkas/$1';
$route['dec-berkas/(:any)'] = 'Admin/decBerkas/$1';

$route['set-regis/(:any)'] = 'Admin/setRegistrasi/$1';
$route['hasil-regis/(:any)'] = 'Admin/hasilRegis/$1';
$route['set-regis/(:any)'] = 'Admin/setRegis/$1';
$route['set-kuota/(:any)'] = 'Admin/setKuota/$1';

$route['print-pengalaman/(:any)'] = 'Admin/printP/$1';
$route['print-teknis/(:any)'] = 'Admin/printT/$1';


//Pelatih
$route['dashboard-p'] = 'Pelatih/index';

$route['atlet-p'] = 'Pelatih/tabelAtlet';


$route['seleksi-p'] = 'Pelatih/dataSeleksi';
$route['add-nilai-p'] = 'Pelatih/addNilai';
$route['delete-data-p/(:num)'] = 'Pelatih/delData/$1';
$route['proses-wp-p/(:any)'] = 'Pelatih/prosesWP/$1';

//Manager
$route['dashboard-m'] = 'Manager/index';

$route['pelatih-m'] = 'Manager/daftarPelatih';

$route['atlet-m'] = 'Manager/tabelAtlet';

$route['batch-m'] = 'Manager/tabelBatch';
$route['hasil-batch-m/(:any)'] = 'Manager/hasilBatch/$1';

//Atlet
$route['dashboard-a'] = 'Atlet/index';

$route['batch-a'] = 'Atlet/tabelBatch';
$route['hasil-batch-a/(:any)'] = 'Atlet/hasilBatch/$1';


$route['input-p'] = 'Atlet/inputPengalaman';



# Disable Controller access without routing
$route['(.*)'] = "Notfound";
