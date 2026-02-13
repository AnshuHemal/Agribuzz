<?php
include 'class/at-class.php';
include 'class/session-check.php';
$page_title = "Shipping";
$list_link = "shipping-list.php";
$add_link = "shipping-add.php";
$table = "tbl_shipping";
$primary_key = "shipping_id";

$editid = $_GET['eid'];


if (isset($_POST['update'])) {

    $id = mysqli_real_escape_string($conn, $_POST['shipping_id']);
  $order_id = mysqli_real_escape_string($conn, $_POST['order_id']);
$shipping_name = mysqli_real_escape_string($conn, $_POST['shipping_name']);
$shipping_mobile = mysqli_real_escape_string($conn, $_POST['shipping_mobile']);
$shipping_address = mysqli_real_escape_string($conn, $_POST['shipping_address']);
$area_id = mysqli_real_escape_string($conn, $_POST['area_id']);
 
  
    $queryupdate = mysqli_query($conn, "update $table set order_id='{$order_id}',shipping_name='{$shipping_name}',shipping_mobile='{$shipping_mobile}',shipping_address='{$shipping_address}',area_id='{$area_id}' where $primary_key='{$id}'") or die(mysqli_error($conn));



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

$query_list = mysqli_query($conn, "select * from $table  where $primary_key='{$editid}'")or die(mysqli_error($conn));
$row_list = mysqli_fetch_array($query_list);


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
              <li class="breadcrumb-item"><a href="<?php echo $list_link;?>">List <?php echo $page_title;?></a></li>
              <li class="breadcrumb-item active">Edit <?php echo $page_title;?></li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          
          <!--/.col (left) -->
          <!-- right column -->
          <div class="col-md-12">
            <!-- general form elements disabled -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Edit <?php echo $page_title;?></h3>
              </div>
                <form role="form" id="shipping-edit" method="post" action="#">
              <!-- /.card-header -->
              <div class="card-body">
              
                  
                      <div class="row">
                             <input type="hidden" class="form-control" name="shipping_id"  value="<?php echo $row_list['shipping_id']; ?>"  required>
                    <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="shipping_name" onkeyup ="Validatestring(this)" value="<?php echo $row_list['shipping_name']; ?>" class="form-control" placeholder="Enter Name" required="">
                      </div>
                    </div>
                      
                       <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Mobile</label>
                        <input type="text" name="shipping_mobile" maxlength="10" value="<?php echo $row_list['shipping_mobile']; ?>" onkeyup ="Validate(this)" class="form-control" placeholder="Enter Mobile" required="">
                      </div>
                    </div>
                      
                       <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Address</label>
                        <textarea name="shipping_address"  class="form-control" placeholder="Enter Address" required=""><?php echo $row_list['shipping_address']; ?></textarea>
                      </div>
                    </div>
                      
                         <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Area</label>
                        <select name="area_id"  class="form-control"  required="">
                           
                            <?php $query_area = mysqli_query($conn,"select * from tbl_area")or die(mysqli_error($conn));
                            while($row= mysqli_fetch_array($query_area)){
                                
                                    if($row['area_id'] == $row_list['area_id'])
                                {
                                    $selected  = "selected";
                                }
                                else{
                                    $selected ="";
                                }
                            ?>
                            <option value="<?php echo $row["area_id"];?>" <?php echo $selected;?>><?php echo $row["area_name"];?></option>
                            <?php }?>
                        </select>
                      </div>
                    </div>
                      
                       <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Order Id</label>
                        <select name="order_id"  class="form-control"  required="">
                            <option value="<?php echo $row_list['order_id'];?>"><?php echo $row_list['order_id'];?></option>
                            <?php $query_order = mysqli_query($conn,"select * from tbl_order_master")or die(mysqli_error($conn));
                            while($row= mysqli_fetch_array($query_order)){
                            ?>
                            <option value="<?php echo $row["order_id"];?>"><?php echo $row["order_id"];?></option>
                            <?php }?>
                        </select>
                      </div>
                    </div>
                    
                  </div>
                  
       
                    
              </div>
              <div class="card-footer">
                  <button type="submit" name="update" class="btn btn-primary">Update</button>
                  <a href="<?php echo $list_link;?>" class="btn btn-info">View</a>
<!--                  <button type="submit" class="btn btn-default">Cancel</button>-->
                </div>
              <!-- /.card-body -->
                </form>
            </div>
            <!-- /.card -->
            <!-- general form elements disabled -->

            <!-- /.card -->
          </div>
          <!--/.col (right) -->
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
                $("#shipping-edit").validate({
                    rules: {
                        shipping_name: {
                            required: true,
                            minlength:2,

                        }, 
                        shipping_mobile: {
                            required: true,
                            minlength: 10,
                            maxlength: 10
                        },
                         shipping_address: {
                            required: true


                        },
                        order_id: {
                            required: true


                        },
                         area_id: {
                            required: true


                        }
                      

                    },
                    messages: {
                        shipping_name: {
                            required: "Please Enter Area"

                        },
                         shipping_mobile: {
                            required: "Please Enter Your Mobile no.",
                            minlength: "Enter Your 10 digit Mobile no. only",
                            maxlength: "Enter Your 10 digit Mobile no. only",
                        },
                        shipping_address: {
                            required: "Please Enter Address"

                        },
                        order_id: {
                            required: "Please Select Order Id"

                        },
                        area_id: {
                            required: "Please Select Area"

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
