<?php
session_start();
include('includes/connection.php');
if(isset($_POST['submit'])){
	$query="insert into problem values(null,$_SESSION[user_id],'$_POST[problem]','','$_POST[roll]')";
	$query_run=mysqli_query($connection,$query);
	if($query_run){
		echo"<script type='text/javascript'>
		alert('Problem shared successfully...');
		window.location.href='user_dashboard.php';
		</script>
		";
	}
	else{
		echo"<script type='text/javascript'>
		alert('Error ..please try again...');
		window.location.href='user_dashboard.php';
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
	<title>User Dashboard</title>
	<!--jQuery file-->
	<script src="includes/jquery.js"></script>
	<!--Bootstrap files-->
	<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
	<script src="bootstrap/js/bootstrap.min.js"></script>
	<!--External CSS file-->
	<link rel="stylesheet" type="text/css" href="Css/styles.css">
	<!--jquery code-->
	<script type="text/javascript">
		$(document).ready(function(){
			$("#assigned").click(function(){
				$("#right_sidebar").load("assigned.php");
			});
		});
		$(document).ready(function(){
			$("#problem_share").click(function(){
				$("#right_sidebar").load("problem_share.php");
			});
		});
		
        $(document).ready(function(){
			$("#view_reply").click(function(){
				$("#right_sidebar").load("view_reply.php");
			});
		});
        $(document).ready(function(){
			$("#end_project").click(function(){
				$("#right_sidebar").load("end_project.php");
			});
		});
		 $(document).ready(function(){
			$("#project_status").click(function(){
				$("#right_sidebar").load("project_status.php");
			});
		});
	</script>
</head>
<body>
<!--header code start-->
<div class="row" id="header">
	<div class="col-md-12">
		<div >
			<marquee><h4><?php 
		 echo "Welcome ".$_SESSION['name']." To Project Management System.";
		 ?></h4></marquee>
		</div>
	</div>
</div>
<!--Header code ends here-->
<div class="row">
	<div class="col-md-2" id="left_sidebar">
		<table class="table">
			<tr>
				<td style="text-align: center;">
					<b><a href="user_dashboard.php" type="button" id="logout_link">Dashboard</a></b>
				</td>
			</tr>
			<tr>
				<td style="text-align: center;">
					<b><a  type="button" id="assigned">Assigned Project</a></b>
				</td>
			</tr>
			 <tr>
				<td style="text-align: center;">
					<b><a  type="button" id="problem_share">Problem share</a></b>
				</td>
			</tr>
            
			 <tr>
				<td style="text-align: center;">
					<b><a  type="button" id="view_reply">View Reply</a></b>
				</td>
			</tr>
            <tr>
				<td style="text-align: center;">
					<b><a  type="button" id="end_project">End project</a></b>
				</td>
			</tr>
			<tr>
				<td style="text-align: center;">
					<b><a  type="button" id="project_status">project Status</a></b>
				</td>
			</tr>
			<tr>
				<td style="text-align: center;">
					<b><a href="logout.php" type="button" id="logout_link">Logout</a></b>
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