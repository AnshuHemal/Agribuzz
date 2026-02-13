<?php
include 'class/at-class.php';
include 'class/session-check.php';
$page_title = "Product";
$list_link = "product-list.php";
$add_link = "product-add.php";
$table = "tbl_product_master";
if (isset($_POST['submit'])) {
    $product_title = mysqli_real_escape_string($conn, $_POST['product_title']);

 
    $query_check = mysqli_query($conn, "select lower(product_title) from $table where product_title=lower('{$product_title}')") or die(mysqli_error($conn));

  $count = mysqli_num_rows($query_check);
  
  if($count>0)
  {
         echo "<script>alert('Product Name Already Exist');window.location='$add_link';</script>";
  }
else{
         $product_details = mysqli_real_escape_string($conn, $_POST['product_details']);
      $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
       $product_quantity = mysqli_real_escape_string($conn, $_POST['product_quantity']);
//        $sub_category_id = mysqli_real_escape_string($conn, $_POST['sub_category_id']);
       
       $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
       

     //folder insert productimage
   $cphoto = $_FILES['product_image_path']['name'];

   
    
    if($cphoto  == "")
    {
       $cimg = "noimage.png"; 
    }
    else{
            $path = 'images/product/';
   $time = time();
   $destination = $path.$time.basename($cphoto);
      move_uploaded_file($_FILES['product_image_path']['tmp_name'], $destination);
   
   
   //database insert img name
    $cimg = $time.basename($cphoto);
    }
    
    
    $queryins = mysqli_query($conn, "insert into $table(category_id,product_title,product_details,product_price,product_image_path,product_quantity,sub_category_id)values('{$category_id}','{$product_title}','{$product_details}','{$product_price}','{$cimg}','{$product_quantity}','0')") or die(mysqli_error($conn));

    if ($queryins) {
     
          echo "<script>alert('Your Record Added Successfully');window.location='$add_link';</script>";
    } else {
        
            echo "<script>alert('Your Record Not Insert');window.location='$add_link';</script>";
    }
}
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Add <?php echo $page_title;?> | <?php echo $project_title;?></title>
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
              <li class="breadcrumb-item active">Add <?php echo $page_title;?></li>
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
                <h3 class="card-title">Add <?php echo $page_title;?></h3>
              </div>
                <form role="form" id="product-add" method="post" action="#" enctype="multipart/form-data">
              <!-- /.card-header -->
              <div class="card-body">
              
                  <div class="row">
                    <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Product Title</label>
                        <input type="text" name="product_title" onkeyup ="Validatestring(this)" class="form-control" placeholder="Enter Product" required="">
                      </div>
                    </div>
                      
                      
                        <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Category</label>
                        <select  name="category_id"  class="form-control" required="">
                            <option value="">-Select-</option>
                            <?php $query_category = mysqli_query($conn,"select * from tbl_category")or die(mysqli_error($conn));
                            while($row= mysqli_fetch_array($query_category)){
                            ?>
                            <option value="<?php echo $row["category_id"];?>"><?php echo $row["category_name"];?></option>
                            <?php }?>
                        </select>
                      </div>
                    </div>
                      
<!--                       <div class="col-sm-3">
                       text input 
                      <div class="form-group">
                        <label>Subcategory</label>
                        <select  name="sub_category_id"  class="form-control" required="">
                            <option value="">-Select-</option>
                            <?php $query_subcategory = mysqli_query($conn,"select * from tbl_sub_category")or die(mysqli_error($conn));
                            while($row= mysqli_fetch_array($query_subcategory)){
                            ?>
                            <option value="<?php echo $row["sub_category_id"];?>"><?php echo $row["sub_category_name"];?></option>
                            <?php }?>
                        </select>
                      </div>
                    </div>-->
                      
                      <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Price</label>
                        <input type="number"  name="product_price"  class="form-control" placeholder="Enter Price" required="">
                      </div>
                    </div>
                      
                                            <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>QTY</label>
                        <input type="number"  name="product_quantity"  class="form-control" placeholder="Enter QTY" required="">
                      </div>
                    </div>
                      
                    
                      
                    
                  </div>
                   
                  
                  <div class="row">
                      
                              <div class="col-sm-6">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Product Details</label>
                        <textarea  name="product_details"  class="form-control" placeholder="Enter Product Details"></textarea>
                      </div>
                    </div>
                      
                        <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label> Image</label>
                        <input type="file" name="product_image_path"  class="form-control"  accept="image/*">
                      </div>
                    </div>
                  </div>
                  
                
                  
              
                    
              </div>
              <div class="card-footer">
                  <button type="submit" name="submit" class="btn btn-primary">Submit</button>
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
                $("#product-add").validate({
                    rules: {
                        product_title: {
                            required: true,
                            minlength:2

                        },
                        category_id: {
                            required: true
                       
                        },
                         product_price: {
                            required: true,
                            min:1
                       
                        },
                         product_quantity: {
                            required: true,
                            min:0
                       
                        }
                        
                        
                        
                     

                    },
                    messages: {
                        product_title: {
                            required: "Please Enter Product"

                        },
                          category_id: {
                            required: "Please Select Category"

                        },
                         product_price: {
                            required: "Please Enter Price"

                        },
                         product_quantity: {
                            required: "Please Enter QTY"

                        },
                        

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
