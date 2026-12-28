    <!-- footer start -->
    <footer class="footer-brown">
        <div class="footer footer-custom-col">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-md-6 order-xl">
                        <div class="footer-links footer-details">
                            <h5 class="footer-title d-md-none">Contact us
                                <span class="according-menu"><i class="fas fa-chevron-down"></i></span>
                            </h5>
                            <div class="footer-content">
                                <a href="<?php echo base_url(); ?>">
                                    <img src="<?php echo base_url('assets/images/logo/ananya-homes-logo-white.png'); ?>" alt="Ananya Homes" class="ah-logo ah-logo-footer" width="517" height="128" loading="lazy">
                                </a>
                                <p> </p>
                                <div class="footer-contact">
                                    <ul>
                                        <li>
                                            <i class="fas fa-map-marker-alt"></i>No: 1/359D, Dheeran Arcade, Sathy Road (Opp to LGB), Ganesapuram, Coimbatore - 641107
                                        </li>
                                        <li>
                                            <i class="fas fa-phone-alt"></i><?php $this->load->view('layouts/phone_links'); ?>
                                        </li>
                                        <li>
                                            <i class="fas fa-envelope"></i>ananyahomes112@gmail.com
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-3">
                        <div class="footer-links footer-left-space">
                            <h5 class="footer-title">About
                                <span class="according-menu"><i class="fas fa-chevron-down"></i></span>
                            </h5>
                            <ul class="footer-content">
                                <li>
                                    <a href="<?php echo base_url('about'); ?>">About us</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url('listing'); ?>">Listing</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url('blog'); ?>">Blog</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url('contact'); ?>">Contact</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url('terms-conditions'); ?>">Terms & Conditions</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url('privacy-policy'); ?>">Privacy Policy</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 order-xl">
                        <div class="footer-links">
                            <h5 class="footer-title">Our Location
                                <span class="according-menu"><i class="fas fa-chevron-down"></i></span>
                            </h5>
                            <div class="footer-content">
                                <div class="footer-map">
                                    <iframe
                                        title="realestate location"
                                        src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3914.2407501308357!2d77.05120847504764!3d11.16980218900389!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMTHCsDEwJzExLjMiTiA3N8KwMDMnMTMuNiJF!5e0!3m2!1sen!2sin!4v1766399012655!5m2!1sen!2sin"
                                        allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
          
                    <div class="col-xl-3 col-md-6">
                        <div class="footer-links">
                            <h5 class="footer-title">Our Latest Blog
                                <span class="according-menu"><i class="fas fa-chevron-down"></i></span>
                            </h5>
                            <div class="footer-content">
                                <div class="footer-blog">
                                    <?php
                                    // Load Blog model and get last 2 blogs
                                    $CI =& get_instance();
                                    $CI->load->model('Blog_model');
                                    $all_blogs = $CI->Blog_model->get_published('active');
                                    $footer_blogs = array_slice($all_blogs, 0, 2);
                                    
                                    if (!empty($footer_blogs)):
                                        foreach ($footer_blogs as $blog):
                                            // Get blog image
                                            $blog_image = base_url('assets/images/blog/1.jpg');
                                            if (!empty($blog->gallery)) {
                                                $gallery_array = json_decode($blog->gallery, true);
                                                if (!empty($gallery_array) && is_array($gallery_array) && !empty($gallery_array[0])) {
                                                    $img_path = $gallery_array[0];
                                                    // Check if path already includes base_url or starts with assets
                                                    if (strpos($img_path, 'http') === 0 || strpos($img_path, 'assets/') === 0) {
                                                        $blog_image = strpos($img_path, 'http') === 0 ? $img_path : base_url($img_path);
                                                    } else {
                                                        $blog_image = base_url('assets/images/' . $img_path);
                                                    }
                                                }
                                            }
                                            
                                            // Get short description
                                            $description = '';
                                            if (!empty($blog->short_notes)) {
                                                $description = $blog->short_notes;
                                            } elseif (!empty($blog->description)) {
                                                $description = strip_tags($blog->description);
                                            }
                                            if (function_exists('mb_strlen') && mb_strlen($description, 'UTF-8') > 80) {
                                                $description = mb_substr($description, 0, 80, 'UTF-8');
                                            } elseif (strlen($description) > 80) {
                                                $description = substr($description, 0, 80);
                                            }
                                           
                                    ?>
                                    <div class="media">
                                        <a href="<?php echo base_url('blog/' . $blog->id); ?>">
                                            <div class="img-overlay">
                                                <img src="<?php echo $blog_image; ?>" alt="<?php echo htmlspecialchars(!empty($blog->image_alt) ? $blog->image_alt : $blog->name); ?>"<?php echo image_size_attrs($blog_image); ?> style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px;">
                                            </div>
                                        </a>
                                        <div class="media-body">
                                            <h6><a href="<?php echo base_url('blog/' . $blog->id); ?>"></a></h6>
                                            <p class="font-roboto mb-0"><a att='' href="<?php echo base_url('blog/' . $blog->id); ?>">
                                                <?php echo htmlspecialchars($description); ?>
                                            </a></p>
                                        </div>
                                    </div>
                                    <?php
                                        endforeach;
                                    else:
                                    ?>
                                    <div class="media">
                                        <a href="<?php echo base_url('blog'); ?>">
                                            <div class="img-overlay">
                                                <img src="<?php echo base_url('assets/images/footer/1.jpg'); ?>" alt="Ananya Homes blog">
                                            </div>
                                        </a>
                                        <div class="media-body">
                                            <h6><a href="<?php echo base_url('blog'); ?>">No blogs available</a></h6>
                                            <p class="font-roboto mb-0"><a href="<?php echo base_url('blog'); ?>">Check back later for new blog posts.</a></p>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php $this->load->view('areas/links', array('areas_links_context' => 'footer')); ?>
            </div>
        </div>
        <div class="sub-footer">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-md-6">
                        <div class="footer-social sub-footer-link">
                            <ul>
                                <li><a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a></li>
                                <li><a href="https://twitter.com/"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="https://accounts.google.com/"><i class="fab fa-google"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-6 col-md-6 text-end">
                        <div class="copy-right">
                            <p class="mb-0">
                                Copyright <?php echo date('Y'); ?> Ananya Homes  <i class="fas fa-heart"></i> | 
                                <a href="<?php echo base_url('terms-conditions'); ?>" style="color: inherit; text-decoration: none;">Terms & Conditions</a> | 
                                <a href="<?php echo base_url('privacy-policy'); ?>" style="color: inherit; text-decoration: none;">Privacy Policy</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- footer end -->

    <!-- tap to top start -->
    <div class="tap-top color-1">
        <div>
            <i class="fas fa-arrow-up"></i>
        </div>
    </div>
    <!-- tap to top end -->

    <!-- Floating WhatsApp and Call Buttons start -->
    <div class="floating-buttons" style="position: fixed; bottom: 100px; right: 20px; z-index: 9999; display: flex; flex-direction: column;">
        <a href="https://wa.me/9944336364" target="_blank" class="floating-btn whatsapp" aria-label="WhatsApp" style="width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #25D366 0%, #128C7E 100%); box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3); margin-bottom: 15px; text-decoration: none;">
            <i class="fab fa-whatsapp" style="font-size: 28px; color: #fff;"></i>
            <span class="tooltip">Chat on WhatsApp</span>
        </a>
        <div class="floating-btn call" style="width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);">
            <a href="tel:+919363429797" aria-label="Call +91 93634 29797" style="color: #fff; display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; text-decoration: none;">
                <i class="fas fa-phone" style="font-size: 28px; color: #fff;"></i>
            </a>
            <span class="tooltip" style="pointer-events: auto;">
                <?php $this->load->view('layouts/phone_links'); ?>
            </span>
        </div>
    </div>
    <!-- Floating WhatsApp and Call Buttons end -->

    <!-- customizer start -->

    <!-- customizer end -->

    <!-- latest jquery-->
    <script src="<?php echo base_url('assets/js/jquery-3.6.0.min.js'); ?>"></script>

    <!-- popper js-->
    <script src="<?php echo base_url('assets/js/popper.min.js'); ?>"></script>

    <!-- Bootstrap js-->
    <script src="<?php echo base_url('assets/js/bootstrap.bundle.min.js'); ?>"></script>

    <!-- range slider js -->
    <script src="<?php echo base_url('assets/js/jquery-ui.js'); ?>"></script>
    <script src="<?php echo base_url('assets/js/jquery.ui.touch-punch.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/js/range-slider.js'); ?>"></script>

    <!-- feather icon js-->
    <script src="<?php echo base_url('assets/js/feather-icon/feather.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/js/feather-icon/feather-icon.js'); ?>"></script>

    <!-- wow js-->
    <script src="<?php echo base_url('assets/js/wow.min.js'); ?>"></script>

    <!-- typed js -->
    <script src="<?php echo base_url('assets/js/typed.min.js'); ?>" defer></script>

    <!-- slick js -->
    <script src="<?php echo base_url('assets/js/slick.js'); ?>"></script>
    <script src="<?php echo base_url('assets/js/slick-animation.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/js/custom-slick.js'); ?>"></script>

    <!-- notify js -->
    <script src="<?php echo base_url('assets/js/bootstrap-notify.min.js'); ?>"></script>

    <!-- Template js-->
    <script src="<?php echo base_url('assets/js/script.js'); ?>"></script>

    <!-- Color theme and scroll animations. The template customizer is not on these pages. -->
    <script src="<?php echo base_url('assets/js/color/layout5.js'); ?>" defer></script>

    <!-- Ensure floating buttons are visible -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var floatingButtons = document.querySelector('.floating-buttons');
            if (floatingButtons) {
                floatingButtons.style.display = 'flex';
                floatingButtons.style.visibility = 'visible';
                floatingButtons.style.opacity = '1';
            }
        });
    </script>

    <!-- Lead / CTA event tracking with traffic-source attribution (call, WhatsApp, email, directions, enquiry forms) -->
    <script src="<?php echo base_url('assets/js/lead-tracking.js'); ?>?v=20261228b" defer></script>

</body>
</html>
