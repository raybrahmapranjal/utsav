
<div class="td-team-area pt-140 pb-115 p-relative fix">
            <h2 class="td-team-bigtext mb-0">SPEKAERS</h2>
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="td-team-title-wrap text-center mb-50  wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".2s">
                            <!--<span class="td-section-subtitle mb-25">Members</span>-->
                            <!--<h2 class="td-section-title">Our Amazing & learned<br>event Speakrs</h2>-->
                        </div>
                    </div>
                     <?php 
                        
                        $readMembers = $crud->Read('members', "1 limit 4"); 

                        if ($readMembers) {
                            
                        foreach ($readMembers as $members) {
                        $name = $members['name'];
                        $designation = $members['designation'];
                        $image = $members['image'];
                    ?>

                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6  wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".2s">
                        <div class="td-team-item mb-25 bg-position p-relative" data-background="assets/img/team/bg.png">
                            <div class="td-team-content">
                                <p class="td-team-member-name mb-0" style="font-size:19px"><?php echo$name;?></p>
                                <!--<span class="td-team-member-position"><?php echo$name;?></span>-->
                            </div>
                            <div class="td-team-thumb text-center">
                                <img src="admin/<?php echo $image;?>" alt="">
                            </div>
                            
                        </div>
                    </div>
                     <?php }}?>
                    
                    
                </div>
            </div>
        </div>