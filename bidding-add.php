<?php
include "admin/class/at-class.php";
include 'themepart/session-check.php';



$page_title = "Bidding Add";

if(isset($_POST["submit"]))
{
    

      $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
      $seller_id = mysqli_real_escape_string($conn, $_POST['seller_id']);
      $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
      $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
      $bidding_price = mysqli_real_escape_string($conn, $_POST['bidding_price']);
      $bidding_date_time = mysqli_real_escape_string($conn, $_POST['bidding_date_time']);
      $bidding_msg = mysqli_real_escape_string($conn, $_POST['bidding_msg']);

                  
                     
                     $queryins = mysqli_query($conn, "INSERT INTO `tbl_bidding`(`user_id`, `seller_id`, `product_id`, `product_price`, `bidding_price`, `bidding_date_time`, `bidding_msg`) VALUES ('{$user_id}', '{$seller_id}', '{$product_id}', '{$product_price}', '{$bidding_price}', '{$bidding_date_time}', '{$bidding_msg}')") or die(mysqli_error($conn));

    if ($queryins) {
  
   echo "<script>alert('Your Product Bidding Added successfully');window.location='my-bidding-list.php';</script>";
    } else {
   echo "<script>alert('Not Your Bidding add');window.location='my-bidding-list.php';</script>";
    }

}
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("location:products.php");
}
$editid=$_GET['id'];
$query_product = mysqli_query($conn, "select * from tbl_product_master  where product_id='{$editid}'")or die(mysqli_error($conn));
$row_product = mysqli_fetch_array($query_product);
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
                        <input type="hidden" name="product_id" value="<?php echo $row_product["product_id"];?>">
                        <input type="hidden" name="user_id" value="<?php echo $userid;?>">
                        <input type="hidden" name="seller_id" value="<?php echo $row_product["user_id"];?>">
                        <input type="hidden" name="bidding_date_time" value="<?php echo date("Y-m-d H:i:s");?>">
                        <input type="text" class="form-control"  name="product_title" value="<?php echo $row_product["product_title"];?>" id="product_title" required readonly>
                    </div> 
                </div>

                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Product Price *</label> 
                    <div class="col-sm-4"> 
                        <input type="text" class="form-control"  name="product_price" value="<?php echo $row_product["product_price"];?>" id="product_price" required readonly>
                    </div> 
                </div>
                 <div class="form-group"> 
                    <label class="col-sm-5 control-label">Bidding Price *</label> 
                    <div class="col-sm-4"> 
                        <input type="number" class="form-control"  name="bidding_price" id="bidding_price" required>
                    </div> 
                </div>
            

             
                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Message</label> 
                    <div class="col-sm-4"> 
                        <textarea name="bidding_msg" class="form-control" id="bidding_msg" cols="10" rows="3"></textarea>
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
                        
                        
                        bidding_price: {
                            required: true,
                        },
                     
               
                      
                        

                    },
                    messages: {
                        
                        bidding_price: {
                            required: "Please Enter Bidding Price",
                          

                        },
                    
                        
                        

                    }
                });

            });

        </script>
</body>


</html>