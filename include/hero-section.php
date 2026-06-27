<?php 
 
    $read = $crud->Read("hero_section", "1");
    if ($read) {
        $title = $read[0]['title'];
        $description = $read[0]['description'];
        $event_date = $read[0]['event_date'];
        $event_date=date("d-m-Y", strtotime($event_date));
        $image = $read[0]['image'];
            
?>

<div class="td-hero-area td-hero-spacing bg-position p-relative fix" data-background="assets/img/hero/bg.jpg">
            <div class="td-hero-text-shape wow td-animetion-left" data-wow-duration="1.5s" data-wow-delay="1s">
                <svg viewBox="0 0 1170 409" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Define the path with an id -->
                    <path id="curvePath" d="M23 429.5C76.8333 368.5 221.4 250.7 369 267.5L629.5 318C705.333 331.333 836 343.5 903.5 174C943.5 107.667 1014 18 1200.5 31.4999" stroke="#FFBF00" stroke-width="60" fill="transparent"/>
                    
                    <!-- Text that follows the path, inside the curve -->
                    <text font-family="Arial" font-size="48" fill="black"font-weight="bold" text-anchor="middle">
                        <textPath href="#curvePath" startOffset="50%" dominant-baseline="middle"style="text-transform: uppercase;">
                            *<?php echo $title;?>*
                        </textPath>

                    </text>
                </svg>
                
            </div>
            <div class="container-fluid container-1680">
                <div class="row align-items-center">
                    <div class="col-xl-6 col-lg-8">
                        <div class="td-hero-content p-relative mb-30 pl-165">
                            
                            <h2 class="td-hero-title wow td-animetion-left" data-wow-duration="1.5s" data-wow-delay="0.3s"><?php echo $title;?> </h2>
                            <span class="td-hero-subtitle mb-10 wow td-animetion-left" data-wow-duration="1.5s" data-wow-delay="0.1s"><?php echo $event_date;?> </span>
                            <p class="td-hero-location wow mb-35 td-animetion-left" data-wow-duration="1.5s" data-wow-delay="0.5s" style="color: white"><?php echo $description;?></p>
                            <!--
                            <div class="td-hero-countdown mb-40 wow td-animetion-right" data-wow-duration="1.5s" data-wow-delay="0.7s">
                                <ul class="deal-counter ml0-md" id="makeTimer">
                                    <li class="list-inline-item days mb-20">00</li>
                                    <li class="list-inline-item hours mb-20">00</li>
                                    <li class="list-inline-item minutes mb-20">00</li>
                                    <li class="list-inline-item seconds mb-20">00</li>
                                </ul>
                            </div>
                            -->
                            
                           <a class="td-btn td-left-right wow  td-animetion-top" data-wow-duration="1.5s" data-wow-delay="0.9s" href="about-event">
                                <span class="mr10 td-text d-inline-block mr-5">DISCOVER MORE</span>
                                <span class="td-arrow-angle">
                                    <svg class="td-arrow-svg-top-right" width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />
                                        <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />
                                    </svg>
                                </span>
                            </a>
                             <?php 
 
                                $readSocial = $crud->Read("social_media", "1");
                                if ($readSocial) {
                                $whatsapp = $readSocial[0]['whatsapp_link'];
                                $fb = $readSocial[0]['fb_link'];
                                $insta = $readSocial[0]['insta_link'];
                                $yt = $readSocial[0]['youtube_link'];
                                        
                                            
                            ?>
                            <div class="td-hero-social d-flex align-items-center">
                                <span>Follow Us On:</span>
                                <span><a href="<?php echo $fb; ?>"><i class="fa-brands fa-facebook"style="color:#1877F2;"></i></a></span>
                                <span><a href="<?php echo $insta; ?>"><i class="fa-brands fa-instagram"style="color:#E4405F;"></i></a></span>
                                <span><a href="<?php echo $yt; ?>"><i class="fa-brands fa-youtube"style="color:#FF0000;"></i></a></span>
                                <span><a href="<?php echo $whatsapp; ?>"><i class="fa-brands fa-whatsapp"style="color:#25D366;"></i></a></span>
                                
                                <!-- <span>
                                    <a href="#">
                                        <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M13.8679 1.60596H16.4382L10.8229 8.02398L17.4289 16.7575H12.2564L8.20515 11.4607L3.56956 16.7575H0.997689L7.00391 9.89267L0.666687 1.60596H5.97049L9.6325 6.44745L13.8679 1.60596ZM12.9658 15.219H14.3901L5.1966 3.06361H3.66824L12.9658 15.219Z" fill="currentColor" />
                                        </svg>
                                    </a>
                                </span> -->
                                <span class="hero-border"></span>
                            </div>
                        <?php }?>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-12">
                        <div class="td-hero-thumb mb-30 p-relative">
                            <!--<div class="td-hero-shape-one up-down">-->
                            <!--    <img src="assets/img/hero/shape.png" alt="">-->
                            <!--</div>-->
                            <!--<div class="td-hero-shape-two up-down">-->
                            <!--    <img src="assets/img/hero/shape.png" alt="">-->
                            <!--</div>-->
                            <img class="w-100" src="admin/<?php echo $image;?>" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>