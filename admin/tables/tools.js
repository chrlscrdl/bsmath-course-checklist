function showInsertForm(table1, table2){
	$(".modal-form-submit").attr("form", "insert-form");
	$(".modal-form-submit").html("Insert");
	$(".modal-form-submit").show();
	$(".modal-form").attr("id", "insert-form");
	$("h5#modal-label").html("Insert " + table1 + " Data");
	if(table2 == null){
		$("#insert-form").load(encodeURI("../tools/insert/form.php?table=" + table1));
	}
	else{
		$("#insert-form").load(encodeURI("../tools/insert/form.php?table=" + table1 + "&table2=" + table2));
	}
}
function showDeleteForm(table, primarykey, table2){
	$(".modal-form").attr("id", "delete-form");
	$(".modal-form-submit").attr("form", "delete-form");
	$(".modal-form-submit").html("Delete");
	$(".modal-form-submit").show();
	$("h5#modal-label").html("Delete " + table + " Data");
	if(table2 == null){
		$("#delete-form").load(encodeURI("../tools/delete/form.php?table=" + table + "&primarykey=" + primarykey));
	}
	else{
		$("#delete-form").load(encodeURI("../tools/delete/form.php?table=" + table + "&primarykey=" + primarykey + "&table2=" + table2));
	}
	
}
function showEditForm(table, primarykey, table2){
	$(".modal-form").attr("id", "edit-form");
	$(".modal-form-submit").attr("form", "edit-form");
	$(".modal-form-submit").html("Edit");
	$(".modal-form-submit").show();
	$("h5#modal-label").html("Edit " + table + " Data");
	if(table2 == null){
		$("#edit-form").load(encodeURI("../tools/edit/form.php?table=" + table + "&primarykey=" + primarykey));
	}
	else{
		$("#edit-form").load(encodeURI("../tools/edit/form.php?table=" + table + "&primarykey=" + primarykey + "&table2=" + table2));
	}
}
function update(table, table2){
	if(table2 == null){
		$(".table-contents").load(encodeURI("../tools/update.php?table=" + table));
	}
	else{
		$(".table-contents").load(encodeURI("../tools/update.php?table=" + table + "&table2=" + table2));
	}
}
function showBackupForm(){
	$(".modal-form").attr("id", "backup-form");
	$(".modal-form-submit").attr("form", "backup-form");
	$(".modal-form-submit").html("Create Backup");
	$(".modal-form-submit").show();
	$("h5#modal-label").html("Data Backup");
	$("#backup-form").load(encodeURI("../tools/backup/form.php"));
}
function showRecoveryForm(table, table2){
	$(".modal-form").attr("id", "recovery-form");
	$(".modal-form-submit").attr("form", "recovery-form");
	$(".modal-form-submit").html("Recover Data");
	$(".modal-form-submit").show();
	$("h5#modal-label").html("Data Recovery");
	if(table2 == null){
		$("#recovery-form").load(encodeURI("../tools/recovery/form.php?table=" + table));
	}
	else{
		$("#recovery-form").load(encodeURI("../tools/recovery/form.php?table=" + table + "&table2=" + table2));
	}
}
function showRestoreForm(id){
	$(".modal-form").attr("id", "restore-form");
	$(".modal-form-submit").attr("form", "restore-form");
	$(".modal-form-submit").html("Restore");
	$(".modal-form-submit").show();
	$("h5#modal-label").html("Restore Deleted Values");
	$("#restore-form").load(encodeURI("../tools/restore/form.php?id=" + id));
}
function formHandler(url){
	$.ajax({
		type 		: 'POST',
		url			: url,
		data 		: $('form.modal-form').serialize(),
		dataType 	: 'json'
	})
	.done(function(data){
		if(data.success){
			$('form').html(data.message);
			$(".modal-form-submit").hide();
			if(!data.function){
				if(data.table2){
					update(data.table, data.table2);
				}
				else{
					update(data.table);
				}
			}
		}
		else{
			if(data.errors.filename){
				$("input#filename").addClass('is-invalid');
				$("select#filename").addClass('is-invalid');
				$("div#filename").append('<div class="invalid-feedback">' + data.errors.filename + '</div>');
			}
			switch(data.table){
				case "STUDENT":
					if(data.errors.stunum){
						if(data.errors.stunum != "Edit"){
							$("input#stunum").addClass('is-invalid');
							$("div#stunum").append('<div class="invalid-feedback">' + data.errors.stunum + '</div>');
						}
					}
					else{
						$("input#stunum").addClass('is-valid');
					}
					if(data.errors.password){
						$("input#password").addClass('is-invalid');
						$("div#password").append('<div class="invalid-feedback">' + data.errors.password + '</div>');
					}
					else{
						$("input#password").addClass('is-valid');
					}
					if(data.errors.lname){
						$("input#lname").addClass('is-invalid');
						$("div#lname").append('<div class="invalid-feedback">' + data.errors.lname + '</div>');
					}
					else{
						$("input#lname").addClass('is-valid');
					}
					if(data.errors.fname){
						$("input#fname").addClass('is-invalid');
						$("div#fname").append('<div class="invalid-feedback">' + data.errors.fname + '</div>');
					}
					else{
						$("input#fname").addClass('is-valid');
					}
					if(data.errors.initial){
						$("input#initial").addClass('is-invalid');
						$("div#initial").append('<div class="invalid-feedback">' + data.errors.initial + '</div>');
					}
					else{
						$("input#initial").addClass('is-valid');
					}
					if(data.errors.program){
						$("input#program").addClass('is-invalid');
						$("div#program").append('<div class="invalid-feedback">' + data.errors.program + '</div>');
					}
					else{
						$("input#program").addClass('is-valid');
					}
					break;
				case "COURSE":
					if(data.errors.crsnum){
						if(data.errors.crsnum != "Edit"){
							$("input#crsnum").addClass('is-invalid');
							$("div#crsnum").append('<div class="invalid-feedback">' + data.errors.crsnum + '</div>');
						}
					}
					else{
						$("input#crsnum").addClass('is-valid');
					}
					if(data.errors.crstitle){
						$("input#crstitle").addClass('is-invalid');
						$("div#crstitle").append('<div class="invalid-feedback">' + data.errors.crstitle + '</div>');
					}
					else{
						$("input#crstitle").addClass('is-valid');
					}
					if(data.errors.crsunits){
						$("input#crsunits").addClass('is-invalid');
						$("div#crsunits").append('<div class="invalid-feedback">' + data.errors.crsunits + '</div>');
					}
					else{
						$("input#crsunits").addClass('is-valid');
					}
					if(data.errors.crstype){
						$("select#crstype").addClass('is-invalid');
						$("div#crstype").append('<div class="invalid-feedback">' + data.errors.crstype + '</div>');
					}
					else{
						$("select#crstype").addClass('is-valid');
					}
					break;
				case "COURSE_TAKEN":
					if(data.errors.stunum){
						if(data.errors.stunum != "Edit"){
							$("input#stunum").addClass('is-invalid');
							$("div#stunum").append('<div class="invalid-feedback">' + data.errors.stunum + '</div>');
						}
					}
					else{
						$("input#stunum").addClass('is-valid');
					}
					if(data.errors.crsnum){
						if(data.errors.crsnum != "Edit"){
							$("input#crsnum").addClass('is-invalid');
							$("div#crsnum").append('<div class="invalid-feedback">' + data.errors.crsnum + '</div>');
						}
					}
					else{
						$("input#crsnum").addClass('is-valid');
					}
					if(data.errors.grade){
						$("input#grade").addClass('is-invalid');
						$("div#grade").append('<div class="invalid-feedback">' + data.errors.grade + '</div>');
					}
					else{
						$("input#grade").addClass('is-valid');
					}
					break;
				default: break;
			}
		}
		return;
	})
	.fail(function(data) {
      //Server failed to respond - Show an error message
      $('form').html('<div class="alert alert-danger">Could not reach server, please try again later.</div>');
    });
}


$(document).ready(function(){
	$("form.modal-form").submit(function(event){
		$('.form-control').removeClass("is-valid");
		$('.form-control').removeClass("is-invalid");
		$('.form-select').removeClass("is-valid");
		$('.form-select').removeClass("is-invalid");
		$('.invalid-feedback').remove(); // remove the error texts
		formType = $(this).attr("id");
		switch(formType){
			case "insert-form":
				formHandler("../tools/insert/function.php");
				event.preventDefault();
				break;
			case "delete-form":
				formHandler("../tools/delete/function.php");
				event.preventDefault();
				break;
			case "edit-form":
				formHandler("../tools/edit/function.php");
				event.preventDefault();
				break;
			case "backup-form":
				formHandler("../tools/backup/function.php");
				event.preventDefault();
				break;
			case "recovery-form":
				formHandler("../tools/recovery/function.php");
				event.preventDefault();
				break;
			case "restore-form":
				formHandler("../tools/restore/function.php");
				event.preventDefault();
				break;
			default: break;
		}
	});
});
