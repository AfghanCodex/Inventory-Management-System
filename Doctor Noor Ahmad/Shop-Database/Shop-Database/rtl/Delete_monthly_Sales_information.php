<?php

include('dbcon/connection.php');

$id = $_GET['id'];

$delete = mysqli_query($con,"DELETE FROM productinformation where id = '$id'");
?>
<script>
    alert('Record Succefully Deleted');
    location = 'monthlyHesab.php';
</script>
<?php


?>