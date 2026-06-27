<?php include("include/head.php");?>

<body>

    <!-- Preloader Start -->
    <div class="preloader" >
        <div class="loader"></div>
    </div>
    
    <!-- Preloader End -->

    <!-- Scroll-top -->
    <button class="scroll__top scroll-to-target" data-target="html">
        <i class="fa-sharp fa-regular fa-arrow-up"></i>
    </button>
    <!-- Scroll-top-end-->

    <!-- header-search -->
    

    <!-- header-area -->
    <?php include("include/header.php");?>
    <!-- header-area-end -->

    <!-- main-area -->
    <main>

        <!-- td-breadcrumb-area-start -->
        <?php include("include/breadcrumb.php");?>
        <!-- td-breadcrumb-area-end -->

        <!-- td-gallery-area-start -->
        <div class="td-gallery-area pt-140 pb-125">
            <div class="container">
                <div id="gallery-wrapper"  class="row">
                    <!-- Photos will load here -->
                </div>

                <div class="text-center mt-4">
                    <button id="loadMoreBtn" class="btn btn-primary" style="padding:10px 25px; font-size:16px;">
                        Load More
                    </button>
                </div>

                
            </div>
        </div>



        <!-- td-gallery-area-end -->

        <!-- td-cta-area-start -->
        <?php include("include/newsletter.php");?>
        <!-- td-cta-area-end -->

    </main>
    <!-- main-area-end -->

    <!-- footer-area-start -->
    <?php include("include/footer.php");?>
    <!-- footer-area-end -->

<style type="text/css">


.preloader.preloader-test {
    background: rgba(0, 0, 0, 0.5); /* dark semi-transparent overlay */
}
     .photo-card {
    width: 100%;          /* full container width */
    aspect-ratio: 2 / 1;  /* width : height */
    overflow: hidden;
}

.photo-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;    /* fills container, may crop */
    display: block;
}
</style>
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
    <script>
       document.addEventListener("DOMContentLoaded", () => {
            let offset = 0;
            let limit = 3;
            let isLoading = false;

            const preloader = document.querySelector(".preloader");
            const loadBtn = document.getElementById("loadMoreBtn");
            const gallery = document.getElementById("gallery-wrapper");
            // const gallery = document.querySelector(".row");


            function showPreloader(withOverlay = false) {
                if (withOverlay) preloader.classList.add("preloader-test");
                preloader.style.display = "flex";
            }

            function hidePreloader() {
                preloader.style.display = "none";
                preloader.classList.remove("preloader-test");
            }

            function loadGallery(showOverlay = false) {
                if (isLoading) return;
                isLoading = true;

                if (showOverlay) showPreloader(true);
                loadBtn.disabled = true;

                fetch(`admin/xhr/load-gallery?offset=${offset}`)
                    .then(res => res.json())
                    .then(data => {
                        if (showOverlay) setTimeout(hidePreloader, 300);
                        isLoading = false;

                        if (data.length === 0) {
                            loadBtn.textContent = "No more images";
                            loadBtn.disabled = true;
                            return;
                        }

                       data.forEach(photo => {
                            const col = document.createElement("div");
                            col.className = "col-lg-3 col-md-6 col-sm-6 col-6";

                            col.innerHTML = `
                                <div class="photo-card">
                                    <a class="popup-image" href="admin/${photo.img}">
                                        <img src="admin/${photo.img}" alt="photo" class="img-fluid">
                                    </a>
                                </div>
                            `;


                            gallery.appendChild(col);
                        });

                        // Reinitialize popup for newly added elements
                        initPopup();



                        offset += limit;
                        loadBtn.disabled = false;
                    })
                    .catch(err => {
                        console.error(err);
                        if (showOverlay) setTimeout(hidePreloader, 300);
                        isLoading = false;
                        loadBtn.disabled = false;
                    });
            }

            loadGallery(false);

            loadBtn.addEventListener("click", () => loadGallery(true));
        });

        function initPopup() {
            $('.popup-image').magnificPopup({
                type: 'image',
                gallery: {
                    enabled: true
                }
            });
        }


    </script>


</body>


</html>

