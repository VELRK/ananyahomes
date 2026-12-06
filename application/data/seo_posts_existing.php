<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$files = array(
    'post_11.php',
    'post_13.php',
    'post_14.php',
    'post_15.php',
    'post_18.php',
);
$posts = array();
foreach ($files as $file) {
    $posts[] = require __DIR__ . '/posts/' . $file;
}
return $posts;
