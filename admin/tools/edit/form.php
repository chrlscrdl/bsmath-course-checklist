<?php
	require "../config.php";
	$table = $_GET["table"];
	$primarykey = $_GET['primarykey'];

?>
<input type="hidden" name="table" value="<?php echo $table; ?>">
<?php
	if(isset($_GET["table2"])){
?>
<input type="hidden" name="table2" value="<?php echo $_GET['table2']; ?>">
<?php
	}
?>
<?php
	switch($table){
		case "STUDENT":
			$sql = "SELECT * FROM STUDENT WHERE stu_num = '$primarykey'";
			$result = $conn->query($sql);
			$row = $result->fetch_assoc();
?>
		
<div class="form-floating mb-3" id="stunum">
    <input type="text" readonly class="form-control" id="stunum" name="stunum" value="<?php echo $row['stu_num']; ?>" placeholder=" ">
    <label for="stunum" class="form-label">Student number</label>
    <div class="valid-feedback">Looks good!</div>
</div>
<div class="form-floating mb-3" id="password">
    <input type="text" class="form-control" id="password" name="password" value="<?php echo $row['stu_password']; ?>" placeholder=" ">
    <label for="password" class="form-label">Password</label>
    <div class="valid-feedback">Looks good!</div>
</div>
<div class="form-floating mb-3" id="lname">
		<input type="text" class="form-control" id="lname" name="lname" value="<?php echo $row['stu_lname']; ?>" placeholder=" ">
	<label for="lname" class="form-label">Last name</label>
	<div class="valid-feedback">Looks good!</div>
</div>
<div class="form-floating mb-3" id="fname">
	<input type="text" class="form-control" id="fname" name="fname" value="<?php echo $row['stu_fname']; ?>" placeholder=" ">
	<label for="fname" class="form-label">First name</label>
	<div class="valid-feedback">Looks good!</div>
</div>
<div class="form-floating mb-3" id="initial">
	<input type="text" class="form-control" id="initial" name="initial" value="<?php echo $row['stu_init']; ?>" placeholder=" ">
	<label for="initial" class="form-label">Middle Initial</label>
	<div class="valid-feedback">Looks good!</div>
</div>
<div class="form-floating mb-3" id="program">
    <input type="text" readonly class="form-control" id="program" name="program" value="<?php echo $row['stu_program']; ?>" placeholder=" ">
	<label for="program" class="form-label">Program</label>
	<div class="valid-feedback">Looks good!</div>
</div>
<?php
			break;
		case "COURSE":
			$sql = "SELECT * FROM COURSE WHERE crs_num = '$primarykey'";
			$result = $conn->query($sql);
			$row = $result->fetch_assoc();
?>
<div class="form-floating mb-3" id="crsnum">
	<input type="text" readonly class="form-control" id="crsnum" name="crsnum" value="<?php echo $row['crs_num']; ?>" placeholder=" ">
	<label for="crsnum" class="form-label">Course number</label>
	<div class="valid-feedback">Looks good!</div>
</div>
<div class="form-floating mb-3" id="crstitle">
	<input type="text" <?php if(isset($_GET["table2"]))echo "readonly";?> class="form-control" id="crstitle" name="crstitle" value="<?php echo $row['crs_title']; ?>" placeholder=" ">
	<label for="crstitle" class="form-label">Course Title</label>
	<div class="valid-feedback">Looks good!</div>
</div>
<div class="form-floating mb-3" id="crsunits">
	<input type="text" <?php if(isset($_GET["table2"]))echo "readonly";?> class="form-control" id="crsunits" name="crsunits" value="<?php echo $row['crs_units']; ?>" placeholder=" ">
	<label for="crsunits" class="form-label">Course Units</label>
	<div class="valid-feedback">Looks good!</div>
</div>
<div class="form-floating mb-3" id="crstype">
	<select select class="form-select" id="crstype" name="crstype" placeholder=" ">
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
			$types = ["Core Course", "Major Course", "Physical Science Course", "NSM GE", "AH GE", "SSP GE", "Elective NSM GE", "Elective SSP GE", "Elective AH GE", "PE", "NSTP", "Legislated Course", "Math Elective", "CMSC Elective", "Free Elective"];
			foreach($types as $type){
?>
		<option value="<?php echo $type;?>" <?php if($type == $crstype) echo "selected";?>><?php echo $type?></option>
<?php
			}
?>
	</select>
	<label for="crstype" class="form-label">Course type</label>
	<div class="valid-feedback">Looks good!</div>
</div>	
<?php
		break;
		case "COURSE_TAKEN":
			$sql = "SELECT * FROM COURSE_TAKEN WHERE crs_taken_id = '$primarykey'";
			$result = $conn->query($sql);
			$row = $result->fetch_assoc();
?>
<input type="hidden" name="crs_taken_id" value="<?php echo $primarykey; ?>" >
<div class="form-floating mb-3" id="stunum">
	<input type="text" readonly class="form-control" id="stunum" name="stunum" value="<?php echo $row["stu_num"]; ?>" placeholder=" ">
	<label for="stunum" class="form-label">Student number</label>
	<div class="valid-feedback">Looks good!</div>
</div>
<div class="form-floating mb-3" id="crsnum">
	<input type="text" readonly class="form-control" id="crsnum" name="crsnum" value="<?php echo $row['crs_num']; ?>" placeholder=" ">
	<label for="crsnum" class="form-label">Course number</label>
	<div class="valid-feedback">Looks good!</div>
</div>
<div class="form-floating mb-3" id="grade">
	<input type="text" class="form-control" id="grade" name="grade" value="<?php echo $row['crs_taken_grade']; ?>" placeholder=" ">
	<label for="grade" class="form-label">Grade</label>
	<div class="valid-feedback">Looks good!</div>
</div>
	<?php
		break;
		default: break;
		}
	?>

