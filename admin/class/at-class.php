<?php
session_start();
  $host = "localhost";
  $user = "root";
  $password = "";
  $database = "agribuzz_db";


date_default_timezone_set('Asia/Calcutta');

$conn = mysqli_connect($host, $user, $password, $database);


$project_title="Agribuzz";
$home_page = "dashboard.php";
$user_home_page = "index.php";

function redirect($url) {
    echo "<script>window.location='$url';</script>";
}

function today_datetime() {
    return date('Y-m-d H:i:s');
}
$user_type_id="";
?>

    