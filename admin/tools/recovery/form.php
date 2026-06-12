<?php
if(isset($_GET["table"])){
	$table = $_GET["table"];
}
?>
<input type="hidden" name="table" value="<?php echo $table; ?>">
<?php
	if(isset($_GET["table2"])){
?>
<input type="hidden" name="table" value="<?php echo $_GET["table2"]; ?>">
<?php		
	}
?>
<label for="filename" class="form-label">Please select a backup to restore:</label>
<div class="md-3" id="filename">
	<select select class="form-select" id="filename" name="filename" style="padding-bottom: 0; padding-top: 0;">
		<option value="" selected>Choose a backup:</option>
<?php
$dir = "../../backup/";
if (is_dir($dir)) {
	if ($dh = opendir($dir)) {
		while (($file = readdir($dh)) !== false) {
			$fileInfo = pathinfo($dir.$file);
			if($fileInfo["extension"] == "sql"){
?>
		<option value = "<?php echo $fileInfo['basename']; ?>"><?php echo $fileInfo['basename']; ?></option>
<?php
			}
		}
		closedir($dh);
	}
}
?>
	</select>
	<div class="valid-feedback">Looks good!</div>
</div>