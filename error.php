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

        
        <!-- td-error-area-start -->
        <div class="td-error-area pt-180 pb-200">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        <div class="td-error-wrap">
                            <div class="td-error-thumb">
                                <img src="assets/img/error/error.php" alt="">
                            </div>
                            <div class="td-error-content text-center">
                                <h2 class="td-error-title mb-20">Error Page!</h2>
                                <p class="mb-30">Sorry! This Page is Not Available!</p>
                                <a class="td-btn" href="index">Go to Homepage</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- td-error-area-end -->


        <!-- td-cta-area-start -->
        <?php include("include/newsletter.php");?>
        <!-- td-cta-area-end -->

    </main>
    <!-- main-area-end -->

    <!-- footer-area-start -->
    <?php include("include/footer.php");?>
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

