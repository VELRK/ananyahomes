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
<section class="area-links-block">
    <div class="container">
        <div class="area-links-inner">
            <h2>Areas we cover</h2>
            <p>Choose a place. We will show you the projects we are publishing there, and help you compare.</p>
            <ul class="area-chip-list">
                <?php foreach ($area_nav as $area_key => $area_item): ?>
                    <?php if (empty($area_item['slug']) || empty($area_item['nav'])) { continue; } ?>
                    <li>
                        <?php if ($areas_current_slug === $area_item['slug']): ?>
                            <span class="area-chip is-current" aria-current="page"><?php echo htmlspecialchars($area_item['nav'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <?php else: ?>
                            <a class="area-chip" href="<?php echo base_url($area_item['slug']); ?>"><?php echo htmlspecialchars($area_item['nav'], ENT_QUOTES, 'UTF-8'); ?></a>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
<style>
.area-links-block { padding: 12px 0 56px; background: #fff; }
.area-links-inner { max-width: 780px; margin: 0 auto; }
.area-links-block h2 {
    font-family: Montserrat, "Noto Sans Tamil", sans-serif;
    font-size: 1.45rem;
    color: #1a1a1a;
    margin: 0 0 0.4rem;
    text-transform: none;
}
.area-links-block p { color: #2c2c2c !important; font-size: 17px !important; line-height: 1.7 !important; margin-bottom: 1rem; }
.area-chip-list { display: flex; flex-wrap: wrap; gap: 10px; list-style: none; padding: 0; margin: 0; }
.area-chip {
    display: inline-flex;
    align-items: center;
    padding: 8px 14px;
    border-radius: 999px;
    background: #f6f3ee;
    color: #1b5e45;
    font-weight: 600;
    font-size: 15px;
    text-decoration: none;
    border: 1px solid #e4ddd2;
}
a.area-chip:hover { background: #1b5e45; color: #fff; text-decoration: none; }
.area-chip.is-current { background: #1b5e45; color: #fff; }
</style>
<?php endif; ?>
