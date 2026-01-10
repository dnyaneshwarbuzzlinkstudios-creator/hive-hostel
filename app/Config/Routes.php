<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ===================== Hive Dubai =====================


$routes->get('dubai1', 'Home_Dubai::index');




$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('hostel', 'Home::hostel');
$routes->get('institute', 'Home::institute');
$routes->get('hostel-near-institute/(:segment)', 'Home::hostelNearInstitute/$1');
$routes->post('save-tour', 'Home::saveTour');
$routes->post('save-enquiry', 'Home::saveEnquiry');

$routes->get('view-room/(:segment)', 'Home::viewRoom/$1');
$routes->get('hostels/(:segment)', 'Home::hostelsByCity/$1');


#ADMIN ROUTING
$routes->get('admin', 'Admin::login');
$routes->post('admin/login', 'Admin::adminLogin');
$routes->get('admin/logout', 'Admin::logout');

$routes->get('admin/dashboard', 'Admin::dashboard',['filter' => 'adminlogin']);

#Master
$routes->get('admin/city', 'Master::city',['filter' => 'adminlogin']);
$routes->get('admin/add-city', 'Master::addCity',['filter' => 'adminlogin']);
$routes->post('admin/create-city', 'Master::createCity',['filter' => 'adminlogin']);
$routes->get('admin/edit-city/(:any)', 'Master::editCity/$1',['filter' => 'adminlogin']);
$routes->post('admin/update-city', 'Master::updateCity',['filter' => 'adminlogin']);
$routes->post('admin/delete-city', 'Master::deleteCity',['filter' => 'adminlogin']);
$routes->post('admin/delete-booked-visit', 'Master::deleteBookedVisit',['filter' => 'adminlogin']);

$routes->get('admin/locality/(:any)', 'Master::locality/$1',['filter' => 'adminlogin']);
$routes->get('admin/add-locality', 'Master::addLocality',['filter' => 'adminlogin']);
$routes->post('admin/create-locality', 'Master::createLocality',['filter' => 'adminlogin']);
$routes->get('admin/edit-locality/(:any)', 'Master::editLocality/$1',['filter' => 'adminlogin']);
$routes->post('admin/update-locality', 'Master::updateLocality',['filter' => 'adminlogin']);
$routes->post('admin/delete-locality', 'Master::deleteLocality',['filter' => 'adminlogin']);
$routes->get('admin/change-locality-status/(:any)/(:any)/(:any)', 'Master::localityStatus/$1/$2/$3',['filter' => 'adminlogin']);



// $routes->get('admin/institute', 'Master::institute', ['filter' => 'adminlogin']);

// $routes->get('admin/add-institute', 'Master::addInstitute', ['filter' => 'adminlogin']);

// $routes->post('admin/create-institute', 'Master::createInstitute', ['filter' => 'adminlogin']);

// $routes->post('admin/delete-institute', 'Master::deleteInstitute', ['filter' => 'adminlogin']);

// $routes->get('admin/edit-institute/(:any)', 'Master::editInstitute/$1', ['filter' => 'adminlogin']);

// $routes->post('admin/update-institute', 'Master::updateInstitute', ['filter' => 'adminlogin']);
// ADD PAGE (must be FIRST)
$routes->get('admin/add-institute', 'Master::addCollege', ['filter' => 'adminlogin']);

// CREATE
$routes->post('admin/create-institute', 'Master::createCollege', ['filter' => 'adminlogin']);

// LIST BY CITY (keep this AFTER)
$routes->get('admin/institute/(:num)', 'Master::college/$1', ['filter' => 'adminlogin']);
$routes->get('admin/edit-institute/(:num)', 'Master::editCollege/$1', ['filter' => 'adminlogin']);
$routes->post('admin/update-college', 'Master::updateCollege', ['filter' => 'adminlogin']);

// DELETE
$routes->post('admin/delete-institute', 'Master::deleteCollege', ['filter' => 'adminlogin']);

// STATUS
$routes->get(
  'admin/change-institute-status/(:any)/(:any)/(:any)',
  'Master::collegeStatus/$1/$2/$3',
  ['filter' => 'adminlogin']
);
// $routes->get('get-citywise-locality/(:num)', 'Master::getCitywiseLocality/$1',['filter' => 'adminlogin']);
// $routes->get('get-citywise-institute/(:num)', 'Master::getCitywiseInstitute/$1',['filter' => 'adminlogin']);

// Common
$routes->get('get-states/(:any)', 'Home::getStates/$1');
$routes->get('get-citywise-locality/(:any)', 'Home::getCitywiseLocality/$1');
$routes->get('get-citywise-institute/(:any)', 'Home::getCitywiseInstitute/$1');
$routes->get('get-city-locality', 'Home::getCityLocality/$1');

$routes->get('admin/occupancy', 'Master::occupancy',['filter' => 'adminlogin']);
$routes->get('admin/add-occupancy', 'Master::addOccupancy',['filter' => 'adminlogin']);
$routes->post('admin/create-occupancy', 'Master::createOccupancy',['filter' => 'adminlogin']);
$routes->get('admin/edit-occupancy/(:any)', 'Master::editOccupancy/$1',['filter' => 'adminlogin']);
$routes->post('admin/update-occupancy', 'Master::updateOccupancy',['filter' => 'adminlogin']);
$routes->post('admin/delete-occupancy', 'Master::deleteOccupancy',['filter' => 'adminlogin']);

$routes->get('admin/bed-type', 'Master::bedtype',['filter' => 'adminlogin']);
$routes->get('admin/add-bed-type', 'Master::addBedtype',['filter' => 'adminlogin']);
$routes->post('admin/create-bed-type', 'Master::createBedtype',['filter' => 'adminlogin']);
$routes->get('admin/edit-bed-type/(:any)', 'Master::editBedtype/$1',['filter' => 'adminlogin']);
$routes->post('admin/update-bed-type', 'Master::updateBedtype',['filter' => 'adminlogin']);
$routes->post('admin/delete-bed-type', 'Master::deleteBedtype',['filter' => 'adminlogin']);

$routes->get('admin/amenities', 'Master::amenity',['filter' => 'adminlogin']);
$routes->get('admin/add-amenity', 'Master::addAmenity',['filter' => 'adminlogin']);
$routes->post('admin/create-amenity', 'Master::createAmenity',['filter' => 'adminlogin']);
$routes->get('admin/edit-amenity/(:any)', 'Master::editAmenity/$1',['filter' => 'adminlogin']);
$routes->post('admin/update-amenity', 'Master::updateAmenity',['filter' => 'adminlogin']);
$routes->post('admin/delete-amenity', 'Master::deleteAmenity',['filter' => 'adminlogin']);

// Hostel
$routes->get('admin/hostel', 'Master::Hostels',['filter' => 'adminlogin']);
$routes->get('admin/add-hostel', 'Master::addHostel',['filter' => 'adminlogin']);
$routes->post('admin/create-hostel', 'Master::createHostel',['filter' => 'adminlogin']);
$routes->post('admin/delete-hostel', 'Master::deleteHostel',['filter' => 'adminlogin']);
$routes->get('admin/edit-hostel/(:any)', 'Master::editHostel/$1',['filter' => 'adminlogin']);
$routes->post('admin/update-hostel', 'Master::updateHostel',['filter' => 'adminlogin']);
$routes->get('admin/delete-gallery-image/(:any)/(:any)', 'Master::deleteGalleryImage/$1/$2',['filter' => 'adminlogin']);

$routes->get('admin/hostel-occupancy/(:any)', 'Master::addHostelOccupancy/$1',['filter' => 'adminlogin']);
$routes->post('admin/create-hostel-occupancy', 'Master::createHostelOccupancy',['filter' => 'adminlogin']);
$routes->post('admin/update-hostel-occupancy', 'Master::updateHostelOccupancy',['filter' => 'adminlogin']);
$routes->post('admin/delete-hostel-occupancy', 'Master::deleteHostelOccupancy',['filter' => 'adminlogin']);

$routes->get('admin/hostel-college/(:any)', 'Master::addHostelCollege/$1',['filter' => 'adminlogin']);
$routes->post('admin/create-hostel-college', 'Master::createHostelCollege',['filter' => 'adminlogin']);
$routes->post('admin/update-hostel-college', 'Master::updateHostelCollege',['filter' => 'adminlogin']);
$routes->post('admin/delete-hostel-college', 'Master::deleteHostelCollege',['filter' => 'adminlogin']);

//book 
$routes->get('admin/header-visit', 'Master::headerVisit',['filter' => 'adminlogin']);
$routes->get('admin/hostel-visit', 'Master::hostelVisit',['filter' => 'adminlogin']);
$routes->get('admin/callback-requests', 'Master::callbackReq',['filter' => 'adminlogin']);

//blog
// ===================== INSTITUTE =====================


$routes->get('admin/enquiries', 'Master::Enquiries',['filter' => 'adminlogin']);
$routes->post('admin/delete-enquiry', 'Master::deleteEnquiries',['filter' => 'adminlogin']);



  