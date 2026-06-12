<?php
	session_start();
	if(!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] != true){
		header("location: /bsmathchecklist/index.php");
		exit;
	}
    require_once "../config.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<link rel="shortcut icon" href="../img/icons/favicon.ico">
	<title>Admin</title>
	
	<link href="../css/app.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW" crossorigin="anonymous"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="tools.js"></script>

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
        					<i data-feather="home"></i><span class="align-middle">Home</span>
        				</a>
        			</li>
        			<li class="sidebar-header">Tables</li>
						<li class="sidebar-item">
							<a style="text-decoration: none" class="sidebar-link" href="tables/students.php">
								<i class="align-middle" data-feather="book-open"></i><span class="align-middle">Students</span>
	            			</a>
						</li>
						<li class="sidebar-item">
							<a style="text-decoration: none" data-target="#types" data-toggle="collapse" class="sidebar-link collapsed">
								<i class="align-middle" data-feather="list"></i> <span class="align-middle">Courses</span>
	            			</a>
							<ul id="types" class="sidebar-dropdown list-unstyled collapse" data-parent="#sidebar">
								<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="tables/showall.php">Show All</a></li>
								<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="tables/requiredcourses.php">Required by University</a></li>
								<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="tables/requiredprograms.php">Required for Program</a></li>
								<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="tables/electiveprograms.php">Qualified Electives</a></li>
							</ul>
						</li>
						<li class="sidebar-item">
							<a style="text-decoration: none" class="sidebar-link" href="tables/coursestaken.php">
	              				<i class="align-middle" data-feather="check-circle"></i> <span class="align-middle">Courses Taken</span>
	            			</a>
	            		</li>
					<li class="sidebar-header">Data</li>
						<li class="sidebar-item">
							<a style="text-decoration: none" class="sidebar-link" style="text-decoration: none" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showBackupForm()">
								<i class="align-middle" data-feather="database"></i> <span class="align-middle">Backup</span>
							</a>
						</li>
						<li class="sidebar-item">
							<a style="text-decoration: none" class="sidebar-link" style="text-decoration: none" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showRecoveryForm()">
								<i class="align-middle" data-feather="refresh-ccw"></i> <span class="align-middle">Recover</span>
							</a>
						</li>
						<li class="sidebar-item">
							<a style="text-decoration: none" class="sidebar-link" href="tables/recyclebin.php">
								<i class="align-middle" data-feather="trash-2"></i> <span class="align-middle">Recycle Bin</span>
							</a>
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
							<a style="text-decoration: none" class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-toggle="dropdown">
							<i class="align-middle" data-feather="settings"></i>
							</a>
							<a style="text-decoration: none" class="nav-link d-none d-sm-inline-block" href="#" data-toggle="dropdown">
								<img src="../img/avatars/avatar.png" class="avatar img-fluid rounded mr-1" alt="Charles Hall" />
								<span class="text-dark">Admin 
									<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-chevron-down" viewBox="0 0 16 16">
										<path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
									</svg>
								</span>
							</a>
							<div class="dropdown-menu dropdown-menu-right">
								<a style="text-decoration: none" class="dropdown-item" href="../logout.php">Log out</a>
							</div>
						</li>
					</ul>
				</div>
			</nav>
			<main class="content">
				<div class="container-fluid p-0">

					<div class="row mb-2 mb-xl-3">
						<div class="col-auto d-none d-sm-block">
							<h3><strong>Admin</strong> Dashboard</h3>
						</div>

						
					</div>
					<div class="row">
						<div class="col-xl-6 col-xxl-5 d-flex">
							<div class="w-100">
								<div class="row">
									<div class="col-sm-6">
										<div class="card">
											<div class="card-body">
												<h5 class="card-title mb-4">BS Math Students</h5>
												<h1 class="mt-1 mb-3" id="total-students"></h1>
												<div class="mb-1">
													<span class="text-success" id="current-students"> <i class="mdi mdi-arrow-bottom-right"></i></span>
													<span class="text-muted">enrolled this Academic Year</span>
												</div>
											</div>
										</div>
										<div class="card">
											<div class="card-body">
												<h5 class="card-title mb-4">Students in University of the Philippines Baguio</h5>
												<h1 class="mt-1 mb-3">1,802</h1>
												<div class="mb-1">
													<span class="text-muted">Academic Year 2019-2020</span>
												</div>
											</div>
										</div>
									</div>
									<div class="col-sm-6">
										<div class="card">
											<div class="card-body">
												<h5 class="card-title mb-4">Total Number of Units</h5>
												<h1 class="mt-1 mb-3">135 units</h1>
												<div class="mb-1">
													<span class="text-muted">to finish a Bachelor's degree in Math</span>
												</div>
											</div>
										</div>
										<div class="card">
											<div class="card-body">
												<h5 class="card-title mb-4">Courses</h5>
												<h1 class="mt-1 mb-3">122</h1>
												<div class="mb-1">
													
													<span class="text-muted">available for BS Mathematics students to take</span>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="col-xl-6 col-xxl-7">
							<div class="card flex-fill w-100">
								<div class="card-header">

									<h5 class="card-title mb-0">Number of BS Math Students through the Years</h5>
								</div>
								<div class="card-body py-3">
									<div class="chart chart-sm">
										<canvas id="chartjs-dashboard-line"></canvas>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="row">
						
						<div class="col-12 col-md-6 col-xxl-3 d-flex order-2 order-xxl-3">
							<div class="card flex-fill w-100">
								<div class="card-header">

									<h5 class="card-title mb-0">UP Students per College</h5>
								</div>
								<div class="card-body d-flex">
									<div class="align-self-center w-100">
										<div class="py-3">
											<div class="chart chart-xs">
												<canvas id="chartjs-dashboard-pie"></canvas>
											</div>
										</div>

										<table class="table mb-0">
											<tbody>
												<tr>
													<td>College of Science</td>
													<td class="text-right">1250</td>
												</tr>
												<tr>
													<td>College of Social Science</td>
													<td class="text-right">750</td>
												</tr>
												<tr>
													<td>College of Arts and Communication</td>
													<td class="text-right">800</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
						<div class="col-12 col-md-12 col-xxl-6 d-flex order-3 order-xxl-2">
							<div class="card flex-fill w-100">
							
								<div class="card-body px-4">
									<br>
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
										<img src="../img/photos/5.jpg" width="100%" height="100%" object-fit="cover">
									</div>
									<div class="mySlides">
										<img src="../img/photos/6.jpg" width="100%" height="100%" object-fit="cover">
									</div>
									<div class="mySlides">
										<img src="../img/photos/7.jpg" width="100%" height="100%" object-fit="cover">
									</div>
									<div class="mySlides">
										<img src="../img/photos/8.jpg" width="100%" height="100%" object-fit="cover">
									</div>
									</div>

									<div style="text-align:center">
									  <span class="dot"></span> 
									  <span class="dot"></span> 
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
						<div class="col-12 col-md-6 col-xxl-3 d-flex order-1 order-xxl-1">
							<div class="card flex-fill">
								<div class="card-header">

									<h5 class="card-title mb-0">Calendar</h5>
								</div>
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

					
			</main>

			<footer class="footer">
				<div class="container-fluid">
					<div class="row text-muted">
						<div class="col-6 text-left">
							<p class="mb-0">
								<a style="text-decoration: none" href="https://web.upb.edu.ph/" class="text-muted"><strong>University of the Philippines Baguio</strong></a>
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

	<script src="../js/app.js"></script>

	<script>
		document.addEventListener("DOMContentLoaded", function() {
			loadContents();
		});
		function loadContents(){
			$.ajax({
				type 		: 'POST',
				url			: "tools/graph.php",
				dataType 	: 'json'
			})
			.done(function(data){
				console.log(data);
				var ctx = document.getElementById("chartjs-dashboard-line").getContext("2d");
				var gradient = ctx.createLinearGradient(0, 0, 0, 250);
				gradient.addColorStop(0, "rgba(123, 17, 19, 255)");
				gradient.addColorStop(1, "rgba(1, 104, 33, 255)");
		        var graphTarget = $("#chartjs-dashboard-line");
		        new Chart($("#chartjs-dashboard-line"), {
		            type: 'bar',
		            data: {
				        labels: data.years,
				        datasets: [
				            {
				                label: "Number of Students",
								fill: true,
								backgroundColor: gradient,
								borderColor: window.theme.primary,
				                data: data.numbers
				            }
				        ]
				    },
		            options: {
						maintainAspectRatio: false,
						legend: {
							display: false
						},
						tooltips: {
							intersect: false
						},
						hover: {
							intersect: true
						},
						plugins: {
							filler: {
								propagate: false
							}
						},
						scales: {
							xAxes: [{
								reverse: true,
								gridLines: {
									color: "rgba(0,0,0,0.0)"
								}
							}],
							yAxes: [{
								ticks: {
									stepSize: 1000
								},
								display: true,
								borderDash: [3, 3],
								gridLines: {
									color: "rgba(0,0,0,0.0)"
								}
							}]
						}
					}
		        });
		        $("#total-students").html(data.total_number);
		        $("span#current-students").append("+" + data.numbers[data.numbers.length-1]);

			})
			.fail(function(data) {
		      //Server failed to respond - Show an error message
		      $("#chartjs-dashboard-line").html('<div class="alert alert-danger">Could not reach server, please try again later.</div>');
		    });
		}
		
	</script>
	<script>
		document.addEventListener("DOMContentLoaded", function() {
			// Pie chart
			new Chart(document.getElementById("chartjs-dashboard-pie"), {
				type: "pie",
				data: {
					labels: ["Science", "Social Science", "Arts and Communication"],
					datasets: [{
						data: [1250, 750, 800],
						backgroundColor: [
							window.theme.primary,
							window.theme.warning,
							window.theme.danger
						],
						borderWidth: 5
					}]
				},
				options: {
					responsive: !window.MSInputMethodContext,
					maintainAspectRatio: false,
					legend: {
						display: false
					},
					cutoutPercentage: 75
				}
			});
		});
	</script>
	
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

</body>

</html>