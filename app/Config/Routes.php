<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('about-us', 'Home::about_us');
$routes->get('about-us-demo', 'Home::about_us_demo');
$routes->get('contact', 'Home::contact_us');
$routes->post('contact', 'Home::submit_contact');
$routes->get('services/kids-dentistry', 'Home::kids_dentistry');
$routes->get('services/family-dentistry', 'Home::family_dentistry');
$routes->get('services/orthodontics', 'Home::orthodontics');
$routes->get('services/laser-tongue-tie-surgery', 'Home::laser_tongue_tie_surgery');
