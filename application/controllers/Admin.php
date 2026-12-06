<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_model');
        $this->load->model('Property_model');
        $this->load->model('Banner_model');
        $this->load->model('Enquiry_model');
        $this->load->model('Contact_model');
        $this->load->model('City_model');
        $this->load->model('Location_model');
        $this->load->model('Category_model');
        $this->load->model('Blog_model');
        $this->load->library('session');
        $this->load->helper('url');
    }

    private function check_login()
    {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
        }
    }

    public function login()
    {
        if ($this->session->userdata('admin_logged_in')) {
            redirect('admin/dashboard');
        }

        if ($this->input->post()) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $admin = $this->Admin_model->login($username, $password);
            if ($admin) {
                $this->session->set_userdata(array(
                    'admin_logged_in' => true,
                    'admin_id' => $admin->id,
                    'admin_username' => $admin->username
                ));
                redirect('admin/dashboard');
            } else {
                $this->session->set_flashdata('error', 'Invalid username or password');
            }
        }

        $this->load->view('admin/login');
    }

    public function logout()
    {
        $this->session->unset_userdata('admin_logged_in');
        $this->session->unset_userdata('admin_id');
        $this->session->unset_userdata('admin_username');
        redirect('admin/login');
    }

    public function dashboard()
    {
        $this->check_login();
        
        $data['total_properties'] = $this->Property_model->count_all();
        $data['active_properties'] = $this->Property_model->count_all('active');
        $data['total_banners'] = count($this->Banner_model->get_all());
        $data['new_enquiries'] = $this->Enquiry_model->count_new();
        $data['new_contacts'] = $this->Contact_model->count_new();
        
        $this->load->view('admin/header');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('admin/footer');
    }

    // Properties Management
    public function properties()
    {
        $this->check_login();
        $data['properties'] = $this->Property_model->get_all();
        $this->load->view('admin/header');
        $this->load->view('admin/properties/list', $data);
        $this->load->view('admin/footer');
    }

    public function property_create()
    {
        $this->check_login();
        
        if ($this->input->post()) {
            // Handle price unit conversion
            $price_input = floatval($this->input->post('price'));
            $price_unit = $this->input->post('price_unit') ?: 'rupees';
            $price_in_rupees = $price_input;
            
            // Convert to rupees based on unit
            if ($price_unit == 'lakhs') {
                $price_in_rupees = $price_input * 100000;
            } elseif ($price_unit == 'crores') {
                $price_in_rupees = $price_input * 10000000;
            }
            
            $data = array(
                'category' => $this->input->post('category'),
                'location' => $this->input->post('location'),
                'city' => $this->input->post('city'),
                'price' => $price_in_rupees,
                'price_unit' => $price_unit,
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'video' => $this->input->post('video'),
                'type' => $this->input->post('type'),
                'status' => $this->input->post('status') ?: 'active',
                'is_latest' => $this->input->post('is_latest') ? 1 : 0,
                'is_featured' => $this->input->post('is_featured') ? 1 : 0
            );

            // Handle gallery upload - Multiple images
            $gallery_files = array();
            
            // Keep existing gallery images if editing
            $existing_gallery = $this->input->post('existing_gallery');
            if ($existing_gallery && is_array($existing_gallery)) {
                $gallery_files = $existing_gallery;
            }
            
            // Add new gallery images
            if (!empty($_FILES['gallery']['name'][0])) {
                $files = $_FILES['gallery'];
                $count = count($files['name']);
                
                // Ensure upload directory exists
                $upload_path = './assets/images/property/';
                if (!is_dir($upload_path)) {
                    mkdir($upload_path, 0777, true);
                }
                
                for ($i = 0; $i < $count; $i++) {
                    if ($files['error'][$i] == 0) {
                        $_FILES['file']['name'] = $files['name'][$i];
                        $_FILES['file']['type'] = $files['type'][$i];
                        $_FILES['file']['tmp_name'] = $files['tmp_name'][$i];
                        $_FILES['file']['error'] = $files['error'][$i];
                        $_FILES['file']['size'] = $files['size'][$i];
                        
                        $config['upload_path'] = $upload_path;
                        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                        $config['max_size'] = 5120; // 5MB
                        $config['encrypt_name'] = TRUE; // Prevent overwriting
                        
                        $this->load->library('upload', $config);
                        if ($this->upload->do_upload('file')) {
                            $upload_data = $this->upload->data();
                            $gallery_files[] = 'assets/images/property/' . $upload_data['file_name'];
                        }
                    }
                }
            }
            
            // Store gallery as JSON array in database
            if (!empty($gallery_files)) {
                $data['gallery'] = json_encode($gallery_files);
            } else {
                // Set empty array if no images
                $data['gallery'] = json_encode(array());
            }

            // Handle main image upload
            if (!empty($_FILES['main_image']['name'])) {
                $config['upload_path'] = './assets/images/property/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                $config['max_size'] = 5120; // 5MB
                $config['encrypt_name'] = TRUE;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('main_image')) {
                    $data['main_image'] = 'assets/images/property/' . $this->upload->data('file_name');
                }
            }

            // Handle location URL
            if ($this->input->post('location_url')) {
                $data['location_url'] = $this->input->post('location_url');
            }

            // Handle floorplan upload
            if (!empty($_FILES['floorplan']['name'])) {
                $config['upload_path'] = './assets/images/property/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size'] = 2048;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('floorplan')) {
                    $data['floorplan'] = 'assets/images/property/' . $this->upload->data('file_name');
                }
            }

            // Handle nearby places with title and distance
            $nearby_titles = $this->input->post('nearby_title');
            $nearby_distances = $this->input->post('nearby_distance');
            $nearby_places = array();
            
            if ($nearby_titles && is_array($nearby_titles) && $nearby_distances && is_array($nearby_distances)) {
                foreach ($nearby_titles as $index => $title) {
                    $title = trim($title);
                    $distance = isset($nearby_distances[$index]) ? trim($nearby_distances[$index]) : '';
                    
                    if (!empty($title) && !empty($distance)) {
                        $nearby_places[] = array(
                            'title' => $title,
                            'distance' => $distance
                        );
                    }
                }
            }
            
            if (!empty($nearby_places)) {
                $data['nearby'] = json_encode($nearby_places);
            } else {
                $data['nearby'] = json_encode(array());
            }

            $this->Property_model->create($data);
            $this->session->set_flashdata('success', 'Property created successfully');
            redirect('admin/properties');
        }

        $data['cities'] = $this->City_model->get_all('active');
        $all_locations = $this->Location_model->get_all('active');
        $data['categories'] = $this->Category_model->get_all('active');
        
        // Group locations by city for easier filtering
        $data['locations_by_city'] = array();
        foreach ($all_locations as $location) {
            if (!isset($data['locations_by_city'][$location->city_id])) {
                $data['locations_by_city'][$location->city_id] = array();
            }
            $data['locations_by_city'][$location->city_id][] = $location;
        }
        $data['all_locations'] = $all_locations;
        
        $this->load->view('admin/header');
        $this->load->view('admin/properties/create', $data);
        $this->load->view('admin/footer');
    }

    public function property_edit($id)
    {
        $this->check_login();
        $data['property'] = $this->Property_model->get_by_id($id);
        
        if (!$data['property']) {
            show_404();
        }

        if ($this->input->post()) {
            // Handle price unit conversion
            $price_input = floatval($this->input->post('price'));
            $price_unit = $this->input->post('price_unit') ?: 'rupees';
            $price_in_rupees = $price_input;
            
            // Convert to rupees based on unit
            if ($price_unit == 'lakhs') {
                $price_in_rupees = $price_input * 100000;
            } elseif ($price_unit == 'crores') {
                $price_in_rupees = $price_input * 10000000;
            }
            
            $update_data = array(
                'category' => $this->input->post('category'),
                'location' => $this->input->post('location'),
                'city' => $this->input->post('city'),
                'price' => $price_in_rupees,
                'price_unit' => $price_unit,
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'video' => $this->input->post('video'),
                'type' => $this->input->post('type'),
                'status' => $this->input->post('status') ?: 'active',
                'is_latest' => $this->input->post('is_latest') ? 1 : 0,
                'is_featured' => $this->input->post('is_featured') ? 1 : 0
            );

            // Handle gallery upload - Multiple images (Edit mode)
            $gallery_files = array();
            
            // Get old gallery from database for comparison
            $old_gallery = array();
            if ($data['property']->gallery) {
                $old_gallery = json_decode($data['property']->gallery, true) ?: array();
            }
            
            // Keep existing gallery images (only those not removed by user)
            $existing_gallery = $this->input->post('existing_gallery');
            if ($existing_gallery && is_array($existing_gallery)) {
                // Filter out empty values
                $gallery_files = array_filter($existing_gallery, function($value) {
                    return !empty($value);
                });
                // Re-index array
                $gallery_files = array_values($gallery_files);
            } else {
                // If no existing gallery posted, it means all were removed
                $gallery_files = array();
            }
            
            // Find and delete removed gallery images
            $removed_images = array_diff($old_gallery, $gallery_files);
            foreach ($removed_images as $removed_image) {
                // Delete physical file if it exists
                $file_path = './' . $removed_image;
                if (file_exists($file_path)) {
                    @unlink($file_path);
                }
            }
            
            // Add new gallery images
            if (!empty($_FILES['gallery']['name'][0])) {
                $files = $_FILES['gallery'];
                $count = count($files['name']);
                
                // Ensure upload directory exists
                $upload_path = './assets/images/property/';
                if (!is_dir($upload_path)) {
                    mkdir($upload_path, 0777, true);
                }
                
                for ($i = 0; $i < $count; $i++) {
                    if ($files['error'][$i] == 0) {
                        $_FILES['file']['name'] = $files['name'][$i];
                        $_FILES['file']['type'] = $files['type'][$i];
                        $_FILES['file']['tmp_name'] = $files['tmp_name'][$i];
                        $_FILES['file']['error'] = $files['error'][$i];
                        $_FILES['file']['size'] = $files['size'][$i];
                        
                        $config['upload_path'] = $upload_path;
                        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                        $config['max_size'] = 5120; // 5MB
                        $config['encrypt_name'] = TRUE; // Prevent overwriting
                        
                        $this->load->library('upload', $config);
                        if ($this->upload->do_upload('file')) {
                            $upload_data = $this->upload->data();
                            $gallery_files[] = 'assets/images/property/' . $upload_data['file_name'];
                        }
                    }
                }
            }
            
            // Store gallery as JSON array in database (even if empty)
            $update_data['gallery'] = json_encode($gallery_files);

            // Handle main image upload
            if (!empty($_FILES['main_image']['name'])) {
                $config['upload_path'] = './assets/images/property/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                $config['max_size'] = 5120; // 5MB
                $config['encrypt_name'] = TRUE;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('main_image')) {
                    $update_data['main_image'] = 'assets/images/property/' . $this->upload->data('file_name');
                }
            }

            // Handle location URL
            if ($this->input->post('location_url')) {
                $update_data['location_url'] = $this->input->post('location_url');
            } else {
                // If empty, set to null or empty string
                $update_data['location_url'] = '';
            }

            // Handle floorplan upload
            if (!empty($_FILES['floorplan']['name'])) {
                $config['upload_path'] = './assets/images/property/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size'] = 2048;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('floorplan')) {
                    $update_data['floorplan'] = 'assets/images/property/' . $this->upload->data('file_name');
                }
            }

            // Handle nearby places with title and distance
            $nearby_titles = $this->input->post('nearby_title');
            $nearby_distances = $this->input->post('nearby_distance');
            $nearby_places = array();
            
            if ($nearby_titles && is_array($nearby_titles) && $nearby_distances && is_array($nearby_distances)) {
                foreach ($nearby_titles as $index => $title) {
                    $title = trim($title);
                    $distance = isset($nearby_distances[$index]) ? trim($nearby_distances[$index]) : '';
                    
                    if (!empty($title) && !empty($distance)) {
                        $nearby_places[] = array(
                            'title' => $title,
                            'distance' => $distance
                        );
                    }
                }
            }
            
            if (!empty($nearby_places)) {
                $update_data['nearby'] = json_encode($nearby_places);
            } else {
                $update_data['nearby'] = json_encode(array());
            }

            $this->Property_model->update($id, $update_data);
            $this->session->set_flashdata('success', 'Property updated successfully');
            redirect('admin/properties');
        }

        $data['cities'] = $this->City_model->get_all('active');
        $all_locations = $this->Location_model->get_all('active');
        $data['categories'] = $this->Category_model->get_all('active');
        $data['all_locations'] = $all_locations;
        
        $this->load->view('admin/header');
        $this->load->view('admin/properties/edit', $data);
        $this->load->view('admin/footer');
    }

    public function property_delete($id)
    {
        $this->check_login();
        $this->Property_model->delete($id);
        $this->session->set_flashdata('success', 'Property deleted successfully');
        redirect('admin/properties');
    }

    // Banners Management
    public function banners()
    {
        $this->check_login();
        // Get only active banners for admin table
        $data['banners'] = $this->Banner_model->get_all_for_admin();
        $this->load->view('admin/header');
        $this->load->view('admin/banners/list', $data);
        $this->load->view('admin/footer');
    }

    public function banner_create()
    {
        $this->check_login();
        
        if ($this->input->post()) {
            $data = array(
                'status' => $this->input->post('status') ?: 'inactive'
            );

            if (!empty($_FILES['image']['name'])) {
                $config['upload_path'] = './assets/images/banner/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                $config['max_size'] = 5120; // 5MB
                $config['encrypt_name'] = TRUE;
                $this->load->library('upload', $config);
                
                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, true);
                }
                
                if ($this->upload->do_upload('image')) {
                    $data['image'] = 'assets/images/banner/' . $this->upload->data('file_name');
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect('admin/banner_create');
                    return;
                }
            } else {
                $this->session->set_flashdata('error', 'Banner image is required');
                redirect('admin/banner_create');
                return;
            }

            $this->Banner_model->create($data);
            $this->session->set_flashdata('success', 'Banner created successfully');
            redirect('admin/banners');
        }

        $this->load->view('admin/header');
        $this->load->view('admin/banners/create');
        $this->load->view('admin/footer');
    }

    public function banner_edit($id)
    {
        $this->check_login();
        $data['banner'] = $this->Banner_model->get_by_id($id);
        
        if (!$data['banner']) {
            show_404();
        }

        if ($this->input->post()) {
            $update_data = array(
                'title' => $this->input->post('title'),
                'link' => $this->input->post('link'),
                'status' => $this->input->post('status') ?: 'inactive'
            );

            if (!empty($_FILES['image']['name'])) {
                $config['upload_path'] = './assets/images/banner/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size'] = 2048;
                $this->load->library('upload', $config);
                
                if ($this->upload->do_upload('image')) {
                    $update_data['image'] = 'assets/images/banner/' . $this->upload->data('file_name');
                }
            }

            $this->Banner_model->update($id, $update_data);
            $this->session->set_flashdata('success', 'Banner updated successfully');
            redirect('admin/banners');
        }

        $this->load->view('admin/header');
        $this->load->view('admin/banners/edit', $data);
        $this->load->view('admin/footer');
    }

    public function banner_delete($id)
    {
        $this->check_login();
        $this->Banner_model->delete($id);
        $this->session->set_flashdata('success', 'Banner deleted successfully');
        redirect('admin/banners');
    }

    public function banner_toggle($id)
    {
        $this->check_login();
        $banner = $this->Banner_model->get_by_id($id);
        if ($banner) {
            $new_status = $banner->status == 'active' ? 'inactive' : 'active';
            $this->Banner_model->update($id, array('status' => $new_status));
            $message = $new_status == 'active' ? 'Banner activated successfully' : 'Banner deactivated and hidden from table';
            $this->session->set_flashdata('success', $message);
        }
        redirect('admin/banners');
    }

    // Enquiries Management
    public function enquiries()
    {
        $this->check_login();
        $data['enquiries'] = $this->Enquiry_model->get_all();
        $this->load->view('admin/header');
        $this->load->view('admin/enquiries/list', $data);
        $this->load->view('admin/footer');
    }

    public function enquiry_view($id)
    {
        $this->check_login();
        $data['enquiry'] = $this->Enquiry_model->get_by_id($id);
        
        if (!$data['enquiry']) {
            show_404();
        }

        // Mark as read
        if ($data['enquiry']->status == 'new') {
            $this->Enquiry_model->update($id, array('status' => 'read'));
        }

        $this->load->view('admin/header');
        $this->load->view('admin/enquiries/view', $data);
        $this->load->view('admin/footer');
    }

    public function enquiry_delete($id)
    {
        $this->check_login();
        $this->Enquiry_model->delete($id);
        $this->session->set_flashdata('success', 'Enquiry deleted successfully');
        redirect('admin/enquiries');
    }

    // Contacts Management
    public function contacts()
    {
        $this->check_login();
        $data['contacts'] = $this->Contact_model->get_all();
        $this->load->view('admin/header');
        $this->load->view('admin/contacts/list', $data);
        $this->load->view('admin/footer');
    }

    public function contact_view($id)
    {
        $this->check_login();
        $data['contact'] = $this->Contact_model->get_by_id($id);
        
        if (!$data['contact']) {
            show_404();
        }

        // Mark as read
        if ($data['contact']->status == 'new') {
            $this->Contact_model->update($id, array('status' => 'read'));
        }

        $this->load->view('admin/header');
        $this->load->view('admin/contacts/view', $data);
        $this->load->view('admin/footer');
    }

    public function contact_delete($id)
    {
        $this->check_login();
        $this->Contact_model->delete($id);
        $this->session->set_flashdata('success', 'Contact deleted successfully');
        redirect('admin/contacts');
    }

    // Cities Management
    public function cities()
    {
        $this->check_login();
        $data['cities'] = $this->City_model->get_all();
        $this->load->view('admin/header');
        $this->load->view('admin/cities/list', $data);
        $this->load->view('admin/footer');
    }

    public function city_create()
    {
        $this->check_login();
        
        if ($this->input->post()) {
            $data = array(
                'name' => $this->input->post('name'),
                'status' => $this->input->post('status') ?: 'active'
            );

            $this->City_model->create($data);
            $this->session->set_flashdata('success', 'City created successfully');
            redirect('admin/cities');
        }

        $this->load->view('admin/header');
        $this->load->view('admin/cities/create');
        $this->load->view('admin/footer');
    }

    public function city_edit($id)
    {
        $this->check_login();
        $data['city'] = $this->City_model->get_by_id($id);
        
        if (!$data['city']) {
            show_404();
        }

        if ($this->input->post()) {
            $update_data = array(
                'name' => $this->input->post('name'),
                'status' => $this->input->post('status') ?: 'active'
            );

            $this->City_model->update($id, $update_data);
            $this->session->set_flashdata('success', 'City updated successfully');
            redirect('admin/cities');
        }

        $this->load->view('admin/header');
        $this->load->view('admin/cities/edit', $data);
        $this->load->view('admin/footer');
    }

    public function city_delete($id)
    {
        $this->check_login();
        $this->City_model->delete($id);
        $this->session->set_flashdata('success', 'City deleted successfully');
        redirect('admin/cities');
    }

    // Locations Management
    public function locations()
    {
        $this->check_login();
        $data['locations'] = $this->Location_model->get_all();
        $this->load->view('admin/header');
        $this->load->view('admin/locations/list', $data);
        $this->load->view('admin/footer');
    }

    public function location_create()
    {
        $this->check_login();
        
        if ($this->input->post()) {
            // Validate required fields
            $city_id = $this->input->post('city_id');
            $name = trim($this->input->post('name'));
            
            if (empty($city_id) || empty($name)) {
                $this->session->set_flashdata('error', 'City and Location Name are required fields.');
                redirect('admin/location_create');
                return;
            }

            $data = array(
                'city_id' => $city_id,
                'name' => $name,
                'status' => $this->input->post('status') ?: 'active'
            );

            // Handle image upload
            if (!empty($_FILES['image']['name'])) {
                $config['upload_path'] = './assets/images/location/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                $config['max_size'] = 2048; // 2MB
                $config['encrypt_name'] = TRUE;
                
                // Create directory if it doesn't exist
                if (!is_dir($config['upload_path'])) {
                    if (!mkdir($config['upload_path'], 0777, true)) {
                        $this->session->set_flashdata('error', 'Failed to create upload directory.');
                        redirect('admin/location_create');
                        return;
                    }
                }
                
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('image')) {
                    $data['image'] = 'assets/images/location/' . $this->upload->data('file_name');
                } else {
                    $error_msg = $this->upload->display_errors('', '');
                    $this->session->set_flashdata('error', 'Image upload failed: ' . $error_msg);
                    redirect('admin/location_create');
                    return;
                }
            }

            // Insert into database
            $insert_id = $this->Location_model->create($data);
            if ($insert_id) {
                $this->session->set_flashdata('success', 'Location created successfully');
                redirect('admin/locations');
            } else {
                $this->session->set_flashdata('error', 'Failed to create location. Please try again.');
                redirect('admin/location_create');
            }
            return;
        }

        $data['cities'] = $this->City_model->get_all('active');
        $this->load->view('admin/header');
        $this->load->view('admin/locations/create', $data);
        $this->load->view('admin/footer');
    }

    public function location_edit($id)
    {
        $this->check_login();
        $data['location'] = $this->Location_model->get_by_id($id);
        
        if (!$data['location']) {
            show_404();
            return;
        }

        if ($this->input->post()) {
            // Validate required fields
            $city_id = $this->input->post('city_id');
            $name = trim($this->input->post('name'));
            
            if (empty($city_id) || empty($name)) {
                $this->session->set_flashdata('error', 'City and Location Name are required fields.');
                redirect('admin/location_edit/' . $id);
                return;
            }

            $update_data = array(
                'city_id' => $city_id,
                'name' => $name,
                'status' => $this->input->post('status') ?: 'active'
            );

            // Handle image upload
            if (!empty($_FILES['image']['name'])) {
                $config['upload_path'] = './assets/images/location/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                $config['max_size'] = 2048; // 2MB
                $config['encrypt_name'] = TRUE;
                
                // Create directory if it doesn't exist
                if (!is_dir($config['upload_path'])) {
                    if (!mkdir($config['upload_path'], 0777, true)) {
                        $this->session->set_flashdata('error', 'Failed to create upload directory.');
                        redirect('admin/location_edit/' . $id);
                        return;
                    }
                }
                
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('image')) {
                    // Delete old image if exists
                    if (!empty($data['location']->image) && file_exists('./' . $data['location']->image)) {
                        @unlink('./' . $data['location']->image);
                    }
                    $update_data['image'] = 'assets/images/location/' . $this->upload->data('file_name');
                } else {
                    $error_msg = $this->upload->display_errors('', '');
                    $this->session->set_flashdata('error', 'Image upload failed: ' . $error_msg);
                    redirect('admin/location_edit/' . $id);
                    return;
                }
            } else {
                // Keep existing image if no new image uploaded
                if (!empty($this->input->post('existing_image'))) {
                    $update_data['image'] = $this->input->post('existing_image');
                }
            }

            // Update database
            $result = $this->Location_model->update($id, $update_data);
            if ($result) {
                $this->session->set_flashdata('success', 'Location updated successfully');
                redirect('admin/locations');
            } else {
                $this->session->set_flashdata('error', 'Failed to update location. Please try again.');
                redirect('admin/location_edit/' . $id);
            }
            return;
        }

        $data['cities'] = $this->City_model->get_all('active');
        $this->load->view('admin/header');
        $this->load->view('admin/locations/edit', $data);
        $this->load->view('admin/footer');
    }

    public function location_delete($id)
    {
        $this->check_login();
        $this->Location_model->delete($id);
        $this->session->set_flashdata('success', 'Location deleted successfully');
        redirect('admin/locations');
    }

    // Categories Management
    public function categories()
    {
        $this->check_login();
        $data['categories'] = $this->Category_model->get_all();
        $this->load->view('admin/header');
        $this->load->view('admin/categories/list', $data);
        $this->load->view('admin/footer');
    }

    public function category_create()
    {
        $this->check_login();
        
        if ($this->input->post()) {
            $name = trim($this->input->post('category_name'));
            
            if (empty($name)) {
                $this->session->set_flashdata('error', 'Category Name is required.');
                redirect('admin/category_create');
                return;
            }

            $data = array(
                'category_name' => $name,
                'status' => $this->input->post('status') ?: 'active'
            );

            $insert_id = $this->Category_model->create($data);
            if ($insert_id) {
                $this->session->set_flashdata('success', 'Category created successfully');
                redirect('admin/categories');
            } else {
                $this->session->set_flashdata('error', 'Failed to create category. Please try again.');
                redirect('admin/category_create');
            }
            return;
        }

        $this->load->view('admin/header');
        $this->load->view('admin/categories/create');
        $this->load->view('admin/footer');
    }

    public function category_edit($id)
    {
        $this->check_login();
        $data['category'] = $this->Category_model->get_by_id($id);
        
        if (!$data['category']) {
            show_404();
            return;
        }

        if ($this->input->post()) {
            $name = trim($this->input->post('category_name'));
            
            if (empty($name)) {
                $this->session->set_flashdata('error', 'Category Name is required.');
                redirect('admin/category_edit/' . $id);
                return;
            }

            $update_data = array(
                'category_name' => $name,
                'status' => $this->input->post('status') ?: 'active'
            );

            $result = $this->Category_model->update($id, $update_data);
            if ($result) {
                $this->session->set_flashdata('success', 'Category updated successfully');
                redirect('admin/categories');
            } else {
                $this->session->set_flashdata('error', 'Failed to update category. Please try again.');
                redirect('admin/category_edit/' . $id);
            }
            return;
        }

        $this->load->view('admin/header');
        $this->load->view('admin/categories/edit', $data);
        $this->load->view('admin/footer');
    }

    public function category_delete($id)
    {
        $this->check_login();
        $this->Category_model->delete($id);
        $this->session->set_flashdata('success', 'Category deleted successfully');
        redirect('admin/categories');
    }

    // Blog Management
    public function blogs()
    {
        $this->check_login();
        $data['blogs'] = $this->Blog_model->get_all();
        $this->load->view('admin/header');
        $this->load->view('admin/blogs/list', $data);
        $this->load->view('admin/footer');
    }

    public function blog_create()
    {
        $this->check_login();
        
        if ($this->input->post()) {
            $data = array(
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'short_notes' => $this->input->post('short_notes'),
                'author' => $this->input->post('author'),
                'date' => $this->input->post('date') ?: date('Y-m-d'),
                'status' => $this->input->post('status') ?: 'active'
            );

            // Handle gallery upload - Multiple images
            $gallery_files = array();
            if (!empty($_FILES['gallery']['name'][0])) {
                $files = $_FILES['gallery'];
                $count = count($files['name']);
                
                // Ensure upload directory exists
                $upload_path = './assets/images/blog/';
                if (!is_dir($upload_path)) {
                    mkdir($upload_path, 0777, true);
                }
                
                for ($i = 0; $i < $count; $i++) {
                    if ($files['error'][$i] == 0) {
                        $_FILES['file']['name'] = $files['name'][$i];
                        $_FILES['file']['type'] = $files['type'][$i];
                        $_FILES['file']['tmp_name'] = $files['tmp_name'][$i];
                        $_FILES['file']['error'] = $files['error'][$i];
                        $_FILES['file']['size'] = $files['size'][$i];
                        
                        $config['upload_path'] = $upload_path;
                        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                        $config['max_size'] = 5120; // 5MB
                        $config['encrypt_name'] = TRUE;
                        
                        $this->load->library('upload', $config);
                        if ($this->upload->do_upload('file')) {
                            $upload_data = $this->upload->data();
                            $gallery_files[] = 'assets/images/blog/' . $upload_data['file_name'];
                        }
                    }
                }
            }
            
            if (!empty($gallery_files)) {
                $data['gallery'] = json_encode($gallery_files);
            } else {
                $data['gallery'] = json_encode(array());
            }

            $this->Blog_model->create($data);
            $this->session->set_flashdata('success', 'Blog created successfully');
            redirect('admin/blogs');
        }

        $this->load->view('admin/header');
        $this->load->view('admin/blogs/create');
        $this->load->view('admin/footer');
    }

    public function blog_edit($id)
    {
        $this->check_login();
        $data['blog'] = $this->Blog_model->get_by_id($id);
        
        if (!$data['blog']) {
            show_404();
        }

        if ($this->input->post()) {
            $update_data = array(
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'short_notes' => $this->input->post('short_notes'),
                'author' => $this->input->post('author'),
                'date' => $this->input->post('date') ?: date('Y-m-d'),
                'status' => $this->input->post('status') ?: 'active'
            );

            // Handle gallery upload - Multiple images (Edit mode)
            $gallery_files = array();
            
            // Keep existing gallery images
            $existing_gallery = $this->input->post('existing_gallery');
            if ($existing_gallery && is_array($existing_gallery)) {
                $gallery_files = $existing_gallery;
            } else {
                // If no existing gallery posted, keep current gallery
                if ($data['blog']->gallery) {
                    $gallery_files = json_decode($data['blog']->gallery, true) ?: array();
                }
            }
            
            // Add new gallery images
            if (!empty($_FILES['gallery']['name'][0])) {
                $files = $_FILES['gallery'];
                $count = count($files['name']);
                
                // Ensure upload directory exists
                $upload_path = './assets/images/blog/';
                if (!is_dir($upload_path)) {
                    mkdir($upload_path, 0777, true);
                }
                
                for ($i = 0; $i < $count; $i++) {
                    if ($files['error'][$i] == 0) {
                        $_FILES['file']['name'] = $files['name'][$i];
                        $_FILES['file']['type'] = $files['type'][$i];
                        $_FILES['file']['tmp_name'] = $files['tmp_name'][$i];
                        $_FILES['file']['error'] = $files['error'][$i];
                        $_FILES['file']['size'] = $files['size'][$i];
                        
                        $config['upload_path'] = $upload_path;
                        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                        $config['max_size'] = 5120; // 5MB
                        $config['encrypt_name'] = TRUE;
                        
                        $this->load->library('upload', $config);
                        if ($this->upload->do_upload('file')) {
                            $upload_data = $this->upload->data();
                            $gallery_files[] = 'assets/images/blog/' . $upload_data['file_name'];
                        }
                    }
                }
            }
            
            // Store gallery as JSON array in database
            if (!empty($gallery_files)) {
                $update_data['gallery'] = json_encode($gallery_files);
            }

            $this->Blog_model->update($id, $update_data);
            $this->session->set_flashdata('success', 'Blog updated successfully');
            redirect('admin/blogs');
        }

        $this->load->view('admin/header');
        $this->load->view('admin/blogs/edit', $data);
        $this->load->view('admin/footer');
    }

    public function blog_delete($id)
    {
        $this->check_login();
        $this->Blog_model->delete($id);
        $this->session->set_flashdata('success', 'Blog deleted successfully');
        redirect('admin/blogs');
    }
}

