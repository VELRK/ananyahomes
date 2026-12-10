<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Property_model extends CI_Model {

    private $slugs_prepared = false;
    private $slug_column = false;
    private $slug_map_cache = null;

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper('property');
        $this->prepare_slugs();
    }

    public function get_all($status = null)
    {
        if ($status) {
            $this->db->where('status', $status);
        }
        return $this->db->get('properties')->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('properties', array('id' => $id))->row();
    }

    public function get_by_slug($slug)
    {
        $this->prepare_slugs();
        $slug = strtolower(trim((string) $slug));
        if (!property_slug_is_valid($slug)) {
            return null;
        }
        if ($this->slug_column) {
            $row = $this->db->get_where('properties', array('slug' => $slug))->row();
            if ($row) {
                return $row;
            }
        }
        $map = $this->slug_map();
        foreach ($map as $id => $mapped) {
            if ($mapped === $slug) {
                return $this->get_by_id($id);
            }
        }
        return null;
    }

    /**
     * Stable public slug. A slug already stored on the row is kept.
     * Empty slugs are generated from the project name and area.
     */
    public function public_slug($property)
    {
        $this->prepare_slugs();
        $stored = (string) property_field($property, 'slug');
        if (property_slug_is_valid($stored)) {
            return $stored;
        }
        $id = trim((string) property_field($property, 'id'));
        $map = $this->slug_map();
        if ($id !== '' && isset($map[$id])) {
            return $map[$id];
        }
        $taken = array();
        foreach ($map as $mapped_id => $mapped_slug) {
            $taken[$mapped_slug] = $mapped_id;
        }
        return property_unique_slug($property, $taken);
    }

    public function create($data)
    {
        $this->prepare_slugs();
        unset($data['slug']);
        $this->db->insert('properties', $data);
        $id = $this->db->insert_id();
        if ($id && $this->slug_column) {
            $this->slug_map_cache = null;
            $row = $this->get_by_id($id);
            if ($row) {
                $this->store_slug($id, $this->public_slug($row));
            }
        }
        return $id;
    }

    public function update($id, $data)
    {
        // Slugs stay put when a listing is edited, so published URLs do not move.
        unset($data['slug']);
        $this->db->where('id', $id);
        return $this->db->update('properties', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('properties');
    }

    public function count_all($status = null)
    {
        if ($status) {
            $this->db->where('status', $status);
        }
        return $this->db->count_all_results('properties');
    }

    public function search($filters = array())
    {
        if (isset($filters['category']) && !empty($filters['category'])) {
            $this->db->where('category', $filters['category']);
        }
        if (isset($filters['city']) && !empty($filters['city'])) {
            $this->db->where('city', $filters['city']);
        }
        if (isset($filters['location']) && !empty($filters['location'])) {
            $this->db->where('LOWER(location) = '.$this->db->escape(strtolower($filters['location'])), NULL, FALSE);
        }
        if (isset($filters['min_price']) && !empty($filters['min_price'])) {
            $this->db->where('price >=', $filters['min_price']);
        }
        if (isset($filters['max_price']) && !empty($filters['max_price'])) {
            $this->db->where('price <=', $filters['max_price']);
        }
        if (isset($filters['is_featured']) && $filters['is_featured'] == 1) {
            $this->db->where('is_featured', 1);
        }
        if (isset($filters['is_latest']) && $filters['is_latest'] == 1) {
            $this->db->where('is_latest', 1);
        }
        if (isset($filters['type']) && !empty($filters['type'])) {
            $this->db->where('type', $filters['type']);
        }
        
        // Only show active properties
        $this->db->where('status', 'active');
        
        // Sorting
        if (isset($filters['sort_by'])) {
            switch($filters['sort_by']) {
                case 'newest':
                    $this->db->order_by('created_at', 'DESC');
                    break;
                case 'oldest':
                    $this->db->order_by('created_at', 'ASC');
                    break;
                case 'featured':
                    $this->db->order_by('is_featured', 'DESC');
                    $this->db->order_by('created_at', 'DESC');
                    break;
                case 'price_low':
                    $this->db->order_by('price', 'ASC');
                    break;
                case 'price_high':
                    $this->db->order_by('price', 'DESC');
                    break;
                case 'latest':
                    $this->db->order_by('is_latest', 'DESC');
                    $this->db->order_by('created_at', 'DESC');
                    break;
                default:
                    $this->db->order_by('created_at', 'DESC');
            }
        } else {
            $this->db->order_by('created_at', 'DESC');
        }
        
        return $this->db->get('properties')->result();
    }

    public function get_categories()
    {
        $this->db->select('category');
        $this->db->distinct();
        $this->db->where('status', 'active');
        $this->db->order_by('category', 'ASC');
        return $this->db->get('properties')->result();
    }

    public function get_latest_for_sale($limit = 3)
    {
        $this->db->where('status', 'active');   
        $this->db->where('is_latest', 1);   
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get('properties')->result();
    } 
    public function get_featured_properties($limit = 3)
    {
        $this->db->where('status', 'active');
        $this->db->where('is_featured', 1);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get('properties')->result();
    }

    public function get_cities_with_property_count($limit = 6)
    {
        $this->db->select('city, COUNT(*) as property_count, MIN(main_image) as sample_image');
        $this->db->from('properties');
        $this->db->where('status', 'active');
        $this->db->group_by('city');
        $this->db->order_by('property_count', 'DESC');
        $this->db->order_by('city', 'ASC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    private function prepare_slugs()
    {
        if ($this->slugs_prepared) {
            return;
        }
        $this->slugs_prepared = true;
        $this->load->helper('property');
        $this->ensure_slug_column();
        if ($this->slug_column) {
            $this->backfill_slugs();
            $this->ensure_slug_index();
        }
    }

    private function ensure_slug_column()
    {
        if ($this->db->field_exists('slug', 'properties')) {
            $this->slug_column = true;
            return;
        }
        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $this->load->dbforge();
        $added = $this->dbforge->add_column('properties', array(
            'slug' => array(
                'type' => 'VARCHAR',
                'constraint' => 191,
                'null' => TRUE,
            ),
        ));
        $error = $this->db->error();
        $this->db->db_debug = $debug;
        $this->db->reset_query();
        $duplicate = is_array($error) && isset($error['code']) && (int) $error['code'] === 1060;
        $this->slug_column = (bool) ($added || $duplicate || $this->db->field_exists('slug', 'properties'));
    }

    private function ensure_slug_index()
    {
        $table = $this->db->dbprefix . 'properties';
        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $existing = $this->db->query('SHOW INDEX FROM `' . $table . '`');
        $found = false;
        if ($existing) {
            foreach ($existing->result() as $index) {
                if (isset($index->Key_name) && $index->Key_name === 'properties_slug') {
                    $found = true;
                    break;
                }
            }
        }
        if (!$found) {
            $this->db->query('ALTER TABLE `' . $table . '` ADD UNIQUE KEY `properties_slug` (`slug`)');
        }
        $this->db->db_debug = $debug;
        $this->db->reset_query();
    }

    private function backfill_slugs()
    {
        $table = $this->db->dbprefix . 'properties';
        $missing = $this->db->query('SELECT id FROM `' . $table . '` WHERE slug IS NULL OR slug = \'\' LIMIT 1');
        if (!$missing || $missing->num_rows() === 0) {
            return;
        }
        $map = $this->slug_map();
        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        foreach ($map as $id => $slug) {
            $this->db->query(
                'UPDATE `' . $table . '` SET slug = ? WHERE id = ? AND (slug IS NULL OR slug = \'\')',
                array($slug, $id)
            );
        }
        $this->db->db_debug = $debug;
        $this->db->reset_query();
        $this->slug_map_cache = null;
    }

    private function store_slug($id, $slug)
    {
        if (!property_slug_is_valid($slug)) {
            $slug = 'property-' . (int) $id;
        }
        $table = $this->db->dbprefix . 'properties';
        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $this->db->query(
            'UPDATE `' . $table . '` SET slug = ? WHERE id = ? AND (slug IS NULL OR slug = \'\')',
            array($slug, $id)
        );
        $check = $this->db->query('SELECT slug FROM `' . $table . '` WHERE id = ?', array($id));
        $saved = ($check && ($row = $check->row()) && property_slug_is_valid(isset($row->slug) ? (string) $row->slug : ''));
        if (!$saved) {
            $this->db->query(
                'UPDATE `' . $table . '` SET slug = ? WHERE id = ? AND (slug IS NULL OR slug = \'\')',
                array('property-' . (int) $id, $id)
            );
        }
        $this->db->db_debug = $debug;
        $this->db->reset_query();
        $this->slug_map_cache = null;
    }

    private function slug_map()
    {
        if (is_array($this->slug_map_cache)) {
            return $this->slug_map_cache;
        }
        $rows = $this->db->order_by('id', 'ASC')->get('properties')->result();
        $taken = array();
        $map = array();
        foreach ($rows as $row) {
            $stored = isset($row->slug) ? (string) $row->slug : '';
            if (property_slug_is_valid($stored)) {
                $slug = $stored;
            } else {
                $slug = property_unique_slug($row, $taken);
            }
            $taken[$slug] = $row->id;
            $map[(string) $row->id] = $slug;
        }
        $this->slug_map_cache = $map;
        return $map;
    }
}

