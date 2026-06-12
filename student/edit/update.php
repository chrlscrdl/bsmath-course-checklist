<?php
	session_start();
	require "../config.php";
	$sql = "SELECT * FROM STUDENT WHERE stu_num = '{$_SESSION['student_number']}'";
	$result = $conn->query($sql);
	$row = $result->fetch_assoc();
?>
<table class="table table-striped table-hover">
	<tr>
		<th scope="row">Student Number</th>
		<td><?php echo $row["stu_num"]; ?></td>
		<td></td>
	</tr>
	<tr>
		<th scope="row">Password</th>
		<td><?php echo $row["stu_password"]; ?></td>
		<td>
			<a style="text-decoration: none;" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showEditForm('Password', '<?php echo $row["stu_password"]; ?>')">
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7b4413" class="bi bi-pencil-fill" viewBox="0 0 16 16">
					<path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11l.178-.178z"/>
				</svg>
			</a>
		</td>
	</tr>
	<tr>
		<th scope="row">Last Name</th>
		<td><?php echo $row["stu_lname"]; ?></td>
		<td>
			<a style="text-decoration: none;" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showEditForm('Last Name', '<?php echo $row["stu_lname"]; ?>')">
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7b4413" class="bi bi-pencil-fill" viewBox="0 0 16 16">
					<path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11l.178-.178z"/>
				</svg>
			</a>
		</td>
	</tr>
	<tr>
		<th scope="row">First Name</th>
		<td><?php echo $row["stu_fname"]; ?></td>
		<td>
			<a style="text-decoration: none;" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showEditForm('First Name', '<?php echo $row["stu_fname"]; ?>')">
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7b4413" class="bi bi-pencil-fill" viewBox="0 0 16 16">
					<path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11l.178-.178z"/>
				</svg>
			</a>
		</td>
	</tr>
	<tr>
		<th scope="row">Middle Initial</th>
		<td><?php echo $row["stu_init"]; ?></td>
		<td>
			<a style="text-decoration: none;" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showEditForm('Middle Initial', '<?php echo $row["stu_init"]; ?>')">
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7b4413" class="bi bi-pencil-fill" viewBox="0 0 16 16">
					<path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11l.178-.178z"/>
				</svg>
			</a>
		</td>
	</tr>
	<tr>
		<th scope="row">Program</th>
		<td><?php echo $row["stu_program"]; ?></td>
		<td></td>
	</tr>
	<tr>
		<th scope="row">GWA</th>
		<td><?php echo $row["stu_gwa"]; ?></td>
		<td></td>
	</tr>
</table>