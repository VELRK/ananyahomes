<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Property extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Property_model');
    }

    public function store()
    {
        if ($this->input->post()) {
            $data = array(
                'category' => $this->input->post('category'),
                'location' => $this->input->post('location'),
                'city' => $this->input->post('city'),
                'price' => $this->input->post('price'),
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'video' => $this->input->post('video'),
                'type' => $this->input->post('type'),
                'status' => 'active'
            );

            // Handle gallery upload
            if (!empty($_FILES['gallery']['name'][0])) {
                $gallery_files = array();
                $files = $_FILES['gallery'];
                $count = count($files['name']);
                
                for ($i = 0; $i < $count; $i++) {
                    if ($files['error'][$i] == 0) {
                        $_FILES['file']['name'] = $files['name'][$i];
                        $_FILES['file']['type'] = $files['type'][$i];
                        $_FILES['file']['tmp_name'] = $files['tmp_name'][$i];
                        $_FILES['file']['error'] = $files['error'][$i];
                        $_FILES['file']['size'] = $files['size'][$i];
                        
                        $config['upload_path'] = './assets/images/property/';
                        $config['allowed_types'] = 'gif|jpg|png|jpeg';
                        $config['max_size'] = 2048;
                        
                        $this->load->library('upload', $config);
                        if ($this->upload->do_upload('file')) {
                            $gallery_files[] = 'assets/images/property/' . $this->upload->data('file_name');
                        }
                    }
                }
                $data['gallery'] = json_encode($gallery_files);
            }

            // Handle location image upload
            if (!empty($_FILES['locationimg']['name'])) {
                $config['upload_path'] = './assets/images/property/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size'] = 2048;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('locationimg')) {
                    $data['locationimg'] = 'assets/images/property/' . $this->upload->data('file_name');
                }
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

            // Handle nearby places
            if ($this->input->post('nearby')) {
                $nearby = explode(',', $this->input->post('nearby'));
                $data['nearby'] = json_encode(array_map('trim', $nearby));
            }

            $id = $this->Property_model->create($data);
            
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('success' => true, 'id' => $id)));
        }
    }
}

