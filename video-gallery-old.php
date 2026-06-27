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

        <!-- td-postbox-area-start -->
        <div class="td-postbox-area pt-140 pb-60">
            <div class="container">
                <div class="row g-4">
                    <?php 
                        
                        $readVideos = $crud->Read('videogallery', "1"); 

                        if ($readVideos) {
                            
                        foreach ($readVideos as $videos) {
                        $link = $videos['video_link'];
                        $thumbnail = $videos['thumbnail'];
                        
                    ?>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="td-about-thumb-wrap bg-position p-relative text-center" >
                            <div class="td-about-thumb">
                                <img src="admin/<?php echo $thumbnail;?>" alt="">
                            </div>
                            <div class="td-about-video-inner text-center">
                                <a class="td-video-play popup-video td-pulse-border" href="<?php $link;?>">
                                    <span class="p-relative z-index-11">
                                        <svg width="20" height="24" viewBox="0 0 20 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M19.8571 12L0.571429 23.1346L0.57143 0.865352L19.8571 12Z" fill="currentColor" />
                                        </svg>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>

                    
                    <?php }}?>
                    

                    
                </div>
            </div>
        </div>
        <!-- td-postbox-area-end -->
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

