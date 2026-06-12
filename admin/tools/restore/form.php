<?php
	require "../config.php";
	$table = "RECYCLE_BIN";
	$id = $_GET['id'];
	$sql = "SELECT * FROM $table WHERE bin_id = $id";
	$result = $conn->query($sql);
	$row = $result->fetch_assoc();
?>
<input type="hidden" name="id" value="<?php echo $id; ?>">
<input type="hidden" name="table" value="<?php echo $table; ?>">
<div>
	Are you sure you want to restore this data?
</div>
<table class="table">
	<tr>
		<th>Table</th>
		<td><?php echo $row["table_name"];?></td>
	</tr>
	<tr>
		<th>Primary Key</th>
		<td><?php echo $row["table_primarykey"];?></td>
	</tr>
</table>