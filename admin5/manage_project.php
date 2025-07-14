<?php

include('../includes/connection.php');
?>
<html>
<body>
<b><center><h3>All Assigned Project</h3></center></b><br>
<table class="table" style="background-color:whitesmoke;width:77vw;">
	<tr>
		<th>Roll No</th>
		<th>User</th>
		<th>Description</th>
		<th>Start Date</th>
		<th>End Date</th>
		<th>Action</th>
	</tr>
	<?php
	$sno=1;
	$query="select* from projects where roll BETWEEN 41 AND 50 ORDER BY roll ASC";
	$query_run=mysqli_query($connection,$query);
	while($row=mysqli_fetch_assoc($query_run)){
	        ?>
	        <tr>
			<td><?php echo $row['roll']; ?></td>
				
	        <?php
			$query1="select name from users where roll=$row[roll]";
			$query_run1=mysqli_query($connection,$query1);
			while($row1=mysqli_fetch_assoc($query_run1)){
				?>
				<td><?php echo $row1['name']; ?></td>
				<?php
			}
			?>
	        <td><?php echo $row['description']; ?></td>
	        <td><?php echo $row['start_date']; ?></td>
	        <td><?php echo $row['end_date']; ?></td>
	        <td><a href="edit_project.php?id=<?php echo $row['project_id']; ?>">Edit</a> | <a href="delete_project.php?id=<?php echo $row['project_id'];?>">Delete</a></td>
	        </tr>
	        <?php 
	        $sno=$sno+1;
		}
	?>
</table>
</body>
</html>