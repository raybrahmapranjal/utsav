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

            <!-- Page Wrapper -->
		<div class="page-wrapper">
			<div class="content p-0">
				<div class="d-md-flex">
					
					<div class="bg-white flex-fill border-end border-bottom mail-notifications">
						<div class="active slimscroll h-100">
							<div class="slimscroll-active-sidebar">	
								<div class="p-3">
									<div class="d-flex align-items-center justify-content-between flex-wrap row-gap-3">

										<?php
											// Total emails
											$totalEmails = $crud->Count('mail', "1"); // "1" selects all rows

											// Unread emails
											$unreadEmails = $crud->Count('mail', "is_read = 0");
											?>

											<div>
											    <h5 class="mb-1">Inbox</h5>
											    <div class="d-flex align-items-center">
											        <span><?php echo $totalEmails; ?> Emails</span>
											        <i class="ti ti-point-filled text-primary mx-1"></i>
											        <?php if($unreadEmails > 0): ?>
												        <span class="badge badge-danger rounded-pill badge-xs"><?php echo $unreadEmails; ?> Unread</span>
												    <?php endif; ?>
											    </div>
											</div>

										<div class="d-flex align-items-center">
											<div class="position-relative input-icon me-3">
												<span class="input-icon-addon">
													<i class="ti ti-search"></i>
												</span>
												<input type="text" class="form-control" placeholder="Search Email">
											</div>
											<!--<div class="d-flex align-items-center">-->
											<!--	<a href="javascript:void(0);" class="btn btn-icon btn-sm rounded-circle"><i class="ti ti-filter-edit"></i></a>-->
											<!--	<a href="javascript:void(0);" class="btn btn-icon btn-sm rounded-circle"><i class="ti ti-settings"></i></a>-->
											<!--	<a href="javascript:void(0);" class="btn btn-icon btn-sm rounded-circle"><i class="ti ti-refresh"></i></a>-->
											<!--</div>-->
										</div>
									</div>
								</div>
								<div class="list-group list-group-flush mails-list">
								<?php 
								$readMails = $crud->Read('mail', "1 Order by ID desc"); 
								if ($readMails) {
								    foreach ($readMails as $mail) {
								        $name = $mail['name'];
								        $email = $mail['email'];
								        $phone = $mail['phone'];
								        $subject = $mail['subject'];
								        $message = $mail['message'];
								        $received_dt = date("d-M-Y", strtotime($mail['recv_on']));

								        $is_read = $mail['is_read']; // assuming this column exists

								        // Add a class if email is read
								        $fadeClass = ($is_read == 1) ? "email-read" : "";
								?>
									<div class="list-group-item border-bottom p-3 email-item <?php echo $fadeClass; ?>" 
										data-id="<?php echo $mail['id']; ?>"
									     data-name="<?php echo htmlspecialchars($name); ?>"
									     data-subject="<?php echo htmlspecialchars($subject); ?>"
									     data-email="<?php echo htmlspecialchars($email); ?>"
									     data-phone="<?php echo htmlspecialchars($phone); ?>"
									     data-message="<?php echo htmlspecialchars($message); ?>"
									     data-recv="<?php echo htmlspecialchars($received_dt); ?>">

									    <div class="d-flex align-items-center mb-2">
									        <div class="form-check form-check-md d-flex align-items-center flex-shrink-0 me-2">
									            <input class="form-check-input" type="checkbox">
									        </div>
									        <div class="d-flex align-items-center flex-wrap row-gap-2 flex-fill">
									            <a href="javascript:void(0);" class="avatar bg-purple avatar-rounded me-2">
									                <span class="avatar-title">
									                    <?php echo strtoupper(substr($name, 0, 2)); ?>
									                </span>
									            </a>
									            <div class="flex-fill">
									                <div class="d-flex align-items-start justify-content-between">
									                    <div>
									                        <h6 class="mb-1">
									                            <a href="javascript:void(0);" class="open-email"><?php echo $subject; ?></a>
									                        </h6>
									                        <span class="fw-semibold"><?php echo $email; ?></span>
									                    </div>
									                    <div class="d-flex align-items-center">
									                        <span><i class="ti ti-point-filled text-success"></i> <?php echo $received_dt; ?></span>
									                    </div>
									                </div>
									                <p><?php echo $message; ?></p>
									            </div>
									        </div>
									    </div>
									    <!--<div class="d-flex align-items-center justify-content-between">-->
									    <!--    <div class="d-flex align-items-center">-->
									    <!--        <span class="d-flex align-items-center btn btn-sm bg-transparent-dark">-->
									    <!--            <i class="ti ti-phone me-2"></i><?php echo $phone; ?>-->
									    <!--        </span>-->
									    <!--    </div>-->
									    <!--</div>-->
									</div>
								<?php }} ?>
								</div>


							</div>
						</div>
					</div>
				</div>
			</div>
			<?php include("include/footer.php");?>
		</div>
		<!-- /Page Wrapper -->

		
			
        </div>
        <!-- /Main Wrapper -->
		<!-- Email Modal -->
		<div class="modal fade" id="emailModal" tabindex="-1" aria-labelledby="emailModalLabel" aria-hidden="true">
		  <div class="modal-dialog modal-xl modal-dialog-centered">
		    <div class="modal-content">
		      <div class="modal-header">
		        <h5 class="modal-title" id="emailModalLabel">Email</h5>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>
		      <div class="modal-body" id="emailModalBody">
		        <!-- Content will be injected dynamically -->
		      </div>
		    </div>
		  </div>
		</div>
<style type="text/css">
	.email-read {
    opacity: 0.5;          /* fade effect */
 
    transition: opacity 0.3s;
}

</style>
			<!-- jQuery -->
	<script src="assets/js/jquery-3.7.1.min.js" type="fd2ec28fc599853778009467-text/javascript"></script>

	<!-- Bootstrap Core JS -->
	<script src="assets/js/bootstrap.bundle.min.js" type="fd2ec28fc599853778009467-text/javascript"></script>

	<!-- Feather Icon JS -->
	<script src="assets/js/feather.min.js" type="fd2ec28fc599853778009467-text/javascript"></script>

	<!-- Slimscroll JS -->
	<script src="assets/js/jquery.slimscroll.min.js" type="fd2ec28fc599853778009467-text/javascript"></script>

	<!-- Chart JS -->
	<script src="assets/plugins/apexchart/apexcharts.min.js" type="fd2ec28fc599853778009467-text/javascript"></script>
	<script src="assets/plugins/apexchart/chart-data.js" type="fd2ec28fc599853778009467-text/javascript"></script>


	<!-- Color Picker JS -->
	<script src="assets/plugins/%40simonwep/pickr/pickr.es5.min.js" type="fd2ec28fc599853778009467-text/javascript"></script>

	<!-- Custom JS -->
	<script src="assets/js/theme-colorpicker.js" type="fd2ec28fc599853778009467-text/javascript"></script>
	<script src="assets/js/script.js" type="fd2ec28fc599853778009467-text/javascript"></script>

	
<script src="cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="fd2ec28fc599853778009467-|49" defer></script>
<script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"3ca157e612a14eccbb30cf6db6691c29","server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script>
		  <!-- jQuery -->
		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

		<!-- Bootstrap 5 JS -->
		<!--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>-->
    <script type="text/javascript">
    	$(document).ready(function(){

		    // Attach click handler to the whole div
		    $(document).on("click", ".email-item", function(e){
		        // Prevent triggering when checkbox is clicked
		        if($(e.target).is("input[type='checkbox']")) return;
		        let emailId = $(this).data("id");
    			
		        let item = $(this);

		        let name = item.data("name");
		        let initials = name
                .split(" ")
                .map(word => word[0])
                .join("")
                .substring(0, 2)
                .toUpperCase();
		        let subject = item.data("subject");
		        let email = item.data("email");
		        let phone = item.data("phone");
		        let message = item.data("message");
		        let recv = item.data("recv");
		          $.ajax({
			        url: "xhr/mark-read",
			        type: "POST",
			        data: { id: emailId },
			        dataType: "json",
			        success: function(res) {
			            if(res.status === "success"){
			                item.addClass("email-read"); // fade email
			                $(".badge-danger").text(res.unread + " Unread"); // update badge dynamically
			                $(".sidebar-unread").text(res.unread);
			                if(res.unread == 0){
			                    $(".sidebar-unread").hide();
			                }

			                // Update header badge
			                $(".header-unread").text(res.unread);
			                if(res.unread == 0){
			                    $(".header-unread").hide();
			                }
			            }
			        }
			    });
		        // Build modal content
		        let content = `
		<div class="bg-light-500 rounded p-3 mb-3">
		    <div class="d-flex align-items-center flex-fill border-bottom mb-3 pb-3">
		        <a href="javascript:void(0);" 
                    class="avatar avatar-md avatar-rounded flex-shrink-0 me-2 bg-primary text-white d-flex align-items-center justify-content-center fw-bold" 
                    style="font-size:16px;">
                    ${initials}
                </a>
		        <div class="flex-fill">
		            <div class="d-flex align-items-start justify-content-between flex-wrap row-gap-2">
		                <div>
		                    <h6 class="mb-1">${name}</h6>
		                    <p>Subject: ${subject}</p>
		                </div>
		                <div class="d-flex align-items-center">
		                    <p class="me-2 mb-0">${recv}</p>
		                </div>
		            </div>
		        </div>
		    </div>
		    <div class="d-flex align-items-center flex-wrap row-gap-2">
		        <p class="fs-12 mb-0 text-dark me-3"><span class="text-gray">Phone: </span> ${phone}</p>
		        <p class="fs-12 mb-0 text-dark me-3"><span class="text-gray">To: </span>satsangvihargossaigaon@gmail.com</p>
		    </div>
		</div>
        <div class="card shadow-none border-0">
            <div class="card-body">
        
                <label class="fw-bold mb-2 d-block">Message:</label>
        
                <div class="p-3 border rounded bg-white shadow-sm" style="min-height:120px; white-space:pre-wrap;">
                    ${message}
                </div>
        
            </div>
        </div>

		        `;

		        $("#emailModalBody").html(content);

		        // Show modal
		        var emailModal = new bootstrap.Modal(document.getElementById('emailModal'));
		        emailModal.show();
		    });

		});


    </script>
</body>

</html>