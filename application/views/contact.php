    <!-- breadcrumb start -->
    <section class="breadcrumb-section p-0">
        <img src="<?php echo base_url('assets/images/new_banner/Contat.jpg'); ?>" class="bg-img img-fluid" alt="Contact Ananya Homes">
        <div class="container">
            <div class="breadcrumb-content">
                <div>
                    <h1>Contact us</h1>
                    <nav aria-label="breadcrumb" class="theme-breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Contact us</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb end -->
    
    <!-- Get in touch section start -->
    <section class="ah-contact" style="background: var(--ah-cream);">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5">
                    <div class="ah-info">
                        <span class="ah-eyebrow" style="background: rgba(255,255,255,.14); color: #ffd58a;">Ananya Homes</span>
                        <h2>Visit or call us</h2>
                        <p>Ask for today's price, the papers for a plot, or a site visit. Call, WhatsApp or send the form and we will get back to you.</p>
                        <div class="ah-info-item">
                            <span class="ah-ico"><i class="fas fa-map-marker-alt"></i></span>
                            <div>
                                <h3>Our address</h3>
                                <p>No: 1/359D, Dheeran Arcade,<br>Sathy Road (Opp to LGB),<br>Ganesapuram, Coimbatore - 641107</p>
                                <p>Looking for land nearby? See our <a href="<?php echo base_url('plots-sathy-road-coimbatore'); ?>">plots along Sathy Road</a>.</p>
                            </div>
                        </div>
                        <div class="ah-info-item">
                            <span class="ah-ico"><i class="fas fa-phone-alt"></i></span>
                            <div>
                                <h3>Phone</h3>
                                <p><?php $this->load->view('layouts/phone_links'); ?></p>
                            </div>
                        </div>
                        <div class="ah-info-item">
                            <span class="ah-ico"><i class="fas fa-envelope"></i></span>
                            <div>
                                <h3>Email</h3>
                                <p><a href="mailto:ananyahomes112@gmail.com">ananyahomes112@gmail.com</a></p>
                            </div>
                        </div>
                        <div class="ah-btn-row">
                            <a class="ah-btn ah-btn-gold" href="tel:+919363429797"><i class="fas fa-phone-alt"></i> Call now</a>
                            <a class="ah-btn ah-btn-wa" href="https://wa.me/919944336364" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                            <a class="ah-btn ah-btn-outline" href="https://www.google.com/maps/search/<?php echo urlencode('Dheeran Arcade, Sathy Road, Ganesapuram, Coimbatore 641107'); ?>" target="_blank" rel="noopener"><i class="fas fa-directions"></i> Directions</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="ah-form-card">
                        <h2>Let's Get In Touch</h2>
                        <p class="ah-form-intro">Fill in the form and our team will reply soon. Fields marked <span class="text-danger">*</span> are required.</p>
                        <form id="contactForm" class="ah-form row gx-3">
                            <div class="ah-field col-md-12">
                                <label for="contact_name">Your name <span class="req">*</span></label>
                                <input type="text" class="form-control" name="name" id="contact_name" placeholder="Enter your name" autocomplete="name" required>
                            </div>
                            <div class="ah-field col-md-6">
                                <label for="tbNumbers">Phone number</label>
                                <input placeholder="Phone number" class="form-control" name="phone" id="tbNumbers" type="tel" maxlength="20" autocomplete="tel">
                            </div>
                            <div class="ah-field col-md-6">
                                <label for="contact_email">Email address <span class="req">*</span></label>
                                <input type="email" class="form-control" name="email" id="contact_email" placeholder="you@example.com" autocomplete="email" required>
                            </div>
                            <div class="ah-field col-md-12">
                                <label for="contact_subject">Subject <span style="font-weight:400;color:#5b6b69;">(optional)</span></label>
                                <input type="text" class="form-control" name="subject" id="contact_subject" placeholder="For example: site visit, plot price">
                            </div>
                            <div class="ah-field col-md-12">
                                <label for="contact_message">Message <span class="req">*</span></label>
                                <textarea class="form-control" name="message" id="contact_message" rows="5" placeholder="Write your message here" required></textarea>
                            </div>
                            <div class="col-md-12 submit-btn">
                                <button class="ah-submit" type="submit">Send Your Message</button>
                            </div>
                        </form>
                        <div id="contactFormMessage" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Get in touch section end -->


<script>
// Wait for jQuery to be loaded
(function() {
    function initContactScript() {
        if (typeof jQuery === 'undefined') {
            setTimeout(initContactScript, 100);
            return;
        }
        
        jQuery(document).ready(function($) {
            // Contact form submission
            $('#contactForm').on('submit', function(e) {
                e.preventDefault();
                
                var formData = $(this).serialize();
                var $submitBtn = $(this).find('button[type="submit"]');
                var $messageDiv = $('#contactFormMessage');
                
                // Disable submit button
                $submitBtn.prop('disabled', true).text('Sending...');
                $messageDiv.html('');
                
                $.ajax({
                    url: '<?php echo base_url("contact/save"); ?>',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            $messageDiv.html('<div class="alert alert-success alert-dismissible fade show"><strong>Success!</strong> Your message has been sent successfully. We will get back to you soon.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                            $('#contactForm')[0].reset();
                            // Reinitialize feather icons
                            if (typeof feather !== 'undefined') {
                                feather.replace();
                            }
                        } else {
                            var errorMsg = 'Error sending message. Please try again.';
                            if (response.errors) {
                                var errors = [];
                                $.each(response.errors, function(key, value) {
                                    errors.push(value);
                                });
                                errorMsg = errors.join('<br>');
                            }
                            $messageDiv.html('<div class="alert alert-danger alert-dismissible fade show"><strong>Error!</strong> ' + errorMsg + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        }
                        $submitBtn.prop('disabled', false).text('Send Your Message');
                    },
                    error: function() {
                        $messageDiv.html('<div class="alert alert-danger alert-dismissible fade show"><strong>Error!</strong> Failed to send message. Please try again later.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        $submitBtn.prop('disabled', false).text('Send Your Message');
                    }
                });
            });
        });
    }
    initContactScript();
})();
</script>