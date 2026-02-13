<?php
include "admin/class/at-class.php";
include "themepart/session-check.php";
$page_title = "Change Password";

if(isset($_POST['submit']))
{
     $userid = $user_id;

$query_user = mysqli_query($conn, "select * from tbl_user_master where user_id='{$userid}'")or die(mysqli_error($conn));



$row = mysqli_fetch_array($query_user);


$user_password=$row["user_password"];
    
    
      $opass = mysqli_real_escape_string($conn ,$_POST['opass']);
  $npass = mysqli_real_escape_string($conn ,$_POST['npass']);
  $cpass = mysqli_real_escape_string($conn ,$_POST['cpass']);
  
  
  
  if ($user_password == $opass) {
        if ($npass == $cpass) {

            if ($npass == $user_password) {
                //redirect("?success=2&msg=You have used old password as a new password please choose another.");
                   echo "<script>window.location='change-password.php';alert('You have used old password as a new password please choose another.');</script>";
            } else {
                
                
                $query = mysqli_query($conn, "update tbl_user_master set user_password ='{$npass}' where user_id='{$userid}'") or die(mysqli_error($conn));
                
                 if ($query) {
        //redirect("?success=1&msg=Your Password Changed Successfully");
           echo "<script>window.location='change-password.php';alert('Your Password Changed Successfully');</script>";
                 }
                
                
            }
        } else {
            
             //redirect("?success=2&msg=Confirm Password Not Match");
                echo "<script>window.location='change-password.php';alert('Old Password Not Matched');</script>";
        }
    } else {
       
         //redirect("?success=2&msg=Old Password Not Matched");
            echo "<script>window.location='change-password.php';alert('Old Password Not Matched');</script>";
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
                   
                    <form action="#" id="change-password" method="post" class="form-horizontal" name="myform" >
                 <div class="form-group"> 
                    <label class="col-sm-5 control-label">Old Password *</label> 
                    <div class="col-sm-4"> 
                        <input type="password" class="form-control"  name="opass" class='required' required>
                    </div> 
                </div>
                <div class="form-group"> 
                    <label class="col-sm-5 control-label">New Password *</label> 
                    <div class="col-sm-4"> 
                        <input type="password" class="form-control" id="npass"  name="npass" class='required' required>
                    </div> 
                </div>
             
             
                <div class="form-group"> 
                    <label class="col-sm-5 control-label">Confirm Password: *</label> 
                    <div class="col-sm-4"> 
                        <input type="password" class="form-control" id="cpass" name="cpass"  class='required' required>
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
            //             var jq = $.noConflict();

            $(document).ready(function () {

                // validate signup form on keyup and submit
                $("#change-password").validate({
                    rules: {
                        opass: {
                            required: true,
                           

                        },
                  

                            npass: {
                            required: true,
                             minlength: 6

                        },
                        cpass: {
                            required: true,
                            minlength: 5,
                            equalTo: "#npass"
                        }
                     




                    },
                    messages: {
                        opass: {
                            required: "Please Enter Old Password",

                        },
                      
                      npass: {
                            required: "Please Enter Password",
                           minlength: "Your password must be at least 6 characters long"

                        },
                        cpass: {
                            required: "Please Enter Confirm Password",
                            minlength: "Your password must be at least 6 characters long",
                            equalTo: "Please enter the same password as above"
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