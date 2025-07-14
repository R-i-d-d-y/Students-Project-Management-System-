<?php
session_start();
include('includes/connection.php');
if(isset($_POST['upload'])){
	$file=$_FILES['file']['name'];
	$tmpname=$_FILES['file']['tmp_name'];
	$uploc='C:\Users\hp\Downloads/'.$file;
	$query="insert into view_project values(null,$_SESSION[user_id],'$_POST[project]','$_POST[roll]','$file','')";
	$query_run=mysqli_query($connection,$query);
	if($query_run){
		move_uploaded_file($tmpname,$uploc);
		echo"<script type='text/javascript'>
		alert('Task submitted...');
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
<body>
	<br><center><h4 style="color:white">Submit Project here...</h4></center>
	<div class="container">
<div class="row" >
	<div class="col-sm-6  m-auto">
		<form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST" enctype="multipart/form-data">
			<div class="form-group">
				<label>Enter Project Name:</label>
				<textarea class="form-control" rows="1" cols="5" name="project"></textarea>
			</div>
			<div class="form-group">
				<label>Enter roll:</label><br/>
				  <input type="text"name="roll" class="form_control" required>
			</div>
				<div class="form-group">
				<label>Choose file:</label><br/>
				<input type="file" name="file">
			</div>
			<input type="submit" name="upload" value="submit">
		</form>
	</div>
</div>
</div>
</body>
</html>