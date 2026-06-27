<?php include("include/head.php");?>
    <body>
		
		<div id="global-loader" >
			<div class="whirly-loader"> </div>
		</div>
	
		
		 
		<!-- Main Wrapper -->
        <div class="main-wrapper">
			
		<!-- Header -->
		<?php include("include/header.php");?>
		<!-- /Header -->

		<!-- Sidebar -->
		<?php include("include/sidebar.php");?>
		<!-- /Sidebar -->

		<!-- Horizontal Sidebar -->
		<?php include("include/horizontalSidebar.php");?>
		<!-- /Horizontal Sidebar -->

		<!-- Two Col Sidebar -->
		<?php include("include/2_col_sidebar.php");?>
		<!-- /Two Col Sidebar -->

			<div class="page-wrapper">
				<div class="content">
					<div class="page-header">
						<div class="page-title">
							<h4>Profile</h4>
							<h6>User Profile</h6>
						</div>
					</div>
					<!-- /product list -->
					<div class="card">
						<div class="card-header">
						<h4>Profile</h4>
						</div>
						<form method="post" action="">
						<div class="card-body profile-body">
						    <h5 class="mb-2"><i class="ti ti-user text-primary me-1"></i>Basic Information</h5>

						    <div class="profile-pic-upload image-field">
						        <div class="profile-pic p-2">
						            <img src="<?php echo $userImage; ?>" id="profile_preview" class="object-fit-cover h-100 rounded-1" alt="user">
						            <button type="button" class="close rounded-1">
						                <span aria-hidden="true">&times;</span>
						            </button>
						        </div>
						        <div class="mb-3">
						            <div class="image-upload mb-0 d-inline-flex">
						                <input type="file" name="profile_image" id="profile_image" accept="image/*">
						                <div class="btn btn-primary fs-13">Change Image</div>
						            </div>
						            <p class="mt-2 text-red">(Max size 2 MB)</p>
						        </div>
						    </div>

						    <div class="row">
						        <div class="col-lg-6 col-sm-12">
						            <div class="mb-3">
						                <label class="form-label">User Name<span class="text-danger ms-1">*</span></label>
						                <input type="text" id="user_name" name="user_name" class="form-control" value="<?php echo $userName; ?>" required>
						            </div>
						        </div>

						        <div class="col-lg-6 col-sm-12">
						            <div class="mb-3">
						                <label>Email<span class="text-danger ms-1">*</span></label>
						                <input type="email" id="user_email" name="user_email" class="form-control" value="<?php echo $userMail; ?>" required>
						            </div>
						        </div>

						        <div class="col-lg-6 col-sm-12">
						            <div class="mb-3">
						                <label class="form-label">Phone Number<span class="text-danger ms-1">*</span></label>
						                <input type="text" id="user_phone" name="user_phone" class="form-control" value="<?php echo $userPhone; ?>">
						            </div>
						        </div>

						        <div class="col-12 d-flex justify-content-end">
						            <a href="javascript:void(0);" class="btn btn-secondary me-2 shadow-none">Cancel</a>
						            <button type="button" id="update-profile" class="btn btn-primary shadow-none">Save Changes</button>
						        </div>
						    </div>
						</div>
						</form>

						<!-- Toasts -->
						<div id="addErrorToast" class="toast position-fixed bottom-0 end-0 m-3 text-bg-danger" role="alert" aria-live="assertive" aria-atomic="true">
						  <div class="toast-body"></div>
						</div>

						<div id="addResponseToast" class="toast position-fixed bottom-0 end-0 m-3 text-bg-success" role="alert" aria-live="assertive" aria-atomic="true">
						  <div class="toast-body"></div>
						</div>

					<!-- /product list -->
				</div>
				<?php include("include/footer.php");?>
			</div>
        </div>

		
		<!-- /Main Wrapper -->
		  

		 
		<!-- jQuery -->
        <script src="assets/js/jquery-3.7.1.min.js" type="0246abaa4f147ab267685ab0-text/javascript"></script>

        <!-- Feather Icon JS -->
		<script src="assets/js/feather.min.js" type="0246abaa4f147ab267685ab0-text/javascript"></script>

		<!-- Slimscroll JS -->
		<script src="assets/js/jquery.slimscroll.min.js" type="0246abaa4f147ab267685ab0-text/javascript"></script>

		<!-- Datatable JS -->
		<script src="assets/js/jquery.dataTables.min.js" type="0246abaa4f147ab267685ab0-text/javascript"></script>
		<script src="assets/js/dataTables.bootstrap5.min.js" type="0246abaa4f147ab267685ab0-text/javascript"></script>
		
		<!-- Bootstrap Core JS -->
        <script src="assets/js/bootstrap.bundle.min.js" type="0246abaa4f147ab267685ab0-text/javascript"></script>

		<!-- Select2 JS -->
		<script src="assets/plugins/select2/js/select2.min.js" type="0246abaa4f147ab267685ab0-text/javascript"></script>

		<!-- Color Picker JS -->
		<script src="assets/plugins/%40simonwep/pickr/pickr.es5.min.js" type="0246abaa4f147ab267685ab0-text/javascript"></script>

		<!-- Custom JS -->
		<script src="assets/js/theme-colorpicker.js" type="0246abaa4f147ab267685ab0-text/javascript"></script>
		<script src="assets/js/script.js" type="0246abaa4f147ab267685ab0-text/javascript"></script>
	
    <script src="cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="0246abaa4f147ab267685ab0-|49" defer></script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"3ca157e612a14eccbb30cf6db6691c29","server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script>
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>

    <script>
    	$(document).ready(function () {

    // -----------------------------
    // LIVE VALIDATION
    // -----------------------------
    $("#user_email").on("input", function () {
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (emailPattern.test($(this).val())) {
            $(this).removeClass("is-invalid").addClass("is-valid");
        } else {
            $(this).removeClass("is-valid").addClass("is-invalid");
        }
    });

    $("#user_phone").on("input", function () {
        var phonePattern = /^[0-9]{10}$/;
        if (phonePattern.test($(this).val())) {
            $(this).removeClass("is-invalid").addClass("is-valid");
        } else {
            $(this).removeClass("is-valid").addClass("is-invalid");
        }
    });

    // -----------------------------
    // PROFILE IMAGE PREVIEW
    // -----------------------------
    $("#profile_image").on("change", function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $("#profile_preview").attr("src", e.target.result);
            };
            reader.readAsDataURL(file);
        }
    });

    // -----------------------------
    // UPDATE PROFILE BUTTON CLICK
    // -----------------------------
    $("#update-profile").on("click", function (e) {
        e.preventDefault();

        let username = $("#user_name").val().trim();
        let email = $("#user_email").val().trim();
        let phone = $("#user_phone").val().trim();
        let imageFile = $("#profile_image")[0].files[0];

        // Pattern validation
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        let phonePattern = /^[0-9]{10}$/;
        let invalidPattern = false;

        if (!emailPattern.test(email)) {
            $("#user_email").addClass("is-invalid");
            invalidPattern = true;
        }
        if (!phonePattern.test(phone)) {
            $("#user_phone").addClass("is-invalid");
            invalidPattern = true;
        }

        if (invalidPattern) {
            const toastEl = document.getElementById("addErrorToast");
            const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
            toastEl.querySelector(".toast-body").innerText = "Enter valid email and phone.";
            toast.show();
            return false;
        }

        // Check empty fields
        if (!username || !email || !phone) {
            const toastEl = document.getElementById("addErrorToast");
            const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
            toastEl.querySelector(".toast-body").innerText = "Fill all required fields.";
            toast.show();

            if (!username) $("#user_name").addClass("is-invalid");
            if (!email) $("#user_email").addClass("is-invalid");
            if (!phone) $("#user_phone").addClass("is-invalid");
            return false;
        }

        // Prepare FormData
        let formData = new FormData();
        formData.append("username", username);
        formData.append("email", email);
        formData.append("phone", phone);
        if (imageFile) formData.append("profile_image", imageFile);

        // AJAX POST
        $.ajax({
            url: "xhr/update-profile",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) {
                const toastEl = document.getElementById("addResponseToast");
                const toast = new bootstrap.Toast(toastEl, { delay: 3000 });

                if (response.successMessage) {
                    toastEl.querySelector(".toast-body").innerText = response.successMessage;
                    toastEl.classList.remove("text-bg-danger");
                    toastEl.classList.add("text-bg-success");
                    toast.show();
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    toastEl.querySelector(".toast-body").innerText = response.errorMessage;
                    toastEl.classList.remove("text-bg-success");
                    toastEl.classList.add("text-bg-danger");
                    toast.show();
                }
            },
            error: function () {
                const toastEl = document.getElementById("addResponseToast");
                const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
                toastEl.querySelector(".toast-body").innerText = "Server error occurred!";
                toastEl.classList.remove("text-bg-success");
                toastEl.classList.add("text-bg-danger");
                toast.show();
            }
        });

    });

});

    </script>
</body>

</html>