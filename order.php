<?php
include "admin/class/at-class.php";
include "themepart/session-check.php";
$page_title = "My Orders";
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
                    
                          <div id="content" class="col-md-10 col-md-offset-1 col-sm-12 col-xs-12">
                       

                            <div class="table-responsive margin-top">
                                <table id="cart-table" class="table table-condensed">
                                   <thead>
                            <th>SrNo</th>
                            <th>Order No</th>
                            <th>Order Date</th>
                            <th>Order Status</th>
                            <th>Total</th>
                            <th>Payment Method</th>
                            <th>View</th>
                            <th>Action</th>
                            </thead>
                                    <tbody>
                                                        <?php
    
                      $queryordermaster = mysqli_query($conn,"select *from tbl_order_master where user_id='{$user_id}' order by order_id desc ")or die(mysqli_error($conn));                  
                      
                      $x=1;
                      $count= mysqli_num_rows($queryordermaster);
                      if($count >0){
                      while($row = mysqli_fetch_array($queryordermaster)){
                      
        ?>
                                     <tr>
                                      <td><?php echo $x++;?></td>
                                      <td><?php echo $row["order_no"];?></td>
                                      <td><?php echo date("d-m-Y", strtotime($row["order_date"]));?></td>
                                      <td><?php echo $row["order_status"];?></td>
                                      <td><i class="fa fa-rupee"></i> <?php echo $row["total"];?></td>
                                      <td><?php echo $row["payment_method"];?></td>
                                      <td><a href="order-detail.php?order_id=<?php echo $row["order_id"];?>"><i class="fa fa-eye"></i></a></td>
                                      <td>
                                          <?php 
                                          if("Pending" == $row["order_status"])
                                          {
                                          ?>
                                          
                                          <form method="post" action="order-delete.php">
                                              <input type="hidden" value="<?php echo $row["order_id"];?>" name="order_id">
                                              <button type="submit" name="delete" class="btn btn-danger btn-sm" ><i class="fa fa-trash"></i></button>
                                              
                                          </form>
                                          <?php }
                                          else{}?>
                                      </td>
                                    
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