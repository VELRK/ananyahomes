<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Locality guides. Kept off Welcome.php so listing SEO and blog work can move separately.
 * Public URLs are the slugs in routes.php. /areas/page/{key} redirects to the slug.
 */
class Areas extends CI_Controller {

    public function page($key = '')
    {
        $this->load->library('area_pages');
        $page = $this->area_pages->find($key);
        if (!$page || empty($page['slug'])) {
            show_404();
            return;
        }

        if (strtolower((string) $this->uri->segment(1)) === 'areas') {
            redirect($page['slug'], 'location', 301);
            return;
        }

        $this->load->model('Property_model');
        $this->load->model('Blog_model');

        $properties = $this->Property_model->get_all('active');
        if (!is_array($properties)) {
            $properties = array();
        }
        list($local, $related) = $this->split_properties($properties, $page);

        $data['title'] = $page['title'];
        $data['meta_description'] = $page['meta_description'];
        $data['canonical_path'] = $page['slug'];
        $data['og_type'] = 'website';
        $data['breadcrumbs'] = array(
            array('name' => 'Home', 'url' => 'https://ananyahomes.com/'),
            array('name' => 'Plots for Sale in Coimbatore', 'url' => 'https://ananyahomes.com/listing'),
            array('name' => $page['crumb'], 'url' => 'https://ananyahomes.com/' . $page['slug']),
        );
        $data['og_image'] = $this->share_image($page, $local);
        $data['page'] = $page;
        $data['local_listings'] = $local;
        $data['related_listings'] = $related;
        $data['siblings'] = $this->sibling_links($page);
        $data['blog_links'] = $this->blog_links($page);
        $data['faq_jsonld'] = $this->faq_json($page);

        $this->load->view('layouts/header', $data);
        $this->load->view('areas/page', $data);
        $this->load->view('layouts/footer');
    }

    private function split_properties($properties, $page)
    {
        $locations = $this->lookup(isset($page['match_locations']) ? $page['match_locations'] : array());
        $related_locations = $this->lookup(isset($page['related_locations']) ? $page['related_locations'] : array());
        $needles = array();
        if (!empty($page['related_needles']) && is_array($page['related_needles'])) {
            foreach ($page['related_needles'] as $needle) {
                $needle = $this->norm($needle);
                if ($needle !== '') {
                    $needles[] = $needle;
                }
            }
        }
        $gated = !empty($page['match_gated']);
        $local_needles = array();
        if (!empty($page['match_needles']) && is_array($page['match_needles'])) {
            foreach ($page['match_needles'] as $needle) {
                $needle = $this->norm($needle);
                if ($needle !== '') {
                    $local_needles[] = $needle;
                }
            }
        }
        $local = array();
        $related = array();

        foreach ($properties as $property) {
            $loc = $this->norm(isset($property->location) ? $property->location : '');
            $blob = $this->norm(
                (isset($property->name) ? $property->name : '') . ' ' .
                (isset($property->description) ? strip_tags($property->description) : '')
            );
            $needle_hit = false;
            foreach ($local_needles as $needle) {
                if (strpos($blob, $needle) !== false) {
                    $needle_hit = true;
                    break;
                }
            }
            $is_local = isset($locations[$loc]) || ($gated && preg_match('/\bgated\b/', $blob)) || $needle_hit;
            if ($is_local) {
                $local[] = $property;
                continue;
            }
            $is_related = isset($related_locations[$loc]);
            if (!$is_related) {
                foreach ($needles as $needle) {
                    if (strpos($blob, $needle) !== false) {
                        $is_related = true;
                        break;
                    }
                }
            }
            if ($is_related) {
                $related[] = $property;
            }
        }

        return array($local, $related);
    }

    private function lookup($names)
    {
        $map = array();
        if (!is_array($names)) {
            return $map;
        }
        foreach ($names as $name) {
            $name = $this->norm($name);
            if ($name !== '') {
                $map[$name] = true;
            }
        }
        return $map;
    }

    private function norm($value)
    {
        $value = strtolower(trim(preg_replace('/\s+/', ' ', strip_tags((string) $value))));
        return $value;
    }

    private function sibling_links($page)
    {
        $links = array();
        if (empty($page['siblings']) || !is_array($page['siblings'])) {
            return $links;
        }
        foreach ($page['siblings'] as $key) {
            $sibling = $this->area_pages->find($key);
            if (!$sibling || empty($sibling['slug'])) {
                continue;
            }
            $links[] = array(
                'nav' => $sibling['nav'],
                'slug' => $sibling['slug'],
                'h1' => $sibling['h1'],
            );
        }
        return $links;
    }

    private function blog_links($page)
    {
        $links = array();
        $seen = array();
        $ids = isset($page['blog_ids']) && is_array($page['blog_ids']) ? $page['blog_ids'] : array();
        foreach ($ids as $id) {
            $blog = $this->Blog_model->get_by_id($id);
            $this->push_blog_link($links, $seen, $blog);
        }
        $slugs = isset($page['blog_slugs']) && is_array($page['blog_slugs']) ? $page['blog_slugs'] : array();
        if ($slugs && method_exists($this->Blog_model, 'get_by_slug')) {
            foreach ($slugs as $slug) {
                $blog = $this->Blog_model->get_by_slug($slug);
                $this->push_blog_link($links, $seen, $blog);
            }
        }
        return $links;
    }

    private function push_blog_link(&$links, &$seen, $blog)
    {
        if (!$blog || !isset($blog->status) || $blog->status !== 'active' || empty($blog->name) || empty($blog->id)) {
            return;
        }
        $key = (string) $blog->id;
        if (isset($seen[$key])) {
            return;
        }
        $seen[$key] = true;
        $links[] = array(
            'id' => $blog->id,
            'name' => $blog->name,
        );
    }

    private function share_image($page, $local)
    {
        if (!empty($local) && !empty($local[0]->main_image)) {
            return $this->absolute_url($local[0]->main_image);
        }
        if (!empty($page['image'])) {
            return $this->absolute_url($page['image']);
        }
        return 'https://ananyahomes.com/assets/images/og-image.png';
    }

    private function absolute_url($path)
    {
        $path = (string) $path;
        if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
            return $path;
        }
        return 'https://ananyahomes.com/' . ltrim($path, '/');
    }

    private function faq_json($page)
    {
        if (empty($page['faqs']) || !is_array($page['faqs'])) {
            return '';
        }
        $entities = array();
        foreach ($page['faqs'] as $faq) {
            if (empty($faq['q']) || empty($faq['a'])) {
                continue;
            }
            $entities[] = array(
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => array(
                    '@type' => 'Answer',
                    'text' => $faq['a'],
                ),
            );
        }
        if (!$entities) {
            return '';
        }
        $payload = array(
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $entities,
        );
        return json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
    }
}
