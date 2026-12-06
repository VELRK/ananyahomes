<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Width and height attributes for a local image, or an empty string.
 * Missing files and remote URLs are skipped.
 */
if (!function_exists('image_size_attrs')) {
    function image_size_attrs($src)
    {
        $size = image_intrinsic_size($src);
        if ($size === null) {
            return '';
        }

        return ' width="' . $size[0] . '" height="' . $size[1] . '"';
    }
}

/**
 * Pixel size of a local image, cached for this request.
 * Returns array(width, height) or null.
 */
if (!function_exists('image_intrinsic_size')) {
    function image_intrinsic_size($src)
    {
        static $cache = array();

        $key = (string) $src;
        if (array_key_exists($key, $cache)) {
            return $cache[$key];
        }

        $relative = _image_local_relative_path($key);
        if ($relative === null) {
            $cache[$key] = null;
            return null;
        }

        if ($relative !== $key && array_key_exists($relative, $cache)) {
            $cache[$key] = $cache[$relative];
            return $cache[$key];
        }

        $size = _image_read_local_size($relative);
        $cache[$relative] = $size;
        $cache[$key] = $size;
        return $size;
    }
}

if (!function_exists('_image_local_relative_path')) {
    function _image_local_relative_path($src)
    {
        $src = trim($src);
        if ($src === '' || strpos($src, "\0") !== false) {
            return null;
        }

        if (preg_match('#^(https?:)?//#i', $src)) {
            if (strpos($src, '//') === 0) {
                return null;
            }

            $parts = parse_url($src);
            if (!is_array($parts) || empty($parts['host']) || empty($parts['path'])) {
                return null;
            }

            if (!_image_host_is_local($parts['host'])) {
                return null;
            }

            $path = $parts['path'];
            $base_path = _image_base_path();
            if ($base_path !== '' && strpos($path, $base_path . '/') === 0) {
                $path = substr($path, strlen($base_path));
            }
        } else {
            $path = preg_replace('/[?#].*$/', '', $src);
        }

        $path = rawurldecode(str_replace('\\', '/', $path));
        $path = ltrim($path, '/');
        if (strpos($path, './') === 0) {
            $path = substr($path, 2);
        }

        if ($path === '' || strpos($path, '..') !== false || strpos($path, "\0") !== false) {
            return null;
        }

        return $path;
    }
}

if (!function_exists('_image_host_is_local')) {
    function _image_host_is_local($host)
    {
        $host = strtolower($host);
        $allowed = array();

        if (function_exists('base_url')) {
            $base = parse_url(base_url());
            if (is_array($base) && !empty($base['host'])) {
                $allowed[] = strtolower($base['host']);
            }
        }

        if (!empty($_SERVER['HTTP_HOST'])) {
            $allowed[] = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST']));
        }

        $expanded = array();
        foreach ($allowed as $name) {
            $expanded[] = $name;
            if (strpos($name, 'www.') === 0) {
                $expanded[] = substr($name, 4);
            } else {
                $expanded[] = 'www.' . $name;
            }
        }

        return in_array($host, $expanded, true);
    }
}

if (!function_exists('_image_base_path')) {
    function _image_base_path()
    {
        if (!function_exists('base_url')) {
            return '';
        }

        $base = parse_url(base_url());
        if (!is_array($base) || empty($base['path']) || $base['path'] === '/') {
            return '';
        }

        return rtrim($base['path'], '/');
    }
}

if (!function_exists('_image_read_local_size')) {
    function _image_read_local_size($relative)
    {
        if (!defined('FCPATH')) {
            return null;
        }

        $root = realpath(rtrim(FCPATH, '/\\'));
        if ($root === false) {
            return null;
        }

        $candidate = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
        $file = realpath($candidate);
        if ($file === false || !is_file($file)) {
            return null;
        }

        $prefix = $root . DIRECTORY_SEPARATOR;
        if (strpos($file, $prefix) !== 0) {
            return null;
        }

        $info = @getimagesize($file);
        if (!is_array($info) || empty($info[0]) || empty($info[1])) {
            return null;
        }

        return array((int) $info[0], (int) $info[1]);
    }
}
