<?php
include "admin/class/at-class.php";


unset($_SESSION['userid']);
unset($_SESSION['useremail']);
if(isset($_SESSION["user_type_id"]))
{
    unset($_SESSION['user_type_id']);
}



//echo "<script>alert('You have Successfully Logout');
//                         window.location='product-listing.php';
//           </script>";

 echo "<script>alert('You have Successfully Logout');window.location='login.php';</script>";
 
?>

