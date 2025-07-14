
<?php
session_start();
include('includes/connection.php');
?>
<html>
<body>
<b><h3>Your Project Status...</h3></b><br>
<table class="table" style="background-color: whitesmoke;width:75vw;">
		<tr>
			<th>Roll No</th>
			<th>user</th>
			<th>Projects</th>
			<th>Status</th>
			<th>file</th>
		
		</tr>
		<?php 
		
		$query="select * from view_project where user_id=$_SESSION[user_id]";
	$query_run=mysqli_query($connection,$query);
	while($row=mysqli_fetch_assoc($query_run)){
	        ?>
	        <tr>
	        <?php
			$query1="select roll,user_id from users where user_id=$row[user_id]";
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
			
			</tr>
			<?php
		}
		?>
	</table>
</body>
</html>