<?php if (empty($area_cards) || !is_array($area_cards)) { return; } ?>
<div class="row area-card-row">
    <?php foreach ($area_cards as $property): ?>
        <?php
            $image = !empty($property->main_image) ? base_url($property->main_image) : '';
            $price = '';
            if (isset($property->price) && $property->price !== '' && $property->price !== null) {
                $unit = isset($property->price_unit) ? $property->price_unit : 'rupees';
                if ($unit === 'lakhs') {
                    $price = '₹' . number_format($property->price / 100000, 2) . ' Lakhs';
                } elseif ($unit === 'crores') {
                    $price = '₹' . number_format($property->price / 10000000, 2) . ' Crores';
                } else {
                    $price = '₹' . number_format($property->price, 2);
                }
            }
            $summary = trim(preg_replace('/\s+/', ' ', strip_tags((string) (isset($property->description) ? $property->description : ''))));
            if (strlen($summary) > 180) {
                $cut = substr($summary, 0, 177);
                $space = strrpos($cut, ' ');
                if ($space !== false && $space > 100) {
                    $cut = substr($cut, 0, $space);
                }
                $summary = rtrim($cut, " \t,.;:-") . '...';
            }
            $name = isset($property->name) ? $property->name : 'Property';
            $location = isset($property->location) ? place_label($property->location) : '';
        ?>
        <div class="col-md-6" style="margin-bottom: 18px;">
            <div class="area-project-card" style="border: 1px solid #e6e1d8; border-radius: 14px; overflow: hidden; height: 100%; background: #fff; box-shadow: 0 8px 24px rgba(40, 32, 20, 0.06);">
                <?php if ($image !== ''): ?>
                    <a href="<?php echo base_url(property_public_path($property)); ?>">
                        <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars('Photo of ' . trim($name) . ($location !== '' ? ' in ' . $location : ''), ENT_QUOTES, 'UTF-8'); ?>"<?php echo image_size_attrs($image); ?> style="width: 100%; height: 210px; object-fit: cover;" loading="lazy">
                    </a>
                <?php endif; ?>
                <div style="padding: 16px 16px 18px;">
                    <?php if ($location !== ''): ?>
                        <p style="margin: 0 0 4px; font-size: 13px; letter-spacing: 0.04em; text-transform: uppercase; color: #6b645c;"> <?php echo htmlspecialchars($location, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endif; ?>
                    <h3 style="font-size: 1.15rem; line-height: 1.35; margin: 0 0 8px; text-transform: none;">
                        <a href="<?php echo base_url(property_public_path($property)); ?>"><?php echo htmlspecialchars(trim($name), ENT_QUOTES, 'UTF-8'); ?></a>
                    </h3>
                    <?php if ($price !== ''): ?>
                        <p style="margin-bottom: 8px;"><?php echo htmlspecialchars($price, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endif; ?>
                    <?php if ($summary !== ''): ?>
                        <p style="margin-bottom: 8px;"><?php echo htmlspecialchars($summary, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endif; ?>
                    <a href="<?php echo base_url(property_public_path($property)); ?>">View this listing</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
