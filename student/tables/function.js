function changeDisplay(view){
	if(view == "list"){
		$("#list-display").show();
		$("#categorized-display").hide();
		$("a#list").css({"background-color": "#7b1113", "color": "white"});
		$("a#categorized").css({"border-color": "#7b1113", "color": "#7b1113", "background-color": "white"});
	}
	else{
		$("#list-display").hide();
		$("#categorized-display").show();
		$("a#categorized").css({"background-color": "#7b1113", "color": "white"});
		$("a#list").css({"border-color": "#7b1113", "color": "#7b1113", "background-color": "white"});
	}
}