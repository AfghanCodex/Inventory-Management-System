<?php

include('dbcon/connection.php');

$id = $_GET['id'];
$delete = mysqli_query($con,"DELETE from notes where notes_id = '$id' ");
?>
<script>
    location='dailyNotes.php';
</script>
<?php

?>