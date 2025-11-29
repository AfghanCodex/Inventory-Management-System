
<?php
 session_start();
 include('header.php');
 include("main-slider.php");
 include('dbcon/connection.php'); 

 $id = $_GET['id'];

 $getUpdateDate =mysqli_query($con,"SELECT * FROM productinformation where id = '$id'");
 while($row=mysqli_fetch_array($getUpdateDate))
 {
    
    $productName = $row['productName'];
    $productQty = $row['productQty'];
    $productPrice = $row['productPrice'];
 }

?>

<!-- Page Loader -->
<div class="page-loader-wrapper">
    <div class="loader">
        <div class="m-t-30"><img src="../assets/images/icon-light.svg" width="48" height="48" alt="HexaBit"></div>
        <p>Please wait...</p>        
    </div>
</div>
<!-- Overlay For Sidebars -->
<div class="overlay"></div>

<div id="wrapper">


    


    <div id="main-content">
        <div class="block-header">
            <div class="row clearfix">
                <div class="col-md-6 col-sm-12">
                    <h2>د فروشاتو فورم ته ښه راغلاست</h2>
                </div>            
                <div class="col-md-6 col-sm-12 text-right">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"><i class="icon-home"></i></a></li>
                        <li class="breadcrumb-item">Forms</li>
                        <li class="breadcrumb-item active">Advanced</li>
                    </ul>
                    <a href="javascript:void(0);" class="btn btn-sm btn-primary" title="">Create New</a>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <!-- Color Pickers -->
          

            <!-- Masked Input -->
            <div class="row clearfix">
                <div class="col-md-12">
                    <div class="card">
                        <div class="header">
                            <center><h2 style="font-size:26px">د تغیراتو فورم ته ښه راغلاست</h2></center>
                            <hr>
                        </div>
                        <div class="body">
                        <form  method="post" enctype="multipart/form-data">
                            <div class="row clearfix">
                               
                                <div class="col-lg-6 col-md-5 col-sm-12">
                                    <div class="form-group">
                                        <label for="phone" class="control-label">د جنس نوم</label>
                                        <input type="text" placeholder="نوم" name="productName" class="form-control" value="<?php echo $productName?>">
                                        
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-5 col-sm-12">
                                    <div class="form-group">
                                        <label for="phone-ex" class="control-label">د جنس مقدار</label>
                                        <input type="number" placeholder="د جنس مقدار" name="productQty" class="form-control" value="<?php echo $productQty?>">
                                        
                                    </div>        
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="tax-id" class="control-label">د جنس قیمت</label>
                                        <input type="number" name="productPrice" placeholder="د جنس قیمت" class="form-control" value="<?php echo $productPrice?>">
                                        
                                    </div>
                                </div>
                              
                               

                                <input type="submit" value="ایډیټ کول" name="submit" class="btn btn-primary col-lg-3 ">
                                
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            
            if(isset($_POST['submit']))
            {
                
                $update = mysqli_query($con,"UPDATE productinformation SET  productName = '$_POST[productName]' , productQty = '$_POST[productQty]' , productPrice = '$_POST[productPrice]' where id = '$id'");

                ?>
                <script>
                    location = 'yearlyHesab.php';
                </script>
                <?php
            }
          
            
            ?>

        


         

            <!-- Input Slider -->
           

            
        </div>
    </div>
    
</div>

<!-- Javascript -->
<script src="assets/bundles/libscripts.bundle.js"></script>    
<script src="assets/bundles/vendorscripts.bundle.js"></script>

<script src="../assets/vendor/bootstrap-colorpicker/js/bootstrap-colorpicker.js"></script><!-- Bootstrap Colorpicker Js --> 
<script src="../assets/vendor/jquery-inputmask/jquery.inputmask.bundle.js"></script><!-- Input Mask Plugin Js --> 
<script src="../assets/vendor/jquery.maskedinput/jquery.maskedinput.min.js"></script>
<script src="../assets/vendor/multi-select/js/jquery.multi-select.js"></script><!-- Multi Select Plugin Js -->
<script src="../assets/vendor/bootstrap-multiselect/bootstrap-multiselect.js"></script>
<script src="../assets/vendor/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
<script src="../assets/vendor/bootstrap-tagsinput/bootstrap-tagsinput.js"></script><!-- Bootstrap Tags Input Plugin Js --> 
<script src="../assets/vendor/nouislider/nouislider.js"></script><!-- noUISlider Plugin Js --> 
    
<script src="assets/bundles/mainscripts.bundle.js"></script>
<script src="assets/js/pages/forms/advanced-form-elements.js"></script>
</body>
</html>

