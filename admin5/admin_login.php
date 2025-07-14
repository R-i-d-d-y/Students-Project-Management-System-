<?php
include('../includes/connection.php');
if(isset($_POST['adminLogin']))
{
   $query="select email,password,name from admins where email='$_POST[email]' AND password='$_POST[password]' AND id=5";
   $query_run=mysqli_query($connection,$query);
 if(mysqli_num_rows($query_run))
   {  
   while($row=mysqli_fetch_assoc($query_run)){
    $_SESSION['name']=$row['name'];
   }  
    echo"<script type='text/javascript'>
    window.location.href='admin_dashboard.php';
    </script>
    ";
   }
   else{
    echo"<script type='text/javascript'>
    alert('Please enter correct details...');
    window.location.href='admin_login.php';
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
	<script src="../includes/jquery.js"></script>
	<!--Bootstrap files-->
	<link rel="stylesheet" type="text/css" href="../bootstrap/css/bootstrap.min.css">
	<script src="bootstrap/js/bootstrap.min.js"></script>
	<!--External CSS file-->
	<link rel="stylesheet" type="text/css" href="../CSS/styles.css">
</head>
<body>
  <div class="row">
    <div class="col-md-3 m-auto" id="loginhome_page">
      <center><h4 style="background-color:#5A8F7B;padding:5px;width:15vw;">Admin Login</h4></center>
      <form action="" method="post"><br/>
        <div class="form-group">
          <input type="email" name="email" class="form_control" placeholder="Enter Email" required>
        </div>
        <div class="form-group">
          <input type="password"name="password" class="form_control" placeholder="Enter Password" required>
        </div>
        <div class="form-group">
           <input type="submit" name="adminLogin" value="Login" class="btn btn-warning"></div><br/><br/>
      </form>
      <div class="checkbox"><label style="color:white"><input type="checkbox" > Remember me</label></div>
      <a href="../index.php" class="btn btn-danger">Go to Home</a>
    </div>
  </div>
</body>
</html>