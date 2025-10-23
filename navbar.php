        <!-- Start header -->
        <header id="header">
            <!-- start-header-topbar -->
            <div class="topbar">
                <h2 class="hidden">some</h2>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col col-lg-7 col-md-12 col-12">
                            <div class="contact-intro">
                                <ul>
                                    <li><i class="fi flaticon-phone-call"></i> (61) 413-856-098</li>
                                    <li><i class="fi flaticon-email"></i>info@mi.com</li>
                                    <li><i class="fi flaticon-maps-and-flags"></i>2/56 Barretta Road, Ravenhall, Vic 3023
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col col-lg-5 col-md-12 col-12">
                            <div class="contact-info">
                                <ul>
                                    <li><a href="#"><i class="fi flaticon-facebook-app-symbol"></i></a></li>
                                    <li><a href="#"><i class="fi flaticon-twitter"></i></a></li>
                                    <li><a href="#"><i class="fi flaticon-linkedin"></i></a></li>
                                    <li><a href="#"><i class="fi flaticon-instagram-1"></i></a></li>
                                    <li><a href="#"><i class="fi flaticon-pinterest"></i></a></li>
                                    <li><a href="#"><i class="fi flaticon-youtube"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end-header-topbar -->

            <div class="wpo-site-header wpo-header-style-2">
                <nav class="navigation navbar navbar-expand-lg navbar-light">
                    <div class="container-fluid">
                        <div class="row align-items-center">
                            <div class="col-lg-3 col-md-4 col-3 d-lg-none dl-block">
                                <div class="mobail-menu">
                                    <button type="button" class="navbar-toggler open-btn">
                                        <span class="sr-only">Toggle navigation</span>
                                        <span class="icon-bar first-angle"></span>
                                        <span class="icon-bar middle-angle"></span>
                                        <span class="icon-bar last-angle"></span>
                                    </button>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-6">
                                <div class="navbar-header">
                                    <a class="navbar-brand" href="index.php"><img src="assets/images/nlogoshort.png"
                                            alt="logo"></a>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-1 col-1">
                                <div id="navbar" class="collapse navbar-collapse navigation-holder">
                                    <button class="menu-close"><i class="ti-close"></i></button>
                                    <ul class="nav navbar-nav mb-2 mb-lg-0">
                                        <li class="menu-item-has-children">
                                            <a class="<?= isset($active_page) && $active_page == 'home' ? 'active' : '' ?>" href="index.php">Home</a>
                                        </li>
                                        <li><a href="about.php" class="<?= isset($active_page) && $active_page == 'about' ? 'active' : '' ?>">About</a></li>
                                        <li class="menu-item-has-children">
                                            <a href="courses.php" class="<?= isset($active_page) && $active_page == 'courses' ? 'active' : '' ?>">Courses</a>
                                        </li>
                                        <li class="menu-item-has-children">
                                            <a href="sessions.php" class="<?= isset($active_page) && $active_page == 'sessions' ? 'active' : '' ?>">Sessions</a>
                                        </li>
                                        <li><a href="contact.php" class="<?= isset($active_page) && $active_page == 'contact' ? 'active' : '' ?>">Contact</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-2">
                                <div class="header-right">
                                    <div class="header-search-form-wrapper">
                                    </div>
                                    <div class="close-form">
                                        <a class="login" href="/math/login.php"><span class="text">Sign In</span>
                                            <span class="mobile">
                                                <i class="fi flaticon-charity"></i>
                                            </span></a>
                                        <a class="theme-btn" href="/math/signup.php"><span class="text">Sign Up</span>
                                            <span class="mobile">
                                                <i class="fi flaticon-charity"></i>
                                            </span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </header>
        <!-- end of header -->
