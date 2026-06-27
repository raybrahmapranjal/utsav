<?php include("include/head.php");?>

<body>

	<div id="global-loader">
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
		<!-- ADD  ERROR TOAST -->
		<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
		  <div id="addErrorToast" class="toast align-items-center text-bg-danger border-0 fade"
		       role="alert" aria-live="assertive" aria-atomic="true">
		    <div class="d-flex">
		      <div class="toast-body" id="addFormErrorMessage">
		        Please fill all required fields.
		      </div>
		      <button type="button" class="btn-close btn-close-white me-2 m-auto"
		              data-bs-dismiss="toast" aria-label="Close"></button>
		    </div>
		  </div>
		</div>

		<!-- ADD  RESPONSE TOAST -->
		<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
		  <div id="addResponseToast" class="toast align-items-center text-bg-info border-0 fade"
		       role="alert" aria-live="assertive" aria-atomic="true">
		    <div class="d-flex">
		      <div class="toast-body" id="addResponseToastMessage"></div>
		      <button type="button" class="btn-close btn-close-white me-2 m-auto"
		              data-bs-dismiss="toast" aria-label="Close"></button>
		    </div>
		  </div>
		</div>

		<div class="page-wrapper">
			<div class="content">
				<div class="page-header">
					<div class="add-item d-flex">
						<div class="page-title">
							<h4 class="fw-bold">Change Password</h4>
							<!-- <h6>Edit Your product</h6> -->
						</div>
					</div>
					<ul class="table-top-head">
						<li>
							<a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i class="ti ti-refresh"></i></a>
						</li>
						<li>
							<a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
						</li>
					</ul>
					<!-- <div class="page-btn mt-0">
						<a href="about-event" class="btn btn-secondary"><i data-feather="arrow-left" class="me-2"></i>Back to About Event</a>
					</div> -->
				</div>
				
				<form action="" method="post" enctype="multipart/form-data" class="add-product-form">
					<div class="add-product">
						<div class="accordions-items-seperate" id="accordionSpacingExample">
							<div class="accordion-item border mb-4">
								<h2 class="accordion-header" id="headingSpacingOne">
									<div class="accordion-button collapsed bg-white" data-bs-toggle="collapse" data-bs-target="#SpacingOne" aria-expanded="true" aria-controls="SpacingOne">
										<div class="d-flex align-items-center justify-content-between flex-fill">
										<h5 class="d-flex align-items-center"><i data-feather="info" class="text-primary me-2"></i><span>Set New Password</span></h5>
										</div>
									</div>
								</h2>
								<div id="SpacingOne" class="accordion-collapse collapse show" aria-labelledby="headingSpacingOne">
									<div class="accordion-body border-top">
										
										<div class="row">
										    <div class="col-sm-6 col-12">
										        <div class="mb-3 position-relative">
												    <label class="form-label">New Password <span class="text-danger ms-1">*</span></label>

												    <div class="input-group">
												        <input type="password" id="new_password" class="form-control" placeholder="Enter New Password">
												        <span class="input-group-text bg-white" id="toggleNewPass" style="cursor:pointer;">
												            <i class="ti ti-eye" style="color:orange"></i>
												        </span>
												    </div>
												</div>

										    </div>

										    <div class="col-sm-6 col-12">
										        <div class="mb-3">
										            <label class="form-label">Confirm Password <span class="text-danger ms-1">*</span></label>
										            <input type="password" id="confirm_password" class="form-control" placeholder="Confirm New Password">
										        </div>
										    </div>
										</div>

										
										

									</div>
								</div>
							</div>
							
							

							
						</div>
					</div>
					<div class="col-lg-12">
						<div class="d-flex align-items-center justify-content-end mb-4">
							<button type="button" class="btn btn-secondary me-2">Cancel</button>
							<button type="submit" id="change-password-btn" class="btn btn-primary">Add</button>
						</div>
					</div>
				</form>
			

			</div>
			<?php include("include/footer.php");?>
		</div>
	</div>
	<!-- /Main Wrapper -->

	


	<!-- jQuery -->
	<script src="assets/js/jquery-3.7.1.min.js" type="997ca5c462ae45079a46b731-text/javascript"></script>

	<!-- Feather Icon JS -->
	<script src="assets/js/feather.min.js" type="997ca5c462ae45079a46b731-text/javascript"></script>

	<!-- Slimscroll JS -->
	<script src="assets/js/jquery.slimscroll.min.js" type="997ca5c462ae45079a46b731-text/javascript"></script>

	<!-- Datatable JS -->
	<script src="assets/js/jquery.dataTables.min.js" type="997ca5c462ae45079a46b731-text/javascript"></script>
	<script src="assets/js/dataTables.bootstrap5.min.js" type="997ca5c462ae45079a46b731-text/javascript"></script>

	<!-- Bootstrap Core JS -->
	<script src="assets/js/bootstrap.bundle.min.js" type="997ca5c462ae45079a46b731-text/javascript"></script>

	<!-- Select2 JS -->
	<script src="assets/plugins/select2/js/select2.min.js" type="997ca5c462ae45079a46b731-text/javascript"></script>

		<!-- Quill JS -->
    <script src="assets/plugins/quill/quill.min.js" type="997ca5c462ae45079a46b731-text/javascript"></script>

	<!-- Datetimepicker JS -->
	<script src="assets/js/moment.min.js" type="997ca5c462ae45079a46b731-text/javascript"></script>
	<script src="assets/js/bootstrap-datetimepicker.min.js" type="997ca5c462ae45079a46b731-text/javascript"></script>

	<!-- Bootstrap Tagsinput JS -->
	<script src="assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.js" type="997ca5c462ae45079a46b731-text/javascript"></script>

	<!-- Color Picker JS -->
	<script src="assets/plugins/%40simonwep/pickr/pickr.es5.min.js" type="997ca5c462ae45079a46b731-text/javascript"></script>

	<!-- Custom JS -->
	<script src="assets/js/theme-colorpicker.js" type="997ca5c462ae45079a46b731-text/javascript"></script>
	<script src="assets/js/script.js" type="997ca5c462ae45079a46b731-text/javascript"></script>


	<script src="cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="997ca5c462ae45079a46b731-|49" defer></script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"3ca157e612a14eccbb30cf6db6691c29","server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script>
	<script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
	<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
	<script>
		// Toggle New Password
$("#toggleNewPass").on("click", function () {
    let input = $("#new_password");
    let icon = $(this).find("i");

    if (input.attr("type") === "password") {
        input.attr("type", "text");
        icon.removeClass("ti-eye-off").addClass("ti-eye");
    } else {
        input.attr("type", "password");
        icon.removeClass("ti-eye").addClass("ti-eye-off");
    }
});



$(function () {

    $("#new_password, #confirm_password").addClass("is-invalid");


    $("#new_password, #confirm_password").on("input", function () {

        let newPass = $("#new_password").val();
        let confirmPass = $("#confirm_password").val();

        if (newPass.length > 0) {
            $("#new_password").removeClass("is-invalid").addClass("is-valid");
        } else {
            $("#new_password").removeClass("is-valid").addClass("is-invalid");
        }

        if (confirmPass.length > 0 && confirmPass === newPass) {
            $("#confirm_password").removeClass("is-invalid").addClass("is-valid");
        } else {
            $("#confirm_password").removeClass("is-valid").addClass("is-invalid");
        }

    });


    $("#change-password-btn").on("click", function (e) {
        e.preventDefault();

        var newPass = $("#new_password").val();
        var confirmPass = $("#confirm_password").val();

        if (!newPass || !confirmPass) {
            showError("Please fill all the fields.");

            if (!newPass) $("#new_password").addClass("is-invalid");
            if (!confirmPass) $("#confirm_password").addClass("is-invalid");

            return false;
        }

        if (newPass !== confirmPass) {
            showError("Passwords do not match!");

            $("#new_password").addClass("is-invalid");
            $("#confirm_password").addClass("is-invalid");

            return false;
        }

        $("#new_password, #confirm_password").removeClass("is-invalid").addClass("is-valid");


        $.ajax({
            type: "POST",
            url: "xhr/password-change",
            data: { new_password: newPass },
            cache: false,
            dataType: "json",

            success: function (response) {
                const toastEl = document.getElementById("addResponseToast");
                const toast = new bootstrap.Toast(toastEl, { delay: 3000 });

                if (response.successMessage) {
                    $("#addResponseToastMessage").html(response.successMessage);
                    toastEl.classList.remove("text-bg-danger");
                    toastEl.classList.add("text-bg-success");
                    toast.show();
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    $("#addResponseToastMessage").html(response.errorMessage);
                    toastEl.classList.remove("text-bg-success");
                    toastEl.classList.add("text-bg-danger");
                    toast.show();
                }
            },

            error: function () {
                const toastEl = document.getElementById("addResponseToast");
                const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
                $("#addResponseToastMessage").html("Something went wrong");
                toastEl.classList.remove("text-bg-success");
                toastEl.classList.add("text-bg-danger");
                toast.show();
            }
        });

    });

    
    function showError(msg) {
        $("#addFormErrorMessage").html(msg);
        const toastEl = document.getElementById("addErrorToast");
        const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
        toast.show();
    }

});
</script>

	




</body>

</html>