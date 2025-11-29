<?php
 
 include ('dbcon/connection.php');

 if(isset($_POST['back'])){
 	?>
 	<script type="text/javascript">
 		alert('Checking')
 	</script>
 	<?php
 }

?>

<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>

	<form method="POST">
		<button name="back">Back up</button>
	</form>

</body>
</html>
