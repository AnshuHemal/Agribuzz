<?php
include 'class/at-class.php';
include 'class/session-check.php';
$page_title = "Order Detail";
$list_link = "orders.php";
$add_link = "order-detail-add.php";
$table = "tbl_order_details";
$primary_key = "order_id";

$editid = $_GET['eid'];


if (isset($_POST['update'])) {

    $id = mysqli_real_escape_string($conn, $_POST['order_details_id']);
    $order_id = mysqli_real_escape_string($conn, $_POST['order_id']);
     $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
     $product_qty = mysqli_real_escape_string($conn, $_POST['product_qty']);
    $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
    

    $queryupdate = mysqli_query($conn, "update $table set order_id='{$order_id}',product_id='{$product_id}',product_qty='{$product_qty}',product_price='{$product_price}' where $primary_key='{$id}'") or die(mysqli_error($conn));



    if ($queryupdate) {
echo "<script>alert('Your Record Updated Successfully');window.location='$list_link';</script>";
       
    }
    else{
        echo "<script>alert('Your Record Not Update');window.location='$list_link';</script>";
              
            }
  
}


if (!isset($_GET['eid']) || empty($_GET['eid'])) {
    header("location:$list_link");
}

//$query_list = mysqli_query($conn, "select * from $table  where $primary_key='{$editid}'")or die(mysqli_error($conn));
//$selectrow = mysqli_fetch_array($query_list);

$selectq = mysqli_query($conn, "select * from tbl_order_master  where order_id='{$editid}'")or die(mysqli_error($conn));
$selectrow = mysqli_fetch_array($selectq);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Edit <?php echo $page_title;?> | <?php echo $project_title;?></title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

   <?php
include 'themepart/header-script.php';
?>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <!-- Navbar -->
  <?php
include 'themepart/top-header.php';
?>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
   <?php
include 'themepart/sidebar.php';
?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1><?php echo $page_title;?></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo $home_page;?>">Home</a></li>
              <li class="breadcrumb-item"><a href="<?php echo $list_link;?>">List Orders</a></li>
              <li class="breadcrumb-item active"> <?php echo $page_title;?></li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        
               <div class="row">
                             <div class="col-md-12">
                                                        <div class="card">
                          <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                            <th colspan="2">Orders Status</th>
                            
                            
                            </thead>
                            <tbody>
                               
                    
                                  <tr>
                                      <td>Order No</td><td><?php echo $selectrow["order_no"];?></td>
                                  </tr>
                                  <tr>
                                      <td>Order Date</td><td><?php echo date("d-m-Y", strtotime($selectrow["order_date"]));?></td>
                                  </tr>
                                  <tr>
                                      <td>Total</td><td><i class="fas fa-rupee-sign"></i> <?php echo $selectrow["total"]+200;?></td>
                                  </tr>
                                  <tr>
                                      <td>Payment Method</td><td><?php echo $selectrow["payment_method"];?></td>
                                  </tr>
                                
                                
    
                                
                            </tbody>
                         
                        </table>    
                          </div></div>
                                                            
                    </div>
                    </div>
          
             <div class="row">
                        <div class="col-md-12">
                                                        <div class="card">

                                <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr><th colspan="6">User Order Details</th></tr>
                                <tr>
                            <th>SrNo</th>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                               
                                
                                   <?php
    
                      $queryorder_details = mysqli_query($conn,"select *from tbl_order_details where order_id='{$editid}' order by order_id desc ")or die(mysqli_error($conn));                  
                      
                      $x=1;
                      
                      $grandtotal = array();
                      while($row = mysqli_fetch_array($queryorder_details)){
                          
                           $product_id =  $row["product_id"];
                                $queryproduct = mysqli_query($conn,"SELECT * FROM `tbl_product_master` where product_id='{$product_id}'")or die(mysqli_error($conn));
               
     $product_details=  mysqli_fetch_array($queryproduct);
                        
                        $product_name =  $product_details["product_title"];
                      
                        $product_img =  $product_details["product_image_path"];
                      
        ?>
                                  <tr>
                                      <td><?php echo $x++;?></td>
                                  <td><img src="images/product/<?php echo $product_img;?>" style="width:50px;height: 50px;" alt=" " class="img-responsive" /></td>
                                      <td><?php echo $product_name;?></td>
                                      <td><?php echo $row["product_price"];?></td>
                                      <td><?php echo $row["product_qty"];?></td>
                                      <td><i class="fas fa-rupee-sign"></i> <?php echo $row["subtotal"];?></td>
                                </tr>
                                
    <?php
   $subtotaltemp =$row["product_qty"]*$row["product_price"];
       $grandtotal[] = $subtotaltemp;
   }
     $finalsum = array_sum($grandtotal);
   ?>
                                    <tr>
                                    <td colspan="4"></td><td>Subtotal</td><td><i class="fas fa-rupee-sign"></i> <?php echo $finalsum;?></td>
                                </tr>
                                 <tr>
                                    <td colspan="4"></td><td>Shipping Charge</td><td><i class="fas fa-rupee-sign"></i> 200</td>
                                </tr>
                                <tr>
                                    <td colspan="4"></td><td>Total</td><td><i class="fas fa-rupee-sign"></i> <?php echo $finalsum+200;?></td>
                                </tr>
     
                                
                                
                            </tbody>
                         
                        </table> 
                                </div>
                                </div>
                    </div>
                    </div>
          
            <div class="row">
                             <div class="col-md-12">
                                                        <div class="card">
                          <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                            <th colspan="2">User Shipping Details</th>
                            
                            
                            </thead>
                            <tbody>
                               
                                
                                   <?php
    
                      $query_customer_details = mysqli_query($conn,"select *from tbl_user_master where user_id='{$selectrow["user_id"]}'")or die(mysqli_error($conn));                  
                      
                      
                      
                      $x=1;
                      
                      
                      $rowcustomer = mysqli_fetch_array($query_customer_details);
                      
                                            $query_area = mysqli_query($conn,"select *from tbl_area where area_id='{$rowcustomer["area_id"]}'")or die(mysqli_error($conn));                  
                                            $row_area = mysqli_fetch_array($query_area);
                           
        ?>
                                  <tr>
                                      <td>User Name</td><td><?php echo $rowcustomer["user_name"];?></td>
                                  </tr>
                                  <tr>
                                      <td>Email</td><td><?php echo $rowcustomer["user_email"];?></td>
                                  </tr>
                                  <tr>
                                      <td>Mobile</td><td><?php echo $rowcustomer["user_mobile"];?></td>
                                  </tr>
                                   <tr>
                                      <td>Gender</td><td><?php echo $rowcustomer["user_gender"];?></td>
                                  </tr>
                                  <tr>
                                      <td>Address</td><td><?php echo $rowcustomer["user_address"];?></td>
                                  </tr>
                                  <tr>
                                      <td>Area</td><td><?php echo $row_area["area_name"];?></td>
                                  </tr>
                                 
                                
                                
    
                                
                            </tbody>
                         
                        </table>    
                          </div></div>
                                                            
                    </div>
                    </div>
          
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<?php include'themepart/footer.php';?>


</div>
<!-- ./wrapper -->


<?php include'themepart/footer-script.php';?>
     <script>
              $(document).ready(function () {

                // validate signup form on keyup and submit
                $("#area-edit").validate({
                    rules: {
                        product_price: {
                            required: true,
                            minlength:2,

                        },
                        product_id: {
                            required: true


                        }
                      

                    },
                    messages: {
                        product_price: {
                            required: "Please Enter Area"

                        },
                        product_id: {
                            required: "Please Select City"

                        }
                        

                    }
                });

            });
            </script>
<!--<script type="text/javascript">
$(document).ready(function () {
  bsCustomFileInput.init();
});
</script>-->
</body>
</html>
