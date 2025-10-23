<?php
// Set page variables
$page_title = "Contact Us - Mathsmastery Institute";
$active_page = "contact";

// Include header and navbar
require_once 'header.php';
require_once 'navbar.php';
?>

<!-- start wpo-page-title -->
<section class="wpo-page-title">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="wpo-breadcumb-wrap">
                    <h2>Contact Us</h2>
                    <ol class="wpo-breadcumb-wrap">
                        <li><a href="index.php">Home</a></li>
                        <li>Contact</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end page-title -->

<!-- start wpo-contact-section -->
<section class="wpo-contact-section section-padding" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <div class="wpo-section-title-s2">
                    <small style="color: #667eea; font-weight: 600; font-size: 16px;">Get In Touch</small>
                    <h2 style="color: #2d3748; font-weight: 700; margin-top: 10px;">Contact Mathsmastery Institute</h2>
                    <p style="color: #4a5568; font-size: 18px; margin-top: 15px; max-width: 600px; margin-left: auto; margin-right: auto;">We're here to help you with your mathematics learning journey. Reach out to us anytime!</p>
                </div>
            </div>
        </div>
        
        <div class="row justify-content-center">
            <!-- Office Address -->
            <div class="col-lg-6 col-md-6 col-12 mb-4">
                <div style="background: white; border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); height: 100%; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 40px rgba(102, 126, 234, 0.2)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.1)'">
                    <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 25px;">
                        <i class="fi flaticon-placeholder" style="font-size: 32px; color: white;"></i>
                    </div>
                    <h3 style="color: #2d3748; font-size: 24px; font-weight: 700; margin-bottom: 15px;">Office Address</h3>
                    <p style="color: #4a5568; font-size: 16px; line-height: 1.8; margin: 0;">
                        2/56 Barretta Road<br>
                        Ravenhall, VIC 3023<br>
                        Australia
                    </p>
                </div>
            </div>
            
            <!-- Phone Numbers -->
            <div class="col-lg-6 col-md-6 col-12 mb-4">
                <div style="background: white; border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); height: 100%; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 40px rgba(33, 150, 243, 0.2)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.1)'">
                    <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #2196F3 0%, #1976d2 100%); border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 25px;">
                        <i class="fi flaticon-phone-call" style="font-size: 32px; color: white;"></i>
                    </div>
                    <h3 style="color: #2d3748; font-size: 24px; font-weight: 700; margin-bottom: 15px;">Phone Numbers</h3>
                    <p style="color: #4a5568; font-size: 16px; line-height: 1.8; margin: 0;">
                        <strong style="color: #2d3748;">Office:</strong> <a href="tel:0393631234" style="color: #2196F3; text-decoration: none;">(03) 9363 1234</a><br>
                        <strong style="color: #2d3748;">Mobile:</strong> <a href="tel:61413856098" style="color: #2196F3; text-decoration: none;">(61) 413 856 098</a>
                    </p>
                </div>
            </div>
            
            <!-- Email Address -->
            <div class="col-lg-6 col-md-6 col-12 mb-4">
                <div style="background: white; border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); height: 100%; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 40px rgba(76, 175, 80, 0.2)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.1)'">
                    <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #4CAF50 0%, #388E3C 100%); border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 25px;">
                        <i class="fi flaticon-email" style="font-size: 32px; color: white;"></i>
                    </div>
                    <h3 style="color: #2d3748; font-size: 24px; font-weight: 700; margin-bottom: 15px;">Email Address</h3>
                    <p style="color: #4a5568; font-size: 16px; line-height: 1.8; margin: 0;">
                        <a href="mailto:info@mi.com" style="color: #4CAF50; text-decoration: none; display: block; margin-bottom: 5px;">info@mi.com</a>
                        <a href="mailto:support@mi.com" style="color: #4CAF50; text-decoration: none; display: block;">support@mi.com</a>
                    </p>
                </div>
            </div>
            
            <!-- Office Hours -->
            <div class="col-lg-6 col-md-6 col-12 mb-4">
                <div style="background: white; border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); height: 100%; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 40px rgba(255, 152, 0, 0.2)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.1)'">
                    <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%); border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 25px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <h3 style="color: #2d3748; font-size: 24px; font-weight: 700; margin-bottom: 15px;">Office Hours</h3>
                    <div style="color: #4a5568; font-size: 16px; line-height: 1.8;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px; padding: 8px; background: #f7fafc; border-radius: 8px;">
                            <span style="font-weight: 600; color: #2d3748;">Monday - Friday:</span>
                            <span style="color: #4CAF50; font-weight: 600;">9:00 AM - 6:00 PM</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px; padding: 8px; background: #f7fafc; border-radius: 8px;">
                            <span style="font-weight: 600; color: #2d3748;">Saturday:</span>
                            <span style="color: #2196F3; font-weight: 600;">10:00 AM - 4:00 PM</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 8px; background: #f7fafc; border-radius: 8px;">
                            <span style="font-weight: 600; color: #2d3748;">Sunday:</span>
                            <span style="color: #f44336; font-weight: 600;">Closed</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end wpo-contact-section -->

<!-- start wpo-contact-map -->
<section class="wpo-contact-map-section">
    <div class="wpo-contact-map">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3154.123456789!2d144.7!3d-37.7!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzfCsDQyJzAwLjAiUyAxNDTCsDQyJzAwLjAiRQ!5e0!3m2!1sen!2sau!4v1234567890" allowfullscreen="" loading="lazy"></iframe>
    </div>
</section>
<!-- end wpo-contact-map -->

<?php
// Include footer and scripts
require_once 'footer.php';
require_once 'script.php';
?>
