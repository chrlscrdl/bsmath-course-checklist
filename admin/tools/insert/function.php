<?php
function chooseCrsTakenStatus($conn, $grade){
	if(is_numeric($grade)){
		if($grade == 5){
			$status = "Failed";
		}
		else if($grade == 4){
			$status = "For removals";
		}
		else{
			$status = "Passed";
		}
	}
	else{
		if($grade == "INC"){
			$status = "Incomplete";
		}
		else if($grade == "DRP" || $grade == "Dropped"){
			$status = "Dropped";
		}
	}
	return $status;
}

function insertCrsType($conn, $crs_num, $crs_type){
	switch($crs_type){
		case "Core Course":
		case "Major Course":
		case "Physical Science Course":
			$sql = "INSERT INTO PROGRAM_REQUIRED (crs_num, crs_type) VALUES ('$crs_num', '$crs_type')";
			$conn->query($sql);
			break;
		case "Elective NSM GE":
		case "Electve SSP GE":
		case "Elective AH GE":
		case "NSM GE":
		case "AH GE":
		case "SSP GE":
		case "Legislated Course":
		case "NSTP":
		case "PE":
			$sql = "INSERT INTO COURSE_REQUIRED (crs_num, crs_type) VALUES ('$crs_num', '$crs_type')";
			$conn->query($sql);
			break;
		case "Math Elective":
		case "CMSC Elective":
		case "Free Elective":
			$sql = "INSERT INTO PROGRAM_ELECTIVE (crs_num, crs_type) VALUES ('$crs_num', '$crs_type')";
			$conn->query($sql);
			break;
		default: break;
	}
}
function updateGWA($conn, $stu_num){
	$sql = "SELECT crs_num, crs_taken_grade, crs_taken_status FROM COURSE_TAKEN WHERE stu_num = '$stu_num'";
	$stu_grade_pts = 0;
	$stu_units_taken = 0;
	$result = $conn->query($sql);
	while($row = $result->fetch_assoc()){
		$crs_num = $row["crs_num"];
		$grade = $row["crs_taken_grade"];
		$status = $row["crs_taken_status"];
		if($status == "Passed" && !($crs_num == "PE 1" || $crs_num == "PE 2" || $crs_num == "PE 3" || $crs_num == "PE 4" || $crs_num == "NSTP 1" || $crs_num == "NSTP 2")){
			$sql = "SELECT crs_units FROM COURSE WHERE crs_num = '$crs_num'";
			$course = ($conn->query($sql))->fetch_assoc();
			$crs_units = $course["crs_units"];
			$stu_grade_pts = $stu_grade_pts + ($crs_units * $grade);
			$stu_units_taken = $stu_units_taken + $crs_units;
		}
	}
	if($stu_grade_pts == 0 && $stu_units_taken == 0){
		$stu_gwa = 0;
	}
	else{
		$stu_gwa = $stu_grade_pts/$stu_units_taken;
	}
	$sql = "UPDATE STUDENT SET stu_gwa = $stu_gwa WHERE stu_num = '$stu_num'";
	$conn->query($sql);
}
function validateInput($conn, $table, &$inputs){
	$errors = [];
	switch($table){
		case "STUDENT":
			if(empty($inputs['stunum'])){
				$errors['stunum'] = "Student number is required.";
			}
			else{
				if(!preg_match("/\d{4}-\d{5}/", $inputs['stunum'])){
					$errors['stunum'] = "Please use the format xxxx-xxxxx (x is any number).";
				}
				else{
					$sql = "SELECT stu_num FROM STUDENT WHERE stu_num = '{$inputs['stunum']}'";
					$result = $conn->query($sql);
					if($result->num_rows != 0){
						$errors['stunum'] = "Student number already exists.";
					}
				}
			}
			if(empty($inputs['password'])){
				$errors['password'] = "Password is required.";
			}
			if(empty($inputs['lname'])){
				$errors['lname'] = "Last name is required.";
			}
			else{
				if (!preg_match("/^[a-zA-Z-' ]*$/", $inputs['lname'])){
					$errors['lname'] = "Only letters are allowed.";
				}
			}
			if(empty($inputs['fname'])){
				$errors['fname'] = "First name is required.";
			}
			else{
				if (!preg_match("/^[a-zA-Z-' ]*$/", $inputs['fname'])){
					$errors['fname'] = "Only letters are allowed.";
				}
			}
			if(!empty($inputs['initial'])){
				if(!preg_match("/[a-zA-Z]/", $inputs['initial'])){
					$errors["initial"] = "Only letters are allowed.";
				}
				else{
					if(strlen($inputs['initial']) > 2){
						$errors["initial"] = "The input is too long.";
					}
					else{
						$inputs['initial'] = strtoupper($inputs['initial']);
					}
				}
			}
			break;
		case "COURSE":
			if(empty($inputs['crsnum'])){
				$errors['crsnum'] = "Course number is required.";
			}
			else{
				$sql = "SELECT crs_num FROM COURSE WHERE crs_num = '{$inputs['crsnum']}'";
				$result = $conn->query($sql);
				if($result->num_rows != 0){
					$errors['crsnum'] = "Course number already exists.";
				}
			}
			if(empty($inputs['crstitle'])){
				$errors['crstitle'] = "Course title is required.";
			}
			else{
				if (!preg_match("/^[a-zA-Z-' ]*$/", $inputs['crstitle'])){
					$errors['crstitle'] = "Only letters are allowed.";
				}
			}
			if(empty($inputs['crsunits'])){
				$errors['crsunits'] = "Course units is required.";
			}
			else{
				if (!is_numeric($inputs['crsunits'])){
					$errors['crsunits'] = "Please input an integer from 1 to 5.";
				}
				else{
					if(!((floor($inputs['crsunits']) == $inputs['crsunits']) && ($inputs['crsunits'] > 0 && $inputs['crsunits'] < 6))){
						$errors['crsunits'] = "Please input an integer from 1 to 5.";
					}
				}
			}
			if($inputs['crstype'] == ""){
				$errors['crstype'] = "Please select a course type.";
			}
			break;
		case "COURSE_TAKEN":
			if(empty($inputs['stunum'])){
				$errors['stunum'] = "Student number is required.";
			}
			else{
				$sql = "SELECT stu_num FROM STUDENT WHERE stu_num = '{$inputs['stunum']}'";
				$result = $conn->query($sql);
				if($result->num_rows == 0){
					$errors['stunum'] = "Student number does not exist.";
				}
			}
			if(empty($inputs['crsnum'])){
				$errors['crsnum'] = "Course number is required.";
			}
			else{
				$sql = "SELECT crs_num FROM COURSE WHERE crs_num = '{$inputs['crsnum']}'";
				$result = $conn->query($sql);
				if($result->num_rows == 0){
					$errors['crsnum'] = "Course number does not exist.";
				}
			}
			if(!(isset($errors['stunum']) || isset($errors['crsnum']))){
				if(!($inputs['crsnum'] == "PE 2" || $inputs['crsnum'] == "PE 3" || $inputs['crsnum'] == "PE 4" || $inputs['crsnum'] == "Math 124" || $inputs['crsnum'] == "Math 137" || $inputs['crsnum'] == "Math 165" || $inputs['crsnum'] == "Math 197")){
					$sql = "SELECT crs_taken_id FROM COURSE_TAKEN WHERE stu_num = '{$inputs['stunum']}' AND crs_num = '{$inputs['crsnum']}' AND crs_taken_status = 'Passed'";
					$result = $conn->query($sql);
					if($result->num_rows != 0){
						$errors['crsnum'] = "Student has already taken this course.";
					}
				}
				
			}
			if(empty($inputs['grade'])){
				$errors['grade'] = "Grade is required.";
			}
			else{
				if(!is_numeric($inputs['grade'])){
					if(strcasecmp($inputs['grade'], "INC") == 0 || strcasecmp($inputs['grade'], "DRP") == 0){
						$inputs['grade'] = strtoupper($inputs['grade']);
					}
					else{
						$errors['grade'] = "Grades should be numerical, INC, or DRP";
					}
				}
				else{
					$x = $inputs['grade'] * 4;
					if(!((floor($x) == $x) && (($x > 3 && $x < 13) || $x == 16 || $x == 20))){
						$errors['grade'] = "Please input a valid grade.";
					}
				}
			}
			break;
		default:
			break;
	}
	return $errors;
}
function insert($conn, $table, $inputs){
	switch($table){
		case "STUDENT":
			$sql = "INSERT INTO STUDENT (stu_num, stu_password, stu_lname, stu_fname, stu_init, stu_program, stu_gwa)
					VALUES (";
			foreach($inputs as $input){
				$sql = $sql . "'" . $input . "'" . ",";
			}
			$sql = substr($sql, 0, -1);
			$sql = $sql . ");";
			$conn->query($sql);
			break;

		case "COURSE":
			$crs_type = $inputs['crstype'];
			unset($inputs['crstype']);
			$crs_num = $inputs['crsnum'];
			$sql = "INSERT INTO COURSE (crs_num, crs_title, crs_units)
					VALUES (";
			foreach($inputs as $input){
				$sql = $sql . "'" . $input . "'" . ",";
			}
			$sql = substr($sql, 0, -1);
			$sql = $sql . ");";
			$conn->query($sql);
			insertCrsType($conn, $crs_num, $crs_type);
			break;

		case "COURSE_TAKEN":
			$stu_num = $inputs['stunum'];
			$crs_num = $inputs['crsnum'];
			$grade = $inputs['grade'];
			$status = chooseCrsTakenStatus($conn, $grade);
			if(!is_numeric($grade)){
				$grade = 0;
			}
			$sql = "INSERT INTO COURSE_TAKEN (stu_num, crs_num, crs_taken_grade, crs_taken_status)
					VALUES (";
			$input_array = [$stu_num, $crs_num, $grade, $status];
			foreach($input_array as $input){
				$sql = $sql . "'$input',";
			}
			$sql = substr($sql, 0, -1);
			$sql = $sql . ");";
			$conn->query($sql);
			updateGWA($conn, $stu_num);
			break;
		default: 
			break;
	}
}


session_start();
require "../config.php";
$inputs = [];
$data = [];
$table = $_POST['table'];
$data['table'] = $table;
switch($table){
	case "STUDENT":
		$inputs['stunum'] 		= trim($_POST['stunum']);
		$inputs['password'] 	= $_POST['password'];
		$inputs['lname'] 		= trim($_POST['lname']);
		$inputs['fname'] 		= trim($_POST['fname']);
		$inputs['initial'] 		= trim($_POST['initial']);
		$inputs['program'] 		= trim($_POST['program']);
		$inputs['gwa'] 			= 0;
		break;
	case "COURSE":
		$inputs['crsnum'] 	= trim($_POST['crsnum']);
		$inputs['crstitle'] = trim($_POST['crstitle']);
		$inputs['crsunits'] = trim($_POST['crsunits']);
		$inputs['crstype'] 	= trim($_POST['crstype']);
		break;
	case "COURSE_TAKEN":
		$inputs['stunum'] 	= trim($_POST['stunum']);
		$inputs['crsnum'] 	= trim($_POST['crsnum']);
		$inputs['grade'] 	= trim($_POST['grade']);
		break;
	default:
		break;
}
$errors = validateInput($conn, $table, $inputs);
if (!empty($errors)) {
	$data['success'] = false;
	$data['errors']  = $errors;
}
else {
	insert($conn, $table, $inputs);
    $data['success'] = true;
    $data['message'] = "The entry was created successfully.";
}
echo json_encode($data);
?>