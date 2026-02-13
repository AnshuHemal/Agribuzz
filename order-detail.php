<?php
include "admin/class/at-class.php";
include "themepart/session-check.php";
$page_title = "Order Detail";
$order_id = $_GET['order_id'];

if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
 
   header("location:order.php");
}
$query_order_master = mysqli_query($conn,"select * from tbl_order_master where order_id='{$order_id}'")or die(mysqli_error($conn));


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
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            
                            </thead>
                                    <tbody>
                                          <?php
    
                      $queryorder_details = mysqli_query($conn,"select *from tbl_order_details where order_id='{$order_id}' order by order_id desc ")or die(mysqli_error($conn));                  
                      
                      $x=1;
                      
                      $subtotaltemp ="0";
                      $grandtotal="0";
                      while($row = mysqli_fetch_array($queryorder_details)){
                          
                           $product_id =  $row["product_id"];
                                $queryproduct = mysqli_query($conn,"SELECT * FROM `tbl_product_master` where product_id='{$product_id}'")or die(mysqli_error($conn));
               
     $product_details=  mysqli_fetch_array($queryproduct);
                        
                        $product_name =  $product_details["product_title"];
                      
                        $product_img =  $product_details["product_image_path"];
                      
        ?>
                                   <tr>
                                      <td><?php echo $x++;?></td>
                                  <td><img src="admin/images/product/<?php echo $product_img;?>" style="width:50px;height: 50px;" alt=" " class="img-responsive" /></td>
                                      <td><?php echo $product_name;?></td>
                                      <td><i class="fa fa-rupee"></i> <?php echo $row["product_price"];?></td>
                                      <td><?php echo $row["product_qty"];?></td>
                                      <td><i class="fa fa-rupee"></i> <?php echo $row["subtotal"];?></td>
                                </tr>
                                
    <?php
   $subtotaltemp =$row["product_qty"]*$row["product_price"];
       $grandtotal += $subtotaltemp;
   }
     $finalsum = $grandtotal;
   ?>
                                    <tr>
                                    <td colspan="4"></td><td>Subtotal</td><td><i class="fa fa-rupee"></i> <?php echo $finalsum;?></td>
                                </tr>
                                 <tr>
                                    <td colspan="4"></td><td>Shipping Charge</td><td><i class="fa fa-rupee"></i> 200</td>
                                </tr>
                                <tr>
                                    <td colspan="4"></td><td>Total</td><td><i class="fa fa-rupee"></i> <?php echo $finalsum+200;?></td>
                                </tr>
     

				
                                  
                                    </tbody>
                                </table>
                            </div><!-- end table -->
                       

                        <hr class="invis">

                   
                        <!-- end checkout -->    
                    </div>
                    
                    
                       <!-- end content -->
                </div><!-- end row -->
                
                 <div class="row">
                    
                     <div id="content" class="col-md-10 col-md-offset-1 col-sm-12 col-xs-12">
                         
                             <div class="table-responsive margin-top">
                                 <table id="cart-table" class="table table-condensed">
                                      <thead>
                            <th colspan="2">Shipping Details</th>
                            
                            
                            </thead>
                                      <tbody>
                               
                                
                                   <?php
    
                      $query_customer_details = mysqli_query($conn,"select *from tbl_user_master where user_id='{$user_id}'")or die(mysqli_error($conn));                  
                      
                      
                      $x=1;
                      
                      
                      $rowcustomer = mysqli_fetch_array($query_customer_details);
                      $query_area = mysqli_query($conn,"select *from tbl_area where area_id='{$rowcustomer["area_id"]}'")or die(mysqli_error($conn));                  
                      $row_area = mysqli_fetch_array($query_area);
                          
                           
        ?>
                                  <tr>
                                      <td>Customer Name</td><td><?php echo $rowcustomer["user_name"];?></td>
                                  </tr>
                                  <tr>
                                      <td>Email</td><td><?php echo $rowcustomer["user_gender"];?></td>
                                  </tr>
                                  <tr>
                                      <td>Mobile</td><td><?php echo $rowcustomer["user_mobile"];?></td>
                                  </tr>
                                  <tr>
                                      <td>Address</td><td><?php echo $rowcustomer["user_address"];?></td>
                                  </tr>
                                  <tr>
                                      <td>Area</td><td><?php echo $row_area["area_name"];?></td>
                                  </tr>
                              
                                
    
                                
                            </tbody>
                                 </table>
                             </div>
                         
                     </div>
                     
                 </div>
                
                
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