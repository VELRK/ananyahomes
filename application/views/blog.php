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
            <style>
            section.ah-blog-start{box-sizing:border-box;display:block;margin:32px 0;padding:30px;background:var(--ah-cream,#f7f4ee);border:1px solid var(--ah-line,#e6e1d7);border-radius:20px;text-align:left}
            section.ah-blog-start,.ah-blog-start *{box-sizing:border-box}
            .ah-blog-start h2.ah-blog-start__heading{font-family:Montserrat,sans-serif;font-size:28px;font-weight:700;line-height:1.25;color:var(--ah-ink,#1c2b2a);margin:0 0 8px;padding:0;text-align:left;text-transform:none;letter-spacing:normal}
            .ah-blog-start p.ah-blog-start__intro{font-family:Roboto,sans-serif;font-size:16px;font-weight:400;line-height:1.6;color:#3a4847;margin:0 0 22px;padding:0;text-align:left}
            .ah-blog-start ul.ah-blog-start__grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));grid-auto-rows:1fr;gap:16px;list-style:none;margin:0;padding:0}
            .ah-blog-start .ah-blog-start__grid>li{display:flex;min-width:0;margin:0;padding:0;list-style:none}
            .ah-blog-start a.ah-blog-start__card{display:flex;flex-direction:column;align-items:stretch;width:100%;height:100%;margin:0;padding:22px;background:#fff;border:1px solid var(--ah-line,#e6e1d7);border-radius:14px;text-decoration:none;text-align:left;color:var(--ah-ink,#1c2b2a);box-shadow:0 3px 12px rgba(4,74,71,.04);transition:border-color .15s,box-shadow .15s,transform .15s;overflow-wrap:break-word}
            .ah-blog-start .ah-blog-start__question{display:block;font-family:Rubik,sans-serif;font-size:14px;font-weight:500;line-height:1.45;color:var(--ah-teal,#055f5c);margin:0 0 10px}
            .ah-blog-start .ah-blog-start__title{display:block;font-family:Montserrat,sans-serif;font-size:18px;font-weight:600;line-height:1.4;text-wrap:balance;color:var(--ah-ink,#1c2b2a);margin:0 0 20px}
            .ah-blog-start .ah-blog-start__more{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:auto;padding-top:14px;border-top:1px solid var(--ah-line,#e6e1d7);font-family:Rubik,sans-serif;font-size:14px;font-weight:500;line-height:1.4;color:var(--ah-teal,#055f5c)}
            .ah-blog-start .ah-blog-start__arrow{display:inline-flex;align-items:center;justify-content:center;flex:0 0 30px;width:30px;height:30px;border-radius:50%;background:rgba(5,95,92,.08);color:var(--ah-teal,#055f5c);transition:background .15s,color .15s}
            .ah-blog-start .ah-blog-start__arrow svg{display:block;width:16px;height:16px}
            .ah-blog-start a.ah-blog-start__card:focus-visible{outline:3px solid var(--ah-teal,#055f5c);outline-offset:3px}
            @media (hover:hover){
              .ah-blog-start a.ah-blog-start__card:hover{border-color:var(--ah-teal,#055f5c);box-shadow:var(--ah-shadow,0 10px 30px rgba(4,74,71,.08));transform:translateY(-2px)}
              .ah-blog-start a.ah-blog-start__card:hover .ah-blog-start__title{color:var(--ah-teal,#055f5c)}
              .ah-blog-start a.ah-blog-start__card:hover .ah-blog-start__arrow{background:var(--ah-teal,#055f5c);color:#fff}
            }
            @media (min-width:768px) and (max-width:1199px){
              section.ah-blog-start{padding:24px}
              .ah-blog-start ul.ah-blog-start__grid{grid-template-columns:repeat(2,minmax(0,1fr))}
            }
            @media (max-width:767px){
              section.ah-blog-start{margin:20px 0 28px;padding:20px 14px 14px;border-radius:16px}
              .ah-blog-start h2.ah-blog-start__heading{font-size:24px;margin-left:4px;padding-right:58px}
              /* Keep text clear of the fixed WhatsApp and call buttons on phones. */
              .ah-blog-start p.ah-blog-start__intro{font-size:15px;line-height:1.55;margin:0 4px 16px;padding-right:58px}
              .ah-blog-start ul.ah-blog-start__grid{grid-template-columns:minmax(0,1fr);gap:12px}
              .ah-blog-start a.ah-blog-start__card{padding:16px 58px 14px 16px}
              .ah-blog-start .ah-blog-start__question{font-size:14px;margin-bottom:7px}
              .ah-blog-start .ah-blog-start__title{font-size:17px;margin-bottom:12px}
              .ah-blog-start .ah-blog-start__more{padding-top:11px}
            }
            @media (prefers-reduced-motion:reduce){
              .ah-blog-start a.ah-blog-start__card,.ah-blog-start .ah-blog-start__arrow{transition:none}
              .ah-blog-start a.ah-blog-start__card:hover{transform:none}
            }
            </style>
            <?php
            $start_guides = array(
                array('New to buying land?', 'Layout Plot or Open Land in Coimbatore', 'blog/buying-land-in-coimbatore'),
                array('Land or a finished house?', 'Villa vs Plot: Which to Choose', 'blog/villa-vs-plot-in-coimbatore'),
                array('Planning your budget?', 'Stamp Duty and Registration Charges', 'blog/stamp-duty-and-registration-charges-for-plots-in-coimbatore'),
                array('Planning to build a house?', 'Building Approval for Your Plot', 'blog/building-approval-for-plots-in-coimbatore'),
                array('Getting ready to visit a plot?', 'Plot Site Visit Checklist', 'blog/plot-site-visit-checklist-coimbatore'),
                array('Also considering a flat?', 'Plot or Apartment in Coimbatore', 'blog/plot-vs-apartment-in-coimbatore'),
            );
            ?>
            <section class="ah-blog-start" aria-labelledby="ah-blog-start-heading">
                <h2 class="ah-blog-start__heading" id="ah-blog-start-heading">Start here</h2>
                <p class="ah-blog-start__intro">Looking at land for sale in Coimbatore? Choose a guide below to get started.</p>
                <ul class="ah-blog-start__grid">
                    <?php foreach ($start_guides as $start_guide): ?>
                    <li>
                        <a class="ah-blog-start__card" href="<?php echo base_url($start_guide[2]); ?>">
                            <span class="ah-blog-start__question"><?php echo htmlspecialchars($start_guide[0]); ?></span>
                            <span class="ah-blog-start__title"><?php echo htmlspecialchars($start_guide[1]); ?></span>
                            <span class="ah-blog-start__more" aria-hidden="true">Read guide <span class="ah-blog-start__arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </section>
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
