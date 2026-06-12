<?php
	date_default_timezone_set('Asia/Manila');
	$date = date("Y-m-d H-i-s");
?>
<label for="filename" class="form-label">Please input a filename:</label>
<div class="input-group mb-3" id="filename">
	<input type="text" class="form-control" id="filename" name="filename" value = "<?php echo $date;?>" placeholder=" ">
	<span class="input-group-text" id="basic-addon2">.sql</span>
	<div class="valid-feedback">Looks good!</div>
</div>