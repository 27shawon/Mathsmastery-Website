<?php
// Set page variables
$page_title = "Mathsmastery Institute - Master Mathematics with Expert Tutors";
$active_page = "home";

// Include header
require_once 'header.php';
require_once 'navbar.php';
?>

        <!-- start of hero -->
        <section class="static-hero-s2">
            <div class="hero-container">
                <div class="hero-inner">
                    <div class="container-fluid">
                        <div class="hero-content">
                            <div data-swiper-parallax="300" class="slide-title">
                                <h2>Build Your First Step Of
                                    <span>
                                        <small id='changing'></small>
                                    </span>
                                    with MI.
                                </h2>
                            </div>
                            <div data-swiper-parallax="400" class="slide-text">
                                <p>Book sessions in seconds, pay securely online, access learning materials 24/7 and even find study buddies to learn together. Your smarter, simpler path to math success starts here.</p>
                            </div>
                            <div class="clearfix"></div>
                            <div data-swiper-parallax="500" class="slide-btns">
                                <a href="about.php" class="theme-btn">Get Started</a>
                                <ul>
                                    <li class="video-holder">
                                        <a href="https://www.youtube.com/embed/r5sw-6lJmTA?autoplay=1" class="video-btn"
                                            data-type="iframe" tabindex="0"><i class="fi flaticon-play"></i></a>
                                    </li>
                                    <li class="video-text">
                                        <a href="https://www.youtube.com/embed/r5sw-6lJmTA?autoplay=1" class="video-btn"
                                            data-type="iframe" tabindex="0">
                                            Watch Our Video
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="student-pic">
                                <img src="assets/images/slider/2.png" alt="">
                                <div class="wp-shape-1"><img src="assets/images/slider/shape-1.svg" alt=""></div>
                                <div class="wp-shape-2"><img src="assets/images/slider/shape-2.svg" alt=""></div>
                                <div class="wp-shape-3"><img src="assets/images/slider/shape-3.svg" alt=""></div>
                                <div class="wp-shape-4"><img src="assets/images/slider/shape-4.svg" alt=""></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bottom-shape">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1920 941" fill="none">
                    <path
                        d="M317 623C193.8 533.4 85 408 -7 537V941H1951V256C1831 63.2001 1577 5.66657 1465 0.999772C1137 -10.2002 959 258 755 453C551 648 389.667 675.666 317 623Z"
                        fill="url(#paint0_linear_245_1456)" />
                    <defs>
                        <linearGradient id="paint0_linear_245_1456" x1="972" y1="0.702148" x2="972" y2="811"
                            gradientUnits="userSpaceOnUse">
                            <stop offset="0" stop-color="#F6F5FF" />
                            <stop offset="1" stop-color="#EEEDFA" />
                        </linearGradient>
                    </defs>
                </svg>
            </div>
        </section>
        <!-- end of hero slider -->

        <!-- start of features -->
        <section class="wpo-features-area">
            <div class="container-fluid">
                <div class="features-wrap">
                    <div class="row">
                        <div class="col col-lg-3 col-md-6 col-12">
                            <div class="feature-item-wrap">
                                <div class="feature-item">
                                    <div class="icon">
                                        <i class="fi flaticon-training-1"></i>
                                    </div>
                                    <div class="feature-text">
                                        <h2><a href="../calendar-booking.php">1250+ Sessions</a></h2>
                                        <p>Find and reserve your ideal math session with just a few clicks</p>
                                    </div>
                                </div>
                                <div class="feature-item-hidden">
                                    <div class="icon">
                                        <i class="fi flaticon-training-1"></i>
                                    </div>
                                    <div class="feature-text">
                                        <h2><a href="../calendar-booking.php">1250+ Sessions</a></h2>
                                        <p>Our smart booking system shows real-time tutor availability, prevents double-booking, and sends automatic reminders. Perfect for busy students and parents.</p>
                                        <a class="more" href="../calendar-booking.php">Read More...</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col col-lg-3 col-md-6 col-12">
                            <div class="feature-item-wrap active">
                                <div class="feature-item">
                                    <div class="icon">
                                        <i class="fi flaticon-team"></i>
                                    </div>
                                    <div class="feature-text">
                                        <h2><a href="../student-study-groups.php">Study Buddy Groups</a></h2>
                                        <p>Get matched with peers studying the same VCE topic or NAPLAN level</p>
                                    </div>
                                </div>
                                <div class="feature-item-hidden">
                                    <div class="icon">
                                        <i class="fi flaticon-team"></i>
                                    </div>
                                    <div class="feature-text">
                                        <h2><a href="../student-study-groups.php">Study Buddy Groups</a></h2>
                                        <p>Opt in to join small, matched study groups based on subject, year level, and availability. Collaborate, quiz each other, and learn together , with optional tutor drop-ins.</p>
                                        <a class="more" href="../student-study-groups.php">Read More...</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col col-lg-3 col-md-6 col-12">
                            <div class="feature-item-wrap">
                                <div class="feature-item">
                                    <div class="icon">
                                        <i class="fi flaticon-video-lesson"></i>
                                    </div>
                                    <div class="feature-text">
                                        <h2><a href="../my-courses.php">24/7 Learning Hub</a></h2>
                                        <p>Access worksheets, video recaps, and practice problems anytime</p>
                                    </div>
                                </div>
                                <div class="feature-item-hidden">
                                    <div class="icon">
                                        <i class="fi flaticon-video-lesson"></i>
                                    </div>
                                    <div class="feature-text">
                                        <h2><a href="../my-courses.php">24/7 Learning Hub</a></h2>
                                        <p>Every session comes with downloadable resources. Review past topics, track your progress, and get "Session Prep Packs" emailed before class.</p>
                                        <a class="more" href="../my-courses.php">Read More...</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col col-lg-3 col-md-6 col-12">
                            <div class="feature-item-wrap">
                                <div class="feature-item">
                                    <div class="icon">
                                        <i class="fi flaticon-training"></i>
                                    </div>
                                    <div class="feature-text">
                                        <h2><a href="/math/signup.php">Secure Stripe Payments</a></h2>
                                        <p>Pay safely with Stripe - credit card, debit card, or digital wallets. Receipts emailed instantly</p>
                                    </div>
                                </div>
                                <div class="feature-item-hidden">
                                    <div class="icon">
                                        <i class="fi flaticon-training"></i>
                                    </div>
                                    <div class="feature-text">
                                        <h2><a href="/math/signup.php">Secure Stripe Payments</a></h2>
                                        <p>Powered by Stripe, the world's leading payment platform. PCI DSS-compliant processing keeps your data safe. Choose pay-as-you-go or set up subscriptions. No cash, no hassle , just peace of mind.</p>
                                        <a class="more" href="/math/signup.php">Read More...</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end of features slider -->

        <!-- start of about-section -->
        <section class="wpo-about-section-s2 section-padding">
            <div class="container">
                <div class="wpo-about-wrap">
                    <div class="row align-items-center">
                        <div class="col-lg-6 col-md-12 col-12">
                            <div class="wpo-about-img">
                                <img src="assets/images/about/img-3.png" alt="Students learning math with Mathsmastery tutors">
                                <div class="back-shape">
                                    <img src="assets/images/about/shape.png" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-12">
                            <div class="wpo-about-text">
                                <div class="wpo-section-title">
                                    <small>About Mathsmastery</small>
                                    <h2>A Smarter, Simpler Way to Master Mathematics.</h2>
                                </div>
                                <p>Mathsmastery Institute, based in Ravenhall, Victoria, is built on one simple belief: every student can excel in maths , they just need the right support, at the right time, in the right way.</p>
                                <p>Our new digital platform puts you in control. Book sessions in seconds, pay securely online, access learning materials 24/7, and even find Study Buddies to learn with. No more phone calls, spreadsheets, or payment hassles , just pure, focused learning.</p>
                                <a href="about.php" class="theme-btn-s2">Learn More About Us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end of about-section -->

        <!-- start of wpo-courses-section -->
        <section class="wpo-courses-section-s2 section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="wpo-section-title-s2">
                            <small>Our Programs</small>
                            <h2>Explore Maths by Year Level & Exam</h2>
                        </div>
                    </div>
                </div>
                <div class="row wpo-courses-wrap">
                    <div class="col-lg-4 col-md-6 col-12 grid s1">
                        <div class="wpo-courses-item">
                            <div class="wpo-courses-text">
                                <div class="courses-icon">
                                    <i class="fi flaticon-knowledge"></i>
                                </div>
                                <h2><a href="courses.php">Primary Maths (F–Year 6)</a></h2>
                                <p>Build confidence in Number & Algebra, Measurement, Geometry, and Statistics , aligned with the Australian Curriculum for Foundation to Year 6.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 grid s2">
                        <div class="wpo-courses-item">
                            <div class="wpo-courses-text">
                                <div class="courses-icon">
                                    <i class="fi flaticon-responsible"></i>
                                </div>
                                <h2><a href="courses.php">Secondary Maths (Years 7–10)</a></h2>
                                <p>Master essential concepts in Number, Patterns, Measurement, and Probability , preparing students for VCE success and NAPLAN Year 9.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 grid s3">
                        <div class="wpo-courses-item">
                            <div class="wpo-courses-text">
                                <div class="courses-icon">
                                    <i class="fi flaticon-code"></i>
                                </div>
                                <h2><a href="courses.php">VCE Maths Methods</a></h2>
                                <p>Comprehensive support for Units 1–4. Focus on functions, calculus, probability , with SAC prep, exam strategies, and past paper walkthroughs.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 grid s4">
                        <div class="wpo-courses-item">
                            <div class="wpo-courses-text">
                                <div class="courses-icon">
                                    <i class="fi flaticon-megaphone"></i>
                                </div>
                                <h2><a href="courses.php">VCE Specialist Maths</a></h2>
                                <p>For high-achievers tackling complex numbers, vectors, mechanics, and advanced calculus. Ideal for students aiming for top ATAR scores.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 grid s5">
                        <div class="wpo-courses-item">
                            <div class="wpo-courses-text">
                                <div class="courses-icon">
                                    <i class="fi flaticon-user-experience"></i>
                                </div>
                                <h2><a href="courses.php">NAPLAN & ICAS Maths Prep</a></h2>
                                <p>Targeted coaching for NAPLAN (Years 3, 5, 7, 9) and ICAS competitions. Build test-taking stamina, master question types, and boost confidence.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 grid s6">
                        <div class="wpo-courses-item">
                            <div class="wpo-courses-text">
                                <div class="courses-icon">
                                    <i class="fi flaticon-paint-palette"></i>
                                </div>
                                <h2><a href="../student-study-groups.php">Study Buddy Groups</a></h2>
                                <p>Join small, matched study groups for your year level or VCE subject. Share notes, quiz each other, and stay motivated , with optional tutor drop-ins.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="shape-1"><img src="assets/images/shape/1.svg" alt=""></div>
            <div class="shape-2"><img src="assets/images/shape/2.svg" alt=""></div>
            <div class="shape-3"><img src="assets/images/shape/3.svg" alt=""></div>
            <div class="shape-4"><img src="assets/images/shape/4.svg" alt=""></div>
        </section>
        <!-- end of wpo-courses-section -->

        <!-- start wpo-choose-section -->
        <section class="wpo-choose-section-s2 section-padding">
            <div class="container">
                <div class="right-img">
                    <img src="assets/images/choose2.jpg" alt="Mathsmastery students collaborating in a study session">
                    <a href="https://www.youtube.com/embed/r5sw-6lJmTA?autoplay=1" class="video-btn" data-type="iframe">
                        <i class="fi flaticon-play-1"></i>
                    </a>
                </div>
                <div class="wpo-choose-wrap">
                    <div class="wpo-choose-grids clearfix">
                        <div class="grid">
                            <div class="icon">
                                <i class="fi flaticon-training"></i>
                            </div>
                            <div class="info">
                                <h3>VCE & NAPLAN Specialists</h3>
                                <p>Our tutors are experts in the Victorian Curriculum , from Primary Maths to VCE Methods and Specialist Maths. They know exactly what examiners are looking for.</p>
                            </div>
                        </div>
                        <div class="grid">
                            <div class="icon">
                                <i class="fi flaticon-support"></i>
                            </div>
                            <div class="info">
                                <h3>Smart Booking & Reminders</h3>
                                <p>Book sessions in seconds, avoid double-booking, and get automatic SMS/email reminders , so you never miss a class again.</p>
                            </div>
                        </div>
                        <div class="grid">
                            <div class="icon">
                                <i class="fi flaticon-e-learning"></i>
                            </div>
                            <div class="info">
                                <h3>24/7 Learning Materials</h3>
                                <p>Access practice worksheets, session recaps, and "Prep Packs" anytime , even after your session ends. Perfect for revision before SACs or exams.</p>
                            </div>
                        </div>
                        <div class="grid">
                            <div class="icon">
                                <i class="fi flaticon-team"></i>
                            </div>
                            <div class="info">
                                <h3>Find Your Study Buddy</h3>
                                <p>Opt in to get matched with peers studying the same topic. Learn together, quiz each other, and stay motivated , with optional tutor drop-ins.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end wpo-choose-section -->

<?php
// Include footer
require_once 'footer.php';
require_once 'script.php';
?>
