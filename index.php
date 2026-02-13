<?php
include "admin/class/at-class.php";
?>
<!DOCTYPE html>

<html lang="en"> 
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="keywords" content="">

    <title><?php echo $project_title;?></title>

   <?php include 'themepart/header-script.php'; ?>


</head>
<body>  

   <?php include 'themepart/loader.php'; ?>

    <div id="wrapper">
  
          <?php include 'themepart/topbar.php'; ?>

       <?php include 'themepart/header.php'; ?>

        <div class="slider-section">
            <div class="tp-banner-container">
                <div class="tp-banner">
                    <ul>
                        <li data-transition="fade" data-slotamount="1" data-masterspeed="500" data-thumb="upload/slide_02.jpg"  data-saveperformance="off"  data-title="Garden">
                            <img src="upload/slide_1.jpg"  alt="fullslide1"  data-bgposition="center top" data-bgfit="cover" data-bgrepeat="no-repeat">
                            <div class="tp-caption slider_layer_02 text-center lft tp-resizeme"
                                data-x="center"
                                data-y="230" 
                                data-speed="1000"
                                data-start="800"
                                data-easing="Power3.easeInOut"
                                data-splitin="none"
                                data-splitout="none"
                                data-elementdelay="0.1"
                                data-endelementdelay="0.1"
                                data-endspeed="1000"
                                style="z-index: 9; max-width: auto; max-height: auto; white-space: nowrap;">Your Farm Become APMC Market
                            </div>
                            <div class="tp-caption slider_layer_01 text-center lft tp-resizeme"
                                data-x="center"
                                data-y="295" 
                                data-speed="1000"
                                data-start="1200"
                                data-easing="Power3.easeInOut"
                                data-splitin="none"
                                data-splitout="none"
                                data-elementdelay="0.1"
                                data-endelementdelay="0.1"
                                data-endspeed="1000"
                                style="z-index: 9; max-width: auto; max-height: auto; white-space: nowrap;">Welcome to the Agribuzz
                            </div>
                        </li>
                        <li data-transition="fade" data-slotamount="1" data-masterspeed="500" data-thumb="upload/slider_01.jpg"  data-saveperformance="off"  data-title="Garden">
                            <img src="upload/slide_2.jpg"  alt="fullslide1"  data-bgposition="center top" data-bgfit="cover" data-bgrepeat="no-repeat">
                            <div class="tp-caption slider_layer_02 text-center lft tp-resizeme"
                                data-x="center"
                                data-y="230" 
                                data-speed="1000"
                                data-start="800"
                                data-easing="Power3.easeInOut"
                                data-splitin="none"
                                data-splitout="none"
                                data-elementdelay="0.1"
                                data-endelementdelay="0.1"
                                data-endspeed="1000"
                                style="z-index: 9; max-width: auto; max-height: auto; white-space: nowrap;">A Great Palce For Farmers
                            </div>
                            <div class="tp-caption slider_layer_01 text-center lft tp-resizeme"
                                data-x="center"
                                data-y="295" 
                                data-speed="1000"
                                data-start="1200"
                                data-easing="Power3.easeInOut"
                                data-splitin="none"
                                data-splitout="none"
                                data-elementdelay="0.1"
                                data-endelementdelay="0.1"
                                data-endspeed="1000"
                                style="z-index: 9; max-width: auto; max-height: auto; white-space: nowrap;">Sell Your Crops From Your Farm
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <section class="section grey">
            <div class="container">
                <div class="general-title text-center">
                    <h4>What We Offer</h4>
                    <p class="lead">Listed below four reasons to choose us!</p>
                    <hr>
                </div><!-- end general title -->

                <div class="row module-wrapper text-center">
                    <div class="col-md-3 col-sm-3 why-us">
                        <img src="images/icons/24-hour-selling.png"  alt="" class="wow fadeIn">
                        <strong>24 X 7 Sell Your Crops</strong> 
                        <p>Lorem ipsum dolor sit amet, consectetur elit. Curabitur euismod enim a metus adipiscing aliquam. </p>
                    </div><!-- end col -->

                    <div class="col-md-3 col-sm-3 why-us">
                        <img src="images/icons/Trustworthy.png" alt="" class="wow fadeIn">
                        <strong>Trusted Farmers-Buyer</strong> 
                        <p>Lorem ipsum dolor sit amet, consectetur elit. Curabitur euismod enim a metus adipiscing aliquam. </p>
                    </div><!-- end col -->

                    <div class="col-md-3 col-sm-3 why-us">
                        <img src="images/icons/Update.jpg" alt="" class="wow fadeIn">
                        <strong>Crops Price Update</strong> 
                        <p>We Are Provide Live Update Of Crops Price.Assoicate With APMC MArket</p>
                    </div><!-- end col -->

                    <div class="col-md-3 col-sm-3 why-us">
                        <img src="images/icons/icon_04.png" alt="" class="wow fadeIn">
                        <strong>garden supplies</strong> 
                        <p>Lorem ipsum dolor sit amet, consectetur elit. Curabitur euismod enim a metus adipiscing aliquam. </p>
                    </div><!-- end col -->
                </div><!-- end module-wrapper -->

                <hr class="invis">

                
                    <div id="owl-sticky" class="row sticky-row">
                        <?php
                   $query_product = mysqli_query($conn,"SELECT * FROM `tbl_product_master` where is_delete='0' and is_active='1'")or die(mysqli_error($conn));
                   while($row_product = mysqli_fetch_array($query_product)){
                ?>
                          <div class="sticky-col">
                            <div class="imageWrapper">
                                <img src="admin/images/product/<?php echo $row_product["product_image_path"];?>" style="width: 360px;height: 212px" alt="" class="img-responsive">
                            </div>
                            <div class="big-meta">  
                                <h3><a href="product-detail.php?pid=<?php echo $row_product["product_id"];?>"><?php echo $row_product["product_title"];?></a></h3>
                            </div>
                        </div>
                   <?php }?>
                        
                        
                    
                    </div><!-- end row -->


            </div><!-- end container -->
        </section><!-- end section -->

  

<!--        <section class="section grey">
            <div class="container">
                <div class="general-title text-center">
                    <h4>Shopping</h4>
                    <p class="lead">Listed below our awesome shop items!</p>
                    <hr>
                </div> end general title 

                <div class="row module-wrapper shop-layout text-center">
                    <div class="col-md-3 col-sm-3 shop-item">
                        <div class="entry">
                            <img class="img-responsive" src="upload/shop_01.jpg" alt="">
                            <div class="magnifier">
                                <div class="buttons">
                                    <a class="st" rel="bookmark" href="shop-checkout.html"><span class="fa fa-shopping-cart"></span></a>
                                    <a class="st" rel="bookmark" href="shop-single.html"><span class="fa fa-link"></span></a>
                                </div>
                            </div> end magnifier 
                        </div> end entry 
                        <h4><a href="shop-single.html">Green Shovel </a></h4>
                        <small>$21.00</small>
                        <div class="rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-o"></i>
                            <span>(12)</span>
                        </div>
                    </div> end shop_item 

                    <div class="col-md-3 col-sm-3 shop-item">
                        <div class="entry">
                            <img class="img-responsive" src="upload/shop_02.jpg" alt="">
                            <div class="magnifier">
                                <div class="buttons">
                                    <a class="st" rel="bookmark" href="shop-checkout.html"><span class="fa fa-shopping-cart"></span></a>
                                    <a class="st" rel="bookmark" href="shop-single.html"><span class="fa fa-link"></span></a>
                                </div>
                            </div> end magnifier 
                        </div> end entry 
                        <h4><a href="shop-single.html">Water Filling Cans</a></h4>
                        <small>$21.00</small>
                        <div class="rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <span>(3)</span>
                        </div>
                    </div> end shop_item 

                    <div class="col-md-3 col-sm-3 shop-item">
                        <div class="entry">
                            <img class="img-responsive" src="upload/shop_03.jpg" alt="">
                            <div class="magnifier">
                                <div class="buttons">
                                    <a class="st" rel="bookmark" href="shop-checkout.html"><span class="fa fa-shopping-cart"></span></a>
                                    <a class="st" rel="bookmark" href="shop-single.html"><span class="fa fa-link"></span></a>
                                </div>
                            </div> end magnifier 
                        </div> end entry 
                        <h4><a href="shop-single.html">Custom Yellow Pot</a></h4>
                        <small>$21.00</small>
                        <div class="rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-o"></i>
                            <span>(6)</span>
                        </div>
                    </div> end shop_item 

                    <div class="col-md-3 col-sm-3 shop-item">
                        <div class="entry">
                            <img class="img-responsive" src="upload/shop_04.jpg" alt="">
                            <div class="magnifier">
                                <div class="buttons">
                                    <a class="st" rel="bookmark" href="shop-checkout.html"><span class="fa fa-shopping-cart"></span></a>
                                    <a class="st" rel="bookmark" href="shop-single.html"><span class="fa fa-link"></span></a>
                                </div>
                            </div> end magnifier 
                        </div> end entry 
                        <h4><a href="shop-single.html">Dual-Batch Compost Tumbler </a></h4>
                        <small>$21.00</small>
                        <div class="rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <span>(22)</span>
                        </div>
                    </div> end shop_item 
                </div> end row 
            </div> end container 
        </section>-->
        <!-- end section -->

     


     

    

      <?php
      include 'themepart/footer.php';
      ?>


    </div><!-- end wrapper -->

    <?php
      include 'themepart/footer-script.php';
      ?>

</body>


</html>