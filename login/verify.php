<?php
	session_start();
	require "../config.php";

	$admin_username = "admin";
	$admin_password = "1234";
	$username = trim($_POST['username']);
	$password = trim($_POST['password']);
	$errors = [];
	if(empty($username)){
		$errors["username"] = "Username cannot be empty.";
	}
	else{
		if($username == $admin_username){
			if($password == $admin_password){
				$_SESSION["admin_logged_in"] = TRUE;
				$link = "admin/index.php";
			}
			else{
				$errors["password"] = "Password is incorrect!";
			}
		}
		else{
			$sql = "SELECT stu_password FROM STUDENT WHERE stu_num = '$username'";
			$result = $conn -> query($sql);
			if($result->num_rows == 0){
				$errors["username"] = "Student number does not exist.";
			}
			else{
				$row = $result->fetch_assoc();
				if($password == $row["stu_password"]){
					$_SESSION["student_logged_in"] = TRUE;
					$_SESSION["student_number"] = $username;
					$link = "student/index.php";
				}
				else{
					$errors["password"] = "Password is incorrect.";
				}
			}
		}
	}
	if(empty($password)){
		$errors["password"] = "Password cannot be empty.";
	}
	
	
	if(!empty($errors)){
		$data["success"] = false;
		$data["errors"] = $errors;
	}
	else{
		$data["success"] = true;
		$data["link"] = $link;
	}

	echo json_encode($data);
?>