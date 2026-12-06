<?php
$CI = get_instance();
$CI->load->library('area_pages');
$area_nav = $CI->area_pages->navigation();
$areas_links_context = isset($areas_links_context) ? $areas_links_context : 'page';
$areas_current_slug = isset($areas_current_slug) ? $areas_current_slug : '';
if (empty($area_nav)) {
    return;
}
?>
<?php if ($areas_links_context === 'footer'): ?>
<div class="row">
    <div class="col-12">
        <div class="footer-links">
            <h5 class="footer-title">Plots by area
                <span class="according-menu"><i class="fas fa-chevron-down"></i></span>
            </h5>
            <ul class="footer-content" style="columns: 2;">
                <?php foreach ($area_nav as $area_key => $area_item): ?>
                    <?php if (empty($area_item['slug']) || empty($area_item['nav'])) { continue; } ?>
                    <li>
                        <a href="<?php echo base_url($area_item['slug']); ?>"><?php echo htmlspecialchars($area_item['nav'], ENT_QUOTES, 'UTF-8'); ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?php else: ?>
<section class="area-links-block" style="padding: 10px 0 40px;">
    <div class="container">
        <h2 style="font-size: 22px; margin-bottom: 12px;">Areas we cover</h2>
        <p>Plots by area. These guides describe the locality. A project appears in a guide only when the property record is filed there, or when the guide says a listing is nearby and names the record's real location.</p>
        <ul style="display: flex; flex-wrap: wrap; gap: 8px 16px; padding-left: 18px;">
            <?php foreach ($area_nav as $area_key => $area_item): ?>
                <?php if (empty($area_item['slug']) || empty($area_item['nav'])) { continue; } ?>
                <li>
                    <?php if ($areas_current_slug === $area_item['slug']): ?>
                        <span aria-current="page"><?php echo htmlspecialchars($area_item['nav'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php else: ?>
                        <a href="<?php echo base_url($area_item['slug']); ?>"><?php echo htmlspecialchars($area_item['nav'], ENT_QUOTES, 'UTF-8'); ?></a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>
