<?php
	session_start();
	if(!isset($_SESSION["student_logged_in"]) || $_SESSION["student_logged_in"] != true){
		header("location: /bsmathchecklist/index.php");
		exit;
	}
    require "../config.php";
    $student_num = $_SESSION["student_number"];
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<link rel="shortcut icon" href="../img/icons/favicon.ico" />
	<title>Student Page</title>

	<link href="../css/app.css" rel="stylesheet">
	<link href="../css/todo.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW" crossorigin="anonymous"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://cdn.rawgit.com/kimmobrunfeldt/progressbar.js/1.0.1/dist/progressbar.js"></script>
	<script src="edit/edit.js"></script>

	<style>
		* {box-sizing: border-box;} 
		.mySlides {display: none;}
		img {vertical-align: middle;}

		.slideshow-container {
		  max-width: 1000px;
		  position: relative;
		  margin: auto;
		}
		.dropdown-item:active {
			background-color: #7b1113; 
			color: white;
		}

	</style>


</head>

<body>
	<div class="modal fade" id="modal" data-bs-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-label"></h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body" id="modal-body">
					<form action="" class="modal-form"></form>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-default modal-form-submit" style="background-color: #7b1113; color: white;"></button>
				</div>
			</div>
		</div>
	</div>
	<div class="wrapper">
		<nav id="sidebar" class="sidebar">
			<div class="sidebar-content js-simplebar">
				<a style="text-decoration: none" class="sidebar-brand" href="index.php">
					<img src="../img/icons/favicon.ico" width="12.5%">
					<span class="align-middle">University of the Philippines Baguio</span>
				</a>
				<ul class="sidebar-nav">
					<li class="sidebar-item active">
						<a style="text-decoration: none" class="sidebar-link" href="index.php">
							<i data-feather="home"></i>Home
						</a>
					</li>
					<li class="sidebar-header">
						Browse
					</li>
					<li class="sidebar-item">
						<a style="text-decoration: none" data-target="#types" data-toggle="collapse" class="sidebar-link collapsed">
							<i class="align-middle" data-feather="list"></i> <span class="align-middle">Course Information</span>
            			</a>
						<ul id="types" class="sidebar-dropdown list-unstyled collapse" data-parent="#sidebar">
							<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="tables/showall.php">Show All</a></li>
							<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="tables/course_required.php">Required by University</a></li>
							<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="tables/program_required.php">Required for Program</a></li>
							<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="tables/program_elective.php">Qualified Electives</a></li>
						</ul>
						<li class="sidebar-item">
							<a style="text-decoration: none" class="sidebar-link" href="tables/course_taken.php">
	              				<i class="align-middle" data-feather="clipboard"></i> <span class="align-middle">Courses Taken</span>
	            			</a>
	            		</li>
					</li>
					<li class="sidebar-header">
						Checklist
					</li>
					<li class="sidebar-item">
						<a style="text-decoration: none" data-target="#forms" data-toggle="collapse" class="sidebar-link collapsed">
							<i class="align-middle" data-feather="check-circle"></i>
							<span class="align-middle">View Checklist</span>
						</a>
						<ul id="forms" class="sidebar-dropdown list-unstyled collapse " data-parent="#sidebar">
							<li class="sidebar-item">
								<a style="text-decoration: none" class="sidebar-link" href="tables/requniv.php">Required by University</a>
							</li>
							<li class="sidebar-item">
								<a style="text-decoration: none" class="sidebar-link" href="tables/reqprog.php">Required for Program</a>
							</li>
							<li class="sidebar-item">
								<a style="text-decoration: none" class="sidebar-link" href="tables/eleccourse.php">Elective Courses to Program</a>
							</li>
						</ul>
					</li>
				</ul>
			</div>
		</nav>
		<div class="main">
			<nav class="navbar navbar-expand navbar-light navbar-bg">
				<a style="text-decoration: none" class="sidebar-toggle d-flex">
					<i class="hamburger align-self-center"></i>
				</a>
				<div class="navbar-collapse collapse">
					<ul class="navbar-nav navbar-align">
						<li class="nav-item dropdown">
							<a style="text-decoration: none" class="nav-link d-none d-sm-inline-block" href="#" data-toggle="dropdown">
								<img src="../img/avatars/studavatar.png" class="avatar img-fluid rounded mr-1" alt="student" />
								<span class="text-dark">Student 
									<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-chevron-down" viewBox="0 0 16 16">
										<path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
									</svg>
								</span>
							</a>
							<div class="dropdown-menu" >
								<a style="text-decoration: none" class="dropdown-item" href="../logout.php" style="">
									Log out
								</a>
							</div>
						</li>
					</ul>
				</div>
			</nav>
			<main class="content">
				<div class="container-fluid p-0">

					<div class="row mb-2 mb-xl-3">
						<div class="col-auto d-none d-sm-block">
							<h3><strong>Student</strong> Dashboard</h3>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4 d-flex">
							<div class="card flex-fill">
								<div class="card-body" id=student-info>
									<h4>My Profile</h4>
									<?php
										$sql = "SELECT * FROM STUDENT WHERE stu_num = '{$_SESSION['student_number']}'";
										$result = $conn->query($sql);
										$row = $result->fetch_assoc();
									?>
									<table class="table table-striped table-hover">
										<tr>
											<th scope="row">Student Number</th>
											<td><?php echo $row["stu_num"]; ?></td>
											<td></td>
										</tr>
										<tr>
											<th scope="row">Password</th>
											<td><?php echo $row["stu_password"]; ?></td>
											<td>
												<a style="text-decoration: none;" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showEditForm('Password', '<?php echo $row["stu_password"]; ?>')">
													<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7b4413" class="bi bi-pencil-fill" viewBox="0 0 16 16">
														<path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11l.178-.178z"/>
													</svg>
												</a>
											</td>
										</tr>
										<tr>
											<th scope="row">Last Name</th>
											<td><?php echo $row["stu_lname"]; ?></td>
											<td>
												<a style="text-decoration: none;" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showEditForm('Last Name', '<?php echo $row["stu_lname"]; ?>')">
													<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7b4413" class="bi bi-pencil-fill" viewBox="0 0 16 16">
														<path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11l.178-.178z"/>
													</svg>
												</a>
											</td>
										</tr>
										<tr>
											<th scope="row">First Name</th>
											<td><?php echo $row["stu_fname"]; ?></td>
											<td>
												<a style="text-decoration: none;" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showEditForm('First Name', '<?php echo $row["stu_fname"]; ?>')">
													<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7b4413" class="bi bi-pencil-fill" viewBox="0 0 16 16">
														<path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11l.178-.178z"/>
													</svg>
												</a>
											</td>
										</tr>
										<tr>
											<th scope="row">Middle Initial</th>
											<td><?php echo $row["stu_init"]; ?></td>
											<td>
												<a style="text-decoration: none;" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showEditForm('Middle Initial', '<?php echo $row["stu_init"]; ?>')">
													<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7b4413" class="bi bi-pencil-fill" viewBox="0 0 16 16">
														<path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11l.178-.178z"/>
													</svg>
												</a>
											</td>
										</tr>
										<tr>
											<th scope="row">Program</th>
											<td><?php echo $row["stu_program"]; ?></td>
											<td></td>
										</tr>
										<tr>
											<th scope="row">GWA</th>
											<td><?php echo $row["stu_gwa"]; ?></td>
											<td></td>
										</tr>
									</table>
								</div>
							</div>
						</div>
						<div class="col-md-8 d-flex">
							<div class="card flex-fill">
								<div class="card-body ">
									<h4>My Progress</h4>
									<div class="row">
										<div class="col-sm-3" style="text-align: right;">
											<h6>Core</h6>
										</div>
										<div class="col-sm-8">
											<div id="core"></div>
										</div>
										<div class="col-sm-1" style="text-align: left;">
											<h6 id="core"></h6>
										</div>
									</div>
									<div class="row">
										<div class="col-sm-3" style="text-align: right;">
											<h6>Major</h6>
										</div>
										<div class="col-sm-8">
											<div id="major"></div>
										</div>
										<div class="col-sm-1" style="text-align: left;">
											<h6 id="major"></h6>
										</div>
									</div>
									<div class="row">
										<div class="col-sm-3" style="text-align: right;">
											<h6>Physical Science</h6>
										</div>
										<div class="col-sm-8">
											<div id="physical_science"></div>
										</div>
										<div class="col-sm-1" style="text-align: left;">
											<h6 id="physical_science"></h6>
										</div>
									</div>
									<div class="row">
										<div class="col-sm-3" style="text-align: right;">
											<h6>General Education</h6>
										</div>
										<div class="col-sm-8">
											<div id="ge"></div>
										</div>
										<div class="col-sm-1" style="text-align: left;">
											<h6 id="ge"></h6>
										</div>
									</div>
									<div class="row">
										<div class="col-sm-3" style="text-align: right;">
											<h6>Physical Education</h6>
										</div>
										<div class="col-sm-8">
											<div id="pe"></div>
										</div>
										<div class="col-sm-1" style="text-align: left;">
											<h6 id="pe"></h6>
										</div>
									</div>
									<div class="row">
										<div class="col-sm-3" style="text-align: right;">
											<h6>NSTP</h6>
										</div>
										<div class="col-sm-8">
											<div id="nstp"></div>
										</div>
										<div class="col-sm-1" style="text-align: left;">
											<h6 id="nstp"></h6>
										</div>
									</div>
									<div class="row">
										<div class="col-sm-3" style="text-align: right;">
											<h6>Legislated</h6>
										</div>
										<div class="col-sm-8">
											<div id="legislated"></div>
										</div>
										<div class="col-sm-1" style="text-align: left;">
											<h6 id="legislated"></h6>
										</div>
									</div>
									<div class="row">
										<div class="col-sm-3" style="text-align: right;">
											<h6>Math/CMSC Elective</h6>
										</div>
										<div class="col-sm-8">
											<div id="major_elective"></div>
										</div>
										<div class="col-sm-1" style="text-align: left;">
											<h6 id="major_elective"></h6>
										</div>
									</div>
									<div class="row">
										<div class="col-sm-3" style="text-align: right;">
											<h6>Free Elective</h6>
										</div>
										<div class="col-sm-8">
											<div id="free_elective"></div>
										</div>
										<div class="col-sm-1" style="text-align: left;">
											<h6 id="free_elective"></h6>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-12 col-md-6 col-xxl-3 d-flex order-2 order-xxl-3">
						</div>
						<div class="col-6 col-md-6 col-xxl-7 d-flex order-3 order-xxl-2">
							<div class="card flex-fill w-100">
								<div class="todoList">
									<div class="cover-img">
										<div class="cover-inner">
											<h4>To Do List</h4>
										</div>
									</div>
									<div class="content">
										<form class="add">
											<input type="text" name="add" placeholder="Add a task">
											<div class="input-buttons">
												<a style="text-decoration: none" href="#0" class="add-todo">
													<i class="fas fa-plus add"></i>
												</a>
											</div>
										</form>
										<ul class="todos">
											<li>
										        <input type="checkbox" id="todo_1">
										        <label for="todo_1">
										          <span class="check"></span>
										          Check personal information for corrections.
										        </label>
										        <i class="far fa-trash-alt delete"></i>
										      </li>
										      <li>
										        <input type="checkbox" id="todo_2">
										        <label for="todo_2">
										          <span class="check"></span>
										          Double check taken courses grades and status.
										        </label>
										        <i class="far fa-trash-alt delete"></i>
										      </li>
										      <li>
										        <input type="checkbox" id="todo_3">
										        <label for="todo_3">
										          <span class="check"></span>
										          Check progress bar.
										        </label>
										        <i class="far fa-trash-alt delete"></i>
										      </li>
										      <li>
										        <input type="checkbox" id="todo_4">
										        <label for="todo_4">
										          <span class="check"></span>
										          Check calendar for upcoming important events.
										        </label>
										        <i class="far fa-trash-alt delete"></i>
										      </li>
										</ul>
									</div>
								</div>
							</div>
						</div>
						<div class="col-12 col-md-8 col-xxl-5 d-flex order-1 order-xxl-1">
							<div class="card flex-fill">
								<div class="card-body d-flex">
									<div class="align-self-center w-100">
										<div class="chart">
											<div id="datetimepicker-dashboard"></div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-10 col-md-9 col-xxl-8 d-flex order-3 order-xxl-2">
						<div class="card flex-fill">
							<div class="card-body px-4">
								<div class="slideshow-container">
									<div class="mySlides">
										<img src="../img/photos/1.jpg" width="100%" height="100%" object-fit="cover">
									</div>
									<div class="mySlides">
										<img src="../img/photos/2.jpg" width="100%" height="100%" object-fit="cover">
									</div>
									<div class="mySlides">
										<img src="../img/photos/3.jpg" width="100%" height="100%" object-fit="cover">
									</div>
									<div class="mySlides">
										<img src="../img/photos/4.jpg" width="100%" height="100%" object-fit="cover">
									</div>
									<div class="mySlides">
										<img src="../img/photos/6.jpg" width="100%" height="100%" object-fit="cover">
									</div>
									<div class="mySlides">
										<img src="../img/photos/7.jpg" width="100%" height="100%" object-fit="cover">
									</div>
								</div>
								<div style="text-align:center">
									<span class="dot"></span>
									<span class="dot"></span>
									<span class="dot"></span>
									<span class="dot"></span>
									<span class="dot"></span>
									<span class="dot"></span>
								</div>
							</div>
						</div>
					</div>
					<div class="col-12 col-md-6 col-lg-4 order-xxl-2">
						<div class="card">
							<img class="card-img-top" src="../img/photos/8.jpg" alt="Unsplash">
							<div class="card-header">
								<h5 class="card-title mb-0">University of the Philippines Baguio</h5>
							</div>
							<div class="card-body">
								<p class="card-text">The University of the Philippines Baguio, also referred to as UP in the North or UP Baguio, is a public research university located in Baguio City, Philippines. It was established in 1921 through the initiative of UP alumni in Baguio and Benguet and was inaugurated as the UP College of Baguio on April 22, 1961. &copy; Wikipedia</p>
								<a style="text-decoration: none; color:#7b1113;" href="https://web.upb.edu.ph/" class="card-link">Official Website</a>
								<a style="text-decoration: none; color:#7b1113;" href="https://www.facebook.com/OfficialUPB/" class="card-link">University Facebook</a>
								<a style="text-decoration: none; color:#7b1113;" href="https://www.facebook.com/upbcsofficial" class="card-link">College Facebook</a>
							</div>
						</div>
					</div>
				</div>
			</main>
			<footer class="footer">
				<div class="container-fluid">
					<div class="row text-muted">
						<div class="col-6 text-left">
							<p class="mb-0">
								<a style="text-decoration: none" href="https://web.upb.edu.ph/" class="text-muted">
									<strong>University of the Philippines Baguio</strong>
								</a>
							</p>
						</div>
						<div class="col-6 text-right">
							<p class="mb-0">
								<strong>BS Mathematics Checklist</strong>
							</p>	
						</div>
					</div>
				</div>
			</footer>
		</div>
	</div>
	<script>
		document.addEventListener("DOMContentLoaded", function() {
			document.getElementById("datetimepicker-dashboard").flatpickr({
				inline: true,
				prevArrow: "<span class=\"fas fa-chevron-left\" title=\"Previous month\"></span>",
				nextArrow: "<span class=\"fas fa-chevron-right\" title=\"Next month\"></span>",
			});
		});
	</script>
	<script>
		var slideIndex = 0;
		showSlides();
		function showSlides() {
			var i;
			var slides = document.getElementsByClassName("mySlides");
			var dots = document.getElementsByClassName("dot");
			for (i = 0; i < slides.length; i++) {
				slides[i].style.display = "none";
			}
			slideIndex++;
			if (slideIndex > slides.length) {slideIndex = 1}
				for (i = 0; i < dots.length; i++) {
					dots[i].className = dots[i].className.replace(" active", "");
				}
				slides[slideIndex-1].style.display = "block";
				dots[slideIndex-1].className += " active";
				setTimeout(showSlides, 2000); // Change image every 2 seconds
		}
		</script>
		<script src="../js/app.js"></script>
	<script src="../js/todo.js"></script>
		<script type="text/javascript">
			document.addEventListener("DOMContentLoaded", function() {
				loadContents();
			});
			function loadContents(){
				$.ajax({
					type 		: 'POST',
					url			: "progress.php",
					dataType 	: 'json'
				})
				.done(function(data){
					for(var type in data.taken){
						
					}
					new ProgressBar.Line('#core', {
					  strokeWidth: 4,
					  easing: 'easeInOut',
					  duration: 1200,
					  trailColor: '#eee',
					  trailWidth: 1,
					  svgStyle: {width: '100%', height: '100%'},
					  from: {color: '#7b1113'},
					  to: {color: '#014421'},
					  step: (state, bar) => {
					    bar.path.setAttribute('stroke', state.color);
					  }
					}).animate(data.taken.core/data.total.core);
					$("h6#core").html(data.taken.core + "/" + data.total.core);
					new ProgressBar.Line("#major", {
					  strokeWidth: 4,
					  easing: 'easeInOut',
					  duration: 1200,
					  trailColor: '#eee',
					  trailWidth: 1,
					  svgStyle: {width: '100%', height: '100%'},
					  from: {color: '#7b1113'},
					  to: {color: '#014421'},
					  step: (state, bar) => {
					    bar.path.setAttribute('stroke', state.color);
					  }
					}).animate(data.taken.major/data.total.major);
					$("h6#major").html(data.taken.major + "/" + data.total.major);
					new ProgressBar.Line("#physical_science", {
					  strokeWidth: 4,
					  easing: 'easeInOut',
					  duration: 1200,
					  trailColor: '#eee',
					  trailWidth: 1,
					  svgStyle: {width: '100%', height: '100%'},
					  from: {color: '#7b1113'},
					  to: {color: '#014421'},
					  step: (state, bar) => {
					    bar.path.setAttribute('stroke', state.color);
					  }
					}).animate(data.taken.physical_science/data.total.physical_science);
					$("h6#physical_science").html(data.taken.physical_science + "/" + data.total.physical_science);
					new ProgressBar.Line("#ge", {
					  strokeWidth: 4,
					  easing: 'easeInOut',
					  duration: 1200,
					  trailColor: '#eee',
					  trailWidth: 1,
					  svgStyle: {width: '100%', height: '100%'},
					  from: {color: '#7b1113'},
					  to: {color: '#014421'},
					  step: (state, bar) => {
					    bar.path.setAttribute('stroke', state.color);
					  }
					}).animate(data.taken.ge/data.total.ge);
					$("h6#ge").html(data.taken.ge + "/" + data.total.ge);
					new ProgressBar.Line("#pe", {
					  strokeWidth: 4,
					  easing: 'easeInOut',
					  duration: 1200,
					  trailColor: '#eee',
					  trailWidth: 1,
					  svgStyle: {width: '100%', height: '100%'},
					  from: {color: '#7b1113'},
					  to: {color: '#014421'},
					  step: (state, bar) => {
					    bar.path.setAttribute('stroke', state.color);
					  }
					}).animate(data.taken.pe/data.total.pe);
					$("h6#pe").html(data.taken.pe + "/" + data.total.pe);
					new ProgressBar.Line("#nstp", {
					  strokeWidth: 4,
					  easing: 'easeInOut',
					  duration: 1200,
					  trailColor: '#eee',
					  trailWidth: 1,
					  svgStyle: {width: '100%', height: '100%'},
					  from: {color: '#7b1113'},
					  to: {color: '#014421'},
					  step: (state, bar) => {
					    bar.path.setAttribute('stroke', state.color);
					  }
					}).animate(data.taken.nstp/data.total.nstp);
					$("h6#nstp").html(data.taken.nstp + "/" + data.total.nstp);
					new ProgressBar.Line("#legislated", {
					  strokeWidth: 4,
					  easing: 'easeInOut',
					  duration: 1200,
					  trailColor: '#eee',
					  trailWidth: 1,
					  svgStyle: {width: '100%', height: '100%'},
					  from: {color: '#7b1113'},
					  to: {color: '#014421'},
					  step: (state, bar) => {
					    bar.path.setAttribute('stroke', state.color);
					  }
					}).animate(data.taken.legislated/data.total.legislated);
					$("h6#legislated").html(data.taken.legislated + "/" + data.total.legislated);
					new ProgressBar.Line("#major_elective", {
					  strokeWidth: 4,
					  easing: 'easeInOut',
					  duration: 1200,
					  trailColor: '#eee',
					  trailWidth: 1,
					  svgStyle: {width: '100%', height: '100%'},
					  from: {color: '#7b1113'},
					  to: {color: '#014421'},
					  step: (state, bar) => {
					    bar.path.setAttribute('stroke', state.color);
					  }
					}).animate(data.taken.major_elective/data.total.major_elective);
					$("h6#major_elective").html(data.taken.major_elective + "/" + data.total.major_elective);
					new ProgressBar.Line("#free_elective", {
					  strokeWidth: 4,
					  easing: 'easeInOut',
					  duration: 1200,
					  trailColor: '#eee',
					  trailWidth: 1,
					  color: "#7b1113",
					  svgStyle: {width: '100%', height: '100%'},
					  from: {color: '#7b1113'},
					  to: {color: '#014421'},
					  step: (state, bar) => {
					    bar.path.setAttribute('stroke', state.color);
					  }
					}).animate(data.taken.free_elective/data.total.free_elective);
					$("h6#free_elective").html(data.taken.free_elective + "/" + data.total.free_elective);
				})
				.fail(function(data) {
			      //Server failed to respond - Show an error message
			      $("#chartjs-dashboard-line").html('<div class="alert alert-danger">Could not reach server, please try again later.</div>');
			    });
			}
        </script>

	
</body>
</html>