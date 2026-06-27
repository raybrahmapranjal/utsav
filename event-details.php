<?php include("include/head.php");?>

<body>

    <!-- Preloader Start -->
    <div class="preloader">
        <div class="loader"></div>
    </div>
    <!-- Preloader End -->

    <!-- Scroll-top -->
    <button class="scroll__top scroll-to-target" data-target="html">
        <i class="fa-sharp fa-regular fa-arrow-up"></i>
    </button>
    <!-- Scroll-top-end-->

    

    <!-- header-area -->
    <?php include("include/header.php");?>
    <!-- header-area-end -->

    <!-- main-area -->
    <main>

        <!-- td-breadcrumb-area-start -->
        <?php include("include/breadcrumb.php");?>
        <!-- td-breadcrumb-area-end -->

        <!-- td-schedule-area-start -->
        <div class="td-schedule-area bg-position pt-140 pb-140" data-background="assets/img/schedule/bg.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="td-schedule-title-wrap text-center mb-45 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".2s">
                            <span class="td-section-subtitle mb-25">Event Schedule</span>
                            <h2 class="td-section-title">Our Events Schedule Plan</h2>
                            <p class="td-section-text">Like previous year this year we are arranging world marketing <br>
                                summit 2025. Its the gathering of all the big</p>
                        </div>
                        <div class="nav td-schedule-tab-btn justify-content-center mb-30" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                            <button class="nav-link active" id="v-pills-health-tab" data-bs-toggle="pill" data-bs-target="#v-pills-health" type="button" role="tab" aria-controls="v-pills-health " aria-selected="false">
                                Day 02 - jan 11, 2025
                            </button>
                            
                         </div>
                        <div class="tp-contact-form-wrapper tp-black-bg9  tab-content" id="v-pills-tabContent">
                            <div class="tab-pane fade show active" id="v-pills-home1" role="tabpanel" aria-labelledby="v-pills-home1-tab">
                                <div class="td-schedule-bg">
                                    <div class="td-schedule-item">
                                        <div class="row gx-0 align-items-center">
                                            <div class="col-lg-2">
                                                <div class="td-schedule-time first text-center">
                                                    <span>09:00 am</span>
                                                    <span class="td-border"></span>
                                                    <span>10:00 am</span>
                                                </div>
                                            </div>
                                            <div class="col-lg-10">
                                                <div class="td-schedule-details first">
                                                    <div class="row">
                                                        <div class="col-lg-4 col-md-6 col-sm-6">
                                                            <div class="td-schedule-content mb-20">
                                                                <span>Topics</span>
                                                                <p class="m-0">Women in business conference</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2 col-md-6 col-sm-6">
                                                            <div class="td-schedule-content ml-15 mb-20">
                                                                <span>Speaker</span>
                                                                <p class="m-0">Ashton Porter</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-6">
                                                            <div class="td-schedule-content ml-35 mb-20">
                                                                <span>Venue</span>
                                                                <p class="m-0">Manhattan Club nyc</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-6">
                                                            <div class="td-schedule-content text-center mb-20">
                                                                <a class="td-btn td-left-right" href="events-details.html">
                                                                    <span class="mr10 td-text d-inline-block mr-5">Details</span>
                                                                    <span class="td-arrow-angle">
                                                                        <svg class="td-arrow-svg-top-right" width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                            <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />
                                                                            <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />
                                                                        </svg>
                                                                    </span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="td-schedule-item">
                                        <div class="row gx-0 align-items-center">
                                            <div class="col-lg-2">
                                                <div class="td-schedule-time text-center">
                                                    <span>10:00 am</span>
                                                    <span class="td-border"></span>
                                                    <span>11:00 am</span>
                                                </div>
                                            </div>
                                            <div class="col-lg-10">
                                                <div class="td-schedule-details">
                                                    <div class="row">
                                                        <div class="col-lg-4 col-md-6 col-sm-6">
                                                            <div class="td-schedule-content mb-20">
                                                                <span>Topics</span>
                                                                <p class="m-0">Women in business conference</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2 col-md-6 col-sm-6">
                                                            <div class="td-schedule-content ml-15 mb-20">
                                                                <span>Speaker</span>
                                                                <p class="m-0">Ashton Porter</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-6">
                                                            <div class="td-schedule-content ml-35 mb-20">
                                                                <span>Venue</span>
                                                                <p class="m-0">Manhattan Club nyc</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-6">
                                                            <div class="td-schedule-content text-center mb-20">
                                                                <a class="td-btn td-left-right" href="events-details.html">
                                                                    <span class="mr10 td-text d-inline-block mr-5">Details</span>
                                                                    <span class="td-arrow-angle">
                                                                        <svg class="td-arrow-svg-top-right" width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                            <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />
                                                                            <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />
                                                                        </svg>
                                                                    </span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="td-schedule-item">
                                        <div class="row gx-0 align-items-center">
                                            <div class="col-lg-2">
                                                <div class="td-schedule-time text-center">
                                                    <span>11:00 am</span>
                                                    <span class="td-border"></span>
                                                    <span>12:00 pm</span>
                                                </div>
                                            </div>
                                            <div class="col-lg-10">
                                                <div class="td-schedule-details">
                                                    <div class="row">
                                                        <div class="col-lg-4 col-md-6 col-sm-6">
                                                            <div class="td-schedule-content mb-20">
                                                                <span>Topics</span>
                                                                <p class="m-0">Women in business conference</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2 col-md-6 col-sm-6">
                                                            <div class="td-schedule-content ml-15 mb-20">
                                                                <span>Speaker</span>
                                                                <p class="m-0">Ashton Porter</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-6">
                                                            <div class="td-schedule-content ml-35 mb-20">
                                                                <span>Venue</span>
                                                                <p class="m-0">Manhattan Club nyc</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-6">
                                                            <div class="td-schedule-content text-center mb-20">
                                                                <a class="td-btn td-left-right" href="events-details.html">
                                                                    <span class="mr10 td-text d-inline-block mr-5">Details</span>
                                                                    <span class="td-arrow-angle">
                                                                        <svg class="td-arrow-svg-top-right" width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                            <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />
                                                                            <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />
                                                                        </svg>
                                                                    </span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="td-schedule-item">
                                        <div class="row gx-0 align-items-center">
                                            <div class="col-lg-2">
                                                <div class="td-schedule-time last text-center">
                                                    <span>12:00 pm</span>
                                                    <span class="td-border"></span>
                                                    <span>01:00 pm</span>
                                                </div>
                                            </div>
                                            <div class="col-lg-10">
                                                <div class="td-schedule-details last">
                                                    <div class="row">
                                                        <div class="col-lg-4 col-md-6 col-sm-6">
                                                            <div class="td-schedule-content mb-20">
                                                                <span>Topics</span>
                                                                <p class="m-0">Women in business conference</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2 col-md-6 col-sm-6">
                                                            <div class="td-schedule-content ml-15 mb-20">
                                                                <span>Speaker</span>
                                                                <p class="m-0">Ashton Porter</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-6">
                                                            <div class="td-schedule-content ml-35 mb-20">
                                                                <span>Venue</span>
                                                                <p class="m-0">Manhattan Club nyc</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-6">
                                                            <div class="td-schedule-content text-center mb-20">
                                                                <a class="td-btn td-left-right" href="events-details.html">
                                                                    <span class="mr10 td-text d-inline-block mr-5">Details</span>
                                                                    <span class="td-arrow-angle">
                                                                        <svg class="td-arrow-svg-top-right" width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                            <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />
                                                                            <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />
                                                                        </svg>
                                                                    </span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- td-schedule-area-end -->

        
        <!-- td-cta-area-start -->
        <?php include("include/newsletter.php");?>
        <!-- td-cta-area-end -->

    </main>
    <!-- main-area-end -->

    <!-- footer-area-start -->
    <?php include("include/footer-two.php");?>
    <!-- footer-area-end -->


    <!-- JS here -->
    <script src="assets/js/vendor/jquery.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/isotope.pkgd.min.js"></script>
    <script src="assets/js/ion.rangeSlider.min.js"></script>
    <script src="assets/js/imagesloaded.pkgd.min.js"></script>
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <script src="assets/js/jquery.odometer.min.js"></script>
    <script src="assets/js/jquery-appear.js"></script>
    <script src="assets/js/swiper-bundle.min.js"></script>
    <script src="assets/js/Jarallax.js"></script>
    <script src="assets/js/nice-select.js"></script>
    <script src="assets/js/ajax-form.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>

</html>

