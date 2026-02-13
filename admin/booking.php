<?php
include 'class/at-class.php';
include 'class/session-check.php';
$page_title = "Booking";
$list_link = "booking.php";
$add_link = "order-add.php";
$table = "tbl_booking";
$primary_key = "booking_id";
$edit_link = "booking-detail.php";

if (isset($_POST['update'])) {



    $did = mysqli_real_escape_string($conn, $_POST['booking_id']);
     $booking_status = mysqli_real_escape_string($conn, $_POST['booking_status']);




    $deleteq = mysqli_query($conn, "UPDATE `tbl_booking` SET `booking_status`='{$booking_status}' WHERE `booking_id`='{$did}'")or die(mysqli_error($conn));

    if ($deleteq) {

           echo "<script>alert('Your Booking Status Updated');window.location='$list_link';</script>";
       
    }
    else{ echo "<script>alert('Your Booking Status Not Update');window.location='$list_link';</script>";
            
            }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>List <?php echo $page_title; ?> | <?php echo $project_title; ?></title>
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
                                <h1><?php echo $page_title; ?></h1>
                            </div>
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="<?php echo $home_page; ?>">Home</a></li>
                                    <li class="breadcrumb-item active">List <?php echo $page_title; ?></li>
                                </ol>
                            </div>
                        </div>
                    </div><!-- /.container-fluid -->
                </section>

                <!-- Main content -->
                <section class="content">
                    <div class="row">
                        <div class="col-12">


                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">List <?php echo $page_title; ?></h3>
<!--                                    <a href="<?php echo $add_link;?>" class="btn btn-primary float-right">Add <?php echo $page_title;?></a>-->
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Srno</th>
<!--                                                <th>Order No</th>-->
                                                <th>Booking Date</th>
                                                    <th>Booking Time</th>
                                                <th>Garder Name </th>
                                                <th>User Name </th>
                                                  <th>Status</th>
                                                  <th>Payment Method</th>
                                                  <th>Total</th>

                                                <th>Action</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query_list = mysqli_query($conn, "select * from $table order by $primary_key desc") or die(mysqli_error($conn));


                                            $x = 1;
                                            while ($row = mysqli_fetch_array($query_list)) {

                                                   $booking_id = $row['booking_id'];
                                                   $booking_date = $row['delivery_date'];
                                                     $delivery_time = $row['delivery_time'];
                                                  
                                                           $total_amount = $row['total_amount'];
                                                           $payment_method = $row['payment_method'];
                                                   $booking_status = $row['booking_status'];
                                                   
                                                $user_id = $row['user_id'];
                                               $query_user = mysqli_query($conn,"select * from tbl_user_master where user_id='{$user_id}'")or die(mysqli_error($conn));
                            $row_user= mysqli_fetch_array($query_user);
                            
                                               
                                                $user_name = $row_user['user_name'];
                                                
                                                
                                                  $query_gardner = mysqli_query($conn,"select * from tbl_gardner where gardner_id='{$row['gardner_id']}'")or die(mysqli_error($conn));
                            $row_gardner= mysqli_fetch_array($query_gardner);
                            
                                               
                                                $gardner_name = $row_gardner['gardner_name'];
                                                ?>

                                                <tr>

                                                    <td><?php echo $x++; ?></td>
                                                     
                                                     <td><?php echo date("d-m-Y",strtotime($booking_date)); ?></td>
                                                       <td><?php echo date("h:i A",strtotime($delivery_time)); ?></td>
                                                   
                                                        <td><?php echo $gardner_name; ?></td>
                                                    <td><?php echo $user_name; ?></td>
                                                    <td>
                                                           <form method="post" action="#">
                                                                  
                                                                
                                                                   <div class="form-group row">
                                           
                                                                    
                                                                       
                                                                       <div class="col-sm-8">
                                                                           <input type="hidden" name="booking_id" value="<?php echo $booking_id;?>">
                                                                           <select class="form-control" name="booking_status">
                                              <option value="<?php echo $row['booking_status']; ?>"><?php echo $row['booking_status']; ?></option>
                                                                    <option value="Pending">Pending</option>
                                                                    <option value="Accepted">Accepted</option>
<!--                                                                    <option value="Delivered">Delivered</option>-->
                                                                      <option value="Completed">Completed</option>
                                                                      <option value="Cancelled">Cancelled</option>
                                                                </select>
                                            </div>
                                            <div class="col-sm-4">
                                              <button type="submit" name="update" class="btn btn-info btn-xs">Update</button>
                                            </div>
                                        </div>
                                                                
                                                                
                                                              
                                                                
                                                            </form>
                                                    </td>
                                                    <td><?php echo $payment_method; ?></td>
                                                     <td><i class="fas fa-rupee-sign"></i> <?php echo $total_amount; ?></td>
                                                     <td>
                                                         <a href="<?php echo $edit_link;?>?eid=<?php echo $booking_id; ?>" class="btn btn-info btn-xs"><i class="fa fa-eye"></i></a>
                                                    <button class="btn btn-danger btn-xs delete_record" type="button" name="submit" data-order-id="<?php echo $user_id; ?>" value="<?php echo $booking_id; ?>"><i class="fa fa-trash"></i></button>
                                                    </td>
                                    
                                                </tr>
                                            <?php } ?>

                                        </tbody>
                    
                                    </table>
                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </section>
                <!-- /.content -->
            </div>
            <!-- /.content-wrapper -->


            <?php include'themepart/footer.php'; ?>
            <!-- /.control-sidebar -->
        </div>
        <!-- ./wrapper -->

        <?php include'themepart/footer-script.php'; ?>
        <!-- page script -->
        <script>
            $(function () {
                $("#example1").DataTable();
        //    $('#example2').DataTable({
        //      "paging": true,
        //      "lengthChange": false,
        //      "searching": false,
        //      "ordering": true,
        //      "info": true,
        //      "autoWidth": false,
        //    });
            });



            $(document).on("click", '.delete_record', function () {

                var id = $(this).val();
                var action = 'delete';
                var tbl_name = '<?php echo $table; ?>';
                var field_name = '<?php echo $primary_key; ?>';
                if (confirm("Are you sure you want to Delete Record?"))
                {

                    $.ajax({
                        url: 'ajax/action.php',
        
                        method: "POST",
                        data: {id: id, action: action, tbl_name: tbl_name, field_name: field_name},
                        success: function ()
                        {
                            
                            
                            alert("Your Record Deleted successfully");

                            //    location.reload(true);
                        }
                    })

            
                    location.reload(true);

                } else
                {
        //                location.reload(true);
        //			return false;

                }


            });
        </script>
    </body>
</html>
