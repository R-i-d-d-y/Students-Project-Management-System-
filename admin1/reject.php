<?php
include('../includes/connection.php');
$query="update view_project set status='Rejected' where end_id=$_GET[id]";
$query_run=mysqli_query($connection,$query);
if($query_run){
	echo "<script type='text/javascript'>
		alert('Rejected successfully...');
		window.location.href='admin_dashboard.php';
		</script>
		";
 }
 else{
 	echo "<script type='text/javascript'>
		alert('Please try again...');
		window.location.href='admin_dashboard.php';
		</script>
		";
 }
