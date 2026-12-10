<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Property_search extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Property_model');
    }

    public function filter()
    {
        $filters = array();
        
        if ($this->input->post('category')) {
            $filters['category'] = $this->input->post('category');
        }
        if ($this->input->post('city')) {
            $filters['city'] = $this->input->post('city');
        }
        if ($this->input->post('location')) {
            $filters['location'] = $this->input->post('location');
        }
        if ($this->input->post('min_price')) {
            $filters['min_price'] = $this->input->post('min_price');
        }
        if ($this->input->post('max_price')) {
            $filters['max_price'] = $this->input->post('max_price');
        }
        if ($this->input->post('is_featured')) {
            $filters['is_featured'] = $this->input->post('is_featured');
        }
        if ($this->input->post('is_latest')) {
            $filters['is_latest'] = $this->input->post('is_latest');
        }
        if ($this->input->post('type')) {
            $filters['type'] = $this->input->post('type');
        }
        if ($this->input->post('sort_by')) {
            $filters['sort_by'] = $this->input->post('sort_by');
        }
        
        $properties = $this->Property_model->search($filters);
        
        // Convert objects to arrays for JSON encoding
        $properties_array = array();
        foreach ($properties as $property) {
            $properties_array[] = array(
                'id' => $property->id,
                'slug' => $this->Property_model->public_slug($property),
                'name' => $property->name,
                'category' => $property->category,
                'location' => place_label($property->location),
                'city' => $property->city,
                'price' => $property->price,
                'description' => $property->description,
                'main_image' => $property->main_image,
                'gallery' => $property->gallery,
                'image_sizes' => $this->image_sizes_for($property),
                'type' => $property->type,
                'is_featured' => isset($property->is_featured) ? $property->is_featured : 0,
                'is_latest' => isset($property->is_latest) ? $property->is_latest : 0,
                'created_at' => $property->created_at
            );
        }
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array('success' => true, 'properties' => $properties_array)));
    }

    private function image_sizes_for($property)
    {
        $paths = array();
        if (!empty($property->main_image)) {
            $paths[] = $property->main_image;
        }
        if (!empty($property->gallery)) {
            $gallery = json_decode($property->gallery, true);
            if (is_array($gallery)) {
                foreach ($gallery as $img) {
                    if (is_string($img) && $img !== '') {
                        $paths[] = $img;
                    }
                }
            }
        }

        $sizes = array();
        foreach ($paths as $path) {
            $size = image_intrinsic_size($path);
            if ($size === null) {
                continue;
            }
            $sizes[$path] = array('w' => $size[0], 'h' => $size[1]);
        }

        return $sizes;
    }
}

