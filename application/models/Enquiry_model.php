<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Enquiry_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all($status = null)
    {
        if ($status) {
            $this->db->where('enquiries.status', $status);
        }
        $this->db->select('enquiries.*, properties.name as property_name');
        $this->db->from('enquiries');
        $this->db->join('properties', 'properties.id = enquiries.property_id', 'left');
        $this->db->order_by('enquiries.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        $this->db->select('enquiries.*, properties.name as property_name');
        $this->db->from('enquiries');
        $this->db->join('properties', 'properties.id = enquiries.property_id', 'left');
        $this->db->where('enquiries.id', $id);
        return $this->db->get()->row();
    }

    public function create($data)
    {
        $this->db->insert('enquiries', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('enquiries', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('enquiries');
    }

    public function count_new()
    {
        return $this->db->where('status', 'new')->count_all_results('enquiries');
    }
}

