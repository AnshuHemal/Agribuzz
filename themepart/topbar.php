      <div class="topbar clearfix">
            <div class="container">
                <div class="row-fluid">
                    <div class="col-md-6 text-left">
<!--                        <div class="social">
                            <a href="#" data-tooltip="tooltip" data-placement="bottom" title="Facebook"><i class="fa fa-facebook"></i></a>              
                            <a href="#" data-tooltip="tooltip" data-placement="bottom" title="Twitter"><i class="fa fa-twitter"></i></a>
                            <a href="#" data-tooltip="tooltip" data-placement="bottom" title="Google Plus"><i class="fa fa-google-plus"></i></a>
                            <a href="#" data-tooltip="tooltip" data-placement="bottom" title="Linkedin"><i class="fa fa-linkedin"></i></a>
                            <a href="#" data-tooltip="tooltip" data-placement="bottom" title="Youtube"><i class="fa fa-youtube"></i></a>
                            <a href="#" data-tooltip="tooltip" data-placement="bottom" title="Pinterest"><i class="fa fa-pinterest"></i></a>
                        </div>-->
                        <!-- end social -->
                        <p>
                        <strong><i class="fa fa-phone"></i></strong> +90 81619-94960 &nbsp;&nbsp;
                            <strong><i class="fa fa-envelope"></i></strong> <a href="mailto:info@yoursite.com">agribuzz@info.com</a>
    </p>
                    </div><!-- end left -->
                    <div class="col-md-6 text-right">
                        <p>
                           
                            
                            
                                               <?php
                    if (isset($_SESSION["userid"])) {
                        ?>
                        <strong><i class="fa fa-user"></i></strong> <a href="mailto:info@yoursite.com"><?php echo $_SESSION["useremail"];?></a>
<!--                             <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">-->

                                 <a href="profile-change.php"><img src="admin/images/user/<?php echo $_SESSION["userphoto"];?>" height="40px" width="40px"></a>
<!--                    <ul class="dropdown-menu drp-mnu" style="margin-left: 500px;">
                        <li> <a href="login.php"><i class="fa fa-sign-out"></i> Login </a> </li>
                        <li > <a href="login.php"><i class="fa fa-sign-out"></i> Profile </a> </li>
                    </ul>-->
<!--                    <i class="fa fa-angle-down lnr"></i>-->
<!--                </a>-->
                    <?php }else{}?>
                        </p>
                    </div><!-- end left -->
                </div><!-- end row -->
            </div><!-- end container -->
        </div><!-- end topbar -->