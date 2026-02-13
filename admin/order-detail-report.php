<?php
include 'class/at-class.php';

if(isset($_POST["submit"]))
{
     $user_id = $_POST['user_id'];
     
  //     $queryordermaster = mysqli_query($conn, "select * from tbl_order_master where is_delete='0' and is_active='1' and user_id='{$user_id}' order by order_id desc ")or die(mysqli_error($conn));
   
//          $rowordermaster = mysqli_fetch_array($queryordermaster);
//        $order_id = $rowordermaster["order_id"];
       
        $queryordermaster = mysqli_query($conn,"select * from tbl_order_details inner join tbl_order_master on tbl_order_master.order_id=tbl_order_details.order_id where  tbl_order_master.user_id='{$user_id}'")or die(mysqli_error($conn));
        
        
    $count =  mysqli_num_rows($queryordermaster);
}
else{
    $queryordermaster = mysqli_query($conn, "select * from tbl_order_master where is_delete='0' and is_active='1' order by order_id desc ")or die(mysqli_error($conn));
    
    $count = '0';
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Order-Detail-Report</title>
<!--    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">-->
<!--  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>-->
<!--  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>-->
    <link rel="stylesheet" href="tools/datatable/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="tools/datatable/css/buttons.dataTables.min.css">
   <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
   <style>
    .my{
        text-align: center;
    }
</style>
</head>
<body style="background:#f7f7ff;">
        <div id="page-wrapper"> 
                <div class="main-page">
                   
                                <div class="forms">
                                    <!-- <h2 class="title1">Forms</h2> -->
                                    <div class="form-grids row widget-shadow" data-example-id="basic-forms"> 
                                        <div class="form-title">
                                            <h4>Order Detail Report</h4>
                                        </div>
                                        <div class="form-body">
                                            
                                        <form method="post" action="#" enctype="multipart/form-data"> 
                                            
                                        
                                            
                                     
                
                                        <div class="form-group"> 
                                                <label for="exampleInputEmail1">User</label> 
                                                  <select name="user_id" class="form-control" required>
                                                      
                                                <?php if(isset($_POST["user_id"]))
                                                {
                                                    
                                                    
                                                  $cus_id= $_POST["user_id"];
                                                  
                                                
                                               
                                                    $querycsutomer1 = mysqli_query($conn, "select * from tbl_user_master  where user_id='{$cus_id}'")or die(mysqli_error($conn));
                                                                                                             
                                                    $rowcustomer1 = mysqli_fetch_array($querycsutomer1);
                                               
                                                    ?>
                                                      
                                                      
                                                      <option value="<?php echo $rowcustomer1["user_id"];?>"><?php echo $rowcustomer1["user_name"];?></option>
                                                      
                                                      <?php  }else{?>  
                                                      
                                               <option value="">-Select-</option>
                                                      <?php }?>
                                           <?php 
                                           
                                           $querycsutomer = mysqli_query($conn, "select * from tbl_user_master  order by user_id desc ")or die(mysqli_error($conn));
                                           while($row = mysqli_fetch_array($querycsutomer)){
                                           
                                           ?>
                                               <option value="<?php echo $row["user_id"];?>"><?php echo $row["user_name"];?></option>
                                           <?php }?>
                                           
                
                
                                                  </select>
                                               
                                            </div> 
                    
                                            <br>
                                        
                                            <button type="submit" name="submit" class="btn btn-primary">Filter</button> 
                                            </form> 
                                        </div>
                                    </div>
                        
                                
                                    
                                </div>
                                <?php if($count !='0')
                                {?>
                                <div class="tables">
                                    
                                        <div class="table-responsive bs-example widget-shadow">
                                          
                                            
                                            <br/><br/>
<!--                                            Total : <?php echo $count;?> Records Found-->
                                            <br/></br>
                                            <table class="table table-bordered" id="example"> 
                                            <thead> 
                                            <tr> <th>Sr No</th> 
                                            <th>Order Date</th>
                                            <th>Order No</th>
                                           
                                            <th>Product Name</th>
                                            <th>Price</th>
                                            <th>Qty</th>
                                            <th>Total</th>
                                            
                                            
                                          
                                        
                                                </tr> 
                                                </thead> 
                                                <tbody> 
                                                <?php $x=1;
                                                         while($row = mysqli_fetch_array($queryordermaster))  
                                                      
                                                {
                                                          $user_id   =$row["user_id"];
                                                          
                                                          $querycust = mysqli_query($conn,"select * from tbl_user_master where user_id='{$user_id}'")or die(mysqli_error($conn));
                                                         $rowcus =   mysqli_fetch_array($querycust);
                                                         
                                                         
                                                            $product_id   =$row["product_id"];
                                                          
                                                          $queryproduct = mysqli_query($conn,"select * from tbl_product_master where product_id='{$product_id}'")or die(mysqli_error($conn));
                                                         $rowproduct =   mysqli_fetch_array($queryproduct);
                                                         
                                                        ?>
                                         
                                                 
                                                
                                                <tr> 
                                                <th scope="row"><?php echo $x++;?></th>
                                                <td class="my"><?php echo date("d-m-Y",strtotime($row["order_date"]));?></td>
                                                  
                                                <td class="my"><?php echo $row["order_no"];?></td>
                                               
                                                <td class="my"><?php echo $rowproduct["product_title"];?></td>
                                                <td class="my"><i class="fas fa-rupee-sign"></i> <?php echo $row["product_price"];?></td>
                                                   <td class="my"><?php echo $row["product_qty"];?></td>
                                                    <td class="my"><i class="fas fa-rupee-sign"></i> <?php echo $row["subtotal"];?></td>
                                              
                                                  
                                                   
                                                     </tr>
                                                <?php }?>  
                                                 
                                                        
                                                                  </tbody> 
                                                                  </table> 
                                        </div>
                                    </div>
                                <?php }
                                else{
                                    ?>
                    <?php if(isset($_POST["submit"])) {
                        
                    
?>
                    <div class="tables">
                        <h3>No Record Found</h3> 
                    </div>
                    <?php }
                                    
                                }?>
                
                
                            </div>
                        </div>
                        <!--footer-->
                        <script src="tools/datatable/js/jquery-3.3.1.js"></script>
<script src="tools/datatable/js/jquery.dataTables.min.js"></script>
<script src="tools/datatable/js/dataTables.buttons.min.js"></script>
<script src="tools/datatable/js/buttons.flash.min.js"></script>
<script src="tools/datatable/js/jszip.min.js"></script>
<script src="tools/datatable/js/pdfmake.min.js"></script>
<script src="tools/datatable/js/vfs_fonts.js"></script>
<script src="tools/datatable/js/buttons.html5.min.js"></script>
<script src="tools/datatable/js/buttons.print.min.js"></script>

<script>
	$(document).ready(function() {
		$('#example').DataTable( {
		//			dom: 'Bfrtip',
//			buttons: [
//				//'copy', 'csv', 'excel', 'pdf', 'print'
//			'excel', 'pdf'
//			],
                          "paging":   false,
                          "searching":   false,
                          "info":     false,
                          "ordering": false,
		} );
	} );
	</script>
</body>
</html>

