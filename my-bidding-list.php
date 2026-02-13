<?php
include "admin/class/at-class.php";
include "themepart/session-check.php";

$page_title = "My Bidding List";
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

        <section class="section white">
            <div class="container">
                <div class="row">
                    
                          <div id="content" class="col-md-12  col-sm-12 col-xs-12">
                       

                            <div class="table-responsive margin-top">
                                <table id="cart-table" class="table table-condensed">
                                   <thead>
                            <th>SrNo</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Bidding Price</th>
                            <th>Category</th>
                            <th>Bidding Date & Time</th>
                            <th>Seller</th>
                            <th>Image</th>
                            
                            </thead>
                                    <tbody>
                                                        <?php
    
                      $query_bidding = mysqli_query($conn,"SELECT * FROM `tbl_bidding` where user_id='{$user_id}' order by bidding_id desc ")or die(mysqli_error($conn));                  
                      
                      $x=1;
                      $count= mysqli_num_rows($query_bidding);
                      if($count >0){
                      while($row = mysqli_fetch_array($query_bidding)){

                        $query_product = mysqli_query($conn,"SELECT * FROM `tbl_product_master` where product_id='{$row["product_id"]}'");
                        $row_product=mysqli_fetch_array($query_product);

                        $query_category = mysqli_query($conn,"SELECT * FROM `tbl_category` where category_id='{$row_product["category_id"]}'");
                        $row_cat=mysqli_fetch_array($query_category);

                        $query_seller = mysqli_query($conn,"SELECT * FROM `tbl_user_master` where user_id='{$row["seller_id"]}'");
                        $row_seller=mysqli_fetch_array($query_seller);
                        
        ?>
                                     <tr>
                                      <td><?php echo $x++;?></td>
                                      <td><?php echo $row_product["product_title"];?></td>
                                      <td><?php echo $row_product["product_price"];?></td>
                                      <td><?php echo $row["bidding_price"];?></td>
                                      <td><?php echo $row_cat["category_name"];?></td>
                                      
                                      <td><?php echo date("d-m-Y H:i A", strtotime($row["bidding_date_time"]));?> </td>
                                      <td><?php echo $row_seller["user_name"];?></td>
                                      <td><img src="upload/<?php echo $row_product['product_image_path']; ?>" style="width: 50px;height: 50px;"></td>
                                      
                                      
                                    
                                </tr>
    <?php
    
                      }}
        ?>

				
                                  
                                    </tbody>
                                </table>
                            </div><!-- end table -->
                       

                        <hr class="invis">

                   
                        <!-- end checkout -->    
                    </div>
                    
                    
                       <!-- end content -->
                </div><!-- end row -->
            </div><!-- end container -->
        </section><!-- end section -->

      <?php
      include 'themepart/footer.php';
      ?>

      
    </div><!-- end wrapper -->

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