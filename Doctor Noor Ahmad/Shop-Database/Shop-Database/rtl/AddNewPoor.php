
<?php
 session_start();
 include('header.php');
 include("main-slider.php");
  include('dbcon/connection.php'); 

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
                    <h2>د  پورونو د اضافه کولو صفحه</h2>
                </div>            
                <div class="col-md-6 col-sm-12 text-right">
                    <ul class="breadcrumb">
                        <!-- <li class="breadcrumb-item"><a href="index.html"><i class="icon-home"></i></a></li> -->
                        <!-- <li class="breadcrumb-item">Forms</li> -->
                        <!-- <li class="breadcrumb-item active">Advanced</li> -->
                    </ul>
                    <a href="show_current_poor.php" class="btn btn-sm btn-primary" title="">اوسنی پورونو کتل</a>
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
                            <center><h2 style="font-size:26px">د  پورونو د ثبت کولو فورم ته ښه راغلاست</h2></center>
                            <hr>
                        </div>
                        <div class="body">
                        <form  method="post" enctype="multipart/form-data">
                            <div class="row clearfix">
                               
                                <div class="col-lg-3 col-md-5 col-sm-12">
                                    <div class="form-group">
                                        <label for="phone" class="control-label">د شخص نوم</label>
                                        <input type="text" placeholder="د شخص نوم" name="name" class="form-control">
                                        
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-5 col-sm-12">
                                    <div class="form-group">
                                        <label for="phone-ex" class="control-label">د جنس نوم</label>
                                        <input type="text" placeholder="د جنس نوم" name="jansName" class="form-control">
                                        
                                    </div>        
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="tax-id" class="control-label">د جنس مقدار</label>
                                        <input type="text" name="qty" placeholder="د جنس مقدار" class="form-control">
                                        
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="product-key" class="control-label">د جنس قیمت</label>
                                        <input type="text" name="price" placeholder="د جنس قیمت" class="form-control">
                                    </div>
                                </div>
                              
                                <div class="col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="product-key" class="control-label">تادیه سوی حساب</label>
                                        <input type="text" name="gives" placeholder="تادیه سوی حساب" class="form-control">
                                    </div>
                                </div>


                                <!-- <div class="col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="product-key" class="control-label">باقی مانده حساب</label>
                                        <input type="text" name="baqi" placeholder="باقی مانده حساب" class="form-control">
                                    </div>
                                </div> -->

                                
                                <div class="col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="tax-id" class="control-label">د ټلیفون شمیره</label>
                                        <input type="text" name="phone" placeholder="د ټلیفون شمیره" class="form-control">
                                    </div>
                                    

                                

                                <input type="submit" value="ثبت کول" name="submit" class="btn btn-primary" style="width:200px;height:48px;position:relative;left: 16.5rem" >
                                
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            
            if(isset($_POST['submit']))
            {
               
               $sendData = mysqli_query($con,"INSERT INTO addnewpoor VALUES(NULL, '$_POST[name]','$_POST[jansName]','$_POST[qty]','$_POST[price]','$_POST[gives]','$_POST[phone]')");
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

