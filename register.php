<?php
include('includes/connection.php');
if(isset($_POST['userRegistration']))
{
	$query="insert into users values(null,'$_POST[name]','$_POST[email]','$_POST[password]',$_POST[roll])";
	$query_run=mysqli_query($connection,$query);
	if($query_run){
		echo"<script type='text/javascript'>
		alert('User registered successfully...');
		window.location.href='index.php';
		</script>
		";
	}
	else{
		echo"<script type='text/javascript'>
		alert('Error ..please try again...');
		window.location.href='register.php';
		</script>
		";
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewpoint" content="width=device-width,initial-scale=1">
	<title>Project Management System</title>
	<!--jQuery file-->
	<script src="includes/jquery.js"></script>
	<!--Bootstrap files-->
	<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
	<script src="bootstrap/js/bootstrap.min.js"></script>
	<!--External CSS file-->
	<link rel="stylesheet" type="text/css" href="CSS/styles.css">
</head>
<body><br/>
  <div class="row">
  	<div class="col-md-3 m-auto" id="registration_home_page">
  		<br/><center><h4 style="background-color:#5A8F7B;padding:2px;width:15vw;">User Registration</h4></center><br/>
  		<form action="" method="post">
        <div class="form-group">
          <input type="text"name="name" class="form_control" placeholder="Enter Name" required>
        </div>
  			<div class="form-group">
  				<input type="email" name="email" class="form_control" placeholder="Enter Email" required>
  			</div>
  			<div class="form-group">
  				<input type="password"name="password" class="form_control" placeholder="Enter Password" required>
  			</div>
        <div class="form-group">
          <input type="text"name="roll" class="form_control" placeholder="Enter roll No." required>
        </div><br/>
  			<div class="form-group">
          <input type="submit" name="userRegistration" value="Register" class="btn btn-warning"></div>
            		</form><br/><br/>
  		<a href="index.php" class="btn btn-danger">Go to Home</a>
  	</div>
  </div>
</body>
</html>