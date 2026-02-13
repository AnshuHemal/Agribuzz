<?php
include 'class/at-class.php';
include 'class/session-check.php';
$page_title = "Product";
$list_link = "product-list.php";
$add_link = "product-add.php";
$table = "tbl_product_master";
$primary_key = "product_id";

$editid = $_GET['eid'];


if (isset($_POST['update'])) {

    $id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $product_title = mysqli_real_escape_string($conn, $_POST['product_title']);
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
    
    $is_active = mysqli_real_escape_string($conn, $_POST['is_active']);

    
     $query_check = mysqli_query($conn, "select lower(product_title) from $table where product_title=lower('{$product_title}') and NOT $primary_key = '{$id}'") or die(mysqli_error($conn));

  $count = mysqli_num_rows($query_check);
  
  if($count>0)
  {
         echo "<script>alert('Product Name Already Exist');window.location='$list_link';</script>";
  }
    else{
          $product_details = mysqli_real_escape_string($conn, $_POST['product_details']);
      $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
       $product_quantity = mysqli_real_escape_string($conn, $_POST['product_quantity']);
             //product image name
      $cphoto = $_FILES['product_image_path']['name'];
   $path = 'images/product/';
   $time = time();
   $destination = $path.$time.basename($cphoto);
   

    //product image name
    $cimg = $time.basename($cphoto);
   
    
    //product img name
    $cust_photo  =$_POST["cust_photo"];
        
       if($cphoto=='')
    {
           $cimg =$cust_photo;
       } 
       else{
                if($cust_photo!=='')
     {
      if(file_exists('images/product/'.$cust_photo))
              
                                      {
          if($cust_photo == "noimage.png")
          {
              
          }else{
          
                                          unlink('images/product/'.$cust_photo);
          }
                                      }
     }                               
                                 $cimg =$cimg;
     
       move_uploaded_file($_FILES['product_image_path']['tmp_name'], $destination);
       }
        
    
    
    $queryupdate = mysqli_query($conn, "update $table set product_title='{$product_title}',product_details='{$product_details}',product_quantity='{$product_quantity}',product_price='{$product_price}',category_id='{$category_id}',is_active='{$is_active}',product_image_path='{$cimg}' where $primary_key='{$id}'") or die(mysqli_error($conn));



    if ($queryupdate) {
echo "<script>alert('Your Record Updated Successfully');window.location='$list_link';</script>";
       
    }
    else{
        echo "<script>alert('Your Record Not Update');window.location='$list_link';</script>";
              
            }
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
                <form role="form" id="product-edit" method="post" action="#" enctype="multipart/form-data">
              <!-- /.card-header -->
              <div class="card-body">
              
                  <div class="row">
                    <div class="col-sm-3">
                      <!-- text input -->
                          <input type="hidden" class="form-control" name="product_id"  value="<?php echo $row_list['product_id']; ?>"  required>
                      <div class="form-group">
                        <label>Product Title</label>
                        <input type="text" name="product_title" onkeyup ="Validatestring(this)" value="<?php echo $row_list['product_title']; ?>" class="form-control" placeholder="Enter Category" required="">
                      </div>
                    </div>
                      
                        <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" id="category_id" class="form-control" required="">
                           <?php $query_category = mysqli_query($conn,"select * from tbl_category")or die(mysqli_error($conn));
                        
                            while($row_cat= mysqli_fetch_array($query_category)){
                                if($row_cat['category_id'] == $row_list['category_id'])
                                {
                                    $selected2  = "selected";
                                }
                                else{
                                    $selected2 ="";
                                }
                            ?>
							   <option value="<?php echo $row_cat["category_id"];?>" <?php echo $selected2;?>><?php echo $row_cat["category_name"];?></option>
							  <?php }?>
                          
                        </select>
                      </div>
                    </div>

                         <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Price</label>
                        <input type="number"  name="product_price" value="<?php echo $row_list['product_price']; ?>"  class="form-control" placeholder="Enter Price" required="">
                      </div>
                    </div>
                      
                                            <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>QTY</label>
                        <input type="number"  name="product_quantity"  class="form-control" value="<?php echo $row_list['product_quantity']; ?>"  placeholder="Enter QTY" required="">
                      </div>
                    </div>
                   
                    
                  </div>
                   
                  <div class="row">
                         <div class="col-sm-6">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Product Details</label>
                        <textarea  name="product_details"  class="form-control" placeholder="Enter Product Details"><?php echo $row_list['product_details']; ?></textarea>
                      </div>
                    </div>
                      
                          <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Image</label>
                        <input type="file" name="product_image_path"  class="form-control"  accept="image/*">
          
          
                        <input type="hidden" name="cust_photo" value="<?php echo $row_list['product_image_path'];?>">
                      </div>
                    </div>
                        <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        
             <a href="images/product/<?php echo $row_list['product_image_path'];?>" target="_blank"><img src="images/product/<?php echo $row_list['product_image_path']; ?>" style="width: 100px;height: 100px;"></a>
                   
                      </div>
                    </div>
                      
                      
                       <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Product Display Or Not</label>
                        <select  name="is_active"  class="form-control" required="">
                            
                           <?php
                           if($row_list['is_active'] == '1')
                           {
                               $data = "Active";
                           }
                           else{
                                $data = "Deactive";
                           }
                           ?>
                            
                            <option value="<?php echo $row_list['is_active'];?>"><?php echo $data;?></option>                            
                            <option value="1">Active</option>
                            <option value="0">Deactive</option>
                            
                       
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
                $("#product-edit").validate({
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
