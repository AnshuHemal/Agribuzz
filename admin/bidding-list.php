<?php
include 'class/at-class.php';
include 'class/session-check.php';
$page_title = "Bidding";
$list_link = "bidding-list.php";
$add_link = "order-add.php";
$table = "tbl_bidding";
$primary_key = "bidding_id";
$edit_link = "orders-detail.php";

if (isset($_POST['update'])) {



    $did = mysqli_real_escape_string($conn, $_POST['bidding_id']);
     $order_status = mysqli_real_escape_string($conn, $_POST['order_status']);




    $deleteq = mysqli_query($conn, "UPDATE `tbl_order_master` SET `order_status`='{$order_status}' WHERE `bidding_id`='{$did}'")or die(mysqli_error($conn));

    if ($deleteq) {

           echo "<script>alert('Your Order Status Updated');window.location='$list_link';</script>";
       
    }
    else{ echo "<script>alert('Your Order Status Not Update');window.location='$list_link';</script>";
            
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
                                                <th>Product Name</th>
                                                <th>Product Price</th>
                                                <th>Seller</th>
                                                <th>Action</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query_list = mysqli_query($conn, "select * from $table group by product_id order by $primary_key desc") or die(mysqli_error($conn));


                                            $x = 1;
                                            while ($row = mysqli_fetch_array($query_list)) {

                                                   $bidding_id = $row['bidding_id'];

                                                   $product_id = $row['product_id'];
                                               
                                                   
                                                   $query_product = mysqli_query($conn,"select * from tbl_product_master where product_id='{$product_id}'")or die(mysqli_error($conn));
                                                   $row_product= mysqli_fetch_array($query_product);
                                                   $product_price = $row_product['product_price'];
                                                $seller_id = $row['seller_id'];
                                               $query_seller = mysqli_query($conn,"select * from tbl_user_master where user_id='{$seller_id}'")or die(mysqli_error($conn));
                                                $row_seller= mysqli_fetch_array($query_seller);
                            
                                               
                                                $seller_name = $row_seller['user_name'];
                                                ?>

                                                <tr>

                                                    <td><?php echo $x++; ?></td>
                                                      <td><?php echo $row_product["product_title"]; ?></td>
                                                     
                                                      
                                                      <td><?php echo $product_price; ?></td>
                                                    <td><?php echo $seller_name; ?></td>
                                                
                                                    <td><a href="bidding-detail.php?id=<?php echo $bidding_id; ?>" class="btn btn-info btn-xs"><i class="fa fa-eye"></i></a>
                                                    <!-- <button class="btn btn-danger delete_record" type="button" name="submit" data-order-id="<?php echo $user_id; ?>" value="<?php echo $bidding_id; ?>"><i class="fa fa-trash"></i></button> -->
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
