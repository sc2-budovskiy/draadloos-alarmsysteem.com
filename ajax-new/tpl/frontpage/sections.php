<?php

$sec_inc = [
	'header',
	'icons',
	'toggle',
	'advantages',
	'design',
	'app',
	'shop',
	'slider-one',
	'footer',
];

foreach( $sec_inc as $sec )
	include 'section-' . $sec . '.php';

include 'test-2.php';

/*
include 'section-header.php';
include 'section-icons.php';
include 'section-toggle.php';
include 'section-advantages.php';
include 'section-design.php';
include 'section-app.php';
include 'section-shop.php';
include 'section-slider-one.php';
include 'section-footer.php';
*/
