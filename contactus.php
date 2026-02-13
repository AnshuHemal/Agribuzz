<?php
include "admin/class/at-class.php";

$page_title = "About Us";
?>
<!DOCTYPE html>

<html lang="en">


<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="keywords" content="">
   <?php include 'themepart/header-script.php'; ?>
    <title><?php echo $page_title;?> | <?php echo $project_title;?></title>

    

</head>
<body>  

    <?php include 'themepart/loader.php'; ?>

    <div id="wrapper">
        <?php include 'themepart/topbar.php'; ?>

    <?php include 'themepart/header.php'; ?>

             <div class="page-title grey">
            <div class="container">
                <div class="title-area text-center">
                    <h2><?php echo $page_title;?></h2>
                    <div class="bread">
                        <ol class="breadcrumb">
                            <li><a href="<?php echo $user_home_page;?>">Home</a></li>
                            <li class="active"><?php echo $page_title;?></li>
                        </ol>
                    </div><!-- end bread -->
                </div><!-- /.pull-right -->
            </div>
        </div><!-- end page-title -->
        
        
          <div id="wrapper">
            <section class="section white">
            <div class="container">
                <div class="general-title text-center">
                    <h4>Contact Details</h4>
                    <hr>
                </div><!-- end general title -->

                <div class="row">
                    <div class="col-md-6">
                        <div class="workinghours">
                            <ul>
                                <li>Phone <span>+91 1234567891</span></li>
                                <li>E-Mail <span>support@enursery.com</span></li>
                                <li>Website <span>www.enursery.com</span></li>
                                <li>Shop Address <span>Navrangpura, Ahmedabad</span></li>
                                <li>Shop Timings </li>
                                <li>Weekdays <span>8:00am - 7:00pm</span></li>
                                <li>Weekend <span>8:00am - 4:00pm</span></li>
                                
                            </ul>
                        </div>
                    </div>
                </div><!-- end row -->
            </div><!-- end container -->
        </section><!-- end section -->
            
              <?php
      include 'themepart/footer.php';
      ?>
          </div>
              <?php
      include 'themepart/footer-script.php';
      ?>


    <script src="js/jquery.prettyPhoto.js"></script>
    <script type="text/javascript">
        (function($) {
        "use strict";
        jQuery('a[data-gal]').each(function() {
        jQuery(this).attr('rel', jQuery(this).data('gal')); });     
        jQuery("a[data-rel^='prettyPhoto']").prettyPhoto({animationSpeed:'slow',theme:'light_square',slideshow:true,overlay_gallery: true,social_tools:false,deeplinking:false});
        })(jQuery);
    </script>

</body>


</html>