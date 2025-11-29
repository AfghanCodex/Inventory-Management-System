
<?php
 session_start();
 include('header.php');
 include("main-slider.php");
 include('dbcon/connection.php'); 

 $id = $_GET['id'];
 $selectQuery = mysqli_query($con,"SELECT * FROM usersinformation where userId = '$id'");

while($row=mysqli_fetch_array($selectQuery))
{
   
    $userName = $row['userName'];
    $userLastName = $row['userLastName'];
    $userFatherName = $row['userFatherName'];
    $userPhone = $row['userPhone'];
    $userLocation = $row['userLocation'];
    $userImage = $row['userImage'];
    $userJob = $row['userJob'];
    $userSalary = $row['userSalary'];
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
                            <center><h2 style="font-size:26px">د نوی کارمند د ثبت کولو فورم ته ښه راغلاست</h2></center>
                            <hr>
                        </div>
                        <div class="body">
                        <form  method="post" enctype="multipart/form-data">
                            <div class="row clearfix">
                               
                                <div class="col-lg-3 col-md-5 col-sm-12">
                                    <div class="form-group">
                                        <label for="phone" class="control-label">نوم</label>
                                        <input type="text" placeholder="نوم" name="name" class="form-control" value="<?php echo $userName?>">
                                        
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-5 col-sm-12">
                                    <div class="form-group">
                                        <label for="phone-ex" class="control-label">تخلص</label>
                                        <input type="text" placeholder="تخلص" name="lastname" class="form-control" value="<?php echo $userLastName?>">
                                        
                                    </div>        
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="tax-id" class="control-label">د پلار نوم</label>
                                 <input type="text" name="fathername" placeholder="د پلار نوم" class="form-control" value="<?php echo $userFatherName?>">
                                        
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="tax-id" class="control-label">د ټلیفون شمیره</label>
                            <input type="text" name="phone" placeholder="د ټلیفون شمیره" class="form-control" value="<?php echo $userPhone?>">
                                        
                                    </div>
                                </div> <div class="col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="tax-id" class="control-label">موقعیت</label>
                          <input type="text" name="location" placeholder=" موقعیت" class="form-control" value="<?php echo $userLocation?>">
                                        
                                    </div>
                                </div>
                                <!-- <div class="col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="ssn" class="control-label">عکس</label>
                                     <input type="file" name="image" class="form-control" value="<?php echo $userImage?>">
                                       
                                    </div>
                                </div> -->
                                <div class="col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="product-key" class="control-label">وظیفه</label>
                                    <input type="text" name="job" placeholder="وظیفه" class="form-control" value="<?php echo $userJob?>">
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="product-key" class="control-label">معاش</label>
                                        <input type="text" name="salary" placeholder="معاش" class="form-control" value="<?php echo $userSalary?>">
                                    </div>
                                </div>

                                <input type="submit" value="Update" name="Update" class=" col-lg-5 btn btn-primary">
                                
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            
         
                    if(isset($_POST['Update']))
                    {
                       $updateData = mysqli_query($con,"UPDATE usersinformation SET 
                       userName = '$_POST[name]' , 
                       userLastName = '$_POST[lastname]',
                       userFatherName = '$_POST[fathername]',
                       userPhone = '$_POST[phone]',
                       userLocation = '$_POST[location]',
                       userJob = '$_POST[job]',
                       userSalary = '$_POST[salary]'
                        where userId = '$id'");



                       ?>
                       <script>
                         location = 'show_Ragistard_user.php';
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

