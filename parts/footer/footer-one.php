<?php require_once('parts/search-popup.php'); ?>
<?php require_once('parts/header/sidebar.php'); ?>


    <!--Site Footer Start-->
    <footer class="site-footer">
        <div class="site-footer__wrap">
            <div class="site-footer__shape-1"></div>
            <div class="site-footer__shape-2"></div>
            <div class="site-footer__newsletter">
                <div class="container">
                    <div class="site-footer__newsletter-inner">
                        <div class="site-footer__newsletter-img">
                            <img src="assets/images/resources/site-footer-newsletter-img-1.png" alt="">
                        </div>
                        <div class="site-footer__newsletter-inner-content">
                            <div class="site-footer__newsletter-shape-1"
                                style="background-image: url(assets/images/shapes/site-footer-newsletter-shape-1.png);">
                            </div>
                            <h2 class="site-footer__newsletter-title">Partering With You To Transform <br> Your
                                Vision
                                Into Reality</h2>
                            <form class="site-footer__newsletter-form" data-url="MC_FORM_URL" novalidate="novalidate">
                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                <div class="site-footer__newsletter-input">
                                    <input type="email" name="email" placeholder="Your email...">
                                </div>
                                <button type="submit" class="thm-btn">Subscribe <span class="icon-send"></span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="site-footer__top">
                <div class="container">
                    <div class="site-footer__top-inner">
                        <div class="row">
                            <div class="col-xl-2 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                                <div class="footer-widget__about">
                                    <div class="footer-widget__about-logo">
                                        <a href="index.php"><img src="assets/images/resources/logo-1.png"
                                                alt=""></a>
                                    </div>
                                    <div class="footer-widget__contact-info">
                                        <ul class="footer-widget__contact-list list-unstyled">
                                            <li>
                                                <div class="footer-widget__contact-icon-box">
                                                    <span class="icon-pin"></span>
                                                    <p>Address</p>
                                                </div>
                                                <p class="footer-widget__contact-text">66 Broklyant,New India</p>
                                            </li>
                                            <li>
                                                <div class="footer-widget__contact-icon-box">
                                                    <span class="icon-phone"></span>
                                                    <p>Phone Number</p>
                                                </div>
                                                <p class="footer-widget__contact-text"><a
                                                        href="tel:0123456789101">012 345 678 9101</a></p>
                                            </li>
                                            <li>
                                                <div class="footer-widget__contact-icon-box">
                                                    <span class="icon-mail"></span>
                                                    <p>Email</p>
                                                </div>
                                                <p class="footer-widget__contact-text"><a
                                                        href="mailto:abcd@gmail.com">abcd@gmail.com</a></p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                                <div class="footer-widget__page-link">
                                    <h4 class="footer-widget__title">Pages</h4>
                                    <ul class="footer-widget__page-link-list list-unstyled">
                                        <li>
                                            <a href="index.php">
                                                <span class="icon-double-arrow-right"></span>
                                                <p>Home</p>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="about.php">
                                                <span class="icon-double-arrow-right"></span>
                                                <p>About</p>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="blog.php">
                                                <span class="icon-double-arrow-right"></span>
                                                <p>Blog</p>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="about.php">
                                                <span class="icon-double-arrow-right"></span>
                                                <p>Pages</p>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="contact.php">
                                                <span class="icon-double-arrow-right"></span>
                                                <p>Contact</p>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="300ms">
                                <div class="footer-widget__post">
                                    <div class="footer-widget__title-box">
                                        <h3 class="footer-widget__title">Popular Post</h3>
                                    </div>
                                    <ul class="footer-widget__post-list list-unstyled clearfix">
                                        <li>
                                            <div class="footer-widget__post-img">
                                                <img src="assets/images/blog/footer-widget-post-img-1.jpg" alt="">
                                            </div>
                                            <div class="footer-widget__post-content">
                                                <p> <span class="icon-calendar"></span> October 19, 2024</p>
                                                <h4><a href="blog-details.php">Expert Guidance the Better <br>
                                                        Results</a></h4>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="footer-widget__post-img">
                                                <img src="assets/images/blog/footer-widget-post-img-2.jpg" alt="">
                                            </div>
                                            <div class="footer-widget__post-content">
                                                <p> <span class="icon-calendar"></span> October 25, 2024</p>
                                                <h4><a href="blog-details.php">Business Brilliance Starts <br>
                                                        Here</a></h4>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="400ms">
                                <div class="footer-widget__services">
                                    <h4 class="footer-widget__title">Service</h4>
                                    <ul class="footer-widget__page-link-list list-unstyled">
                                        <li>
                                            <a href="easy-drive-maintenance.php">
                                                <span class="icon-double-arrow-right"></span>
                                                <p>Digital Transformation
                                                    Advising</p>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="elite-auto-services.php">
                                                <span class="icon-double-arrow-right"></span>
                                                <p>Strategic Planning
                                                    Workshops</p>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="smooth-ride-vehicle-care.php">
                                                <span class="icon-double-arrow-right"></span>
                                                <p>Growth
                                                    Catalyst Program</p>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="careful-car-service-station.php">
                                                <span class="icon-double-arrow-right"></span>
                                                <p>Business Brilliance
                                                    Starts Here</p>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="auto-pro-mechanic-shop.php">
                                                <span class="icon-double-arrow-right"></span>
                                                <p>Customer Experience
                                                    Evaluation</p>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="site-footer__bottom">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="site-footer__bottom-inner">
                                <div class="site-footer__copyright">
                                    <p class="site-footer__copyright-text">Copyright ©2024 <a
                                            href="about.php">Crank</a>.
                                        All rights reserved.</p>
                                </div>
                                <div class="site-footer__bottom-menu-box">
                                    <ul class="list-unstyled site-footer__bottom-menu">
                                        <li><a href="about.php">Trems & Condition</a></li>
                                        <li><a href="about.php">Privacy Policy</a></li>
                                        <li><a href="about.php">Contact Us</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!--Site Footer End-->
</div><!-- /.page-wrapper -->
<?php require_once('parts/header/mobile-menu.php'); ?>

    <!-- JS Here -->
<?php require_once('parts/app/app-js.php');?>
</body>

</html>