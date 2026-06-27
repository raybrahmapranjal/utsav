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
								<h4 class="fw-bold">About Event</h4>
								<h6>Manage your About Event</h6>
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
							<a href="add-about-event" class="btn btn-primary"><i class="ti ti-circle-plus me-1"></i>Add About Event</a>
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
								            <th>Title</th>
								            <!--<th>Head</th>-->
								            <th>Description</th>
								            <th>Link</th>
								            <th>Thumbnail</th>
								            <th>Event Organiser (PDF)</th>
								            <th>Created On</th>
								            <th class="no-sort">Action</th>
								        </tr>
								    </thead>

								    <tbody>
								        <?php
								        $rows = $crud->Read('about', "1 ORDER BY id DESC");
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

								            <!-- Title -->
								            <td><?= $row['title']; ?></td>

								            <!-- Head -->
								            <!--<td style="white-space: normal; word-wrap: break-word; max-width: 300px;">-->
                    <!--                                <?= $row['head']; ?></td>-->

								            <!-- Description -->
								            <td style="white-space: normal; word-wrap: break-word; max-width: 300px;">
                                                    <?= $row['description']; ?>
                                                </td>


								            <!-- Link -->
								            <td>
								                <?php if (!empty($row['link'])): ?>
								                    <a href="<?= $row['link']; ?>" target="_blank" class="text-primary">Visit</a>
								                <?php else: ?>
								                    —
								                <?php endif; ?>
								            </td>

								            <!-- Thumbnail (Image) -->
								            <td>
								                <?php if (!empty($row['thumbnail'])): ?>
								                    <a href="<?= $row['thumbnail'] ?>" 
								                       data-lightbox="thumb-<?= $row['id']; ?>" 
								                       class="avatar avatar-md">

								                        <img src="<?= $row['thumbnail'] ?>" alt="thumbnail">
								                    </a>
								                <?php else: ?>
								                    —
								                <?php endif; ?>
								            </td>

								            <!-- Event Organiser (PDF) -->
								            <td>
								                <?php if (!empty($row['event_organiser'])): ?>

								                    <button class="btn btn-sm btn-primary open-pdf" 
								                            data-pdf="<?= $row['event_organiser']; ?>">
								                        <i data-feather="file-text"></i> View PDF
								                    </button>

								                <?php else: ?>
								                    —
								                <?php endif; ?>
								            </td>

								            <!-- Created -->
								            <td><?= $row['create_at']; ?></td>

								            <!-- Actions -->
								            <td class="action-table-data">
								                <div class="edit-delete-action">

								                    

								                    <a data-bs-toggle="modal" 
								                       data-bs-target="#edit-about-modal" 
								                       class="me-2 p-2 edit-hero-section" 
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
		<div class="modal fade" id="edit-about-modal">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header">
						<div class="page-title">
							<h4>Edit About Event</h4>
						</div>
						<button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form action="" enctype="multipart/form-data">
						<div class="modal-body">
							<div class="mb-3">
								<label class="form-label">Title<span class="text-danger ms-1">*</span></label>
								<input type="hidden" id="edit_id" class="form-control" >
								<input type="text" id="edit_about_title" class="form-control">
							</div>
							<div class="mb-3">
								<label class="form-label">Head<span class="text-danger ms-1">*</span></label>
								<input type="hidden" id="edit_about_head" class="form-control" >
							</div>
							<div class="mb-3">
								<label class="form-label">Video Link<span class="text-danger ms-1">*</span></label>
								
								<input type="text" id="edit_video_link" class="form-control" >
							</div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name=""  placeholder="Hero Description Description" id="edit_about_description"style="height: 150px;"></textarea>
                                
                            </div>
			                <!-- Thumbnail Image Upload -->
							<div class="mb-3">
							    <div class="accordion-item border mb-4">
							        <h2 class="accordion-header" id="headingCountryImages">
							            <div class="accordion-button collapsed bg-white" data-bs-toggle="collapse" data-bs-target="#CountryImages" aria-expanded="true" aria-controls="CountryImages">
							                <div class="d-flex align-items-center justify-content-between flex-fill">
							                    <h5 class="d-flex align-items-center">
							                        <i data-feather="image" class="text-primary me-2"></i>
							                        <span>Images</span>
							                    </h5>
							                </div>
							            </div>
							        </h2>
							        <div id="CountryImages" class="accordion-collapse collapse show" aria-labelledby="headingCountryImages">
							            <div class="accordion-body border-top">
							                <div class="text-editor add-list add">
							                    <div class="col-lg-12">
							                        <div class="add-choosen">
							                            <!-- Image Upload -->
							                            <div class="mb-3">
							                                <div class="image-upload image-upload-two">
							                                    <input type="file" name="images[]" accept="image/*" id="aboutImage" multiple>
							                                    <div class="image-uploads">
							                                        <i data-feather="plus-circle" class="plus-down-add me-0"></i>
							                                        <h4>Add Images</h4>
							                                    </div>
							                                </div>
							                            </div>

							                            <!-- Existing images preview -->
							                            <div class="phone-img">
							                                <img id="responseImage" alt="image">
							                                <!-- <a href="javascript:void(0);"><i data-feather="x" class="x-square-add remove-product"></i></a> -->
							                                
							                            </div>
							                            <div class="phone-img"style="display:none"id="responseImage2">
							                                <img  alt="image" width="100px" height="50px">
							                                <a href="javascript:void(0);"><i data-feather="x" class="x-square-add remove-product"></i></a>
							                            </div>
							                        </div>
							                    </div>
							                </div>
							            </div>
							        </div>
							    </div>
							</div> 

							<!-- PDF Upload -->
							<div class="mb-3">
							    <div class="accordion-item border mb-4">
							        <h2 class="accordion-header" id="headingPDF">
							            <div class="accordion-button collapsed bg-white" data-bs-toggle="collapse" data-bs-target="#PDFCollapse" aria-expanded="true" aria-controls="PDFCollapse">
							                <div class="d-flex align-items-center justify-content-between flex-fill">
							                    <h5 class="d-flex align-items-center">
							                        <i data-feather="file-text" class="text-primary me-2"></i>
							                        <span>Event Organiser PDF</span>
							                    </h5>
							                </div>
							            </div>
							        </h2>

							        <div id="PDFCollapse" class="accordion-collapse collapse show" aria-labelledby="headingPDF">
									    <div class="accordion-body border-top">
									        <div class="mb-3">

									            <!-- Upload -->
									            <input type="file" accept="application/pdf" id="pdfUpload" class="form-control">

									            <!-- NEW PDF Preview -->
									            <div id="pdfPreviewContainer" style="display:none;">
									                <iframe id="pdfPreview" style="width:100%; height:400px; border:1px solid #ccc; border-radius:6px;"></iframe>
									            </div>

									            <!-- OLD / EXISTING PDF Preview -->
									            <div id="responsePdfContainer" style="display:none;">
									                <iframe id="responsePdfFrame" style="width:100%; height:400px; border:1px solid #ccc; border-radius:6px;"></iframe>
									            </div>

									        </div>
									    </div>
									</div>


							    </div>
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
							<button type="submit" class="btn btn-primary" id="update-about-event">Save Changes</button>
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
		
    <script src="cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="c128415315a4ac62b85aee94-|49" defer></script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"","server_timing":{"name":{"cfCacheStatus":,"cfEdge":,"":true,"":,"cfOrigin":,"cfSpeedBrain":},"location_startswith":null}}' crossorigin=""></script>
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
		    const el = document.querySelector('#edit_about_description');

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
				$(document).on('click', '.edit-hero-section', function () {
				    var AboutId = $(this).data('id');
				    $('#edit_id').val(AboutId);

				    $.ajax({
				        type: "POST",
				        dataType: "json",
				        url: "xhr/fetch-about-event",
				        data: { AboutId: AboutId },
				        success: function(response) {

				            $("#edit_about_title").val(response.title);
				            $("#edit_about_head").val(response.head);
				            $("#edit_video_link").val(response.link);

				            if (globalEditor) {
				                globalEditor.setData(response.description);
				                $(".ck-editor__editable").css({
				                    "border": "1px solid green",
				                    "box-shadow": "none",
				                    "outline": "none"
				                });
				            }

				            $("#edit_about_title, #edit_about_head, #edit_video_link")
				                .removeClass("is-invalid")
				                .addClass("is-valid");

				            $('#responseImage').attr("src", response.image);

				            // Show existing PDF from database
				            $("#responsePdfFrame").attr("src", response.pdf);
				            $("#responsePdfContainer").show();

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

    // VALIDATION FOR INPUTS
	    $("input, select, textarea").on("input change", function () {
	        if ($(this).val().trim() !== "") {
	            $(this).removeClass("is-invalid").addClass("is-valid");
	        } else {
	            $(this).removeClass("is-valid").addClass("is-invalid");
	        }
	    });

	    // UPDATE BUTTON CLICK
	    $('#update-about-event').on('click', function (e) {
	        e.preventDefault();

	        let title = $("#edit_about_title").val().trim();
	        let head = $("#edit_about_head").val().trim();
	        let video = $("#edit_video_link").val().trim();
	        
	        let description = globalEditor.getData();
	        let imageFile = $("#aboutImage")[0].files[0];
	        let pdfFile   = $("#pdfUpload")[0].files[0];

	        // CHECK EMPTY FIELDS
	        if (!title || !head || !video || !description) {

	            $("#updateErrorMessage").html("Fill all required fields...");
	            const toastEl = document.getElementById('errorToast');
	            const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
	            toast.show();

	            if (!title) $("#edit_about_title").addClass("is-invalid");
	            if (!head) $("#edit_about_head").addClass("is-invalid");
	            if (!video) $("#edit_video_link").addClass("is-invalid");

	            if (!description)
	                $(".ck-editor__editable").css("border", "1px solid red");

	            return false;
	        }

	        // Set CKEditor green border
	        $(".ck-editor__editable").css("border", "1px solid green");

	        // PREPARE FORM DATA
	        let formData = new FormData();
	        formData.append("about_id", $("#edit_id").val());
	        formData.append("title", title);
	        formData.append("head", head);
	        formData.append("video_link", video);
	        formData.append("description", description);

	        // If new image selected → send it
	        if (imageFile) formData.append("image", imageFile);

	        // If new PDF selected → send it
	        if (pdfFile) formData.append("pdf", pdfFile);

	        // AJAX REQUEST
	        $.ajax({
	            type: "POST",
	            url: "xhr/update-about-event",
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
		    var about_Id = $("#delete_id").val();

		    if (!about_Id) {
		      swal("Error!", "No Data selected for deletion.", "error");
		      return;
		    }

		    var formData = new FormData();
		    formData.append('about_Id', about_Id);

		    $.ajax({
		      type: "POST",
		      url: "xhr/delete-about-event",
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