<?php
include "admin/class/at-class.php";


if (isset($_POST['id'])) {
    $id = $_POST['id'];
    unset($_SESSION['productcart'][$id]);
    unset($_SESSION['qtycart'][$id]);
//    echo $_SESSION['productcart'][$id]."<br/>";
//    echo $_SESSION['qtycart'][$id];
}

header("location:cart.php");
?>