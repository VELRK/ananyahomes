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
		$data['faq_jsonld'] = $this->faq_jsonld($this->home_faqs());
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
		
		$data['title'] = 'Plots & Land for Sale in Coimbatore | DTCP Approved Layouts';
		$data['meta_description'] = 'Plots and land for sale in Coimbatore: six Ananya Homes layouts in Kovilpalayam, Kariyampalayam and Kurumbapalayam, five DTCP-approved. Call for today\'s price.';
		$data['canonical_path'] = 'listing';
		$data['og_type'] = 'website';
		$data['breadcrumbs'] = $this->breadcrumb_trail(array(
			array('name' => 'Plots for Sale in Coimbatore', 'url' => 'https://ananyahomes.com/listing'),
		));
		$data['categories'] = $this->Property_model->get_categories();
		$data['cities'] = $this->City_model->get_all('active');
		$data['locations'] = $this->Location_model->get_all('active');
		$data['properties'] = $this->Property_model->get_all('active');
		$data['faq_jsonld'] = $this->faq_jsonld($this->listing_faqs());
		$data['preload_image'] = 'https://ananyahomes.com/assets/images/areas/banner.webp?v=2';
		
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
		if (!empty($blog->faqs)) {
			$schema_faqs = $blog->faqs;
			foreach ($schema_faqs as $faq_index => $schema_faq) {
				if (isset($schema_faq['a'])) {
					$schema_faqs[$faq_index]['a'] = preg_replace(
						'/\[\[(home|listing|contact|portal|reginet|tnrera|reraact|rerafaq|onlineppa|tnpdcl|post:[A-Za-z0-9-]+|area:[a-z0-9-]+|property:[0-9]+)\|([^\]]+)\]\]/',
						'$2',
						$schema_faq['a']
					);
				}
			}
			$data['faq_jsonld'] = $this->faq_jsonld($schema_faqs);
		}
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
			'@type' => array('BlogPosting', 'Article'),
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
					'url' => 'https://ananyahomes.com/assets/images/logo/ananya-homes-logo-schema.png',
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
		$data['title'] = 'Ananya Homes Privacy Policy, Coimbatore';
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

	public function property_legacy($id)
	{
		$this->load->model('Property_model');
		$property = $this->Property_model->get_by_id($id);
		if (!$property) {
			show_404();
			return;
		}
		$this->redirect_property_canonical($property);
	}

	public function property_detail($slug)
	{
		$this->load->model('Property_model');
		$slug = strtolower(rawurldecode((string) $slug));
		if (!property_slug_is_valid($slug)) {
			show_404();
			return;
		}

		$property = $this->Property_model->get_by_slug($slug);
		if (!$property) {
			show_404();
			return;
		}

		$canonical_slug = $this->Property_model->public_slug($property);
		if ($slug !== $canonical_slug || !$this->request_is_property_canonical($canonical_slug)) {
			$this->redirect_property_canonical($property);
			return;
		}
		
		$property_seo = $this->property_search_text($property);
		$data['title'] = $property_seo['title'];
		$data['meta_description'] = $this->property_meta_description($property);
		$data['canonical_path'] = 'property/' . $canonical_slug;
		$data['og_type'] = 'website';
		$data['breadcrumbs'] = $this->breadcrumb_trail(array(
			array('name' => 'Property Listing', 'url' => 'https://ananyahomes.com/listing'),
			array('name' => $property->name, 'url' => 'https://ananyahomes.com/property/' . $canonical_slug),
		));
		$data['og_image'] = !empty($property->main_image) ? $this->absolute_site_url($property->main_image) : 'https://ananyahomes.com/assets/images/og-image.png';
		$data['property_faqs'] = $this->property_faqs($property);
		$data['faq_jsonld'] = $this->faq_jsonld($data['property_faqs']);
		$data['extra_jsonld'] = $this->property_listing_jsonld($property);
		$data['property'] = $property;
		$data['related_properties'] = $this->related_properties($property, 3);
		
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

	private function related_properties($property, $limit = 3)
	{
		$same = array();
		$other = array();
		$here = strtolower(trim((string) (isset($property->location) ? $property->location : '')));
		foreach ((array) $this->Property_model->get_all('active') as $row) {
			if ((int) $row->id === (int) $property->id) {
				continue;
			}
			$row->public_slug = $this->Property_model->public_slug($row);
			if ($row->public_slug === '') {
				continue;
			}
			if ($here !== '' && strtolower(trim((string) $row->location)) === $here) {
				$same[] = $row;
			} else {
				$other[] = $row;
			}
		}
		return array_slice(array_merge($same, $other), 0, $limit);
	}

	private function faq_jsonld($faqs)
	{
		$main = array();
		foreach ((array) $faqs as $faq) {
			if (empty($faq['q']) || empty($faq['a'])) {
				continue;
			}
			$main[] = array(
				'@type' => 'Question',
				'name' => $faq['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text' => $faq['a'],
				),
			);
		}
		if (!$main) {
			return null;
		}
		return array(
			'@context' => 'https://schema.org',
			'@type' => 'FAQPage',
			'mainEntity' => $main,
		);
	}

	private function home_faqs()
	{
		return array(
			array(
				'q' => 'Where is Ananya Homes?',
				'a' => 'The office is at No. 1/359D, Dheeran Arcade, Sathy Road (opposite LGB), Ganesapuram, Coimbatore 641107. The map in the footer opens the same place.',
			),
			array(
				'q' => 'Which numbers can I call?',
				'a' => 'Call +91 93634 29797 or +91 99443 36364. Both numbers are also on the contact page and in the footer.',
			),
			array(
				'q' => 'Where do I see the plots that are published now?',
				'a' => 'Open the listings page for the current projects, then the area pages for Kovilpalayam, Kariyampalayam and Kurumbapalayam if you want the locality notes beside them.',
			),
		);
	}

	private function listing_faqs()
	{
		return array(
			array(
				'q' => 'Are these plots for sale in Coimbatore?',
				'a' => 'Yes. These are the plots and villas we are showing now, including land for sale in Coimbatore and villa plots in Coimbatore. Come and walk them with us.',
			),
			array(
				'q' => 'How do I get today\'s price?',
				'a' => 'Call +91 93634 29797 or +91 99443 36364 and tell us which layout you like. We will share today\'s price for that plot.',
			),
			array(
				'q' => 'What should I ask before I pay a token?',
				'a' => 'Ask us for the layout plan, the patta and chitta, and the encumbrance certificate your lawyer wants to see. If a layout is approved, we will show you the approval for that layout.',
			),
			array(
				'q' => 'Which layouts on this page state DTCP approval?',
				'a' => 'Five of the six layouts state DTCP approval on their project pages: Grand Town, Royal Village and Royal Castle in Kovilpalayam, Royal Gateway in Kariyampalayam, and Royal Varishtaa in Kurumbapalayam. Grand Town and Royal Varishtaa also state RERA. Gem Field in Kovilpalayam does not state DTCP approval on its page, so ask for its papers separately. Always check the approval order for the exact plot you are shown.',
			),
			array(
				'q' => 'Which areas in Coimbatore do your published plots cover?',
				'a' => 'Our published plots are in Kovilpalayam, in Kariyampalayam on Karamadai Road, and in Kurumbapalayam. Our office is at Dheeran Arcade, Sathy Road, Ganesapuram. Call +91 93634 29797 or +91 99443 36364 to arrange a site visit.',
			),
			array(
				'q' => 'What kind of land is listed here?',
				'a' => 'Every record on this page is a residential plot in one of our named projects: Grand Town, Royal Village, Royal Castle and Gem Field in Kovilpalayam, Royal Gateway in Kariyampalayam, and Royal Varishtaa in Kurumbapalayam. We do not list open land sold by survey number here. If you are weighing a layout plot against open land, our guide to buying land in Coimbatore compares the two.',
			),
			array(
				'q' => 'What do plots on this page cost?',
				'a' => 'The prices stored on these six records run from ₹5.90 Lakhs for Grand Town to ₹65.00 Lakhs for Royal Castle. Call +91 93634 29797 or +91 99443 36364 and we will confirm today\'s price for the plot you like.',
			),
		);
	}

	private function property_faqs($property)
	{
		$name = trim((string) $property->name);
		$locality = place_label(isset($property->location) ? $property->location : '');
		$city = trim((string) (isset($property->city) ? $property->city : ''));
		$where = $locality;
		if ($city !== '' && strcasecmp($city, $locality) !== 0) {
			$where = trim($where . ', ' . $city, ' ,');
		}
		$place = $where !== '' ? $name . ' is listed in ' . $where . '.' : $name . ' is one of the listings on this site.';
		return array(
			array(
				'q' => 'Where is ' . $name . '?',
				'a' => $place . ' Use the location details and the map on this page when you plan a visit.',
			),
			array(
				'q' => 'How do I ask about this listing?',
				'a' => 'Use the enquiry form on this page, or call +91 93634 29797 or +91 99443 36364. Ask for the papers of this plot or villa before you pay a token.',
			),
			array(
				'q' => 'How do I confirm today\'s price?',
				'a' => 'Call us on +91 93634 29797 or +91 99443 36364 and we will confirm today\'s price for this listing before you decide.',
			),
		);
	}

	private function property_listing_jsonld($property)
	{
		$url = 'https://ananyahomes.com/property/' . $this->Property_model->public_slug($property);
		$node = array(
			'@context' => 'https://schema.org',
			'@type' => 'RealEstateListing',
			'name' => $property->name,
			'url' => $url,
			'image' => !empty($property->main_image) ? $this->absolute_site_url($property->main_image) : 'https://ananyahomes.com/assets/images/og-image.png',
		);
		$locality = place_label(isset($property->location) ? $property->location : '');
		$city = trim((string) (isset($property->city) ? $property->city : ''));
		if ($locality !== '' || $city !== '') {
			$node['address'] = array(
				'@type' => 'PostalAddress',
				'addressLocality' => $city !== '' ? $city : $locality,
				'addressCountry' => 'IN',
			);
			if ($locality !== '' && strcasecmp($locality, $city) !== 0) {
				$node['address']['streetAddress'] = $locality;
			}
		}
		if (isset($property->price) && is_numeric($property->price) && (float) $property->price > 0) {
			$node['offers'] = array(
				'@type' => 'Offer',
				'price' => (string) (0 + $property->price),
				'priceCurrency' => 'INR',
				'url' => $url,
			);
		}
		return $node;
	}

	private function redirect_property_canonical($property)
	{
		$slug = $this->Property_model->public_slug($property);
		redirect('https://ananyahomes.com/property/' . $slug, 'location', 301);
	}

	private function request_is_property_canonical($slug)
	{
		$host = isset($_SERVER['HTTP_HOST']) ? strtolower((string) $_SERVER['HTTP_HOST']) : '';
		$host = preg_replace('/:\d+$/', '', $host);
		$path = isset($_SERVER['REQUEST_URI']) ? parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) : '';
		$path = (string) $path;
		$normalized = trim($path, '/');
		return $host === 'ananyahomes.com'
			&& $normalized === 'property/' . $slug
			&& substr($path, -1) !== '/';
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
		$locality = place_label(isset($property->location) ? $property->location : '');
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


	private function property_meta_description($property)
	{
		$name = trim(preg_replace('/\s+/', ' ', strip_tags((string) $property->name)));
		$locality = place_label(isset($property->location) ? $property->location : '');
		$type = strtolower(trim((string) (isset($property->type) ? $property->type : '')));
		$description = strtolower(strip_tags((string) (isset($property->description) ? $property->description : '')));
		$haystack = strtolower($name . ' ' . $type . ' ' . (isset($property->category) ? $property->category : '') . ' ' . $description);
		$is_villa = strpos($type, 'villa') !== false || strpos($haystack, 'villa') !== false;
		$kind = $is_villa ? 'villa plots' : 'residential plots';
		$dtcp = strpos($description, 'dtcp') !== false;
		$rera = (bool) preg_match('/\brera\b/', $description);
		$place = $name . ($locality !== '' ? ' in ' . $locality : '');
		if ($dtcp && $rera) {
			$approval = ' is a DTCP and RERA approved layout of ' . $kind;
		} elseif ($dtcp) {
			$approval = ' is a DTCP-approved layout of ' . $kind;
		} elseif ($rera) {
			$approval = ' is a RERA approved layout of ' . $kind;
		} else {
			$approval = ' offers ' . $kind;
		}
		$text = $place . $approval . ' listed by Ananya Homes. Call us to plan a site visit.';
		if (strlen($text) <= 155) {
			return $text;
		}
		$short = $place . $approval . ' listed by Ananya Homes. Plan a site visit.';
		if (strlen($short) <= 155) {
			return $short;
		}
		return $place . ' listed by Ananya Homes. Call us to plan a site visit.';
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
		return 'https://ananyahomes.com/assets/images/og-image.png';
	}
}
