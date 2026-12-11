<!-- breadcrumb start -->
<section class="breadcrumb-section p-0">
    <img src="<?php echo base_url('assets/images/areas/banner.webp'); ?>?v=2" class="bg-img img-fluid" alt="Open residential plots with internal roads and coconut palms" width="1280" height="720">
    <div class="container">
        <div class="breadcrumb-content">
            <div>
                <h1><?php echo htmlspecialchars($property->name); ?></h1>
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url('listing'); ?>">Properties</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($property->name); ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb end -->

<!-- slider section start -->
<section class="p-0 ratio3_2">
    <div class="container-fluid">
        <div class="zoom-image-box zoom-gallery-multiple">
            <div class="row">
                <?php 
                // Prepare all images: main image first, then gallery
                $all_images = array();
                $main_image = !empty($property->main_image) ? base_url($property->main_image) : base_url('assets/images/property/10.jpg');
                $all_images[] = $main_image;
                
                if (!empty($gallery_images)) {
                    foreach ($gallery_images as $gallery_img) {
                        if (!empty($gallery_img)) {
                            $all_images[] = base_url($gallery_img);
                        }
                    }
                }
                
                // Display images in grid layout: first image takes 6 cols, others in 3 cols
                $image_count = count($all_images);
                if ($image_count > 0):
                    $first_image = $all_images[0];
                    $remaining_images = array_slice($all_images, 1);
                ?>
                <div class="col-md-6 p-0">
                    <a href="<?php echo $first_image; ?>">
                        <div style="width: 100%; height: 400px; overflow: hidden;">
                            <img src="<?php echo $first_image; ?>" class="bg-img" alt="<?php echo htmlspecialchars($property->name); ?>"<?php echo image_size_attrs($first_image); ?> style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    </a>
                </div>
                <?php if (!empty($remaining_images)): ?>
                    <div class="col-md-3 col-6 p-0">
                        <?php 
                        $col1_images = array_slice($remaining_images, 0, 2);
                        foreach ($col1_images as $img): 
                        ?>
                        <a href="<?php echo $img; ?>">
                            <div style="width: 100%; height: 200px; overflow: hidden;">
                                <img src="<?php echo $img; ?>" class="bg-img" alt="<?php echo htmlspecialchars($property->name); ?>"<?php echo image_size_attrs($img); ?> style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                    <div class="col-md-3 col-6 p-0">
                        <?php 
                        $col2_images = array_slice($remaining_images, 2, 2);
                        foreach ($col2_images as $img): 
                        ?>
                        <a href="<?php echo $img; ?>">
                            <div style="width: 100%; height: 200px; overflow: hidden;">
                                <img src="<?php echo $img; ?>" class="bg-img" alt="<?php echo htmlspecialchars($property->name); ?>"<?php echo image_size_attrs($img); ?> style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<!-- slider section end -->

<!-- single property header start -->
<section class="without-top property-main small-section">
    <div class="single-property-section">
        <div class="container">
            <div class="single-title">
                <div class="left-single">
                    <div class="d-flex">
                        <h2 class="mb-0"><?php echo htmlspecialchars($property->name); ?></h2>
                        <?php if($property->category): ?>
                            <span><span class="label label-shadow ms-2"><?php echo ucfirst($property->category); ?></span></span>
                        <?php endif; ?>
                    </div>
                    <p class="mt-1"><?php echo htmlspecialchars(place_label($property->location)); ?>, <?php echo htmlspecialchars($property->city); ?></p>
               
                   
                </div>
               
            </div>
        </div>
    </div>
</section>
<!-- single property header end -->

<!-- single property start -->
<section class="single-property mt-0 pt-0">
    <div class="container">
        <div class="row ratio_55">
            <div class="col-xl-9 col-lg-8">
                <div class="description-section tab-description">
                    <div class="description-details">
                        <div class="desc-box">
                            <ul class="nav nav-tabs line-tab" id="top-tab" role="tablist">
                                <li class="nav-item"><a data-bs-toggle="tab" class="nav-link active" href="#about">about</a></li>
                                <li class="nav-item"><a data-bs-toggle="tab" class="nav-link" href="#feature">feature</a></li>
                                <li class="nav-item"><a data-bs-toggle="tab" class="nav-link" href="#gallery">gallery</a></li>
                                <?php if($property->video): ?>
                                <li class="nav-item"><a data-bs-toggle="tab" class="nav-link" href="#video">video</a></li>
                                <?php endif; ?>
                                <?php if($property->floorplan): ?>
                                <li class="nav-item"><a data-bs-toggle="tab" class="nav-link" href="#floor_plan">Floor plan</a></li>
                                <?php endif; ?>
                                <li class="nav-item"><a data-bs-toggle="tab" class="nav-link" href="#location-map">location</a></li>
                            </ul>
                            <div class="tab-content" id="top-tabContent">
                                <div class="tab-pane fade show active about page-section" id="about">
                                    <h4 class="content-title">Property Details
                                        <a href="https://www.google.com/maps/search/<?php echo urlencode($property->location . ', ' . $property->city); ?>" target="_blank">
                                            <i class="fa fa-map-marker-alt"></i> view on map</a>
                                    </h4>
                                    <div class="row">
                                        <div class="col-md-6 col-xl-4">
                                            <ul class="property-list-details">
                                                <li><span>Property Type :</span> <?php echo htmlspecialchars($property->type ?: 'N/A'); ?></li>
                                                <li><span>Property ID :</span> PROP<?php echo str_pad($property->id, 6, '0', STR_PAD_LEFT); ?></li>
                                                <li><span>Property status :</span> <?php echo ucfirst($property->category); ?></li>
                                                <li><span>Created Date :</span> <?php echo date('M d, Y', strtotime($property->created_at)); ?></li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6 col-xl-4">
                                            <ul class="property-list-details">
                                                <li><span>Price :</span> 
                                                    <?php
                                                    $price_unit = isset($property->price_unit) ? $property->price_unit : 'rupees';
                                                    $display_price = $property->price;
                                                    
                                                    // Convert price from rupees to unit for display
                                                    if ($price_unit == 'lakhs') {
                                                        $display_price = $property->price / 100000;
                                                        echo '₹' . number_format($display_price, 2) . ' Lakhs';
                                                    } elseif ($price_unit == 'crores') {
                                                        $display_price = $property->price / 10000000;
                                                        echo '₹' . number_format($display_price, 2) . ' Crores';
                                                    } else {
                                                        echo '₹' . number_format($property->price, 2);
                                                    }
                                                    ?>
                                                </li>
                                                <li><span>Location :</span> <?php echo htmlspecialchars(place_label($property->location)); ?></li>
                                                <li><span>City :</span> <?php echo htmlspecialchars($property->city); ?></li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6 col-xl-4">
                                            <ul class="property-list-details">
                                                <li><span>Status :</span> <?php echo ucfirst($property->status); ?></li>
                                                <?php if(isset($property->is_featured) && $property->is_featured == 1): ?>
                                                <li><span>Featured :</span> Yes</li>
                                                <?php endif; ?>
                                                <?php if(isset($property->is_latest) && $property->is_latest == 1): ?>
                                                <li><span>Latest :</span> Yes</li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                    </div>
                                    <?php if($property->description): ?>
                                    <h4 class="mt-4">Property Brief</h4>
                                    <div class="row">
                                        <div class="col-12">
                                            <p class="font-roboto"><?php echo nl2br(htmlspecialchars($property->description)); ?></p>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="tab-pane fade page-section" id="feature">
                                    <h4 class="content-title">Nearby Places & Features</h4>
                                    <?php if(!empty($nearby_places)): ?>
                                    <div class="row">
                                        <?php foreach($nearby_places as $place): ?>
                                            <?php if(isset($place['title'])): ?>
                                            <div class="col-xl-3 col-md-4 col-sm-6 mb-4">
                                                <div class="feature-card-box">
                                                    <div class="feature-icon">
                                                        <i class="fas fa-map-marker-alt"></i>
                                                    </div>
                                                    <div class="feature-content">
                                                        <h6 class="feature-title"><?php echo htmlspecialchars($place['title']); ?></h6>
                                                        <?php if(isset($place['distance'])): ?>
                                                            <div class="feature-distance">
                                                                <span class="distance-badge">
                                                                    <i class="fas fa-route"></i>
                                                                    <strong><?php echo htmlspecialchars($place['distance']); ?></strong>
                                                                </span>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php else: ?>
                                        <div class="col-12">
                                            <p class="font-roboto">No nearby places available for this property.</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="tab-pane fade page-section ratio3_2" id="gallery">
                                    <h4 class="content-title">gallery (<?php echo count($all_images); ?> images)</h4>
                                    <?php if(!empty($all_images)): ?>
                                    <div class="single-gallery">
                                        <div class="gallery-for">
                                            <?php foreach($all_images as $index => $img): ?>
                                            <div>
                                                <div class="bg-size" style="width: 100%; height: 500px; overflow: hidden;">
                                                    <img src="<?php echo $img; ?>" class="bg-img" alt="<?php echo htmlspecialchars($property->name); ?> - Image <?php echo $index + 1; ?>" loading="lazy"<?php echo image_size_attrs($img); ?> style="width: 100%; height: 100%; object-fit: cover;">
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <?php if(count($all_images) > 1): ?>
                                        <div class="gallery-nav">
                                            <?php foreach($all_images as $index => $img): ?>
                                            <div>
                                                <div style="width: 100%; height: 100px; overflow: hidden;">
                                                    <img src="<?php echo $img; ?>" class="img-fluid" alt="<?php echo htmlspecialchars($property->name); ?> - Thumbnail <?php echo $index + 1; ?>" loading="lazy"<?php echo image_size_attrs($img); ?> style="width: 100%; height: 100%; object-fit: cover;">
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php else: ?>
                                        <p class="font-roboto">No gallery images available.</p>
                                    <?php endif; ?>
                                </div>
                                <?php if($property->video): ?>
                                <div class="tab-pane fade page-section ratio_40" id="video">
                                    <h4 class="content-title">video</h4>
                                    <div class="play-bg-image">
                                        <?php 
                                        $video_thumb = !empty($property->main_image) ? base_url($property->main_image) : base_url('assets/images/property/11.jpg');
                                        ?>
                                        <div class="bg-size">
                                            <img src="<?php echo $video_thumb; ?>" class="bg-img" alt="<?php echo htmlspecialchars($property->name); ?>"<?php echo image_size_attrs($video_thumb); ?>>
                                        </div>
                                        <div class="icon-video">
                                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#videomodal">
                                                <i class="fas fa-play"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                                <?php if($property->floorplan): ?>
                                <div class="tab-pane fade page-section" id="floor_plan">
                                    <h4 class="content-title">Floor plan</h4>
                                    <img src="<?php echo base_url($property->floorplan); ?>" alt="<?php echo htmlspecialchars($property->name); ?> floor plan" class="img-fluid" loading="lazy"<?php echo image_size_attrs($property->floorplan); ?>>
                                </div>
                                <?php endif; ?>
                                <div class="tab-pane fade page-section" id="location-map">
                                    <h4 class="content-title">location</h4>
                                    <iframe title="realestate location" 
                                        src="<?php echo $property->location_url; ?>" 
                                        allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4">
                <div class="left-sidebar sticky-cls single-sidebar">
                    <div class="filter-cards">
                       
                        <div class="advance-card">
                            <h6>Enquiry Form</h6>
                            <div class="category-property">
                                <form id="propertyEnquiryForm">
                                    <input type="hidden" name="property_id" value="<?php echo $property->id; ?>">
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                                    </div>
                                    <div class="form-group">
                                        <input type="email" class="form-control" name="email" placeholder="Email Address" required>
                                    </div>
                                    <div class="form-group">
                                        <input type="tel" class="form-control" name="phone" placeholder="Phone Number" required>
                                    </div>
                                    <div class="form-group">
                                        <textarea placeholder="Message" class="form-control" name="message" rows="3" required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-gradient color-2 btn-block btn-pill">Submit Enquiry</button>
                                    <p class="mt-3 mb-0 font-roboto"><a href="<?php echo base_url('listing'); ?>">Back to the Coimbatore listings</a><br><a href="<?php echo base_url('contact'); ?>">Contact Ananya Homes</a><br><a href="<?php echo base_url('blog/steps-to-book-a-plot-in-coimbatore'); ?>">Read the steps to book a plot</a></p>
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
                                    <p class="mt-2 mb-0 font-roboto"><a href="<?php echo base_url($area_guides[$area_key][0]); ?>"><?php echo htmlspecialchars($area_guides[$area_key][1]); ?></a></p>
                                    <?php endif; ?>
                                    <?php if (isset($property->name) && strcasecmp(trim((string) $property->name), 'Royal Village') === 0): ?>
                                    <p class="mt-2 mb-0 font-roboto"><a href="<?php echo base_url('villa-plots-coimbatore'); ?>">How a villa plot differs from a ready villa</a></p>
                                    <p class="mt-2 mb-0 font-roboto"><a href="<?php echo base_url('blog/low-budget-plots-in-coimbatore'); ?>">Low budget plots in Coimbatore</a>, with the price stored on this record.</p>
                                    <?php endif; ?>
                                    <?php if (!empty($property_faqs)): ?>
                                    <h2 class="mt-4">Questions about this listing</h2>
                                    <?php foreach ($property_faqs as $property_faq): ?>
                                    <h3><?php echo htmlspecialchars($property_faq['q']); ?></h3>
                                    <p class="font-roboto"><?php echo htmlspecialchars($property_faq['a']); ?></p>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- single property end -->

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
// Wait for jQuery to be loaded
(function() {
    function initPropertyDetailScript() {
        if (typeof jQuery === 'undefined') {
            setTimeout(initPropertyDetailScript, 100);
            return;
        }
        
        jQuery(document).ready(function($) {
            // Initialize gallery slider
            function initGallerySlider() {
                if (typeof $.fn.slick === 'undefined') {
                    setTimeout(initGallerySlider, 100);
                    return;
                }
                
                var $galleryFor = $('.gallery-for');
                var $galleryNav = $('.gallery-nav');
                
                if ($galleryFor.length) {
                    // Check if already initialized
                    if ($galleryFor.hasClass('slick-initialized')) {
                        $galleryFor.slick('unslick');
                    }
                    
                    if ($galleryNav.length && $galleryFor.find('div').length > 1) {
                        // Initialize with navigation
                        $galleryFor.slick({
                            slidesToShow: 1,
                            slidesToScroll: 1,
                            arrows: true,
                            fade: true,
                            asNavFor: '.gallery-nav',
                            prevArrow: '<button type="button" class="slick-prev"><i data-feather="chevron-left"></i></button>',
                            nextArrow: '<button type="button" class="slick-next"><i data-feather="chevron-right"></i></button>'
                        });
                        
                        if ($galleryNav.hasClass('slick-initialized')) {
                            $galleryNav.slick('unslick');
                        }
                        
                        $galleryNav.slick({
                            slidesToShow: Math.min(4, $galleryNav.find('div').length),
                            slidesToScroll: 1,
                            asNavFor: '.gallery-for',
                            dots: false,
                            arrows: true,
                            centerMode: false,
                            focusOnSelect: true,
                            prevArrow: '<button type="button" class="slick-prev"><i data-feather="chevron-left"></i></button>',
                            nextArrow: '<button type="button" class="slick-next"><i data-feather="chevron-right"></i></button>',
                            responsive: [
                                {
                                    breakpoint: 768,
                                    settings: {
                                        slidesToShow: Math.min(3, $galleryNav.find('div').length)
                                    }
                                },
                                {
                                    breakpoint: 480,
                                    settings: {
                                        slidesToShow: Math.min(2, $galleryNav.find('div').length)
                                    }
                                }
                            ]
                        });
                    } else {
                        // Single image or no navigation - simple slider
                        if ($galleryFor.find('div').length > 1) {
                            $galleryFor.slick({
                                slidesToShow: 1,
                                slidesToScroll: 1,
                                arrows: true,
                                fade: true,
                                dots: true,
                                prevArrow: '<button type="button" class="slick-prev"><i data-feather="chevron-left"></i></button>',
                                nextArrow: '<button type="button" class="slick-next"><i data-feather="chevron-right"></i></button>'
                            });
                        }
                    }
                    
                    // Reinitialize feather icons after slider
                    setTimeout(function() {
                        if (typeof feather !== 'undefined') {
                            feather.replace();
                        }
                    }, 200);
                }
            }
            
            // Initialize gallery slider when tab is clicked
            $('a[href="#gallery"]').on('shown.bs.tab', function() {
                setTimeout(function() {
                    initGallerySlider();
                }, 300);
            });
            
            // Also initialize on page load if gallery tab is active
            setTimeout(function() {
                if ($('#gallery').hasClass('active')) {
                    initGallerySlider();
                } else {
                    // Initialize anyway for when user clicks the tab
                    // But only if gallery elements exist
                    if ($('.gallery-for').length > 0) {
                        // Don't initialize until tab is shown
                    }
                }
            }, 500);
            
            // Enquiry form submission
            $('#propertyEnquiryForm').on('submit', function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                
                $.ajax({
                    url: '<?php echo base_url("enquiry/save"); ?>',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            alert('Enquiry sent successfully!');
                            $('#propertyEnquiryForm')[0].reset();
                        } else {
                            alert('Error: ' + (response.message || 'Failed to send enquiry'));
                        }
                    },
                    error: function() {
                        alert('Error sending enquiry. Please try again.');
                    }
                });
            });
            
            // Reinitialize feather icons
            setTimeout(function() {
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }
            }, 300);
        });
    }
    initPropertyDetailScript();
})();
</script>

<style>
.feature-card-box {
    background: #fff;
    border: 1px solid #e8e8e8;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.feature-card-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    border-color: #055a57;
}

.feature-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #055a57 0%, #055a57 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
    box-shadow: 0 4px 15px rgba(100, 50, 184, 0.3);
}

.feature-icon i {
    font-size: 24px;
    color: #fff;
}

.feature-content {
    width: 100%;
}

.feature-title {
    font-size: 16px;
    font-weight: 600;
    color: #2c2c2c;
    margin-bottom: 10px;
    line-height: 1.4;
}

.feature-distance {
    margin-top: 8px;
}

.distance-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 14px;
    color: #055a57;
    border: 1px solid #e0e0e0;
    font-weight: 500;
}

.distance-badge i {
    font-size: 12px;
    color: #055a57;
}

.distance-badge strong {
    font-weight: 700;
    color: #055a57;
    font-size: 15px;
}

@media (max-width: 768px) {
    .feature-card-box {
        padding: 15px;
    }
    
    .feature-icon {
        width: 50px;
        height: 50px;
    }
    
    .feature-icon i {
        font-size: 20px;
    }
    
    .feature-title {
        font-size: 14px;
    }
    
    .distance-badge {
        padding: 6px 12px;
        font-size: 12px;
    }
}
</style>
