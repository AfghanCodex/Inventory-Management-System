<?php

session_start();
include('header.php');
include('main-slider.php');
include('dbcon/connection.php');

$id = $_GET['id'];
$retriveDate = mysqli_query($con,"SELECT * FROM notes where notes_id = '$id'");
while($row=mysqli_fetch_array($retriveDate))
{
    $note = $row['note'];
    $noteDate = $row['noteDate'];
}

if(isset($_POST['save']))
{
$updateNotes = mysqli_query($con,"UPDATE notes SET note='$_POST[notes]', noteDate='$_POST[dates]' where notes_id='$id'");

?>
<script>
    location = 'dailyNotes.php';
</script>
<?php

}
?>


<!doctype html>
<html lang="en">

<head>
<title>Daily Notes</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=Edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<meta name="description" content="HexaBit Bootstrap 4x Admin Template">
<meta name="author" content="WrapTheme, www.thememakker.com">

<link rel="icon" href="favicon.ico" type="image/x-icon">
<!-- VENDOR CSS -->
<link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.rtl.css">
<link rel="stylesheet" href="../assets/vendor/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="../assets/vendor/bootstrap-multiselect/bootstrap-multiselect.css">
<link rel="stylesheet" href="../assets/vendor/parsleyjs/css/parsley.css">

<!-- MAIN CSS -->
<link rel="stylesheet" href="assets/css/main.css">
<link rel="stylesheet" href="assets/css/color_skins.css">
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
                    <h2>Basic Form Elements</h2>
                </div>            
                <div class="col-md-6 col-sm-12 text-right">
                    <!-- <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"><i class="icon-home"></i></a></li>
                        <li class="breadcrumb-item">Forms</li>
                        <li class="breadcrumb-item active">Basic Form</li>
                    </ul> -->
                    <a href="javascript:void(0);" class="btn btn-sm btn-primary" title="">Create New</a>
                </div>
            </div>
        </div>
        <div class="container-fluid">
           
            <div class="row clearfix">
            <div class="col-lg-12 col-md-12">
                    <div class="card">
                        <div class="header">
                            <center><h2 style="font-weight:bold;font-size:24px">د یاداښتونه فورم ته ښه راغلاست</h2></center>
                        </div>
                        <div class="body">
                            <form method="post">
                            <div class="input-group mb-3">
                                
                                <input type="text" style="height:60px" class="form-control" placeholder="یاداښتونه" name="notes" aria-label="Username" aria-describedby="basic-addon1" value="<?php echo $note?>">
                            </div>
                                
                            <div class="input-group mb-3">
                                <input type="date" class="form-control" name="dates" placeholder="Date" aria-label="" aria-describedby="basic-addon2" value="<?php echo $noteDate?>" >
                            </div>

                            <input type="submit" value="ثبت کړی" name="save" class="btn btn-primary">
                            
                            </form>

                            
                          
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
    
<script src="assets/bundles/mainscripts.bundle.js"></script>
</body>
</html>


