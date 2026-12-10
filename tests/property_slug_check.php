<?php
/**
 * Offline checks for property slug generation. Not used at runtime.
 */
define('BASEPATH', dirname(__DIR__) . '/system/');
require dirname(__DIR__) . '/application/helpers/property_helper.php';

$failures = array();

function assert_same($label, $expected, $actual, &$failures)
{
    if ($expected !== $actual) {
        $failures[] = $label . ' expected ' . $expected . ' got ' . $actual;
    }
}

function sample($id, $name, $location, $type = 'land')
{
    $row = new stdClass();
    $row->id = $id;
    $row->name = $name;
    $row->location = $location;
    $row->city = 'Coimbatore';
    $row->type = $type;
    return $row;
}

$cases = array(
    array(19, 'Gem Field', 'Kovilpalayam', 'land', 'gem-field-kovilpalayam'),
    array(20, 'Royal Village', 'Kovilpalayam', 'land', 'royal-village-kovilpalayam'),
    array(21, 'Grand Town', 'Kovilpalayam', 'land', 'grand-town-kovilpalayam'),
    array(23, 'Royal Castle', 'Kovilpalayam', 'land', 'royal-castle-kovilpalayam'),
    array(25, 'Royal Gateway', 'Kariyampalayam', 'land', 'royal-gateway-kariyampalayam'),
    array(26, 'Royal Varishtaa', 'kurumbapalayam', '', 'royal-varishtaa-kurumbapalayam'),
);

foreach ($cases as $case) {
    $row = sample($case[0], $case[1], $case[2], $case[3]);
    assert_same($case[1], $case[4], property_unique_slug($row, array()), $failures);
}

$village = sample(20, 'Royal Village', 'Kovilpalayam', 'villa');
assert_same('type omitted when unique', 'royal-village-kovilpalayam', property_unique_slug($village, array()), $failures);

$taken = array('royal-village-kovilpalayam' => 20);
$second = sample(30, 'Royal Village', 'Kovilpalayam', 'villa');
assert_same('type on collision', 'royal-village-kovilpalayam-villa', property_unique_slug($second, $taken), $failures);

$generic = sample(31, 'Royal Village', 'Kovilpalayam', 'land');
assert_same('id when type is generic', 'royal-village-kovilpalayam-31', property_unique_slug($generic, $taken), $failures);

$already = sample(20, 'Royal Village', 'Kovilpalayam', 'land');
assert_same('own slug is free', 'royal-village-kovilpalayam', property_unique_slug($already, $taken), $failures);

$named = sample(40, 'Royal Village Kovilpalayam', 'Kovilpalayam', 'land');
assert_same('area not repeated', 'royal-village-kovilpalayam', property_slug_base($named), $failures);

$punct = sample(41, '  Royal   Village! ', 'Kovilpalayam', 'land');
assert_same('punctuation', 'royal-village-kovilpalayam', property_slug_base($punct), $failures);

$city_only = new stdClass();
$city_only->id = 42;
$city_only->name = 'Hillside';
$city_only->location = '';
$city_only->city = 'Coimbatore';
$city_only->type = 'land';
assert_same('city fallback', 'hillside-coimbatore', property_slug_base($city_only), $failures);

assert_same('place label', 'Kurumbapalayam', place_label('kurumbapalayam'), $failures);
assert_same('place label keeps capitals', 'Kovilpalayam', place_label('Kovilpalayam'), $failures);

if (!property_slug_is_valid('royal-village-kovilpalayam') || property_slug_is_valid('Royal-Village') || property_slug_is_valid('')) {
    $failures[] = 'slug validity check failed';
}

if ($failures) {
    echo "FAIL\n";
    foreach ($failures as $failure) {
        echo " - $failure\n";
    }
    exit(1);
}

echo "OK\n";
exit(0);
