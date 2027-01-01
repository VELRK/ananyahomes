<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$files = array(
    'how_to_buy.php',
    'best_areas.php',
    'home_loan.php',
    'dtcp.php',
    'why_invest.php',
    'plot_prices.php',
    'low_budget.php',
    'plot_loan.php',
    'book_plot.php',
    'patta_chitta.php',
    'encumbrance_certificate.php',
    'buying_land.php',
    'nri_plot.php',
    'tnrera.php',
    'villa_vs_plot.php',
    'stamp_duty.php',
    'cent_to_sqft.php',
    'building_approval.php',
    'site_visit.php',
    'plot_vs_apartment.php',
    'plot_choice.php',
);
$posts = array();
foreach ($files as $file) {
    $posts[] = require __DIR__ . '/posts/' . $file;
}
return $posts;
