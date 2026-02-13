<?php
include "admin/class/at-class.php";
$page_title = "Login";

if(isset($_POST["register"]))
{
    
       $user_email = mysqli_real_escape_string($conn, $_POST['user_email']);
                     $query_email = mysqli_query($conn, "SELECT * FROM `tbl_user_master` WHERE user_email='{$user_email}'") or die(mysqli_error($conn));
                     $count_email = mysqli_num_rows($query_email);
                     if($count_email >0)
                     {
                         echo "<script>alert('Email Already Exist');window.location='register.php';</script>"; 
                     }
    else{
      $user_name = mysqli_real_escape_string($conn, $_POST['user_name']);
        
                $user_mobile = mysqli_real_escape_string($conn, $_POST['user_mobile']);
         
                     $user_password = mysqli_real_escape_string($conn, $_POST['user_password']);
                          
                  
                     
                     $queryins = mysqli_query($conn, "INSERT INTO `tbl_user_master`(`user_name`, `user_gender`, `user_email`, `user_mobile`, `user_password`, `user_address`, `area_id`, `user_photo`, `mobile_otp_number`) VALUES ('{$user_name}','','{$user_email}','{$user_mobile}','{$user_password}','','0','','0')") or die(mysqli_error($conn));

    if ($queryins) {
  
   echo "<script>alert('Your Registration successfully');window.location='register.php';</script>";
    } else {
   echo "<script>alert('Not Your Registration');window.location='register.php';</script>";
    }
    }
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
                   
                    <form action="logincheck.php" method="post" class="form-horizontal" id="login-form" name="myform" >

                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Email Address *</label> 
                    <div class="col-sm-4"> 
                        <input type="email" class="form-control"  name="email" class='required' required>
                    </div> 
                </div>
                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Password *</label> 
                    <div class="col-sm-4"> 
                        <input type="password" class="form-control" name="password"  class='required' required>
                        <br>
                        <br>
                        <a href="forgot-password.php">Forgot Password?</a>
                        <br>
                        <br>

                        <input type="submit" class="btn btn-primary btn-lg" value="Sign In">
                        <br>
                        <br>
                        <br>
                    </div>
                    <br>
                </div>
        
    </form> 
       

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
            //             var jq = $.noConflict();

            $(document).ready(function () {

                // validate signup form on keyup and submit
                $("#login-form").validate({
                    rules: {
                      
                         email: {
                            required: true,
                            // Specify that email should be validated
                            // by the built-in "email" rule
                            email: true
                        },



                       
                            password: {
                            required: true
                            

                        }
                     
                     




                    },
                    messages: {
                      
                        email: {
                            required: "Please Enter Email ",
                            email: "Invalid email address."
                        },
                      password: {
                            required: "Please Enter Password"
                          

                        }
                       
//                        mobile: {
//                            required: "Please Enter Your Mobile no.",
//                            minlength: "Enter Your 10 digit Mobile no. only",
//                            maxlength: "Enter Your 10 digit Mobile no. only",
//                        }

                        
                     


                    }
                });

            });

        </script>
</body>


</html>