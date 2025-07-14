<?php
include('../includes/connection.php');
if (isset($_POST['submit']))
{
	$query="insert into result values(null,$_POST[id],$_POST[project],$_POST[report],$_POST[presentation],$_POST[attendance])";
	$query_run=mysqli_query($connection,$query);
	if($query_run){
		echo"<script type='text/javascript'>
		alert('Result created successfully...');
		window.location.href='admin_dashboard.php';
		</script>
		";
	}
	else{
		echo"<script type='text/javascript'>
		alert('Error ..please try again...');
		window.location.href='admin_dashboard.php';
		</script>
		";
	}
}
?>
<!DOCTYPE html>
<html>
<head>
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
	<br><center><h4 style="color:white">Create result here...</h4></center>
	<div class="container">
<div class="row" >
	<div class="col-sm-6  m-auto">
		<form action="" method="post" class="form-group">
			<div class="form-group">
				<label style="color:white">Select user:</label>
				<select class="form-control" name="id" required> 
					<option>-select-</option>
					<?php
					include('../includes/connection.php');
					$query="select roll,user_id from users where roll BETWEEN 21 and 30 ORDER BY roll ASC";
					$query_run=mysqli_query($connection,$query);
					if (mysqli_num_rows($query_run)){
						while($row=mysqli_fetch_assoc($query_run)){
							?>
							<option value="<?php echo $row['roll'];?>"><?php echo $row['roll'];?></option>
							<?php
						}
					}
					?>
				</select>
			</div>
			<div class="form-group" >
				<label style="color:white" >Project:</label>
				<input type="text" name="project" placeholder="Enter marks out of 40" class="form-control"></textarea>
			</div>
			<div class="form-group">
				<label style="color:white">Report:</label>
				<input type="text" name="report" placeholder="Enter marks out of 40" class="form-control"></textarea>
			</div>
			<div class="form-group">
				<label style="color:white">Presentation:</label>
				<input type="text" name="presentation" placeholder="Enter marks out of 10" class="form-control"></textarea>
			</div>
			<div class="form-group">
				<label style="color:white">Attendance:</label>
				<input type="text" name="attendance" placeholder="Enter marks out of 10" class="form-control"></textarea>
			</div>
			<input type="submit" class="btn btn-warning" name="submit" value="submit">
		</form>
	</div>
</div>
</div>
</body>
</html>