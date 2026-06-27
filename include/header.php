<header class="td-header-height">
        <div id="header-sticky" class="td-header__area z-index-999 td-transparent  header-mobile-spacing">
            <div class="container-fluid container-1680">
                <div class="row align-items-center">
                    <div class="col-xxl-9 col-xl-10 col-lg-10 col-6">
                        <div class="tdmenu__wrap d-flex align-items-center justify-content-between">
                            <div class="logo">
                                <a class="logo-1 logo-sticky-none" href="index"><img data-width="80" src="admin/<?php echo $logo; ?>" alt="Logo"></a>
                                <a class="logo-2 d-none" href="index"><img data-width="80" src="admin/<?php echo $logo; ?>" alt="Logo"></a>
                            </div>
                            <nav class="tdmenu__nav ml-50 mr-50 d-none d-xl-flex">
                                <div class="tdmenu__navbar-wrap tdmenu__main-menu">
                                    <ul class="navigation">
                                        <li class="active"><a href="index">Home</a>
                                            
                                        </li>
                                        <li class=""><a href="about-event">About the event</a>
                                            
                                        </li>
                                        <li class=""><a href="photo-gallery">Photo Gallery</a>
                                            
                                        </li>
                                        <li class=""><a href="video-gallery">Video Gallery</a>
                                            
                                        </li>
                                        <li><a href="contact">Contact</a></li>
                                    </ul>
                                </div>
                            </nav>
                        </div>
                    </div>
                    <div class="col-xxl-3 col-xl-2 col-lg-2 col-6">
                        <div class="td-menu-right-action d-flex align-items-center justify-content-end">
                            <!-- <button class="search-button search-open-btn">
                                <i class="flaticon-search"></i>
                            </button>
                            <div class="td-header-cart p-relative ml-5">
                                <button class="cart-button cartmini-open-btn">
                                    <i class="flaticon-shopping-cart"></i>
                                    <span class="td-header-cart-count">0</span>
                                </button>
                            </div> -->
                            <div class="td-header-menu-bar lh-1 p-relative ml-15">
                                <button class="tdmenu-offcanvas-open-btn menu-tigger d-none d-xl-block">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </button>
                                <button class="tdmenu-offcanvas-open-btn mobile-nav-toggler d-block d-xl-none">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Menu  -->
        <div class="tdmobile__menu">
            <nav class="tdmobile__menu-box">
                <div class="close-btn"><i class="fa-solid fa-xmark"></i></div>
                <div class="nav-logo">
                    <a href="index"><img src="admin/<?php echo $logo; ?>" alt="logo"></a>
                </div>
                <!--<div class="tdmobile__search">-->
                <!--    <form action="#">-->
                <!--        <input type="text" placeholder="Search here...">-->
                <!--        <button><i class="fas fa-search"></i></button>-->
                <!--    </form>-->
                <!--</div>-->
                <div class="tdmobile__menu-outer">
                    <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                </div>
                <!--<div class="mt-30 ml-25 mr-25">-->
                <!--    <a class="td-btn td-left-right w-100 text-center" href="contact.html">-->
                <!--        <span class="mr10 td-text d-inline-block mr-5">Buy Ticket</span>-->
                <!--        <span class="td-arrow-angle">-->
                <!--            <svg class="td-arrow-svg-top-right" width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                <!--                <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />-->
                <!--                <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />-->
                <!--            </svg>-->
                <!--        </span>-->
                <!--    </a>-->
                <!--</div>-->
                <div class="social-links">
                    <ul class="list-wrap">
                        <?php 
 
                        $readSocial = $crud->Read("social_media", "1");
                        if ($readSocial) {
                        $whatsapp = $readSocial[0]['whatsapp_link'];
                        $fb = $readSocial[0]['fb_link'];
                        $insta = $readSocial[0]['insta_link'];
                        $yt = $readSocial[0]['youtube_link'];
                                
                                    
                        ?>
                        <li><a href="<?php echo $fb;?>"><i class="fa-brands fa-facebook"></i></a></li>
                        <li><a href="<?php echo $whatsapp;?>"><i class="fab fa-whatsapp"></i></a></li>
                        <li><a href="<?php echo $insta;?>"><i class="fab fa-instagram"></i></a></li>
                        <li><a href="<?php echo $yt;?>"><i class="fab fa-youtube"></i></a></li>
                     <?php }?>
                    </ul>
                </div>
            </nav>
        </div>
        <div class="tdmobile__menu-backdrop"></div>
        <!-- End Mobile Menu -->

        <!-- offCanvas-menu -->
        <div class="offCanvas__info">
            <div class="offCanvas__close-icon menu-close">
                <button><i class="fa-sharp fa-regular fa-xmark"></i></button>
            </div>
            <div class="offCanvas__logo mb-30">
                <a href="index"><img src="admin/<?php echo $logo; ?>" alt="Logo"></a>
            </div>
            <?php 
 
                $readContact = $crud->Read("contact", "1");
                if ($readContact) {
                    $phone = $readContact[0]['phone'];
                    $email = $readContact[0]['email'];
                    $address = $readContact[0]['address'];
                    $map_link = $readContact[0]['map_link'];
                    
                        
            ?>
            <div class="offCanvas__side-info mb-30">
                <div class="contact-list mb-30">
                    <h4>Location Address</h4>
                    <a href="<?php echo $link;?>" target="_blank"><?php echo $address;?></a>
                </div>
                <div class="contact-list mb-30">
                    <h4>Phone Number</h4>
                    <a href="tel:<?php echo $phone;?>"><?php echo $phone;?></a>
                   
                </div>
                <div class="contact-list mb-30">
                    <h4>Email Address</h4>
                    <a href="mailto:<?php echo $email;?>"><?php echo $email;?></a>
                    
                </div>
            </div>
            <?php }?>
            <?php 
 
                $readSocial = $crud->Read("social_media", "1");
                if ($readSocial) {
                $whatsapp = $readSocial[0]['whatsapp_link'];
                $fb = $readSocial[0]['fb_link'];
                $insta = $readSocial[0]['insta_link'];
                $yt = $readSocial[0]['youtube_link'];
                        
                            
                ?>
            <div class="offCanvas__social-icon mt-30">
                <a href="<?php echo $fb;?>"><i class="fab fa-facebook-f"></i></a>
                <a href="<?php echo $whatsapp;?>"><i class="fab fa-whatsapp"></i></a>
                <a href="<?php echo $yt;?>"><i class="fab fa-youtube"></i></a>
                <a href="<?php echo $insta;?>"><i class="fab fa-instagram"></i></a>
            </div>
            <?php }?>
        </div>
        <div class="offCanvas__overly"></div>
        <!-- offCanvas-menu-end -->

    </header>
    <!-- header-area-end -->