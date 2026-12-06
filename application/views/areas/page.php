<?php
$CI = get_instance();
$CI->load->library('area_pages');
$linkify = function ($html) use ($CI) {
    return $CI->area_pages->linkify($html);
};
?>
<section class="breadcrumb-section p-0">
    <img src="<?php echo base_url('assets/images/inner-background.jpg'); ?>" class="bg-img img-fluid" alt="Coimbatore area guide" width="1920" height="1082">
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

<article class="area-guide" style="padding: 40px 0 10px;">
    <div class="container">
        <?php if (empty($local_listings) && !empty($page['image'])): ?>
            <figure style="margin: 0 0 24px;">
                <img src="<?php echo base_url($page['image']); ?>" alt="<?php echo htmlspecialchars($page['image_alt'], ENT_QUOTES, 'UTF-8'); ?>" width="1200" height="675" style="width: 100%; height: auto; border-radius: 8px;" loading="lazy">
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
            <p><?php echo $linkify($page['inventory_intro']); ?></p>
            <?php $this->load->view('areas/cards', array('area_cards' => $local_listings)); ?>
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
            <?php $this->load->view('areas/cards', array('area_cards' => $related_listings)); ?>
        <?php endif; ?>

        <?php if (!empty($page['faqs'])): ?>
            <h2>Questions buyers ask</h2>
            <?php foreach ($page['faqs'] as $faq): ?>
                <h3><?php echo htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8'); ?></h3>
                <p><?php echo htmlspecialchars($faq['a'], ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if (!empty($siblings)): ?>
            <h2>Related area guides</h2>
            <ul>
                <?php foreach ($siblings as $sibling): ?>
                    <li><a href="<?php echo base_url($sibling['slug']); ?>"><?php echo htmlspecialchars($sibling['h1'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <h2>More from Ananya Homes</h2>
        <p>
            <a href="<?php echo base_url(); ?>">Home</a>,
            <a href="<?php echo base_url('listing'); ?>">the property listing</a>,
            <a href="<?php echo base_url('contact'); ?>">contact</a>
            and the <a href="<?php echo base_url('blog'); ?>">blog</a>.
            Email ananyahomes112@gmail.com.
            The office address is on the contact page: Dheeran Arcade, Sathy Road, Ganesapuram, Coimbatore 641107.
        </p>
        <?php if (!empty($blog_links)): ?>
            <ul>
                <?php foreach ($blog_links as $blog_link): ?>
                    <li><a href="<?php echo base_url('blog/' . $blog_link['id']); ?>"><?php echo htmlspecialchars($blog_link['name'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</article>

<?php $this->load->view('areas/links', array('areas_links_context' => 'page', 'areas_current_slug' => $page['slug'])); ?>
