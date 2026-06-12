<?php
	require "../config.php";
	$table = $_GET['table'];
	$primarykey = $_GET['primarykey'];
?>
<input type="hidden" name="table" value="<?php echo $table; ?>">
<input type="hidden" name="primarykey" value="<?php echo $primarykey; ?>">
<?php
	if(isset($_GET['table2'])){
?>
<input type="hidden" name="table2" value="<?php echo $_GET['table2']; ?>">
<?php
	}
?>
<div>
	Are you sure you want to delete this data?
</div>
<table class="table">
<?php 
	switch($table){
		case "STUDENT":
			$sql = "SELECT * FROM STUDENT WHERE stu_num = '$primarykey'";
			$result = $conn->query($sql);
			$row = $result->fetch_assoc();
?>
<tr><th scope="row">Student Number</th><td><?php echo $row["stu_num"]; ?></td></tr>
<tr><th scope="row">Last Name</th><td><?php echo $row["stu_lname"]; ?></td></tr>
<tr><th scope="row">First Name</th><td><?php echo $row["stu_fname"]; ?></td></tr>
<tr><th scope="row">Middle Initial</th><td><?php echo $row["stu_init"]; ?></td></tr>
<tr><th scope="row">Program</th><td><?php echo $row["stu_program"]; ?></td></tr>
<tr><th scope="row">GWA</th><td><?php echo $row["stu_gwa"]; ?></td></tr>
<?php
			break;
		case "COURSE":
			$sql = "SELECT * FROM COURSE WHERE crs_num = '$primarykey'";
			$result = $conn->query($sql);
			$row = $result->fetch_assoc();
?>
<tr><th scope="row">Course Number</th><td><?php echo $row["crs_num"]; ?></td></tr>
<tr><th scope="row">Course Title</th><td><?php echo $row["crs_title"]; ?></td></tr>
<tr><th scope="row">Course Units</th><td><?php echo $row["crs_units"]; ?></td></tr>
<?php
			$tables = ["COURSE_REQUIRED", "PROGRAM_REQUIRED", "PROGRAM_ELECTIVE"];
			foreach($tables as $table){
				$sql = "SELECT crs_type FROM $table WHERE crs_num = '$primarykey'";
				$result = $conn->query($sql);
				if($row = $result->fetch_assoc()){
					$crstype = $row["crs_type"];
					break;
				}
			}
?>
<tr><th scope="row">Course Type</th><td><?php echo $crstype; ?></td></tr>

<?php
			break;
		case "COURSE_TAKEN":
			$sql = "SELECT * FROM COURSE_TAKEN WHERE crs_taken_id = '$primarykey'";
			$result = $conn->query($sql);
			$row = $result->fetch_assoc();
?>
<tr><th scope="row">Taken ID</th><td><?php echo $row["crs_taken_id"]; ?></td></tr>
<tr><th scope="row">Student Number</th><td><?php echo $row["stu_num"]; ?></td></tr>
<tr><th scope="row">Course Number</th><td><?php echo $row["crs_num"]; ?></td></tr>
<tr><th scope="row">Grade</th><td><?php echo $row["crs_taken_grade"]; ?></td></tr>
<tr><th scope="row">Status</th><td><?php echo $row["crs_taken_status"]; ?></td></tr>
<?php	
		break;
		default: break;
	}
?>

</table>
<?php
	if(isset($_GET["table2"])){
?>
	<div class="alert alert-danger">
		Warning! This will also delete the record from COURSE table.
	</div>
<?php
	}
?>