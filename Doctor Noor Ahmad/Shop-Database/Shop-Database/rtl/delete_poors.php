
<?php


 include('dbcon/connection.php');

 $id = $_GET['id'];

 $delete = mysqli_query($con,"DELETE FROM addnewpoor where id = '$id'");

 ?>
 <script>
    location = 'show_current_poor.php';
 </script>
 <?php


?>