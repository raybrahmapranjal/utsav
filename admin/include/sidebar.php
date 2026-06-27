<div class="sidebar" id="sidebar">
			<!-- Logo -->
			<div class="sidebar-logo">
				<a href="index" class="logo logo-normal">
					<img src="<?php echo $logo;?>" style="max-width: 80px;" alt="Img">
				</a>
				<a href="index" class="logo logo-white">
					<img src="assets/img/logo/weblogo.png" alt="Img">
				</a>
				<a href="index" class="logo-small">
					<img src="assets/img/logo/weblogo.png" alt="Img">
				</a>
				<a id="toggle_btn" href="javascript:void(0);">
					<i data-feather="chevrons-left" class="feather-16"></i>
				</a>
			</div>
			<!-- /Logo -->
			<div class="modern-profile p-3 pb-0">
				<div class="text-center rounded bg-light p-3 mb-4 user-profile">
					<div class="avatar avatar-lg online mb-3">
						<img src="assets/img/customer/customer15.jpg" alt="Img" class="img-fluid rounded-circle">
					</div>
					<h6 class="fs-14 fw-bold mb-1">Adrian Herman</h6>
					<p class="fs-12 mb-0">System Admin</p>
				</div>
				<div class="sidebar-nav mb-3">
					<ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified bg-transparent" role="tablist">
						<li class="nav-item"><a class="nav-link active border-0" href="#">Menu</a></li>
						<li class="nav-item"><a class="nav-link border-0" href="chat.html">Chats</a></li>
						<li class="nav-item"><a class="nav-link border-0" href="email.html">Inbox</a></li>
					</ul>
				</div>
			</div>
			<!--<div class="sidebar-header p-3 pb-0 pt-2">-->
			<!--	<div class="text-center rounded bg-light p-2 mb-4 sidebar-profile d-flex align-items-center">-->
			<!--		<div class="avatar avatar-md onlin">-->
			<!--			<img src="assets/img/customer/customer15.jpg" alt="Img" class="img-fluid rounded-circle">-->
			<!--		</div>-->
			<!--		<div class="text-start sidebar-profile-info ms-2">-->
			<!--			<h6 class="fs-14 fw-bold mb-1">Adrian Herman</h6>-->
			<!--			<p class="fs-12">System Admin</p>-->
			<!--		</div>-->
			<!--	</div>-->
			<!--	<div class="d-flex align-items-center justify-content-between menu-item mb-3">-->
			<!--		<div>-->
			<!--			<a href="index" class="btn btn-sm btn-icon bg-light">-->
			<!--				<i class="ti ti-layout-grid-remove"></i>-->
			<!--			</a>-->
			<!--		</div>-->
			<!--		<div>-->
			<!--			<a href="chat" class="btn btn-sm btn-icon bg-light">-->
			<!--				<i class="ti ti-brand-hipchat"></i>-->
			<!--			</a>-->
			<!--		</div>-->
			<!--		<div>-->
			<!--			<a href="email" class="btn btn-sm btn-icon bg-light position-relative">-->
			<!--				<i class="ti ti-message"></i>-->
			<!--			</a>-->
			<!--		</div>-->
			<!--		<div class="notification-item">-->
			<!--			<a href="activities" class="btn btn-sm btn-icon bg-light position-relative">-->
			<!--				<i class="ti ti-bell"></i>-->
			<!--				<span class="notification-status-dot"></span>-->
			<!--			</a>-->
			<!--		</div>-->
			<!--		<div class="me-0">-->
			<!--			<a href="general-settings" class="btn btn-sm btn-icon bg-light">-->
			<!--				<i class="ti ti-settings"></i>-->
			<!--			</a>-->
			<!--		</div>-->
			<!--	</div>-->
			<!--</div>-->
			<div class="sidebar-inner slimscroll">
				<div id="sidebar-menu" class="sidebar-menu">
					<ul>
						<li class="submenu-open">
							<h6 class="submenu-hdr">Main</h6>
							<ul>
								<li class="submenu">
									<a href="index" class="subdrop active"><i class="ti ti-layout-grid fs-16 me-2"></i><span>Dashboard</span></a>
									
								</li>

								<li class="submenu">
									<a href="javascript:void(0);"><i class="ti ti-brand-apple-arcade fs-16 me-2"></i><span>Index</span><span class="menu-arrow"></span></a>
									<ul>
										<li><a href="website-logo">Logo</a></li>
										<li><a href="Hero-Section">Hero Section</a></li>
										<li><a href="about-event">About Event</a></li>
										<li><a href="family-members">Members</a></li>
										<li><a href="event-programs">Event Details</a></li>
										<li><a href="parallax-section">Parallax Image</a></li>
										<li><a href="photo-gallery">Photo Gallery</a></li>
										<li><a href="video-gallery">Video Gallery</a></li>
										
										
										
									</ul>
								</li>
								
							</ul>
						</li>
						<li class="submenu-open">
							<h6 class="submenu-hdr">Pages</h6>
							<ul>
								<li><a href="breadcrumb-banner"><i data-feather="layers"></i><span>Breadcrumb</span></a></li>
								<?php 
								$unreadCount = 0;
								$readMails = $crud->Read('mail', "1"); 
								if ($readMails) {
								    foreach ($readMails as $mail) {
								        if ($mail['is_read'] == 0) {
								            $unreadCount++;
								        }
								    }
								}
								?>
								<!-- Sidebar -->
								<li class="d-flex justify-content-between align-items-center">
								    <a href="mail" class="d-flex align-items-center">
								        <i data-feather="mail" class="me-2"></i>
								        <span>Mail</span>
								    </a>
								    <?php if($unreadCount > 0): ?>
								        <span class="badge badge-danger rounded-pill badge-xs sidebar-unread"><?php echo $unreadCount; ?></span>
								    <?php endif; ?>
								</li>
								<li><a href="subscribers"><i data-feather="users"></i><span>Subscribers</span></a></li>
								<li><a href="contact-details"><i data-feather="phone-call"></i><span>Contacts</span></a></li>
								
								
							</ul>
						</li>
						<li class="submenu-open">
							<h6 class="submenu-hdr">Footer</h6>
							<ul>
								<li><a href="social-media"><i data-feather="share-2"></i><span>Social Media</span></a></li>
								
								
							</ul>
						</li>
						
						<!-- <li class="submenu-open">
							<h6 class="submenu-hdr">User Management</h6>
							<ul>
								<li><a href="users.html"><i class="ti ti-shield-up fs-16 me-2"></i><span>Users</span></a></li>
								
							</ul>
						</li> -->
						<li class="submenu-open">
							<h6 class="submenu-hdr">Profile</h6>
							<ul>
								<li><a href="change-password"><i class="ti ti-lock-password fs-16 me-2"></i><span>Change Password</span></a></li>
								<li><a href="profile"><i class="ti ti-user-circle fs-16 me-2"></i><span>My Profile</span></a></li>
								<li><a href="session/session-destroy"><i class="ti ti-logout fs-16 me-2"></i><span>Log Out</span></a></li>
								
							</ul>
						</li>
						<li class="submenu-open">
							
						</li>
						
						
					</ul>
				</div>
			</div>
		</div>