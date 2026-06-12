<?php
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
    $sql = "UPDATE STUDENT SET stu_grade_pts = $stu_grade_pts, stu_units_taken = $stu_units_taken, stu_gwa = $stu_gwa WHERE stu_num = '$stu_num'";
    $conn->query($sql);
}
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

function editCrsType($conn, $crs_num, $crs_type){
    switch($crs_type){
        case "Core Course":
        case "Major Course":
        case "Physical Science Course":
            $sql = "SELECT crs_type FROM PROGRAM_REQUIRED WHERE crs_num = '$crs_num'";
            $result = $conn->query($sql);
            if($result->num_rows != 0){
                $sql = "UPDATE PROGRAM_REQUIRED SET crs_type = '$crs_type'";
                $conn->query($sql);
            }
            else{
                $sql = "DELETE FROM COURSE_REQUIRED WHERE crs_num = '$crs_num'";
                $conn->query($sql);
                $sql = "DELETE FROM PROGRAM_ELECTIVE WHERE crs_num = '$crs_num'";
                $conn->query($sql);
                $sql = "INSERT INTO PROGRAM_REQUIRED (crs_num, crs_type) VALUES ('$crs_num', '$crs_type')";
                $conn->query($sql);
            }
            
            break;
        case "Elective NSM GE":
        case "Electve SSP GE":
        case "Elective AH GE":
            $sql = "SELECT crs_type FROM COURSE_REQUIRED WHERE crs_num = '$crs_num'";
            $result = $conn->query($sql);
            if($result->num_rows != 0){
                $sql = "UPDATE COURSE_REQUIRED SET crs_type = '$crs_type' WHERE crs_num = '$crs_num'";
                $conn->query($sql);
            }
            else{
                $sql = "DELETE FROM PROGRAM_REQUIRED WHERE crs_num = '$crs_num'";
                $conn->query($sql);
                $sql = "INSERT INTO COURSE_REQUIRED (crs_num, crs_type) VALUES ('$crs_num', '$crs_type')";
                $conn->query($sql);
            }
            $sql = "SELECT crs_type FROM PROGRAM_ELECTIVE WHERE (crs_num = '$crs_num'";
            $result = $conn->query($sql);
            if($result->num_rows != 0){
                $sql = "DELETE FROM PROGRAM_ELECTIVE WHERE (crs_num='$crs_num' AND crs_type!='Free Elective')";
                $conn->query($sql);
            }
            else{
                $sql = "INSERT INTO PROGRAM_ELECTIVE (crs_num, crs_type) VALUES ('$crs_num', 'Free Elective')";
                $conn->query($sql);
            }
            break;
        case "NSM GE":
        case "AH GE":
        case "SSP GE":
        case "Legislated Course":
        case "NSTP":
        case "PE":
            $sql = "SELECT crs_type FROM COURSE_REQUIRED WHERE crs_num = '$crs_num'";
            $result = $conn->query($sql);
            if($result->num_rows != 0){
                $sql = "UPDATE COURSE_REQUIRED SET crs_type = '$crs_type' WHERE crs_num = '$crs_num'";
                $conn->query($sql);
            }
            else{
                $sql = "DELETE FROM PROGRAM_REQUIRED WHERE crs_num = '$crs_num'";
                $conn->query($sql);
                $sql = "DELETE FROM PROGRAM_ELECTIVE WHERE crs_num = '$crs_num'";
                $conn->query($sql);
                $sql = "INSERT INTO COURSE_REQUIRED (crs_num, crs_type) VALUES ('$crs_num', '$crs_type')";
                $conn->query($sql);
            }
            break;
        case "Math Elective":
        case "CMSC Elective":
            $sql = "SELECT crs_type FROM PROGRAM_ELECTIVE WHERE crs_num = '$crs_num'";
            $result = $conn->query($sql);
            if($result->num_rows != 0){
                if($result->num_rows > 1){
                    $sql = "UPDATE PROGRAM_ELECTIVE SET crs_type = '$crs_type' WHERE (crs_num = '$crs_num' AND crs_type != 'Free Elective'";
                    $conn->query($sql);
                }
                else{
                    $sql = "DELETE FROM PROGRAM_REQUIRED WHERE crs_num = '$crs_num'";
                    $conn->query($sql);
                    $sql = "DELETE FROM COURSE_REQUIRED WHERE crs_num = '$crs_num'";
                    $conn->query($sql);
                    $sql = "INSERT INTO PROGRAM_ELECTIVE (crs_num, crs_type) VALUES ('$crs_num', '$crs_type')";
                    $conn->query($sql);
                }
            }
            else{
                $sql = "DELETE FROM PROGRAM_REQUIRED WHERE crs_num = '$crs_num'";
                $conn->query($sql);
                $sql = "DELETE FROM COURSE_REQUIRED WHERE crs_num = '$crs_num'";
                $conn->query($sql);
                $sql = "INSERT INTO PROGRAM_ELECTIVE (crs_num, crs_type) VALUES ('$crs_num', '$crs_type')";
                $conn->query($sql);
                $sql = "INSERT INTO PROGRAM_ELECTIVE (crs_num, crs_type) VALUES ('$crs_num', 'Free Elective')";
                $conn->query($sql);
            }
            break;
        case "Free Elective":
            $sql = "DELETE FROM PROGRAM_REQUIRED WHERE crs_num = '$crs_num'";
            $conn->query($sql);
            $sql = "DELETE FROM COURSE_REQUIRED WHERE crs_num = '$crs_num'";
            $conn->query($sql);
            $sql = "DELETE FROM PROGRAM_ELECTIVE WHERE (crs_num = '$crs_num' AND crs_type != '$crs_type')";
            $conn->query($sql);
            $sql = "SELECT crs_type FROM PROGRAM_ELECTIVE WHERE crs_num = '$crs_num'";
            $result = $conn->query($sql);
            if($result->num_rows == 0){
                $sql = "INSERT INTO PROGRAM_ELECTIVE (crs_num, crs_type) VALUES ('$crs_num', 'Free Elective')";
                $conn->query($sql);
            }
            break;
        default: break;
    }
}
function validateInput($conn, $table, $inputs){
    $errors = [];
    switch($table){
        case "STUDENT":
            if(empty($inputs[0])){
                $errors['password'] = "Password is required.";
            }
            if(empty($inputs[1])){
                $errors['lname'] = "Last name is required.";
            }
            else{
                if (!preg_match("/^[a-zA-Z-' ]*$/", $inputs[1])){
                    $errors['lname'] = "Only letters are allowed.";
                }
            }
            if(empty($inputs[2])){
                $errors['fname'] = "First name is required.";
            }
            else{
                if (!preg_match("/^[a-zA-Z-' ]*$/", $inputs[2])){
                    $errors['fname'] = "Only letters are allowed.";
                }
            }
            if(!empty($errors)){
                $errors['stunum'] = "Edit";
            }
            break;
        case "COURSE":
            if(empty($inputs[0])){
                $errors['crstitle'] = "Course title is required.";
            }
            else{
                if (!preg_match("/^[a-zA-Z-' ]*$/", $inputs[0])){
                    $errors['crstitle'] = "Only letters are allowed.";
                }
            }
            if(empty($inputs[1])){
                $errors['crsunits'] = "Course units is required.";
            }
            else{
                if (!is_numeric($inputs[1])){
                    $errors['crsunits'] = "Please input an integer from 1 to 5.";
                }
                else{
                    if(!((floor($inputs[1]) == $inputs[1]) && ($inputs[1] > 0 && $inputs[1] < 6))){
                        $errors['crsunits'] = "Please input an integer from 1 to 5.";
                    }
                }
            }
            if($inputs[2] == ""){
                $errors['crstype'] = "Please select a course type.";
            }
            if(!empty($errors)){
                $errors['crsnum'] = "Edit";
            }
            break;
        case "COURSE_TAKEN":
            if(empty($inputs[0])){
                $errors['grade'] = "Grade is required.";
            }
            else{
                if(!is_numeric($inputs[0])){
                    if(!($inputs[0] == "INC" || $inputs[0] == "DRP"))
                    $errors['grade'] = "Grades should be numerical, INC, or DRP";
                }
                else{
                    $x = $inputs[0] * 4;
                    if(!((floor($x) == $x) && ($x > 3 || $x < 13 || $x == 16 || $x == 20))){
                        $errors['grade'] = "Please input a valid grade.";
                    }
                }
            }
            if(!empty($errors)){
                $errors['stunum'] = "Edit";
                $errors['crsnum'] = "Edit";
            }
            break;
        default:
            break;
    }
    return $errors;
}
function edit($conn, $table, $primarykey, $inputs){
    switch($table){
        case "STUDENT":
            $sql = "UPDATE STUDENT SET ";
            $columns = ["stu_password", "stu_lname", "stu_fname", "stu_init", "stu_program"];
            for($index = 0; $index < 5; $index++){
                $column = $columns[$index];
                $input = $inputs[$index];
                $sql = $sql . $column . " = '$input',";
            }
            $sql = substr($sql, 0, -1);
            $sql = $sql . " WHERE stu_num = '$primarykey'";
            $conn->query($sql);
            break;
        case "COURSE":
            $crs_type = array_pop($inputs);
            $sql = "SELECT crs_units FROM COURSE WHERE crs_num = '$primarykey'";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();
            if($inputs[1] != $row["crs_units"]){
                $sql = "SELECT stu_num FROM COURSE_TAKEN WHERE crs_num = '$primarykey'";
                $result = $conn->query($sql);
                $prev_stu_num = "";
                while($row = $result->fetch_assoc()){
                    $stu_num = $row["stu_num"];
                    if($stu_num != $prev_stu_num){
                        updateGWA($conn, $stu_num);
                        $prev_stu_num = $stu_num;
                    }
                }
            }
            $sql = "SELECT crs_type FROM COURSE_TAKEN WHERE crs_num = '$primarykey'";
            $sql = "UPDATE COURSE SET ";
            $columns = ["crs_title", "crs_units"];
                for($index = 0; $index < 2; $index++){
                $column = $columns[$index];
                $input = $inputs[$index];
                $sql = $sql . "$column  = ";
                if(gettype($input) === "string"){
                    $sql = $sql . "'$input',";
                }
                else{
                    $sql = $sql . "$input ,";
                }
            }
            $sql = substr($sql, 0, -1);
            $sql = $sql . " WHERE crs_num = '$primarykey'";
            $conn->query($sql);
            editCrsType($conn, $primarykey, $crs_type);
            break;
        case "COURSE_TAKEN":
            $stu_num = array_pop($inputs);
            $grade = $inputs[0];
            $status = chooseCrsTakenStatus($conn, $grade);
            array_push($inputs, $status);
            $sql = "UPDATE COURSE_TAKEN SET ";
            $columns = ["crs_taken_grade", "crs_taken_status"];
            for($index = 0; $index < 2; $index++){
                $column = $columns[$index];
                $input = $inputs[$index];
                $sql = $sql . $column . " = ";
                if(gettype($input) === "string"){
                    $sql = $sql . "'" . $input . "',";
                }
                else{
                    $sql = $sql . $input . ",";
                }
            }
            $sql = substr($sql, 0, -1);
            $sql = $sql . " WHERE crs_taken_id = '$primarykey'";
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
        $primarykey = trim($_POST['stunum']);
        array_push($inputs, $_POST['password']);
        array_push($inputs, trim($_POST['lname']));
        array_push($inputs, trim($_POST['fname']));
        array_push($inputs, trim($_POST['initial']));
        array_push($inputs, trim($_POST['program']));
        break;
    case "COURSE":
        $primarykey = trim($_POST['crsnum']);
        array_push($inputs, trim($_POST['crstitle']));
        array_push($inputs, trim($_POST['crsunits']));
        array_push($inputs, trim($_POST['crstype']));
        break;
    case "COURSE_TAKEN":
        $primarykey = $_POST['crs_taken_id'];
        array_push($inputs, trim($_POST['grade']));
        array_push($inputs, trim($_POST['stunum']));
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
    edit($conn, $table, $primarykey, $inputs);
    $data['success'] = true;
    $data['message'] = "The entry was edited successfully.";
}
echo json_encode($data);
?>