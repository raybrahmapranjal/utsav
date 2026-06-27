<?php include("include/head.php");?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">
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
			<?php include("include/mobile-sidebar.php");?>
			<!-- /Horizontal Sidebar -->

			<!-- Two Col Sidebar -->
			<?php include("include/2_col_sidebar.php");?>
			<!-- /Two Col Sidebar -->
			<!-- toast -->
			<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
			  <div id="errorToast" class="toast align-items-center text-bg-danger border-0 fade" 
			       role="alert" aria-live="assertive" aria-atomic="true">
			    <div class="d-flex">
			      <div class="toast-body" id="updateErrorMessage">
			        Hello, world! This is the info toast message.
			      </div>
			      <button type="button" class="btn-close btn-close-white me-2 m-auto"
			       data-bs-dismiss="toast" aria-label="Close"></button>
			    </div>
			  </div>
			</div>
			<!-- toast -->
			<!-- response toast  -->
			<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
			  <div id="responseToast" class="toast align-items-center text-bg-info border-0 fade"
			       role="alert" aria-live="assertive" aria-atomic="true">
			    <div class="d-flex">
			      <div class="toast-body" id="responseToastMessage"></div>
			      <button type="button" class="btn-close btn-close-white me-2 m-auto"
			              data-bs-dismiss="toast" aria-label="Close"></button>
			    </div>
			  </div>
			</div>

			<!-- response toast -->

			<div class="page-wrapper">
				<div class="content">
					<div class="page-header">
						<div class="add-item d-flex">
							<div class="page-title">
								<h4 class="fw-bold">Contact Details</h4>
								<h6>Manage Contact Details</h6>
							</div>
						</div>
						<ul class="table-top-head">
							<!--<li>-->
							<!--	<a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img src="assets/img/icons/pdf.svg" alt="img"></a>-->
							<!--</li>-->
							<!--<li>-->
							<!--	<a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img src="assets/img/icons/excel.svg" alt="img"></a>-->
							<!--</li>-->
							<li>
								<a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i class="ti ti-refresh"></i></a>
							</li>
							<li>
								<a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
							</li>
						</ul>
						<div class="page-btn">
							<a href="add-contact" class="btn btn-primary"><i class="ti ti-circle-plus me-1"></i>Add Contact Details</a>
						</div>
					</div>
					<!-- /product list -->
					<div class="card">
						<div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
							<div class="search-set">
								<div class="search-input">
									<span class="btn-searchset"><i class="ti ti-search fs-14 feather-search"></i></span>
								</div>
							</div>
							<!--<div class="d-flex table-dropdown my-xl-auto right-content align-items-center flex-wrap row-gap-3">-->
							<!--	<div class="dropdown">-->
							<!--		<a href="javascript:void(0);" class="dropdown-toggle btn btn-white btn-md d-inline-flex align-items-center" data-bs-toggle="dropdown">-->
							<!--			Status-->
							<!--		</a>-->
							<!--		<ul class="dropdown-menu  dropdown-menu-end p-3">-->
							<!--			<li>-->
							<!--				<a href="javascript:void(0);" class="dropdown-item rounded-1">Active</a>-->
							<!--			</li>-->
							<!--			<li>-->
							<!--				<a href="javascript:void(0);" class="dropdown-item rounded-1">Inactive</a>-->
							<!--			</li>-->
							<!--		</ul>-->
							<!--	</div>-->
							<!--</div>-->
						</div>
						
						<div class="card-body p-0">
							<div class="table-responsive">
								<table class="table datatable">
								    <thead class="thead-light">
								        <tr>
								            <th class="no-sort">
								                <label class="checkboxs">
								                    <input type="checkbox" id="select-all">
								                    <span class="checkmarks"></span>
								                </label>
								            </th>
								            <th>#</th>
								            <th>Email</th>
								            <th>Phone</th>
								            <th>Address</th>
								            <th>Map Link</th>
								            
								            <th>Created On</th>
								            <th class="no-sort">Action</th>
								        </tr>
								    </thead>

								    <tbody>
								        <?php
								        $rows = $crud->Read('contact', "1 ORDER BY id DESC");
								        if ($rows) {
								            $n = 1;
								            foreach ($rows as $row) { 
								        ?>
								            
								        <tr>

								            <!-- Checkbox -->
								            <td>
								                <label class="checkboxs">
								                    <input type="checkbox">
								                    <span class="checkmarks"></span>
								                </label>
								            </td>

								            <!-- Row Number -->
								            <td><?= $n++; ?></td>

								            <td><?= $row['email']; ?></td>

								            <td><?= $row['phone']; ?></td>
								            <td><?= $row['address']; ?></td>

								            <td><?= $row['map_link']; ?></td>


								            <!-- Created -->
								            <td><?= $row['created_at']; ?></td>

								            <!-- Actions -->
								            <td class="action-table-data">
								                <div class="edit-delete-action">

								                    

								                    <a data-bs-toggle="modal" 
								                       data-bs-target="#edit-contact-modal" 
								                       class="me-2 p-2 edit-contact" 
								                       data-id="<?= $row['id']; ?>">
								                        <i data-feather="edit" class="feather-edit"></i>
								                    </a>

								                    <a href="javascript:void(0);" 
								                       class="p-2" 
								                       data-bs-toggle="modal" 
								                       data-bs-target="#delete-modal" 
								                       onclick="setDeleteId(<?= $row['id']; ?>)">
								                        <i data-feather="trash-2" class="feather-trash-2"></i>
								                    </a>

								                </div>
								            </td>

								        </tr>

								        <?php } } ?>
								    </tbody>
								</table>


							</div>
						</div>
					</div>
					<!-- /product list -->
				</div>
				<?php include("include/copyright.php");?>
			</div>
        </div>
		<!-- /Main Wrapper -->

		<!-- Add Category -->
		<div class="modal fade" id="add-category">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header">
						<div class="page-title">
							<h4>Add Category</h4>
						</div>
						<button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form action="https://dreamspos.dreamstechnologies.com/html/template/category-list.html">
						<div class="modal-body">
							<div class="mb-3">
								<label class="form-label">Category<span class="text-danger ms-1">*</span></label>
								<input type="text" class="form-control">
							</div>
							<div class="mb-3">
								<label class="form-label">Category Slug<span class="text-danger ms-1">*</span></label>
								<input type="text" class="form-control">
							</div>
							<div class="mb-0">
								<div class="status-toggle modal-status d-flex justify-content-between align-items-center">
									<span class="status-label">Status<span class="text-danger ms-1">*</span></span>
									<input type="checkbox" id="user2" class="check" checked="">
									<label for="user2" class="checktoggle"></label>
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
							<button type="submit" class="btn btn-primary">Add Category</button>
						</div>
					</form>
				</div>
			</div>
		</div>
		<!-- /Add Category -->

		<!-- Edit About -->
		<div class="modal fade" id="edit-contact-modal">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header">
						<div class="page-title">
							<h4>Edit Contact</h4>
						</div>
						<button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form action="">
						<div class="modal-body">
							<div class="mb-3">
								<label class="form-label">Email<span class="text-danger ms-1">*</span></label>
								<input type="hidden" id="edit_id" class="form-control" >
								<input type="text" id="edit_email" class="form-control">
							</div>
							<div class="mb-3">
								<label class="form-label">Phone<span class="text-danger ms-1">*</span></label>
								<input type="text" id="edit_phone" class="form-control" >
							</div>
							<div class="mb-3">
                                <label class="form-label">Address </label>
                                <textarea class="form-control" name="heroscription"  placeholder="Address" id="edit_address"style="height: 150px;"></textarea>
                                
                            </div>
							<div class="mb-3">
								<label class="form-label">Map Link<span class="text-danger ms-1">*</span></label>
								
								<input type="text" id="edit_map_link" class="form-control" >
							</div>
                            
 
							<!-- <div class="mb-0">
								<div class="status-toggle modal-status d-flex justify-content-between align-items-center">
									<span class="status-label">Status<span class="text-danger ms-1">*</span></span>
									<input type="checkbox" id="user3" class="check" checked="">
									<label for="user3" class="checktoggle"></label>
								</div>
							</div> -->
						</div>
						<div class="modal-footer">
							<button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
							<button type="submit" class="btn btn-primary" id="update-contact">Save Changes</button>
						</div>
					</form>
				</div>
			</div>
		</div>

		<!-- delete modal -->
		<div class="modal fade" id="delete-modal">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="page-wrapper-new p-0">
						<div class="content p-5 px-3 text-center">
								<span class="rounded-circle d-inline-flex p-2 bg-danger-transparent mb-2"><i class="ti ti-trash fs-24 text-danger"></i></span>
								<h4 class="fs-20 fw-bold mb-2 mt-1">Delete Data</h4>
								<p class="mb-0 fs-16">Are you sure you want to delete this data?</p>
								<input type="hidden" id="delete_id">
								<div class="modal-footer-btn mt-3 d-flex justify-content-center">
									<button type="button" class="btn me-2 btn-secondary fs-13 fw-medium p-2 px-3 shadow-none" data-bs-dismiss="modal">Cancel</button>
									<button type="submit"id="confirm-delete" class="btn btn-primary fs-13 fw-medium p-2 px-3">Yes Delete</button>
								</div>						
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- /pdf reader modal-->
		  	<div class="modal fade" id="pdfModal" tabindex="-1">
			    <div class="modal-dialog modal-xl">
			        <div class="modal-content">

			            <div class="modal-header">
			                <h5 class="modal-title">Event Organiser PDF</h5>
			                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			            </div>

			            <div class="modal-body p-0">
			                <iframe id="pdfFrame" src="" style="width:100%; height:80vh;" frameborder="0"></iframe>
			            </div>

			        </div>
			    </div>
			</div>


		<!-- jQuery -->
        <script src="assets/js/jquery-3.7.1.min.js" type="c128415315a4ac62b85aee94-text/javascript"></script>

        <!-- Feather Icon JS -->
		<script src="assets/js/feather.min.js" type="c128415315a4ac62b85aee94-text/javascript"></script>

		<!-- Slimscroll JS -->
		<script src="assets/js/jquery.slimscroll.min.js" type="c128415315a4ac62b85aee94-text/javascript"></script>

		<!-- Datatable JS -->
		<script src="assets/js/jquery.dataTables.min.js" type="c128415315a4ac62b85aee94-text/javascript"></script>
		<script src="assets/js/dataTables.bootstrap5.min.js" type="c128415315a4ac62b85aee94-text/javascript"></script>
		
		<!-- Bootstrap Core JS -->
        <script src="assets/js/bootstrap.bundle.min.js" type="c128415315a4ac62b85aee94-text/javascript"></script>

		<!-- Select2 JS -->
		<script src="assets/plugins/select2/js/select2.min.js" type="c128415315a4ac62b85aee94-text/javascript"></script>

		<!-- Datetimepicker JS -->
		<script src="assets/js/moment.min.js" type="c128415315a4ac62b85aee94-text/javascript"></script>
		<script src="assets/js/bootstrap-datetimepicker.min.js" type="c128415315a4ac62b85aee94-text/javascript"></script>

		<!-- Color Picker JS -->
		<script src="assets/plugins/%40simonwep/pickr/pickr.es5.min.js" type="c128415315a4ac62b85aee94-text/javascript"></script>

		<!-- Custom JS -->
		<script src="assets/js/theme-colorpicker.js" type="c128415315a4ac62b85aee94-text/javascript"></script>
		<script src="assets/js/script.js" type="c128415315a4ac62b85aee94-text/javascript"></script>
		
    <script src="cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="c128415315a4ac62b85aee94-|49" defer></script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"3ca157e612a14eccbb30cf6db6691c29","server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
	<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
	<script>
	document.addEventListener("click", function(e) {
	    if (e.target.closest(".open-pdf")) {

	        var pdfUrl = e.target.closest(".open-pdf").getAttribute("data-pdf");

	        document.getElementById("pdfFrame").src = pdfUrl;

	        var pdfModal = new bootstrap.Modal(document.getElementById("pdfModal"));
	        pdfModal.show();
	    }
	});
	</script>
	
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
		    const el = document.querySelector('#edit_address');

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
		

	


	<script type="text/javascript">
			$(document).ready(function () {
			    // Upload new PDF -> replace old PDF
				$("#pdfUpload").on("change", function () {
				    let file = this.files[0];
				    if (!file) return;

				    let fileURL = URL.createObjectURL(file);

				    // Show new PDF (replace old)
				    $("#responsePdfFrame").attr("src", fileURL);
				    $("#responsePdfContainer").show();

				    // Hide separate preview container
				    $("#pdfPreviewContainer").hide();
				});


				// LOAD OLD PDF WHEN EDIT BUTTON IS CLICKED
				$(document).on('click', '.edit-contact', function () {
				    var ContactId = $(this).data('id');
				    $('#edit_id').val(ContactId);

				    $.ajax({
				        type: "POST",
				        dataType: "json",
				        url: "xhr/fetch-contact",
				        data: { ContactId: ContactId },
				        success: function(response) {

				            $("#edit_email").val(response.email);
				            $("#edit_phone").val(response.phone);
				            $("#edit_map_link").val(response.link);
				            if (globalEditor) {
			                globalEditor.setData(response.address);

			                // Set CKEditor border to green
			                $(".ck-editor__editable").css({
			                    "border": "1px solid green",
			                    "box-shadow": "none",
			                    "outline": "none"

			                });
			            }


				            $("#edit_email, #edit_phone, #edit_map_link")
				                .removeClass("is-invalid")
				                .addClass("is-valid");


				        },
				        error: function() {
				            swal("Error!", "Something went wrong", "error");
				        }
				    });
				});



		    function readURL(input, imageElement1, imageElement2) {
		        if (input.files && input.files[0]) {
		            var reader = new FileReader();
		            reader.onload = function(e) {
		                $(imageElement1).attr('src', e.target.result);
		                $(imageElement2).attr('src', e.target.result);
		            }
		            reader.readAsDataURL(input.files[0]);
		        } else {
		            $(imageElement1).attr('src', '');
		            $(imageElement2).attr('src', '');
		        }
		    }

		    $("#aboutImage").change(function() {
		        readURL(this, '#responseImage', '#responseImage2');
		    });
		});




    $(function () {

    $("input, select, textarea").on("input change", function () {
        if ($(this).val().trim() !== "") {
            $(this).removeClass("is-invalid").addClass("is-valid");
        } else {
            $(this).removeClass("is-valid").addClass("is-invalid");
        }
    });

	$("#edit_email").on("input", function () {
	    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
	    if (emailPattern.test($(this).val().trim())) {
	        $(this).removeClass("is-invalid").addClass("is-valid");
	    } else {
	        $(this).removeClass("is-valid").addClass("is-invalid");
	    }
	});


	$("#edit_phone").on("input", function () {
	    let phonePattern = /^[0-9]{10}$/;
	    if (phonePattern.test($(this).val().trim())) {
	        $(this).removeClass("is-invalid").addClass("is-valid");
	    } else {
	        $(this).removeClass("is-valid").addClass("is-invalid");
	    }
	});

    // UPDATE BUTTON CLICK
	    $('#update-contact').on('click', function (e) {
		    e.preventDefault();

		    let email = $("#edit_email").val().trim();
		    let phone = $("#edit_phone").val().trim();
		    let map_link = $("#edit_map_link").val().trim();
		    let address = globalEditor.getData(); // CKEditor Data

		    // -------------------------------------
		    // REMOVE TAGS FOR EMPTY CHECK
		    // -------------------------------------
		    let cleanAddress = address.replace(/<[^>]*>/g, "").trim();

		    // -------------------------------------
		    // EMAIL & PHONE VALIDATION
		    // -------------------------------------
		    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
		    let phonePattern = /^[0-9]{10}$/;

		    let invalid = false;

		    if (!emailPattern.test(email)) {
		        $("#edit_email").addClass("is-invalid");
		        $("#updateErrorMessage").html("Enter a valid email address.");
		        invalid = true;
		    }

		    if (!phonePattern.test(phone)) {
		        $("#edit_phone").addClass("is-invalid");
		        $("#updateErrorMessage").html("Enter a valid 10-digit phone number.");
		        invalid = true;
		    }

		    if (invalid) {
		        const toastEl = document.getElementById('errorToast');
		        const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
		        toast.show();
		        return false;
		    }

		    // -------------------------------------
		    // CHECK EMPTY FIELDS
		    // -------------------------------------
		    if (!email || !phone || !map_link || !cleanAddress) {
		        $("#updateErrorMessage").html("Fill all required fields...");

		        const toastEl = document.getElementById('errorToast');
		        const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
		        toast.show();

		        if (!email) $("#edit_email").addClass("is-invalid");
		        if (!phone) $("#edit_phone").addClass("is-invalid");
		        if (!map_link) $("#edit_map_link").addClass("is-invalid");
		        if (!cleanAddress) $(".ck-editor").css("border", "1px solid red");

		        return false;
		    }

		    // -------------------------------------
		    // VALID → GREEN
		    // -------------------------------------
		    $("#edit_email, #edit_phone, #edit_map_link")
		        .removeClass("is-invalid")
		        .addClass("is-valid");

		    $(".ck-editor").css("border", "1px solid green");

		    // -------------------------------------
		    // FORM DATA
		    // -------------------------------------
		    let formData = new FormData();
		    formData.append("contact_id", $("#edit_id").val());
		    formData.append("email", email);
		    formData.append("phone", phone);
		    formData.append("map_link", map_link);

		    // Save FULL HTML (NOT CLEANED) for formatting + colors
		    formData.append('address', address);

		    // -------------------------------------
		    // AJAX REQUEST
		    // -------------------------------------
		    $.ajax({
		        type: "POST",
		        url: "xhr/update-contact",
		        data: formData,
		        processData: false,
		        contentType: false,
		        dataType: "json",

		        success: function (response) {
		            const toastEl = document.getElementById('responseToast');
		            const toast = new bootstrap.Toast(toastEl, { delay: 3000 });

		            if (response.successMessage) {
		                $("#responseToastMessage").html(response.successMessage);
		                toastEl.classList.remove("text-bg-danger");
		                toastEl.classList.add("text-bg-success");
		                toast.show();

		                setTimeout(() => location.reload(), 1000);
		            } else if (response.errorMessage) {
		                $("#responseToastMessage").html(response.errorMessage);
		                toastEl.classList.remove("text-bg-success");
		                toastEl.classList.add("text-bg-danger");
		                toast.show();
		            }
		        },

		        error: function () {
		            const toastEl = document.getElementById('responseToast');
		            const toast = new bootstrap.Toast(toastEl, { delay: 3000 });

		            $("#responseToastMessage").html("Server Error");
		            toastEl.classList.remove("text-bg-success");
		            toastEl.classList.add("text-bg-danger");
		            toast.show();
		        }
		    });

		});


});





    function setDeleteId(id) {
	  $("#delete_id").val(id);
		}

		$(document).ready(function() {
		  $("#confirm-delete").on("click", function () {
		    var contact_Id = $("#delete_id").val();

		    if (!contact_Id) {
		      swal("Error!", "No Data selected for deletion.", "error");
		      return;
		    }

		    var formData = new FormData();
		    formData.append('contact_Id', contact_Id);

		    $.ajax({
		      type: "POST",
		      url: "xhr/delete-contact",
		      data: formData,
		      processData: false,
		      contentType: false,
		      dataType: "json",
		      success: function (response) {
				    const toastEl = document.getElementById('responseToast');
				    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });

				    // Reset classes before adding new ones
				    toastEl.classList.remove("text-bg-success", "text-bg-danger", "text-bg-info");

				    if (response.successMessage) {
				        $("#responseToastMessage").html(response.successMessage);
				        toastEl.classList.add("text-bg-success");
				        toast.show();

				        // Optional reload after short delay
				        setTimeout(() => window.location.reload(), 1000);

				    } else if (response.errorMessage) {
				        $("#responseToastMessage").html(response.errorMessage);
				        toastEl.classList.add("text-bg-danger");
				        toast.show();
				    } else {
				        // Fallback for unexpected response
				        $("#responseToastMessage").html("Unexpected response from server.");
				        toastEl.classList.add("text-bg-danger");
				        toast.show();
				    }
				},

				error: function () {
				    const toastEl = document.getElementById('responseToast');
				    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });

				    // Reset + set error color
				    toastEl.classList.remove("text-bg-success", "text-bg-info");
				    toastEl.classList.add("text-bg-danger");

				    $("#responseToastMessage").html("Something went wrong, please try again.");
				    toast.show();
				}

		    });
		  });
		});
	</script>
</body>

</html>