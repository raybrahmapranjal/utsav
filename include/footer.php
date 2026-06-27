<footer>
        <div class="td-footer-area td-footer-2-spacing bg-position" data-background="assets/img/footer/bg.jpg">
            <div class="container">
                <div class="row mb-15">
                     <?php 
 
                        $readContact = $crud->Read("contact", "1");
                        if ($readContact) {
                            $phone = $readContact[0]['phone'];
                            $email = $readContact[0]['email'];
                            $address = $readContact[0]['address'];
                            $map_link = $readContact[0]['map_link'];
                            
                                
                    ?>
                    <div class="col-xl-3 col-lg-3 col-md-5">
                        <div class="td-footer-widget mb-40">
                            <div class="td-footer-logo mb-20">
                                <a href="index.html"><img src="admin/<?php echo $logo; ?>"data-width="120" alt="logo"></a>
                            </div>
                            <p class="text mb-10"><?php echo $address;?></p>
                            <a class="number mb-10 d-inline-block" href="tel:+123(55)90067990"><?php echo $phone;?></a>
                            <a class="email" href="mailto:info@gmail.com"><?php echo $email;?></a>
                        </div>
                    </div>
                    <?php }?>
                    <div class="col-xl-5 col-lg-4 col-md-7">
                        <div class="td-footer-widget space ml-90 mb-40">
                            <h3 class="td-footer-title mb-20">Quick links</h3>
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                    <div class="td-footer-links">
                                        <ul>
                                            <li><a href="about-event">About this Event</a></li>
                                            <li><a href="contact">Venue</a></li>
                                            
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                    <div class="td-footer-links">
                                        <ul>
                                             <li><a href="video-gallery">Video Gallery</a></li>
                                            <li><a href="photo-gallery">Photo Gallery</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-5 col-md-6">
                        <div class="td-footer-2-widget space ml-90 mb-40">
                            <h3 class="td-footer-title mb-25">Recent Photo</h3>
                            <div class="row row-cols-3 gx-10">
                                 <?php 
                        
                                   $readPhotos = $crud->Read('photogallery', "1 ORDER BY id DESC LIMIT 6");
 
            
                                    if ($readPhotos) {
                                        
                                    foreach ($readPhotos as $photos) {
                                    $image = $photos['img'];
                                    
                                ?>
                                <div class="td-instagram-link col mb-10">
    <a href="admin/<?php echo $image;?>" class="popup-image">
        <img class="footer-photo" src="admin/<?php echo $image;?>" alt="footer4">
        <i class="fa-sharp fa-solid fa-plus"></i>
    </a>
</div>

                                <?php }}?>
                               
                             </div>
                        </div>
                    </div>
                </div>
                <style>
                    .td-instagram-link {
    position: relative;
}

.footer-photo {
    width: 100%;
    aspect-ratio: 3 /2 ; /* perfect square */
    overflow: hidden;
}
.gallery-img {
 width: 100%;
    height: 100%;
    object-fit: cover;    /* fills container, may crop */
    display: block;
}

                </style>
                <div class="row">
                    <div class="col-12">
                        <div class="td-footer-bottom pt-40 pb-15">
                            <div class="row align-items-center">
                                <div class="col-md-9">
                                    <div class="td-footer-bottom-copyright mb-30">
                                        <a href="https://smartbtr.com/"><p>Site Maintained by SmartBTR.</p></a>
                                        <div class="visitor-counter">
                                            Total Website Visitors: <b><?php echo number_format($visitor_count); ?></b>
                                        </div>
                                    </div>
                                </div>
                                <?php 
 
                                $readSocial = $crud->Read("social_media", "1");
                                if ($readSocial) {
                                $whatsapp = $readSocial[0]['whatsapp_link'];
                                $fb = $readSocial[0]['fb_link'];
                                $insta = $readSocial[0]['insta_link'];
                                $yt = $readSocial[0]['youtube_link'];
                                        
                                            
                                ?>
                                    <div class="col-md-3">
                                        <div class="td-footer-bottom-social text-right mb-30">
                                            <span><a href="<?php echo $fb; ?>"><i class="fa-brands fa-facebook"style="color:#1877F2;"></i></a></span>
                                    <span><a href="<?php echo $insta; ?>"><i class="fa-brands fa-instagram"style="color:#E4405F;"></i></a></span>
                                    <span><a href="<?php echo $yt; ?>"><i class="fa-brands fa-youtube"style="color:#FF0000;"></i></a></span>
                                    <span><a href="<?php echo $whatsapp; ?>"><i class="fa-brands fa-whatsapp"style="color:#25D366;"></i></a></span>
                                        </div>
                                    </div>
                                </div>
                            <?php }?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>