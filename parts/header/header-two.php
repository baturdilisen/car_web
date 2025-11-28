       <?php
        require_once('parts/app/app.php');
        require_once('parts/preloader.php');
        require_once('parts/scroll-top-scroll.php');
        ?>
    <div class="page-wrapper">
        <header class="main-header-two">
            <div class="main-header-two__wrapper">
                <nav class="main-menu main-menu-two">
                    <div class="main-menu-two__wrapper">
                        <div class="container">
                            <div class="main-menu-two__wrapper-inner">
                                <div class="main-menu-two__left">
                                    <div class="main-header-two__logo">
                                        <a href="index.php"><img src="assets/images/resources/logo-1.png" alt=""></a>
                                    </div>
                                </div>
                                <div class="main-menu-two__main-menu-box">
                                    <a href="#" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>
                                    <?php require_once('parts/header/menu.php'); ?>
                                </div>
                                <div class="main-menu-two__right">
                                    <div class="main-menu-two__call">
                                        <div class="main-menu-two__call-icon">
                                            <i class="icon-phone"></i>
                                        </div>
                                        <div class="main-menu-two__call-content">
                                            <h5 class="main-menu-two__call-number"><a href="tel:23645689622">+236 (456)
                                                    896 22</a>
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </header>

        <div class="stricky-header stricked-menu main-menu main-menu-two">
            <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
        </div><!-- /.stricky-header -->