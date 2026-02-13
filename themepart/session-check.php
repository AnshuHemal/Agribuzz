<?php

 if(isset($_SESSION["userid"]))
{

   $userid = $_SESSION["userid"];
     
   
      $select_user_query = mysqli_query($conn, "select * from tbl_user_master where user_id='{$userid}'") or die(mysqli_error($conn));
$user_login_details = mysqli_fetch_array($select_user_query);
   
                    $user_id  =    $user_login_details["user_id"];
                    $user_name  =    $user_login_details["user_name"];
                      $user_gender  =    $user_login_details["user_gender"];
                        $user_email  =    $user_login_details["user_email"];
                          $user_mobile  =    $user_login_details["user_mobile"];
                          $user_address  =    $user_login_details["user_address"];
                          $area_id  =    $user_login_details["area_id"];
                          $user_photo  =    $user_login_details["user_photo"];
                          $user_type_id  =    $user_login_details["user_type_id"];
                          
                    
                   
                  
     
}
else{
    header("location:index.php");
}
?>
