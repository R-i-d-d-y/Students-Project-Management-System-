 <?php 
 include('../includes/connection.php');
 $query="delete from projects where project_id=$_GET[id]";
 $query_run=mysqli_query($connection,$query);
 if($query_run){
 	echo "<script type='text/javascript'>
		alert('Project deleted successfully...');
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