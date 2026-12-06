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
		
		$data['title'] = 'Real Estate in Coimbatore | Ananya Homes';
		$data['meta_description'] = 'Ananya Homes offers real estate in Coimbatore: plots for sale, villas, and investment properties, with verified projects and expert guidance.';
		$data['canonical_path'] = '';
		$data['og_type'] = 'website';
		$data['breadcrumbs'] = $this->breadcrumb_trail(array());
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
		$data['breadcrumbs'] = $this->breadcrumb_trail(array(
			array('name' => 'About Us', 'url' => 'https://ananyahomes.com/about'),
		));
		// Get latest 3 blogs
		$all_blogs = $this->Blog_model->get_published('active');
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
		
		$data['title'] = 'Plots for Sale in Coimbatore | DTCP Approved Plots & Villas';
		$data['meta_description'] = 'Plots for sale in Coimbatore, land for sale in Coimbatore, and villa plots in Coimbatore from Ananya Homes.';
		$data['canonical_path'] = 'listing';
		$data['og_type'] = 'website';
		$data['breadcrumbs'] = $this->breadcrumb_trail(array(
			array('name' => 'Plots for Sale in Coimbatore', 'url' => 'https://ananyahomes.com/listing'),
		));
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
		$data['title'] = 'Coimbatore Real Estate Guides | Ananya Homes';
		$data['meta_description'] = 'Read the Ananya Homes blog for updates on residential plots, villas, and buying property in Coimbatore.';
		$data['canonical_path'] = 'blog';
		$data['og_type'] = 'website';
		$data['breadcrumbs'] = $this->breadcrumb_trail(array(
			array('name' => 'Blog', 'url' => 'https://ananyahomes.com/blog'),
		));
		$data['blogs'] = $this->Blog_model->get_published('active');
		$this->load->view('layouts/header', $data);
		$this->load->view('blog', $data);
		$this->load->view('layouts/footer');
	}

	public function blog_detail($id)
	{
		$this->load->model('Blog_model');
		$blog = $this->Blog_model->get_public_by_id($id);
		if (!$blog || (isset($blog->status) && $blog->status != 'active')) {
			show_404();
			return;
		}
		$this->render_blog($blog);
	}

	public function blog_slug($slug)
	{
		$this->load->model('Blog_model');
		if (!preg_match('/^[a-z0-9-]{3,80}$/', (string) $slug)) {
			show_404();
			return;
		}
		$blog = $this->Blog_model->get_by_slug($slug);
		if (!$blog || (isset($blog->status) && $blog->status != 'active')) {
			show_404();
			return;
		}
		$this->render_blog($blog);
	}

	private function render_blog($blog)
	{
		$all_blogs = $this->Blog_model->get_published('active');
		$recent_blogs = array();
		foreach ($all_blogs as $b) {
			if ((string) $b->id === (string) $blog->id) {
				continue;
			}
			$recent_blogs[] = $b;
			if (count($recent_blogs) >= 3) {
				break;
			}
		}

		if (!empty($blog->meta_title)) {
			$data['title'] = $blog->meta_title;
		} else {
			$data['title'] = $this->seo_title($blog->name);
		}
		if (!empty($blog->meta_description)) {
			$data['meta_description'] = $blog->meta_description;
		} else {
			$data['meta_description'] = $this->seo_description(
				!empty($blog->short_notes) ? $blog->short_notes : (isset($blog->description) ? $blog->description : ''),
				$blog->name . ' on the Ananya Homes blog.'
			);
		}
		$data['canonical_path'] = 'blog/' . $blog->id;
		$data['og_type'] = 'article';
		$data['breadcrumbs'] = $this->breadcrumb_trail(array(
			array('name' => 'Blog', 'url' => 'https://ananyahomes.com/blog'),
			array('name' => $blog->name, 'url' => 'https://ananyahomes.com/blog/' . $blog->id),
		));
		$data['og_image'] = $this->blog_share_image($blog);
		$data['html_lang'] = (!empty($blog->lang) && $blog->lang === 'ta') ? 'ta' : 'en';
		$data['og_locale'] = !empty($blog->og_locale) ? $blog->og_locale : 'en_IN';
		$data['extra_jsonld'] = $this->blog_posting_jsonld($blog);
		$data['blog'] = $blog;
		$data['recent_blogs'] = $recent_blogs;

		$this->load->view('layouts/header', $data);
		$this->load->view('blog_detail', $data);
		$this->load->view('layouts/footer');
	}

	private function blog_posting_jsonld($blog)
	{
		$url = 'https://ananyahomes.com/blog/' . $blog->id;
		$published = !empty($blog->date) ? date('Y-m-d', strtotime($blog->date)) : date('Y-m-d');
		$modified = !empty($blog->date_modified) ? date('Y-m-d', strtotime($blog->date_modified)) : $published;
		if (!empty($blog->meta_description)) {
			$description = $blog->meta_description;
		} elseif (!empty($blog->short_notes)) {
			$description = $this->seo_description($blog->short_notes, $blog->name);
		} else {
			$description = $blog->name;
		}
		return array(
			'@context' => 'https://schema.org',
			'@type' => 'BlogPosting',
			'headline' => $blog->name,
			'description' => $description,
			'image' => $this->blog_share_image($blog),
			'datePublished' => $published,
			'dateModified' => $modified,
			'inLanguage' => (!empty($blog->lang) && $blog->lang === 'ta') ? 'ta' : 'en',
			'author' => array(
				'@type' => 'Organization',
				'name' => 'Ananya Homes',
				'url' => 'https://ananyahomes.com/',
			),
			'publisher' => array(
				'@type' => 'Organization',
				'name' => 'Ananya Homes',
				'url' => 'https://ananyahomes.com/',
				'logo' => array(
					'@type' => 'ImageObject',
					'url' => 'https://ananyahomes.com/assets/images/logo/1.png',
				),
			),
			'mainEntityOfPage' => array(
				'@type' => 'WebPage',
				'@id' => $url,
			),
		);
	}

	public function contact()
	{
		$data['title'] = 'Contact Ananya Homes | Coimbatore';
		$data['meta_description'] = 'Contact Ananya Homes at Dheeran Arcade, Sathy Road, Ganesapuram, Coimbatore 641107, or email ananyahomes112@gmail.com.';
		$data['canonical_path'] = 'contact';
		$data['og_type'] = 'website';
		$data['breadcrumbs'] = $this->breadcrumb_trail(array(
			array('name' => 'Contact us', 'url' => 'https://ananyahomes.com/contact'),
		));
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
		$data['breadcrumbs'] = $this->breadcrumb_trail(array(
			array('name' => 'Terms & Conditions', 'url' => 'https://ananyahomes.com/terms-conditions'),
		));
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
		$data['breadcrumbs'] = $this->breadcrumb_trail(array(
			array('name' => 'Privacy Policy', 'url' => 'https://ananyahomes.com/privacy-policy'),
		));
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
		
		$property_seo = $this->property_search_text($property);
		$data['title'] = $property_seo['title'];
		$data['meta_description'] = $this->seo_description(
			$property_seo['lead'] . ' ' . (isset($property->description) ? $property->description : ''),
			$property_seo['lead']
		);
		$data['canonical_path'] = 'property/' . $property->id;
		$data['og_type'] = 'website';
		$data['breadcrumbs'] = $this->breadcrumb_trail(array(
			array('name' => 'Property Listing', 'url' => 'https://ananyahomes.com/listing'),
			array('name' => $property->name, 'url' => 'https://ananyahomes.com/property/' . $property->id),
		));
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

	private function breadcrumb_trail($items)
	{
		$crumbs = array(array('name' => 'Home', 'url' => 'https://ananyahomes.com/'));
		foreach ($items as $item) {
			$crumbs[] = $item;
		}
		return $crumbs;
	}

	private function property_search_text($property)
	{
		$name = trim(preg_replace('/\s+/', ' ', strip_tags((string) $property->name)));
		$locality = trim((string) (isset($property->location) ? $property->location : ''));
		$type = strtolower(trim((string) (isset($property->type) ? $property->type : '')));
		$haystack = strtolower($name . ' ' . $type . ' ' . (isset($property->category) ? $property->category : '') . ' ' . (isset($property->description) ? strip_tags($property->description) : ''));
		$is_villa = strpos($type, 'villa') !== false || strpos($haystack, 'villa') !== false;
		$kind = $is_villa ? 'Villas' : 'Plots';
		$tail = (strpos($haystack, 'dtcp') !== false ? 'DTCP ' : '') . $kind . ' in Coimbatore';
		$title = $name;
		if ($locality !== '') {
			$title .= ' in ' . $locality;
		}
		$title .= ' | ' . $tail;
		if (strlen($title) > 70) {
			$short = $locality !== '' ? $locality : $name;
			$title = $short . ' | ' . $tail;
		}
		$lead = $name . ($locality !== '' ? ' in ' . $locality : '') . '. ' . $tail . ' listed by Ananya Homes.';
		return array('title' => $title, 'lead' => $lead);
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
