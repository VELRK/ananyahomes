<?php
$pd_name = htmlspecialchars($property->name);
$pd_locality = place_label(isset($property->location) ? $property->location : '');
$pd_city = trim((string) (isset($property->city) ? $property->city : ''));
$pd_where = $pd_locality;
if ($pd_city !== '' && strcasecmp($pd_city, $pd_locality) !== 0) {
    $pd_where = trim($pd_where . ', ' . $pd_city, ' ,');
}
if (!function_exists('ah_format_price')) {
    function ah_format_price($price, $unit) {
        if (!is_numeric($price) || (float) $price <= 0) {
            return '';
        }
        if ($unit == 'lakhs') {
            return '₹' . number_format($price / 100000, 2) . ' Lakhs';
        } elseif ($unit == 'crores') {
            return '₹' . number_format($price / 10000000, 2) . ' Crores';
        }
        return '₹' . number_format($price, 2);
    }
}
$pd_price = ah_format_price($property->price, isset($property->price_unit) ? $property->price_unit : 'rupees');

$all_images = array();
$all_images[] = !empty($property->main_image) ? base_url($property->main_image) : base_url('assets/images/property/10.jpg');
if (!empty($gallery_images)) {
    foreach ($gallery_images as $gallery_img) {
        if (!empty($gallery_img)) {
            $all_images[] = base_url($gallery_img);
        }
    }
}
$image_count = count($all_images);
$tile_count = min(5, $image_count);
$pd_wa = 'https://wa.me/919944336364?text=' . rawurlencode('Hi Ananya Homes, I am interested in ' . $property->name . ($pd_where !== '' ? ' (' . $pd_where . ')' : '') . '. Please share today\'s price.');
$pd_map_query = 'https://www.google.com/maps/search/' . urlencode(trim($property->location . ', ' . $property->city, ' ,'));
$pd_type = trim((string) (isset($property->type) ? $property->type : ''));
$pd_category = trim((string) (isset($property->category) ? $property->category : ''));
$pd_location_url = trim((string) (isset($property->location_url) ? $property->location_url : ''));
$pd_map_ok = $pd_location_url !== '' && preg_match('#^https://(www\.)?google\.[a-z.]+/maps/#i', $pd_location_url);
?>
<!-- breadcrumb start -->
<section class="breadcrumb-section p-0">
    <img src="<?php echo base_url('assets/images/areas/banner.webp'); ?>?v=2" class="bg-img img-fluid" alt="Open residential plots with internal roads and coconut palms" width="1280" height="720">
    <div class="container">
        <div class="breadcrumb-content">
            <div>
                <h1><?php echo $pd_name; ?></h1>
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url('listing'); ?>">Properties</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo $pd_name; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb end -->

<section class="ah-pd">
    <div class="container">
        <!-- gallery -->
        <div class="ah-gallery n<?php echo $tile_count; ?>" id="ahGallery">
            <?php foreach ($all_images as $i => $img): ?>
            <a href="<?php echo $img; ?>" data-index="<?php echo $i; ?>" class="<?php echo $i >= $tile_count ? 'ah-hidden' : ''; ?>" title="<?php echo $pd_name; ?> photo <?php echo $i + 1; ?>">
                <?php if ($i < $tile_count): ?>
                <img src="<?php echo $img; ?>" alt="<?php echo $pd_name; ?><?php echo $i ? ' - photo ' . ($i + 1) : ''; ?>"<?php echo image_size_attrs($img); ?><?php echo $i ? ' loading="lazy"' : ''; ?>>
                <?php if ($i == $tile_count - 1 && $image_count > $tile_count): ?>
                <span class="ah-more"><i class="fas fa-images"></i> +<?php echo $image_count - $tile_count; ?> photos</span>
                <?php endif; ?>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- title / price -->
        <div class="ah-head">
            <div>
                <div class="ah-badges">
                    <?php if ($pd_category !== ''): ?><span class="ah-badge">For <?php echo htmlspecialchars(ucfirst($pd_category)); ?></span><?php endif; ?>
                    <?php if ($pd_type !== ''): ?><span class="ah-badge gold"><?php echo htmlspecialchars(ucfirst($pd_type)); ?></span><?php endif; ?>
                </div>
                <h2><?php echo $pd_name; ?></h2>
                <?php if ($pd_where !== ''): ?>
                <p class="ah-loc"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($pd_where); ?></p>
                <?php endif; ?>
            </div>
            <div class="ah-price">
                <small>Price</small>
                <strong><?php echo $pd_price !== '' ? $pd_price : 'Call for today\'s price'; ?></strong>
                <div class="ah-btn-row">
                    <a class="ah-btn ah-btn-primary" href="tel:+919363429797"><i class="fas fa-phone-alt"></i> Call</a>
                    <a class="ah-btn ah-btn-wa" href="<?php echo htmlspecialchars($pd_wa); ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                    <a class="ah-btn ah-btn-outline" href="#enquire"><i class="fas fa-envelope"></i> Enquire</a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <!-- key facts -->
                <div class="ah-card">
                    <h2>Key facts</h2>
                    <ul class="ah-facts">
                        <?php if ($pd_price !== ''): ?>
                        <li><span class="ah-ico"><i class="fas fa-rupee-sign"></i></span><span><small>Price</small><b><?php echo $pd_price; ?></b></span></li>
                        <?php endif; ?>
                        <?php if ($pd_type !== ''): ?>
                        <li><span class="ah-ico"><i class="fas fa-layer-group"></i></span><span><small>Property type</small><b><?php echo htmlspecialchars($pd_type); ?></b></span></li>
                        <?php endif; ?>
                        <?php if ($pd_category !== ''): ?>
                        <li><span class="ah-ico"><i class="fas fa-tag"></i></span><span><small>Listed for</small><b><?php echo htmlspecialchars(ucfirst($pd_category)); ?></b></span></li>
                        <?php endif; ?>
                        <?php if ($pd_locality !== ''): ?>
                        <li><span class="ah-ico"><i class="fas fa-map-marker-alt"></i></span><span><small>Location</small><b><?php echo htmlspecialchars($pd_locality); ?></b></span></li>
                        <?php endif; ?>
                        <?php if ($pd_city !== ''): ?>
                        <li><span class="ah-ico"><i class="fas fa-city"></i></span><span><small>City</small><b><?php echo htmlspecialchars($pd_city); ?></b></span></li>
                        <?php endif; ?>
                        <li><span class="ah-ico"><i class="fas fa-hashtag"></i></span><span><small>Property ID</small><b>PROP<?php echo str_pad($property->id, 6, '0', STR_PAD_LEFT); ?></b></span></li>
                        <li><span class="ah-ico"><i class="fas fa-images"></i></span><span><small>Photos</small><b><?php echo $image_count; ?></b></span></li>
                    </ul>
                </div>

                <?php if ($property->description): ?>
                <div class="ah-card">
                    <h2>About this property</h2>
                    <div class="ah-desc" id="ahDesc">
                        <p class="font-roboto"><?php echo nl2br(htmlspecialchars($property->description)); ?></p>
                    </div>
                    <button type="button" class="ah-readmore" id="ahReadMore" hidden>Read more <i class="fas fa-chevron-down"></i></button>
                </div>
                <?php endif; ?>

                <?php if (!empty($nearby_places)): ?>
                <div class="ah-card">
                    <h2>Nearby places</h2>
                    <ul class="ah-near">
                        <?php foreach ($nearby_places as $place): ?>
                            <?php if (!isset($place['title']) || $place['title'] === '') { continue; } ?>
                            <li><i class="fas fa-map-pin"></i><span><?php echo htmlspecialchars($place['title']); ?></span><?php if (!empty($place['distance'])): ?><em><?php echo htmlspecialchars($place['distance']); ?></em><?php endif; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <?php if ($property->video): ?>
                <div class="ah-card">
                    <h2>Video</h2>
                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#videomodal" class="ah-btn ah-btn-primary"><i class="fas fa-play"></i> Watch the video</a>
                </div>
                <?php endif; ?>

                <?php if ($property->floorplan): ?>
                <div class="ah-card">
                    <h2>Layout plan</h2>
                    <img src="<?php echo base_url($property->floorplan); ?>" alt="<?php echo $pd_name; ?> floor plan" class="img-fluid rounded" loading="lazy"<?php echo image_size_attrs($property->floorplan); ?>>
                </div>
                <?php endif; ?>

                <div class="ah-card">
                    <h2>Location</h2>
                    <?php if ($pd_map_ok): ?>
                    <div class="ah-map mb-3">
                        <iframe title="<?php echo $pd_name; ?> location map" src="<?php echo htmlspecialchars($pd_location_url); ?>" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <?php endif; ?>
                    <?php if ($pd_where !== ''): ?><p class="ah-loc mb-3"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($pd_where); ?></p><?php endif; ?>
                    <a class="ah-btn ah-btn-outline" href="<?php echo $pd_map_query; ?>" target="_blank" rel="noopener"><i class="fas fa-directions"></i> Open in Google Maps</a>
                </div>

                <?php if (!empty($property_faqs)): ?>
                <div class="ah-card">
                    <h2>Questions about this listing</h2>
                    <div class="ah-faq">
                        <?php foreach ($property_faqs as $fi => $property_faq): ?>
                        <details<?php echo $fi === 0 ? ' open' : ''; ?>>
                            <summary><span class="ah-q">Q</span><h3><?php echo htmlspecialchars($property_faq['q']); ?></h3></summary>
                            <div class="ah-a"><p><?php echo htmlspecialchars($property_faq['a']); ?></p></div>
                        </details>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <div class="ah-sticky">
                    <div class="ah-enquiry" id="enquire">
                        <div class="ah-enquiry-head">
                            <h2>Enquire about this property</h2>
                            <p>Ask for today's price or a site visit.</p>
                        </div>
                        <div class="ah-enquiry-body">
                            <div class="ah-quick">
                                <a class="ah-btn ah-btn-primary" href="tel:+919363429797"><i class="fas fa-phone-alt"></i> Call</a>
                                <a class="ah-btn ah-btn-wa" href="<?php echo htmlspecialchars($pd_wa); ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                            </div>
                            <div class="ah-divider">or send a message</div>
                            <form id="propertyEnquiryForm" class="ah-form">
                                <input type="hidden" name="property_id" value="<?php echo $property->id; ?>">
                                <div class="ah-field">
                                    <label for="pe_name">Your name <span class="req">*</span></label>
                                    <input type="text" class="form-control" id="pe_name" name="name" placeholder="Your name" autocomplete="name" required>
                                </div>
                                <div class="ah-field">
                                    <label for="pe_phone">Phone number <span class="req">*</span></label>
                                    <input type="tel" class="form-control" id="pe_phone" name="phone" placeholder="Phone number" autocomplete="tel" required>
                                </div>
                                <div class="ah-field">
                                    <label for="pe_email">Email address <span class="req">*</span></label>
                                    <input type="email" class="form-control" id="pe_email" name="email" placeholder="you@example.com" autocomplete="email" required>
                                </div>
                                <div class="ah-field">
                                    <label for="pe_message">Message <span class="req">*</span></label>
                                    <textarea class="form-control" id="pe_message" name="message" rows="3" required>I am interested in <?php echo $pd_name; ?>. Please share today's price.</textarea>
                                </div>
                                <button type="submit" class="ah-submit">Submit Enquiry</button>
                                <div id="propertyEnquiryMsg" class="mt-3" role="status"></div>
                                <p class="ah-form-note">Or call <a href="tel:+919363429797">+91 93634 29797</a> / <a href="tel:+919944336364">+91 99443 36364</a></p>
                            </form>
                        </div>
                    </div>

                    <div class="ah-card">
                        <h3 class="ah-card-title">Helpful links</h3>
                        <ul class="ah-guides">
                            <li><a href="<?php echo base_url('listing'); ?>"><i class="fas fa-th-large"></i> Back to the Coimbatore listings</a></li>
                            <li><a href="<?php echo base_url('contact'); ?>"><i class="fas fa-address-card"></i> Contact Ananya Homes</a></li>
                            <li><a href="<?php echo base_url('blog/steps-to-book-a-plot-in-coimbatore'); ?>"><i class="fas fa-clipboard-check"></i> Read the steps to book a plot</a></li>
                            <?php
                            $area_guides = array(
                                'kovilpalayam' => array('plots-in-kovilpalayam', 'Kovilpalayam plot guide'),
                                'kariyampalayam' => array('plots-in-kariyampalayam', 'Kariyampalayam plot guide'),
                                'kurumbapalayam' => array('plots-in-kurumbapalayam', 'Kurumbapalayam plot guide'),
                                'saravanampatti' => array('plots-in-saravanampatti', 'Saravanampatti plot guide'),
                                'kalapatti' => array('plots-in-kalapatti', 'Kalapatti plot guide'),
                                'vadavalli' => array('plots-in-vadavalli', 'Vadavalli plot guide'),
                                'kovaipudur' => array('plots-in-kovaipudur', 'Kovaipudur plot guide'),
                                'thudiyalur' => array('plots-in-thudiyalur', 'Thudiyalur plot guide'),
                                'sulur' => array('plots-in-sulur', 'Sulur plot guide'),
                                'karamadai' => array('plots-in-karamadai', 'Karamadai plot guide'),
                                'periyanaickenpalayam' => array('plots-in-periyanaickenpalayam', 'Periyanaickenpalayam plot guide'),
                            );
                            $area_key = strtolower(trim((string) (isset($property->location) ? $property->location : '')));
                            if (isset($area_guides[$area_key])):
                            ?>
                            <li><a href="<?php echo base_url($area_guides[$area_key][0]); ?>"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($area_guides[$area_key][1]); ?></a></li>
                            <?php endif; ?>
                            <?php if (isset($property->name) && strcasecmp(trim((string) $property->name), 'Royal Village') === 0): ?>
                            <li><a href="<?php echo base_url('villa-plots-coimbatore'); ?>"><i class="fas fa-home"></i> How a villa plot differs from a ready villa</a></li>
                            <li><a href="<?php echo base_url('blog/low-budget-plots-in-coimbatore'); ?>"><i class="fas fa-wallet"></i> Low budget plots in Coimbatore</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($related_properties)): ?>
        <div class="mt-5">
            <span class="ah-eyebrow">More layouts</span>
            <h2 class="ah-h2">Other plots you may like</h2>
            <div class="ah-related">
                <?php foreach ($related_properties as $rel): ?>
                <?php
                    $rel_img = !empty($rel->main_image) ? base_url($rel->main_image) : base_url('assets/images/property/10.jpg');
                    $rel_price = ah_format_price($rel->price, isset($rel->price_unit) ? $rel->price_unit : 'rupees');
                    $rel_loc = place_label(isset($rel->location) ? $rel->location : '');
                ?>
                <a class="ah-rel" href="<?php echo base_url('property/' . $rel->public_slug); ?>">
                    <div class="ah-rel-img"><img src="<?php echo $rel_img; ?>" alt="<?php echo htmlspecialchars($rel->name); ?>" loading="lazy"<?php echo image_size_attrs($rel_img); ?>></div>
                    <div class="ah-rel-body">
                        <h3><?php echo htmlspecialchars($rel->name); ?></h3>
                        <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars(trim($rel_loc . ', ' . $rel->city, ' ,')); ?></p>
                        <b><?php echo $rel_price !== '' ? $rel_price : 'Call for price'; ?></b>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- mobile action bar -->
<div class="ah-mobile-bar">
    <a class="ah-btn ah-btn-primary" href="tel:+919363429797"><i class="fas fa-phone-alt"></i> Call</a>
    <a class="ah-btn ah-btn-wa" href="<?php echo htmlspecialchars($pd_wa); ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> WhatsApp</a>
    <a class="ah-btn ah-btn-gold" href="#enquire"><i class="fas fa-envelope"></i> Enquire</a>
</div>

<!-- lightbox -->
<div class="ah-lb" id="ahLightbox" aria-hidden="true">
    <button type="button" class="ah-lb-close" aria-label="Close">&times;</button>
    <button type="button" class="ah-lb-prev" aria-label="Previous photo">&#8249;</button>
    <img src="" alt="">
    <button type="button" class="ah-lb-next" aria-label="Next photo">&#8250;</button>
    <span class="ah-lb-count"></span>
</div>

<!-- Video Modal -->
<?php if($property->video): ?>
<div class="modal fade" id="videomodal" tabindex="-1" aria-labelledby="videomodalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="videomodalLabel"><?php echo htmlspecialchars($property->name); ?> - Video</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?php 
                // Check if it's YouTube or Vimeo embed code or direct URL
                $video_url = $property->video;
                if (strpos($video_url, 'youtube.com') !== false || strpos($video_url, 'youtu.be') !== false) {
                    // Extract YouTube video ID
                    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video_url, $matches);
                    if (!empty($matches[1])) {
                        echo '<div class="ratio ratio-16x9"><iframe src="https://www.youtube.com/embed/' . $matches[1] . '" allowfullscreen></iframe></div>';
                    } else {
                        echo '<p class="font-roboto"><a href="' . htmlspecialchars($video_url) . '" target="_blank">Watch Video</a></p>';
                    }
                } elseif (strpos($video_url, 'vimeo.com') !== false) {
                    // Extract Vimeo video ID
                    preg_match('/vimeo\.com\/(\d+)/', $video_url, $matches);
                    if (!empty($matches[1])) {
                        echo '<div class="ratio ratio-16x9"><iframe src="https://player.vimeo.com/video/' . $matches[1] . '" allowfullscreen></iframe></div>';
                    } else {
                        echo '<p class="font-roboto"><a href="' . htmlspecialchars($video_url) . '" target="_blank">Watch Video</a></p>';
                    }
                } else {
                    echo '<div class="ratio ratio-16x9"><video controls><source src="' . htmlspecialchars($video_url) . '" type="video/mp4">Your browser does not support the video tag.</video></div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>


<script>
(function() {
    document.body.classList.add('ah-has-bar');

    // Lightbox for the gallery
    var gallery = document.getElementById('ahGallery');
    var lb = document.getElementById('ahLightbox');
    if (gallery && lb) {
        var links = Array.prototype.slice.call(gallery.querySelectorAll('a'));
        var img = lb.querySelector('img');
        var count = lb.querySelector('.ah-lb-count');
        var current = 0;
        function show(i) {
            current = (i + links.length) % links.length;
            img.src = links[current].getAttribute('href');
            img.alt = links[current].getAttribute('title') || '';
            count.textContent = (current + 1) + ' / ' + links.length;
        }
        function open(i) { show(i); lb.classList.add('open'); lb.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden'; }
        function close() { lb.classList.remove('open'); lb.setAttribute('aria-hidden', 'true'); document.body.style.overflow = ''; }
        links.forEach(function(a, i) { a.addEventListener('click', function(e) { e.preventDefault(); open(i); }); });
        lb.querySelector('.ah-lb-close').addEventListener('click', close);
        lb.querySelector('.ah-lb-prev').addEventListener('click', function() { show(current - 1); });
        lb.querySelector('.ah-lb-next').addEventListener('click', function() { show(current + 1); });
        lb.addEventListener('click', function(e) { if (e.target === lb) close(); });
        document.addEventListener('keydown', function(e) {
            if (!lb.classList.contains('open')) return;
            if (e.key === 'Escape') close();
            if (e.key === 'ArrowLeft') show(current - 1);
            if (e.key === 'ArrowRight') show(current + 1);
        });
        if (links.length < 2) { lb.querySelector('.ah-lb-prev').style.display = 'none'; lb.querySelector('.ah-lb-next').style.display = 'none'; }
    }

    // Read more for long descriptions
    var desc = document.getElementById('ahDesc');
    var more = document.getElementById('ahReadMore');
    if (desc && more && desc.scrollHeight > 340) {
        desc.classList.add('is-clamped');
        more.hidden = false;
        more.addEventListener('click', function() {
            desc.classList.remove('is-clamped');
            more.hidden = true;
        });
    }

    function initPropertyDetailScript() {
        if (typeof jQuery === 'undefined') {
            setTimeout(initPropertyDetailScript, 100);
            return;
        }
        jQuery(document).ready(function($) {
            // Enquiry form submission (same endpoint and fields as before)
            $('#propertyEnquiryForm').on('submit', function(e) {
                e.preventDefault();
                var $form = $(this);
                var $btn = $form.find('button[type="submit"]');
                var $msg = $('#propertyEnquiryMsg');
                var formData = $form.serialize();
                $btn.prop('disabled', true).text('Sending...');
                $msg.html('');
                $.ajax({
                    url: '<?php echo base_url("enquiry/save"); ?>',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            $msg.html('<div class="alert alert-success mb-0">Thank you. Your enquiry has been sent. We will call you soon.</div>');
                            $form[0].reset();
                        } else {
                            var errs = [];
                            if (response.errors) { $.each(response.errors, function(k, v) { errs.push(v); }); }
                            $msg.html('<div class="alert alert-danger mb-0">' + (errs.length ? errs.join('<br>') : (response.message || 'Failed to send enquiry')) + '</div>');
                        }
                    },
                    error: function() {
                        $msg.html('<div class="alert alert-danger mb-0">Error sending enquiry. Please try again, or call us.</div>');
                    },
                    complete: function() {
                        $btn.prop('disabled', false).text('Submit Enquiry');
                    }
                });
            });
        });
    }
    initPropertyDetailScript();
})();
<\/script>
