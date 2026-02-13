<?php
include "admin/class/at-class.php";
include "themepart/session-check.php";
$page_title = "My Booking";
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
                       
                              <?php 
                              
                      $query_book = mysqli_query($conn,"select *from tbl_booking where user_id='{$user_id}' order by booking_id desc ")or die(mysqli_error($conn));                  
                      
                      $x=1;
                      $count= mysqli_num_rows($query_book);
                      if($count >0){?>

                            <div class="table-responsive margin-top">
                                <table id="cart-table" class="table table-condensed">
                                      <thead>
                                        <tr>
                                            <th>Srno</th>
                                            <th>Image</th>
                                            <th>Name</th>
                                            
                                            <th>Service</th>
                                            <th>Booking Status</th>
                                            <th>Booking Date</th>
                                            <th>Booking Time</th>
                                           
                                           
                                            <th>Booking Total</th>
                                            <th>Action</th>
                                            

                                        </tr>
                                    </thead>
                                    <tbody>
                                                        <?php
    
                                                        $x=1;
                      while($row_book = mysqli_fetch_array($query_book)){
                         
                          
                               $query = mysqli_query($conn,"SELECT * FROM `tbl_gardner` where gardner_id='{$row_book["gardner_id"]}'")or die(mysqli_error($conn));
               
     $row=  mysqli_fetch_array($query);
                        $gardner_id =  $row["gardner_id"];
                         $gardner_name =  $row["gardner_name"];
                         $service_id =  $row["service_id"];
                          $image =  $row["image"];
                          
                               $query_service = mysqli_query($conn,"SELECT * FROM `tbl_services` where service_id='{$row["service_id"]}'")or die(mysqli_error($conn));
                                  
                                   $row_service = mysqli_fetch_array($query_service);
                                  $service_name= $row_service["service_name"];
                          
                          $query_cost = mysqli_query($conn,"SELECT * FROM `tbl_cost` where service_id='{$row["service_id"]}'")or die(mysqli_error($conn));
                                  
                                   $row_cost = mysqli_fetch_array($query_cost);
                                  $cost_amount= $row_cost["cost_amount"];
                      
        ?>
                                    <tr>
                                        <td><?php echo $x++;?></td>
                                            <th>
                                                <div class="media">
                                                    <div class="relative">
                                                        <a href="#" title="">
                                                            <img src="admin/images/gardner/<?php echo $image;?>" alt="">
                                                        </a>
                                                    </div>
                                                </div><!-- end media -->
                                            </th>
                                            <th>
                                               <?php echo $gardner_name;?>
                                            </th>
                                            <td> <?php echo $service_name;?></td>
                                            <td><?php echo $row_book["booking_status"];?></td>
                                            <td><?php echo date("d-m-Y",strtotime($row_book["delivery_date"]));?></td>
                                            <td><?php echo date("h:i A",strtotime($row_book["delivery_time"]));?></td>
                                         
                                            
                                            <td>
                                                
                                                <i class="fa fa-rupee"></i> <?php echo $cost_amount;?>
                                            </td>
                                            <td>   <?php 
                                          if("Pending" == $row_book["booking_status"])
                                          {
                                          ?>
                                          
                                          <form method="post" action="booking-delete.php">
                                              <input type="hidden" value="<?php echo $row_book["booking_id"];?>" name="booking_id">
                                              <button type="submit" name="delete" class="btn btn-danger btn-sm" ><i class="fa fa-trash"></i></button>
                                              
                                          </form>
                                          <?php }
                                          else{}?></td>
                                                          
                                        
                                          
                                        </tr>
    
    <?php
    
                      }
        ?>

				
                                  
                                    </tbody>
                                </table>
                            </div><!-- end table -->
                      <?php } else{ ?>
                            <h3><center>No Booking Found</center></h3>
                      <?php }?>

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