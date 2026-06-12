function showInsertForm(table){
	$(".modal-form-submit").attr("form", "insert-form");
	$(".modal-form-submit").html("Insert");
	$(".modal-form").attr("id", "insert-form");
	$("h5#modal-label").html("Insert " + table + " Data")
	$("#insert-form").load(encodeURI("tools/insert/form.php?table=" + table));
}
function showDeleteForm(table, primarykey){
	$(".modal-form").attr("id", "delete-form");
	$(".modal-form-submit").attr("form", "delete-form");
	$(".modal-form-submit").html("Delete");
	$("h5#modal-label").html("Delete " + table + " Data")
	$("#delete-form").load(encodeURI("tools/delete/form.php?table=" + table + "&primarykey=" + primarykey));
}
function showEditForm(table, primarykey){
	$(".modal-form").attr("id", "edit-form");
	$(".modal-form-submit").attr("form", "edit-form");
	$(".modal-form-submit").html("Edit");
	$("h5#modal-label").html("Edit " + table + " Data")
	$("#edit-form").load(encodeURI("tools/edit/form.php?table=" + table + "&primarykey=" + primarykey));
}
function resetForm(){
	$(".modal-form").removeClass("insert-form");
	$(".modal-form").removeClass("delete-form");
	$(".modal-form").removeClass("edit-form");
}
function formHandler(url){
	$.ajax({
		type 		: 'POST',
		url			: url,
		data 		: $('form.modal-form').serialize(),
		dataType 	: 'json'
	})
	.done(function(data){
		console.log(data);
		if(data.success){
			$('form').html(data.message);
		}
		else{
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
						$("input#crsnum").addClass('is-invalid');
						$("div#crsnum").append('<div class="invalid-feedback">' + data.errors.crsnum + '</div>');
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
      $('form').append('<div class="alert alert-danger">Could not reach server, please try again later.</div>');
    });
}

function deleteHandler(url){
	$.ajax({
		type 		: 'POST',
		url			: url,
		data 		: $('form.modal-form').serialize(),
		dataType 	: 'json'
	})
	.done(function(data){
		console.log(data);
		$('form.modal-form').html(data.message);
	})
	.fail(function(data) {
      //Server failed to respond - Show an error message
      $('form.modal-form').append('<div class="alert alert-danger">Could not reach server, please try again later.</div>');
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
				formHandler("tools/insert/function.php");
				event.preventDefault();
				break;
			case "delete-form":
				formHandler("tools/delete/function.php");
				event.preventDefault();
				break;
			case "edit-form":
				formHandler("tools/edit/function.php");
				event.preventDefault();
				break;
			default: break;
		}
	});
});
