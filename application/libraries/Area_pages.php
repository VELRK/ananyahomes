<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Area_pages {

    private $pages = null;

    public function all()
    {
        if ($this->pages === null) {
            $path = APPPATH . 'data/area_pages.json';
            $decoded = array();
            if (is_readable($path)) {
                $raw = file_get_contents($path);
                $parsed = json_decode($raw, true);
                if (is_array($parsed)) {
                    $decoded = $parsed;
                }
            }
            $this->pages = $decoded;
        }
        return $this->pages;
    }

    public function find($key)
    {
        $all = $this->all();
        $key = strtolower(trim((string) $key));
        return isset($all[$key]) ? $all[$key] : null;
    }

    public function navigation()
    {
        $all = $this->all();
        uasort($all, function ($a, $b) {
            $as = isset($a['sort']) ? (int) $a['sort'] : 0;
            $bs = isset($b['sort']) ? (int) $b['sort'] : 0;
            return $as <=> $bs;
        });
        return $all;
    }

    public function linkify($html)
    {
        $map = array(
            '{{home}}' => base_url(),
            '{{listing}}' => base_url('listing'),
            '{{contact}}' => base_url('contact'),
            '{{blog}}' => base_url('blog'),
        );
        return strtr((string) $html, $map);
    }
}
