<?php
include "admin/class/at-class.php";
include 'themepart/session-check.php';
include 'themepart/check-seller.php';

$page_title = "Product Add";

if(isset($_POST["submit"]))
{
    
    //    $user_email = mysqli_real_escape_string($conn, $_POST['user_email']);
    //                  $query_email = mysqli_query($conn, "SELECT * FROM `tbl_user_master` WHERE user_email='{$user_email}'") or die(mysqli_error($conn));
    //                  $count_email = mysqli_num_rows($query_email);
    //                  if($count_email >0)
    //                  {
    //                      echo "<script>alert('Email Already Exist');window.location='register.php';</script>"; 
    //                  }
    // else{

        //folder insert image
      $cphoto = $_FILES['product_image_path']['name'];



      if ($cphoto  == "") {
        $cimg = "noimage.png";
      } else {
        $path = 'upload/';
        $time = time();
        $destination = $path . $time . basename($cphoto);
        move_uploaded_file($_FILES['product_image_path']['tmp_name'], $destination);


        //database insert img name
        $cimg = $time . basename($cphoto);
      }

      $product_title = mysqli_real_escape_string($conn, $_POST['product_title']);
        $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
         
                     $product_details = mysqli_real_escape_string($conn, $_POST['product_details']);
                     $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
                     $product_quantity = mysqli_real_escape_string($conn, $_POST['product_quantity']);
                     $start_time = mysqli_real_escape_string($conn, $_POST['start_time']);
                     $end_time = mysqli_real_escape_string($conn, $_POST['end_time']);
                     $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
                     $end_date = mysqli_real_escape_string($conn, $_POST['end_date']);
                     
                     $user_id =$_SESSION["userid"];
                  
                     
                     $queryins = mysqli_query($conn, "INSERT INTO `tbl_product_master`(`category_id`, `product_title`, `product_details`, `product_price`, `product_image_path`, `product_quantity`, `start_time`, `end_time`, `start_date`, `end_date`,`user_id`) VALUES ('{$category_id}', '{$product_title}', '{$product_details}', '{$product_price}', '{$cimg}', '{$product_quantity}', '{$start_time}', '{$end_time}', '{$start_date}', '{$end_date}','{$user_id}')") or die(mysqli_error($conn));

    if ($queryins) {
  
   echo "<script>alert('Your Product Added successfully');window.location='product-add.php';</script>";
    } else {
   echo "<script>alert('Not Your Registration');window.location='product-add.php';</script>";
    }
    // }
}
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
<!--                <div class="row">
                    <div id="content" class="col-md-12">
                    <div class="notfound text-center">
                        <h1>404 - Page Not Found</h1>

                        <blockquote>The page you are looking for no longer exists. Perhaps you can return back to the site's homepage and see if you can find what you are looking for. Or, you can try finding it with the information below.</blockquote>

                        <a href="index-2.html" class="btn btn-primary">Back to Home</a>
                    </div>
                    </div>
                </div>--> 
                <div class="row">
                   
                    <form action="#" id="regiter-form" method="post" class="form-horizontal" name="myform" enctype="multipart/form-data">
                 <div class="form-group"> 
                    <label class="col-sm-5 control-label">Product Name *</label> 
                    <div class="col-sm-4"> 
                        <input type="text" class="form-control"  name="product_title" id="product_title" required>
                    </div> 
                </div>
                
                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Product Price *</label> 
                    <div class="col-sm-4"> 
                        <input type="number" class="form-control"  name="product_price" id="product_price" required>
                    </div> 
                </div>
                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Product QTY *</label> 
                    <div class="col-sm-4"> 
                        <input type="number" class="form-control"  name="product_quantity" id="product_quantity" required>
                    </div> 
                </div>
                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Category *</label> 
                    <div class="col-sm-4"> 
                        <select class="form-control" name="category_id" id="category_id">
                            <option value="">Select</option>
                            <?php 
                            $query_category = mysqli_query($conn,"SELECT * FROM `tbl_category`");
                            while($row_category = mysqli_fetch_array($query_category))
                            {

                            
                            ?>
                            <option value="<?php echo $row_category["category_id"];?>"><?php echo $row_category["category_name"];?></option>
                            <?php } ?>

                        </select>
                    </div> 
                </div>

                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Start Date *</label> 
                    <div class="col-sm-4"> 
                        <input type="date" class="form-control"  name="start_date" id="start_date" required>
                    </div> 
                </div>

                <div class="form-group"> 
                    <label class="col-sm-5 control-label">End Date *</label> 
                    <div class="col-sm-4"> 
                        <input type="date" class="form-control"  name="end_date" id="end_date" required>
                    </div> 
                </div>

                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Start Time *</label> 
                    <div class="col-sm-4"> 
                        <input type="time" class="form-control"  name="start_time" id="start_time" required>
                    </div> 
                </div>

                <div class="form-group"> 
                    <label class="col-sm-5 control-label">End Time *</label> 
                    <div class="col-sm-4"> 
                        <input type="time" class="form-control"  name="end_time" id="end_time" required>
                    </div> 
                </div>
                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Product Details</label> 
                    <div class="col-sm-4"> 
                        <textarea name="product_details" class="form-control" id="product_details" cols="10" rows="3"></textarea>
                    </div> 
                </div>
              
                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Product Image</label> 
                    <div class="col-sm-4"> 
                        <input type="file" class="form-control"  name="product_image_path" id="product_image_path">
                    </div> 
                </div>
                <div class="form-group"> 
                    <label class="col-sm-5 control-label"></label> 
                    <div class="col-sm-4"> 
                        
                        <br>
                        <input type="submit" name="submit" class="btn btn-primary btn-lg" value="Submit">
                            
                       
                    </div>
                    <br>
                </div>
                        </form> 
        <br>
        <br>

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
       <script>
            //            var jq = $.noConflict();

            $(document).ready(function () {

                // validate signup form on keyup and submit
                $("#regiter-form").validate({
                    rules: {
                        
                        
                        category_id: {
                            required: true,
                        },
                        product_title: {
                            required: true,
                        },
                        product_price: {
                            required: true,
                        },
                        product_quantity: {
                            required: true,
                        },
                        start_time: {
                            required: true,
                        },
                        end_time: {
                            required: true,
                        },
                        start_date: {
                            required: true,
                        },
                        end_date: {
                            required: true,
                        },
               
                      
                        

                    },
                    messages: {
                        
                        category_id: {
                            required: "Please Select Category",
                          

                        },
                        product_title: {
                            required: "Please Enter Product Name",
                        },
                        product_price: {
                            required: "Please Enter Product Price",
                        },
                        product_quantity: {
                            required: "Please Enter Product QTY",
                        },
                        start_time: {
                            required: "Please Select Start Time",
                        },
                        end_time: {
                            required: "Please Select End Time",
                        },
                        start_date: {
                            required: "Please Select Start Date",
                        },
                        end_date: {
                            required: "Please Select End Date",
                        },
                        
                        

                    }
                });

            });

        </script>
</body>


</html>