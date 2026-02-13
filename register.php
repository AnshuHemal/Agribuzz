<?php
include "admin/class/at-class.php";
$page_title = "Register";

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
                     $user_type_id = mysqli_real_escape_string($conn, $_POST['user_type_id']);
                          
                  
                     
                     $queryins = mysqli_query($conn, "INSERT INTO `tbl_user_master`(`user_name`, `user_gender`, `user_email`, `user_mobile`, `user_password`, `user_address`, `area_id`, `user_photo`, `mobile_otp_number`,`user_type_id`) VALUES ('{$user_name}','','{$user_email}','{$user_mobile}','{$user_password}','','0','','0','{$user_type_id}')") or die(mysqli_error($conn));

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
                   
                    <form action="#" id="regiter-form" method="post" class="form-horizontal" name="myform" >
                 <div class="form-group"> 
                    <label class="col-sm-5 control-label">Full Name *</label> 
                    <div class="col-sm-4"> 
                        <input type="text" class="form-control"  name="user_name" onkeyup ="Validatestring(this)" class='required' required>
                    </div> 
                </div>
                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Email Address *</label> 
                    <div class="col-sm-4"> 
                        <input type="email" class="form-control"  name="user_email" class='required' required>
                    </div> 
                </div>
                <div class="form-group"> 
                    <label class="col-sm-5 control-label">User Type *</label> 
                    <div class="col-sm-4"> 
                        <select class="form-control" name="user_type_id" id="user_type_id">
                            <option value="">Select</option>
                            <?php 
                            $query_type = mysqli_query($conn,"SELECT * FROM `tbl_user_type`");
                            while($row = mysqli_fetch_array($query_type))
                            {

                            
                            ?>
                            <option value="<?php echo $row["user_type_id"];?>"><?php echo $row["user_type_name"];?></option>
                            <?php } ?>

                        </select>
                    </div> 
                </div>
                 <div class="form-group"> 
                    <label class="col-sm-5 control-label">Mobile Number *</label> 
                    <div class="col-sm-4"> 
                        <input type="text" class="form-control" maxlength="10" onkeyup ="Validate(this)"  name="user_mobile" class='required' required>
                    </div> 
                </div>
                 <div class="form-group"> 
                    <label class="col-sm-5 control-label">Password: *</label> 
                    <div class="col-sm-4"> 
                        <input type="password" class="form-control" id="user_password"  name="user_password" class='required' required>
                    </div> 
                </div>
                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Confirm Password: *</label> 
                    <div class="col-sm-4"> 
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password"  class='required' required>
                        <br>
                        <input type="submit" name="register" class="btn btn-primary btn-lg" value="Sign Up">
                            
                        <br>
                        <br>
                        <br><h4>
                        Already Registered?
                        <a class="" href="login.php">
                        <strong>Login.</strong> 
                        </a>
                        </span>
                        </h4>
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
                        
                        
                         user_name: {
                            required: true,
                            minlength:2
                        },
                        user_email: {
                            required: true,
                            email:true
                        },
                 user_mobile: {
                               required: true,
                            minlength: 10,
                            maxlength: 10
                        },
                        
                     user_password: {
                            required: true,
                             minlength: 6

                        },
                        confirm_password: {
                            required: true,
                            minlength: 5,
                            equalTo: "#user_password"
                        },
                        user_type_id: {
                            required: true,
                        
                        }
                        

                    },
                    messages: {
                        
                        user_type_id: {
                            required: "Please Select User Type",
                          

                        },
                         user_name: {
                            required: "Please Enter Full Name",
                          

                        },
                        
                         user_email: {
                               required: "Please Enter Email ",
                            email: "Invalid email address"
                          

                        },
                         user_mobile: {
                            required: "Please Enter Mobile Number",
                            minlength: "Please Enter 10 digit Mobile Number only",
                            maxlength: "Please Enter 10 digit Mobile Number only"

                        },
                        
                        user_password: {
                            required: "Please Enter New Password",
                           minlength: "Your password must be at least 6 characters long"

                        },
                        confirm_password: {
                            required: "Please Enter Confirm Password",
                            minlength: "Your password must be at least 6 characters long",
                            equalTo: "Please enter the same password as above"
                    }
                        

                    }
                });

            });

        </script>
</body>


</html>