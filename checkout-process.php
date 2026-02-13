<?php
 include "admin/class/at-class.php";
//include 'mailclass/PHPMailerAutoload.php';
include'themepart/session-check.php';


 

 $cus_id = mysqli_real_escape_string($conn, $_POST['cus_id']);
  
 

   $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
 $total = mysqli_real_escape_string($conn, $_POST['total']);
 
 $currentdate = date('Y-m-d');
 
 
  // $uniqid = uniqid(FUEL);
                    
                 
                     $uid = rand(100000, 999999);
                     
                    $uniqid ="ENU-".$uid;
   
 
  
$queryordermasterinsert  =mysqli_query($conn,"INSERT INTO `tbl_order_master`(`order_date`, `order_no`, `user_id`, `total`, `order_date_update`, `payment_method`) VALUES ('{$currentdate}','{$uniqid}','{$cus_id}','{$total}','{$currentdate}','{$payment_method}')")or die(mysqli_error($conn));
  

    
    if($queryordermasterinsert){
        
        
          $order_id = mysqli_insert_id($conn);
      
      
//    notification start    
//        $userdetails = get_single("SELECT * FROM `tbl_users` where user_id='{$userid}'");
//       $user_fullname =$userdetails["user_fullname"];
//        $notify_title = "New Product Order By $user_fullname";
//          $notify_details = "Product Order No $uniqid";
//        
//        
//          $datanotificatoin = array(
//        "order_id" => $order_id,
//      "order_no"=>$uniqid,
//        "user_id" => $userid,
//        "notify_title" => $notify_title,
//        "notify_details" => $notify_details,
//        "activity_date" => $currentdate
//       
//    );
//    $insnotification = insertdata($datanotificatoin, "tbl_notification");
        //notification end
        
        $user_name1 = mysqli_real_escape_string($conn, $_POST['user_name']);
 $user_gender1 = mysqli_real_escape_string($conn, $_POST['user_gender']);
 $user_mobile1 = mysqli_real_escape_string($conn, $_POST['user_mobile']);
 $user_address1 = mysqli_real_escape_string($conn, $_POST['user_address']);
 $area_id1 = mysqli_real_escape_string($conn, $_POST['area_id']);
// $customer_city = mysqli_real_escape_string($conn, $_POST['customer_city']);
// 
// $pincode = mysqli_real_escape_string($conn, $_POST['pincode']);

 $datetime = today_datetime();
//
 $queryupdate = mysqli_query($conn,"UPDATE `tbl_user_master` SET `user_name`='{$user_name1}', `user_gender`='{$user_gender1}',`user_mobile`='{$user_mobile1}',`user_address`='{$user_address1}', `area_id`='{$area_id1}' WHERE `user_id`='{$cus_id}'")or die(mysqli_error($conn));
 
 
 
        
          foreach ($_SESSION['productcart'] as $key => $value)
  {      
    
              
                $queryproduct = mysqli_query($conn,"SELECT * FROM `tbl_product_master` where product_id='{$value}'")or die(mysqli_error($conn));
          
        
                      $product_details=  mysqli_fetch_array($queryproduct);
                        $product_id =  $product_details["product_id"];
                        $product_name =  $product_details["product_title"];
                        $product_price =  $product_details["product_price"];
                        $product_img =  $product_details["product_image_path"];
$product_qty=$product_details["product_quantity"];
     

  

                 
    $qty = $_SESSION['qtycart'][$key];

//    $remainqty = $product_qty - $qty;
//    
//    $queryproductupdate = mysqli_query($conn,"UPDATE `tbl_product` SET `product_qty`='{$remainqty}' WHERE `product_id`='{$product_id}'")or die(mysqli_error($conn));
    
    $subtotaltemp = $product_price * $qty;


    $queryorderdetails = mysqli_query($conn,"INSERT INTO `tbl_order_details`(`order_id`, `product_id`, `product_price`, `product_qty`, `subtotal`) VALUES ('{$order_id}','{$product_id}','{$product_price}','{$qty}','{$subtotaltemp}')")or die(mysqli_error($conn));
    
    
 }
 
 //mail functionality start
 
 
// $userq = get_single("SELECT * FROM `tbl_users` where user_id='{$userid}' and is_delete='0' and is_active='1'");
//    
//   
//   $orderq = get_single("SELECT * FROM `tbl_order_master` where order_id='{$order_id}' and is_delete='0' and is_active='1'");
//   
//   
//    $admin_id = "1";
//   
//    $admin_details = get_single("SELECT * FROM `tbl_admin` where admin_id='{$admin_id}'");
   
// $admin_email=  $admin_details["admin_email"];
//    $email_send = $userq["user_email"];
//   
//    $subject = "Fuel Fillers Order Product";
//    $body = "<table width='50%' border='1' align='center' cellpadding='5' cellspacing='0' style='font-family:arial,helvetica,sans-serif;text-align:center'>
//                    <tbody>
//                        <tr>
//                            <td colspan='2' style='padding:5px;background-color:#0b54b1;color:#ffffff;font-size:25px;border:1px solid #0b54b1;text-align:center'>
//                                  Order Details
//                            </td>
//                        </tr>
//                        <tr>
//                            <td valign='top' style='text-align:center;border:1px solid #0b54b1;white-space:nowrap'> Customer Name</td>
//                            <td valign='top' style='border:1px solid #0b54b1;white-space:nowrap'>".$userq["user_fullname"]. "</td>
//                       
//                        <tr>
//                         <tr>
//                            <td valign='top' style='text-align:center;border:1px solid #0b54b1;white-space:nowrap'>  Order No</td>
//                            <td valign='top' style='border:1px solid #0b54b1;white-space:nowrap'>".$orderq["order_no"]."</td>
//                        </tr>
//                        
//<tr>
//                            <td valign='top' style='text-align:center;border:1px solid #0b54b1;white-space:nowrap'> Order Date</td>
//                            <td valign='top' style='border:1px solid #0b54b1;white-space:nowrap'>".$orderq["order_date"]. "</td>
//                       
//                        <tr>
//                            <td valign='top' style='text-align:center;border:1px solid #0b54b1;white-space:nowrap'> Payment Method</td>
//                            <td valign='top' style='border:1px solid #0b54b1;white-space:nowrap'>".$orderq["payment_method"]. "</td>
//                        </tr>
//                           
//                        <tr>
//                            <td valign='top' style='text-align:center;border:1px solid #0b54b1;white-space:nowrap'>  Order Status</td>
//                            <td valign='top' style='border:1px solid #0b54b1;white-space:nowrap'>" .$orderq["order_status"]. "</td>
//                        </tr>
//                        <tr>
//                            <td valign='top' style='text-align:center;border:1px solid #0b54b1;white-space:nowrap'> Total</td>
//                            <td valign='top' style='border:1px solid #0b54b1;white-space:nowrap'>Rs.".$orderq["total"]. "</td>
//                        </tr>
//                       
//                        
//                        
//                        
//
//                    </tbody>
//                </table>";
//
//    $mail = new PHPMailer;
//    $mail->isSMTP();                                // Set mailer to use SMTP
//    $mail->SMTPAuth = true;                               // Enable SMTP authentication
//    $mail->SMTPSecure = 'TLS';                            // Enable TLS encryption, `ssl` also accepted
//    $mail->Host = 'smtp.gmail.com';
//    $mail->Port = 587;                                    // TCP port to connect to
//    $mail->Username = 'iosvsm@gmail.com';                 // SMTP username
//    $mail->Password = 'vsM@18799';                           // SMTP password
//    $mail->addreplyto('dev10@akashtechnolabs.com', 'Fuel Fillers');
//    $mail->setfrom('dev10@akashtechnolabs.com', 'Fuel Fillers');
//
//    $mail->addaddress($email_send, $subject);
//     $mail->addaddress($admin_email, $subject);
//    $mail->isHTML(true);                                  // Set email format to HTML
//    $mail->Subject = $subject;
//    $mail->msgHTML($body);
//
//    if (!$mail->send()) {
//        
//         redirect("order.php?success=2&msg=Mail Not Send");
//    } else {
//    
//    }
 
 
 
 //mail functionality end
 
 
 
        
        unset($_SESSION['productcart']);
   unset($_SESSION['counter']);
   unset($_SESSION['qtycart']);
        
        
       //redirect("order.php?success=1&msg=Thanks For Shopping With us!");
       echo "<script>window.location='order.php';alert('Thanks For Shopping With us!');</script>";
    }
    else{
    //redirect("order.php?success=2&msg=Not Order Product");
     echo "<script>window.location='order.php';alert('Not Order Product');</script>";
    }
 
 
 
 
 
  
 ?>
