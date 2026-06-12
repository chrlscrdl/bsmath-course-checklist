function showEditForm(column, value){
	$(".modal-form").attr("id", "edit-form");
	$(".modal-form-submit").attr("form", "edit-form");
	$(".modal-form-submit").html("Edit");
	$(".modal-form-submit").show();
	$("h5#modal-label").html("Edit " + column);
	$("#edit-form").load(encodeURI("edit/form.php?column=" + column + "&value=" + value));
}
function update(){
	$("#student-info").load(encodeURI("edit/update.php"));
}
function formHandler(){
	$.ajax({
		type 		: 'POST',
		url			: "edit/function.php",
		data 		: $('form.modal-form').serialize(),
		dataType 	: 'json'
	})
	.done(function(data){
		console.log(data);
		if(data.success){
			$('form').html(data.message);
			$(".modal-form-submit").hide();
			update(data.table);
		}
		else{
			if(data.error){
				$("input#value").addClass('is-invalid');
				$("div#value").append('<div class="invalid-feedback">' + data.error + '</div>');
			}
			else{
				$("input#value").addClass('is-valid');
			}
		}
		return;
	})
	.fail(function(data) {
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
		formHandler();
		event.preventDefault();
	});
});