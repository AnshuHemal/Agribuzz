<?php
include "admin/class/at-class.php";


if (isset($_POST['id'])) {
    $id = $_POST['id'];
     $pid = $_POST['pid'];
     $qty = $_POST['quantity'];
     
     
     
//     
//     $queryproduct = mysqli_query($conn,"select * from tbl_product where product_id='{$pid}'")or die(mysqli_error($conn));
//
//$rowproduct=mysqli_fetch_array($queryproduct);
//
//$product_qty=$rowproduct["product_qty"];
//     
//
//
//  $remainqty = $product_qty - $qty;
//     if($qty<=$product_qty)
//        {
     
//    unset($_SESSION['productcart'][$id]);
//    unset($_SESSION['qtycart'][$id]);
    
      $_SESSION['productcart'][$id] = $pid;
     $_SESSION['qtycart'][$id] = $qty;
     
     header("location:cart.php");
//        }
//        
//         else{
//           
//             redirect("cart.php?success=2&msg=No stock available");
//        }
}



?>