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
$route['default_controller'] = 'Site_controller';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Custom routes
$route['index'] = 'Site_controller/index';
$route['header'] = 'Site_controller/header';
$route['footer'] = 'Site_controller/footer';
$route['aboutus'] = 'Site_controller/aboutus';
$route['contactus'] = 'Site_controller/contactus';
$route['setting'] = 'Site_controller/setting';
$route['founder'] = 'Site_controller/founder';
$route['home'] = 'Site_controller/index';
$route['profile'] = 'Site_controller/profile';
$route['privacy'] = 'Site_controller/privacy';
$route['Termandcondition'] = 'Site_controller/Termandcondition';
$route['login'] = 'Site_controller/login';
$route['register'] = 'Site_controller/register';
$route['logout'] = 'Site_controller/logout';
$route['config'] = 'Site_controller/config';
$route['post_a_job'] = 'Site_controller/post_a_job';
$route['messages'] = 'Site_controller/messages';
$route['alerts'] = 'Site_controller/alerts';
$route['blog'] = 'Site_controller/blog';
$route['help'] = 'Site_controller/help'; 
$route['privacy_centre'] = 'Site_controller/privacy_centre';
$route['my_reviews'] = 'Site_controller/my_reviews';
$route['pricing'] = 'Site_controller/pricing';
$route['careers'] = 'Site_controller/careers';