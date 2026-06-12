<?php
	$table = $_GET["table"];
?>
	<input type="hidden" name="table" value="<?php echo $table; ?>">
<?php
	switch($table){
		case "STUDENT":
?>
		
		<div class="form-floating mb-3" id="stunum">
		    <input type="text" class="form-control" id="stunum" name="stunum" placeholder=" ">
		    <label for="stunum" class="form-label">Student number</label>
		    <div class="valid-feedback">Looks good!</div>
	  	</div>
	  	<div class="form-floating mb-3" id="password">
		    <input type="text" class="form-control" id="password" name="password" placeholder=" ">
		    <label for="password" class="form-label">Password</label>
		    <div class="valid-feedback">Looks good!</div>
	  	</div>
	  	<div class="form-floating mb-3" id="lname">
	  		<input type="text" class="form-control" id="lname" name="lname" placeholder=" ">
	    	<label for="lname" class="form-label">Last name</label>
	    	<div class="valid-feedback">Looks good!</div>
	  	</div>
	  	<div class="form-floating mb-3" id="fname">
	    	<input type="text" class="form-control" id="fname" name="fname" placeholder=" ">
	    	<label for="fname" class="form-label">First name</label>
	    	<div class="valid-feedback">Looks good!</div>
	  	</div>
	  	<div class="form-floating mb-3" id="initial">
	    	<input type="text" class="form-control" id="initial" name="initial" placeholder=" ">
	    	<label for="initial" class="form-label">Middle Initial</label>
	    	<div class="valid-feedback">Looks good!</div>
	  	</div>
		<div class="form-floating mb-3" id="program">
		    <input type="text" readonly class="form-control" id="program" name="program" value="BS Mathematics" placeholder=" ">
	    	<label for="program" class="form-label">Program</label>
	    	<div class="valid-feedback">Looks good!</div>
	  	</div>
<?php
		break;
		case "COURSE":
?>
		<div class="form-floating mb-3" id="crsnum">
	    	<input type="text" class="form-control" id="crsnum" name="crsnum" placeholder=" ">
	    	<label for="crsnum" class="form-label">Course number</label>
	    	<div class="valid-feedback">Looks good!</div>
	  	</div>
	  	<div class="form-floating mb-3" id="crstitle">
	    	<input type="text" class="form-control" id="crstitle" name="crstitle" placeholder=" ">
	    	<label for="crstitle" class="form-label">Course Title</label>
	    	<div class="valid-feedback">Looks good!</div>
	  	</div>
	  	<div class="form-floating mb-3" id="crsunits">
	    	<input type="text" class="form-control" id="crsunits" name="crsunits" placeholder=" ">
	    	<label for="crsunits" class="form-label">Course Units</label>
	    	<div class="valid-feedback">Looks good!</div>
	  	</div>
	  	<div class="form-floating mb-3" id="crstype">
	    	<select select class="form-select" id="crstype" name="crstype" placeholder=" ">
	    		<option value="" selected>Choose a course type:</option>
<?php
			if(isset($_GET["table2"])){
				switch($_GET["table2"]){
					case "PROGRAM_REQUIRED":
						$types = ["Core Course", "Major Course", "Physical Science Course"];
						break;
					case "COURSE_REQUIRED":
						$types = ["NSM GE", "AH GE", "SSP GE", "Elective NSM GE", "Elective SSP GE", "Elective AH GE", "PE", "NSTP", "Legislated Course"];
						break;
					case "PROGRAM_ELECTIVE":
						$types = ["Math Elective", "CMSC Elective", "Free Elective"];
						break;
				}
			}
			else{
				$types = ["Core Course", "Major Course", "Physical Science Course", "NSM GE", "AH GE", "SSP GE", "Elective NSM GE", "Elective SSP GE", "Elective AH GE", "PE", "NSTP", "Legislated Course", "Math Elective", "CMSC Elective", "Free Elective"];
			}
			foreach($types as $type){
?>
				<option value="<?php echo $type;?>"><?php echo $type; ?></option>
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
?>
		<div class="form-floating mb-3" id="stunum">
	    	<input type="text" class="form-control" id="stunum" name="stunum" placeholder=" ">
	    	<label for="stunum" class="form-label">Student number</label>
	    	<div class="valid-feedback">Looks good!</div>
	  	</div>
	  	<div class="form-floating mb-3" id="crsnum">
	    	<input type="text" class="form-control" id="crsnum" name="crsnum" placeholder=" ">
	    	<label for="crsnum" class="form-label">Course number</label>
	    	<div class="valid-feedback">Looks good!</div>
	  	</div>
	  	<div class="form-floating mb-3" id="grade">
	    	<input type="text" class="form-control" id="grade" name="grade" placeholder=" ">
	    	<label for="grade" class="form-label">Grade</label>
	    	<div class="valid-feedback">Looks good!</div>
	  	</div>
	<?php
		break;
		default: break;
		}
	?>

