<?php
require "config.php";
$table = $_GET["table"];

if($table == "RECYCLE_BIN"){
	$sql = "SELECT bin_id, deleted_date, deleted_with_id, table_name, table_primarykey FROM RECYCLE_BIN";
	$result = $conn->query($sql);
	$columns = mysqli_num_fields($result);
	while($row = $result->fetch_assoc()){
		$primarykey = array_shift($row);
?>
	<tr>
		<th scope="row"><?php echo $primarykey;?></th>
<?php
			foreach($row as $value){
?>
		<td><?php echo $value; ?></td>
<?php
			}
?>
		<td>
			<button style="text-decoration: none; background-color: #7b1113; color: white;" class="btn btn-default btn-sm" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showRestoreForm('<?php echo $primarykey;?>');">Restore</button>
		</td>
<?php
	}
?>
		
<?php
}
else if($table == "STUDENT"){
	$sql = "SELECT * FROM STUDENT";
	$result = $conn->query($sql);
	while($row = $result->fetch_assoc()){
?>
<tr>
	<th scope="row"><?php echo $row["stu_num"]; ?></th>
	<td><?php echo $row["stu_password"]; ?></td>
	<td><?php echo $row["stu_lname"]; ?></td>
	<td><?php echo $row["stu_fname"]; ?></td>
	<td><?php echo $row["stu_init"]; ?></td>
	<td><?php echo $row["stu_program"]; ?></td>
	<td><?php echo $row["stu_gwa"]; ?></td>
	<td>
		<a style="text-decoration: none" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showEditForm('STUDENT', '<?php echo $row["stu_num"]; ?>')">
			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7b1113" class="bi bi-pencil-fill" viewBox="0 0 16 16">
				<path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11l.178-.178z"/>
			</svg>
		</a>
	</td>
	<td>
		<a style="text-decoration: none" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showDeleteForm('STUDENT', '<?php echo $row["stu_num"]; ?>')">
			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7b1113" class="bi bi-trash-fill" viewBox="0 0 16 16">
				<path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1H2.5zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5zM8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5zm3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0z"/>
			</svg>
		</a>
	</td>
	<td>
		<a style="text-decoration: none" href="#" data-bs-toggle="modal" data-bs-target="#report-modal" onclick="createReport('<?php echo $row["stu_num"]; ?>')">
			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7b1113" class="bi bi-clipboard-data" viewBox="0 0 16 16">
				<path d="M4 11a1 1 0 1 1 2 0v1a1 1 0 1 1-2 0v-1zm6-4a1 1 0 1 1 2 0v5a1 1 0 1 1-2 0V7zM7 9a1 1 0 0 1 2 0v3a1 1 0 1 1-2 0V9z"/>
				<path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1z"/>
				<path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5h3zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3z"/>
			</svg>
		</a>
	</td>
</tr>
<?php
	}
}
else{
	if(isset($_GET["table2"])){
		$sql = "SELECT * FROM {$_GET['table2']}";
	}
	else{
		$sql = "SELECT * FROM $table";
	}
	
	$result = $conn->query($sql);
	$columns = mysqli_num_fields($result);
	while($row = $result->fetch_assoc()){
		$primarykey = array_shift($row);
?>
	<tr>
		<th scope="row"><?php echo $primarykey;?></th>
<?php
			foreach($row as $value){
?>
		<td><?php echo $value; ?></td>
<?php
			}
?>
		<td>
			<a style="text-decoration: none" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showEditForm('<?php echo $table; ?>', <?php if(isset($_GET['table2']))echo "'{$row["crs_num"]}', '{$_GET["table2"]}'"; else echo "'$primarykey'"; ?>)">
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7b1113" class="bi bi-pencil-fill" viewBox="0 0 16 16">
					<path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11l.178-.178z"/>
				</svg>
			</a>
		</td>
		<td>
			<a style="text-decoration: none" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showDeleteForm('<?php echo $table; ?>', <?php if(isset($_GET["table2"]))echo "'{$row["crs_num"]}', '{$_GET["table2"]}'"; else echo "'$primarykey'"; ?>)">
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7b1113" class="bi bi-trash-fill" viewBox="0 0 16 16">
					<path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1H2.5zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5zM8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5zm3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0z"/>
				</svg>
			</a>
		</td>
	</tr>
<?php
	}
}
?>