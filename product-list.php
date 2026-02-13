<?php
include "admin/class/at-class.php";
include "themepart/session-check.php";
include 'themepart/check-seller.php';
$page_title = "Product List";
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
                            <th>QTY</th>
                            <th>Category</th>
                            <th>Start & End Date</th>
                            <th>Start & End Time</th>
                            <th>Image</th>
                            <th>Action</th>
                            </thead>
                                    <tbody>
                                                        <?php
    
                      $query_product = mysqli_query($conn,"SELECT * FROM `tbl_product_master` where user_id='{$user_id}' order by product_id desc ")or die(mysqli_error($conn));                  
                      
                      $x=1;
                      $count= mysqli_num_rows($query_product);
                      if($count >0){
                      while($row = mysqli_fetch_array($query_product)){

                        $query_category = mysqli_query($conn,"SELECT * FROM `tbl_category` where category_id='{$row["category_id"]}'");
                        $row_cat=mysqli_fetch_array($query_category);
                        
        ?>
                                     <tr>
                                      <td><?php echo $x++;?></td>
                                      <td><?php echo $row["product_title"];?></td>
                                      <td><?php echo $row["product_price"];?></td>
                                      <td><?php echo $row["product_quantity"];?></td>
                                      <td><?php echo $row_cat["category_name"];?></td>
                                      <td><?php echo date("d-m-Y", strtotime($row["start_date"]));?> & <?php echo date("d-m-Y", strtotime($row["end_date"]));?></td>
                                      <td><?php echo date("h:i A", strtotime($row["start_time"]));?> & <?php echo date("h:i A", strtotime($row["end_time"]));?></td>
                                      <td><img src="upload/<?php echo $row['product_image_path']; ?>" style="width: 50px;height: 50px;"></td>
                                      
                                      <td><a href="product-edit.php?eid=<?php echo $row["product_id"]; ?>" class="btn btn-info btn-xs"><i class="fa fa-pencil"></i></a></td>
                                    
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