<?php
	$column = $_GET["column"];
	$value = $_GET["value"];
?>
<input type="hidden" name="column" id="column" value="<?php echo $column;?>">
<div class="mb-3" id="value">
	<label for="value" class="form-label">Edit <?php echo $column; ?>:</label>
    <input type="text" class="form-control" id="value" name="value" value="<?php echo $value;?>" placeholder=" ">
    <div class="valid-feedback">Looks good!</div>
</div>