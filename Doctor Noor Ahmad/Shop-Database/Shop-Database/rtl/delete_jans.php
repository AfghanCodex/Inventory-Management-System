<?php

 include('dbcon/connection.php');

 $id = $_GET['id'];

 $retrive = mysqli_query($con,"DELETE FROM ajnaas WHERE jans_id = '$id' ");

 ?>
 <script>
    location = 'show_current_products.php';
 </script>
 <?php

?>