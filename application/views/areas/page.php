<?php
$CI = get_instance();
$CI->load->library('area_pages');
$linkify = function ($html) use ($CI) {
    return $CI->area_pages->linkify($html);
};
$hero_src = '';
$hero_alt = '';
if (!empty($local_listings)) {
    $lead = $local_listings[0];
    if (!empty($lead->main_image)) {
        $hero_src = base_url($lead->main_image);
        $hero_name = trim((string) (isset($lead->name) ? $lead->name : 'Project'));
        $hero_place = place_label(isset($lead->location) ? $lead->location : '');
        $hero_alt = $hero_name . ($hero_place !== '' ? ' in ' . $hero_place : '');
    }
}
if ($hero_src === '' && !empty($page['image'])) {
    $hero_src = base_url($page['image']);
    $hero_alt = isset($page['image_alt']) ? $page['image_alt'] : $page['h1'];
}
?>
<style>
.area-guide { padding: 56px 0 16px; background: #fff; }
.area-guide .area-read {
    max-width: 780px;
    margin: 0 auto;
    color: #2c2c2c;
    font-size: 17px;
    line-height: 1.7;
}
.area-guide .area-read p {
    font-size: 17px !important;
    line-height: 1.7 !important;
    color: #2c2c2c !important;
    margin: 0 0 1.05rem;
}
.area-guide .area-read h2 {
    font-family: Montserrat, "Noto Sans Tamil", sans-serif;
    font-size: 1.65rem;
    font-weight: 650;
    line-height: 1.3;
    color: #1a1a1a !important;
    margin: 2.4rem 0 0.85rem;
    text-transform: none !important;
    letter-spacing: -0.015em;
}
.area-guide .area-read h3 {
    font-family: Montserrat, "Noto Sans Tamil", sans-serif;
    font-size: 1.15rem;
    font-weight: 650;
    line-height: 1.4;
    color: #1a1a1a;
    margin: 1.5rem 0 0.45rem;
    text-transform: none;
}
.area-guide .area-read a { color: #1b5e45; font-weight: 600; text-decoration: underline; text-underline-offset: 3px; }
.area-guide .area-read ul { margin: 0 0 1.2rem; padding-left: 1.2rem; }
.area-guide .area-read li { margin: 0.35rem 0; }
.area-hero { margin: 0 0 1.75rem; }
.area-hero img { width: 100%; height: auto; max-height: 460px; object-fit: cover; border-radius: 14px; display: block; }
.area-guide .area-cards { margin: 0.4rem 0 0.6rem; }
.area-guide .area-read ul.area-facts { list-style: disc; }
.area-guide .area-table-wrap { overflow-x: auto; margin: 0 0 1.2rem; -webkit-overflow-scrolling: touch; }
.area-guide table.area-table { width: 100%; min-width: 640px; border-collapse: collapse; font-size: 15.5px; line-height: 1.45; }
.area-guide table.area-table th, .area-guide table.area-table td { border: 1px solid #d9e3dd; padding: 9px 11px; text-align: left; vertical-align: top; }
.area-guide table.area-table thead th { background: #eef5f1; color: #1a1a1a; font-weight: 650; }
.area-guide table.area-table tbody th { font-weight: 650; }
/* Phones: the comparison table becomes one stacked card per layout, with a label on every value, so nothing needs sideways scrolling. */
@media (max-width: 767px) {
    .area-guide .area-table-wrap { overflow-x: visible; }
    .area-guide table.area-table,
    .area-guide table.area-table tbody { display: block; width: 100%; min-width: 0; }
    .area-guide table.area-table thead {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0 0 0 0);
        white-space: nowrap;
    }
    .area-guide table.area-table tbody tr {
        display: block;
        border: 1px solid #d9e3dd;
        border-radius: 12px;
        margin: 0 0 14px;
        overflow: hidden;
        background: #fff;
    }
    .area-guide table.area-table tbody th,
    .area-guide table.area-table tbody td {
        display: block;
        border: 0;
        border-bottom: 1px solid #e6eeea;
        /* Right padding keeps every value clear of the floating WhatsApp and call buttons. */
        padding: 9px 84px 9px 12px;
        overflow-wrap: anywhere;
    }
    .area-guide table.area-table tbody tr > :last-child { border-bottom: 0; }
    .area-guide table.area-table tbody th { background: #eef5f1; font-size: 16.5px; }
    .area-guide table.area-table tbody th::before,
    .area-guide table.area-table tbody td::before {
        content: attr(data-label);
        display: block;
        margin: 0 0 1px;
        font-size: 13px;
        font-weight: 650;
        letter-spacing: 0.01em;
        color: #4b6a5c;
    }
}
@media (max-width: 767px) {
    .area-guide { padding-top: 32px; }
    .area-guide .area-read, .area-guide .area-read p { font-size: 16.5px; }
    .area-guide .area-read h2 { font-size: 1.4rem; }
    /* Phones: keep the guide text clear of the floating WhatsApp and call buttons on the right. */
    .area-guide .area-read p,
    .area-guide .area-read h2,
    .area-guide .area-read h3,
    .area-guide .area-read ul,
    .area-guide .area-read ol { padding-right: 72px; }
}
</style>
<section class="breadcrumb-section p-0 area-banner">
    <img src="<?php echo base_url('assets/images/areas/banner.webp'); ?>?v=2" class="bg-img img-fluid" alt="Open residential plots with internal roads and coconut palms" width="1280" height="720">
    <div class="container">
        <div class="breadcrumb-content">
            <div>
                <h1><?php echo htmlspecialchars($page['h1'], ENT_QUOTES, 'UTF-8'); ?></h1>
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url('listing'); ?>">Plots for Sale in Coimbatore</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($page['crumb'], ENT_QUOTES, 'UTF-8'); ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($faq_jsonld)): ?>
<script type="application/ld+json"><?php echo $faq_jsonld; ?></script>
<?php endif; ?>

<article class="area-guide">
    <div class="container">
        <div class="area-read">
            <?php if ($hero_src !== ''): ?>
                <figure class="area-hero">
                    <img src="<?php echo $hero_src; ?>" alt="<?php echo htmlspecialchars($hero_alt, ENT_QUOTES, 'UTF-8'); ?>" width="1600" height="900">
                </figure>
            <?php endif; ?>

            <?php if (!empty($page['sections']) && is_array($page['sections'])): ?>
                <?php foreach ($page['sections'] as $section): ?>
                    <?php if (!empty($section['h2'])): ?>
                        <h2><?php echo htmlspecialchars($section['h2'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <?php endif; ?>
                    <?php if (!empty($section['paragraphs'])): ?>
                        <?php foreach ($section['paragraphs'] as $paragraph): ?>
                            <p><?php echo $linkify($paragraph); ?></p>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <?php if (!empty($section['subsections'])): ?>
                        <?php foreach ($section['subsections'] as $sub): ?>
                            <?php if (!empty($sub['h3'])): ?>
                                <h3><?php echo htmlspecialchars($sub['h3'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($sub['paragraphs'])): ?>
                                <?php foreach ($sub['paragraphs'] as $paragraph): ?>
                                    <p><?php echo $linkify($paragraph); ?></p>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if (!empty($page['tamil_heading'])): ?>
                <h2><?php echo htmlspecialchars($page['tamil_heading'], ENT_QUOTES, 'UTF-8'); ?></h2>
                <?php if (!empty($page['tamil_paragraphs'])): ?>
                    <?php foreach ($page['tamil_paragraphs'] as $paragraph): ?>
                        <p><?php echo $linkify($paragraph); ?></p>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php endif; ?>

            <h2><?php echo htmlspecialchars($page['inventory_heading'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <?php if (!empty($local_listings)): ?>
                <?php if (!empty($page['inventory_intro'])): ?>
                    <p><?php echo $linkify($page['inventory_intro']); ?></p>
                <?php endif; ?>
                <div class="area-cards">
                    <?php $this->load->view('areas/cards', array('area_cards' => $local_listings)); ?>
                </div>
            <?php else: ?>
                <?php if (!empty($page['empty_paragraphs'])): ?>
                    <?php foreach ($page['empty_paragraphs'] as $paragraph): ?>
                        <p><?php echo $linkify($paragraph); ?></p>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (!empty($related_listings) && !empty($page['related_heading'])): ?>
                <h2><?php echo htmlspecialchars($page['related_heading'], ENT_QUOTES, 'UTF-8'); ?></h2>
                <?php if (!empty($page['related_note'])): ?>
                    <p><?php echo $linkify($page['related_note']); ?></p>
                <?php endif; ?>
                <div class="area-cards">
                    <?php $this->load->view('areas/cards', array('area_cards' => $related_listings)); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($page['faqs'])): ?>
                <h2>Questions to ask us</h2>
                <?php foreach ($page['faqs'] as $faq): ?>
                    <h3><?php echo htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?php echo preg_replace('~(https://www\.google\.com/maps/[^\s<"]+)~', '<a href="$1" target="_blank" rel="noopener">Google Maps</a>', htmlspecialchars($faq['a'], ENT_QUOTES, 'UTF-8')); ?></p>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if (!empty($siblings)): ?>
                <h2>You may also like</h2>
                <ul>
                    <?php foreach ($siblings as $sibling): ?>
                        <li><a href="<?php echo base_url($sibling['slug']); ?>"><?php echo htmlspecialchars($sibling['nav'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <h2>Talk to Ananya Homes</h2>
            <p>
                Visit us at Dheeran Arcade, Sathy Road, Ganesapuram, or write to ananyahomes112@gmail.com.
                Call <?php $this->load->view('layouts/phone_links'); ?>.
                Start from the <a href="<?php echo base_url(); ?>">home page</a>,
                <a href="<?php echo base_url('listing'); ?>">see our live projects</a>,
                <a href="<?php echo base_url('contact'); ?>">talk to us</a>,
                or read the <a href="<?php echo base_url('blog'); ?>">blog</a>.
            </p>
            <?php if (!empty($blog_links)): ?>
                <ul>
                    <?php foreach ($blog_links as $blog_link): ?>
                        <li><a href="<?php echo base_url('blog/' . $blog_link['id']); ?>"><?php echo htmlspecialchars($blog_link['name'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</article>

<?php $this->load->view('areas/links', array('areas_links_context' => 'page', 'areas_current_slug' => $page['slug'])); ?>
