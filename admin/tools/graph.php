<?php
	require "config.php";
	$data = [];
	$sql = "SELECT stu_num FROM STUDENT";
	$result = $conn->query($sql);
	$data["total_number"] = $result->num_rows;
	for($i = -6; $i < 1; $i++){
		$year = date("Y") + $i;
		$value["$year"] = 0;
	}
	while($row = $result->fetch_assoc()){
		if($row["stu_num"] >= date("Y") - 6){
			$year = substr($row["stu_num"], 0, 4);
			$value["$year"]++;
		}
	}
	$years = $numbers = [];
	foreach($value as $year=>$number){
		array_push($years, $year);
		array_push($numbers, $number);
	}
	$data["years"] = $years;
	$data['numbers'] = $numbers;
	echo json_encode($data);
?>