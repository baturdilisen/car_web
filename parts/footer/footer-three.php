<?php require_once('parts/search-popup.php'); ?>
<?php require_once('parts/header/sidebar.php'); ?>


    <!--Site Footer Three Start-->
    <footer class="site-footer-three">
        <div class="site-footer-three__wrap">
            <div class="site-footer-three__shape-1"></div>
            <div class="site-footer-three__shape-2"></div>
            <div class="site-footer-three__top">
                <div class="container">
                    <div class="site-footer-three__top-inner">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                                <div class="site-footer-three__left">
                                    <h2 class="site-footer-three__title">Subcribe To Our <br> Newsletter</h2>
                                    <form class="site-footer-three__newsletter-form" data-url="MC_FORM_URL" novalidate="novalidate">
                                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                        <div class="site-footer-three__newsletter-input">
                                            <input type="email" name="email" placeholder="Your email...">
                                        </div>
                                        <button type="submit" class="site-footer-three__newsletter-btn"><span
                                                class="icon-send"></span></button>
                                    </form>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                                <div class="site-footer-three__right">
                                    <ul class="list-unstyled site-footer-three__menu">
                                        <li><a href="index.php">Home</a></li>
                                        <li><a href="about.php">About Us</a></li>
                                        <li><a href="services.php">Services</a></li>
                                        <li><a href="products.php">Projects</a></li>
                                        <li><a href="blog.php">Blog</a></li>
                                        <li><a href="about.php">Page</a></li>
                                        <li><a href="contact.php">Contact</a></li>
                                    </ul>
                                    <div class="site-footer-three__social">
                                        <a href="#"><span class="icon-facebook-f"></span></a>
                                        <a href="#"><span class="icon-Vector"></span></a>
                                        <a href="#"><span class="icon-instagram"></span></a>
                                        <a href="#"><span class="icon-pintarest"></span></a>
                                    </div>
                                    <div class="site-footer-three__img-box">
                                        <div class="site-footer-three__road">
                                            <img src="assets/images/shapes/site-footer-three-road.png" alt="">
                                        </div>
                                        <div class="site-footer-three__img">
                                            <img src="assets/images/resources/site-footer-three-img.png" alt="">
                                        </div>
                                    </div>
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
                                            href="index.php">Crank</a>.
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
    <!--Site Footer Three End-->
    
</div><!-- /.page-wrapper -->
<?php require_once('parts/header/mobile-menu.php'); ?>

    <!-- JS Here -->
<?php require_once('parts/app/app-js.php');?>
</body>

</html>