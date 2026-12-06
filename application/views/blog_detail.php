<!-- breadcrumb start -->
<section class="breadcrumb-section p-0">
    <img src="<?php echo base_url('assets/images/inner-background.jpg'); ?>" class="bg-img img-fluid" alt="Ananya Homes blog">
    <div class="container">
        <div class="breadcrumb-content">
            <div>
                <p class="breadcrumb-heading">Blog</p>
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url('blog'); ?>">Blog</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($blog->name); ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb end -->

<!-- blog details section start-->
<section class="ratio_40">
    <div class="container">
        <div class="row">
            <div class="col-xl-9 col-lg-8">
                <div class="blog-single-detail theme-card">
                    <?php 
                    // Get first gallery image or default
                    $blog_image = base_url('assets/images/blog/1.jpg');
                    if (!empty($blog->gallery)) {
                        $gallery_array = json_decode($blog->gallery, true);
                        if (!empty($gallery_array) && is_array($gallery_array) && !empty($gallery_array[0])) {
                            $blog_image = base_url($gallery_array[0]);
                        }
                    }
                    ?>
                    <div class="blog-detail-image">
                        <img src="<?php echo $blog_image; ?>" class="bg-img img-fluid" alt="<?php echo htmlspecialchars($blog->name); ?>">
                    </div>
                    <div class="blog-title">
                        <ul class="post-detail">
                            <li><?php echo $blog->date ? date('d F Y', strtotime($blog->date)) : date('d F Y', strtotime($blog->created_at)); ?></li>
                            <li>Posted By : <?php echo htmlspecialchars($blog->author ?: 'Admin'); ?></li>
                        </ul>
                        <h1><?php echo htmlspecialchars($blog->name); ?></h1>
                    </div>
                    <div class="details-property">
                        <?php if (!empty($blog->short_notes)): ?>
                        <p class="lead mb-4"><?php echo nl2br(htmlspecialchars($blog->short_notes)); ?></p>
                        <?php endif; ?>
                        
                        <?php 
                        // Split description into paragraphs for display
                        $description = $blog->description;
                        $paragraphs = preg_split('/\n\s*\n/', $description);
                        if (count($paragraphs) > 0) {
                            // Display as paragraphs (not columns)
                            foreach ($paragraphs as $paragraph) {
                                if (!empty(trim($paragraph))) {
                                    echo '<p>' . nl2br(htmlspecialchars(trim($paragraph))) . '</p>';
                                }
                            }
                        } else {
                            // If no paragraph breaks, display as single paragraph
                            echo '<p>' . nl2br(htmlspecialchars($description)) . '</p>';
                        }
                        ?>
                    </div>
                    
                    <?php 
                    // Display gallery images if available
                    if (!empty($blog->gallery)) {
                        $gallery_array = json_decode($blog->gallery, true);
                        if (!empty($gallery_array) && is_array($gallery_array) && count($gallery_array) > 1): 
                    ?>
                    <div class="blog-gallery mt-4">
                        <h4>Gallery</h4>
                        <div class="row g-3">
                            <?php foreach ($gallery_array as $gallery_img): ?>
                                <?php if (!empty($gallery_img)): ?>
                                <div class="col-md-4">
                                    <div style="width: 100%; height: 250px; overflow: hidden; border-radius: 8px;">
                                        <img src="<?php echo base_url($gallery_img); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($blog->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; } ?>
                    
                   
                </div>
            </div>
            <div class="col-xl-3 col-lg-4">
                <div class="sticky-cls blog-sidebar blog-right">
                    <div class="filter-cards">
                        
                        <div class="advance-card">
                            <h6>Category</h6>
                            <div class="category-property">
                                <ul>
                                    <li><a href="<?php echo base_url('listing?category=sale'); ?>"><i class="fas fa-arrow-right me-2"></i>Apartment <span class="float-end">(15)</span></a></li>
                                    <li><a href="<?php echo base_url('listing?category=rent'); ?>"><i class="fas fa-arrow-right me-2"></i>Villa <span class="float-end">(10)</span></a></li>
                                    <li><a href="<?php echo base_url('listing?category=sale'); ?>"><i class="fas fa-arrow-right me-2"></i>Family House <span class="float-end">(8)</span></a></li>
                                    <li><a href="<?php echo base_url('listing?category=rent'); ?>"><i class="fas fa-arrow-right me-2"></i>Town House <span class="float-end">(5)</span></a></li>
                                    <li><a href="<?php echo base_url('listing?category=sale'); ?>"><i class="fas fa-arrow-right me-2"></i>Offices <span class="float-end">(12)</span></a></li>
                                    <li><a href="<?php echo base_url('listing?category=rent'); ?>"><i class="fas fa-arrow-right me-2"></i>Duplexes <span class="float-end">(3)</span></a></li>
                                </ul>
                            </div>
                        </div>
                        <?php if (!empty($recent_blogs)): ?>
                        <div class="advance-card">
                            <h6>Recent Blogs</h6>
                            <div class="recent-property">
                                <ul>
                                    <?php foreach ($recent_blogs as $recent_blog): ?>
                                        <?php 
                                        $recent_image = base_url('assets/images/blog/1.jpg');
                                        if (!empty($recent_blog->gallery)) {
                                            $recent_gallery = json_decode($recent_blog->gallery, true);
                                            if (!empty($recent_gallery) && is_array($recent_gallery) && !empty($recent_gallery[0])) {
                                                $recent_image = base_url($recent_gallery[0]);
                                            }
                                        }
                                        ?>
                                        <li>
                                            <div class="media">
                                                <img src="<?php echo $recent_image; ?>" class="img-fluid" alt="<?php echo htmlspecialchars($recent_blog->name); ?>">
                                                <div class="media-body">
                                                    <a href="<?php echo base_url('blog/' . $recent_blog->id); ?>"><h5><?php echo htmlspecialchars(strlen($recent_blog->name) > 30 ? substr($recent_blog->name, 0, 30) . '...' : $recent_blog->name); ?></h5></a>
                                                    <span><?php echo $recent_blog->date ? date('M d, Y', strtotime($recent_blog->date)) : date('M d, Y', strtotime($recent_blog->created_at)); ?></span>
                                                </div>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                        <?php endif; ?>
                        <div class="advance-card">
                            <h6>Popular Tags</h6>
                            <div class="tags">
                                <ul>
                                    <li><a href="<?php echo base_url('listing?type=villa'); ?>">Villas</a></li>
                                    <li><a href="<?php echo base_url('listing?type=apartment'); ?>">Apartment</a></li>
                                    <li><a href="<?php echo base_url('listing?type=hotel'); ?>">Hotels</a></li>
                                    <li><a href="<?php echo base_url('listing?type=condo'); ?>">Condominiums</a></li>
                                    <li><a href="<?php echo base_url('listing?type=duplex'); ?>">Duplex</a></li>
                                    <li><a href="<?php echo base_url('listing?type=triplex'); ?>">Triplex</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- blog details section end-->

