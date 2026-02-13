<?php
include 'class/at-class.php';

if(isset($_POST["submit"]))
{
     $category_id = $_POST['category_id'];
     
     if($category_id =='All')
     {
       $queryproduct = mysqli_query($conn, "select * from tbl_product_master where is_delete='0' and is_active='1' order by product_id desc ")or die(mysqli_error($conn));
     }
    else{
         $queryproduct = mysqli_query($conn, "select * from tbl_product_master where is_delete='0' and is_active='1' and category_id='{$category_id}' order by product_id desc ")or die(mysqli_error($conn));
    }
    
}
else{
    $queryproduct = mysqli_query($conn, "select * from tbl_product_master where is_delete='0' and is_active='1' order by product_id desc ")or die(mysqli_error($conn));
}
$count =  mysqli_num_rows($queryproduct);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Product-Report</title>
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
<body >
        <div id="page-wrapper"> 
                <div class="main-page">
                   
                                <div class="forms">
                                    <!-- <h2 class="title1">Forms</h2> -->
                                    <div class="form-grids row widget-shadow" data-example-id="basic-forms"> 
                                        
                                        <center> <img src="report/logo.PNG" /></center>
                                        <hr/>
                                        <div class="form-title">
                                             <center>  <h4>Product Report</h4> </center>
                                        </div>
                                    </center>
                                       <div class="form-body">
                                             
                                        <form method="post" action="#" enctype="multipart/form-data"> 
                                            
                                        
                                            
                                     
                
                                        <div class="form-group"> 
                                                <label for="exampleInputEmail1">Category</label> 
                                                  <select name="category_id" class="form-control">
                                                      
                                                <?php if(isset($_POST["category_id"]))
                                                {
                                                    
                                                    
                                                  $sub_id= $_POST["category_id"];
                                                  
                                                
                                               
                                                    $querysubcategory1 = mysqli_query($conn, "select * from tbl_category  where category_id='{$sub_id}'")or die(mysqli_error($conn));
                                                                                                             
                                                    $rowsub = mysqli_fetch_array($querysubcategory1);
                                               
                                                    ?>
                                                      <?php if ($sub_id=='All') { ?>
                                                      <option value="All">All</option>
                                                      <?php }else{?>
                                                      
                                                      <option value="<?php echo $rowsub["category_id"];?>"><?php echo $rowsub["category_name"];?></option>
                                                      
                                                      <?php } }?>                                                      
                                               <option value="All">All</option>
                                           <?php 
                                           
                                           $querysubcategory = mysqli_query($conn, "select * from tbl_category order by category_id desc ")or die(mysqli_error($conn));
                                           while($row = mysqli_fetch_array($querysubcategory)){
                                           
                                           ?>
                                               <option value="<?php echo $row["category_id"];?>"><?php echo $row["category_name"];?></option>
                                           <?php }?>
                                           
                
                
                                                  </select>
                                                  <button type="submit" name="submit" class="btn btn-primary">Filter</button> 
                                                  <img src="report/pdficon.PNG" onclick="window.print();" style="width: 20px;margin-top: 10px;"/>
                                            </div> 
                                            <br>
                                      
                                        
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
                                            <th>Product Name</th>
                                            <th>Subcategory Name</th>
                                            <th>Product Price</th>
                                            <th>Product Qty</th>
                                            
                                          
                                        
                                                </tr> 
                                                </thead> 
                                                <tbody> 
                                                <?php $x=1;
                                                         while($row = mysqli_fetch_array($queryproduct))  
                                                      
                                                {
                                                          $category_id   =$row["category_id"];
                                                          
                                                          $querysubcategory = mysqli_query($conn,"select * from tbl_category where category_id='{$category_id}'")or die(mysqli_error($conn));
                                                         $rowsubcat =   mysqli_fetch_array($querysubcategory);
                                                        ?>
                                         
                                                 
                                                
                                                <tr> 
                                                <th scope="row"><?php echo $x++;?></th>
                                                <td class="my"><?php echo $row["product_title"];?></td>
                                                  <td class="my"><?php echo $rowsubcat["category_name"];?></td>
                                                <td class="my"><i class="fas fa-rupee-sign"></i> <?php echo $row["product_price"];?></td>
                                                <td class="my"><?php echo $row["product_quantity"];?></td>
                                              
                                                  
                                                   
                                                     </tr>
                                                <?php }?>  
                                                 
                                                        
                                                                  </tbody> 
                                                                  </table> 
                                        </div>
                                    </div>
                                  <?php }
                                else{
                                    ?>
                    <div class="tables">
                        <h3>No Record Found</h3> 
                    </div>
                    <?php
                                    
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

