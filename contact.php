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

        <?php 
 
            $readContact = $crud->Read("contact", "1");
            if ($readContact) {
                $phone = $readContact[0]['phone'];
                $email = $readContact[0]['email'];
                $address = $readContact[0]['address'];
                $map_link = $readContact[0]['map_link'];
                
                    
        ?>
        <!-- td-contact-area-start -->
        <div class="td-contact-area pt-140 pb-10">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="td-contact-map pb-40">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3572.1588621629703!2d89.9976782!3d26.4506077!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39e27f006e1a5e55%3A0x7fc49620cb473b2!2sPriti%20Lagnik%20Maha%20Mahotsav!5e0!3m2!1sen!2sin!4v1764669977684!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="td-contact-info grey-bg mb-40">
                            <h3 class="td-contact-info-title mb-15">Contact details</h3>
                            <!--<p class="mb-30">Lorem ipsum dolor sit amet consectetur adipiscing eleitut iquam -->
                            <!--    purus sit amet luctus venenatis lectus magna fringilla urna por-->
                            <!--    us non enim praesent elementum facilisise.</p>-->
                            <div class="td-contact-info-list">
                                <ul>
                                    <li>
                                        <span class="icons"><i class="flaticon-gps"></i></span>
                                        <div class="address">
                                            <span>Address</span>
                                            <a href="https://maps.app.goo.gl/TitAVQwo11oB6KcR9" target="_blank"><?php echo $address;?></a>
                                        </div>
                                    </li>
                                    <li>
                                        <span class="icons"><i class="flaticon-phone"></i></span>
                                        <div class="address">
                                            <span>Phone</span>
                                            <a href="tel:+12345670995"><?php echo $phone;?></a>
                                        </div>
                                    </li>
                                    <li>
                                        <span class="icons"><i class="flaticon-mail"></i></span>
                                        <div class="address">
                                            <span>E-mail</span>
                                            <a href="mailto:<?php echo $email;?>"><?php echo $email;?></a>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <?php 
 
                                $readSocial = $crud->Read("social_media", "1");
                                if ($readSocial) {
                                $whatsapp = $readSocial[0]['whatsapp_link'];
                                $fb = $readSocial[0]['fb_link'];
                                $insta = $readSocial[0]['insta_link'];
                                $yt = $readSocial[0]['youtube_link'];
                                        
                                            
                            ?>
                            <div class="td-contact-info-social">
                                <a href="<?php echo $fb; ?>">
                                  <i class="fa-brands fa-facebook" style="color:#1877F2;"></i>
                                </a>

                                <a href="<?php echo $insta; ?>">
                                  <i class="fa-brands fa-instagram" style="color:#E4405F;"></i>
                                </a>

                                <a href="<?php echo $yt; ?>">
                                  <i class="fa-brands fa-youtube" style="color:#FF0000;"></i>
                                </a>

                                <a href="<?php echo $whatsapp; ?>">
                                  <i class="fa-brands fa-whatsapp" style="color:#25D366;"></i>
                                </a>

                            </div>
                        <?php }?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- td-contact-area-end -->
        <?php }?>
        <!-- td-contact-form-area-start -->
        <div class="td-contact-form-area pb-115">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="td-contact-form-wrap">
                            <form id="contact-form" method="POST">
                                <div class="td-contact-form-box">
                                    <h3 class="td-postbox-form-title mb-15">Send Us Message</h3>
                                    <div class="row">

                                        <div class="col-lg-4 col-md-6 mb-20">
                                            <input class="td-input" name="name" id="name" type="text" placeholder="Name">
                                        </div>

                                        <div class="col-lg-4 col-md-6 mb-20">
                                            <input class="td-input" name="email" id="email" type="email" placeholder="Email">
                                        </div>

                                        <div class="col-lg-4 col-md-6 mb-20">
                                            <input class="td-input" name="phone" id="phone" type="text" placeholder="Phone (10 digits)">
                                        </div>

                                        <div class="col-12 mb-20">
                                            <input class="td-input" name="subject" id="subject" type="text" placeholder="Subject">
                                        </div>

                                        <div class="col-12 mb-15">
                                            <textarea class="td-input message" name="message" id="message" cols="30" rows="8" placeholder="Message"></textarea>
                                        </div>

                                        <div class="col-12">
                                            <button type="submit" id="add-mail" class="td-btn">Submit Your Message</button>
                                        </div>

                                        <p id="response" class="pt-20"></p>

                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- td-contact-form-area-end -->
<!-- toast starts -->
<!-- SUCCESS / ERROR TOAST  -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="responseToast" class="toast text-white" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div id="toastMessage" class="toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<!-- toast ends -->

        <!-- td-cta-area-start -->
        <?php include("include/newsletter.php");?>
        <!-- td-cta-area-end -->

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

    <script>
        $(function () {

    function showToast(message, type) {
        let toastEl = document.getElementById("responseToast");
        let toastMsg = document.getElementById("toastMessage");
        let toast = new bootstrap.Toast(toastEl);

        toastMsg.innerHTML = message;

        if (type === "success") {
            toastEl.classList.remove("bg-danger");
            toastEl.classList.add("bg-success");
        } else {
            toastEl.classList.remove("bg-success");
            toastEl.classList.add("bg-danger");
        }

        toast.show();
    }

    // Live validation
    $("#email").on("input", function () {
        let pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        toggleValidation($(this), pattern.test($(this).val()));
    });

    $("#phone").on("input", function () {
        let pattern = /^[0-9]{10}$/;
        toggleValidation($(this), pattern.test($(this).val()));
    });

    function toggleValidation(field, isValid) {
        if (isValid) field.removeClass("is-invalid").addClass("is-valid");
        else field.removeClass("is-valid").addClass("is-invalid");
    }

    // Submit
    $("#add-mail").click(function (e) {
        e.preventDefault();

        let name = $("#name");
        let email = $("#email");
        let phone = $("#phone");
        let subject = $("#subject");
        let message = $("#message");

        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        let phonePattern = /^[0-9]{10}$/;

        let hasError = false;
        $(".td-input").removeClass("is-invalid");

        if (!name.val().trim()) { name.addClass("is-invalid"); hasError = true; }
        if (!email.val().trim()) { email.addClass("is-invalid"); hasError = true; }
        if (!phone.val().trim()) { phone.addClass("is-invalid"); hasError = true; }
        if (!subject.val().trim()) { subject.addClass("is-invalid"); hasError = true; }
        if (!message.val().trim()) { message.addClass("is-invalid"); hasError = true; }

        if (hasError) {
            showToast("All fields are required.", "error");
            return;
        }

        if (!emailPattern.test(email.val())) {
            email.addClass("is-invalid");
            showToast("Invalid email address!", "error");
            return;
        }

        if (!phonePattern.test(phone.val())) {
            phone.addClass("is-invalid");
            showToast("Phone must be 10 digits!", "error");
            return;
        }

        $.ajax({
            url: "xhr/mail", // your PHP file path
            type: "POST",
            data: {
                name: name.val(),
                email: email.val(),
                phone: phone.val(),
                subject: subject.val(),
                message: message.val()
            },
            dataType: "json",
            success: function (res) {
                if (res.success) {
                    showToast(res.success, "success");

                    // Reset form
                    $("#contact-form")[0].reset();
                    $(".td-input").removeClass("is-valid is-invalid");
                } else if (res.error) {
                    showToast(res.error, "error");
                }
            },
            error: function () {
                showToast("Something went wrong.", "error");
            }
        });
    });

});

    </script>

</body>

</html>

