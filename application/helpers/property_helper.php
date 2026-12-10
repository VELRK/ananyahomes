<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Public path for a property, for example property/royal-village-kovilpalayam.
 * Uses the stored slug when one exists so later edits to the name do not move the URL.
 */
if (!function_exists('property_public_path')) {
    function property_public_path($property)
    {
        $CI = get_instance();
        $CI->load->model('Property_model');
        return 'property/' . $CI->Property_model->public_slug($property);
    }
}

/**
 * Title-case a locality for display. Stored values such as "kurumbapalayam"
 * stay unchanged in the database and in URLs.
 */
if (!function_exists('place_label')) {
    function place_label($name)
    {
        $name = trim(preg_replace('/\s+/', ' ', strip_tags((string) $name)));
        if ($name === '') {
            return '';
        }
        return ucwords(strtolower($name));
    }
}

if (!function_exists('property_field')) {
    function property_field($property, $field)
    {
        if (is_object($property) && isset($property->$field)) {
            return $property->$field;
        }
        if (is_array($property) && isset($property[$field])) {
            return $property[$field];
        }
        return '';
    }
}

if (!function_exists('property_slugify')) {
    function property_slugify($text)
    {
        $text = strtolower(strip_tags((string) $text));
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        $text = preg_replace('/-+/', '-', $text);
        return trim($text, '-');
    }
}

if (!function_exists('property_slug_has_part')) {
    function property_slug_has_part($slug, $part)
    {
        if ($slug === '' || $part === '') {
            return false;
        }
        if ($slug === $part) {
            return true;
        }
        $suffix = '-' . $part;
        return strlen($slug) > strlen($suffix) && substr($slug, -strlen($suffix)) === $suffix;
    }
}

/**
 * Lowercase hyphenated slug from the project name and area.
 * The area is the location, or the city when the location is empty.
 */
if (!function_exists('property_slug_base')) {
    function property_slug_base($property)
    {
        $name = trim(preg_replace('/\s+/', ' ', strip_tags((string) property_field($property, 'name'))));
        $area = trim((string) property_field($property, 'location'));
        if ($area === '') {
            $area = trim((string) property_field($property, 'city'));
        }
        $base = property_slugify($name);
        $area_slug = property_slugify($area);
        if ($area_slug !== '' && !property_slug_has_part($base, $area_slug)) {
            $base = trim($base . '-' . $area_slug, '-');
        }
        if (strlen($base) > 120) {
            $base = rtrim(substr($base, 0, 120), '-');
        }
        if ($base === '') {
            $id = trim((string) property_field($property, 'id'));
            $base = (ctype_digit($id) && $id !== '') ? 'property-' . $id : 'property';
        }
        return $base;
    }
}

if (!function_exists('property_slug_taken')) {
    function property_slug_taken($taken, $slug, $id)
    {
        if (!isset($taken[$slug])) {
            return false;
        }
        return (string) $taken[$slug] !== (string) $id;
    }
}

/**
 * Name + area, plus a type token only when that slug is already used.
 * Generic types such as "land" are not useful keywords, so those collisions use the id.
 *
 * $taken is a map of slug => property id.
 */
if (!function_exists('property_unique_slug')) {
    function property_unique_slug($property, $taken = array())
    {
        $base = property_slug_base($property);
        $id = trim((string) property_field($property, 'id'));
        if (!property_slug_taken($taken, $base, $id)) {
            return $base;
        }

        $type = property_slugify(property_field($property, 'type'));
        $generic = array('land', 'plot', 'plots', 'na', 'n-a', 'property', 'residential', 'sale', 'rent');
        if ($type !== '' && !in_array($type, $generic, true) && !property_slug_has_part($base, $type)) {
            $with_type = $base . '-' . $type;
            if (!property_slug_taken($taken, $with_type, $id)) {
                return $with_type;
            }
        }

        if ($id !== '' && ctype_digit($id)) {
            $with_id = $base . '-' . $id;
            if (!property_slug_taken($taken, $with_id, $id)) {
                return $with_id;
            }
        }

        $n = 2;
        while (property_slug_taken($taken, $base . '-' . $n, $id)) {
            $n++;
            if ($n > 50) {
                return $base . '-' . ($id !== '' ? $id : $n);
            }
        }
        return $base . '-' . $n;
    }
}

if (!function_exists('property_slug_is_valid')) {
    function property_slug_is_valid($slug)
    {
        return is_string($slug) && preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug) === 1;
    }
}
