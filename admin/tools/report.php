<?php
session_start();
require "config.php";
$stunum = $_GET["stunum"];
$pe = $nstp = $ah = $nsm = $ssp = $legislated = $elective_ah = $elective_nsm = $elective_ssp = $core = $major = $physical_science = $free_elective = $math_elective = $cmsc_elective = [];
$sql = "SELECT * FROM COURSE_REQUIRED LEFT JOIN (SELECT * FROM COURSE_TAKEN WHERE stu_num = '$stunum' AND crs_taken_status = 'Passed') COURSE_TAKEN USING (crs_num) ORDER BY crs_type, crs_num";
$result = $conn->query($sql);
$taken = ["pe"=>0, "nstp"=>0, "ge"=>0, "legislated"=>0, "core"=>0, "major"=>0, "physical_science"=>0, "major_elective"=>0, "free_elective"=>0];
$total = ["pe"=>4, "nstp"=>0, "ge"=>0, "legislated"=>0, "core"=>0, "major"=>0, "physical_science"=>0, "major_elective"=>4, "free_elective"=>3];
while($row = $result->fetch_assoc()){
	switch($row["crs_type"]){
		case "PE":
			if(isset($row["crs_taken_grade"])){
				array_push($pe, $row);
				if($taken["pe"] < $total["pe"]){
					$taken["pe"]++;
				}
			}
			break;
		case "NSTP":
			if(isset($row["crs_taken_grade"])){
				$taken["nstp"]++;
			}
			array_push($nstp, $row);
			$total["nstp"]++;
			break;
		case "AH GE":
			if(isset($row["crs_taken_grade"])){
				$taken["ge"]++;
			}
			$total["ge"]++;
			array_push($ah, $row);
			break;
		case "NSM GE":
			if(isset($row["crs_taken_grade"])){
				$taken["ge"]++;
			}
			$total["ge"]++;
			array_push($nsm, $row);
			break;
		case "SSP GE":
			if(isset($row["crs_taken_grade"])){
				$taken["ge"]++;
			}
			$total["ge"]++;
			array_push($ssp, $row);
			break;
		case "Elective AH GE":
			if(isset($row["crs_taken_status"])){
				array_push($elective_ah, $row);
			}
			break;
		case "Elective NSM GE":
			if(isset($row["crs_taken_status"])){
				array_push($elective_nsm, $row);
			}
			break;
		case "Elective SSP GE":
			if(isset($row["crs_taken_status"])){
				array_push($elective_ssp, $row);
			}
			break;
		case "Legislated Course":
			if(isset($row["crs_taken_grade"])){
				$taken["legislated"]++;
			}
			$total["legislated"]++;
			array_push($legislated, $row);
			break;
		default: break;
	}
}
$taken_id = array_column($elective_ah, "crs_taken_id");
array_multisort($taken_id, SORT_ASC, $elective_ah);
if(($value = array_shift($elective_ah)) != NULL){
	array_push($ah, $value);
	$taken["ge"]++;
	if($taken["free_elective"] + sizeof($elective_ah) > $total["free_elective"]){
		$taken["free_elective"] = $total["free_elective"];
	}
	else{
		$taken["free_elective"] += sizeof($elective_ah);
	}
	foreach($elective_ah as $value){
		array_push($free_elective, $value);
	}
}
$total["ge"]++;
$taken_id = array_column($elective_nsm, "crs_taken_id");
array_multisort($taken_id, SORT_ASC, $elective_nsm);
if(($value = array_shift($elective_nsm)) != NULL){
	array_push($nsm, $value);
	$taken["ge"]++;
	if($taken["free_elective"] + sizeof($elective_nsm) > $total["free_elective"]){
		$taken["free_elective"] = $total["free_elective"];
	}
	else{
		$taken["free_elective"] += sizeof($elective_nsm);
	}
	foreach($elective_nsm as $value){
		array_push($free_elective, $value);
	}
}
else{
	array_push($nsm, ["crs_num"=>"Elective NSM GE", "crs_taken_grade"=>NULL]);
}
$total["ge"]++;
$taken_id = array_column($elective_ssp, "crs_taken_id");
array_multisort($taken_id, SORT_ASC, $elective_ssp);
if(($value = array_shift($elective_ssp)) != NULL){
	array_push($ssp, $value);
	$taken["ge"]++;
	if($taken["free_elective"] + sizeof($elective_ssp) > $total["free_elective"]){
		$taken["free_elective"] = $total["free_elective"];
	}
	else{
		$taken["free_elective"] += sizeof($elective_ssp);
	}
	foreach($elective_ssp as $value){
		array_push($free_elective, $value);
	}
}
else{
	array_push($ssp, ["crs_num"=>"Elective SSP GE", "crs_taken_grade"=>NULL]);
}
$total["ge"]++;
$sql = "SELECT * FROM PROGRAM_REQUIRED LEFT JOIN (SELECT * FROM COURSE_TAKEN WHERE stu_num = '$stunum'AND crs_taken_status = 'Passed') COURSE_TAKEN USING (crs_num) ORDER BY crs_type, crs_num";
$result = $conn->query($sql);
while($row = $result->fetch_assoc()){
	switch($row["crs_type"]){
		case "Core Course":
			if(isset($row["crs_taken_grade"])){
				$taken["core"]++;
			}
			$total["core"]++;
			array_push($core, $row);
			break;
		case "Major Course":
			if(isset($row["crs_taken_grade"])){
				$taken["major"]++;
			}
			$total["major"]++;
			array_push($major, $row);
			break;
		case "Physical Science Course":
			if(isset($row["crs_taken_grade"])){
				$taken["physical_science"]++;
			}
			$total["physical_science"]++;
			array_push($physical_science, $row);
			break;
		default: break;
	}
}
$sql = "SELECT * FROM PROGRAM_ELECTIVE INNER JOIN (SELECT * FROM COURSE_TAKEN WHERE stu_num = '$stunum' AND crs_taken_status = 'Passed')COURSE_TAKEN USING (crs_num) ORDER BY crs_taken_id";
$result = $conn->query($sql);
while($row = $result->fetch_assoc()){
	switch($row["crs_type"]){
		case "Math Elective":
			if(sizeof($math_elective) + sizeof($cmsc_elective) < 4){
				array_push($math_elective, $row);
				$taken["major_elective"]++;
				break;
			}
		case "CMSC Elective":
			if((sizeof($math_elective) + sizeof($cmsc_elective) < 4) && (sizeof($cmsc_elective) == 0)){
				array_push($cmsc_elective, $row);
				$taken["major_elective"]++;
				break;
			}
		case "Free Elective":
			array_push($free_elective, $row);
			if($taken["free_elective"] < $total["free_elective"]){
				$taken["free_elective"]++;
			}
			break;
		default: break;
	}
}
if((sizeof($math_elective) + sizeof($cmsc_elective) < 4) && (sizeof($cmsc_elective) == 0)){
	array_push($cmsc_elective, ["crs_num"=>"Math/CMSC Elective", "crs_taken_grade"=>NULL]);
}
for($i = sizeof($math_elective); $i < 3; $i++){
	$x = $i + 1;
	array_push($math_elective, ["crs_num"=>"Math Elective $x", "crs_taken_grade"=>NULL]);
}
for($i = sizeof($free_elective); $i < 3; $i++){
	$x = $i + 1;
	array_push($free_elective, ["crs_num"=>"Free Elective $x", "crs_taken_grade"=>NULL]);
}
$sql = "SELECT * FROM STUDENT WHERE stu_num = '$stunum'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>
<div class="row p-1">
	<div class="col-md-6">
		<strong>Student Number: <?php echo $stunum; ?></strong></br>
		<strong>Full Name: <?php echo $row["stu_fname"]." ".$row["stu_lname"]; ?></strong>
	</div>
	<div class="col-md-6">
		<strong>GWA: <?php echo $row["stu_gwa"]?></strong>
	</div>
</div>
<h4>Student's Completed Courses</h4>
<div class="row p-1">
	<div class="col-md-4 p-0" style="text-align: right;">
		<span class="align-middle">Core</span>
	</div>
	<div class="col-md-8">
		<div class="progress" style="height: 100%;">
			<div class="progress-bar" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo ($taken["core"]/$total["core"])*100?>%; background-color: #7b1113">
				<span><?php echo $taken["core"]."/".$total["core"]?></span>
			</div>
		</div>
	</div>
</div>
<div class="row p-1">
	<div class="col-md-4 p-0" style="text-align: right;">
		<span class="align-middle">Major</span>
	</div>
	<div class="col-md-8">
		<div class="progress" style="height: 100%;">
			<div class="progress-bar" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo ($taken["major"]/$total["major"])*100?>%; background-color: #7b1113">
				<span><?php echo $taken["major"]."/".$total["major"]?></span>
			</div>
		</div>
	</div>
</div>
<div class="row p-1">
	<div class="col-md-4 p-0" style="text-align: right;">
		<span class="align-middle">Physical Science</span>
	</div>
	<div class="col-md-8">
		<div class="progress" style="height: 100%;">
			<div class="progress-bar" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo ($taken["physical_science"]/$total["physical_science"])*100?>%; background-color: #7b1113">
				<span><?php echo $taken["physical_science"]."/".$total["physical_science"]?></span>
			</div>
		</div>
	</div>
</div>
<div class="row p-1">
	<div class="col-md-4 p-0" style="text-align: right;">
		<span class="align-middle">General Education</span>
	</div>
	<div class="col-md-8">
		<div class="progress" style="height: 100%;">
			<div class="progress-bar" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo ($taken["ge"]/$total["ge"])*100?>%; background-color: #7b1113">
				<span><?php echo $taken["ge"]."/".$total["ge"]?></span>
			</div>
		</div>
	</div>
</div>
<div class="row p-1">
	<div class="col-md-4 p-0" style="text-align: right;">
		<span class="align-middle">Physical Education</span>
	</div>
	<div class="col-md-8">
		<div class="progress" style="height: 100%;">
			<div class="progress-bar" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo ($taken["pe"]/$total["pe"])*100?>%; background-color: #7b1113">
				<span><?php echo $taken["pe"]."/".$total["pe"]?></span>
			</div>
		</div>
	</div>
</div>
<div class="row p-1">
	<div class="col-md-4 p-0" style="text-align: right;">
		<span class="align-middle">National Service Training Program</span>
	</div>
	<div class="col-md-8">
		<div class="progress" style="height: 100%;">
			<div class="progress-bar" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo ($taken["nstp"]/$total["nstp"])*100?>%; background-color: #7b1113">
				<span><?php echo $taken["nstp"]."/".$total["nstp"]?></span>
			</div>
		</div>
	</div>
</div>
<div class="row p-1">
	<div class="col-md-4 p-0" style="text-align: right;">
		<span class="align-middle">Legislated</span>
	</div>
	<div class="col-md-8">
		<div class="progress" style="height: 100%;">
			<div class="progress-bar" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo ($taken["legislated"]/$total["legislated"])*100?>%; background-color: #7b1113">
				<span><?php echo $taken["legislated"]."/".$total["legislated"]?></span>
			</div>
		</div>
	</div>
</div>
<div class="row p-1">
	<div class="col-md-4 p-0" style="text-align: right;">
		<span class="align-middle">Math/CMSC Elective</span>
	</div>
	<div class="col-md-8">
		<div class="progress" style="height: 100%;">
			<div class="progress-bar" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo ($taken["major_elective"]/$total["major_elective"])*100?>%; background-color: #7b1113">
				<span><?php echo $taken["major_elective"]."/".$total["major_elective"]?></span>
			</div>
		</div>
	</div>
</div>
<div class="row p-1">
	<div class="col-md-4 p-0" style="text-align: right;">
		<span class="align-middle">Free Elective</span>
	</div>
	<div class="col-md-8">
		<div class="progress" style="height: 100%;">
			<div class="progress-bar" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo ($taken["free_elective"]/$total["free_elective"])*100?>%; background-color: #7b1113">
				<span><?php echo $taken["free_elective"]."/".$total["free_elective"]?></span>
			</div>
		</div>
	</div>
</div>