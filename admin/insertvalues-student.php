<?php
	require "config.php";
	$add = 15;
	for($i = -6; $i < 1; $i++, $add = 10 + floor(rand(1, 10))){
		$year = date("Y") + $i;
		$initial = 10000;
		for($number = $initial; $number < $initial + $add; $number++){
			$student = $year . "-" . $number;
			$sql = "INSERT INTO STUDENT VALUES ('$student', 'password', 'lname', 'fname', 'init', 'BS Mathematics', 0)";
			if($conn->query($sql)){
				echo "$student Success </br>";
			}
		}
	}
?>