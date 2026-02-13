<?php
include 'class/at-class.php';
include 'class/session-check.php';
$page_title = "Booking";
$list_link = "booking-list.php";
$add_link = "booking-add.php";
$table = "tbl_booking_master";
$primary_key = "booking_id";
$edit_link = "booking-edit.php";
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
                                    <a href="<?php echo $add_link;?>" class="btn btn-primary float-right">Add <?php echo $page_title;?></a>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Srno</th>
                                                <th>Booking Date</th>
                                                <th>Status</th>
                                                <th>Service</th>
                                                <th>User</th>
                                                <th>Service Charge</th>
                                                <th>Service Date Time</th>
                                                <th>Address</th>

                                                <th>Action</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query_list = mysqli_query($conn, "select * from $table order by $primary_key desc") or die(mysqli_error($conn));


                                            $x = 1;
                                            while ($row = mysqli_fetch_array($query_list)) {

                                                   $booking_id = $row['booking_id'];
                                                   $booking_date = $row['booking_date'];
                                                      $booking_status = $row['booking_status'];
                                                         $service_master_id = $row['service_master_id'];
                                                            $service_charge = $row['service_charge'];
                                                               $service_date_time = $row['service_date_time'];
                                                                   $service_address = $row['service_address'];
                                                   
                                                $user_id = $row['user_id'];
                                               $query_user = mysqli_query($conn,"select * from tbl_user_master where user_id='{$user_id}'")or die(mysqli_error($conn));
                            $row_user= mysqli_fetch_array($query_user);
                            
                                               
                                                $user_name = $row_user['user_name'];
                                                ?>

                                                <tr>

                                                    <td><?php echo $x++; ?></td>
                                                     <td><?php echo $booking_date; ?></td>
                                                       <td><?php echo $booking_status; ?></td>
                                                         <td><?php echo $service_master_id; ?></td>
                                                           <td><?php echo $user_name; ?></td>
                                                           <td><?php echo $service_charge; ?></td>
                                                             <td><?php echo $service_date_time; ?></td>
                                                                <td><?php echo $service_address; ?></td>
                                                  
                                                    <td>
<!--                                                        <a href="<?php echo $edit_link;?>?eid=<?php echo $booking_id; ?>" class="btn btn-warning"><i class="fa fa-pencil-alt"></i></a>-->
                                                    <button class="btn btn-danger delete_record" type="button" name="submit" data-order-id="<?php echo $user_id; ?>" value="<?php echo $booking_id; ?>"><i class="fa fa-trash"></i></button>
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
