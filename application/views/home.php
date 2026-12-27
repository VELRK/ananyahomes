<style>
/* Location cards styling */
.location-card-bottom {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.6) 50%, transparent 100%);
    padding: 20px 15px 15px;
    z-index: 2;
}
.location-card-bottom h4 {
    color: #ffffff;
    font-size: 14px;
    font-weight: 500;
    margin: 0 0 5px 0;
    text-shadow: 0 1px 3px rgba(0,0,0,0.5);
}
.location-card-bottom h2 {
    color: #ffffff;
    font-size: 22px;
    font-weight: 600;
    margin: 0;
    text-shadow: 0 1px 3px rgba(0,0,0,0.5);
}

/* Layout-5 Section Styling */
.home-section.layout-5 {
    background-color: rgba(0, 0, 0, 0.6);
    min-height: 600px;
    position: relative;
    display: flex;
    align-items: center;
    padding: 100px 0 120px;
    overflow: hidden;
    margin-bottom: 0;
}

/* Banner Slider Styles */
.banner-slider-wrapper {
    position: relative;
}

.banner-slider-container {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
}

.banner-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center center;
    opacity: 0;
    transition: opacity 1s ease-in-out;
    z-index: 1;
    pointer-events: none;
}

.banner-slide.active {
    opacity: 1;
    z-index: 2;
    pointer-events: none;
}

/* Ensure header is always above banner and clickable */
header.header-1 {
    z-index: 999 !important;
}

header.header-1 .toggle-nav,
header.header-1 .toggle-nav i,
header.header-1 .sidebar-bar {
    position: relative;
    z-index: 1000 !important;
    pointer-events: auto !important;
    cursor: pointer;
}

.banner-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.6);
    background-blend-mode: overlay;
    z-index: 1;
    pointer-events: none;
}

/* Navigation Buttons */
.banner-nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.2);
    border: 2px solid rgba(255, 255, 255, 0.3);
    color: #ffffff;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 100;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    pointer-events: auto;
}

.banner-nav-btn:hover {
    background: rgba(255, 255, 255, 0.3);
    border-color: rgba(255, 255, 255, 0.5);
    transform: translateY(-50%) scale(1.1);
}

.banner-prev {
    left: 20px;
}

.banner-next {
    right: 20px;
}

.banner-nav-btn i {
    font-size: 20px;
}

/* Dots Indicator */
.banner-dots {
    position: absolute;
    bottom: 100px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 10px;
    z-index: 100;
    pointer-events: auto;
}

.banner-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.4);
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid rgba(255, 255, 255, 0.6);
    pointer-events: auto;
}

.banner-dot.active,
.banner-dot:hover {
    background: var(--theme-default, #ff6b6b);
    border-color: var(--theme-default, #ff6b6b);
    transform: scale(1.2);
}

/* Content should be above slider */
.home-section.layout-5 .container-fluid {
    position: relative;
    z-index: 10;
}

.home-section.layout-5 .home-main {
    width: 100%;
    max-width: 90%;
    margin: 0 auto;
}

.home-section.layout-5 .home-content {
    text-align: center;
}

.home-section.layout-5 .home-content h6 {
    color: rgba(255, 255, 255, 0.9);
    font-size: 18px;
    font-weight: 500;
    margin: 20px 0 15px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.home-section.layout-5 .home-content h1 {
    color: #ffffff;
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 24px;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
    line-height: 1.2;
}

.home-section.layout-5 .home-content h1 .typed,
.home-section.layout-5 .home-content .hero-typed .typed {
    color: var(--theme-default, #ff6b6b);
    font-weight: 700;
}

.home-section.layout-5 .home-content .hero-typed {
    color: #ffffff;
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 1.2;
    margin-top: -8px;
    margin-bottom: 20px;
    max-width: none;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
}

.home-section.layout-5 .home-content p {
    color: rgba(255, 255, 255, 0.9);
    font-size: 16px;
    line-height: 1.7;
    margin-bottom: 30px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.home-section.layout-5 .btn-gradient {
    padding: 12px 35px;
    font-size: 16px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-radius: 50px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.home-section.layout-5 .btn-gradient:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.3);
}

.home-section.layout-5 .looking-icons {
    margin-top: 60px;
}

.home-section.layout-5 .looking-icons ul {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    list-style: none;
    padding: 0;
    margin: 0;
}

.home-section.layout-5 .looking-icons ul li {
    border: 2px solid rgba(255, 255, 255, 0.2);
    border-radius: 25px 0;
    transition: all 0.5s ease;
    background-color: transparent;
}

.home-section.layout-5 .looking-icons ul li .looking-icon {
    background-color: transparent;
    padding: 20px 30px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    color: rgba(255, 255, 255, 0.8);
}

.home-section.layout-5 .looking-icons ul li .looking-icon i {
    font-size: 28px;
    margin-bottom: 10px;
    color: rgba(255, 255, 255, 0.8);
    transition: all 0.5s ease;
}

.home-section.layout-5 .looking-icons ul li .looking-icon h6 {
    color: rgba(255, 255, 255, 0.8);
    font-weight: 500;
    margin: 0;
    transition: all 0.5s ease;
}

.home-section.layout-5 .looking-icons ul li:hover {
    border-radius: 0 25px;
    border-color: var(--theme-default, #ff6b6b);
}

.home-section.layout-5 .looking-icons ul li:hover .looking-icon i,
.home-section.layout-5 .looking-icons ul li:hover .looking-icon h6 {
    color: var(--theme-default, #ff6b6b);
}

.home-section.layout-5 .decor-image {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    width: 100%;
    height: auto;
    z-index: 10;
    pointer-events: none;
    line-height: 0;
    overflow: hidden;
}

.home-section.layout-5 .decor-image img {
    width: 100%;
    height: auto;
    display: block;
    max-width: 100%;
    vertical-align: bottom;
    object-fit: fill;
}

/* Responsive Design */
@media (max-width: 768px) {
    .home-section.layout-5 {
        min-height: 500px;
        padding: 60px 0 100px;
    }
    
    .home-section.layout-5 .home-content h1 {
        font-size: 2.5rem;
    }
    
    .home-section.layout-5 .home-content h6 {
        font-size: 16px;
    }
    
    .home-section.layout-5 .home-content p {
        font-size: 14px;
    }
    
    .home-section.layout-5 .btn-gradient {
        padding: 10px 25px;
        font-size: 14px;
    }
    
    .home-section.layout-5 .looking-icons ul li .looking-icon {
        padding: 15px 20px;
    }
    
    .banner-nav-btn {
        width: 40px;
        height: 40px;
    }
    
    .banner-nav-btn i {
        font-size: 16px;
    }
    
    .banner-prev {
        left: 10px;
    }
    
    .banner-next {
        right: 10px;
    }
    
    .banner-dots {
        bottom: 80px;
    }
}

@media (max-width: 576px) {
    .home-section.layout-5 .home-content h1 {
        font-size: 2rem;
    }
    
    .home-section.layout-5 .looking-icons ul {
        gap: 10px;
    }
    
    .home-section.layout-5 .looking-icons ul li .looking-icon {
        padding: 12px 15px;
    }
    
    .home-section.layout-5 .looking-icons ul li .looking-icon i {
        font-size: 24px;
    }
    
    .banner-nav-btn {
        width: 35px;
        height: 35px;
    }
    
    .banner-nav-btn i {
        font-size: 14px;
    }
    
    .banner-dots {
        bottom: 60px;
        gap: 8px;
    }
    
    .banner-dot {
        width: 10px;
        height: 10px;
    }
}
</style>

<section class="home-section layout-5 banner-slider-wrapper">
        <?php if(!empty($banners) && count($banners) > 0): ?>
            <!-- Banner Slider -->
            <div class="banner-slider-container">
                <?php foreach($banners as $index => $banner): ?>
                    <div class="banner-slide <?php echo $index === 0 ? 'active' : ''; ?>" 
                         style="background-image: url('<?php echo base_url($banner->image); ?>');">
                        <div class="banner-overlay"></div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Navigation Buttons -->
            <?php if(count($banners) > 1): ?>
                <button class="banner-nav-btn banner-prev" aria-label="Previous">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="banner-nav-btn banner-next" aria-label="Next">
                    <i class="fas fa-chevron-right"></i>
                </button>
                
                <!-- Dots Indicator -->
                <div class="banner-dots">
                    <?php foreach($banners as $index => $banner): ?>
                        <span class="banner-dot <?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo $index; ?>"></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <!-- Fallback if no banners -->
            <div class="banner-slider-container">
                <div class="banner-slide active" style="background-image: url('<?php echo base_url('assets/images/parallax/3.jpg'); ?>');">
                    <div class="banner-overlay"></div>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-8 col-md-11">
                    <div class="home-main">
                        <div class="home-content">
                            <div>
                                
                                <h6>LOOKING FOR THE RIGHT PROPERTY ? </h6>
                                <h1>Real Estate in Coimbatore by Ananya Homes</h1>
                                <p class="hero-typed" aria-hidden="true">Prime <span class="typed"></span></p>
                                <div class="row">
                                    <div class="col-xl-8">
                                        <p>Ananya Homes is a real estate company in Coimbatore, with its office at Dheeran Arcade on Sathy Road, Ganesapuram. We introduce DTCP-approved layouts and residential projects in Kovilpalayam, Kariyampalayam and Kurumbapalayam. <a href="<?php echo base_url('listing'); ?>">See the plots we're showing now</a>.</p>
                                </div>
                                </div>
                                <a href="<?php echo base_url('listing'); ?>" type="button" class="btn btn-lg btn-gradient btn-pill color-2">Explore Properties  </a>

                                <div class="looking-icons">
                                    <ul>
                                        <li>
                                            <a href="<?php echo base_url('listing'); ?>" class="looking-icon">
                                                <img src="<?php echo base_url('assets/images/new_banner/plot.png'); ?>" alt="Plot" style="width: 32px; height: 32px; object-fit: contain; margin-bottom: 10px; display: block;">
                                                <h6>Plot</h6>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="<?php echo base_url('listing'); ?>" class="looking-icon">
                                                <img src="<?php echo base_url('assets/images/new_banner/villa.png'); ?>" alt="Villa" style="width: 32px; height: 32px; object-fit: contain; margin-bottom: 10px; display: block;">
                                                <h6>Villa</h6>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="<?php echo base_url('listing'); ?>" class="looking-icon">
                                                <img src="<?php echo base_url('assets/images/new_banner/assured.png'); ?>" alt="Assured" style="width: 32px; height: 32px; object-fit: contain; margin-bottom: 10px; display: block;">
                                                <h6>Assured</h6>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="decor-image">
            <img src="<?php echo base_url('assets/images/shape.png'); ?>" alt="" class="img-fluid" style="width: 100%; height: auto; display: block;">
        </div>
    </section>

    <!-- find locations section start -->
    <style>
    /* Make location cards clickable with hover effect */
    .find-cities-link {
        text-decoration: none;
        display: block;
        transition: transform 0.3s ease, opacity 0.3s ease;
    }
    .find-cities-link:hover {
        transform: translateY(-5px);
        opacity: 0.9;
    }
    .find-cities-link:hover .find-cities {
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }
    .find-cities-link .find-cities {
        transition: box-shadow 0.3s ease;
    }
    /* Location card bottom info section */
    .location-card-bottom {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.6) 50%, transparent 100%);
        padding: 20px 15px 15px;
        z-index: 2;
    }
    .location-card-bottom h4 {
        color: #ffffff;
        font-size: 14px;
        font-weight: 500;
        margin: 0 0 5px 0;
        text-shadow: 0 1px 3px rgba(0,0,0,0.5);
    }
    .location-card-bottom h2 {
        color: #ffffff;
        font-size: 22px;
        font-weight: 600;
        margin: 0;
        text-shadow: 0 1px 3px rgba(0,0,0,0.5);
    }
    </style>
    <section class="my-gallery">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="title-1">
                        <span class="label label-gradient color-1">location</span>
                        <h2>Find Properties in These Locations</h2>
                        <hr>
                    </div>
                    <div class="row">
                        <?php if(!empty($locations_with_counts)): ?>
                            <?php 
                            // Removed default_images array - all images come from database now
                            $wow_delays = array('', '200ms', '300ms', '400ms', '500ms', '600ms');
                            $col_classes = array(
                                'col-xl-3 col-lg-4 col-md-5 col-sm-6',  // Small box 1
                                'col-xl-3 col-lg-4 col-md-5 col-sm-6',  // Small box 2
                                'col-xl-6 col-lg-8 col-md-7',            // Large box 1
                                'col-xl-6 col-lg-8 col-md-7',            // Large box 2
                                'col-xl-3 col-lg-4 col-md-5 col-sm-6',  // Small box 3
                                'col-xl-3 col-lg-4 col-md-5 col-sm-6'   // Small box 4
                            );
                            $index = 0;
                            // Default images fallback if database image is not available
                            $default_images = array(
                                'assets/images/property/8.jpg',
                                'assets/images/others/1.jpg',
                                'assets/images/4.jpg',
                                'assets/images/property/6.jpg',
                                'assets/images/banner-image.jpg',
                                'assets/images/property/7.jpg'
                            );
                            foreach($locations_with_counts as $location): 
                                $col_class = isset($col_classes[$index]) ? $col_classes[$index] : 'col-xl-3 col-lg-4 col-md-5 col-sm-6';
                                $wow_delay = isset($wow_delays[$index]) ? $wow_delays[$index] : '';
                                $delay_attr = $wow_delay ? 'data-wow-delay="' . $wow_delay . '"' : '';
                                
                                // Get image from database, fallback to default if not available
                                if (isset($location->image) && !empty($location->image) && trim($location->image) != '') {
                                    // Use image from database
                                    $location_image = base_url($location->image);
                                } else {
                                    // Fallback to default images if database image is empty
                                    $image_index = $index % count($default_images);
                                    $location_image = base_url($default_images[$image_index]);
                                }
                                
                                $property_count = isset($location->property_count) ? $location->property_count : 0;
                                $location_stored = isset($location->location) ? (string) $location->location : '';
                                $location_name = htmlspecialchars(place_label($location_stored), ENT_QUOTES, 'UTF-8');
                            ?>
                        <div class="<?php echo $col_class; ?>">
                            <!-- Same design for all items with image background - Clickable to go to listing page -->
                            <a href="<?php echo base_url('listing?location=' . urlencode($location_stored)); ?>" class="find-cities-link">
                                <div class="find-cities bg-size wow fadeInUp" <?php echo $delay_attr; ?>>
                                    <img src="<?php echo $location_image; ?>" class="bg-img" alt="<?php echo $location_name; ?>"<?php echo image_size_attrs($location_image); ?> loading="lazy">
                                    <div class="citi-overlay1">
                                        <div>
                                            <!-- Overlay content can be kept for hover effect if needed -->
                                        </div>
                                    </div>
                                    <!-- Bottom section with property count and location name -->
                                    <div class="location-card-bottom">
                                        <h4><?php echo $property_count; ?>+ Property</h4>
                                        <h2><?php echo $location_name; ?></h2>
                                    </div>
                                </div>
                            </a>
                        </div>
                            <?php 
                                $index++;
                            endforeach; 
                            ?>
                        <?php else: ?>
                        <!-- Fallback static content if no locations found -->
                        <div class="col-xl-3 col-lg-4 col-md-5 col-sm-6">
                            <div class="find-cities bg-size wow fadeInUp">
                                <img src="<?php echo base_url('assets/images/property/8.jpg'); ?>" class="bg-img" alt="Property location" width="700" height="397" loading="lazy">
                                <div class="citi-overlay">
                                    <div>
                                        <!-- Overlay content -->
                                    </div>
                                </div>
                                <!-- Bottom section with property count and location name -->
                                <div class="location-card-bottom">
                                    <h4>0+ Property</h4>
                                    <h2>No Locations</h2>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- find locations section end -->

    <!-- property section start -->
    <section class="property-section">
        <div class="container">
            <div class="row ratio_55">
                <div class="col">
                    <div class="title-1">
                        <span class="label label-gradient color-1">Sale</span>
                        <h2>Latest For Sale</h2>
                        <hr>
                    </div>
                    <div class="property-2 row column-space color-1">
                        <?php if(!empty($latest_for_sale_properties)): ?>
                            <?php foreach($latest_for_sale_properties as $property): ?>
                                <?php 
                                // Get main image
                                $main_image = !empty($property->main_image) ? base_url($property->main_image) : base_url('assets/images/property/10.jpg');
                                
                                // Parse gallery images
                                $gallery_images = array();
                                $gallery_count = 0;
                                if($property->gallery) {
                                    $gallery_array = json_decode($property->gallery, true);
                                    $gallery_images = is_array($gallery_array) ? $gallery_array : array();
                                    $gallery_count = count($gallery_images);
                                }
                                
                                // Prepare all images for slider
                                $all_images = array($main_image);
                                if(!empty($gallery_images)) {
                                    $all_images = array_merge($all_images, array_map(function($img) {
                                        return base_url($img);
                                    }, $gallery_images));
                                }
                                ?>
                                <div class="col-xl-4 col-md-6 wow fadeInUp">
                                    <div class="property-box">
                                        <div class="property-image">
                                            <div class="property-slider color-1">
                                                <?php foreach($all_images as $img): ?>
                                                <a href="<?php echo base_url(property_public_path($property)); ?>">
                                                    <img src="<?php echo $img; ?>" class="bg-img" alt="<?php echo htmlspecialchars($property->name); ?>"<?php echo image_size_attrs($img); ?> loading="lazy">
                                                </a>
                                                <?php endforeach; ?>
                                            </div>
                                            <div class="labels-left">
                                                <div>
                                                    <span class="label label-shadow"><?php echo ucfirst($property->category); ?></span>
                                              
                                                </div>
                                            </div>
                                            <?php if($gallery_count > 0): ?>
                                            <div class="seen-data">
                                                <i data-feather="camera"></i>
                                                <span><?php echo $gallery_count + 1; ?></span>
                                            </div>
                                            <?php endif; ?>
                                            <div class="overlay-property-box">
                                                <a href="<?php echo base_url(property_public_path($property)); ?>" class="effect-round" data-bs-toggle="tooltip" data-bs-placement="left" title="View Details"> 
                                                    <i data-feather="eye"></i>
                                                </a>
                                                
                                            </div>
                                        </div>

                                        <div class="property-details">
                                            <span class="font-roboto"><?php echo htmlspecialchars($property->city); ?></span>
                                            <a href="<?php echo base_url(property_public_path($property)); ?>">
                                                <h3 style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: block;" title="<?php echo htmlspecialchars($property->name); ?>"><?php echo htmlspecialchars(strlen($property->name) > 30 ? substr($property->name, 0, 30) . '...' : $property->name); ?></h3>
                                            </a>
                                            <h6 class="color-1">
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
                                            </h6>
                                            <p class="font-roboto"><?php echo substr(strip_tags($property->description), 0, 100); ?><?php echo strlen($property->description) > 100 ? '...' : ''; ?></p>
                                            <ul>
                                                <li>Location : <?php echo htmlspecialchars(place_label($property->location)); ?></li>
                                                
                                                <?php if($property->type): ?>
                                                <li>Type : <?php echo htmlspecialchars($property->type); ?></li>
                                                <?php endif; ?>
                                            </ul>
                                            <div class="property-btn d-flex">
                                                <span><?php echo date('M d, Y', strtotime($property->created_at)); ?></span>
                                                <button type="button" class="btn btn-gradient btn-pill color-2 enquiry-btn" data-property-id="<?php echo $property->id; ?>" data-property-name="<?php echo htmlspecialchars($property->name); ?>" data-bs-toggle="modal" data-bs-target="#enquiryModal">Enquiry</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12">
                                <p class="text-center py-5">No latest properties for sale available at the moment.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- property section end -->

    <!-- feature section start -->
    <section class="feature-section feature-bg">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="title-1 text-white">
                        <span class="label label-gradient color-1">Our</span>
                        <h2>Featured Property</h2>
                        <hr>
                    </div>
                    <?php if (!empty($featured_property)): ?>
                    <div class="feature-1 arrow-light">
                        <div>
                            <div class="feature-wrapper">
                                <div class="row">
                                    <div class="col-xl-4 col-lg-3">
                                        <div class="feature-left">
                                            <div class="property-details">
                                                <span class="font-roboto"><?php echo htmlspecialchars($featured_property->city); ?></span>
                                                <a href="<?php echo base_url(property_public_path($featured_property)); ?>" class="mb-3">
                                                    <h3 class="d-flex" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo htmlspecialchars($featured_property->name); ?>">
                                                        <?php echo htmlspecialchars(strlen($featured_property->name) > 25 ? substr($featured_property->name, 0, 25) . '...' : $featured_property->name); ?>
                                                        <?php if(isset($featured_property->is_latest) && $featured_property->is_latest == 1): ?>
                                                            <span><span class="label label-dark label-pill">Latest</span></span>
                                                        <?php endif; ?>
                                                    </h3>
                                                </a>
                                                <h6 class="color-1">
                                                    <?php
                                                    $price_unit = isset($featured_property->price_unit) ? $featured_property->price_unit : 'rupees';
                                                    $display_price = $featured_property->price;
                                                    
                                                    // Convert price from rupees to unit for display
                                                    if ($price_unit == 'lakhs') {
                                                        $display_price = $featured_property->price / 100000;
                                                        echo '₹' . number_format($display_price, 2) . ' Lakhs';
                                                    } elseif ($price_unit == 'crores') {
                                                        $display_price = $featured_property->price / 10000000;
                                                        echo '₹' . number_format($display_price, 2) . ' Crores';
                                                    } else {
                                                        echo '₹' . number_format($featured_property->price, 2);
                                                    }
                                                    ?>
                                                </h6>
                                                <p class="font-roboto"><?php echo substr(strip_tags($featured_property->description), 0, 150); ?><?php echo strlen($featured_property->description) > 150 ? '...' : ''; ?></p>
                                                <ul>
                                                    <li><i class="fas fa-map-marker-alt" aria-hidden="true"></i> Location : <?php echo htmlspecialchars(place_label($featured_property->location)); ?></li>
                                                    <li><i class="fas fa-city" aria-hidden="true"></i> City : <?php echo htmlspecialchars($featured_property->city); ?></li>
                                                    <?php if($featured_property->type): ?>
                                                    <li><i class="fas fa-home" aria-hidden="true"></i> Type : <?php echo htmlspecialchars($featured_property->type); ?></li>
                                                    <?php endif; ?>
                                                </ul>
                                              
                                                <div class="property-btn d-flex">
                                                    <button type="button" onclick="document.location='<?php echo base_url(property_public_path($featured_property)); ?>'" class="btn btn-dashed btn-pill color-1" tabindex="0">Details</button>
                                                    <button type="button" class="btn btn-gradient btn-pill color-2 enquiry-btn" data-property-id="<?php echo $featured_property->id; ?>" data-property-name="<?php echo htmlspecialchars($featured_property->name); ?>" data-bs-toggle="modal" data-bs-target="#enquiryModal">Enquiry</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-8 col-lg-9 order-md">
                                        <div class="feature-image">
                                            <a href="<?php echo base_url(property_public_path($featured_property)); ?>">
                                                <?php 
                                                $featured_image = !empty($featured_property->main_image) ? base_url($featured_property->main_image) : base_url('assets/images/property/10.jpg');
                                                if(empty($featured_property->main_image) && $featured_property->gallery) {
                                                    $gallery_array = json_decode($featured_property->gallery, true);
                                                    if(!empty($gallery_array) && is_array($gallery_array)) {
                                                        $featured_image = base_url($gallery_array[0]);
                                                    }
                                                }
                                                ?>
                                                <img src="<?php echo $featured_image; ?>" class="bg-img" alt="<?php echo htmlspecialchars($featured_property->name); ?>"<?php echo image_size_attrs($featured_image); ?> loading="lazy">
                                            </a>
                                            <h4><?php echo $featured_property->type ? strtoupper($featured_property->type) : 'PROPERTY'; ?></h4>
                                            <span class="box-color"></span>
                                            <span class="signature">
                                                <img src="<?php echo base_url('assets/images/signature/1.png'); ?>" alt="Ananya Homes" width="228" height="151" loading="lazy">
                                            </span>
                                            <span class="label label-white label-lg color-1">Featured</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <!-- feature section end -->

    <!-- banner section start -->
    <section class="banner-section layout1-bg parallax-image">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="title-1">
                        <span class="label label-gradient color-1">Buy</span>
                    </div>
                    <div class="light-bg banner-1">
                        <span class="big-gradient">*</span>
                        <span class="small-white">*</span>
                        <h6>ANANYA HOMES</h6>
                        <h2>Ananya Homes helps you discover premium Plots, villas in prime locations. With verified projects and expert guidance, we make your Property journey simple, secure, and rewarding.</h2>
                        <div class="button-banner">
                            <a href="<?php echo base_url('listing'); ?>" class="btn btn-gradient btn-pill color-1">Submit property</a>
                            <a href="<?php echo base_url('listing'); ?>" class="btn btn-white btn-pill color-1"> <span>Browse property</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- banner section end -->

  

    <style>
        .testimonial-bg .client-slider {
            padding: 20px 42px 34px;
            margin-top: 62px;
            width: min(740px, 94%);
        }
        .testimonial-bg .client-initial,
        .about-people .client-initial {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: Montserrat, "Noto Sans Tamil", sans-serif;
            font-weight: 700;
            font-size: 22px;
            letter-spacing: 0.04em;
            line-height: 1;
            color: var(--ink, #fff);
            background: var(--badge, #055f5c);
            box-shadow: 0 0 0 4px #fff, 0 10px 22px rgba(5, 30, 28, 0.22);
            position: relative;
            z-index: 2;
        }
        .testimonial-bg .client-initial {
            margin: -58px auto 4px;
        }
        .testimonial-bg .client-slider p {
            margin-top: 14px !important;
            margin-bottom: 8px;
            line-height: 1.7 !important;
            font-size: 16.5px !important;
            color: #f7faf9 !important;
        }
        .testimonial-bg .client-slider h6 {
            letter-spacing: 0.22em !important;
            margin: 16px 0 10px !important;
            font-size: 13px !important;
            color: #f3e2b8 !important;
        }
        .testimonial-bg .client-slider .client-rating {
            padding-bottom: 12px;
        }
        .about-people .client-initial {
            width: 72px;
            height: 72px;
            margin-right: 16px;
            flex: 0 0 72px;
        }
        @media (max-width: 767px) {
            .testimonial-bg .client-slider {
                width: 100%;
                padding: 8px 18px 26px;
                margin-top: 48px;
            }
            .testimonial-bg .client-initial {
                width: 72px;
                height: 72px;
                margin-top: -48px;
                font-size: 20px;
            }
            .testimonial-bg .client-slider h6 {
                letter-spacing: 0.12em !important;
                font-size: 12px !important;
            }
            .testimonial-bg .client-slider p {
                font-size: 15.5px !important;
                line-height: 1.65 !important;
                margin-top: 8px !important;
            }
        }
    </style>
    <!-- testimonial section start -->
    <section class="testimonial-bg">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="title-1 text-white">
                        <span class="label label-gradient color-1">Our</span>
                        <h2>Happy clients</h2>
                        <hr>
                    </div>
                    <div class="testimonial-2 arrow-light">
                        <div>
                            <div class="client-slider light-bg">
                                <span class="client-initial" style="--badge:#055f5c;--ink:#ffffff;" aria-hidden="true">RA</span>
                                <p>Working with Ananya Homes has been an excellent experience from start to finish. Their team made everything clear and simple, and they supported us at every step. We felt confident in our decision — especially with the project quality, layout planning, and attention to detail.</p>
                                <h6>Plot Buyer</h6>
                                <ul class="client-rating">
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                </ul>
                                <a href="<?php echo base_url('contact'); ?>"><span class="label label-white label-lg label-pill"><span class="gradient-1">R. Anand Kumar</span></span></a>
                            </div>
                        </div>
                        <div>
                            <div class="client-slider light-bg">
                                <span class="client-initial" style="--badge:#0c7c74;--ink:#ffffff;" aria-hidden="true">SK</span>
                                <p>I'm truly impressed with the service from Ananya Homes. They guided us with complete transparency, kept us updated, and made the whole process stress-free. The location and planning of the plotted development were better than we expected.</p>
                                <h6>Home Builder</h6>
                                <ul class="client-rating">
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                </ul>
                                <a href="<?php echo base_url('contact'); ?>"><span class="label label-white label-lg label-pill"><span class="gradient-1">S. Kavitha</span></span></a>
                            </div>
                        </div>
                        <div>
                            <div class="client-slider light-bg">
                                <span class="client-initial" style="--badge:#f0b429;--ink:#1c2d3a;" aria-hidden="true">KN</span>
                                <p>Ananya Homes made buying land a smooth and trustworthy experience. They helped us choose the right plot, explained approvals clearly, and ensured nothing was left unclear. I highly recommend them for anyone looking to invest or build.</p>
                                <h6>Investor</h6>
                                <ul class="client-rating">
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                </ul>
                                <a href="<?php echo base_url('contact'); ?>"><span class="label label-white label-lg label-pill"><span class="gradient-1">K. Naveen</span></span></a>
                            </div>
                        </div>
                        <div>
                            <div class="client-slider light-bg">
                                <span class="client-initial" style="--badge:#14685f;--ink:#ffffff;" aria-hidden="true">MA</span>
                                <p>From the first enquiry to the final booking, Ananya Homes was professional and responsive. Their team answered all our questions, arranged site visits, and made sure we felt secure about our purchase. We're very satisfied with the service.</p>
                                <h6>Plot Owner</h6>
                                <ul class="client-rating">
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                </ul>
                                <a href="<?php echo base_url('contact'); ?>"><span class="label label-white label-lg label-pill"><span class="gradient-1">M. Anitha</span></span></a>
                            </div>
                        </div>
                        <div>
                            <div class="client-slider light-bg">
                                <span class="client-initial" style="--badge:#c9862a;--ink:#1c2d3a;" aria-hidden="true">PS</span>
                                <p>Thank you, Ananya Homes, for providing such friendly and reliable support. Their team genuinely listened to our needs and helped us find the perfect location. The development quality and neighbourhood surroundings exceeded our expectations.</p>
                                <h6>Plot Buyer</h6>
                                <ul class="client-rating">
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                </ul>
                                <a href="<?php echo base_url('contact'); ?>"><span class="label label-white label-lg label-pill"><span class="gradient-1">P. Sathish</span></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- testimonial section end -->



    <!-- questions before you visit start -->
    <section class="ah-section is-cream">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-lg-5">
                    <span class="ah-eyebrow">Plan your visit</span>
                    <h2 class="ah-h2">Questions before you visit</h2>
                    <p class="ah-lead">Come and see the plots with us. Here is where to find us and how to reach us.</p>
                    <p class="ah-lead">Planning to build your own house? Our guide to <a href="<?php echo base_url('villa-plots-coimbatore'); ?>">villa plot sites in Coimbatore</a> explains how a plot for a villa differs from a ready-built villa, and shows Royal Village in Kovilpalayam, the layout you can walk with us.</p>
                    <div class="ah-side-card">
                        <ul class="ah-contact-lines">
                            <li><i class="fas fa-map-marker-alt"></i><span>No. 1/359D, Dheeran Arcade, Sathy Road (opposite LGB), Ganesapuram, Coimbatore 641107</span></li>
                            <li><i class="fas fa-phone-alt"></i><span><a href="tel:+919363429797">+91 93634 29797</a><br><a href="tel:+919944336364">+91 99443 36364</a></span></li>
                        </ul>
                        <div class="ah-btn-row">
                            <a class="ah-btn ah-btn-primary" href="tel:+919363429797"><i class="fas fa-phone-alt"></i> Call now</a>
                            <a class="ah-btn ah-btn-wa" href="https://wa.me/919944336364" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="ah-faq">
                        <details open>
                            <summary><span class="ah-q">Q</span><h3>Where is Ananya Homes?</h3></summary>
                            <div class="ah-a"><p>The office is at No. 1/359D, Dheeran Arcade, Sathy Road (opposite LGB), Ganesapuram, Coimbatore 641107. The map in the footer opens the same place.</p></div>
                        </details>
                        <details>
                            <summary><span class="ah-q">Q</span><h3>Which numbers can I call?</h3></summary>
                            <div class="ah-a"><p>Call <a href="tel:+919363429797">+91 93634 29797</a> or <a href="tel:+919944336364">+91 99443 36364</a>. Both numbers are also on the <a href="<?php echo base_url('contact'); ?>">contact page</a> and in the footer.</p></div>
                        </details>
                        <details>
                            <summary><span class="ah-q">Q</span><h3>Where do I see the plots that are published now?</h3></summary>
                            <div class="ah-a"><p>Open the listings page for the current projects, then the area pages for Kovilpalayam, Kariyampalayam and Kurumbapalayam if you want the locality notes beside them.</p></div>
                        </details>
                    </div>
                </div>
            </div>
            <h3 class="ah-h3 mt-5">Start with the Coimbatore listings</h3>
            <ul class="ah-link-grid">
                <li><a class="ah-link-card" href="<?php echo base_url('listing'); ?>"><span class="ah-ico"><i class="fas fa-th-large"></i></span><span><strong>Coimbatore listings</strong><span class="ah-sub">Current projects we are showing</span></span></a></li>
                <li><a class="ah-link-card" href="<?php echo base_url('plots-in-kovilpalayam'); ?>"><span class="ah-ico"><i class="fas fa-map-marker-alt"></i></span><span><strong>Plots in Kovilpalayam</strong><span class="ah-sub">Projects and locality notes</span></span></a></li>
                <li><a class="ah-link-card" href="<?php echo base_url('plots-in-kariyampalayam'); ?>"><span class="ah-ico"><i class="fas fa-map-marker-alt"></i></span><span><strong>Plots in Kariyampalayam</strong><span class="ah-sub">Projects and locality notes</span></span></a></li>
                <li><a class="ah-link-card" href="<?php echo base_url('plots-in-kurumbapalayam'); ?>"><span class="ah-ico"><i class="fas fa-map-marker-alt"></i></span><span><strong>Plots in Kurumbapalayam</strong><span class="ah-sub">Projects and locality notes</span></span></a></li>
                <li><a class="ah-link-card" href="<?php echo base_url('blog/plot-prices-in-coimbatore'); ?>"><span class="ah-ico"><i class="fas fa-chart-line"></i></span><span><strong>How plot prices vary by area</strong><span class="ah-sub">Guide</span></span></a></li>
                <li><a class="ah-link-card" href="<?php echo base_url('blog/low-budget-plots-in-coimbatore'); ?>"><span class="ah-ico"><i class="fas fa-wallet"></i></span><span><strong>Low budget plots in Coimbatore</strong><span class="ah-sub">Guide</span></span></a></li>
                <li><a class="ah-link-card" href="<?php echo base_url('blog/steps-to-book-a-plot-in-coimbatore'); ?>"><span class="ah-ico"><i class="fas fa-clipboard-check"></i></span><span><strong>The steps to book a plot</strong><span class="ah-sub">Guide</span></span></a></li>
            </ul>
        </div>
    </section>
    <!-- questions before you visit end -->

    <!--our new offer section start -->
    <section class="offer-section banner-section layout1-bg slick-between ">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="title-1 text-white">
                        <span class="label label-gradient color-1">New Offer</span>
                        <h2>Our New Offer</h2>
                        <hr>
                    </div>
                    <div class="offer-slider">
                        <div>
                            <div class="offer-wrapper">
                                <div class="media">
                                    <div class="offer-icon">
                                        <img src="<?php echo base_url('assets/images/others/icon-1.png'); ?>" alt="Ananya Homes" width="66" height="66" loading="lazy">
                                    </div>
                                    <div class="media-body">
                                        <h6>ANANYA HOMES</h6>
                                        <p>Looking for Your Dream Plot or Villa?
                                        Explore DTCP-approved plots and premium residential projects by Ananya Homes, designed for comfortable living and smart investment. Our projects are located in fast-growing areas with excellent connectivity and future value.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="offer-wrapper">
                                <div class="media">
                                    <div class="offer-icon">
                                        <img src="<?php echo base_url('assets/images/others/icon-2.png'); ?>" alt="Ananya Homes" width="64" height="64" loading="lazy">
                                    </div>
                                    <div class="media-body">
                                        <h6>ANANYA HOMES</h6>
                                        <p>Find the Perfect Property with Confidence
                                        From gated community plots to thoughtfully planned residential developments, Ananya Homes offers quality, transparency, and trust. Discover properties that match your lifestyle and long-term goals.</p>
                                    </div>
                                </div>
                            </div>
                        </div>                        
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--our new offer section end -->

    <!-- brand 2 start -->
    <section class="small-section">
        <div class="container">
            <div class="row">
                <div class="col">
                <div class="title-1 text-white">
                        <span class="label label-gradient color-1">
                            Trusted by
                        </span>
                        <h2></h2>
                        <hr>
                    </div>
                    <div class="slide-1 brand-slider">
                        <div>
                            <a href="javascript:void(0)" class="logo-box">
                                <img src="<?php echo base_url('assets/images/brand/1.png'); ?>" alt="" class="img-fluid" width="224" height="67" loading="lazy">
                            </a>
                        </div>
                        <div>
                            <a href="javascript:void(0)" class="logo-box">
                                <img src="<?php echo base_url('assets/images/brand/2.png'); ?>" alt="" class="img-fluid" width="224" height="67" loading="lazy">
                            </a>
                        </div>                      
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- brand 2 end -->

<!-- Enquiry Modal -->
<div class="modal fade ah-modal" id="enquiryModal" tabindex="-1" aria-labelledby="enquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="enquiryModalLabel">Property Enquiry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="homeEnquiryForm" class="ah-form">
                    <input type="hidden" name="property_id" id="modal_property_id" value="">
                    <div class="form-group mb-3">
                        <label class="form-label">Property Name</label>
                        <input type="text" class="form-control" id="modal_property_name" readonly>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Your Name <span class="req">*</span></label>
                        <input type="text" class="form-control" name="name" placeholder="Enter your name" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Email Address <span class="req">*</span></label>
                        <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" name="phone" placeholder="Enter your phone number">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Message <span class="req">*</span></label>
                        <textarea class="form-control" name="message" rows="4" placeholder="Enter your message" required></textarea>
                    </div>
                    <div class="ah-modal-actions">
                        <button type="button" class="ah-cancel" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="ah-submit">Submit Enquiry</button>
                    </div>
                    <p class="ah-form-note">Or call <a href="tel:+919363429797">+91 93634 29797</a> / <a href="tel:+919944336364">+91 99443 36364</a></p>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Wait for jQuery and all scripts to be loaded
(function() {
    function initHomeScript() {
        if (typeof jQuery === 'undefined') {
            setTimeout(initHomeScript, 100);
            return;
        }
        
        jQuery(document).ready(function($) {
            // Banner Slider Functionality
            var currentSlide = 0;
            var slides = $('.banner-slide');
            var totalSlides = slides.length;
            var autoSlideInterval = null;
            var autoSlideDelay = 5000; // 5 seconds
            var isPaused = false;
            
            function showSlide(index) {
                if (totalSlides === 0) return;
                
                // Remove active class from all slides and dots
                slides.removeClass('active');
                $('.banner-dot').removeClass('active');
                
                // Add active class to current slide and dot
                slides.eq(index).addClass('active');
                $('.banner-dot').eq(index).addClass('active');
                
                currentSlide = index;
            }
            
            function nextSlide() {
                if (totalSlides > 1) {
                    var next = (currentSlide + 1) % totalSlides;
                    showSlide(next);
                }
            }
            
            function prevSlide() {
                if (totalSlides > 1) {
                    var prev = (currentSlide - 1 + totalSlides) % totalSlides;
                    showSlide(prev);
                }
            }
            
            function startAutoSlide() {
                // Clear any existing interval first
                stopAutoSlide();
                
                if (totalSlides > 1 && !isPaused) {
                    autoSlideInterval = setInterval(function() {
                        if (!isPaused) {
                            nextSlide();
                        }
                    }, autoSlideDelay);
                }
            }
            
            function stopAutoSlide() {
                if (autoSlideInterval) {
                    clearInterval(autoSlideInterval);
                    autoSlideInterval = null;
                }
            }
            
            // Initialize slider
            function initBannerSlider() {
                // Re-check slides in case they weren't loaded yet
                slides = $('.banner-slide');
                totalSlides = slides.length;
                
                if (totalSlides > 0) {
                    // Show first slide
                    showSlide(0);
                    
                    // Start auto-slide after a short delay (only if more than 1 slide)
                    if (totalSlides > 1) {
                        setTimeout(function() {
                            startAutoSlide();
                        }, 2000);
                    }
                    
                    // Previous button
                    $('.banner-prev').off('click').on('click', function(e) {
                        e.preventDefault();
                        stopAutoSlide();
                        prevSlide();
                        isPaused = false;
                        setTimeout(function() {
                            startAutoSlide();
                        }, 100);
                    });
                    
                    // Next button
                    $('.banner-next').off('click').on('click', function(e) {
                        e.preventDefault();
                        stopAutoSlide();
                        nextSlide();
                        isPaused = false;
                        setTimeout(function() {
                            startAutoSlide();
                        }, 100);
                    });
                    
                    // Dot navigation
                    $('.banner-dot').off('click').on('click', function(e) {
                        e.preventDefault();
                        stopAutoSlide();
                        var slideIndex = parseInt($(this).data('slide')) || 0;
                        showSlide(slideIndex);
                        isPaused = false;
                        setTimeout(function() {
                            startAutoSlide();
                        }, 100);
                    });
                    
                    // Pause on hover
                    $('.banner-slider-wrapper').off('mouseenter mouseleave')
                        .on('mouseenter', function() {
                            isPaused = true;
                            stopAutoSlide();
                        })
                        .on('mouseleave', function() {
                            isPaused = false;
                            startAutoSlide();
                        });
                }
            }
            
            // Initialize slider
            initBannerSlider();
            
            // Re-initialize on window load as backup
            $(window).on('load', function() {
                setTimeout(function() {
                    initBannerSlider();
                }, 500);
            });
            
            // Ensure Typed.js is initialized after all scripts are loaded
            $(window).on('load', function() {
                setTimeout(function() {
                    if (typeof $.fn.typed !== 'undefined' && $('.typed').length > 0) {
                        var $typedElement = $('.typed');
                        
                        // Check if typed is already initialized
                        if (!$typedElement.data('typed')) {
                            // Initialize typed animation if not already done
                            $typedElement.typed({
                                strings: ["plots for best investments ?"],
                                typeSpeed: 120,
                                backSpeed: 30,
                                showCursor: false,
                                loop: true,
                                cursorChar: "|",
                                contentType: 'html'
                            });
                        }
                    }
                }, 300);
            });
            
            // Enquiry modal - Set property data when button is clicked
            $('.enquiry-btn').on('click', function() {
                var propertyId = $(this).data('property-id');
                var propertyName = $(this).data('property-name');
                $('#modal_property_id').val(propertyId);
                $('#modal_property_name').val(propertyName);
            });
            
            // Enquiry form submission
            $('#homeEnquiryForm').on('submit', function(e) {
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
                            $('#homeEnquiryForm')[0].reset();
                            $('#enquiryModal').modal('hide');
                        } else {
                            alert('Error: ' + (response.message || 'Failed to send enquiry'));
                        }
                    },
                    error: function() {
                        alert('Error sending enquiry. Please try again.');
                    }
                });
            });
        });
    }
    initHomeScript();
})();
</script>