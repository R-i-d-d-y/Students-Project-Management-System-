<?php
include('../includes/connection.php');
?>
<html>
<body>
	
<b><center><h3>View Problems...</h3></center></b><br>
<table class="table" style="background-color:whitesmoke;width:77vw;">
	<tr>
		<th>Si.no</th>
		<th>Roll</th>
		<th>User Name</th>
		<th>Problems</th>
		<th>Replies</th>
		<th>Action</th>
	</tr>
	<?php
	$sno=1;
	$query="select* from problem  where roll BETWEEN 31 AND 40";
	$query_run=mysqli_query($connection,$query);
	while($row=mysqli_fetch_assoc($query_run)){
	        ?>
	        <tr>
	        <td><?php echo $sno; ?></td>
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
	        <td><?php echo $row['problem']; ?></td>
	        <td><?php echo $row['reply']; ?></td>
	        <td><a href="reply.php?id=<?php echo $row['pid']; ?>">Reply</a>
	        </tr>
	        <?php 
	        $sno=$sno+1;
		}
	?>
</table>
</body>
</html>