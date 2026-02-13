<?php
include "admin/class/at-class.php";

$pid = $_POST['pid'];
$qty = $_POST['qty'];

//$queryproduct = mysqli_query($conn,"select * from tbl_product_master where product_id='{$pid}'")or die(mysqli_error($conn));
//
//$rowproduct=mysqli_fetch_array($queryproduct);
//
//$product_quantity=$rowproduct["product_quantity"];



//    $remainqty = $product_quantity - $qty;
//
//if($qty<=$product_quantity)
//        {

if(isset($_SESSION['productcart']))
{

     $currentNo = $_SESSION['counter']+1;

     $_SESSION['productcart'][$currentNo] = $pid;
     $_SESSION['qtycart'][$currentNo] = $qty;

     $_SESSION['counter'] = $currentNo;
}
else {
    //If User Visit First this Page then first array will be created
    //first index will be starts from 0
     
    $productcart = array();
    $qtycart = array();

    $_SESSION['productcart'][0] = $pid;
    $_SESSION['qtycart'][0] = $qty;
    $_SESSION['counter'] = 0;
}
//header("location:cart.php");

  echo "<script>alert('Your Product Added Cart');window.location='cart.php';</script>";

//        }
//        else{
//            
//           
////             redirect("product-detail.php?id=$pid&success=2&msg=No stock available");
////             redirect("products.php?success=2&msg=No stock available");
//             echo "<script>alert('No stock available');window.location='products.php';</script>";
//        }


?>