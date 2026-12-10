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
$route['default_controller'] = 'Welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Additional routes
$route['about'] = 'Welcome/about';
$route['listing'] = 'Welcome/listing';
$route['blog'] = 'Welcome/blog';
$route['blog/(:num)'] = 'Welcome/blog_detail/$1';
$route['blog/(:any)'] = 'Welcome/blog_slug/$1';
$route['contact'] = 'Welcome/contact';
$route['terms-conditions'] = 'Welcome/terms_conditions';
$route['privacy-policy'] = 'Welcome/privacy_policy';
$route['property/(:num)'] = 'Welcome/property_legacy/$1';
$route['property-detail/(:num)'] = 'Welcome/property_legacy/$1';

// Admin routes
$route['admin'] = 'Admin/login';
$route['admin/login'] = 'Admin/login';
$route['admin/logout'] = 'Admin/logout';
$route['admin/dashboard'] = 'Admin/dashboard';
$route['admin/properties'] = 'Admin/properties';
$route['admin/property_create'] = 'Admin/property_create';
$route['admin/property_edit/(:num)'] = 'Admin/property_edit/$1';
$route['admin/property_delete/(:num)'] = 'Admin/property_delete/$1';
$route['admin/banners'] = 'Admin/banners';
$route['admin/banner_create'] = 'Admin/banner_create';
$route['admin/banner_edit/(:num)'] = 'Admin/banner_edit/$1';
$route['admin/banner_delete/(:num)'] = 'Admin/banner_delete/$1';
$route['admin/banner_toggle/(:num)'] = 'Admin/banner_toggle/$1';
$route['admin/enquiries'] = 'Admin/enquiries';
$route['admin/enquiry_view/(:num)'] = 'Admin/enquiry_view/$1';
$route['admin/enquiry_delete/(:num)'] = 'Admin/enquiry_delete/$1';
$route['admin/contacts'] = 'Admin/contacts';
$route['admin/contact_view/(:num)'] = 'Admin/contact_view/$1';
$route['admin/contact_delete/(:num)'] = 'Admin/contact_delete/$1';
$route['admin/cities'] = 'Admin/cities';
$route['admin/city_create'] = 'Admin/city_create';
$route['admin/city_edit/(:num)'] = 'Admin/city_edit/$1';
$route['admin/city_delete/(:num)'] = 'Admin/city_delete/$1';
$route['admin/locations'] = 'Admin/locations';
$route['admin/location_create'] = 'Admin/location_create';
$route['admin/location_edit/(:num)'] = 'Admin/location_edit/$1';
$route['admin/location_delete/(:num)'] = 'Admin/location_delete/$1';
$route['admin/blogs'] = 'Admin/blogs';
$route['admin/blog_create'] = 'Admin/blog_create';
$route['admin/blog_edit/(:num)'] = 'Admin/blog_edit/$1';
$route['admin/blog_delete/(:num)'] = 'Admin/blog_delete/$1';

// API routes
$route['property/store'] = 'Property/store';
$route['property/(:any)'] = 'Welcome/property_detail/$1';
$route['contact/save'] = 'Contact/save';
$route['enquiry/save'] = 'Enquiry/save';
$route['property_search/filter'] = 'Property_search/filter';

// Area guides. Explicit slugs so translate_uri_dashes stays off.
$route['plots-in-kovilpalayam'] = 'areas/page/kovilpalayam';
$route['plots-in-kariyampalayam'] = 'areas/page/kariyampalayam';
$route['plots-in-kurumbapalayam'] = 'areas/page/kurumbapalayam';
$route['gated-community-plots-coimbatore'] = 'areas/page/gated';
$route['villa-plots-coimbatore'] = 'areas/page/villa-plots';
$route['plots-in-saravanampatti'] = 'areas/page/saravanampatti';
$route['plots-in-kalapatti'] = 'areas/page/kalapatti';
$route['plots-in-vadavalli'] = 'areas/page/vadavalli';
$route['plots-in-kovaipudur'] = 'areas/page/kovaipudur';
$route['plots-in-thudiyalur'] = 'areas/page/thudiyalur';
$route['plots-sathy-road-coimbatore'] = 'areas/page/sathy-road';
$route['plots-avinashi-road-coimbatore'] = 'areas/page/avinashi-road';
$route['plots-in-sulur'] = 'areas/page/sulur';
$route['plots-in-karamadai'] = 'areas/page/karamadai';
$route['plots-in-periyanaickenpalayam'] = 'areas/page/periyanaickenpalayam';
