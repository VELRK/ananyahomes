<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Public blog copy that ships with the site.
 *
 * New articles are merged into the public listing. The five existing
 * database posts keep their ids, dates, authors, images and URLs; the
 * public pages overlay the copy stored here. Admin CRUD is unchanged.
 */
class Blog_catalog {

    public static function definitions()
    {
        static $definitions = null;
        if ($definitions === null) {
            $definitions = array_merge(
                require APPPATH . 'data/seo_posts_new.php',
                require APPPATH . 'data/seo_posts_existing.php'
            );
        }
        return $definitions;
    }

    public static function merge($rows, $status = 'active')
    {
        $overrides = array();
        $static = array();
        foreach (self::definitions() as $definition) {
            if (!empty($definition['override_id'])) {
                $overrides[(string) $definition['override_id']] = $definition;
            } else {
                $static[] = $definition;
            }
        }

        $merged = array();
        foreach ($rows as $row) {
            $id = (string) $row->id;
            if (isset($overrides[$id])) {
                $merged[] = self::apply_override($row, $overrides[$id]);
            } else {
                $merged[] = $row;
            }
        }

        if ($status === null || $status === 'active') {
            foreach ($static as $definition) {
                $merged[] = self::make_static($definition);
            }
        }

        usort($merged, array('Blog_catalog', 'compare_posts'));
        return $merged;
    }

    public static function present($row)
    {
        if (!$row) {
            return $row;
        }
        foreach (self::definitions() as $definition) {
            if (!empty($definition['override_id']) && (string) $definition['override_id'] === (string) $row->id) {
                return self::apply_override($row, $definition);
            }
        }
        return $row;
    }

    public static function find_slug($slug)
    {
        foreach (self::definitions() as $definition) {
            if (empty($definition['override_id']) && $definition['slug'] === $slug) {
                return self::make_static($definition);
            }
        }
        return null;
    }

    public static function plain_text($definition)
    {
        $parts = array();
        foreach ($definition['blocks'] as $block) {
            foreach (array('h2', 'h3', 'p', 'note') as $key) {
                if (!empty($block[$key])) {
                    $parts[] = $block[$key];
                }
            }
            if (!empty($block['ul']) && is_array($block['ul'])) {
                foreach ($block['ul'] as $item) {
                    $parts[] = $item;
                }
            }
            if (!empty($block['ol']) && is_array($block['ol'])) {
                foreach ($block['ol'] as $item) {
                    $parts[] = $item;
                }
            }
            if (!empty($block['headers']) && is_array($block['headers'])) {
                foreach ($block['headers'] as $item) {
                    $parts[] = $item;
                }
            }
            if (!empty($block['table']) && is_array($block['table'])) {
                foreach ($block['table'] as $row) {
                    if (!is_array($row)) {
                        continue;
                    }
                    foreach ($row as $cell) {
                        $parts[] = $cell;
                    }
                }
            }
            if (!empty($block['caption'])) {
                $parts[] = $block['caption'];
            }
        }
        $text = implode(' ', $parts);
        $text = preg_replace('/\[\[[^|\]]+\|([^\]]+)\]\]/', '$1', $text);
        return trim(preg_replace('/\s+/', ' ', $text));
    }

    public static function word_count($definition)
    {
        $text = self::plain_text($definition);
        if ($text === '') {
            return 0;
        }
        return count(preg_split('/\s+/u', $text));
    }

    private static function compare_posts($a, $b)
    {
        $a_date = strtotime(!empty($a->date) ? $a->date : (!empty($a->created_at) ? $a->created_at : '1970-01-01'));
        $b_date = strtotime(!empty($b->date) ? $b->date : (!empty($b->created_at) ? $b->created_at : '1970-01-01'));
        if ($a_date === $b_date) {
            return strcmp((string) $b->id, (string) $a->id);
        }
        return ($a_date < $b_date) ? 1 : -1;
    }

    private static function apply_override($row, $definition)
    {
        $row->name = $definition['name'];
        $row->short_notes = $definition['short_notes'];
        $row->description = self::plain_text($definition);
        $row->trusted_html = self::render($definition);
        $row->meta_title = $definition['meta_title'];
        $row->meta_description = $definition['meta_description'];
        $row->lang = $definition['lang'];
        $row->og_locale = $definition['og_locale'];
        $row->image_alt = $definition['image_alt'];
        $row->date_modified = '2026-12-06';
        $row->updated_label = 'Updated 6 December 2026';
        $row->content_source = 'catalog';
        $row->faqs = !empty($definition['faqs']) ? $definition['faqs'] : array();
        return $row;
    }

    private static function make_static($definition)
    {
        $post = new stdClass();
        $post->id = $definition['slug'];
        $post->name = $definition['name'];
        $post->short_notes = $definition['short_notes'];
        $post->description = self::plain_text($definition);
        $post->author = 'Ananya Homes';
        $post->date = $definition['date'];
        $post->created_at = $definition['date'] . ' 09:00:00';
        $post->status = 'active';
        $post->gallery = json_encode(array($definition['image']));
        $post->trusted_html = self::render($definition);
        $post->meta_title = $definition['meta_title'];
        $post->meta_description = $definition['meta_description'];
        $post->lang = $definition['lang'];
        $post->og_locale = $definition['og_locale'];
        $post->image_alt = $definition['image_alt'];
        $post->date_modified = !empty($definition['date_modified']) ? $definition['date_modified'] : $definition['date'];
        $post->updated_label = !empty($definition['updated_label']) ? $definition['updated_label'] : '';
        $post->content_source = 'catalog';
        $post->faqs = !empty($definition['faqs']) ? $definition['faqs'] : array();
        return $post;
    }

    private static function render($definition)
    {
        $html = '<style>'
            . '.details-property ul.blog-points{list-style:disc outside;padding-left:1.35rem;margin:0.2rem 0 1.15rem;}'
            . '.details-property ol.blog-steps{list-style:decimal outside;padding-left:1.5rem;margin:0.2rem 0 1.15rem;}'
            . '.details-property ul.blog-points li,.details-property ol.blog-steps li{display:list-item;margin:0.45rem 0;font-size:15px;line-height:1.65;color:#1c2d3a;}'
            . '.details-property figure.blog-figure{margin:0.4rem 0 1.25rem;}'
            . '.details-property figure.blog-figure img{max-width:100%;height:auto;display:block;border:1px solid #e4ddd2;border-radius:6px;}'
            . '.details-property .blog-table-wrap{overflow-x:auto;margin:0.4rem 0 1.25rem;-webkit-overflow-scrolling:touch;}'
            . '.details-property table.blog-compare{width:100%;border-collapse:collapse;font-size:15px;line-height:1.5;}'
            . '.details-property table.blog-compare th,.details-property table.blog-compare td{border:1px solid #e4ddd2;padding:0.5rem 0.6rem;text-align:left;vertical-align:top;}'
            . '.details-property table.blog-compare th{background:#f6f3ee;font-weight:600;}'
            . '.details-property table.blog-compare caption{caption-side:bottom;text-align:left;font-size:14px;color:#3d4a55;padding-top:0.45rem;}'
            . '</style>';
        // Phones only, villa vs plot guide: the comparison table becomes one stacked card per question.
        // Phones only, DTCP guide too: the layouts table becomes one stacked card per layout.
        $phone_stack = (!empty($definition['slug']) && in_array($definition['slug'], array('villa-vs-plot-in-coimbatore', 'dtcp-approved-vs-non-approved-plots', 'home-loan-for-a-plot-vs-a-house', 'plot-vs-apartment-in-coimbatore', 'choosing-a-plot-facing-corner-road-width'), true));
        // Phones only: article text and images use the full card width.
        // Only H2 headings keep a little space from the floating buttons. Desktop is unchanged.
        $html .= '<style>'
            . '@media (max-width: 767px){'
            . '.details-property .blog-phone-clear{padding-right:0;}'
            . '.blog-single-detail .details-property .blog-phone-clear h2{padding-right:54px;}'
            . '.blog-single-detail .details-property img{max-width:100%;height:auto;}'
            . '}'
            . '</style>';
        if ($phone_stack) {
            $html .= '<style>'
                . '@media (max-width: 767px){'
                . '.details-property .blog-table-wrap.blog-stack{overflow-x:visible;}'
                . '.details-property table.blog-compare.blog-compare-stack,.details-property table.blog-compare.blog-compare-stack tbody{display:block;width:100%;}'
                . '.details-property table.blog-compare.blog-compare-stack thead{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;}'
                . '.details-property table.blog-compare.blog-compare-stack tbody tr{display:block;border:1px solid #e4ddd2;border-radius:12px;margin:0 0 14px;overflow:hidden;background:#fff;}'
                . '.details-property table.blog-compare.blog-compare-stack tbody td{display:block;border:0;border-bottom:1px solid #efe9e0;padding:9px 12px;overflow-wrap:anywhere;}'
                . '.details-property table.blog-compare.blog-compare-stack tbody tr > :last-child{border-bottom:0;}'
                . '.details-property table.blog-compare.blog-compare-stack tbody td:first-child{background:#f6f3ee;font-weight:600;font-size:16.5px;}'
                . '.details-property table.blog-compare.blog-compare-stack tbody td[data-label]::before{content:attr(data-label);display:block;margin:0 0 1px;font-size:13px;font-weight:600;color:#5d6b63;}'
                . '.details-property table.blog-compare.blog-compare-stack caption{display:block;width:100%;box-sizing:border-box;}'
                . '}'
                . '</style>';
        }
        foreach ($definition['blocks'] as $block) {
            $lang = !empty($block['lang']) ? $block['lang'] : '';
            $open = ($lang !== '') ? '<div lang="' . htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') . '">' : '';
            $close = ($lang !== '') ? '</div>' : '';
            if (!empty($block['h2'])) {
                $html .= $open . '<h2>' . self::inline($block['h2']) . '</h2>' . $close;
            } elseif (!empty($block['h3'])) {
                $html .= $open . '<h3>' . self::inline($block['h3']) . '</h3>' . $close;
            } elseif (!empty($block['p'])) {
                $html .= $open . '<p>' . self::inline($block['p']) . '</p>' . $close;
            } elseif (!empty($block['ul'])) {
                $html .= $open . '<ul class="blog-points">';
                foreach ($block['ul'] as $item) {
                    $html .= '<li>' . self::inline($item) . '</li>';
                }
                $html .= '</ul>' . $close;
            } elseif (!empty($block['ol'])) {
                $html .= $open . '<ol class="blog-steps">';
                foreach ($block['ol'] as $item) {
                    $html .= '<li>' . self::inline($item) . '</li>';
                }
                $html .= '</ol>' . $close;
            } elseif (!empty($block['note'])) {
                $html .= $open . '<p class="blog-note">' . self::inline($block['note']) . '</p>' . $close;
            } elseif (!empty($block['figure'])) {
                $html .= self::figure($block);
            } elseif (!empty($block['table']) && is_array($block['table'])) {
                $html .= self::table($block, $phone_stack);
            }
        }
        if (!empty($definition['faqs']) && is_array($definition['faqs'])) {
            $html .= '<h2>Questions we are happy to answer</h2>';
            foreach ($definition['faqs'] as $faq) {
                if (empty($faq['q']) || empty($faq['a'])) {
                    continue;
                }
                $html .= '<h3>' . self::inline($faq['q']) . '</h3>';
                $html .= '<p>' . self::inline($faq['a']) . '</p>';
            }
        }
        $html .= self::area_links_block();
        $html = '<div class="blog-phone-clear">' . $html . '</div>';
        return $html;
    }

    private static function figure($block)
    {
        $src = isset($block['figure']) ? (string) $block['figure'] : '';
        if (!preg_match('#^assets/images/blog/[A-Za-z0-9._-]+$#', $src)) {
            return '';
        }
        $alt = isset($block['alt']) ? (string) $block['alt'] : '';
        $width = isset($block['width']) ? (int) $block['width'] : 0;
        $height = isset($block['height']) ? (int) $block['height'] : 0;
        $dims = ($width > 0 && $height > 0) ? ' width="' . $width . '" height="' . $height . '"' : '';
        return '<figure class="blog-figure"><img src="https://ananyahomes.com/'
            . htmlspecialchars($src, ENT_QUOTES, 'UTF-8')
            . '" alt="' . htmlspecialchars($alt, ENT_QUOTES, 'UTF-8') . '"'
            . $dims
            . '></figure>';
    }

    private static function table($block, $stack = false)
    {
        $headers = (!empty($block['headers']) && is_array($block['headers'])) ? $block['headers'] : array();
        $caption = !empty($block['caption']) ? (string) $block['caption'] : '';
        $html = $stack
            ? '<div class="blog-table-wrap blog-stack"><table class="blog-compare blog-compare-stack">'
            : '<div class="blog-table-wrap"><table class="blog-compare">';
        if ($caption !== '') {
            $html .= '<caption>' . self::inline($caption) . '</caption>';
        }
        if ($headers) {
            $html .= '<thead><tr>';
            foreach ($headers as $header) {
                $html .= '<th scope="col">' . self::inline($header) . '</th>';
            }
            $html .= '</tr></thead>';
        }
        $html .= '<tbody>';
        foreach ($block['table'] as $row) {
            if (!is_array($row)) {
                continue;
            }
            $html .= '<tr>';
            $col = 0;
            foreach ($row as $cell) {
                // On phones the header row is hidden, so each value carries its column heading as a label.
                $label = ($stack && $col > 0 && isset($headers[$col]))
                    ? ' data-label="' . htmlspecialchars(strip_tags(self::inline($headers[$col])), ENT_QUOTES, 'UTF-8') . '"'
                    : '';
                $html .= '<td' . $label . '>' . self::inline($cell) . '</td>';
                $col++;
            }
            $html .= '</tr>';
        }
        $html .= '</tbody></table></div>';
        return $html;
    }

    private static function area_links_block()
    {
        $html = '<h2>Explore plots by area</h2>';
        $html .= '<p>Locality pages for Coimbatore. Each page says whether Ananya Homes has a published listing there.</p><ul class="blog-areas">';
        foreach (self::area_pages() as $slug => $label) {
            $html .= '<li><a href="https://ananyahomes.com/' . htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</a></li>';
        }
        $html .= '</ul>';
        return $html;
    }

    private static function area_pages()
    {
        return array(
            'plots-in-kovilpalayam' => 'Kovilpalayam',
            'plots-in-kariyampalayam' => 'Kariyampalayam',
            'plots-in-kurumbapalayam' => 'Kurumbapalayam',
            'gated-community-plots-coimbatore' => 'Gated community plots',
            'villa-plots-coimbatore' => 'Villa plots',
            'plots-in-saravanampatti' => 'Saravanampatti',
            'plots-sathy-road-coimbatore' => 'Sathy Road',
            'plots-in-kalapatti' => 'Kalapatti',
            'plots-avinashi-road-coimbatore' => 'Avinashi Road',
            'plots-in-vadavalli' => 'Vadavalli',
            'plots-in-kovaipudur' => 'Kovaipudur',
            'plots-in-thudiyalur' => 'Thudiyalur',
            'plots-in-sulur' => 'Sulur',
            'plots-in-karamadai' => 'Karamadai',
            'plots-in-periyanaickenpalayam' => 'Periyanaickenpalayam',
        );
    }

    private static function inline($text)
    {
        $safe = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        return preg_replace_callback(
            '/\[\[(home|listing|contact|portal|reginet|tnrera|reraact|rerafaq|onlineppa|tnpdcl|post:[A-Za-z0-9-]+|area:[a-z0-9-]+|property:[0-9]+)\|([^\]]+)\]\]/',
            array('Blog_catalog', 'replace_link'),
            $safe
        );
    }

    private static function replace_link($matches)
    {
        $href = self::href($matches[1]);
        return '<a href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '">' . $matches[2] . '</a>';
    }

    private static function href($target)
    {
        if ($target === 'home') {
            return 'https://ananyahomes.com/';
        }
        if ($target === 'listing') {
            return 'https://ananyahomes.com/listing';
        }
        if ($target === 'contact') {
            return 'https://ananyahomes.com/contact';
        }
        if ($target === 'portal') {
            return 'https://eservices.tn.gov.in/';
        }
        if ($target === 'onlineppa') {
            return 'https://onlineppa.tn.gov.in/';
        }
        if ($target === 'tnpdcl') {
            return 'https://app1.tangedco.org/nsconline/';
        }
        if ($target === 'reginet') {
            return 'https://tnreginet.gov.in/';
        }
        if ($target === 'tnrera') {
            return 'https://rera.tn.gov.in/';
        }
        if ($target === 'reraact') {
            return 'https://rera.tn.gov.in/homePageFiles/Real_Estate_Act.pdf';
        }
        if ($target === 'rerafaq') {
            return 'https://rera.tn.gov.in/homePageFiles/RERA-FAQs.pdf';
        }
        if (strpos($target, 'post:') === 0) {
            return 'https://ananyahomes.com/blog/' . substr($target, 5);
        }
        if (strpos($target, 'property:') === 0) {
            return self::property_href(substr($target, 9));
        }
        if (strpos($target, 'area:') === 0) {
            $slug = substr($target, 5);
            $pages = self::area_pages();
            if (isset($pages[$slug])) {
                return 'https://ananyahomes.com/' . $slug;
            }
        }
        return 'https://ananyahomes.com/blog';
    }

    private static function property_href($id)
    {
        $id = (string) $id;
        if (preg_match('/^[0-9]+$/', $id) && function_exists('get_instance')) {
            $ci = get_instance();
            if (is_object($ci) && isset($ci->load)) {
                $ci->load->model('Property_model');
                $property = $ci->Property_model->get_by_id($id);
                if ($property) {
                    return 'https://ananyahomes.com/property/' . $ci->Property_model->public_slug($property);
                }
            }
        }
        return 'https://ananyahomes.com/property/' . $id;
    }
}
