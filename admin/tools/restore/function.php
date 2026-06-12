<?php
function restore($conn, $id){
	$sql = "SELECT * FROM RECYCLE_BIN WHERE bin_id = '$id'";
	$result = $conn->query($sql);
	$row = $result->fetch_assoc();
	$table = $row["table_name"];
	$primarykey = $row["table_primarykey"];
	$values = unserialize($row["table_values"]);
	$message = "";
	switch($table){
		case "STUDENT":
			$sql = "SELECT * FROM STUDENT WHERE stu_num = '$primarykey'";
			$result = $conn->query($sql);
			if($result->num_rows == 0){
				$sql = "INSERT INTO STUDENT VALUES ('$primarykey'";
				foreach($values as $value){
					$sql .= ", '$value'";
				}
				$sql .= ");";
				$conn->query($sql);
			}
			else{
				$sql = "UPDATE STUDENT SET ";
				foreach($values as $column=>$value){
					$sql .= "$column = '$value', ";
				}
				$sql = substr($sql, 0, -1);
				$sql .= "WHERE stu_num = '$primarykey'";
				$conn->query($sql);
			}
			$sql = "DELETE FROM RECYCLE_BIN WHERE bin_id = '$id'";
			$conn->query($sql);
			$message = "The value was successfully restored.";
			$sql = "SELECT * FROM RECYCLE_BIN WHERE deleted_with_id = $id";
			$result = $conn->query($sql);
			$error = false;
			while($row = $result->fetch_assoc()){
				$primarykey = $row["table_primarykey"];
				$sql = "INSERT INTO COURSE_TAKEN VALUES ('$primarykey'";
				$values = unserialize($row["table_values"]);
				foreach($values as $value){
					$sql .= ", '$value'";
				}
				$sql .= ");";
				if($conn->query($sql)){
					$sql = "DELETE FROM RECYCLE_BIN WHERE bin_id = {$row['bin_id']}";
					$conn->query($sql);
				}
				else{
					$error = true;
				}
			}
			if($error){
				$message .= " However, some related values were not restored.";
			}
			else{
				$message .= " All related values were also restored.";
			}
			break;
		case "COURSE":
			$sql = "SELECT * FROM COURSE WHERE crs_num = '$primarykey'";
			$result = $conn->query($sql);
			if($result->num_rows == 0){
				$sql = "INSERT INTO COURSE VALUES ('$primarykey'";
				foreach($values as $value){
					$sql .= ", '$value'";
				}
				$sql .= ");";
				$conn->query($sql);
			}
			else{
				$sql = "UPDATE COURSE SET ";
				foreach($values as $column=>$value){
					$sql .= "$column = '$value',";
				}
				$sql = substr($sql, 0, -1);
				$sql .= " WHERE crs_num = '$primarykey'";
				$conn->query($sql);
			}
			$sql = "DELETE FROM RECYCLE_BIN WHERE bin_id = '$id'";
			$conn->query($sql);
			$message = "The value was successfully restored.";
			$sql = "SELECT * FROM RECYCLE_BIN WHERE (deleted_with_id = '$id' AND table_name != 'COURSE_TAKEN')";
			$result = $conn->query($sql);
			if($result->num_rows != 0){
				$sql = "DELETE FROM COURSE_REQUIRED WHERE crs_num = '$primarykey'";
				$conn->query($sql);
				$sql = "DELETE FROM PROGRAM_REQUIRED WHERE crs_num = '$primarykey'";
				$conn->query($sql);
				$sql = "DELETE FROM PROGRAM_ELECTIVE WHERE crs_num = '$primarykey'";
				$conn->query($sql);
			}
			while($row = $result->fetch_assoc()){
				$table = $row["table_name"];
				$primarykey = $row["table_primarykey"];
				$values = unserialize($row["table_values"]);
				$sql = "INSERT INTO $table VALUES ('$primarykey'";
				foreach($values as $value){
					$sql .= ",'$value'";
				}
				$sql .= ");";
				$conn->query($sql);
				$sql = "DELETE FROM RECYCLE_BIN WHERE bin_id = '{$row['bin_id']}'";
				$conn->query($sql);
			}
			$sql = "SELECT * FROM RECYCLE_BIN WHERE deleted_with_id = '$id'";
			$result = $conn->query($sql);
			$error = false;
			while($row = $result->fetch_assoc()){
				$primarykey = $row["table_primarykey"];
				$values = unserialize($row["table_values"]);
				$sql = "INSERT INTO COURSE_TAKEN VALUES ('$primarykey'";
				foreach($values as $value){
					if(is_numeric($value)){
						$sql .= ", $value";
					}
					else{
						$sql .= ",'$value'";
					}
				}
				$sql .= ");";
				if($conn->query($sql)){
					$sql = "DELETE FROM RECYCLE_BIN WHERE bin_id = '{$row['bin_id']}'";
					$conn->query($sql);
				}
				else{
					$error = true;
				}
			}
			if($error){
				$message .= " However, some related values were not restored.";
			}
			else{
				$message .= " All related values were also restored.";
			}
			break;
		case "COURSE_REQUIRED":
		case "PROGRAM_REQUIRED":
		case "PROGRAM_ELECTIVE":
			$id = $row["deleted_with_id"];
			$sql = "SELECT * FROM RECYCLE_BIN WHERE deleted_with_id = {$row['deleted_with_id']} AND table_name != 'COURSE_TAKEN'";
			$result = $conn->query($sql);
			$row = $result->fetch_assoc();
			$values = unserialize($row["table_values"]);
			$crs_num = $values["crs_num"];
			$sql = "DELETE FROM COURSE_REQUIRED WHERE crs_num = '$crs_num'";
			$conn->query($sql);
			$sql = "DELETE FROM PROGRAM_REQUIRED WHERE crs_num = '$crs_num'";
			$conn->query($sql);
			$sql = "DELETE FROM PROGRAM_ELECTIVE WHERE crs_num = '$crs_num'";
			$conn->query($sql);
			do{
				$table = $row["table_name"];
				$primarykey = $row["table_primarykey"];
				$values = unserialize($row["table_values"]);
				$sql = "INSERT INTO $table VALUES ('$primarykey'";
				foreach($values as $value){
					$sql .= ", '$value'";
				}
				$sql .= ");";
				if($conn->query($sql)){
					$message = "The value was successfully restored.";
					$sql = "DELETE FROM RECYCLE_BIN WHERE bin_id = {$row['bin_id']}";
					$conn->query($sql);
				}
				else{
					$message = "The value failed to restore. Course number {$values['crs_num']} is missing.";
				}
			} while($row = $result->fetch_assoc());
			break;
		case "COURSE_TAKEN":
			$sql = "INSERT INTO COURSE_TAKEN VALUES ('$primarykey'";
			foreach($values as $value){
				$sql .= ", '$value'";
			}
			$sql .= ");";
			if($conn->query($sql)){
				$message = "The value was successfully restored.";
				$sql = "DELETE FROM RECYCLE_BIN WHERE bin_id = $id";
				$conn->query($sql);
			}
			else{
				$message = "The value failed to restore. Either student number {$values['stu_num']}, course number {$values['crs_num']}, or both are missing.";
			}
			break;
		default: break;
	}
	return $message;
}
	require "../config.php";
	$data = [];
	$id = $_POST["id"];
	$table = $_POST["table"];
	$data['table'] = $table;
	$data['success'] = true;
	$data['message'] = restore($conn, $id);
	echo json_encode($data);
?>