<?php
include('../includes/connection.php');
if(isset($_POST['submit'])){
	$query="update problem set reply='$_POST[reply]' where pid=$_GET[id]";
    $query_run=mysqli_query($connection,$query);
    if($query_run){
    	echo "<script type='text/javascript'>
		alert('Replied  successfully...');
		window.location.href='admin_dashboard.php';
		</script>
		";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>Admin dashboard</title>
	<!--jQuery file-->
	<script src="../includes/jquery.js"></script>
	<!--Bootstrap files-->
	<link rel="stylesheet" type="text/css" href="../bootstrap/css/bootstrap.min.css">
	<script src="../bootstrap/js/bootstrap.min.js"></script>
	<!--External CSS file-->
	<link rel="stylesheet" type="text/css" href="../CSS/styles.css">
</head>
<body>
<b><br><br><br><center><h3 style="color:White">Please leave a Reply here... </h3></center></b>
<div class="row-md-70">
<div class="col-md-10">
<div class="left_sidebar"></div>
<div class="right_sidebar">
<form action="" method="post">
			<div class="form-group">
				<textarea class="form-control" rows="4" cols="30" name="reply" placeholder="Reply here..."></textarea>
			</div>
			<input type="submit" class="btn btn-warning" name="submit" value="submit">
		</form>	
    </div>
</div>
</div>
</body>
</html>