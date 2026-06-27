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

                <div class="row g-4" id="video-gallery-wrapper"></div>

                <div class="text-center mt-4">
                    <button id="loadVideoBtn" class="btn btn-primary">Load More</button>
                </div>

            </div>
        </div>

        <!-- td-postbox-area-end -->
            <!-- td-cta-area-start -->
        <?php include("include/newsletter.php");?>
        <!-- td-cta-area-end -->
    </main>
    <!-- main-area-end -->
    <style type="text/css">


    .preloader.preloader-test {
        background: rgba(0, 0, 0, 0.5); /* dark semi-transparent overlay */
    }
    .td-about-thumb {
    width: 100%;          /* full container width */
    aspect-ratio: 2 / 1;  /* width : height */
    overflow: hidden;
}

.td-about-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;    /* fills container, may crop */
    display: block;
}


    </style>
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
    <script>

document.addEventListener("DOMContentLoaded", () => {

    let offset = 0;
    let limit = 3;
    let isLoading = false;

    const preloader = document.querySelector(".preloader");
    const loadBtn = document.getElementById("loadVideoBtn");
    const gallery = document.getElementById("video-gallery-wrapper");

    function showPreloader(withOverlay = false) {
        if (withOverlay) preloader.classList.add("preloader-test");
        preloader.style.display = "flex";
    }

    function hidePreloader() {
        preloader.style.display = "none";
        preloader.classList.remove("preloader-test");
    }

    function loadVideos(showOverlay = false) {

    if (isLoading) return;
    isLoading = true;

    if (showOverlay) showPreloader(true);
    loadBtn.disabled = true;

    fetch(`admin/xhr/load-video-gallery?offset=${offset}`)
        .then(res => res.json())
        .then(data => {

            if (showOverlay) setTimeout(hidePreloader, 300);
            isLoading = false;

            if (data.length === 0) {
                loadBtn.textContent = "No more videos";
                loadBtn.disabled = true;
                return;
            }

            data.forEach(video => {
                let link = video.video_link;
                let isYoutube = false;

                // Detect YouTube links
                if (link.includes("youtu.be")) {
                    const parts = new URL(link);
                    const video_id = parts.pathname.slice(1); // remove leading '/'
                    const query = parts.search ? parts.search : '';
                    link = "https://www.youtube.com/watch?v=" + video_id + query;
                    isYoutube = true;
                } else if (link.includes("youtube.com/watch")) {
                    link = link.replace("watch?v=", "embed/");
                    isYoutube = true;
                }

                const col = document.createElement("div");
                col.className = "col-lg-4 col-md-4 col-sm-6 col-sx-12";

                col.innerHTML = `
                    <div class="td-about-thumb-wrap bg-position p-relative text-center">
                        <div class="td-about-thumb">
                            <img src="admin/${video.thumbnail}" alt="">
                        </div>
                        <div class="td-about-video-inner text-center">
                            ${
                                isYoutube
                                ? `<a class="td-video-play popup-video td-pulse-border" href="${link}">
                                        <span class="p-relative z-index-11">
                                            <svg width="20" height="24" viewBox="0 0 20 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M19.8571 12L0.571429 23.1346L0.57143 0.865352L19.8571 12Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                   </a>`
                                : `<a class="td-video-play td-pulse-border" href="${link}" target="_blank" rel="noopener noreferrer">
                                        <span class="p-relative z-index-11">
                                            <svg width="20" height="24" viewBox="0 0 20 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M19.8571 12L0.571429 23.1346L0.57143 0.865352L19.8571 12Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                   </a>`
                            }
                        </div>
                    </div>
                `;

                gallery.appendChild(col);
            });

            // Initialize Magnific Popup for YouTube links
            initVideoPopup();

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


    // INITIAL LOAD (no overlay)
    loadVideos(false);

    // LOAD MORE (with overlay)
    loadBtn.addEventListener("click", () => loadVideos(true));

});


function initVideoPopup() {
    $('.popup-video').magnificPopup({
        type: 'iframe'
    });
}
</script>


</body>

</html>

