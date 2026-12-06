<?php if (empty($area_cards) || !is_array($area_cards)) { return; } ?>
<div class="row" style="margin-bottom: 10px;">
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
            $location = isset($property->location) ? $property->location : '';
        ?>
        <div class="col-md-6 col-lg-4" style="margin-bottom: 20px;">
            <div style="border: 1px solid #eee; border-radius: 8px; overflow: hidden; height: 100%; background: #fff;">
                <?php if ($image !== ''): ?>
                    <a href="<?php echo base_url('property/' . $property->id); ?>">
                        <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars(trim($name) . ($location !== '' ? ' in ' . $location : ''), ENT_QUOTES, 'UTF-8'); ?>" width="800" height="600" style="width: 100%; height: 190px; object-fit: cover;" loading="lazy">
                    </a>
                <?php endif; ?>
                <div style="padding: 14px 16px 16px;">
                    <?php if ($location !== ''): ?>
                        <p style="margin-bottom: 4px;">Location: <?php echo htmlspecialchars($location, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endif; ?>
                    <h3 style="font-size: 18px; margin: 0 0 8px;">
                        <a href="<?php echo base_url('property/' . $property->id); ?>"><?php echo htmlspecialchars(trim($name), ENT_QUOTES, 'UTF-8'); ?></a>
                    </h3>
                    <?php if ($price !== ''): ?>
                        <p style="margin-bottom: 8px;"><?php echo htmlspecialchars($price, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endif; ?>
                    <?php if ($summary !== ''): ?>
                        <p style="margin-bottom: 8px;"><?php echo htmlspecialchars($summary, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endif; ?>
                    <a href="<?php echo base_url('property/' . $property->id); ?>">View this listing</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
