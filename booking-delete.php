<?php
include "admin/class/at-class.php";


if (isset($_POST['delete'])) {

 
        $booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);

        
         $queryupdate = mysqli_query($conn, "update tbl_booking set booking_status='Cancelled' where booking_id='{$booking_id}'") or die(mysqli_error($conn));
        
            if ($queryupdate) {

      //  redirect("order.php?success=1&msg=Your Record Deleted Successfully");
        echo "<script>window.location='booking-list.php';alert('Your Booking Successfully Cancelled');</script>";
    }
    else{
                //redirect("?success=2&msg=Your Record Not Deleted");
                echo "<script>window.location='booking-list.php';alert('Your Booking Not Cancelled');</script>";
            }
        
}


?>