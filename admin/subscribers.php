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
								<h4 class="fw-bold">Sunscribers Email</h4>
								<!-- <h6>Manage your Photo Gallery</h6> -->
							</div>
						</div>
						<ul class="table-top-head">
							<li>
								<a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img src="assets/img/icons/pdf.svg" alt="img"></a>
							</li>
							<li>
								<a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img src="assets/img/icons/excel.svg" alt="img"></a>
							</li>
							<li>
								<a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i class="ti ti-refresh"></i></a>
							</li>
							<li>
								<a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
							</li>
						</ul>
						
					</div>
					<!-- /product list -->
					<div class="card">
						<!-- <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
							<div class="search-set">
								<div class="search-input">
									<span class="btn-searchset"><i class="ti ti-search fs-14 feather-search"></i></span>
								</div>
							</div>
							<div class="d-flex table-dropdown my-xl-auto right-content align-items-center flex-wrap row-gap-3">
								<div class="dropdown">
									<a href="javascript:void(0);" class="dropdown-toggle btn btn-white btn-md d-inline-flex align-items-center" data-bs-toggle="dropdown">
										Status
									</a>
									<ul class="dropdown-menu  dropdown-menu-end p-3">
										<li>
											<a href="javascript:void(0);" class="dropdown-item rounded-1">Active</a>
										</li>
										<li>
											<a href="javascript:void(0);" class="dropdown-item rounded-1">Inactive</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
						 -->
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
								            <th>Emails</th>
								            <th>Subscribed On</th>
								   
								        </tr>
								    </thead>

								    <tbody>
								        <?php
								        $rows = $crud->Read('subscribe', "1 ORDER BY id DESC");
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

								            <!-- Only Image -->
								            <td>
								                <?=$row['email']; ?>
								                    
								            </td>

								            <!-- Created -->
								            <td><?= date("j-M-Y", strtotime($row['subscribed_on'])); ?>
											</td>

								            

								        </tr>

								        <?php }} ?>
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

		<!-- Edit Photo -->
		<div class="modal fade" id="edit-photo-modal">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header">
						<div class="page-title">
							<h4>Edit Photo</h4>
						</div>
						<button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form action="">
						<div class="modal-body">
							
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
							                                    <input type="hidden" name=""  id="edit_id" multiple>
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
							<button type="submit" class="btn btn-primary" id="update-photo">Save Changes</button>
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
		
    <script src="cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="c128415315a4ac62b85aee94-|49" defer></script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"","server_timing":{"name":{"cfCacheStatus":,"cfEdge":,"cfExtPri":,"cfL4":,"cfOrigin":,"cfSpeedBrain":},"location_startswith":}}' crossorigin=""></script>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
	<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
	
</body>

</html>