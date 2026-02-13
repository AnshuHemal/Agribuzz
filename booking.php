<?php
include "admin/class/at-class.php";
include "themepart/session-check.php";
$page_title = "Book Gardner";

if (!isset($_GET['gid']) || empty($_GET['gid'])) {
    header("location:services.php");
}
$gid = $_GET['gid'];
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

    <title><?php echo $page_title;?> | <?php echo $project_title;?></title>

 <?php include 'themepart/header-script.php'; ?>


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
                                        <tr>
                                            
                                            <th>Image</th>
                                            <th>Name</th>
                                            
                                            <th>Service</th>
                                           
                                            <th>Total</th>
                                            

                                        </tr>
                                    </thead>
                                    <tbody>
                                                 <?php

        $query = mysqli_query($conn,"SELECT * FROM `tbl_gardner` where gardner_id='{$gid}'")or die(mysqli_error($conn));
               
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
                                         
                                            
                                            <td>
                                                
                                                <i class="fa fa-rupee"></i> <?php echo $cost_amount;?>
                                            </td>
                                                          
                                        
                                          
                                        </tr>
    

				
                                  
                                    </tbody>
                                </table>
                            </div><!-- end table -->
                            <form method="post" id="checkout-form" action="booking-process.php" class="shopform">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="widget-title">
                                    <h4>Billing Details</h4>
                                    </div>
                                    <div class="row">
                                      
                                        <input type="hidden" name="gardner_id" value="<?php echo $gardner_id;?>">
                                        <input type="hidden" name="cus_id" value="<?php echo $user_id;?>">

                                       <input type="hidden" name="total" value="<?php echo $cost_amount;?>">
                                                          <input type="hidden" name="cus_id" value="<?php echo $user_id;?>">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <label>Full Name *</label>
                                            <input type="text" name="user_name" id="user_name" value="<?php echo $user_name;?>" onkeyup ="Validatestring(this)" class="form-control" placeholder="Enter Full Name">
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <label>Mobile *</label>
                                            <input type="text" maxlength="10" onkeyup ="Validate(this)" value="<?php echo $user_mobile;?>" name="user_mobile" id="user_mobile" class="form-control" placeholder="Enter Mobile">
                                        </div>
                                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <label>Gender *</label>
                                            <select  name="user_gender" id="user_gender" class="form-control" placeholder="Company Name">
                                                <?php 
                                                if($user_gender =="")
                                                {
                                                    ?>
                                                <option value="">-Select-</option>
                                                <?php
                                                }
                                                else{
                                                    ?>
                                                <option value="<?php echo $user_gender;?>"><?php echo $user_gender;?></option>
                                                <?php
                                                }
                                                ?>
                                                
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                            </select>
                                              
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <label>Address *</label>
                                            <textarea name="user_address" id="user_address" class="form-control" placeholder="Enter Address"><?php echo $user_address;?></textarea>
                                            
                                        </div>
                                        
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <label>Area *</label>
                                            <select name="area_id" id="area_id" class="form-control" placeholder="Company Name">
                                           
                                                <?php 
                                                $query_area = mysqli_query($conn,"SELECT * FROM `tbl_area`")or die(mysqli_error($conn));
                                                
                                              while($row_area = mysqli_fetch_array($query_area)) 
                                              {
                                                  
                                                  if($row_area["area_id"] == $area_id)
                                                  {
                                                      $select = "selected";
                                                  }
                                                  else{
                                                      $select ="";
                                                  }
                                                ?>
                                                <option value="<?php echo $row_area["area_id"];?>" <?php echo $select;?>><?php echo $row_area["area_name"];?></option>
                                              <?php }?>
                                              
                                            </select>
                                              
                                        </div>
                                                             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <label>Booking Date *</label>
                                            <input type="date" name="delivery_date" id="delivery_date"  class="form-control">
                                        </div>
                                                             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <label>Booking Time *</label>
                                            <input type="time" name="delivery_time" id="delivery_time" class="form-control">
                                        </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <label>Payment Method *</label>
                                            <select  name="payment_method" id="name2" class="form-control" placeholder="Company Name" required="">
                                                <option value="">-Select-</option>
                                                <option value="Cash On Delivery">Cash On Delivery</option>
                                                <option value="Online">Online</option>
                                            </select>
                                              
                                        </div>
                                        
                                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                               <br><br>
                                           <button type="submit" name="submit" class="btn btn-primary">Checkout</button>
                                           </div>
<!--                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <label>Town / City *</label>
                                            <input type="text" name="name" id="name5" class="form-control" placeholder="Town / City">
                                        </div>-->
<!--                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                            <label>County *</label>
                                            <input type="text" name="name" id="name6" class="form-control" placeholder="County">
                                        </div>-->
<!--                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                            <label>Zip Code *</label>
                                            <input type="text" name="name" id="name7" class="form-control" placeholder="Zip Code">
                                        </div>-->
                                        
                            
                                    </div><!-- end row -->
                                </div><!-- end col -->
<!--                                <div class="col-md-6">
                                    <div class="widget-title">
                                    <h4>Shipping to another address</h4>
                                    </div>
                                    <label>Other Notes</label>
                                    <textarea rows="6" class="form-control" placeholder="Add extra notes..."></textarea>
                                </div>-->
                                <!-- end col -->
                            </div><!-- end row -->
                        </form>

                        <hr class="invis">

                     


                    </div><!-- end content -->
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
 <script>
            //            var jq = $.noConflict();

            $(document).ready(function () {

                // validate signup form on keyup and submit
                $("#checkout-form").validate({
                    rules: {
                        
                        
                         user_name: {
                            required: true,
                            minlength:2
                        },
//                        customer_email: {
//                            required: true,
//                            email:true
//                        },
                 user_mobile: {
                               required: true,
                            minlength: 10,
                            maxlength: 10
                        },
                         user_address: {
                            required: true
                          
                        },
                           area_id: {
                            required: true
                          
                        },
                         user_gender: {
                            required: true
                          
                        },
                           delivery_date: {
                            required: true
                          
                        },
                           delivery_time: {
                            required: true
                          
                        },
//                          pincode: {
//                            required: true,
//                              minlength: 6,
//                            maxlength: 6
//                          
//                        },
                          payment_method: {
                            required: true
                          
                        },
                        
                    
                        
                        

                    },
                    messages: {
                        
                        
                         user_name: {
                            required: "Please Enter Name",
                          

                        },
                        
//                         customer_email: {
//                               required: "Please Enter Email ",
//                            email: "Invalid email address"
//                          
//
//                        },
                         user_mobile: {
                            required: "Please Enter Mobile Number",
                            minlength: "Please Enter 10 digit Mobile Number only",
                            maxlength: "Please Enter 10 digit Mobile Number only"

                        },
                            user_address: {
                            required: "Please Enter Address"
                        },
                        
                area_id: {
                            required: "Please Enter Area"
                        },
                        user_gender: {
                            required: "Please Enter Gender"
                        },
//                         pincode: {
//                            required: "Please Enter Pincode",
//                            minlength: "Please Enter Valid Pincode",
//                            maxlength: "Please Enter Valid Pincode"
//                        },
  delivery_date: {
                            required: "Please Select Delivery Date"
                        },
                          delivery_time: {
                            required: "Please Select Delivery Time"
                        },
                          payment_method: {
                            required: "Please Select Payment Method"
                        }
                       
                        

                    }
                });

            });

        </script>
</body>


</html>