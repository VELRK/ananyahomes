  <!-- breadcrumb start -->
  <section class="breadcrumb-section p-0">
        <img src="<?php echo base_url('assets/images/areas/banner.webp'); ?>?v=2" class="bg-img img-fluid" alt="Open residential plots with internal roads and coconut palms" width="1280" height="720">
        <div class="container">
            <div class="breadcrumb-content">
                <div>
                    <h1>Plots for Sale in Coimbatore | DTCP Approved Plots &amp; Villas</h1>
                    <p class="mb-2"><a href="<?php echo base_url('blog'); ?>" style="color: rgba(255,255,255,0.9);">Read the blog</a></p>
                    <nav aria-label="breadcrumb" class="theme-breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Plots for Sale in Coimbatore</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb end -->

<style>
/* Fix property card image height consistency */
.property-section .property-box .property-image {
    height: 280px;
    overflow: hidden;
    position: relative;
}

.property-section .property-box .property-image .property-slider {
    height: 100%;
    width: 100%;
}

.property-section .property-box .property-image .property-slider > div {
    height: 280px;
    width: 100%;
    overflow: hidden;
}

.property-section .property-box .property-image .property-slider img.bg-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

/* For slick initialized sliders */
.property-section .property-box .property-image .property-slider.slick-initialized .slick-slide {
    height: 280px;
}

.property-section .property-box .property-image .property-slider.slick-initialized .slick-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

/* Ensure single images also have same height */
.property-section .property-box .property-image .property-slider > div:only-child {
    height: 280px;
}

/* Make filter always visible - no click needed */
.filter-bottom-content {
    display: block !important;
    visibility: visible !important;
    position: relative !important;
    top: auto !important;
    left: auto !important;
    margin-top: 20px;
    margin-bottom: 30px;
    padding: 20px;
    border-radius: 8px;
}

/* Add proper spacing for properties container after filter */
#propertiesContainer {
    margin-top: 20px;
    position: relative;
    z-index: 0;
}

/* Ensure filter panel has proper spacing */
.property-grid-3 .filter-panel {
    margin-bottom: 0;
}

/* Mobile View Design Fixes */
@media (max-width: 991px) {
    /* Filter section mobile fixes */
    .filter-bottom-content {
        padding: 12px !important;
        margin-top: 10px !important;
        margin-bottom: 15px !important;
        max-width: 100% !important;
        width: 100% !important;
        position: relative !important;
        left: auto !important;
        right: auto !important;
        height: auto !important;
        max-height: none !important;
    }
    
    .filter-bottom-content .row {
        margin: 0 !important;
        display: flex !important;
        flex-wrap: wrap !important;
    }
    
    .filter-bottom-content .row > div {
        margin-bottom: 10px !important;
        padding: 0 5px;
        flex: 0 0 50% !important;
        max-width: 50% !important;
        width: 50% !important;
    }
    
    .filter-bottom-content .row > div.col-12 {
        flex: 0 0 100% !important;
        max-width: 100% !important;
        width: 100% !important;
    }
    
    /* Price range on its own line in mobile - 4th column */
    .filter-bottom-content .row > div.col-lg-3:nth-child(4),
    .filter-bottom-content .row > div:last-child:not(.col-12) {
        flex: 0 0 100% !important;
        max-width: 100% !important;
        width: 100% !important;
    }
    
    .filter-bottom-content .dropdown {
        width: 100%;
        margin-bottom: 8px;
    }
    
    .filter-bottom-content .dropdown-toggle {
        width: 100%;
        text-align: left;
        padding: 8px 12px !important;
        font-size: 13px;
        min-height: auto;
    }
    
    .filter-bottom-content .price-range {
        width: 100%;
        margin-bottom: 8px;
        padding: 8px 0;
    }
    
    .filter-bottom-content .price-range label {
        font-size: 12px;
        margin-bottom: 8px;
        display: block;
        font-weight: 600;
        color: #333;
    }
    
    .filter-bottom-content #amount {
        font-size: 12px;
        margin-bottom: 10px;
        display: block;
        width: 100%;
        padding: 6px 8px;
        background-color: #f8f9fa;
        border-radius: 4px;
        text-align: center;
        border: 1px solid #e0e0e0;
        color: #333;
        font-weight: 600;
        word-break: break-word;
        overflow-wrap: break-word;
    }
    
    .filter-bottom-content #slider-range {
        margin: 10px 0 5px 0;
        height: 8px;
        width: 100%;
        position: relative;
    }
    
    .filter-bottom-content #slider-range .ui-slider-handle {
        width: 18px !important;
        height: 18px !important;
        top: -6px !important;
        border-radius: 50%;
        border: 2px solid #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    
    .filter-bottom-content #slider-range .ui-slider-range {
        height: 8px;
    }
    
    .filter-bottom-content .col-12.text-end {
        text-align: center !important;
        margin-top: 10px !important;
        padding: 0 5px;
        display: flex !important;
        flex-direction: row !important;
        gap: 8px;
        justify-content: center;
        align-items: center;
    }
    
    .filter-bottom-content #searchBtn,
    .filter-bottom-content #resetBtn {
        width: 48% !important;
        margin: 0 !important;
        padding: 8px 12px;
        font-size: 13px;
        display: inline-block;
        flex: 0 0 48%;
    }
    
    /* Filter panel mobile */
    .filter-panel .top-panel {
        padding: 10px 0;
    }
    
    .filter-panel .grid-list-filter {
        flex-direction: column;
        gap: 10px;
    }
    
    .filter-panel .grid-list-filter li {
        width: 100%;
        margin: 0 !important;
    }
    
    .filter-panel .grid-list-filter li .filter-bottom-title {
        width: 100%;
        padding: 10px 15px !important;
    }
    
    .filter-panel .grid-list-filter li .dropdown {
        width: 100%;
    }
    
    .filter-panel .grid-list-filter li .dropdown-toggle {
        width: 100%;
        padding: 10px 15px !important;
    }
    
    /* Properties container mobile */
    #propertiesContainer {
        margin-top: 15px !important;
    }
    
    #propertiesContainer .col-xl-4 {
        margin-bottom: 20px;
    }
    
    /* Property cards mobile */
    .property-section .property-box {
        margin-bottom: 20px;
    }
    
    .property-section .property-box .property-image {
        height: 220px !important;
    }
    
    .property-section .property-box .property-image .property-slider > div {
        height: 220px !important;
    }
    
    .property-section .property-box .property-image .property-slider.slick-initialized .slick-slide {
        height: 220px !important;
    }
    
    .property-section .property-box .property-details {
        padding: 15px !important;
    }
    
    .property-section .property-box .property-details h3 {
        font-size: 18px;
        margin-bottom: 8px;
    }
    
    .property-section .property-box .property-details h6 {
        font-size: 20px;
        margin-bottom: 10px;
    }
    
    .property-section .property-box .property-details p {
        font-size: 13px;
        margin-bottom: 10px;
    }
    
    .property-section .property-box .property-details ul {
        font-size: 12px;
        margin-bottom: 10px;
    }
    
    .property-section .property-box .property-btn {
        flex-direction: column;
        gap: 10px;
        align-items: stretch;
    }
    
    .property-section .property-box .property-btn .btn {
        width: 100%;
        margin: 0;
    }
    
    /* Close filter button mobile */
    .filter-bottom-content h6.d-lg-none {
        margin-bottom: 10px;
        padding-bottom: 8px;
        border-bottom: 1px solid #eee;
        font-size: 13px;
    }
    
    .filter-bottom-content .close-filter-bottom {
        font-size: 13px;
        padding: 4px 8px;
    }
    
    /* Prevent full width sidebar on mobile */
    .filter-bottom-content.left-sidebar {
        position: relative !important;
        left: auto !important;
        width: 100% !important;
        max-width: 100% !important;
        height: auto !important;
        max-height: none !important;
        overflow: visible !important;
    }
}

@media (max-width: 767px) {
    /* Extra small mobile fixes */
    .filter-bottom-content {
        padding: 10px !important;
        margin-top: 8px !important;
        margin-bottom: 12px !important;
    }
    
    .filter-bottom-content .row > div {
        margin-bottom: 8px !important;
        padding: 0 3px;
        flex: 0 0 50% !important;
        max-width: 50% !important;
        width: 50% !important;
    }
    
    .filter-bottom-content .row > div.col-12 {
        flex: 0 0 100% !important;
        max-width: 100% !important;
        width: 100% !important;
    }
    
    /* Price range on its own line in mobile - 4th column */
    .filter-bottom-content .row > div.col-lg-3:nth-child(4),
    .filter-bottom-content .row > div:last-child:not(.col-12) {
        flex: 0 0 100% !important;
        max-width: 100% !important;
        width: 100% !important;
    }
    
    .filter-bottom-content .dropdown-toggle {
        padding: 7px 10px !important;
        font-size: 12px;
    }
    
    .filter-bottom-content .price-range {
        padding: 6px 0;
    }
    
    .filter-bottom-content .price-range label {
        font-size: 11px;
        margin-bottom: 6px;
    }
    
    .filter-bottom-content #amount {
        font-size: 11px;
        padding: 5px 6px;
        margin-bottom: 8px;
    }
    
    .filter-bottom-content #slider-range {
        margin: 8px 0 4px 0;
        height: 6px;
    }
    
    .filter-bottom-content #slider-range .ui-slider-handle {
        width: 16px !important;
        height: 16px !important;
        top: -5px !important;
    }
    
    .filter-bottom-content #slider-range .ui-slider-range {
        height: 6px;
    }
    
    .filter-bottom-content .col-12.text-end {
        gap: 6px;
    }
    
    .filter-bottom-content #searchBtn,
    .filter-bottom-content #resetBtn {
        width: 48% !important;
        margin: 0 !important;
        padding: 7px 10px;
        font-size: 12px;
        flex: 0 0 48%;
    }
    
    .property-section .property-box .property-image {
        height: 200px !important;
    }
    
    .property-section .property-box .property-image .property-slider > div {
        height: 200px !important;
    }
    
    .property-section .property-box .property-image .property-slider.slick-initialized .slick-slide {
        height: 200px !important;
    }
    
    .property-section .container {
        padding-left: 10px;
        padding-right: 10px;
    }
    
    .filter-panel .grid-list-filter li .filter-bottom-title h6 {
        font-size: 14px;
    }
}

@media (max-width: 767px) {
    /* Phones: keep the intro, guide and FAQ text clear of the floating WhatsApp and call buttons on the right. */
    .ah-intro p,
    .ah-intro .ah-h2,
    #buying-guide .ah-copy p,
    #buying-guide .ah-h2,
    #buying-guide .ah-h3,
    #buying-guide .ah-faq summary,
    #buying-guide .ah-faq .ah-a,
    #buying-guide .ah-side-card p { padding-right: 72px; }
    #buying-guide .ah-link-card { padding-right: 64px; }
}

@media (max-width: 575px) {
    /* Very small mobile fixes */
    .filter-bottom-content {
        padding: 8px !important;
        margin-top: 5px !important;
        margin-bottom: 10px !important;
    }
    
    .filter-bottom-content .row > div {
        margin-bottom: 6px !important;
        padding: 0 2px;
        flex: 0 0 50% !important;
        max-width: 50% !important;
        width: 50% !important;
    }
    
    .filter-bottom-content .row > div.col-12 {
        flex: 0 0 100% !important;
        max-width: 100% !important;
        width: 100% !important;
    }
    
    /* Price range on its own line in mobile - 4th column */
    .filter-bottom-content .row > div.col-lg-3:nth-child(4),
    .filter-bottom-content .row > div:last-child:not(.col-12) {
        flex: 0 0 100% !important;
        max-width: 100% !important;
        width: 100% !important;
    }
    
    .filter-bottom-content .dropdown-toggle {
        padding: 6px 8px !important;
        font-size: 11px;
    }
    
    .filter-bottom-content .price-range {
        padding: 5px 0;
    }
    
    .filter-bottom-content .price-range label {
        font-size: 10px;
        margin-bottom: 5px;
    }
    
    .filter-bottom-content #amount {
        font-size: 10px;
        padding: 4px 5px;
        margin-bottom: 6px;
        line-height: 1.3;
    }
    
    .filter-bottom-content #slider-range {
        margin: 6px 0 3px 0;
        height: 5px;
    }
    
    .filter-bottom-content #slider-range .ui-slider-handle {
        width: 14px !important;
        height: 14px !important;
        top: -4.5px !important;
    }
    
    .filter-bottom-content #slider-range .ui-slider-range {
        height: 5px;
    }
    
    .filter-bottom-content .col-12.text-end {
        gap: 4px;
    }
    
    .filter-bottom-content #searchBtn,
    .filter-bottom-content #resetBtn {
        width: 48% !important;
        margin: 0 !important;
        padding: 6px 8px;
        font-size: 11px;
        flex: 0 0 48%;
    }
    
    .property-section .property-box .property-image {
        height: 180px !important;
    }
    
    .property-section .property-box .property-image .property-slider > div {
        height: 180px !important;
    }
    
    .property-section .property-box .property-image .property-slider.slick-initialized .slick-slide {
        height: 180px !important;
    }
    
    .property-section .property-box .property-details {
        padding: 12px !important;
    }
    
    .property-section .property-box .property-details h3 {
        font-size: 16px;
    }
    
    .property-section .property-box .property-details h6 {
        font-size: 18px;
    }
}
</style>

    <style>
    /* Clip the listing row's 2px of empty side padding on mobile without moving its content. */
    @media (max-width:575px){
      .property-section > .container{overflow-x:clip}
    }
    </style>
    <!-- property grid start -->
    <section class="property-section">
        <div class="container">
            <div class="row ratio_55">
                <div class="col-12 property-grid-3">
                    <div class="filter-panel tab-top-panel">
                        <div class="top-panel">
                            <!-- <div class="filters respon-filter-content filter-button-group">
                                <ul>
                                    <li class="active" data-filter="*"><span>All Property</span></li>
                                    <li data-filter=".sale"><span>For Sale</span></li>
                                    <li data-filter=".rent"><span>For rent</span></li>
                                </ul>
                            </div> -->
                            <ul class="grid-list-filter">
                                <!-- <li>
                                    <div class="filter-bottom-title">
                                        <h6 class="mb-0 font-roboto">Advance search <i data-feather="align-center"
                                                class="float-end ms-2"></i></h6>
                                    </div>
                                </li> -->
                                <li>
                                    <div class="dropdown">
                                        <span class="dropdown-toggle font-rubik" data-bs-toggle="dropdown" id="sortDropdown">
                                            <span id="sortText">Sort by Newest</span> <i class="fas fa-angle-down ms-lg-3 ms-2"></i>
                                        </span>
                                        <div class="dropdown-menu text-start">
                                            <a class="dropdown-item sort-option" href="javascript:void(0)" data-sort="newest">Sort by Newest</a>
                                            <a class="dropdown-item sort-option" href="javascript:void(0)" data-sort="oldest">Sort by Oldest</a>
                                            <a class="dropdown-item sort-option" href="javascript:void(0)" data-sort="featured">Sort by Featured</a>
                                            <a class="dropdown-item sort-option" href="javascript:void(0)" data-sort="latest">Sort by Latest</a>
                                            <a class="dropdown-item sort-option" href="javascript:void(0)" data-sort="price_low">Sort by Price (Low to High)</a>
                                            <a class="dropdown-item sort-option" href="javascript:void(0)" data-sort="price_high">Sort by Price (High to Low)</a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="left-sidebar filter-bottom-content">
                        <!-- <h6 class="d-lg-none d-block text-end"><a href="javascript:void(0)"
                                class="close-filter-bottom">Close filter</a></h6> -->
                        <div class="row">
                            <div class="col-lg-3">
                                <div class="dropdown">
                                    <span class="dropdown-toggle font-rubik" data-bs-toggle="dropdown" id="categoryDropdown">
                                        <span id="categoryText">Category</span> <i class="fas fa-angle-down"></i>
                                    </span>
                                    <div class="dropdown-menu text-start">
                                        <a class="dropdown-item filter-option" href="javascript:void(0)" data-filter="category" data-value="">All Categories</a>
                                        <?php foreach($categories as $cat): ?>
                                            <a class="dropdown-item filter-option" href="javascript:void(0)" data-filter="category" data-value="<?php echo htmlspecialchars($cat->category); ?>">
                                                <?php echo htmlspecialchars($cat->category); ?>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <input type="hidden" id="filterCategory" value="">
                            </div>
                            <div class="col-lg-3">
                                <div class="dropdown">
                                    <span class="dropdown-toggle font-rubik" data-bs-toggle="dropdown" id="cityDropdown">
                                        <span id="cityText">City</span> <i class="fas fa-angle-down"></i>
                                    </span>
                                    <div class="dropdown-menu text-start">
                                        <a class="dropdown-item filter-option" href="javascript:void(0)" data-filter="city" data-value="">All Cities</a>
                                        <?php foreach($cities as $city): ?>
                                            <a class="dropdown-item filter-option" href="javascript:void(0)" data-filter="city" data-value="<?php echo htmlspecialchars($city->name); ?>">
                                                <?php echo htmlspecialchars($city->name); ?>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <input type="hidden" id="filterCity" value="">
                            </div>
                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="dropdown">
                                    <span class="dropdown-toggle font-rubik" data-bs-toggle="dropdown" id="locationDropdown">
                                        <span id="locationText">Location</span> <i class="fas fa-angle-down"></i>
                                    </span>
                                    <div class="dropdown-menu text-start" id="locationMenu">
                                        <a class="dropdown-item filter-option" href="javascript:void(0)" data-filter="location" data-value="">All Locations</a>
                                        <?php foreach($locations as $location): ?>
                                            <a class="dropdown-item filter-option" href="javascript:void(0)" data-filter="location" data-value="<?php echo htmlspecialchars($location->name); ?>" data-city="<?php echo htmlspecialchars($location->city_name); ?>">
                                                <?php echo htmlspecialchars(place_label($location->name)); ?> (<?php echo htmlspecialchars($location->city_name); ?>)
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <input type="hidden" id="filterLocation" value="">
                            </div>
                            <div class="col-lg-3">
                                <div class="price-range">
                                    <label for="amount">Price Range: </label>
                                    <input type="text" id="amount" readonly style="border:0; font-weight:bold;">
                                    <div id="slider-range" class="theme-range-2"></div>
                                    <input type="hidden" id="minPrice" value="">
                                    <input type="hidden" id="maxPrice" value="">
                                </div>
                            </div>
                           
                            <div class="col-12 text-end mt-3">
                                <button type="button" id="searchBtn" class="btn btn-gradient color-2 btn-pill">
                                    <i class="fas fa-search me-2"></i>Search Property
                                </button>
                                <button type="button" id="resetBtn" class="btn btn-secondary btn-pill ms-2">
                                    <i class="fas fa-redo me-2"></i>Reset
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="propertiesContainer" class="property-2 column-sm zoom-gallery property-label property-grid row grid">
                        <!-- Properties will be loaded here via AJAX -->
                        <?php if(empty($properties)): ?>
                            <div class="col-12 text-center py-5">
                                <h4>No properties found</h4>
                                <p class="text-muted">Try adjusting your search filters</p>
                            </div>
                        <?php else: ?>
                            <?php foreach($properties as $property): ?>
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
                                <div class="col-xl-4 col-md-6 grid-item wow fadeInUp">
                                    <div class="property-box">
                                        <div class="property-image">
                                            <div class="property-slider color-1">
                                                <?php foreach($all_images as $img): ?>
                                                <div>
                                                    <a href="<?php echo base_url(property_public_path($property)); ?>">
                                                        <img src="<?php echo $img; ?>" class="bg-img" alt="<?php echo htmlspecialchars($property->name); ?>"<?php echo image_size_attrs($img); ?> loading="lazy">
                                                    </a>
                                                </div>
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
                        <?php endif; ?>
                    </div>
                    <div id="loadingIndicator" class="text-center py-4" style="display:none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Loading properties...</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- property grid end -->
    <!-- listing intro (moved below the listings) -->
    <section class="ah-intro-wrap">
        <div class="container">
            <div class="ah-intro">
                <div class="row g-4 align-items-center position-relative" style="z-index:1;">
                    <div class="col-lg-8">
                        <span class="ah-eyebrow">Plots for sale in Coimbatore</span>
                        <h2 class="ah-h2">Looking for a plot in Coimbatore?</h2>
                        <p>These are the six layouts we are showing now, grouped below by area and by the approval each project page states. Whether you want land to build on or a <a href="<?php echo base_url('villa-plots-coimbatore'); ?>">villa plot in Coimbatore</a> inside a gated community, start with these. Come and walk them with us.</p>
                        <p>In <a href="<?php echo base_url('plots-in-kovilpalayam'); ?>">Kovilpalayam</a> we have four layouts: Grand Town on Thennampalayam Road, which states DTCP and RERA approval; Royal Village, a 45-acre DTCP-approved gated community of villa plots; Royal Castle, a DTCP-approved gated community; and Gem Field. The Gem Field project page does not name DTCP approval, so ask us for its papers separately.</p>
                        <p>In <a href="<?php echo base_url('plots-in-kariyampalayam'); ?>">Kariyampalayam</a>, on Karamadai Road, Royal Gateway is a DTCP-approved gated community of 17 acres with 255 residential plots. In <a href="<?php echo base_url('plots-in-kurumbapalayam'); ?>">Kurumbapalayam</a>, Royal Varishtaa is a gated community of 7 acres with 118+ plots, and its page states DTCP and RERA approval.</p>
                        <p class="mb-0">Call us and we will tell you today's price on the one you like. Want some context first? See the <a href="#buying-guide">buying guides and questions</a> below. If you plan to design the house yourself, read how <a href="<?php echo base_url('villa-plots-coimbatore'); ?>">a site for your own villa</a> differs from buying a ready villa. To compare entrances and amenities, see our <a href="<?php echo base_url('gated-community-plots-coimbatore'); ?>">four gated community layouts in Coimbatore</a>.</p>
                    </div>
                    <div class="col-lg-4">
                        <div class="ah-callbox">
                            <h3>Get today's price</h3>
                            <p>Tell us which layout you like.</p>
                            <a class="ah-btn ah-btn-gold" href="tel:+919363429797"><i class="fas fa-phone-alt"></i> +91 93634 29797</a>
                            <a class="ah-btn ah-btn-outline" href="tel:+919944336364"><i class="fas fa-phone-alt"></i> +91 99443 36364</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- buying guide and FAQ start -->
    <section class="ah-section is-cream" id="buying-guide">
        <div class="container">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-6">
                    <span class="ah-eyebrow">Read before you buy</span>
                    <h2 class="ah-h2">Guides for buying a plot in Coimbatore</h2>
                    <div class="ah-copy">
                        <p>If you want a little context first, read how prices vary by area and our notes on low budget plots in Coimbatore. Still deciding between a layout plot and open land? Our <a href="<?php echo base_url('blog/buying-land-in-coimbatore'); ?>">guide to buying land in Coimbatore</a> compares the two. If you are abroad, see how NRIs can buy a plot in Coimbatore. Before you choose a layout, read <a href="<?php echo base_url('blog/dtcp-approved-vs-non-approved-plots'); ?>">what DTCP approval covers before you buy</a>. Comparing plot sizes quoted in cents? See <a href="<?php echo base_url('blog/cent-to-square-feet-plot-measurement'); ?>">how many square feet are in one cent</a>. If you plan to see a plot in person, here is <a href="<?php echo base_url('blog/plot-site-visit-checklist-coimbatore'); ?>">a checklist for your site visit</a>. Once you have chosen a layout and want to know how to pick your plot, compare <a href="<?php echo base_url('blog/choosing-a-plot-facing-corner-road-width'); ?>">facing, corner plots and road width</a>.</p>
                    </div>
                    <ul class="ah-link-grid mt-3">
                        <li><a class="ah-link-card" href="<?php echo base_url('villa-plots-coimbatore'); ?>"><span class="ah-ico"><i class="fas fa-home"></i></span><span><strong>Villa plots in Coimbatore</strong><span class="ah-sub">How a villa plot differs from a ready villa</span></span></a></li>
                        <li><a class="ah-link-card" href="<?php echo base_url('blog/plot-prices-in-coimbatore'); ?>"><span class="ah-ico"><i class="fas fa-chart-line"></i></span><span><strong>How prices vary by area</strong><span class="ah-sub">Plot prices in Coimbatore</span></span></a></li>
                        <li><a class="ah-link-card" href="<?php echo base_url('blog/low-budget-plots-in-coimbatore'); ?>"><span class="ah-ico"><i class="fas fa-wallet"></i></span><span><strong>Low budget plots in Coimbatore</strong><span class="ah-sub">Where to start on a smaller budget</span></span></a></li>
                        <li><a class="ah-link-card" href="<?php echo base_url('blog/buying-land-in-coimbatore'); ?>"><span class="ah-ico"><i class="fas fa-balance-scale"></i></span><span><strong>Buying land in Coimbatore</strong><span class="ah-sub">Layout plot or open land, compared</span></span></a></li>
                        <li><a class="ah-link-card" href="<?php echo base_url('blog/buying-a-plot-in-coimbatore-as-an-nri'); ?>"><span class="ah-ico"><i class="fas fa-globe-asia"></i></span><span><strong>NRIs can buy a plot in Coimbatore</strong><span class="ah-sub">Buying from abroad, step by step</span></span></a></li>
                        <li><a class="ah-link-card" href="<?php echo base_url('blog/dtcp-approved-vs-non-approved-plots'); ?>"><span class="ah-ico"><i class="fas fa-file-signature"></i></span><span><strong>DTCP approved vs non-approved plots</strong><span class="ah-sub">What layout approval means and how to check it</span></span></a></li>
                    </ul>
                    <h3 class="ah-h3 mt-4">Plots by area</h3>
                    <ul class="ah-chips">
                        <li><a class="ah-chip" href="<?php echo base_url('plots-in-kovilpalayam'); ?>"><i class="fas fa-map-marker-alt"></i> Plots in Kovilpalayam</a></li>
                        <li><a class="ah-chip" href="<?php echo base_url('plots-in-kariyampalayam'); ?>"><i class="fas fa-map-marker-alt"></i> Plots in Kariyampalayam</a></li>
                        <li><a class="ah-chip" href="<?php echo base_url('plots-in-kurumbapalayam'); ?>"><i class="fas fa-map-marker-alt"></i> Plots in Kurumbapalayam</a></li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <span class="ah-eyebrow">Questions</span>
                    <h2 class="ah-h2">Before you visit</h2>
                    <div class="ah-faq">
                        <details open>
                            <summary><span class="ah-q">Q</span><h3>Are these plots for sale in Coimbatore?</h3></summary>
                            <div class="ah-a"><p>Yes. These are the plots and villas we are showing now, including land for sale in Coimbatore and villa plots in Coimbatore. Come and walk them with us.</p></div>
                        </details>
                        <details>
                            <summary><span class="ah-q">Q</span><h3>How do I get today's price?</h3></summary>
                            <div class="ah-a"><p>Call <a href="tel:+919363429797">+91 93634 29797</a> or <a href="tel:+919944336364">+91 99443 36364</a> and tell us which layout you like. We will share today's price for that plot.</p></div>
                        </details>
                        <details>
                            <summary><span class="ah-q">Q</span><h3>What should I ask before I pay a token?</h3></summary>
                            <div class="ah-a"><p>Ask us for the layout plan, the patta and chitta, and the encumbrance certificate your lawyer wants to see. If a layout is approved, we will show you the approval for that layout.</p></div>
                        </details>
                        <details>
                            <summary><span class="ah-q">Q</span><h3>Which layouts on this page state DTCP approval?</h3></summary>
                            <div class="ah-a"><p>Five of the six layouts state DTCP approval on their project pages: Grand Town, Royal Village and Royal Castle in Kovilpalayam, Royal Gateway in Kariyampalayam, and Royal Varishtaa in Kurumbapalayam. Grand Town and Royal Varishtaa also state RERA. Gem Field in Kovilpalayam does not state DTCP approval on its page, so ask for its papers separately. Always check the approval order for the exact plot you are shown. Our guide explains <a href="<?php echo base_url('blog/dtcp-approved-vs-non-approved-plots'); ?>">how to check DTCP approval on a layout</a>.</p></div>
                        </details>
                        <details>
                            <summary><span class="ah-q">Q</span><h3>Which areas in Coimbatore do your published plots cover?</h3></summary>
                            <div class="ah-a"><p>Our published plots are in Kovilpalayam, in Kariyampalayam on Karamadai Road, and in Kurumbapalayam. Our office is at Dheeran Arcade, Sathy Road, Ganesapuram. Call <a href="tel:+919363429797">+91 93634 29797</a> or <a href="tel:+919944336364">+91 99443 36364</a> to arrange a site visit.</p></div>
                        </details>
                        <details>
                            <summary><span class="ah-q">Q</span><h3>What kind of land is listed here?</h3></summary>
                            <div class="ah-a"><p>Every record on this page is a residential plot in one of our named projects: Grand Town, Royal Village, Royal Castle and Gem Field in Kovilpalayam, Royal Gateway in Kariyampalayam, and Royal Varishtaa in Kurumbapalayam. We do not list open land sold by survey number here. If you are weighing a layout plot against open land, our <a href="<?php echo base_url('blog/buying-land-in-coimbatore'); ?>">guide to buying land in Coimbatore</a> compares the two.</p></div>
                        </details>
                        <details>
                            <summary><span class="ah-q">Q</span><h3>What do plots on this page cost?</h3></summary>
                            <div class="ah-a"><p>The prices stored on these six records run from ₹5.90 Lakhs for Grand Town to ₹65.00 Lakhs for Royal Castle. Call <a href="tel:+919363429797">+91 93634 29797</a> or <a href="tel:+919944336364">+91 99443 36364</a> and we will confirm today's price for the plot you like.</p></div>
                        </details>
                    </div>
                    <div class="ah-side-card mt-4">
                        <h3 class="ah-h3 mb-2">Want to walk a layout with us?</h3>
                        <p class="ah-lead mb-3">Call either number and we will fix a site visit.</p>
                        <div class="ah-btn-row">
                            <a class="ah-btn ah-btn-primary" href="tel:+919363429797"><i class="fas fa-phone-alt"></i> +91 93634 29797</a>
                            <a class="ah-btn ah-btn-outline" href="tel:+919944336364"><i class="fas fa-phone-alt"></i> +91 99443 36364</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- buying guide and FAQ end -->
<?php $this->load->view('areas/links', array('areas_links_context' => 'page')); ?>

<script>
// Wait for jQuery to be loaded
(function() {
    function initListingScript() {
        if (typeof jQuery === 'undefined') {
            setTimeout(initListingScript, 100);
            return;
        }
        
        jQuery(document).ready(function($) {
    // Initialize price slider
    var minPrice = 0;
    var maxPrice = 10000000;
    
    // Get max price from properties
    <?php if(!empty($properties)): ?>
        var prices = [<?php echo implode(',', array_map(function($p) { return $p->price; }, $properties)); ?>];
        maxPrice = Math.max.apply(Math, prices);
        maxPrice = Math.ceil(maxPrice);
    <?php endif; ?>
    
    $("#slider-range").slider({
        range: true,
        min: 0,
        max: maxPrice,
        values: [0, maxPrice],
        slide: function(event, ui) {
            $("#amount").val("₹" + ui.values[0].toLocaleString() + " - ₹" + ui.values[1].toLocaleString());
            $("#minPrice").val(ui.values[0]);
            $("#maxPrice").val(ui.values[1]);
        }
    });
    $("#amount").val("₹" + $("#slider-range").slider("values", 0).toLocaleString() + " - ₹" + $("#slider-range").slider("values", 1).toLocaleString());
    $("#minPrice").val($("#slider-range").slider("values", 0));
    $("#maxPrice").val($("#slider-range").slider("values", 1));

    var currentSort = 'newest';
    var filters = {};

    // Check for URL parameters and set filters
    function getUrlParameter(name) {
        name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
        var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
        var results = regex.exec(location.search);
        return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
    }

    // Initialize filters from URL parameters
    var urlLocation = getUrlParameter('location');
    if (urlLocation) {
        $('#filterLocation').val(urlLocation);
        $('#locationText').text(urlLocation.replace(/\b[a-z]/g, function (letter) { return letter.toUpperCase(); }));
        filters['location'] = urlLocation;
    }

    var urlCity = getUrlParameter('city');
    if (urlCity) {
        $('#filterCity').val(urlCity);
        $('#cityText').text(urlCity);
        filters['city'] = urlCity;
        filterLocationsByCity(urlCity);
    }

    var urlCategory = getUrlParameter('category');
    if (urlCategory) {
        $('#filterCategory').val(urlCategory);
        $('#categoryText').text(urlCategory);
        filters['category'] = urlCategory;
    }

    // Auto-search if URL parameters exist (after page loads)
    if (urlLocation || urlCity || urlCategory) {
        setTimeout(function() {
            searchProperties();
        }, 800);
    }

    // Filter dropdown handlers
    $('.filter-option').on('click', function(e) {
        e.preventDefault();
        var filterType = $(this).data('filter');
        var filterValue = $(this).data('value');
        var filterText = $(this).text().trim();
        
        filters[filterType] = filterValue;
        
        // Update dropdown text
        if (filterType === 'category') {
            $('#categoryText').text(filterValue ? filterText : 'Category');
            $('#filterCategory').val(filterValue);
        } else if (filterType === 'city') {
            $('#cityText').text(filterValue ? filterText : 'City');
            $('#filterCity').val(filterValue);
            // Filter locations by city
            filterLocationsByCity(filterValue);
        } else if (filterType === 'location') {
            $('#locationText').text(filterValue ? filterText : 'Location');
            $('#filterLocation').val(filterValue);
        }
    });

    // Sort dropdown handler
    $('.sort-option').on('click', function(e) {
        e.preventDefault();
        currentSort = $(this).data('sort');
        var sortText = $(this).text().trim();
        $('#sortText').text(sortText);
        filters['sort_by'] = currentSort;
        searchProperties();
    });

    // Filter locations by selected city
    function filterLocationsByCity(cityName) {
        if (!cityName) {
            $('.filter-option[data-filter="location"]').show();
            return;
        }
        $('.filter-option[data-filter="location"]').each(function() {
            var locationCity = $(this).data('city');
            if (locationCity === cityName || $(this).data('value') === '') {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    }

    // Search button handler
    $('#searchBtn').on('click', function() {
        searchProperties();
    });

    // Reset button handler
    $('#resetBtn').on('click', function() {
        filters = {};
        currentSort = 'newest';
        $('#categoryText').text('Category');
        $('#cityText').text('City');
        $('#locationText').text('Location');
        $('#sortText').text('Sort by Newest');
        $('#filterCategory').val('');
        $('#filterCity').val('');
        $('#filterLocation').val('');
        $("#slider-range").slider("values", [0, maxPrice]);
        $("#amount").val("₹0 - ₹" + maxPrice.toLocaleString());
        $("#minPrice").val(0);
        $("#maxPrice").val(maxPrice);
        $('.filter-option[data-filter="location"]').show();
        searchProperties();
    });

    // Search properties function
    function searchProperties() {
        $('#loadingIndicator').show();
        $('#propertiesContainer').hide();

        var searchData = {
            sort_by: currentSort
        };

        if ($('#filterCategory').val()) {
            searchData.category = $('#filterCategory').val();
        }
        if ($('#filterCity').val()) {
            searchData.city = $('#filterCity').val();
        }
        if ($('#filterLocation').val()) {
            searchData.location = $('#filterLocation').val();
        }
        if ($('#minPrice').val() && $('#minPrice').val() > 0) {
            searchData.min_price = $('#minPrice').val();
        }
        if ($('#maxPrice').val() && $('#maxPrice').val() < maxPrice) {
            searchData.max_price = $('#maxPrice').val();
        }

        $.ajax({
            url: '<?php echo base_url("property_search/filter"); ?>',
            type: 'POST',
            data: searchData,
            dataType: 'json',
            success: function(response) {
                $('#loadingIndicator').hide();
                if (response.success && response.properties) {
                    renderProperties(response.properties);
                } else {
                    $('#propertiesContainer').html('<div class="col-12 text-center py-5"><h4>No properties found</h4><p class="text-muted">Try adjusting your search filters</p></div>').show();
                }
            },
            error: function() {
                $('#loadingIndicator').hide();
                $('#propertiesContainer').html('<div class="col-12 text-center py-5"><h4>Error loading properties</h4><p class="text-danger">Please try again</p></div>').show();
            }
        });
    }

    // Escape HTML function
    function escapeHtml(text) {
        if (!text) return '';
        var map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.toString().replace(/[&<>"']/g, function(m) { return map[m]; });
    }

    function imageSizeAttrs(property, relativePath) {
        if (!relativePath) {
            return <?php echo json_encode(image_size_attrs('assets/images/property/10.jpg')); ?>;
        }
        var sizes = property && property.image_sizes ? property.image_sizes : {};
        var size = sizes[relativePath];
        var width = size ? parseInt(size.w, 10) : 0;
        var height = size ? parseInt(size.h, 10) : 0;
        if (!width || !height) {
            return '';
        }
        return ' width="' + width + '" height="' + height + '"';
    }

    // Render properties
    function renderProperties(properties) {
        var html = '';
        if (properties.length === 0) {
            html = '<div class="col-12 text-center py-5"><h4>No properties found</h4><p class="text-muted">Try adjusting your search filters</p></div>';
        } else {
            properties.forEach(function(property) {
                var mainImage = property.main_image ? '<?php echo base_url(); ?>' + property.main_image : '<?php echo base_url("assets/images/property/10.jpg"); ?>';
                var galleryImages = [];
                var galleryCount = 0;
                if (property.gallery) {
                    try {
                        var gallery = JSON.parse(property.gallery);
                        if (Array.isArray(gallery)) {
                            galleryImages = gallery;
                            galleryCount = gallery.length;
                        }
                    } catch(e) {
                        galleryCount = 0;
                    }
                }
                
                // Prepare all images for slider
                var allImages = [{ src: mainImage, path: property.main_image || '' }];
                if (galleryImages.length > 0) {
                    galleryImages.forEach(function(img) {
                        allImages.push({ src: '<?php echo base_url(); ?>' + img, path: img });
                    });
                }
                
                var description = property.description ? property.description.substring(0, 100) : '';
                if (property.description && property.description.length > 100) {
                    description += '...';
                }
                var createdDate = property.created_at ? new Date(property.created_at).toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'}) : '';
                var propertyName = escapeHtml(property.name);
                var truncatedName = propertyName.length > 30 ? propertyName.substring(0, 30) + '...' : propertyName;
                var propertyUrl = '<?php echo base_url("property/"); ?>' + (property.slug ? property.slug : property.id);

                html += '<div class="col-xl-4 col-md-6 grid-item wow fadeInUp">';
                html += '<div class="property-box">';
                html += '<div class="property-image">';
                html += '<div class="property-slider color-1">';
                allImages.forEach(function(image) {
                    html += '<div>';
                    html += '<a href="' + propertyUrl + '">';
                    html += '<img src="' + image.src + '" class="bg-img" alt="' + propertyName + '"' + imageSizeAttrs(property, image.path) + ' loading="lazy">';
                    html += '</a>';
                    html += '</div>';
                });
                html += '</div>';
                html += '<div class="labels-left">';
                html += '<div>';
                html += '<span class="label label-shadow">' + escapeHtml(property.category.charAt(0).toUpperCase() + property.category.slice(1)) + '</span>';
            
                html += '</div>';
                html += '</div>';
                if (galleryCount > 0) {
                    html += '<div class="seen-data"><i data-feather="camera"></i><span>' + (galleryCount + 1) + '</span></div>';
                }
                html += '<div class="overlay-property-box">';
                html += '<a href="' + propertyUrl + '" class="effect-round" data-bs-toggle="tooltip" data-bs-placement="left" title="View Details">';
                html += '<i data-feather="eye"></i>';
                html += '</a>';               
                html += '</div>';
                html += '</div>';
                html += '<div class="property-details">';
                html += '<span class="font-roboto">' + escapeHtml(property.city) + '</span>';
                html += '<a href="' + propertyUrl + '">';
                html += '<h3 style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: block;" title="' + propertyName + '">' + truncatedName + '</h3>';
                html += '</a>';
                // Format price with unit
                var priceUnit = property.price_unit || 'rupees';
                var displayPrice = parseFloat(property.price);
                var priceText = '';
                
                if (priceUnit === 'lakhs') {
                    displayPrice = property.price / 100000;
                    priceText = '₹' + displayPrice.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' Lakhs';
                } else if (priceUnit === 'crores') {
                    displayPrice = property.price / 10000000;
                    priceText = '₹' + displayPrice.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' Crores';
                } else {
                    priceText = '₹' + parseFloat(property.price).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
                
                html += '<h6 class="color-1">' + priceText + '</h6>';
                html += '<p class="font-roboto">' + escapeHtml(description) + '</p>';
                html += '<ul>';
                html += '<li>Location : ' + escapeHtml(property.location) + '</li>';
                if (property.type) {
                    html += '<li>Type : ' + escapeHtml(property.type) + '</li>';
                }
                html += '</ul>';
                html += '<div class="property-btn d-flex">';
                html += '<span>' + createdDate + '</span>';
                html += '<button type="button" class="btn btn-gradient btn-pill color-2 enquiry-btn" data-property-id="' + property.id + '" data-property-name="' + propertyName + '" data-bs-toggle="modal" data-bs-target="#enquiryModal">Enquiry</button>';
                html += '</div>';
                html += '</div>';
                html += '</div>';
                html += '</div>';
            });
        }
        $('#propertiesContainer').html(html).show();
        
        // Wait for DOM to fully update
        setTimeout(function() {
            // Reinitialize feather icons
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
            
            // Reinitialize property slider - match settings from custom-slick.js
            if (typeof $ !== 'undefined' && $.fn.slick) {
                // First, unslick all existing property sliders in the container
                $('#propertiesContainer .property-slider').each(function() {
                    var $slider = $(this);
                    if ($slider.hasClass('slick-initialized')) {
                        try {
                            $slider.slick('unslick');
                        } catch(e) {
                            // If unslick fails, remove slick classes manually
                            $slider.removeClass('slick-initialized slick-slider');
                            $slider.find('.slick-list, .slick-track').remove();
                        }
                    }
                });
                
                // Now initialize all property sliders (only if they have more than 1 image)
                $('#propertiesContainer .property-slider').each(function() {
                    var $slider = $(this);
                    var imageCount = $slider.find('div').length;
                    
                    // Ensure all slides have consistent height
                    $slider.find('div').css({
                        'height': '280px',
                        'overflow': 'hidden'
                    });
                    $slider.find('img').css({
                        'width': '100%',
                        'height': '100%',
                        'object-fit': 'cover',
                        'object-position': 'center'
                    });
                    
                    if (imageCount > 1) {
                        try {
                            $slider.slick({
                                dots: true,
                                infinite: true,
                                speed: 500,
                                arrows: true,
                                slidesToShow: 1,
                                slidesToScroll: 1,
                                autoplay: true,
                                autoplaySpeed: 3000,
                                fade: false,
                                cssEase: 'ease',
                                adaptiveHeight: false
                            });
                        } catch(e) {
                            console.log('Slider initialization error:', e);
                        }
                    } else if (imageCount === 1) {
                        // For single image, ensure proper display
                        $slider.find('div').css({
                            'display': 'block',
                            'width': '100%',
                            'height': '280px'
                        });
                    }
                });
            }
            
            // Reinitialize enquiry button handlers
            $('.enquiry-btn').off('click').on('click', function() {
                var propertyId = $(this).data('property-id');
                var propertyName = $(this).data('property-name');
                $('#modal_property_id').val(propertyId);
                $('#modal_property_name').val(propertyName);
            });
            
            // Reinitialize tooltips
            if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }
            
            // Trigger WOW animations if available
            if (typeof WOW !== 'undefined') {
                new WOW().init();
            }
        }, 200);
    }
        });
    }
    initListingScript();
})();
</script>

<!-- Enquiry Modal -->
<div class="modal fade ah-modal" id="enquiryModal" tabindex="-1" aria-labelledby="enquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="enquiryModalLabel">Property Enquiry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="listingEnquiryForm" class="ah-form">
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
// Enquiry form handler for listing page
(function() {
    function initEnquiryScript() {
        if (typeof jQuery === 'undefined') {
            setTimeout(initEnquiryScript, 100);
            return;
        }
        
        jQuery(document).ready(function($) {
            // Enquiry modal - Set property data when button is clicked (for static buttons)
            $(document).on('click', '.enquiry-btn', function() {
                var propertyId = $(this).data('property-id');
                var propertyName = $(this).data('property-name');
                $('#modal_property_id').val(propertyId);
                $('#modal_property_name').val(propertyName);
            });
            
            // Enquiry form submission
            $('#listingEnquiryForm').on('submit', function(e) {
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
                            $('#listingEnquiryForm')[0].reset();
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
    initEnquiryScript();
})();
</script>