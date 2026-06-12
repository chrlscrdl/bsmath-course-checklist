<?php
function recoverData($conn, $filename){
	$sql = "DROP DATABASE DBMath";
	$conn->query($sql);
	$sql = "CREATE DATABASE DBMath";
	$conn->query($sql);
	$conn = new mysqli("localhost", "root", "", "DBMath");
	$file = fopen($filename, "r+");
	$contents = fread($file, filesize($filename));
	$queries = explode(';;',$contents);
	foreach($queries as $query){
		$conn->query($query);
	}
	fclose($file);
}
require '../config.php';
$errors = [];
if(empty($_POST["filename"])){
	$errors["filename"] = "Please select a file.";
}
if (!empty($errors)) {
	$data['success'] = false;
	$data['errors']  = $errors;
}
else {
	$dir = "../../backup/";
	date_default_timezone_set('Asia/Manila');
	$date = date("Y-m-d H-i-s");
	$filename = trim($dir. $_POST["filename"]);
	recoverData($conn, $filename);
	$data['table'] = $_POST['table'];
	if(isset($_POST['table2'])){
		$data['table2'] = $_POST['table2'];
	}
    $data['success'] = true;
    $data['message'] = "Data from backup were recovered successfully.";
}
echo json_encode($data);
?>