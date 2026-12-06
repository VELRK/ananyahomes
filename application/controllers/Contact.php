<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contact extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Contact_model');
        $this->load->library('form_validation');
    }

    public function save()
    {
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('message', 'Message', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'success' => false,
                    'errors' => $this->form_validation->error_array()
                )));
            return;
        }

        $data = array(
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'phone' => $this->input->post('phone'),
            'subject' => $this->input->post('subject'),
            'message' => $this->input->post('message'),
            'status' => 'new'
        );

        $id = $this->Contact_model->create($data);
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array('success' => true, 'id' => $id)));
    }
}

