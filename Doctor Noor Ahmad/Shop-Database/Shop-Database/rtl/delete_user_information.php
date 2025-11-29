<?php

 include('dbcon/connection.php');

 $id = $_GET['id'];
 $delete = mysqli_query($con,"DELETE FROM usersinformation where userId = '$id'");
 ?>
 <script>
    location = 'show_Ragistard_user.php';
 </script>
 <?php


?>