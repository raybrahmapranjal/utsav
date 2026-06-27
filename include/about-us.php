<?php 
$read = $crud->Read("about", "1");
if ($read) {
    $title = $read[0]['title'];
    $head = $read[0]['head'];
    $description = $read[0]['description'];
    $link = $read[0]['link'];
    $thumbnail = $read[0]['thumbnail'];

    if (strpos($link, 'youtu.be') !== false) {
        $parts = parse_url($link);
        $video_id = ltrim($parts['path'], '/');
        $query = isset($parts['query']) ? '?' . $parts['query'] : '';
        $link = "https://www.youtube.com/watch?v=" . $video_id . $query;
    } elseif (strpos($link, 'youtube.com/watch') !== false) {
        $link = str_replace("watch?v=", "embed/", $link);
    }
?>
<div class="td-about-area pt-150 bg-position pb-130" data-background="assets/img/about/bg.jpg">
    <div class="container">
        <div class="row justify-content-center mb-85">
            <div class="col-lg-11">
                <div class="td-about-title-wrap text-center mb-30 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".4s">
                    <span class="td-section-subtitle mb-30"><?php echo htmlspecialchars($title); ?></span>
                    <h2 class="td-section-title"><?php echo $description; ?></h2>
                </div>
                <div class="td-about-thumb-wrap bg-position p-relative text-center" data-background="assets/img/about/flower.png">
                    <div class="td-about-thumb">
                        <img src="admin/<?php echo htmlspecialchars($thumbnail); ?>" alt="">
                    </div>
                    <div class="td-about-video-inner text-center">
                        <a class="td-video-play popup-video td-pulse-border" href="<?php echo htmlspecialchars($link); ?>">
                            <span class="p-relative z-index-11">
                                <svg width="20" height="24" viewBox="0 0 20 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M19.8571 12L0.571429 23.1346L0.57143 0.865352L19.8571 12Z" fill="currentColor" />
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Magnific Popup JS initialization -->
<script>
$(document).ready(function() {
    $('.popup-video').magnificPopup({
        type: 'iframe',
        mainClass: 'mfp-fade',
        preloader: true,
        fixedContentPos: false
    });
});
</script>

<?php } ?>
