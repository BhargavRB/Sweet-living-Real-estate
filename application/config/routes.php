<?php
defined('BASEPATH') OR exit('No direct script access allowed');


$route['default_controller'] = 'Pages';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

//visitor side
$route['Home'] = 'Pages/index';
$route['Login'] = 'Pages/login';
$route['Logout']='Pages/logout';
$route['SignUp'] ='Pages/signup';
$route['Change-Password'] ='Pages/change_password';
$route['Forgot-Password'] ='Pages/forgot_password';
$route['About-Us'] ='Pages/about';
$route['Contact-Us'] ='Pages/contact';
$route['Feedback'] ='Pages/feedback';
$route['Terms-and-Conditions'] ='Pages/terms_and_conditions';
$route['Privacy-Policy'] ='Pages/privacy_policy';
$route['Services'] ='Pages/services';
$route['Rent-Property'] ='Pages/rent';
$route['Buy-Property'] ='Pages/buy';
$route['Rent-Property/(:any)'] ='Pages/rent/$2';
$route['Buy-Property/(:any)'] ='Pages/buy/$2';
//$route['Buy-Search/(:any)'] ='Pages/buysearch/$2';
//$route['Rent-Search/(:any)'] ='Pages/rentsearch/$2';
$route['Rent-Property-Detail/(:any)'] ='Pages/rent_property_detail/$2';
$route['Buy-Property-Detail/(:any)'] ='Pages/buy_property_detail/$2';
$route['Email-Verify'] ='Pages/email_verify';
$route['Email-Otp'] ='Pages/email_otp';
$route['Mobile-Otp'] ='Pages/mobile_otp';
$route['Payment-Success'] ='Pages/payment_success';
$route['Payment-Fail'] ='Pages/payment_fail';
$route['Payment-Notify'] ='Pages/payment_notify';
$route['Profile-Success'] ='Pages/profile_success';
$route['Edit-Profile'] ='Pages/edit_profile';
$route['Review'] ='Pages/review';
$route['Wishlist'] ='Pages/wishlist';
$route['Dashboard'] = 'Pages/dashboard';
$route['Request']='Pages/request';
$route['Brochure/(:any)']='Pages/brochure/$2';
$route['Package']='Pages/package';
//$route['Brochure']='Pages/brochure';




//admin side
$route['Admin-Authentication'] = 'Authorize/index';
$route['Admin-Logout'] = 'Authorize/logout';
$route['Admin-Home'] = 'Authorize/dashboard';
$route['Manage-Change-Password'] = 'Authorize/changepassword';
$route['Manage-Forgot-Password'] = 'Authorize/forgotpassword';
$route['Manage-Banner'] = 'Authorize/banner';
$route['Manage-Contact-Us'] = 'Authorize/contact';
$route['Manage-Feedback'] = 'Authorize/feedback';
$route['Manage-Email'] = 'Authorize/manage_email';
$route['Manage-Package'] = 'Authorize/manage_package';
$route['Manage-Active-Package'] = 'Authorize/manage_active_package';
$route['Manage-Active-User'] = 'Authorize/manage_active_user';
$route['Manage-Deactive-User'] = 'Authorize/manage_deactive_user';
$route['Manage-Active-Dealer'] = 'Authorize/manage_active_dealer';
$route['Manage-Deactive-Dealer'] = 'Authorize/manage_deactive_dealer';
$route['Manage-Area'] = 'Authorize/manage_area';
$route['Manage-City'] = 'Authorize/manage_city';
$route['Manage-State'] = 'Authorize/manage_state';
$route['Manage-Main-Category'] = 'Authorize/manage_main_category';
$route['Manage-Sub-Category'] = 'Authorize/manage_sub_category';





//seller side
$route['Seller-Authentication']='Seller/index';
$route['Sign-Up']='Seller/sign_up';
$route['Seller-Home']='Seller/dashboard';
$route['Manage-Contact']='Seller/contact';
$route['Add-Property']='Seller/add_property';
$route['Manage-Active-Review']='Seller/active_review';
$route['Manage-Deactive-Review']='Seller/deactive_review';
$route['Manage-Active-Property']='Seller/active_property';
$route['Manage-Deactive-Property']='Seller/deactive_property';
$route['S-Forgot-Password']='Seller/forgotpass';
$route['S-Change-Password']='Seller/changepass';
$route['S-Edit-Profile']='Seller/edit_profile';
$route['S-Logout']='Seller/logout';
$route['S-Package']='Seller/package';


//custom
$route['Delete-User/(:any)/(:any)']='Pages/delete/$2/$3';

$route['Delete/(:any)/(:any)']='Authorize/delete/$2/$3';
$route['Active/(:any)/(:any)']='Authorize/active/$2/$3';
$route['Deactive/(:any)/(:any)']='Authorize/deactive/$2/$3';

$route['S-Active/(:any)/(:any)']='Seller/active/$2/$3';
$route['S-Deactive/(:any)/(:any)']='Seller/deactive/$2/$3';
$route['Response/(:any)/(:any)']='Seller/response/$2/$3';

//$route['Edit/(:any)']='Admin-edit/state/$3';
//$route['Edit/(:any)']='Admin-edit/city/$3';
//$route['Edit/(:any)']='Admin-edit/area/$3';

//$route['Buy-Detail/(:any)'] ='Pages/buy_detail/$2';