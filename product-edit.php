<?php
include "admin/class/at-class.php";
include 'themepart/session-check.php';
include 'themepart/check-seller.php';

$page_title = "Product Edit";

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

        //product image name
        $cphoto = $_FILES['product_image_path']['name'];
        $path = 'upload/';
        $time = time();
        $destination = $path.$time.basename($cphoto);
        
     
         //product image name
         $cimg = $time.basename($cphoto);
        
         
         //product img name
         $cust_photo  =$_POST["cust_photo"];
             
            if($cphoto=='')
         {
                $cimg =$cust_photo;
            } 
            else{
                     if($cust_photo!=='')
          {
           if(file_exists('upload/'.$cust_photo))
                   
                                           {
               if($cust_photo == "noimage.png")
               {
                   
               }else{
               
                                               unlink('upload/'.$cust_photo);
               }
                                           }
          }                               
                                      $cimg =$cimg;
          
            move_uploaded_file($_FILES['product_image_path']['tmp_name'], $destination);
            }

      $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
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
                  
                     
                     $queryupdate = mysqli_query($conn, "UPDATE `tbl_product_master` SET `category_id`='{$category_id}',`product_title`='{$product_title}',`product_details`='{$product_details}',`product_price`='{$product_price}',`product_image_path`='{$cimg}',`product_quantity`='{$product_quantity}',`start_time`='{$start_time}',`end_time`='{$end_time}',`start_date`='{$start_date}',`end_date`='{$end_date}',`user_id`='{$user_id}' WHERE `product_id`='{$product_id}'") or die(mysqli_error($conn));

    if ($queryupdate) {
  
   echo "<script>alert('Your Product Updated successfully');window.location='product-list.php';</script>";
    } else {
   echo "<script>alert('Not Updated Product');window.location='product-list.php';</script>";
    }
    // }
}
$editid = $_GET['eid'];

if (!isset($_GET['eid']) || empty($_GET['eid'])) {
    header("location:$list_link");
}

$query_list = mysqli_query($conn, "select * from tbl_product_master  where product_id='{$editid}'")or die(mysqli_error($conn));
$row_list = mysqli_fetch_array($query_list);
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
                    <input type="hidden" class="form-control" name="product_id"  value="<?php echo $row_list['product_id']; ?>"  required> 
                        <input type="text" class="form-control"  name="product_title" value="<?php echo $row_list['product_title']; ?>" id="product_title" required>
                    </div> 
                </div>
                
                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Product Price *</label> 
                    <div class="col-sm-4"> 
                        <input type="number" class="form-control"  name="product_price" value="<?php echo $row_list['product_price']; ?>" id="product_price" required>
                    </div> 
                </div>
                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Product QTY *</label> 
                    <div class="col-sm-4"> 
                        <input type="number" class="form-control"  name="product_quantity" value="<?php echo $row_list['product_quantity']; ?>" id="product_quantity" required>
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
                                if($row_category['category_id'] == $row_list['category_id'])
                                {
                                    $selected2  = "selected";
                                }
                                else{
                                    $selected2 ="";
                                }
                            
                            ?>
                            <option value="<?php echo $row_category["category_id"];?>" <?php echo $selected2;?>><?php echo $row_category["category_name"];?></option>
                            <?php } ?>

                        </select>
                    </div> 
                </div>

                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Start Date *</label> 
                    <div class="col-sm-4"> 
                        <input type="date" class="form-control"  name="start_date" id="start_date" value="<?php echo $row_list['start_date']; ?>" required>
                    </div> 
                </div>

                <div class="form-group"> 
                    <label class="col-sm-5 control-label">End Date *</label> 
                    <div class="col-sm-4"> 
                        <input type="date" class="form-control"  name="end_date" id="end_date" value="<?php echo $row_list['end_date']; ?>" required>
                    </div> 
                </div>

                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Start Time *</label> 
                    <div class="col-sm-4"> 
                        <input type="time" class="form-control"  name="start_time" id="start_time" value="<?php echo $row_list['start_time']; ?>" required>
                    </div> 
                </div>

                <div class="form-group"> 
                    <label class="col-sm-5 control-label">End Time *</label> 
                    <div class="col-sm-4"> 
                        <input type="time" class="form-control"  name="end_time" id="end_time" value="<?php echo $row_list['end_time']; ?>" required>
                    </div> 
                </div>
                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Product Details</label> 
                    <div class="col-sm-4"> 
                        <textarea name="product_details" class="form-control" id="product_details" cols="10" rows="3"><?php echo $row_list['product_details']; ?></textarea>
                    </div> 
                </div>
              
                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Product Image</label> 
                    <div class="col-sm-4"> 
                        <input type="file" class="form-control"  name="product_image_path" id="product_image_path" accept="image/*">
                        <input type="hidden" name="cust_photo" value="<?php echo $row_list['product_image_path'];?>">
                        <br>
                        <a href="upload/<?php echo $row_list['product_image_path'];?>" target="_blank"><img src="upload/<?php echo $row_list['product_image_path']; ?>" style="width: 100px;height: 100px;"></a>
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