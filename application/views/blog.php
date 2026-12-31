  <!-- breadcrumb start -->
  <section class="breadcrumb-section p-0">
        <img src="<?php echo base_url('assets/images/areas/banner.webp'); ?>?v=2" class="bg-img img-fluid" alt="Open residential plots with internal roads and coconut palms" width="1280" height="720">
        <div class="container">
            <div class="breadcrumb-content">
                <div>
                    <h1>Coimbatore Real Estate Guides</h1>
                    <nav aria-label="breadcrumb" class="theme-breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Blog</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb end -->

    <!-- blog section start-->
    <section class="ratio2_1">
        <div class="container">
            <p class="font-roboto pt-4">New here? If you are weighing land for sale in Coimbatore, start with <a href="<?php echo base_url('blog/buying-land-in-coimbatore'); ?>">layout plot or open land</a>, then browse the guides below. Still choosing between land and a finished house? Read <a href="<?php echo base_url('blog/villa-vs-plot-in-coimbatore'); ?>">villa or plot: which suits you</a>. Planning your budget up to registration? See <a href="<?php echo base_url('blog/stamp-duty-and-registration-charges-for-plots-in-coimbatore'); ?>">stamp duty and registration charges for plots</a>. Planning the house after you buy? Read <a href="<?php echo base_url('blog/building-approval-for-plots-in-coimbatore'); ?>">building approval for a house on your plot</a>. Getting ready to see a plot in person? Use our <a href="<?php echo base_url('blog/plot-site-visit-checklist-coimbatore'); ?>">plot site visit checklist</a>. Also considering a flat? Compare <a href="<?php echo base_url('blog/plot-vs-apartment-in-coimbatore'); ?>">plots and apartments in Coimbatore</a>.</p>
            <div class="row">
                <div class="col-lg-12">
                    <div class="blog-grid row mt-0">
                        <?php if(empty($blogs)): ?>
                            <div class="col-12 text-center py-5">
                                <h4>No blogs found</h4>
                                <p class="text-muted">Check back later for new blog posts</p>
                            </div>
                        <?php else: ?>
                            <?php foreach($blogs as $blog): ?>
                                <?php 
                                // Get first gallery image or default
                                $blog_image = base_url('assets/images/blog/1.jpg');
                                if (!empty($blog->gallery)) {
                                    $gallery_array = json_decode($blog->gallery, true);
                                    if (!empty($gallery_array) && is_array($gallery_array) && !empty($gallery_array[0])) {
                                        $blog_image = base_url($gallery_array[0]);
                                    }
                                }
                                
                                // Get date for label
                                $blog_date = $blog->date ? strtotime($blog->date) : strtotime($blog->created_at);
                                $day = date('d', $blog_date);
                                $month = date('M', $blog_date);
                                
                                // Get short description or excerpt
                                $description = '';
                                if (!empty($blog->short_notes)) {
                                    $description = $blog->short_notes;
                                } elseif (!empty($blog->description)) {
                                    $description = strip_tags($blog->description);
                                    $description = substr($description, 0, 150);
                                }
                                if (function_exists('mb_strlen') && mb_strlen($description, 'UTF-8') > 150) {
                                    $description = mb_substr($description, 0, 150, 'UTF-8') . '...';
                                } elseif (strlen($description) > 150) {
                                    $description = substr($description, 0, 150) . '...';
                                }
                                ?>
                                <div class="col-lg-4 col-md-6">
                                    <div class="blog-wrap wow fadeInUp">
                                        <div class="blog-image">
                                            <div>
                                                <a href="<?php echo base_url('blog/' . $blog->id); ?>">
                                                    <img src="<?php echo $blog_image; ?>" class="bg-img img-fluid" alt="<?php echo htmlspecialchars(!empty($blog->image_alt) ? $blog->image_alt : $blog->name); ?>"<?php echo image_size_attrs($blog_image); ?>>
                                                </a>
                                            </div>
                                            <div class="blog-label">
                                                <div>
                                                    <h3><?php echo $day; ?></h3>
                                                    <span><?php echo $month; ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="blog-details">
                                            <span><i data-feather="user"></i> <?php echo htmlspecialchars($blog->author ?: 'Admin'); ?></span>
                                            <h3><a href="<?php echo base_url('blog/' . $blog->id); ?>"><?php echo htmlspecialchars($blog->name); ?></a></h3>
                                            <p class="font-roboto"><?php echo htmlspecialchars($description); ?></p>
                                            <a href="<?php echo base_url('blog/' . $blog->id); ?>">read more</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- blog section end-->
