<?php
/**
 * Offline checks for the public blog copy. Not used at runtime.
 */
define('BASEPATH', dirname(__DIR__) . '/system/');
define('APPPATH', dirname(__DIR__) . '/application/');
require APPPATH . 'libraries/Blog_catalog.php';

$failures = array();
$titles = array();
$descriptions = array();
$slugs = array();
$ids = array();

foreach (Blog_catalog::definitions() as $definition) {
    $label = !empty($definition['override_id']) ? 'id ' . $definition['override_id'] : $definition['slug'];
    $title = $definition['meta_title'];
    $description = $definition['meta_description'];
    $title_len = mb_strlen($title, 'UTF-8');
    $description_len = mb_strlen($description, 'UTF-8');
    $words = Blog_catalog::word_count($definition);
    $plain = Blog_catalog::plain_text($definition);
    $html = '';

    if (!empty($definition['override_id'])) {
        $row = new stdClass();
        $row->id = $definition['override_id'];
        $row->status = 'active';
        $row->date = '2025-12-20';
        $row->created_at = '2025-12-20 10:00:00';
        $row->author = 'Admin';
        $row->gallery = json_encode(array('assets/images/blog/1.jpg'));
        $row->name = 'old';
        $row->short_notes = 'old';
        $row->description = 'old';
        $presented = Blog_catalog::present($row);
        $html = $presented->trusted_html;
        if ((string) $presented->id !== (string) $definition['override_id']) {
            $failures[] = "$label changed the database id";
        }
        if ($presented->date !== '2025-12-20' || $presented->author !== 'Admin') {
            $failures[] = "$label changed date or author";
        }
    } else {
        $post = Blog_catalog::find_slug($definition['slug']);
        $html = $post->trusted_html;
        if ($post->id !== $definition['slug']) {
            $failures[] = "$label slug id mismatch";
        }
        $image = dirname(__DIR__) . '/' . $definition['image'];
        if (!is_file($image)) {
            $failures[] = "$label image missing: {$definition['image']}";
        }
        $slugs[$definition['slug']] = $label;
    }

    echo sprintf("%-55s title %2d  desc %3d  words %4d\n", $label, $title_len, $description_len, $words);

    if ($title_len < 1 || $title_len > 60) {
        $failures[] = "$label meta title length $title_len";
    }
    if ($description_len < 1 || $description_len > 155) {
        $failures[] = "$label meta description length $description_len";
    }
    $word_max = (!empty($definition['slug']) && $definition['slug'] === 'low-budget-plots-in-coimbatore') ? 2500 : 1200;
    if ($words < 700 || $words > $word_max) {
        $failures[] = "$label word count $words";
    }
    if (substr_count(strtolower($html), '<h1') > 0) {
        $failures[] = "$label body contains an h1";
    }
    if (substr_count(strtolower($html), '<h2') < 1) {
        $failures[] = "$label has no h2";
    }
    foreach (array('https://ananyahomes.com/', 'https://ananyahomes.com/listing', 'https://ananyahomes.com/contact') as $url) {
        if (strpos($html, 'href="' . $url . '"') === false) {
            $failures[] = "$label missing link $url";
        }
    }
    $figure_pattern = (!empty($definition['slug']) && $definition['slug'] === 'low-budget-plots-in-coimbatore')
        ? '/interest rate|\b\d{10}\b|%\s/i'
        : '/₹|lakh|crore|interest rate|sq\.?\s*ft|\b\d{10}\b|%\s/i';
    if (preg_match($figure_pattern, $plain)) {
        $failures[] = "$label may contain a banned figure or phone";
    }
    if (preg_match('/Ananya Homes (project|property photo|site photo)/i', $definition['image_alt'])) {
        $failures[] = "$label alt text sounds like a project photo";
    }
    if (isset($titles[$title])) {
        $failures[] = "$label duplicate title";
    }
    if (isset($descriptions[$description])) {
        $failures[] = "$label duplicate description";
    }
    $titles[$title] = $label;
    $descriptions[$description] = $label;
    if (!empty($definition['override_id'])) {
        $ids[] = (int) $definition['override_id'];
    }
}

sort($ids);
if ($ids !== array(11, 13, 14, 15, 18)) {
    $failures[] = 'override ids are ' . implode(',', $ids);
}

$merged = Blog_catalog::merge(array(
    (object) array('id' => 11, 'status' => 'active', 'date' => '2025-12-20', 'created_at' => '2025-12-20', 'author' => 'Admin', 'gallery' => '[]', 'name' => 'db', 'short_notes' => '', 'description' => ''),
    (object) array('id' => 99, 'status' => 'active', 'date' => '2025-01-01', 'created_at' => '2025-01-01', 'author' => 'Admin', 'gallery' => '[]', 'name' => 'Keep me', 'short_notes' => 'db only', 'description' => 'db only'),
));
$seen_99 = false;
$seen_slug = false;
foreach ($merged as $row) {
    if ((string) $row->id === '99' && $row->name === 'Keep me' && empty($row->trusted_html)) {
        $seen_99 = true;
    }
    if ($row->id === 'how-to-buy-a-plot-in-coimbatore') {
        $seen_slug = true;
    }
}
if (!$seen_99) {
    $failures[] = 'unrelated database post was altered';
}
if (!$seen_slug) {
    $failures[] = 'static post missing from merge';
}

if ($failures) {
    echo "FAIL\n";
    foreach ($failures as $failure) {
        echo " - $failure\n";
    }
    exit(1);
}
echo "OK\n";
exit(0);
