
<?php

session_start();
include('header.php');
include('main-slider.php');
include('dbcon/connection.php');

?>

<!doctype html>
<html lang="en">

<head>
<title>:: HexaBit :: Table Normal</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=Edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<!-- VENDOR CSS -->
<link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.rtl.css">
<link rel="stylesheet" href="../assets/vendor/font-awesome/css/font-awesome.min.css">

<link rel="stylesheet" href="../assets/vendor/jquery-datatable/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="../assets/vendor/jquery-datatable/fixedeader/dataTables.fixedcolumns.bootstrap4.min.css">
<link rel="stylesheet" href="../assets/vendor/jquery-datatable/fixedeader/dataTables.fixedheader.bootstrap4.min.css">
<link rel="stylesheet" href="../assets/vendor/sweetalert/sweetalert.css"/>

<!-- MAIN CSS -->
<link rel="stylesheet" href="assets/css/main.css">
<link rel="stylesheet" href="assets/css/color_skins.css">
<style>
    td.details-control {
    background: url('../assets/images/details_open.png') no-repeat center center;
    cursor: pointer;
}
    tr.shown td.details-control {
        background: url('../assets/images/details_close.png') no-repeat center center;
    }
</style>
</head>
<body class="theme-green rtl">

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
                    <h2>Show Users Information</h2>
                </div>            
                <div class="col-md-6 col-sm-12 text-right">
                    <!-- <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"><i class="icon-home"></i></a></li>
                        <li class="breadcrumb-item">Table</li>
                        <li class="breadcrumb-item active">Show Users Information</li>
                    </ul> -->
                    <a href="AddNewUser.php" class="btn btn-sm btn-primary" title="">نوی کارمند ثبت کول</a>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            
          
            <div class="row clearfix">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="header">
                           <center><h2 style="font-size:25px; font-weight:bold">د کارمندانو د ښودلو لیست</h2></center><hr>
                            <ul class="header-dropdown dropdown">
                                <li> <a href="javascript:void(0);" data-toggle="cardloading" data-loading-effect="pulse"><i class="icon-refresh"></i></a></li>
                                <li><a href="javascript:void(0);" class="full-screen"><i class="icon-size-fullscreen"></i></a></li>
                                <li class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"></a>
                                    <ul class="dropdown-menu">
                                        <li><a href="javascript:void(0);">Action</a></li>
                                        <li><a href="javascript:void(0);">Another Action</a></li>
                                        <li><a href="javascript:void(0);">Something else</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table id="example" class="table table-bordered table-hover table-striped" style="width:100%">
                                    <thead>
                                        <tr >
                                            <th>ایډی</th>
                                            <th>نوم</th>
                                            <th>تخلص</th>
                                            <th>د پلار نوم</th>
                                            <th>موبایل نمبر</th>
                                            <th> موقعیت</th>
                                            <th>وظیفه</th>
                                            <th>عکس</th>
                                            <th>معاش</th>
                                            <th>تغیرات</th>
                                        </tr>
                                    </thead>

                                   <tbody>
                                     
                                  <?php 
                            
                                $reteiveData = mysqli_query($con,"SELECT * FROM usersinformation ");
                                while($row = mysqli_fetch_array($reteiveData))
                                {
                                    ?>
                                     <tr  style="font-weight:bold">
                                        <td><?php echo $row['userId']?></td>
                                        <td><?php echo $row['userName']?></td>
                                        <td><?php echo $row['userLastName']?></td>
                                        <td><?php echo $row['userFatherName']?></td>
                                        <td><?php echo $row['userPhone']?></td>
                                        <td><?php echo $row['userLocation']?></td>
                                        <td><?php echo $row['userJob']?></td>
                                        <td><a href="<?php echo $row['userImage']?>"><img src="<?php echo $row['userImage']?>" style="width:50px;height:50px;border-radius:50%" alt=""></a></td>
                                        <td><?php echo $row['userSalary']?></td>
                                        <td>
                                            <a href="delete_user_information.php?id=<?php echo $row['userId']?>" class="btn btn-danger">Delete</a>
                                            
                                            <a href="update_user_information.php?id=<?php echo $row['userId']?>" class="btn btn-primary">Update</a>
                                        </td>
                                     </tr>
                                    <?php
                                }
                                    ?>
                                   </tbody>    
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Javascript -->
<script src="assets/bundles/libscripts.bundle.js"></script>    
<script src="assets/bundles/vendorscripts.bundle.js"></script>

<script src="assets/bundles/datatablescripts.bundle.js"></script>
<script src="../assets/vendor/jquery-datatable/buttons/dataTables.buttons.min.js"></script>
<script src="../assets/vendor/jquery-datatable/buttons/buttons.bootstrap4.min.js"></script>
<script src="../assets/vendor/jquery-datatable/buttons/buttons.colVis.min.js"></script>
<script src="../assets/vendor/jquery-datatable/buttons/buttons.html5.min.js"></script>
<script src="../assets/vendor/jquery-datatable/buttons/buttons.print.min.js"></script>

<script src="../assets/vendor/sweetalert/sweetalert.min.js"></script><!-- SweetAlert Plugin Js --> 


<script src="assets/bundles/mainscripts.bundle.js"></script>
<script src="assets/js/pages/tables/jquery-datatable.js"></script>
</body>
</html>
