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
    <section class="small-section get-in-touch">
        <div class="container"> 
            <div class="row">
                <div class="col-lg-6 contact-img">
                    <img src="<?php echo base_url('assets/images/inner-pages/1.png'); ?>" class="img-fluid" alt="Get in touch with Ananya Homes" width="600" height="610" loading="lazy">
                </div>
                <div class="col-lg-6">
                    <div class="log-in">
                        <div class="mb-4 text-start">
                            <h2>Let's Get In Touch</h2>
                        </div>
                        <form id="contactForm" class="row gx-3">
                            <div class="form-group col-md-12">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i data-feather="user"></i>
                                        </div>
                                    </div>
                                    <input type="text" class="form-control" name="name" id="contact_name" placeholder="Enter your name" required>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i data-feather="phone"></i>
                                        </div>
                                    </div>
                                    <input 
                                            placeholder="phone number"
                                            class="form-control" 
                                            name="phone" 
                                            id="tbNumbers" 
                                            type="tel"
                                            maxlength="20">
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i data-feather="mail"></i>
                                        </div>
                                    </div>
                                    <input type="email" class="form-control" name="email" id="contact_email" placeholder="email address" required>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i data-feather="file-text"></i>
                                        </div>
                                    </div>
                                    <input type="text" class="form-control" name="subject" id="contact_subject" placeholder="Subject (optional)">
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <textarea class="form-control" name="message" id="contact_message" rows="6" placeholder="Write your message here" required></textarea>
                            </div>
                            <div class="col-md-12 submit-btn">
                                <button class="btn btn-gradient color-2 btn-pill" type="submit">Send Your Message</button>
                            </div>
                        </form>
                        <div id="contactFormMessage" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Get in touch section end -->

    <!-- contact details section start -->
    <section class="small-section contact_section pt-0 contact_bottom">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-sm-6">
                    <div class="contact_wrap">
                        <i data-feather="map-pin"></i>
                        <h4>Our Address</h4>
                        <p class="font-roboto">No: 1/359D, Dheeran Arcade <br>
                            Sathy Road (Opp to LGB) <br>
                            Ganesapuram <br>
                            Coimbatore - 641107
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6">
                    <div class="contact_wrap">
                        <i data-feather="phone"></i>
                        <h4>Phone Number</h4>
                        <p class="font-roboto"><?php $this->load->view('layouts/phone_links'); ?></p>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6">
                    <div class="contact_wrap">
                        <i data-feather="mail"></i>
                        <h4>Email Address</h4>
                        <ul>
                            <li>ananyahomes112@gmail.com</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- contact details section end -->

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