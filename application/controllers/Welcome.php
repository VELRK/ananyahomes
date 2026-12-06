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
		
		$data['title'] = 'Ananya Homes | Plots and Villas in Coimbatore';
		$data['meta_description'] = 'Discover premium plots, villas, and investment properties in prime Coimbatore locations with Ananya Homes. Verified projects and expert guidance.';
		$data['canonical_path'] = '';
		$data['og_type'] = 'website';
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
		$data['title'] = 'About Ananya Homes | Real Estate in Coimbatore';
		$data['meta_description'] = 'Ananya Homes is a Coimbatore real estate company offering residential properties in prime locations, built around quality, trust, and lasting value.';
		$data['canonical_path'] = 'about';
		$data['og_type'] = 'website';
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
		
		$data['title'] = 'Property Listings | Ananya Homes';
		$data['meta_description'] = 'Browse Ananya Homes property listings, including plots and villas across Coimbatore and nearby locations.';
		$data['canonical_path'] = 'listing';
		$data['og_type'] = 'website';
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
		$data['title'] = 'Blog | Ananya Homes';
		$data['meta_description'] = 'Read the Ananya Homes blog for updates on residential plots, villas, and buying property in Coimbatore.';
		$data['canonical_path'] = 'blog';
		$data['og_type'] = 'website';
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
		
		$data['title'] = $this->seo_title($blog->name);
		$data['meta_description'] = $this->seo_description(
			!empty($blog->short_notes) ? $blog->short_notes : (isset($blog->description) ? $blog->description : ''),
			$blog->name . ' on the Ananya Homes blog.'
		);
		$data['canonical_path'] = 'blog/' . $blog->id;
		$data['og_type'] = 'article';
		$data['og_image'] = $this->blog_share_image($blog);
		$data['blog'] = $blog;
		$data['recent_blogs'] = $recent_blogs;
		
		$this->load->view('layouts/header', $data);
		$this->load->view('blog_detail', $data);
		$this->load->view('layouts/footer');
	}

	public function contact()
	{
		$data['title'] = 'Contact Ananya Homes | Coimbatore';
		$data['meta_description'] = 'Contact Ananya Homes at Dheeran Arcade, Sathy Road, Ganesapuram, Coimbatore 641107, or email ananyahomes112@gmail.com.';
		$data['canonical_path'] = 'contact';
		$data['og_type'] = 'website';
		$this->load->view('layouts/header', $data);
		$this->load->view('contact');
		$this->load->view('layouts/footer');
	}

	public function terms_conditions()
	{
		$data['title'] = 'Terms & Conditions | Ananya Homes';
		$data['meta_description'] = 'Terms and conditions for using the Ananya Homes website, including acceptable use and the limits of the information published here.';
		$data['canonical_path'] = 'terms-conditions';
		$data['og_type'] = 'website';
		$this->load->view('layouts/header', $data);
		$this->load->view('terms_conditions');
		$this->load->view('layouts/footer');
	}

	public function privacy_policy()
	{
		$data['title'] = 'Privacy Policy | Ananya Homes';
		$data['meta_description'] = 'How Ananya Homes collects, uses, and protects personal information shared through the website, including contact and enquiry forms.';
		$data['canonical_path'] = 'privacy-policy';
		$data['og_type'] = 'website';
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
		
		$place = trim((isset($property->location) ? $property->location : '') . ', ' . (isset($property->city) ? $property->city : ''), " \t,");
		$data['title'] = $this->seo_title($property->name);
		$data['meta_description'] = $this->seo_description(
			isset($property->description) ? $property->description : '',
			$property->name . ($place !== '' ? ' in ' . $place : '') . '. Ananya Homes property listing.'
		);
		$data['canonical_path'] = 'property/' . $property->id;
		$data['og_type'] = 'website';
		$data['og_image'] = !empty($property->main_image) ? $this->absolute_site_url($property->main_image) : 'https://ananyahomes.com/assets/images/logo/1.png';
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

	private function seo_title($name)
	{
		$name = trim(preg_replace('/\s+/', ' ', strip_tags((string) $name)));
		$full = $name . ' | Ananya Homes';
		if (strlen($full) <= 70) {
			return $full;
		}
		return rtrim(substr($name, 0, 52)) . '... | Ananya Homes';
	}

	private function seo_description($text, $fallback)
	{
		$plain = trim(preg_replace('/\s+/', ' ', strip_tags((string) $text)));
		if ($plain === '') {
			$plain = $fallback;
		}
		if (strlen($plain) <= 160) {
			return $plain;
		}
		$cut = substr($plain, 0, 157);
		$space = strrpos($cut, ' ');
		if ($space !== false && $space > 80) {
			$cut = substr($cut, 0, $space);
		}
		return rtrim($cut, " \t,.;:-") . '...';
	}

	private function absolute_site_url($path)
	{
		$path = (string) $path;
		if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
			return $path;
		}
		return 'https://ananyahomes.com/' . ltrim($path, '/');
	}

	private function blog_share_image($blog)
	{
		if (!empty($blog->gallery)) {
			$gallery = json_decode($blog->gallery, true);
			if (is_array($gallery) && !empty($gallery[0])) {
				return $this->absolute_site_url($gallery[0]);
			}
		}
		return 'https://ananyahomes.com/assets/images/logo/1.png';
	}
}
