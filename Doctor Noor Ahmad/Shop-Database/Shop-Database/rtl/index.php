<?php

 session_start();
 include('dbcon/connection.php');
 $getUserIdInSession = mysqli_query($con,"SELECT userId from usersinformation");
 while($rows = mysqli_fetch_array($getUserIdInSession))
 {
    $usersIds = $rows['userId'];
 } 


 
 if(isset($_POST['submit']))
 {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $count = 0;
    $checkdb = mysqli_query($con,"SELECT * from login where userName = '$username' and passwords = '$password'");
    $count = mysqli_num_rows($checkdb);
    if($count>0)
    {
        
        $_SESSION['username'] = $username;
        $_SESSION['userId'] = $usersIds;
        header('location:main.php');
    }
    else{
        ?>
        <script>
            alert('Please Insert Correct Password')
        </script>
        <?php
    }
 }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Securty Form</title>
     <link rel="stylesheet" href="styles/LoginFormStyles.css">
</head>
<body>

    <div class="container">
        <div class="inputForm">
           
            <form method="POST">
            <img src="image/shop.jpg" alt="" class="loginImage" >
             <center><h2 style="
             position:relative;
             top:-1rem">Login Securty Form</h2></center>
                <input type="text" autocomplete="off" name='username' placeholder='Enter Your UserName' >
                <input type="password" name='password' placeholder='Enter Your Password' autocomplete="off">
                <input type="submit" value='Login' name='submit'>
            </form>
        </div>
    </div>
    
</body>
</html>