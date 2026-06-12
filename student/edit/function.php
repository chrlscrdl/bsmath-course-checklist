<?php
	session_start();
	require "../config.php";
	$stunum = $_SESSION["student_number"];
	$column_name = $_POST["column"];
	$value = ($_POST["value"]);
	switch($column_name){
		case "Password":
			if(empty($value)){
				$error = "Password is required.";
			}
			else{
				$column = "stu_password";
			}
			break;
		case "Last Name":
			if(empty($value)){
				$error = "Last name is required.";
			}
			else{
				if (!preg_match("/^[a-zA-Z-' ]*$/", $value)){
					$error = "Only letters are allowed.";
				}
				else{
					$column = "stu_lname";
				}
			}
			break;
		case "First Name":
			 if(empty($value)){
				$error = "First name is required.";
			}
			else{
				if (!preg_match("/^[a-zA-Z-' ]*$/", $value)){
					$error = "Only letters are allowed.";
				}
				else{
					$column = "stu_fname";
				}
			}
			break;
		case "Middle Initial":
			if(!empty($value)){
				if(!preg_match("/[a-zA-Z]/", $value)){
					$error = "Only letters are allowed.";
				}
				else{
					if(strlen($value) > 2){
						$error = "The middle initial is too long.";
					}
					else{
						$value = strtoupper($value);
						$column = "stu_init";
					}
				}
			}
			else{
				$column = "stu_init";
			}
			break;
		default: break;
	}
	if(isset($error)){
		$data['success'] = false;
		$data['error']  = $error;
	}
	else{
		$sql = "UPDATE STUDENT SET $column = '$value' WHERE stu_num = '$stunum'";
		$conn->query($sql);
		$data['success'] = true;
		$data['message'] = "$column_name was successfully updated.";
	}
	echo json_encode($data);

?>