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
           <section class="section darkbg fullscreen paralbackground parallax" style="background-image:url('upload/parallax_01.jpg');" data-img-width="1688" data-img-height="1125" data-diff="100"">
                <div class="overlay lightoverlay"></div>
                <div class="container about-us">
                    <div class="general-title text-center">
                        <h4>WELCOME TO THE AGRI-BUZZ</h4>
                        <p class="lead">Listed below reasons to choose us!</p>
                        <hr>
                        <p><font size="4px">As farmer is the phenomenal post of this nation and needs deliverance. 
                            Considering it his duty Late Mr.Shambu Dayal Jain has been working for the deliverance of farmer throughout India since 1950 and later by Late Mr. Omprakash Jain and further passed to his son Mr. Mool chand Jain who engaged himself Penelope's web considering it his father last wish . Who was the convenor of all India traders department 1990 & his son Mr. Vikas jain and Mahesh jain are currently operating under the name " OSHO MARKETING HOUSE " & " JAIN TRADERS " 
                            in Narela Mandi towards better environment for farmer.


                            <br>
                            <br><strong>Vision</strong>

                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;To make spaces around us green & healthy place to live.
                            <br>
                            <br>
                            <strong>Mission</strong>
                            
                            
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;To develop an easy-to-use, affordable & quality driven platform that fulfills all gardening related needs across India.</font></p>
                    </div><!-- end general title -->

                    <hr class="invis">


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