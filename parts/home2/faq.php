        <!--Faq Two Start -->
        <section class="faq-two">
            <div class="faq-two__wrap">
                <div class="faq-two__shape-bg"
                    style="background-image: url(assets/images/shapes/faq-two-shape-bg.png);"></div>
                <div class="faq-two__shape-1"></div>
                <div class="faq-two__shape-2"></div>
                <div class="container">
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="faq-two__left">
                                <h2 class="faq-two__title">Ask Some Question</h2>
                                <div class="accrodion-grp" data-grp-name="faq-one-accrodion">
                                    <div class="accrodion">
                                        <div class="accrodion-title">
                                            <div class="faq-two__accrodion-title-count"></div>
                                            <h4>Are scheduled service intervals important for my car?</h4>
                                        </div>
                                        <div class="accrodion-content">
                                            <div class="inner">
                                                <p>Car service is essential for Car service maintaining performance and
                                                    the
                                                    longevity of vehicle. From oil changes</p>
                                            </div><!-- /.inner -->
                                        </div>
                                    </div>
                                    <div class="accrodion active">
                                        <div class="accrodion-title">
                                            <div class="faq-two__accrodion-title-count"></div>
                                            <h4>How can I maximize my fuel efficiency?</h4>
                                        </div>
                                        <div class="accrodion-content">
                                            <div class="inner">
                                                <p>Car service is essential for Car service maintaining performance and
                                                    the
                                                    longevity of vehicle. From oil changes</p>
                                            </div><!-- /.inner -->
                                        </div>
                                    </div>
                                    <div class="accrodion">
                                        <div class="accrodion-title">
                                            <div class="faq-two__accrodion-title-count"></div>
                                            <h4>Can regular maintenance prevent major repairs?</h4>
                                        </div>
                                        <div class="accrodion-content">
                                            <div class="inner">
                                                <p>Car service is essential for Car service maintaining performance and
                                                    the
                                                    longevity of vehicle. From oil changes</p>
                                            </div><!-- /.inner -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="faq-two__right wow slideInRight" data-wow-delay="100ms"
                                data-wow-duration="2500ms">
                                <form class="contact-form-validated faq-two__form" method="POST" action="assets/inc/sendemail.php" novalidate="novalidate">
                                    <h2 class="faq-two__form-title">Appiontment Now</h2>
                                    <div class="row">
                                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                        <div class="col-xl-6 col-lg-6">
                                            <div class="faq-two__input-box">
                                                <input type="text" name="name" placeholder="Your Name" required="">
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6">
                                            <div class="faq-two__input-box">
                                                <input type="email" name="email" placeholder="Your Email" required="">
                                            </div>
                                        </div>
                                        <div class="col-xl-12">
                                            <div class="faq-two__input-box">
                                                <div class="select-box">
                                                    <select class="wide">
                                                        <option data-display="Choose a Option">Choose a Option</option>
                                                        <option value="1">Choose a Option 01</option>
                                                        <option value="2">Choose a Option 02</option>
                                                        <option value="3">Choose a Option 03</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-12">
                                            <div class="faq-two__input-box text-message-box">
                                                <textarea name="message" placeholder="Message here.."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-xl-12">
                                            <div class="faq-two__btn-box">
                                                <button type="submit" class="thm-btn faq-two__btn">Appintment Now<span
                                                        class="icon-arrow-up-right"></span></button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="result"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Faq Two End -->