<?php
include('../includes/connection.php');
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<!--jQuery file-->
	<script src="../includes/jquery.js"></script>
	<!--Bootstrap files-->
	<link rel="stylesheet" type="text/css" href="../bootstrap/css/bootstrap.min.css">
	<script src="../bootstrap/js/bootstrap.min.js"></script>
	<!--External CSS file-->
	<link rel="stylesheet" type="text/css" href="../CSS/styles.css">
</head>
<body>
<a href="create_result.php" style="float:right;margin-right:40px;padding-top:3px;" type="button" class="btn btn-warning" name="create" > <b>+</b>Create </a>
<br><center><h4 style="color:white">Result sheet...</h4></center>
<div class="row">
	<table class="table" style="background-color:whitesmoke;width:77vw;">
	<tr style="text-align:center;">
		<th>Roll No</th>
		<th>User Name</th>
		<th>Project</th>
		<th>Report</th>
		<th>Presentation</th>
		<th>Attendance</th>
		<th>Total </th>
	</tr>
	<?php
	$sno=1;
	$query="select* from result  where roll BETWEEN 21 AND 30 ORDER BY roll ASC";
	$query_run=mysqli_query($connection,$query);
	while($row=mysqli_fetch_assoc($query_run)){
	        ?>
	        <tr style="text-align:center;">
	        <td><?php echo $row['roll']; ?></td>
	        <?php
			$query1="select name from users where roll=$row[roll] AND  roll BETWEEN 21 AND 30 ORDER BY roll ASC";
			$query_run1=mysqli_query($connection,$query1);
			while($row1=mysqli_fetch_assoc($query_run1)){
				?>
				<td><?php echo $row1['name']; ?></td>
				<?php
			}
			?>
	        <td><?php echo $row['project']; ?></td>
	        <td><?php echo $row['report']; ?></td>
	        <td><?php echo $row['presentation']; ?></td>
	        <td><?php echo $row['attendance']; ?></td>
	        <td><?php echo $row['total']=$row['project']+$row['report']+$row['presentation']+$row['attendance']; ?></td>
	        </tr>
	        <?php 
	        $sno=$sno+1;
		}
	?>
	</table>
</div>

</body>
</html>