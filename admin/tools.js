function showBackupForm(){
	$(".modal-form").attr("id", "backup-form");
	$(".modal-form-submit").attr("form", "backup-form");
	$(".modal-form-submit").html("Create Backup");
	$(".modal-form-submit").show();
	$("h5#modal-label").html("Data Backup");
	$("#backup-form").load(encodeURI("tools/backup/form.php"));
}
function showRecoveryForm(){
	$(".modal-form").attr("id", "recovery-form");
	$(".modal-form-submit").attr("form", "recovery-form");
	$(".modal-form-submit").html("Recover");
	$(".modal-form-submit").show();
	$("h5#modal-label").html("Data Recovery");
	$("#recovery-form").load(encodeURI("tools/recovery/form.php"));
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
			$(".modal-form-submit").hide();
		}
		else{
			$("input#filename").addClass('is-invalid');
			$("div#filename").append('<div class="invalid-feedback">' + data.errors.filename + '</div>');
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
		$('.invalid-feedback').remove();
		formType = $(this).attr("id");
		switch(formType){
			case "backup-form":
				formHandler("tools/backup/function.php");
				event.preventDefault();
				break;
			case "recovery-form":
				formHandler("tools/recovery/function.php");
				event.preventDefault();
				break;
			default: break;
		}
	});
});
