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
		<!-- ADD COUNTRY ERROR TOAST -->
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

		<!-- ADD COUNTRY RESPONSE TOAST -->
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
							<h4 class="fw-bold">Add About Event</h4>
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
					<div class="page-btn mt-0">
						<a href="about-event" class="btn btn-secondary"><i data-feather="arrow-left" class="me-2"></i>Back to About Event</a>
					</div>
				</div>
				
				<form action="" method="post" enctype="multipart/form-data" class="add-product-form">
					<div class="add-product">
						<div class="accordions-items-seperate" id="accordionSpacingExample">
							<div class="accordion-item border mb-4">
								<h2 class="accordion-header" id="headingSpacingOne">
									<div class="accordion-button collapsed bg-white" data-bs-toggle="collapse" data-bs-target="#SpacingOne" aria-expanded="true" aria-controls="SpacingOne">
										<div class="d-flex align-items-center justify-content-between flex-fill">
										<h5 class="d-flex align-items-center"><i data-feather="info" class="text-primary me-2"></i><span>About Event Information</span></h5>
										</div>
									</div>
								</h2>
								<div id="SpacingOne" class="accordion-collapse collapse show" aria-labelledby="headingSpacingOne">
									<div class="accordion-body border-top">
										
										<div class="row">
											<div class="col-sm-6 col-12">
												<div class="mb-3">
													<label class="form-label">Title<span class="text-danger ms-1">*</span></label>
													<input type="text" id="about_title" class="form-control" placeholder="Enter Title">
												</div>
											</div>
											<div class="col-sm-6 col-12">
												<div class="mb-3">
													<label class="form-label">Head<span class="text-danger ms-1">*</span></label>
													<input type="text" id="about_head" class="form-control" placeholder="Enter Head">
												</div>
											</div>
										</div>
										
										<div class="col-sm-6 col-12">
											<div class="mb-3">
												<label class="form-label">Video Link<span class="text-danger ms-1">*</span></label>
												<input type="text" id="video_link" class="form-control" placeholder="Enter Video link">
											</div>
										</div>
										
										<!-- Editor -->
										<div class="col-12">
			                                <div class="mb-3">
			                                    <label class="form-label">Description</label>
			                                    <textarea class="form-control" name="about_description"  placeholder="About Description" id="about_description"></textarea>
			                                    
			                                </div>
			                            </div>
										<!-- /Editor -->

									</div>
								</div>
							</div>
							
							<div class="accordion-item border mb-4">
								<h2 class="accordion-header" id="headingSpacingThree">
									<div class="accordion-button collapsed bg-white" data-bs-toggle="collapse" data-bs-target="#SpacingThree" aria-expanded="true" aria-controls="SpacingThree">
										<div class="d-flex align-items-center justify-content-between flex-fill">
										<h5 class="d-flex align-items-center"><i data-feather="image" class="text-primary me-2"></i><span>Video Thumbnail Images<span style="color:green"> (Thumbnail size 888(width)x460(height) is preferred)</span></span></h5>
										</div>
									</div>
								</h2>
								<div id="SpacingThree" class="accordion-collapse collapse show" aria-labelledby="headingSpacingThree">
									<div class="accordion-body border-top">
										<div class="text-editor add-list add">
											<div class="col-lg-12">
												<div class="add-choosen">
													<div class="mb-3">
													<div class="image-upload image-upload-two">
															<input type="file" accept="image/*" id="upload-button">
															<div class="image-uploads">
																<i data-feather="plus-circle" class="plus-down-add me-0"></i>
																<h4>Add Images</h4>
															</div>
														</div>
													</div>
													<div class="phone-img">
														<img id="chosen-image"  alt="image">
														
														<!-- <a href="javascript:void(0);"><i data-feather="x" class="x-square-add remove-product"></i></a> -->
													</div>
		
													
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="accordion-item border mb-4">
							    <h2 class="accordion-header" id="headingPDF">
							        <div class="accordion-button collapsed bg-white" data-bs-toggle="collapse"
							             data-bs-target="#collapsePDF" aria-expanded="true">
							            <div class="d-flex align-items-center justify-content-between flex-fill">
							                <h5 class="d-flex align-items-center">
							                    <i data-feather="file" class="text-primary me-2"></i>
							                    <span>Committee Members PDF</span>
							                </h5>
							            </div>
							        </div>
							    </h2>

							    <div id="collapsePDF" class="accordion-collapse collapse show">
							        <div class="accordion-body border-top">
							            
							            <div class="mb-3">
							                <input type="file" accept="application/pdf" id="pdfUpload" class="form-control">
							            </div>

							            <!-- PDF Preview Box -->
							            <div id="pdfPreviewContainer" style="display:none;">
							                <iframe 
							                    id="pdfPreview"
							                    style="width:100%; height:400px; border:1px solid #ccc; border-radius:6px;">
							                </iframe>
							            </div>
							        </div>
							    </div>
							</div>

							
						</div>
					</div>
					<div class="col-lg-12">
						<div class="d-flex align-items-center justify-content-end mb-4">
							<button type="button" class="btn btn-secondary me-2">Cancel</button>
							<button type="submit" id="add-about-event" class="btn btn-primary">Add</button>
						</div>
					</div>
				</form>
			

			</div>
			<?php include("include/footer.php");?>
		</div>
	</div>
	<!-- /Main Wrapper -->

	<!-- Add Adjustment -->
	<div class="modal fade" id="add-variant-attribute">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<div class="page-title">
						<h4>Add Variant Attribute</h4>
					</div>
					<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-lg-12">
							<div class="mb-3">
								<label class="form-label">Variant Name<span class="text-danger ms-1">*</span></label>
								<input type="text" class="form-control">
							</div>
						</div>
						<div class="col-lg-12">
							<div class="mb-3">
								<label class="form-label">Value<span class="text-danger ms-1">*</span></label>
								<input type="text" class="form-control">
							</div>
						</div>
					</div>
					<p>Enter value separated by comma</p>
				</div>
				<div class="modal-footer">
					<a href="javascript:void(0);" class="btn me-2 btn-secondary fs-13 fw-medium p-2 px-3 shadow-none" data-bs-dismiss="modal">Cancel</a>
					<a href="javascript:void(0);" class="btn btn-primary p-2 px-3 text-white" data-bs-dismiss="modal">Submit</a>
				</div>
			</div>
		</div>
	</div>
	<!-- /Add Adjustment -->

	<!-- Add Category -->
	<div class="modal fade" id="add-product-category">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<div class="page-title">
						<h4>Add Category</h4>
					</div>
					<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label">Category<span class="text-danger ms-1">*</span></label>
						<input type="text" class="form-control">
					</div>
			
				</div>
				<div class="modal-footer">
					<a href="javascript:void(0);" class="btn me-2 btn-secondary fs-13 fw-medium p-2 px-3 shadow-none" data-bs-dismiss="modal">Cancel</a>
					<a href="add-product.html" class="btn btn-primary p-2 px-3 text-white">Submit</a>
				</div>
			</div>
		</div>
	</div>
	<!-- /Add Category -->

	<!-- delete modal -->
	<div class="modal fade" id="delete-modal">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="page-wrapper-new p-0">
					<div class="content p-5 px-3 text-center">
							<span class="rounded-circle d-inline-flex p-2 bg-danger-transparent mb-2"><i class="ti ti-trash fs-24 text-danger"></i></span>
							<h4 class="fs-20 fw-bold mb-2 mt-1">Delete Attribute</h4>
							<p class="mb-0 fs-16">Are you sure you want to delete Attribute?</p>
							<div class="modal-footer-btn mt-3 d-flex justify-content-center">
								<button type="button" class="btn me-2 btn-secondary fs-13 fw-medium p-2 px-3 shadow-none" data-bs-dismiss="modal">Cancel</button>
								<button type="submit" class="btn btn-primary fs-13 fw-medium p-2 px-3">Yes Delete</button>
							</div>						
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Add Variatent -->
	<div class="modal fade" id="add-variation">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<div class="page-title">
						<h4>Add Variant</h4>
					</div>
					<button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="modal-title-head people-cust-avatar">
						<h6>Variant Thumbnail</h6>
					</div>
					<div class="new-employee-field">
						<div class="profile-pic-upload">
							<div class="profile-pic">
								<span><i data-feather="plus-circle" class="plus-down-add"></i> Add Image</span>
							</div>
							<div class="mb-3">
								<div class="image-upload mb-0">
									<input type="file">
									<div class="image-uploads">
										<h4>Upload Image</h4>
									</div>
									
								</div>
								<p class="mt-2">JPEG, PNG up to 2 MB</p>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-lg-6 pe-0">
							<div class="mb-3">
								<label class="form-label">Barcode Symbology<span class="text-danger ms-1">*</span></label>
								<select class="select">
									<option>Select</option>
									<option selected>Code 128</option>
									<option>Code 39</option>
									<option>UPC-A</option>
									<option>UPC_E</option>
									<option>EAN-8</option>
									<option>EAN-13</option>
								</select>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="mb-3">
								<div class="mb-3 add-product list position-relative">
									<label class="form-label">Item Code<span class="text-danger ms-1">*</span></label>
									<input type="text" class="form-control list" value="">
									<button type="submit" class="btn btn-primaryadd">
										Generate
									</button>
								</div>
							</div>
						</div>
						<div class="col-lg-12">
							<div class="mb-3 image-upload-down">
								<div class="image-upload download">
									<input type="file">
									<div class="image-uploads">
										<img src="assets/img/download-img.png" alt="img">
										<h4>Drag and drop a <span>file to upload</span></h4>
									</div>
								</div>
							</div>
							<div class="accordion-body">
								<div class="text-editor add-list add">
									<div class="col-lg-12">
										<div class="add-choosen mb-3">
											<div class="phone-img ms-0">
												<img src="assets/img/products/laptop.png" alt="image">
												<a href="javascript:void(0);"><i data-feather="x" class="x-square-add remove-product"></i></a>
											</div>

											<div class="phone-img">
												<img src="assets/img/products/laptop-2.png" alt="image">
												<a href="javascript:void(0);"><i data-feather="x" class="x-square-add remove-product"></i></a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="mb-3">
								<label class="form-label">Quantity<span class="text-danger ms-1">*</span></label>
								<input type="text" class="form-control">
							</div>
						</div>
						<div class="col-lg-6">
							<div class="mb-3">
								<label class="form-label">Quantity Alert<span class="text-danger ms-1">*</span></label>
								<input type="text" class="form-control">
							</div>
						</div>
						<div class="col-lg-6">
							<div class="mb-3">
								<label class="form-label">Tax Type<span class="text-danger ms-1">*</span></label>
								<select class="select">
									<option>Select</option>
									<option>Direct</option>
									<option>Indirect</option>
								</select>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="mb-3">
								<label class="form-label">Tax<span class="text-danger ms-1">*</span></label>
								<select class="select">
									<option>Select</option>
									<option>Income Tax</option>
									<option>Service Tax</option>
								</select>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="mb-3">
								<label class="form-label">Discount Type<span class="text-danger ms-1">*</span> </label>
								<select class="select">
									<option>Select</option>
									<option>Percentage</option>
									<option>Early Payment</option>
								</select>
							</div>
						</div>
						<div class="col-lg-6">
							<div >
								<label class="form-label">Discount Value<span class="text-danger ms-1">*</span></label>
								<input type="text" class="form-control">
							</div>
						</div>								
					</div>

				</div>
				<div class="modal-footer">
					<a href="javascript:void(0);" class="btn me-1 btn-secondary fs-13 fw-medium p-2 px-3 shadow-none" data-bs-dismiss="modal">Cancel</a>
					<a href="add-product.html" class="btn btn-primary fs-13 fw-medium p-2 px-3">Submit</a>
				</div>
			</div>
		</div>
	</div>

	<!-- /Add Variatent -->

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


	<script src="cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="997ca5c462ae45079a46b731-|49" defer></script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"","server_timing":{"name":{"cfCacheStatus":,"cfEdge":,"cfExtPri":,"cfL4":,"cfOrigin":,"cfSpeedBrain":},"location_startswith":null}}' crossorigin=""></script>
	<script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
	<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
	<script>
		let globalEditor;

		document.addEventListener('DOMContentLoaded', function () {
		    initializeEditor();

		    setInterval(() => {
		        if (globalEditor) {
		            const content = globalEditor.getData().trim();
		            if (!content) {
		                $(".ck-editor__editable").css({
		                    "border": "1px solid red",
		                    "box-shadow": "none",
		                    "outline": "none"
		                });
		            } else {
		                $(".ck-editor__editable").css({
		                    "border": "1px solid green",
		                    "box-shadow": "none",
		                    "outline": "none"
		                });
		            }
		        }
		    }, 500); 
		});

		function initializeEditor() {
		    const el = document.querySelector('#about_description');

		    if (globalEditor) {
		        globalEditor.destroy()
		            .then(() => {
		                createEditor(el);
		            })
		            .catch(error => console.error('Error destroying previous CKEditor:', error));
		    } else {
		        createEditor(el);
		    }
		}

		function createEditor(el) {
		    ClassicEditor
		        .create(el)
		        .then(editor => {
		            globalEditor = editor;

		            const editable = editor.ui.view.editable.element;
		            editable.style.outline = "none";
		            editable.style.boxShadow = "none";

		            editable.addEventListener('focus', () => {
		                editable.style.outline = "none";
		                editable.style.boxShadow = "none";
		            });
		            editable.addEventListener('blur', () => {
		                editable.style.outline = "none";
		                editable.style.boxShadow = "none";
		            });
		        })
		        .catch(error => console.error('CKEditor initialization error:', error));
		}
		</script>

		<script>
$(function () {

    // Mark empty fields
    $("input, select").each(function () {
        if (!$(this).val()) {
            $(this).addClass("is-invalid");
        }
    });

    // Live validation
    $("input, select").on("input change", function () {
        if ($(this).val()) {
            $(this).removeClass("is-invalid").addClass("is-valid");
        } else {
            $(this).removeClass("is-valid").addClass("is-invalid");
        }
    });


    // IMAGE PREVIEW
    function previewImage(input, previewId) {
        var file = input.files[0];
        var reader = new FileReader();
        var previewImage = document.getElementById(previewId);

        reader.onload = function (e) {
            previewImage.src = e.target.result;
        };

        reader.readAsDataURL(file);
    }

    $("#upload-button").on("change", function () {
        previewImage(this, "chosen-image");
    });


    // PDF PREVIEW
    $("#pdfUpload").on("change", function () {
        let file = this.files[0];
        if (!file) return;

        let fileURL = URL.createObjectURL(file);
        $("#pdfPreview").attr("src", fileURL);
        $("#pdfPreviewContainer").show();
    });



    // FORM SUBMIT
    $("#add-about-event").on("click", function (e) {
        e.preventDefault();

	        var about_title = $("#about_title").val();
	        var about_head = $("#about_head").val();
	        var video_link = $("#video_link").val();
	        var description = globalEditor.getData();

	        var imageFile = $("#upload-button")[0].files[0];
	        var pdfFile = $("#pdfUpload")[0].files[0];


	        // Validate required fields
	        var hasEmpty =
	            !about_title ||
	            !about_head ||
	            !video_link ||
	            !description ||
	            !imageFile ||
	            !pdfFile;

	        if (hasEmpty) {
	            $("#addFormErrorMessage").html("Fill all the details to continue...");
	            const toastEl = document.getElementById("addErrorToast");
	            const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
	            toast.show();

	            // Highlight invalid fields
	            if (!about_title) $("#about_title").addClass("is-invalid");
	            if (!about_head) $("#about_head").addClass("is-invalid");
	            if (!video_link) $("#video_link").addClass("is-invalid");
	            if (!description) $(".ck-editor").css("border", "1px solid red");
	            if (!imageFile) $("#upload-button").addClass("is-invalid");
	            if (!pdfFile) $("#pdfUpload").addClass("is-invalid");

	            return false;
	        }


	        // Reset validation styles
	        $("#about_title, #about_head, #video_link").removeClass("is-invalid").addClass("is-valid");
	        $(".ck-editor").css("border", "1px solid green");
	        $("#upload-button").addClass("is-valid");
	        $("#pdfUpload").addClass("is-valid");


	        // Prepare form data
	        var formData = new FormData();
	        formData.append("image", imageFile);
	        formData.append("pdf", pdfFile);
	        formData.append("title", about_title);
	        formData.append("about_head", about_head);
	        formData.append("video_link", video_link);
	        formData.append("description", description);

	        // AJAX
	        $.ajax({
	            type: "POST",
	            url: "xhr/add-about-event",
	            data: formData,
	            processData: false,
	            contentType: false,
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

	});
</script>
	




</body>

</html>