<?php
session_start();
include('../includes/connection.php');
if (isset($_POST['create_project']))
{
	$query="insert into projects values(null,$_POST[id],'$_POST[description]','$_POST[start_date]','$_POST[end_date]',$_SESSION[user_id])";
	$query_run=mysqli_query($connection,$query);
	if($query_run){
		echo"<script type='text/javascript'>
		alert('Project created successfully...');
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
	<!--jquery code-->
	<script type="text/javascript">
		$(document).ready(function(){
			$("#create_project").click(function(){
				$("#right_sidebar").load("create_project.php");
			});
		});
		$(document).ready(function(){
			$("#manage_project").click(function(){
				$("#right_sidebar").load("manage_project.php");
			});
		});
		$(document).ready(function(){
			$("#view_project").click(function(){
				$("#right_sidebar").load("view_project.php");
			});
		});
		$(document).ready(function(){
			$("#view_problem").click(function(){
				$("#right_sidebar").load("view_problem.php");
			});
		});
		$(document).ready(function(){
			$("#result").click(function(){
				$("#right_sidebar").load("result.php");
			});
		});
	</script>
</head>
<body>
<!--header code start-->
<div class="row" id="header">
	<div class="col-md-12">
		<div >
			<marquee><h4>Project Management System...</h4></marquee>
		</div>
		
	</div>
</div>
<!--Header code ends here-->
<div class="row">
	<div class="col-md-2" id="left_sidebar">
		<table class="table">
			<tr>
				<td style="text-align: center;">
					<b><a href="admin_dashboard.php" type="button" class="link" id="logout1_link">Dashboard</a></b>
				</td>
			</tr>
            <tr>
				<td style="text-align: center;">
					<b><a type="button" class="link" id="create_project">Assign Project</a></b>
				</td>
			</tr>
            <tr>
				<td style="text-align: center;">
					<b><a type="button" class="link" id="manage_project">Manage Project</a></b>
				</td>
			</tr>
			<tr>
				<td style="text-align: center;">
					<b><a type="button" class="link" id="view_problem">Problems</a></b>
				</td>
			</tr>
			<tr>
				<td style="text-align: center;">
					<b><a type="button" class="link" id="view_project">View Projects</a></b>
				</td>
			</tr>
			
			<tr>
				<td style="text-align: center;">
					<b><a type="button" class="link" id="result">Result</a></b>
				</td>
			</tr>
			<tr>
				<td style="text-align: center;">
					<b><a href="logout.php" type="button" class="link" id="logout1_link">Logout</a></b>
				</td>
			</tr>

		</table>
	</div>
	<div class="col-md-10" id="right_sidebar">
			<b><h4> Instructions for project...</h4></b>
			<ol style="line-height: 2em;font-size: 1.2 em;">
				<li>The project idea must be any real life example.</li>
				<li>Students must show their creativity.</li>
				<li>You must attend in the lab class in every wednesday.</li>
				<li>Don't talk or discuss to each other ,otherwise you will be out from the lab .</li>
				<li>If you need any help,you can message me or you can take help from google or youtube.</li>
			</ol>
	</div>
</div>

</body>
</html>