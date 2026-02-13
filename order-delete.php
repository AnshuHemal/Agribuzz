<?php
include "admin/class/at-class.php";


if (isset($_POST['delete'])) {

 
        $order_id = mysqli_real_escape_string($conn, $_POST['order_id']);
        
        
         $queryupdate = mysqli_query($conn, "update tbl_order_master set order_status='Cancelled' where order_id='{$order_id}'") or die(mysqli_error($conn));
        
            if ($queryupdate) {

      //  redirect("order.php?success=1&msg=Your Record Deleted Successfully");
        echo "<script>window.location='order.php';alert('Your Order Successfully Cancelled');</script>";
    }
    else{
                //redirect("?success=2&msg=Your Record Not Deleted");
                echo "<script>window.location='order.php';alert('Your Order Not Cancelled');</script>";
            }
        
}


?>