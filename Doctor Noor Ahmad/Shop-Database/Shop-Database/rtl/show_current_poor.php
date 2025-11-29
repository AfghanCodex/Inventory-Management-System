
<?php

session_start();
include('header.php');
include('main-slider.php');
include('dbcon/connection.php');

?>

<!doctype html>
<html lang="en">

<head>
<title>Current_Poor Pages</title>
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
                    <!-- <h2>Show Cu Information</h2> -->
                </div>            
                <div class="col-md-6 col-sm-12 text-right">
                    <ul class="breadcrumb">
                        <!-- <li class="breadcrumb-item"><a href="index.html"><i class="icon-home"></i></a></li> -->
                        <!-- <li class="breadcrumb-item">Table</li> -->
                        <!-- <li class="breadcrumb-item active">Show Users Information</li> -->
                    </ul>
                    <a href="AddNewPoor.php" class="btn btn-sm btn-primary" title="">نوی پور اضافه کول</a>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            
          
            <div class="row clearfix">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="header">
                           <center><h2 style="font-size:25px; font-weight:bold"> د موجوده پورونو د ښودلو لیست ته ښه راغلاست</h2></center><hr>
                            <ul class="header-dropdown dropdown">
                                <li> <a href="javascript:void(0);" data-toggle="cardloading" data-loading-effect="pulse"><i class="icon-refresh"></i></a></li>
                                <li><a href="javascript:void(0);" class="full-screen"><i class="icon-size-fullscreen"></i></a></li>
                                <li class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"></a>
                                  
                                </li>
                            </ul>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table id="example" class="table table-bordered table-hover table-striped" style="width:100%">
                                    <thead>
                                        <tr >
                                            <th>ایډی</th>
                                            <th>د شخص نوم</th>
                                            <th>د جنس نوم</th>
                                            <th>د جنس مقدار </th>
                                            <th>د جنس قیمت</th>
                                            
                                            <th>ټوټل</th>
                                            <th>تادیه سوی حساب</th>
                                            <th>باقې مانده</th>
                                            <th>شمیره</th>
                                            <th>تغیرات</th>
                                        </tr>
                                    </thead>

                                   <tbody>
                                     
                                  <?php 
                            
                                $reteiveData = mysqli_query($con,"SELECT * FROM addnewpoors");
                                while($row = mysqli_fetch_array($reteiveData))
                                {

                                    $givess = $row['gives'];
                                    $totals = $row['Total'];

                                    $baqimandas = $totals - $givess ;

                                    ?>
                                     <tr  style="font-weight:bold">

                                        <td><?php echo $row['id']?></td>
                                        <td><?php echo $row['name']?></td>
                                        <td><?php echo $row['jans_name']?></td>
                                        <td><?php echo $row['qty']?></td>
                                        <td><?php echo $row['price']?></td>
                                      
                                        <td><?php echo $row['Total']?></td>
                                        <td><?php echo $row['gives']?></td>
                                        <td><?php echo $baqimandas?></td>
                                        <td><?php echo $row['phone']?></td>
                                       
                                        <td>
                                            <a href="delete_poors.php?id=<?php echo $row['id']?>" class="btn btn-danger">Delete</a>
                                            
                                            <a href="update_poors.php?id=<?php echo $row['id']?>" class="btn btn-primary">Update</a>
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

<!-- <script src="assets/bundles/datatablescripts.bundle.js"></script>
<script src="../assets/vendor/jquery-datatable/buttons/dataTables.buttons.min.js"></script>
<script src="../assets/vendor/jquery-datatable/buttons/buttons.bootstrap4.min.js"></script>
<script src="../assets/vendor/jquery-datatable/buttons/buttons.colVis.min.js"></script>
<script src="../assets/vendor/jquery-datatable/buttons/buttons.html5.min.js"></script>
<script src="../assets/vendor/jquery-datatable/buttons/buttons.print.min.js"></script> -->

<script src="../assets/vendor/sweetalert/sweetalert.min.js"></script><!-- SweetAlert Plugin Js --> 


<script src="assets/bundles/mainscripts.bundle.js"></script>
<script src="assets/js/pages/tables/jquery-datatable.js"></script>
</body>
</html>
