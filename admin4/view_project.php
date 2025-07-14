<?php

include('../includes/connection.php');
?>
<html>	
<body>
	<center> <b><h3>View end projects</h3></b></center>
	<table class="table" style="background-color: whitesmoke;width:75vw;">
		<tr>
			<th>Roll No</th>
			<th>user</th>
			<th>Projects</th>
			<th>Status</th>
			<th>file</th>
			<th>Action</th>
			<th>Download</th>
		</tr>
		<?php 
		$sno=1;
		$query="select * from view_project where roll BETWEEN 31 AND 40 ORDER BY roll ASC ";
		$query_run=mysqli_query($connection,$query);
		while($row=mysqli_fetch_assoc($query_run)){
			?>
			<tr>
	         <?php
			$query1="select roll,user_id from users where user_id=$row[user_id] AND roll BETWEEN 31 AND 40 ORDER BY roll ASC";
			$query_run1=mysqli_query($connection,$query1);
			while($row1=mysqli_fetch_assoc($query_run1)){
				?>
				<td><?php echo $row1['roll']; ?></td>
				<?php
			}
			?>
	        <?php
			$query1="select name from users where user_id=$row[user_id]";
			$query_run1=mysqli_query($connection,$query1);
			while($row1=mysqli_fetch_assoc($query_run1)){
				?>
				<td><?php echo $row1['name']; ?></td>
				<?php
			}
			?>
			<td><?php echo $row['project']; ?></td>
			<td><?php echo $row['status']; ?></td>
			<td><?php echo $row['file']; ?></td>
			<td><a href="approve.php?id=<?php echo $row['end_id']; ?>">Approve</a> | <a href="reject.php?id=<?php echo $row['end_id']; ?>">Reject</a></td>
			<td><a href=""class="btn btn-success"</a>Download</td>
			
			</tr>
			<?php
			$sno=$sno+1;
		}
		?>
	</table>
</body>
</html>