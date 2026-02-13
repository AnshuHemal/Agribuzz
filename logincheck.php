<?php
include "admin/class/at-class.php";


if ($_POST) 
{
    $email = mysqli_real_escape_string($conn ,$_POST['email']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);
  
    
    
  
    
  $query = mysqli_query($conn, "select *from tbl_user_master where user_email='{$email}' and user_password='{$password}'") or die(mysqli_error($conn));

   $count = mysqli_num_rows($query);
   
   if($count>0)
   {
       $row = mysqli_fetch_array($query);        
       
                                      $email =$row['user_email'];
                                       $ad_name =$row['user_id'];
                                       $user_photo =$row['user_photo'];
                                       
                                       
                                       if($row['user_type_id']=="2")
                                       {
                                          $_SESSION["user_type_id"] = $row['user_type_id'];
                                       }
                                    $_SESSION["useremail"] = $email;
                                    
                                     $_SESSION["userid"] = $ad_name;
                                     
                                      $_SESSION["userphoto"] = $user_photo;

                                     
                                    
                                      
                                      
                                       echo "<script>alert('You have Successfully Logged In');window.location='cart.php';</script>";
                                      
   }
 else {

           
               echo "<script>alert('Username and Password Wrong');window.location='login.php';</script>";
          ?>
<?php

   }
                                    
}
else{
       header("location:index.php");
}

?>