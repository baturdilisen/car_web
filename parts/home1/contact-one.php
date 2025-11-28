        <!--Contact One Start -->
        <section class="contact-one">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 wow slideInLeft" data-wow-delay="100ms" data-wow-duration="2500ms">
                        <div class="contact-one__left">
                            <div class="contact-one__left-content">
                                <div class="contact-one__shape-1"></div>
                                <div class="contact-one__shape-2"></div>
                                <div class="contact-one__title-box">
                                    <p>Car Repair</p>
                                    <h3>Expert Service for Your <br> best Vehicle</h3>
                                </div>
                                <form class="contact-form-validated contact-one__form" method="POST" action="assets/inc/sendemail.php" novalidate="novalidate">
                                    <div class="row">
                                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                        <div class="col-xl-6 col-lg-6">
                                            <div class="contact-one__input-box">
                                                <div class="select-box">
                                                    <select class="wide">
                                                        <option data-display="Make">Make</option>
                                                        <option value="1">Make 01</option>
                                                        <option value="2">Make 02</option>
                                                        <option value="3">Make 03</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6">
                                            <div class="contact-one__input-box">
                                                <input type="text" name="name" placeholder="Model" >
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6">
                                            <div class="contact-one__input-box">
                                                <input type="text" placeholder="Year" name="date" id="datepicker">
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6">
                                            <div class="contact-one__input-box">
                                                <input type="text" name="service" placeholder="Repair Needed">
                                            </div>
                                        </div>
                                        <div class="col-xl-12">
                                            <div class="contact-one__btn-box">
                                                <button type="submit" class="thm-btn contact-one__btn">Get
                                                    Estimate<span class="icon-arrow-up-right"></span></button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="result"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 wow slideInRight" data-wow-delay="100ms" data-wow-duration="2500ms">
                        <div class="contact-one__right">
                            <div class="contact-one__img">
                                <img src="assets/images/resources/contact-one-img-1.png" alt="">
                                <div class="contact-one__img-shape-1">
                                    <img src="assets/images/shapes/contact-one-img-shape-1.png" alt="">
                                </div>
                                <div class="contact-one__experience-box">
                                    <div class="contact-one__experience">
                                        <div class="contact-one__experience-icon-box">
                                            <div class="contact-one__experience-icon">
                                                <span class="icon-trophy"></span>
                                            </div>
                                            <div class="contact-one__experience-count-box">
                                                <h3 class="odometer" data-count="10">00</h3>
                                                <span>+</span>
                                            </div>
                                        </div>
                                        <p class="contact-one__experience-text">Years Of Experiences</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Contact One End -->