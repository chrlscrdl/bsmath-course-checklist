<?php
function createBackup($conn, $filename){
	$tables = ["STUDENT", "COURSE", "COURSE_REQUIRED", "PROGRAM_ELECTIVE", "PROGRAM_REQUIRED", "COURSE_TAKEN", "RECYCLE_BIN"];
	$return = "";
	foreach($tables as $table){
		$sql = "SHOW CREATE TABLE $table";
		$result = $conn->query($sql);
		$row = $result->fetch_assoc();
		$return .= $row['Create Table'] . ";;\n";
		$sql = "SELECT * FROM $table";
		$result = $conn->query($sql);
		while($row = $result->fetch_assoc()){
			$return .= "INSERT INTO $table VALUES(";
			foreach($row as $value){
				$return .= "'$value',";
			}
			$return = substr($return, 0, -1);
			$return .= ");;\n";
		}
		$return .= "\n\n";
	}
	$var = fopen($filename,"w+");
	fwrite($var,$return);
	fclose($var);
}
require '../config.php';
$errors = [];
if(empty($_POST["filename"])){
	$errors["filename"] = "Please input a filename.";
}
if (!empty($errors)) {
	$data['success'] = false;
	$data['errors']  = $errors;
}
else {
	$dir = "../../backup/";
	$filename = trim($dir. $_POST["filename"]. ".sql");
	createBackup($conn, $filename);
	$data['function'] = "backup";
    $data['success'] = true;
    $data['message'] = "Backup was created successfully.";
}
echo json_encode($data);

?>