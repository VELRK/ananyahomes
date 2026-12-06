<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{
		$this->load->model('Banner_model');
		$this->load->model('Property_model');
		$this->load->model('Location_model');
		
		$data['title'] = 'ANANYA PROPERTIES - Real Estate Home';
		$data['banners'] = $this->Banner_model->get_active();
		$data['cities_with_counts'] = $this->Property_model->get_cities_with_property_count(6);
		$data['locations_with_counts'] = $this->Location_model->get_locations_with_property_count(6);
		$data['latest_for_sale_properties'] = $this->Property_model->get_latest_for_sale(3);
		
		// Get one featured property (newest first)
		$featured_properties = $this->Property_model->get_featured_properties(1);
		$data['featured_property'] = !empty($featured_properties) ? $featured_properties[0] : null;
		
		$this->load->view('layouts/header', $data);
		$this->load->view('home', $data);
		$this->load->view('layouts/footer');
	}

	public function about()
	{
		$this->load->model('Blog_model');
		$data['title'] = 'About Us - ANANYA PROPERTIES Real Estate';
		// Get latest 3 blogs
		$all_blogs = $this->Blog_model->get_all('active');
		$data['latest_blogs'] = array_slice($all_blogs, 0, 3);
		$this->load->view('layouts/header', $data);
		$this->load->view('about', $data);
		$this->load->view('layouts/footer');
	}

	public function listing()
	{
		$this->load->model('Property_model');
		$this->load->model('City_model');
		$this->load->model('Location_model');
		
		$data['title'] = 'Property Listing - ANANYA PROPERTIES Real Estate';
		$data['categories'] = $this->Property_model->get_categories();
		$data['cities'] = $this->City_model->get_all('active');
		$data['locations'] = $this->Location_model->get_all('active');
		$data['properties'] = $this->Property_model->get_all('active');
		
		$this->load->view('layouts/header', $data);
		$this->load->view('listing', $data);
		$this->load->view('layouts/footer');
	}

	public function blog()
	{
		$this->load->model('Blog_model');
		$data['title'] = 'Blog - ANANYA PROPERTIES Real Estate';
		$data['blogs'] = $this->Blog_model->get_all('active');
		$this->load->view('layouts/header', $data);
		$this->load->view('blog', $data);
		$this->load->view('layouts/footer');
	}

	public function blog_detail($id)
	{
		$this->load->model('Blog_model');
		
		$blog = $this->Blog_model->get_by_id($id);
		
		if (!$blog || $blog->status != 'active') {
			show_404();
			return;
		}
		
		// Get recent blogs for sidebar (excluding current blog)
		$all_blogs = $this->Blog_model->get_all('active');
		$recent_blogs = array();
		foreach ($all_blogs as $b) {
			if ($b->id != $id) {
				$recent_blogs[] = $b;
				if (count($recent_blogs) >= 3) {
					break;
				}
			}
		}
		
		$data['title'] = $blog->name . ' - Blog Details';
		$data['blog'] = $blog;
		$data['recent_blogs'] = $recent_blogs;
		
		$this->load->view('layouts/header', $data);
		$this->load->view('blog_detail', $data);
		$this->load->view('layouts/footer');
	}

	public function contact()
	{
		$data['title'] = 'Contact Us - ANANYA PROPERTIES Real Estate';
		$this->load->view('layouts/header', $data);
		$this->load->view('contact');
		$this->load->view('layouts/footer');
	}

	public function terms_conditions()
	{
		$data['title'] = 'Terms & Conditions - Ananya Homes';
		$this->load->view('layouts/header', $data);
		$this->load->view('terms_conditions');
		$this->load->view('layouts/footer');
	}

	public function privacy_policy()
	{
		$data['title'] = 'Privacy Policy - Ananya Homes';
		$this->load->view('layouts/header', $data);
		$this->load->view('privacy_policy');
		$this->load->view('layouts/footer');
	}

	public function property_detail($id)
	{
		$this->load->model('Property_model');
		
		$property = $this->Property_model->get_by_id($id);
		
		if (!$property) {
			show_404();
			return;
		}
		
		$data['title'] = $property->name . ' - Property Details';
		$data['property'] = $property;
		
		// Parse gallery images
		$data['gallery_images'] = array();
		if ($property->gallery) {
			$gallery_array = json_decode($property->gallery, true);
			$data['gallery_images'] = is_array($gallery_array) ? $gallery_array : array();
		}
		
		// Parse nearby places
		$data['nearby_places'] = array();
		if ($property->nearby) {
			$nearby_array = json_decode($property->nearby, true);
			$data['nearby_places'] = is_array($nearby_array) ? $nearby_array : array();
		}
		
		$this->load->view('layouts/header', $data);
		$this->load->view('property_detail', $data);
		$this->load->view('layouts/footer');
	}
}
