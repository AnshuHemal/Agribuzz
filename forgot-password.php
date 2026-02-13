<?php
include "admin/class/at-class.php";
include 'admin/mailclass/PHPMailerAutoload.php';
$page_title = "Forgot Password";


            if(isset($_POST['submit']))
{
      $email = mysqli_real_escape_string($conn ,$_POST['email']);


           $query = mysqli_query($conn, "select *from tbl_user_master where user_email='{$email}'") or die(mysqli_error($conn));

   $count = mysqli_num_rows($query);
   
   if($count>0)
   {
                                    
$row = mysqli_fetch_array($query);        
       
                                      $customeremail =$row['user_email'];
                                      
                                      $customerpassword =$row['user_password'];
                         
                                           $email_send = $customeremail;
    $subject = "Forgot Password";
    $body = "Your Password is $customerpassword";

    $mail = new PHPMailer;
    $mail->isSMTP();                                // Set mailer to use SMTP
    $mail->SMTPAuth = true;                               // Enable SMTP authentication
    $mail->SMTPSecure = 'TLS';                            // Enable TLS encryption, `ssl` also accepted
    $mail->Host = 'smtp.gmail.com';
    $mail->Port = 587;                                    // TCP port to connect to
    $mail->Username = 'iosvsm@gmail.com';                 // SMTP username
    $mail->Password = 'vsM@18799';                           // SMTP password
    $mail->addreplyto('test@gmail.com', 'Enursery');
    $mail->setfrom('test@gmail.com', 'Enursery');

    $mail->addaddress($email_send, $subject);
    $mail->isHTML(true);                                  // Set email format to HTML
    $mail->Subject = $subject;
    $mail->msgHTML($body);
//         echo '<pre>';
// print_r($mail);
//                 exit;
    if (!$mail->send()) {
        //redirect("?success=2&msg=Your Mail Not Send");
             echo "<script>window.location='forgot-password.php';alert('Your Mail Not Send');</script>";
    } else {
        echo "<script>window.location='login.php';alert('Check Your Mail For Password');</script>";
        //redirect("?success=1&msg=Check Your Mail For Password");
    }
   }
   else{
       echo "<script>window.location='forgot-password.php';alert('Email Not Match With System');</script>";
         //redirect("?success=2&msg=Email Not Match With System");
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
                <form action="#" method="post" id="forgot-password" class="form-horizontal" name="myform" >
                    <div class="form-group"> 
                    <label class="col-sm-5 control-label">Email Address *</label> 
                    <div class="col-sm-4"> 
                        <input type="text" class="form-control"  name="email" class='required' required>
                    <br>
                        <br>

                        <input type="submit" class="btn btn-primary btn-lg" name="submit" value="Submit">
                    </div> 
                </div>
                    <br>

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
                $("#forgot-password").validate({
                    rules: {
                      
                         email: {
                            required: true,
                            // Specify that email should be validated
                            // by the built-in "email" rule
                            email: true
                        },


                     
                     




                    },
                    messages: {
                      
                        email: {
                            required: "Please Enter Email ",
                            email: "Invalid email address."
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