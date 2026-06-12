<?php
function toRecycleBin($conn, $table, $primarykey, $values){
	date_default_timezone_set('Asia/Manila');
	$date = date('Y-m-d');
	switch($table){
		case "STUDENT":
			$sql = "INSERT INTO RECYCLE_BIN (deleted_date, deleted_with_id, table_name, table_primarykey, table_values) VALUES ('$date', 0, '$table', '$primarykey', '$values')";
			$conn->query($sql);
			$bin_id = $conn->insert_id;
			$sql = "SELECT * FROM COURSE_TAKEN WHERE stu_num = '$primarykey'";
			$result = $conn->query($sql);
			while($row = $result->fetch_assoc()){
				$primkey = $row["crs_taken_id"];
				unset($row["crs_taken_id"]);
				$values = serialize($row);
				$sql = "INSERT INTO RECYCLE_BIN (deleted_date, deleted_with_id, table_name, table_primarykey, table_values) VALUES ('$date', $bin_id, 'COURSE_TAKEN', '$primkey', '$values')";
				$conn->query($sql);
			}
			break;
		case "COURSE":
			$sql = "INSERT INTO RECYCLE_BIN (deleted_date, deleted_with_id, table_name, table_primarykey, table_values) VALUES ('$date', 0, '$table', '$primarykey', '$values')";
			$conn->query($sql);
			$bin_id = $conn->insert_id;
			$sql = "SELECT * FROM COURSE_REQUIRED WHERE crs_num = '$primarykey'";
			$result = $conn->query($sql);
			while($row = $result->fetch_assoc()){
				$primkey = $row["crs_required_id"];
				unset($row["crs_required_id"]);
				$values = serialize($row);
				$sql = "INSERT INTO RECYCLE_BIN (deleted_date, deleted_with_id, table_name, table_primarykey, table_values) VALUES ('$date', $bin_id, 'COURSE_REQUIRED', '$primkey', '$values')";
				$conn->query($sql);
			}
			$sql = "SELECT * FROM PROGRAM_REQUIRED WHERE crs_num = '$primarykey'";
			$result = $conn->query($sql);
			while($row = $result->fetch_assoc()){
				$primkey = $row["prgrm_required_id"];
				unset($row["prgrm_required_id"]);
				$values = serialize($row);
				$sql = "INSERT INTO RECYCLE_BIN (deleted_date, deleted_with_id, table_name, table_primarykey, table_values) VALUES ('$date', $bin_id, 'PROGRAM_REQUIRED', '$primkey', '$values')";
				$conn->query($sql);
			}
			$sql = "SELECT * FROM PROGRAM_ELECTIVE WHERE crs_num = '$primarykey'";
			$result = $conn->query($sql);
			while($row = $result->fetch_assoc()){
				$primkey = $row["prgrm_elective_id"];
				unset($row["prgrm_elective_id"]);
				$values = serialize($row);
				$sql = "INSERT INTO RECYCLE_BIN (deleted_date, deleted_with_id, table_name, table_primarykey, table_values) VALUES ('$date', $bin_id, 'PROGRAM_ELECTIVE', '$primkey', '$values')";
				$conn->query($sql);
			}
			$sql = "SELECT * FROM COURSE_TAKEN WHERE crs_num = '$primarykey'";
			$result = $conn->query($sql);
			while($row = $result->fetch_assoc()){
				$primkey = $row["crs_taken_id"];
				unset($row["crs_taken_id"]);
				$values = serialize($row);
				$sql = "INSERT INTO RECYCLE_BIN (deleted_date, deleted_with_id, table_name, table_primarykey, table_values) VALUES ('$date', $bin_id, 'COURSE_TAKEN', '$primkey', '$values')";
				$conn->query($sql);
			}
			break;
		case "COURSE_TAKEN":
			$sql = "INSERT INTO RECYCLE_BIN (deleted_date, deleted_with_id, table_name, table_primarykey, table_values) VALUES ('$date', 0, '$table', '$primarykey', '$values')";
			$conn->query($sql);
			break;
		default: break;
	}
	return;
}

function delete($conn, $table, $primarykey){
	switch($table){
		case "STUDENT":
			$sql = "SELECT stu_password, stu_lname, stu_fname, stu_init, stu_program, stu_gwa FROM STUDENT WHERE stu_num = '$primarykey'";
			$result = $conn->query($sql);
			$row = $result->fetch_assoc();
			$values = serialize($row);
			toRecycleBin($conn, $table, $primarykey, $values);
			$sql = "DELETE FROM STUDENT WHERE stu_num = '$primarykey'";
			$conn->query($sql);
			break;
		case "COURSE":
			$sql = "SELECT crs_title, crs_units FROM COURSE WHERE crs_num = '$primarykey'";
			$result = $conn->query($sql);
			$row = $result->fetch_assoc();
			$values = serialize($row);
			toRecycleBin($conn, $table, $primarykey, $values);
			$sql = "DELETE FROM COURSE WHERE crs_num = '$primarykey'";
			$conn->query($sql);
			break;
		case "COURSE_TAKEN":
			$sql = "SELECT stu_num, crs_num, crs_taken_grade, crs_taken_status FROM COURSE_TAKEN WHERE crs_taken_id = '$primarykey'";
			$result = $conn->query($sql);
			$row = $result->fetch_assoc();
			$values = serialize($row);
			toRecycleBin($conn, $table, $primarykey, $values);
			$sql = "DELETE FROM COURSE_TAKEN WHERE crs_taken_id = '$primarykey'";
			$conn->query($sql);
			break;
	}
	return;
}
require "../config.php";
$table = $_POST["table"];
$primarykey = $_POST["primarykey"];
delete($conn, $table, $primarykey);
if(isset($_POST["table2"])){
	$data['table2'] = $_POST["table2"];
}
$data['table'] = $table;
$data['success'] = true;
$data['message'] = "The entry was deleted successfully.";
echo json_encode($data);
?>