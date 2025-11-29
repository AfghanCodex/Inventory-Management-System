
<?php
 session_start();
 include('header.php');
 include("main-slider.php");
 include('dbcon/connection.php'); 

 $id = $_GET['id'];
 $retrive = mysqli_query($con,"SELECT * FROM ajnaas where jans_id = '$id'");
 while($row=mysqli_fetch_array($retrive))
 {

    $jans_id = $row['jans_id'];
    $jansName = $row['jans_name'];
    $jansQty = $row['qty'];
    $jansPrice = $row['price'];
    $janscaulity = $row['quility'];
    $jansLocation = $row['location'];
 }

 if(isset($_POST['submit']))
 {	
    $UpdateDate = mysqli_query($con,"UPDATE ajnaas SET jans_name='$_POST[jname]', qty='$_POST[jqty]', price='$_POST[jprice]', quility='$_POST[jquility]',location='$_POST[jlocation]' where jans_id ='$id' ");

    ?>
    <script>
        location = 'show_current_products.php'
    </script>
    <?php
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
                    <h2>د نوی کارمند د اضافه کولو صفحه</h2>
                </div>            
                <div class="col-md-6 col-sm-12 text-right">
                    <!-- <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"><i class="icon-home"></i></a></li>
                        <li class="breadcrumb-item">Forms</li>
                        <li class="breadcrumb-item active">Advanced</li>
                    </ul> -->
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
                            <center><h2 style="font-size:26px">د نوی اجناسو د ثبت کولو فورم ته ښه راغلاست</h2></center>
                            <hr>
                        </div>
                        <div class="body">
                        <form  method="post" enctype="multipart/form-data">
                            <div class="row clearfix">
                               
                                <div class="col-lg-3 col-md-5 col-sm-12">
                                    <div class="form-group">
                                        <label for="phone" class="control-label">د جنس نوم </label>
                                        <input type="text" placeholder="د جنس نوم" name="jname" class="form-control" value="<?php echo $jansName?>">
                                        
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-5 col-sm-12">
                                    <div class="form-group">
                                        <label for="phone-ex" class="control-label">د جنس مقدار</label>
                                        <input type="number" placeholder="د جنس مقدار" name="jqty" class="form-control" value="<?php echo $jansQty?>">
                                        
                                    </div>        
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="tax-id" class="control-label">د جنس قیمت</label>
                                        <input type="text" name="jprice" placeholder="د جنس قیمت" class="form-control" value="<?php echo $jansPrice?>">
                                        
                                    </div>
                                </div>

                            

                                <div class="col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="tax-id" class="control-label">د جنس کیفیت</label>
                                        <input type="text" name="jquility" placeholder="د جنس کیفیت" class="form-control" value="<?php echo $janscaulity?>">
                                        
                                    </div>

                                    </div> <div class="col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="" class="control-label">موقعیت</label>
                                        <input type="text" name="jlocation" placeholder=" د جنس موقعیت " class="form-control" value="<?php echo $jansLocation?>">
                                        
                                    </div>
                                </div>

                                <input type="submit" value="ثبت کول" name="submit" class="btn btn-primary col-lg-2" style="height:55px;position:relative;top:1rem;font-size:23px">
                                
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            
           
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

