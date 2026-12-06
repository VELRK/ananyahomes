<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api_mobile extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('form_validation');
        
        // Load all models
        $this->load->model('Property_model');
        $this->load->model('Blog_model');
        $this->load->model('Category_model');
        $this->load->model('City_model');
        $this->load->model('Location_model');
        $this->load->model('Banner_model');
        $this->load->model('Contact_model');
        $this->load->model('Enquiry_model');
        
        // Set JSON output
        $this->output->set_content_type('application/json');
    }

    /**
     * Send JSON response
     */
    private function _send_response($success, $data = null, $message = '', $errors = null)
    {
        $response = array(
            'success' => $success,
            'message' => $message
        );
        
        if ($success) {
            if ($data !== null) {
                $response['data'] = $data;
            }
        } else {
            if ($errors !== null) {
                $response['errors'] = $errors;
            }
        }
        
        $this->output->set_output(json_encode($response));
    }

    /**
     * Get input data - handles both JSON and form data
     */
    private function _get_input($key = null)
    {
        // Check if request is JSON
        $content_type = $this->input->server('CONTENT_TYPE');
        if (strpos($content_type, 'application/json') !== false) {
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            
            if ($key === null) {
                return $data;
            }
            
            return isset($data[$key]) ? $data[$key] : null;
        }
        
        // Fallback to regular POST/GET
        if ($key === null) {
            return array_merge($this->input->post(), $this->input->get());
        }
        
        $value = $this->input->post($key);
        if ($value === null) {
            $value = $this->input->get($key);
        }
        
        return $value;
    }

    /**
     * Format property object to array with full URLs
     */
    private function _format_property($property)
    {
        $main_image = !empty($property->main_image) ? base_url($property->main_image) : base_url('assets/img/home-3/property/property-09.jpg');
        
        $gallery = array();
        if (!empty($property->gallery)) {
            $gallery_data = json_decode($property->gallery, true);
            if (is_array($gallery_data)) {
                foreach ($gallery_data as $img) {
                    $gallery[] = base_url($img);
                }
            }
        }
        
        return array(
            'id' => (int)$property->id,
            'name' => $property->name,
            'category' => $property->category,
            'location' => $property->location,
            'city' => $property->city,
            'price' => (float)$property->price,
            'formatted_price' => number_format($property->price, 0),
            'description' => $property->description,
            'main_image' => $main_image,
            'gallery' => $gallery,
            'locationimg' => !empty($property->locationimg) ? base_url($property->locationimg) : null,
            'floorplan' => !empty($property->floorplan) ? base_url($property->floorplan) : null,
            'video' => $property->video,
            'type' => $property->type,
            'is_featured' => isset($property->is_featured) ? (bool)$property->is_featured : false,
            'is_latest' => isset($property->is_latest) ? (bool)$property->is_latest : false,
            'rating' => isset($property->rating) && $property->rating > 0 ? (float)$property->rating : 5.0,
            'nearby' => !empty($property->nearby) ? json_decode($property->nearby, true) : array(),
            'status' => $property->status,
            'created_at' => $property->created_at,
            'updated_at' => isset($property->updated_at) ? $property->updated_at : null
        );
    }

    /**
     * Format blog object to array with full URLs
     */
    private function _format_blog($blog)
    {
        $image = !empty($blog->image) ? base_url($blog->image) : null;
        
        return array(
            'id' => (int)$blog->id,
            'name' => $blog->name,
            'description' => $blog->description,
            'content' => $blog->content,
            'image' => $image,
            'date' => $blog->date,
            'status' => $blog->status,
            'created_at' => $blog->created_at,
            'updated_at' => isset($blog->updated_at) ? $blog->updated_at : null
        );
    }

    // ==================== PROPERTIES API ====================

    /**
     * Get all properties
     * GET /api/mobile/properties
     * Query params: status (optional), limit (optional), offset (optional)
     */
    public function properties()
    {
        try {
            $status = $this->input->get('status') ?: 'active';
            $limit = $this->input->get('limit') ? (int)$this->input->get('limit') : null;
            $offset = $this->input->get('offset') ? (int)$this->input->get('offset') : 0;
            
            $properties = $this->Property_model->get_all($status);
            
            if ($limit) {
                $properties = array_slice($properties, $offset, $limit);
            }
            
            $formatted_properties = array();
            foreach ($properties as $property) {
                $formatted_properties[] = $this->_format_property($property);
            }
            
            $this->_send_response(true, array(
                'properties' => $formatted_properties,
                'total' => count($this->Property_model->get_all($status)),
                'limit' => $limit,
                'offset' => $offset
            ), 'Properties retrieved successfully');
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error retrieving properties', array('message' => $e->getMessage()));
        }
    }

    /**
     * Get property by ID
     * GET /api/mobile/properties/{id}
     */
    public function property($id = null)
    {
        try {
            if (!$id) {
                $id = $this->uri->segment(4);
            }
            
            if (!$id) {
                $this->_send_response(false, null, 'Property ID is required', array('id' => 'Property ID is required'));
                return;
            }
            
            $property = $this->Property_model->get_by_id($id);
            
            if (!$property) {
                $this->_send_response(false, null, 'Property not found', array('id' => 'Property not found'));
                return;
            }
            
            $this->_send_response(true, $this->_format_property($property), 'Property retrieved successfully');
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error retrieving property', array('message' => $e->getMessage()));
        }
    }

    /**
     * Search properties
     * POST /api/mobile/properties/search
     * Body: category, city, location, min_price, max_price, is_featured, is_latest, type, sort_by
     */
    public function search_properties()
    {
        try {
            $filters = array();
            
            if ($this->_get_input('category')) {
                $filters['category'] = $this->_get_input('category');
            }
            if ($this->_get_input('city')) {
                $filters['city'] = $this->_get_input('city');
            }
            if ($this->_get_input('location')) {
                $filters['location'] = $this->_get_input('location');
            }
            if ($this->_get_input('min_price')) {
                $filters['min_price'] = $this->_get_input('min_price');
            }
            if ($this->_get_input('max_price')) {
                $filters['max_price'] = $this->_get_input('max_price');
            }
            if ($this->_get_input('is_featured')) {
                $filters['is_featured'] = $this->_get_input('is_featured');
            }
            if ($this->_get_input('is_latest')) {
                $filters['is_latest'] = $this->_get_input('is_latest');
            }
            if ($this->_get_input('type')) {
                $filters['type'] = $this->_get_input('type');
            }
            if ($this->_get_input('sort_by')) {
                $filters['sort_by'] = $this->_get_input('sort_by');
            }
            
            $properties = $this->Property_model->search($filters);
            
            $formatted_properties = array();
            foreach ($properties as $property) {
                $formatted_properties[] = $this->_format_property($property);
            }
            
            $this->_send_response(true, array(
                'properties' => $formatted_properties,
                'total' => count($formatted_properties),
                'filters' => $filters
            ), 'Properties search completed successfully');
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error searching properties', array('message' => $e->getMessage()));
        }
    }

    /**
     * Get featured properties
     * GET /api/mobile/properties/featured?limit=6
     */
    public function featured_properties()
    {
        try {
            $limit = $this->input->get('limit') ? (int)$this->input->get('limit') : 6;
            
            $properties = $this->Property_model->get_featured_properties($limit);
            
            $formatted_properties = array();
            foreach ($properties as $property) {
                $formatted_properties[] = $this->_format_property($property);
            }
            
            $this->_send_response(true, array(
                'properties' => $formatted_properties,
                'total' => count($formatted_properties)
            ), 'Featured properties retrieved successfully');
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error retrieving featured properties', array('message' => $e->getMessage()));
        }
    }

    /**
     * Get latest properties
     * GET /api/mobile/properties/latest?limit=6
     */
    public function latest_properties()
    {
        try {
            $limit = $this->input->get('limit') ? (int)$this->input->get('limit') : 6;
            
            $properties = $this->Property_model->get_latest_for_sale($limit);
            
            $formatted_properties = array();
            foreach ($properties as $property) {
                $formatted_properties[] = $this->_format_property($property);
            }
            
            $this->_send_response(true, array(
                'properties' => $formatted_properties,
                'total' => count($formatted_properties)
            ), 'Latest properties retrieved successfully');
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error retrieving latest properties', array('message' => $e->getMessage()));
        }
    }

    // ==================== BLOGS API ====================

    /**
     * Get all blogs
     * GET /api/mobile/blogs?status=active&limit=10&offset=0
     */
    public function blogs()
    {
        try {
            $status = $this->input->get('status') ?: 'active';
            $limit = $this->input->get('limit') ? (int)$this->input->get('limit') : null;
            $offset = $this->input->get('offset') ? (int)$this->input->get('offset') : 0;
            
            $blogs = $this->Blog_model->get_all($status);
            
            if ($limit) {
                $blogs = array_slice($blogs, $offset, $limit);
            }
            
            $formatted_blogs = array();
            foreach ($blogs as $blog) {
                $formatted_blogs[] = $this->_format_blog($blog);
            }
            
            $this->_send_response(true, array(
                'blogs' => $formatted_blogs,
                'total' => count($this->Blog_model->get_all($status)),
                'limit' => $limit,
                'offset' => $offset
            ), 'Blogs retrieved successfully');
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error retrieving blogs', array('message' => $e->getMessage()));
        }
    }

    /**
     * Get blog by ID
     * GET /api/mobile/blogs/{id}
     */
    public function blog($id = null)
    {
        try {
            if (!$id) {
                $id = $this->uri->segment(4);
            }
            
            if (!$id) {
                $this->_send_response(false, null, 'Blog ID is required', array('id' => 'Blog ID is required'));
                return;
            }
            
            $blog = $this->Blog_model->get_by_id($id);
            
            if (!$blog || $blog->status != 'active') {
                $this->_send_response(false, null, 'Blog not found', array('id' => 'Blog not found'));
                return;
            }
            
            $this->_send_response(true, $this->_format_blog($blog), 'Blog retrieved successfully');
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error retrieving blog', array('message' => $e->getMessage()));
        }
    }

    // ==================== CATEGORIES API ====================

    /**
     * Get all categories
     * GET /api/mobile/categories?status=active&with_count=true
     */
    public function categories()
    {
        try {
            $status = $this->input->get('status') ?: 'active';
            $with_count = $this->input->get('with_count') == 'true';
            
            if ($with_count) {
                $categories = $this->Category_model->get_all_with_property_count($status);
            } else {
                $categories = $this->Category_model->get_all($status);
            }
            
            $formatted_categories = array();
            foreach ($categories as $category) {
                $cat_data = array(
                    'id' => (int)$category->id,
                    'category_name' => $category->category_name,
                    'status' => $category->status,
                    'created_at' => isset($category->created_at) ? $category->created_at : null
                );
                
                if ($with_count && isset($category->property_count)) {
                    $cat_data['property_count'] = (int)$category->property_count;
                }
                
                if (isset($category->image)) {
                    $cat_data['image'] = !empty($category->image) ? base_url($category->image) : null;
                }
                
                $formatted_categories[] = $cat_data;
            }
            
            $this->_send_response(true, array(
                'categories' => $formatted_categories,
                'total' => count($formatted_categories)
            ), 'Categories retrieved successfully');
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error retrieving categories', array('message' => $e->getMessage()));
        }
    }

    /**
     * Get category by ID
     * GET /api/mobile/categories/{id}
     */
    public function category($id = null)
    {
        try {
            if (!$id) {
                $id = $this->uri->segment(4);
            }
            
            if (!$id) {
                $this->_send_response(false, null, 'Category ID is required', array('id' => 'Category ID is required'));
                return;
            }
            
            $category = $this->Category_model->get_by_id($id);
            
            if (!$category) {
                $this->_send_response(false, null, 'Category not found', array('id' => 'Category not found'));
                return;
            }
            
            $cat_data = array(
                'id' => (int)$category->id,
                'category_name' => $category->category_name,
                'status' => $category->status,
                'created_at' => isset($category->created_at) ? $category->created_at : null
            );
            
            if (isset($category->image)) {
                $cat_data['image'] = !empty($category->image) ? base_url($category->image) : null;
            }
            
            $this->_send_response(true, $cat_data, 'Category retrieved successfully');
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error retrieving category', array('message' => $e->getMessage()));
        }
    }

    // ==================== CITIES API ====================

    /**
     * Get all cities
     * GET /api/mobile/cities?status=active
     */
    public function cities()
    {
        try {
            $status = $this->input->get('status') ?: 'active';
            
            $cities = $this->City_model->get_all($status);
            
            $formatted_cities = array();
            foreach ($cities as $city) {
                $city_data = array(
                    'id' => (int)$city->id,
                    'name' => $city->name,
                    'status' => $city->status,
                    'created_at' => isset($city->created_at) ? $city->created_at : null
                );
                
                $formatted_cities[] = $city_data;
            }
            
            $this->_send_response(true, array(
                'cities' => $formatted_cities,
                'total' => count($formatted_cities)
            ), 'Cities retrieved successfully');
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error retrieving cities', array('message' => $e->getMessage()));
        }
    }

    /**
     * Get city by ID
     * GET /api/mobile/cities/{id}
     */
    public function city($id = null)
    {
        try {
            if (!$id) {
                $id = $this->uri->segment(4);
            }
            
            if (!$id) {
                $this->_send_response(false, null, 'City ID is required', array('id' => 'City ID is required'));
                return;
            }
            
            $city = $this->City_model->get_by_id($id);
            
            if (!$city) {
                $this->_send_response(false, null, 'City not found', array('id' => 'City not found'));
                return;
            }
            
            $city_data = array(
                'id' => (int)$city->id,
                'name' => $city->name,
                'status' => $city->status,
                'created_at' => isset($city->created_at) ? $city->created_at : null
            );
            
            $this->_send_response(true, $city_data, 'City retrieved successfully');
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error retrieving city', array('message' => $e->getMessage()));
        }
    }

    // ==================== LOCATIONS API ====================

    /**
     * Get all locations
     * GET /api/mobile/locations?status=active&city_id=1&with_count=true
     */
    public function locations()
    {
        try {
            $status = $this->input->get('status') ?: 'active';
            $city_id = $this->input->get('city_id') ? (int)$this->input->get('city_id') : null;
            $with_count = $this->input->get('with_count') == 'true';
            
            if ($with_count) {
                $locations = $this->Location_model->get_all_with_property_count($status);
            } else {
                $locations = $this->Location_model->get_all($status, $city_id);
            }
            
            $formatted_locations = array();
            foreach ($locations as $location) {
                $loc_data = array(
                    'id' => (int)$location->id,
                    'name' => $location->name,
                    'city_id' => isset($location->city_id) ? (int)$location->city_id : null,
                    'city_name' => isset($location->city_name) ? $location->city_name : null,
                    'status' => $location->status,
                    'created_at' => isset($location->created_at) ? $location->created_at : null
                );
                
                if ($with_count && isset($location->property_count)) {
                    $loc_data['property_count'] = (int)$location->property_count;
                }
                
                if (isset($location->image)) {
                    $loc_data['image'] = !empty($location->image) ? base_url($location->image) : null;
                }
                
                $formatted_locations[] = $loc_data;
            }
            
            $this->_send_response(true, array(
                'locations' => $formatted_locations,
                'total' => count($formatted_locations)
            ), 'Locations retrieved successfully');
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error retrieving locations', array('message' => $e->getMessage()));
        }
    }

    /**
     * Get location by ID
     * GET /api/mobile/locations/{id}
     */
    public function location($id = null)
    {
        try {
            if (!$id) {
                $id = $this->uri->segment(4);
            }
            
            if (!$id) {
                $this->_send_response(false, null, 'Location ID is required', array('id' => 'Location ID is required'));
                return;
            }
            
            $location = $this->Location_model->get_by_id($id);
            
            if (!$location) {
                $this->_send_response(false, null, 'Location not found', array('id' => 'Location not found'));
                return;
            }
            
            $loc_data = array(
                'id' => (int)$location->id,
                'name' => $location->name,
                'city_id' => isset($location->city_id) ? (int)$location->city_id : null,
                'city_name' => isset($location->city_name) ? $location->city_name : null,
                'status' => $location->status,
                'created_at' => isset($location->created_at) ? $location->created_at : null
            );
            
            if (isset($location->image)) {
                $loc_data['image'] = !empty($location->image) ? base_url($location->image) : null;
            }
            
            $this->_send_response(true, $loc_data, 'Location retrieved successfully');
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error retrieving location', array('message' => $e->getMessage()));
        }
    }

    /**
     * Get locations by city
     * GET /api/mobile/locations/city/{city_id}
     */
    public function locations_by_city($city_id = null)
    {
        try {
            if (!$city_id) {
                $city_id = $this->uri->segment(5);
            }
            
            if (!$city_id) {
                $this->_send_response(false, null, 'City ID is required', array('city_id' => 'City ID is required'));
                return;
            }
            
            $locations = $this->Location_model->get_by_city($city_id, 'active');
            
            $formatted_locations = array();
            foreach ($locations as $location) {
                $loc_data = array(
                    'id' => (int)$location->id,
                    'name' => $location->name,
                    'city_id' => (int)$location->city_id,
                    'status' => $location->status
                );
                
                if (isset($location->image)) {
                    $loc_data['image'] = !empty($location->image) ? base_url($location->image) : null;
                }
                
                $formatted_locations[] = $loc_data;
            }
            
            $this->_send_response(true, array(
                'locations' => $formatted_locations,
                'total' => count($formatted_locations)
            ), 'Locations retrieved successfully');
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error retrieving locations', array('message' => $e->getMessage()));
        }
    }

    // ==================== BANNERS API ====================

    /**
     * Get active banners
     * GET /api/mobile/banners
     */
    public function banners()
    {
        try {
            $banners = $this->Banner_model->get_active();
            
            $formatted_banners = array();
            foreach ($banners as $banner) {
                $banner_data = array(
                    'id' => (int)$banner->id,
                    'title' => isset($banner->title) ? $banner->title : '',
                    'description' => isset($banner->description) ? $banner->description : '',
                    'image' => !empty($banner->image) ? base_url($banner->image) : null,
                    'link' => isset($banner->link) ? $banner->link : null,
                    'status' => $banner->status,
                    'created_at' => isset($banner->created_at) ? $banner->created_at : null
                );
                
                $formatted_banners[] = $banner_data;
            }
            
            $this->_send_response(true, array(
                'banners' => $formatted_banners,
                'total' => count($formatted_banners)
            ), 'Banners retrieved successfully');
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error retrieving banners', array('message' => $e->getMessage()));
        }
    }

    // ==================== CONTACT API ====================

    /**
     * Submit contact form
     * POST /api/mobile/contact
     * Body: name, email, phone, subject, message
     */
    public function contact()
    {
        try {
            // Get input data (handles both JSON and form data)
            $input_data = $this->_get_input();
            
            // Set validation rules
            $this->form_validation->set_rules('name', 'Name', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('message', 'Message', 'required');

            // Set data for validation
            if (!empty($input_data)) {
                $_POST = $input_data;
            }

            if ($this->form_validation->run() == FALSE) {
                $this->_send_response(false, null, 'Validation failed', $this->form_validation->error_array());
                return;
            }

            $data = array(
                'name' => $this->_get_input('name'),
                'email' => $this->_get_input('email'),
                'phone' => $this->_get_input('phone') ?: null,
                'subject' => $this->_get_input('subject') ?: null,
                'message' => $this->_get_input('message'),
                'status' => 'new'
            );

            $id = $this->Contact_model->create($data);
            
            if ($id) {
                $this->_send_response(true, array('id' => $id), 'Contact form submitted successfully');
            } else {
                $this->_send_response(false, null, 'Failed to save contact form', array('message' => 'Database error'));
            }
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error submitting contact form', array('message' => $e->getMessage()));
        }
    }

    // ==================== ENQUIRY API ====================

    /**
     * Submit property enquiry
     * POST /api/mobile/enquiry
     * Body: property_id, name, email, phone, message
     */
    public function enquiry()
    {
        try {
            // Get input data (handles both JSON and form data)
            $input_data = $this->_get_input();
            
            // Set validation rules
            $this->form_validation->set_rules('name', 'Name', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('message', 'Message', 'required');

            // Set data for validation
            if (!empty($input_data)) {
                $_POST = $input_data;
            }

            if ($this->form_validation->run() == FALSE) {
                $this->_send_response(false, null, 'Validation failed', $this->form_validation->error_array());
                return;
            }

            $property_id = $this->_get_input('property_id');
            $data = array(
                'property_id' => $property_id ? (int)$property_id : null,
                'name' => $this->_get_input('name'),
                'email' => $this->_get_input('email'),
                'phone' => $this->_get_input('phone') ?: null,
                'message' => $this->_get_input('message'),
                'status' => 'new'
            );

            $id = $this->Enquiry_model->create($data);
            
            if ($id) {
                $this->_send_response(true, array('id' => $id), 'Enquiry submitted successfully');
            } else {
                $this->_send_response(false, null, 'Failed to save enquiry', array('message' => 'Database error'));
            }
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error submitting enquiry', array('message' => $e->getMessage()));
        }
    }

    // ==================== HOME/DASHBOARD API ====================

    /**
     * Get home page data (all essential data in one call)
     * GET /api/mobile/home
     */
    public function home()
    {
        try {
            $data = array();
            
            // Get featured properties
            $featured = $this->Property_model->get_featured_properties(6);
            $data['featured_properties'] = array();
            foreach ($featured as $property) {
                $data['featured_properties'][] = $this->_format_property($property);
            }
            
            // Get latest properties
            $latest = $this->Property_model->get_latest_for_sale(6);
            $data['latest_properties'] = array();
            foreach ($latest as $property) {
                $data['latest_properties'][] = $this->_format_property($property);
            }
            
            // Get categories with property count
            $categories = $this->Category_model->get_all_with_property_count('active');
            $data['categories'] = array();
            foreach ($categories as $category) {
                $cat_data = array(
                    'id' => (int)$category->id,
                    'category_name' => $category->category_name,
                    'property_count' => isset($category->property_count) ? (int)$category->property_count : 0
                );
                if (isset($category->image)) {
                    $cat_data['image'] = !empty($category->image) ? base_url($category->image) : null;
                }
                $data['categories'][] = $cat_data;
            }
            
            // Get cities
            $cities = $this->City_model->get_all('active');
            $data['cities'] = array();
            foreach ($cities as $city) {
                $data['cities'][] = array(
                    'id' => (int)$city->id,
                    'name' => $city->name
                );
            }
            
            // Get locations with property count
            $locations = $this->Location_model->get_all_with_property_count('active');
            $data['locations'] = array();
            foreach ($locations as $location) {
                $loc_data = array(
                    'id' => (int)$location->id,
                    'name' => $location->name,
                    'property_count' => isset($location->property_count) ? (int)$location->property_count : 0
                );
                if (isset($location->image)) {
                    $loc_data['image'] = !empty($location->image) ? base_url($location->image) : null;
                }
                $data['locations'][] = $loc_data;
            }
            
            // Get active banners
            $banners = $this->Banner_model->get_active();
            $data['banners'] = array();
            foreach ($banners as $banner) {
                $data['banners'][] = array(
                    'id' => (int)$banner->id,
                    'title' => isset($banner->title) ? $banner->title : '',
                    'image' => !empty($banner->image) ? base_url($banner->image) : null,
                    'link' => isset($banner->link) ? $banner->link : null
                );
            }
            
            // Get latest blogs
            $blogs = $this->Blog_model->get_all('active');
            $data['latest_blogs'] = array();
            $blog_count = 0;
            foreach ($blogs as $blog) {
                if ($blog_count >= 3) break;
                $data['latest_blogs'][] = $this->_format_blog($blog);
                $blog_count++;
            }
            
            $this->_send_response(true, $data, 'Home data retrieved successfully');
        } catch (Exception $e) {
            $this->_send_response(false, null, 'Error retrieving home data', array('message' => $e->getMessage()));
        }
    }
}

