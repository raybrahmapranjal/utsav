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

        <!-- td-about-area-start -->
        <div class="td-about-area pt-140 pb-50 p-relative fix">
            <h2 class="td-about-4-bigtitle td-team-bigtext">
                About
            </h2>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-6 col-lg-12">
                        <div class="td-about-4-thumb-wrap mr-45 mb-30">
                            <div class="row align-items-end">
                                <div class="col-lg-7 col-md-7 col-sm-7">
                                    <div class="td-about-4-thumb mb-25">
                                        <img class="w-100 thumb wow td-animetion-left" data-wow-duration="1.5s" data-wow-delay="0.2s" src="assets/img/gallery/img1.jpeg" alt="">
                                    </div>
                                </div>
                                <div class="col-lg-5 col-md-5 col-sm-5">
                                    <div class="td-about-4-thumb text-center mb-25">
                                        <!-- <img class="mb-25 tdtranslateX2" src="assets/img/about/about-details/shape-2.png" alt=""> -->
                                        <img class="w-100 thumb wow td-animetion-right" data-wow-duration="1.5s" data-wow-delay="0.2s" src="assets/img/gallery/img2.jpeg" alt="">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="td-about-4-thumb-2 p-relative text-center pb-40 mb-25 pl-70 mr-70">
                                        <!-- <img class="td-about-4-shape up-down" src="assets/img/about/about-details/shape.png" alt=""> -->
                                        <img class="w-100 thumb wow td-animetion-top" data-wow-duration="1.5s" data-wow-delay="0.2s" src="assets/img/gallery/img3.jpeg" alt="">
                                    </div>
                                </div>
                            </div>                        
                        </div>
                    </div>
                     <?php 
 
                        $read = $crud->Read("about", "1");
                        if ($read) {
                            $title = $read[0]['title'];
                            $head = $read[0]['head'];
                            $description = $read[0]['description'];
                            $link = $read[0]['link'];
                            // $link = str_replace("watch?v=", "embed/", $youtube_link);

                            $thumbnail = $read[0]['thumbnail'];
                            $pdf = $read[0]['event_organiser'];
                             if (strpos($link, 'youtu.be') !== false) {
                                $parts = parse_url($link);
                                $video_id = ltrim($parts['path'], '/'); 
                                $query = isset($parts['query']) ? '?' . $parts['query'] : '';
                                $link = "https://www.youtube.com/watch?v=" . $video_id . $query;
                            } elseif (strpos($link, 'youtube.com/watch') !== false) {
                                $link = str_replace("watch?v=", "embed/", $link);
                                $isYoutube = true;
                            }
                                
                    ?>
                    <div class="col-xl-6 col-lg-9">
                        <div class="td-about-3-content-wrap ml-20 mb-15 wow fadeInRight" data-wow-duration="1.5s" data-wow-delay="0.2s">
                            <span class="td-section-subtitle td-section-subtitle-2 td-section-subtitle-3 mb-15"><?php echo $title;?></span>
                            <!--<h2 class="td-section-title mb-15"><?php echo $head; ?></h2>-->
                            <p class="para para-2 mb-30"><?php echo $description; ?></p>
                            <div class="td-about-3-clients d-flex flex-wrap">
                                <div class="mb-15 items mr-40 d-flex align-items-center">
                                    <span class="mb-10 mr-15 icon">
                                        <i class="flaticon-meeting"></i>
                                    </span>
                                    <h5 class="title">1L+ सत्संगी<br></h5>
                                </div>
                                <!--<div class="mb-15 items d-flex align-items-center">-->
                                <!--    <span class="mb-10 mr-15 icon">-->
                                <!--        <i class="flaticon-handshake"></i>-->
                                <!--    </span>-->
                                <!--    <h5 class="title">Connect with<br> Industry Leaders</h5>-->
                                <!--</div>-->
                            </div>
                            
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- td-about-area-end -->

        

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
       


                                <!-- td-testimonial-area-start -->
                                <div class="td-testimonial-area fix green-bg">
                                    <div class="container-fluid p-0">
                                        <div class="row gx-0">
                                            <div class="col-lg-6">
                                                <div class="td-testimonial-3-wrap pt-160 pb-160 p-relative">
                                                    
                                                    <h2 class="td-section-title text-white mb-35">Reception Committee<br> Members</h2>
                                                    <!--<span class="td-section-subtitle td-section-subtitle-2 mb-20">Click Here to download</span></a>-->
                                                    <button class="td-section-subtitle td-section-subtitle-2 mb-20" id="openPdfBtn" data-pdf="admin/<?php echo $pdf; ?>">
                                                       Click Here for Committee Members Detail
                                                    </button>

                                                    
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                
                                                <div class="td-testimonial-3-video bg-position jarallax" data-background="admin/<?php echo $logo; ?>">
                                                   <?php if ($isYoutube) : ?>
                                                    <a class="td-video-play popup-video td-pulse-border" href="<?php echo $link; ?>">
                                                        <span class="p-relative z-index-11">
                                                            <svg width="20" height="24" viewBox="0 0 20 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M19.8571 12L0.571429 23.1346L0.57143 0.865352L19.8571 12Z" fill="currentColor" />
                                                            </svg>
                                                        </span>
                                                    </a>
                                                <?php else : ?>
                                                    <a class="td-video-play td-pulse-border" href="<?php echo $link; ?>" target="_blank" rel="noopener noreferrer">
                                                        <span class="p-relative z-index-11">
                                                            <svg width="20" height="24" viewBox="0 0 20 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M19.8571 12L0.571429 23.1346L0.57143 0.865352L19.8571 12Z" fill="currentColor" />
                                                            </svg>
                                                        </span>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php }?>
        <!-- td-testimonial-area-end -->
        <!-- td-team-area-start -->
        <div class="td-team-area pt-140 pb-120 fix p-relative">
            <h2 class="td-team-3-bigtitle td-team-bigtext">
                SPEKAERS
            </h2>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xxl-5 col-xl-6 col-lg-7">
                        <div class="td-schedule-2-title-wrap text-center mb-40 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay="0.3s">
                            <!--<span class="td-section-subtitle td-section-subtitle-2 td-section-subtitle-3 mb-25"> Members</span>-->
                            <!--<h2 class="td-section-title">Our Amazing & learned event Members</h2>-->
                        </div>
                    </div>
                </div>
                <div class="row">
                     <?php 
                        
                        $readMembers = $crud->Read('members', "1 limit 4"); 

                        if ($readMembers) {
                            
                        foreach ($readMembers as $members) {
                        $name = $members['name'];
                        $designation = $members['designation'];
                        $image = $members['image'];
                    ?>

                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6  wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".2s">
                        <div class="td-team-item mb-25 bg-position p-relative" data-background="assets/img/team/bg.png">
                            <div class="td-team-content">
                                <h3 class="td-team-member-name mb-0"><a href="team-details.html"><?php echo$name;?></a></h3>
                                <!--<span class="td-team-member-position"><?php echo$designation;?></span>-->
                            </div>
                            <div class="td-team-thumb text-center">
                                <img src="admin/<?php echo $image;?>" alt="">
                            </div>
                            
                        </div>
                    </div>
                     <?php }}?>
                    
                    
                </div>
            </div>
        </div>
        <!-- td-team-area-end -->

        <!-- PDF Viewer Modal -->
        <div id="pdfModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:9999; overflow:auto;">
            <div style="position:relative; margin:20px auto; width:95%; max-width:900px; background:#fff; padding:15px; border-radius:8px; box-sizing:border-box;">
                <button id="closePdf" style="position:absolute; top:10px; right:10px; font-size:24px; cursor:pointer; background:none; border:none; color:#333;">✖</button>
                <div id="pdf-viewer" style="width:100%; max-height:80vh; overflow-y:auto;"></div>
            </div>
        </div>


        <!-- td-cta-area-start -->
        <?php include("include/newsletter.php");?>
        <!-- td-cta-area-end -->
         <style>
        
            .preloader.preloader-test {
                background: rgba(0, 0, 0, 0.5); /* dark semi-transparent overlay */
            }
            </style>
    </main>
    <!-- main-area-end -->

    <!-- footer-area-start -->
    <?php include("include/footer.php");?>
    <!-- footer-area-end -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
    <script>
    const pdfjsLib = window['pdfjs-dist/build/pdf'];
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js';
    
    const preloader = document.querySelector('.preloader');
    const modal = document.getElementById('pdfModal');
    const viewer = document.getElementById('pdf-viewer');
    const openBtn = document.getElementById('openPdfBtn');
    const closeBtn = document.getElementById('closePdf');
    
    function showPreloader() { 
        preloader.classList.add('preloader-test'); 
        preloader.style.display = 'flex'; 
    }
    
    function hidePreloader() { 
        preloader.style.display = 'none'; 
        preloader.classList.remove('preloader-test'); 
    }
    
    openBtn.addEventListener('click', function() {
        const url = this.dataset.pdf;
        viewer.innerHTML = ''; // clear previous PDF
        showPreloader();
    
        pdfjsLib.getDocument(url).promise.then(pdf => {
            let pagesRendered = 0;
            modal.style.display = 'block';
    
            for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
                pdf.getPage(pageNum).then(page => {
                    const containerWidth = viewer.clientWidth;
                    const viewport = page.getViewport({ scale: 1 });
    
                    // High-resolution scaling
                    const scale = (containerWidth / viewport.width) * window.devicePixelRatio;
                    const scaledViewport = page.getViewport({ scale });
    
                    const canvas = document.createElement('canvas');
                    canvas.style.display = 'block';
                    canvas.style.width = '100%';
                    canvas.style.margin = '10px auto';
                    canvas.width = scaledViewport.width;
                    canvas.height = scaledViewport.height;
                    viewer.appendChild(canvas);
    
                    const renderContext = { canvasContext: canvas.getContext('2d'), viewport: scaledViewport };
                    page.render(renderContext).promise.then(() => {
                        pagesRendered++;
                        if (pagesRendered === pdf.numPages) {
                            hidePreloader();
                        }
                    });
                });
            }
        }).catch(err => {
            console.error(err);
            hidePreloader();
            modal.style.display = 'none';
        });
    });
    
    // Close modal
    closeBtn.addEventListener('click', () => modal.style.display = 'none');
    modal.addEventListener('click', e => { if (e.target === modal) modal.style.display = 'none'; });
    
    // Redraw canvases on resize
    window.addEventListener('resize', () => {
        const canvases = viewer.querySelectorAll('canvas');
        canvases.forEach(canvas => {
            const containerWidth = viewer.clientWidth;
            canvas.style.width = containerWidth + 'px';
            canvas.style.height = (canvas.height / canvas.width) * containerWidth + 'px';
        });
    });
    </script>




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

