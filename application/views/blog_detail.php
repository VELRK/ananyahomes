<!-- breadcrumb start -->
<section class="breadcrumb-section p-0">
    <img src="<?php echo base_url('assets/images/areas/banner.webp'); ?>?v=2" class="bg-img img-fluid" alt="Open residential plots with internal roads and coconut palms" width="1280" height="720">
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

<style>@media (max-width: 767px){.blog-single-detail .blog-title h1{padding-right:54px;}}</style>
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
                    <?php $blog_alt = !empty($blog->image_alt) ? $blog->image_alt : $blog->name; ?>
                    <div class="blog-detail-image">
                        <img src="<?php echo $blog_image; ?>" class="bg-img img-fluid" alt="<?php echo htmlspecialchars($blog_alt); ?>"<?php echo image_size_attrs($blog_image); ?>>
                    </div>
                    <div class="blog-title">
                        <ul class="post-detail">
                            <li><?php echo $blog->date ? date('d F Y', strtotime($blog->date)) : date('d F Y', strtotime($blog->created_at)); ?></li>
                            <li>Posted By : <?php echo htmlspecialchars($blog->author ?: 'Admin'); ?></li>
                            <?php if (!empty($blog->updated_label)): ?>
                            <li><?php echo htmlspecialchars($blog->updated_label); ?></li>
                            <?php endif; ?>
                        </ul>
                        <h1><?php echo htmlspecialchars($blog->name); ?></h1>
                    </div>
                    <div class="details-property"<?php echo (!empty($blog->lang) && $blog->lang === 'ta') ? ' lang="ta"' : ''; ?>>
                        <?php if (!empty($blog->trusted_html) && !empty($blog->content_source) && $blog->content_source === 'catalog'): ?>
                            <?php echo $blog->trusted_html; ?>
                        <?php else: ?>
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
                        <?php endif; ?>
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
                                        <img src="<?php echo base_url($gallery_img); ?>" class="img-fluid" alt="<?php echo htmlspecialchars(!empty($blog->image_alt) ? $blog->image_alt : $blog->name); ?>"<?php echo image_size_attrs($gallery_img); ?> style="width: 100%; height: 100%; object-fit: cover;">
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
                            <h6>Guides</h6>
                            <div class="category-property">
                                <ul>
                                    <li><a href="<?php echo base_url('listing'); ?>"><i class="fas fa-arrow-right me-2"></i>Plots and villas</a></li>
                                    <li><a href="<?php echo base_url('blog/how-to-buy-a-plot-in-coimbatore'); ?>"><i class="fas fa-arrow-right me-2"></i>Buying a plot</a></li>
                                    <li><a href="<?php echo base_url('blog/dtcp-approved-vs-non-approved-plots'); ?>"><i class="fas fa-arrow-right me-2"></i>DTCP approval</a></li>
                                    <li><a href="<?php echo base_url('blog/patta-chitta-explained'); ?>"><i class="fas fa-arrow-right me-2"></i>Patta and chitta</a></li>
                                    <li><a href="<?php echo base_url('blog/encumbrance-certificate-explained'); ?>"><i class="fas fa-arrow-right me-2"></i>Encumbrance certificate</a></li>
                                    <li><a href="<?php echo base_url('blog/home-loan-process-in-india-2026'); ?>"><i class="fas fa-arrow-right me-2"></i>Home loans</a></li>
                                    <li><a href="<?php echo base_url('contact'); ?>"><i class="fas fa-arrow-right me-2"></i>Contact Ananya Homes</a></li>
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
                                                <img src="<?php echo $recent_image; ?>" class="img-fluid" alt="<?php echo htmlspecialchars($recent_blog->name); ?>"<?php echo image_size_attrs($recent_image); ?>>
                                                <div class="media-body">
                                                    <a href="<?php echo base_url('blog/' . $recent_blog->id); ?>"><h5><?php
                                                        $recent_name = $recent_blog->name;
                                                        if (function_exists('mb_strlen') && mb_strlen($recent_name, 'UTF-8') > 48) {
                                                            $recent_name = mb_substr($recent_name, 0, 48, 'UTF-8') . '...';
                                                        } elseif (strlen($recent_name) > 48) {
                                                            $recent_name = substr($recent_name, 0, 48) . '...';
                                                        }
                                                        echo htmlspecialchars($recent_name);
                                                    ?></h5></a>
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

