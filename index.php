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

    <!-- main-area -->
    <main>

        <!-- td-hero-area-start -->
        <?php include("include/hero-section.php");?>
        <!-- td-hero-area-end -->

        <!-- td-about-area-start -->
        <?php include("include/about-us.php");?>
        <!-- td-about-area-end -->

        <!-- td-team-area-start -->
        <?php include("include/members.php");?>
        <!-- td-team-area-end -->

        <!-- td-banner-area-start -->
        <?php 
 
            $read = $crud->Read("parallex", "1");
            if ($read) {
                $title = $read[0]['title'];
                $head = $read[0]['head'];
                $description = $read[0]['description'];
                
                $image = $read[0]['image'];
                    
        ?>
        <div class="td-banner-area td-banner-spacing bg-position jarallax" data-background="admin/<?php echo $image?>">
            <div class="container">
                <div class="row">
                    <div class="col-xl-7 col-lg-9">
                        <div class="td-banner-title-wrap">
                            <span class="td-section-subtitle mb-20  wow fadeInLeft" data-wow-duration=".9s" data-wow-delay=".2s"><?php echo $title;?></span>
                            <h2 class="td-section-title mb-15  wow fadeInLeft" data-wow-duration=".9s" data-wow-delay=".4s"><?php echo $head;?></h2>
                         <!--    <p class="mb-35  wow fadeInLeft" data-wow-duration=".9s" data-wow-delay=".6s">Like previous year this year we are arranging world marketing <br>
                                summit 2025. Its the gathering of all the big</p> -->
                            <a class="td-btn td-left-right  wow fadeInLeft" data-wow-duration=".9s" data-wow-delay=".8s" href="event-details">
                                <span class="mr10 td-text d-inline-block mr-5">See event Details</span>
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
        <!-- td-banner-area-end -->
        <?php }?>

        <!-- td-text-slider-area-start -->
        <div class="td-text-slider-area td-text-slider-spacing">
            <div class="container-fluid">
                <div class="row">
                   <div class="swiper-container td-text-slider-active">
                      <div class="swiper-wrapper slide-transtion">
                         <div class="swiper-slide">
                            <div class="td-text-slider-item">
                               <h3 class="text">Priti-Lagnik Maha Mahotsav 2025 </h3>
                               <img src="assets/img/text/round.png" alt="round">
                            </div>
                         </div>
                         <div class="swiper-slide">
                            <div class="td-text-slider-item">
                               <h3 class="text">Priti-Lagnik Maha Mahotsav 2025</h3>
                               <img src="assets/img/text/round.png" alt="round">
                            </div>
                         </div>
                         <div class="swiper-slide">
                            <div class="td-text-slider-item">
                               <h3 class="text">Priti-Lagnik Maha Mahotsav 2025</h3>
                               <img src="assets/img/text/round.png" alt="round">
                            </div>
                         </div>
                         <div class="swiper-slide">
                            <div class="td-text-slider-item">
                               <h3 class="text">Priti-Lagnik Maha Mahotsav 2025</h3>
                               <img src="assets/img/text/round.png" alt="round">
                            </div>
                         </div>
                         <div class="swiper-slide">
                            <div class="td-text-slider-item">
                                <h3 class="text">Priti-Lagnik Maha Mahotsav 2025</h3>
                               <img src="assets/img/text/round.png" alt="round">
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
        </div>
        <!-- td-text-slider-area-end -->


        <!-- td-gallery-area-start -->
        <div class="td-gallery-area pt-140 pb-125">
            <div class="container">
                <div class="row">

                    <div class="col-lg-12">
                        <div class="td-team-title-wrap text-center mb-50  wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".2s">
                            <!-- <span class="td-section-subtitle mb-25">Learn From Spekaers</span> -->
                            <h2 class="td-section-title">Photo Gallery<br></h2>
                        </div>
                    </div>
                    <?php 
                        
                        $readPhotos = $crud->Read('photogallery', "1 limit 6"); 

                        if ($readPhotos) {
                            
                        foreach ($readPhotos as $photos) {
                        $image = $photos['img'];
                        
                    ?>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="photo-card">
                            <a class="popup-image" href="admin/<?php echo $image; ?>">
                                <div class="photo-card-thumb">
                                    <img src="admin/<?php echo $image; ?>" alt="thumb">
                                </div>
                            </a>
                        </div>
                    </div>

                    <?php }}?>
                </div>
            </div>
        </div>
        
       <!-- td-video-gallery-area-start -->
<div class="td-brands-area blue-bg pt-110 pb-115">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="td-brands-title-wrap mb-45 wow fadeInLeft" data-wow-duration=".9s" data-wow-delay=".2s">
                    <span class="td-section-subtitle mb-20">Video Gallery</span>
                    <h2 class="td-section-title">Trusted by over 150 organizations in more than 50 countries</h2>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Video Item 1 -->
            <?php 
                        
                $readVideos = $crud->Read('videogallery', "1 limit 6"); 

                if ($readVideos) {
                    
                foreach ($readVideos as $videos) {
                $link = $videos['video_link'];
                $thumbnail = $videos['thumbnail'];
                
            ?>
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="td-about-thumb-wrap bg-position p-relative text-center" data-background="assets/img/about/flower.png">
                    <div class="td-about-thumb">
                        <img src="admin/<?php echo $thumbnail;?>" alt="">
                    </div>
                    <div class="td-about-video-inner text-center">
                        <a class="td-video-play popup-video td-pulse-border" href="<?php echo $link;?>">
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
<!-- td-video-gallery-area-end -->



        

        <!-- td-map-area-start -->
        <div class="td-map-area fix">
            <div class="td-map-inner">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3572.1588621629703!2d89.9976782!3d26.4506077!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39e27f006e1a5e55%3A0x7fc49620cb473b2!2sPriti%20Lagnik%20Maha%20Mahotsav!5e0!3m2!1sen!2sin!4v1764669977684!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
        <!-- td-map-area-end -->

        <!-- td-text-slider-area-start -->
        <div class="td-text-slider-area td-text-slider-spacing">
            <div class="container-fluid">
                <div class="row">
                   <div class="swiper-container td-text-slider-active">
                      <div class="swiper-wrapper slide-transtion">
                         <div class="swiper-slide">
                            <div class="td-text-slider-item">
                               <h3 class="text">Priti-Lagnik Maha Mahotsav 2025</h3>
                               <img src="assets/img/text/round.png" alt="round">
                            </div>
                         </div>
                         <div class="swiper-slide">
                            <div class="td-text-slider-item">
                               <h3 class="text">Priti-Lagnik Maha Mahotsav 2025</h3>
                               <img src="assets/img/text/round.png" alt="round">
                            </div>
                         </div>
                         <div class="swiper-slide">
                            <div class="td-text-slider-item">
                               <h3 class="text">Priti-Lagnik Maha Mahotsav 2025</h3>
                               <img src="assets/img/text/round.png" alt="round">
                            </div>
                         </div>
                         <div class="swiper-slide">
                            <div class="td-text-slider-item">
                               <h3 class="text">Priti-Lagnik Maha Mahotsav 2025</h3>
                               <img src="assets/img/text/round.png" alt="round">
                            </div>
                         </div>
                         <div class="swiper-slide">
                            <div class="td-text-slider-item">
                                <h3 class="text">Priti-Lagnik Maha Mahotsav 2025</h3>
                               <img src="assets/img/text/round.png" alt="round">
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
        </div>
        <!-- td-text-slider-area-end -->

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

