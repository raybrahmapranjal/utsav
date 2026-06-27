<?php 
$readBreadcrumb = $crud->Read("breadcrumb_banner", "1");

if ($readBreadcrumb) {

    $image = $readBreadcrumb[0]['img'];
?>
    <div class="td-breadcrumb-area td-breadcrumb-spacing bg-position" 
        data-background="admin/<?php echo $image; ?>" >
      
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="td-breadcrumb-title-wrap">
                        <h2 class="td-breadcrumb-title mb-10 wow td-animetion-left" 
                            data-wow-duration="1.5s" data-wow-delay="0.3s">
                            <?php echo $pageTitle; ?>
                        </h2>

                        <div class="td-breadcrumb-list wow td-animetion-right"
                            data-wow-duration="1.5s" data-wow-delay="0.3s">
                            <ul>
                                <li><a href="index">Home</a></li>
                                <li><i class="fa-sharp fa-solid fa-angle-right fa-fw"></i></li>
                                <li class="pages"><?php echo $pageTitle; ?></li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<style>
 .td-breadcrumb-area {
    position: relative;
    background-size: cover;
    background-position: center;
}

.td-breadcrumb-area::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.55);
    z-index: 1;
}


.td-breadcrumb-area > * {
    position: relative;
    z-index: 2;
}

</style>