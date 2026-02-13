<?php
 include "admin/class/at-class.php";
//include 'mailclass/PHPMailerAutoload.php';
include'themepart/session-check.php';

if(isset($_POST["submit"]))
{
 

 $cus_id = mysqli_real_escape_string($conn, $_POST['cus_id']);
 $gardner_id = mysqli_real_escape_string($conn, $_POST['gardner_id']);
  
 
     $uid = rand(100000, 999999);
                     
                    $uniqid ="ENU-".$uid;

   $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
 $total = mysqli_real_escape_string($conn, $_POST['total']);
 $delivery_date = mysqli_real_escape_string($conn, $_POST['delivery_date']);
 $delivery_time = mysqli_real_escape_string($conn, $_POST['delivery_time']);
 $currentdate = date('Y-m-d');
 
   
$queryordermasterinsert  =mysqli_query($conn,"INSERT INTO `tbl_booking`( `gardner_id`, `user_id`, `total_amount`, `payment_method`,booking_date,delivery_date,delivery_time) VALUES ('{$gardner_id}','{$cus_id}','{$total}','{$payment_method}','{$currentdate}','{$delivery_date}','{$delivery_time}')")or die(mysqli_error($conn));
  

       $user_name1 = mysqli_real_escape_string($conn, $_POST['user_name']);
 $user_gender1 = mysqli_real_escape_string($conn, $_POST['user_gender']);
 $user_mobile1 = mysqli_real_escape_string($conn, $_POST['user_mobile']);
 $user_address1 = mysqli_real_escape_string($conn, $_POST['user_address']);
 $area_id1 = mysqli_real_escape_string($conn, $_POST['area_id']);
 
 
 
 $queryupdate = mysqli_query($conn,"UPDATE `tbl_user_master` SET `user_name`='{$user_name1}', `user_gender`='{$user_gender1}',`user_mobile`='{$user_mobile1}',`user_address`='{$user_address1}', `area_id`='{$area_id1}' WHERE `user_id`='{$cus_id}'")or die(mysqli_error($conn));
 
 
     //redirect("order.php?success=1&msg=Thanks For Shopping With us!");
       echo "<script>window.location='booking-list.php';alert('Thanks For Booking !');</script>";
}
   ?>