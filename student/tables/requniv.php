<?php
	session_start();
	if(!isset($_SESSION["student_logged_in"]) || $_SESSION["student_logged_in"] != true){
		header("location: /bsmathchecklist/index.php");
		exit;
	}
  require_once "../config.php";
  $student_num = $_SESSION["student_number"];
  $ah = $_SESSION["ah"];
  $nsm = $_SESSION["nsm"];
  $ssp = $_SESSION["ssp"];
  $pe = $_SESSION["pe"];
  $nstp = $_SESSION["nstp"];
  $legislated= $_SESSION["legislated"];

?>

<!DOCTYPE html>
<html lang="en">

<head>
	<link rel="shortcut icon" href="../../img/icons/favicon.ico" />
	<title>Courses Required by the University</title>
	<link href="../../css/app.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW" crossorigin="anonymous"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="function.js"></script>
	<style>
		.dropdown-item:active {
			background-color: #7b1113; 
			color: white;
		}
	</style>
</head>

<body>
	<div class="wrapper">
		<nav id="sidebar" class="sidebar">
			<div class="sidebar-content js-simplebar">
				<a style="text-decoration: none" class="sidebar-brand" href="../index.php">
					<img src="../../img/icons/favicon.ico" width="12.5%">
					<span class="align-middle">University of the Philippines Baguio</span>
				</a>
				<ul class="sidebar-nav">
					<li class="sidebar-item">
						<a style="text-decoration: none" class="sidebar-link" href="../index.php">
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
							<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="showall.php">Show All</a></li>
							<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="course_required.php">Required by University</a></li>
							<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="program_required.php">Required for Program</a></li>
							<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="program_elective.php">Qualified Electives</a></li>
						</ul>
					</li>
					<li class="sidebar-item">
						<a style="text-decoration: none" class="sidebar-link" href="course_taken.php">
	    				<i class="align-middle" data-feather="clipboard"></i> <span class="align-middle">Courses Taken</span>
	  				</a>
	  			</li>
					<li class="sidebar-header">
						Checklist
					</li>
					<li class="sidebar-item active">
						<a style="text-decoration: none" data-target="#forms" data-toggle="collapse" class="sidebar-link collapsed">
							<i class="align-middle" data-feather="check-circle"></i>
							<span class="align-middle">View Checklist</span>
						</a>
						<ul id="forms" class="sidebar-dropdown list-unstyled " data-parent="#sidebar">
							<li class="sidebar-item active"><a style="text-decoration: none" class="sidebar-link" href="requniv.php">Required by University</a></li>
							<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="reqprog.php">Required for Program</a></li>
							<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="eleccourse.php">Elective Courses to Program</a></li>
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
				<div class="position-absolute top-50 start-50 translate-middle">
					<a type="button" id="list" class="btn btn-default" style="background-color: #7b1113; color: white;" onclick="changeDisplay('list')">
						List View
					</a>
					<a type="button" id="categorized" class="btn btn-default" style="border-color: #7b1113; color: #7b1113;" onclick="changeDisplay('categorized')">
						Categorized View
					</a>
				</div>
				<div class="navbar-collapse collapse">
					<ul class="navbar-nav navbar-align">
						<li class="nav-item dropdown">
							<a style="text-decoration: none" class="nav-link d-sm-inline-block" href="#" data-toggle="dropdown">
								<img src="../../img/avatars/studavatar.png" class="avatar img-fluid rounded mr-1" alt="student" />
								<span class="text-dark">Student 
									<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-chevron-down" viewBox="0 0 16 16">
										<path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
									</svg>
								</span>
							</a>
							<div class="dropdown-menu" >
								<a style="text-decoration: none" class="dropdown-item" href="../../logout.php" style="">
									Log out
								</a>
							</div>
						</li>
					</ul>
				</div>
			</nav>
			<main class="content">
				<div class="container-fluid p-0 position-relative">
					
					<div id="list-display">
						<h1 class="h3 mb-3">Courses Required by the University</h1>
						<div class="col-12" >
							<div class="card">
								<table class="table table-striped table-hover">
									<thead>
										<tr>
											<th scope="col" style="width:47%">Course Number</th>
											<th scope="col" style="width:47%">Completed</th>
											<th scope="col">Grade</th>
										</tr>
									</thead>
									<tbody class = "table-contents">
										<?php
											$list = array_merge($ah, $nsm, $ssp, $pe, $nstp, $legislated);
											foreach($list as $value){
										?>
										<tr>
											<th scope="row"><?php echo $value["crs_num"]; ?></th>
											<?php 
													if(isset($value["crs_taken_grade"])){
											?>
											<td>
												<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2" viewBox="0 0 16 16">
													<path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
												</svg>
											</td>
											<td><?php echo $value["crs_taken_grade"];?></td>
											<?php 
												}
												else{
											?>
											<td></td>
											<td></td>
											<?php
												} 
											?>
										</tr>
										<?php
											}
										?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
					<div id="categorized-display">
						<div class="row justify-content-center">
							<div class="col-md-6">
								<h1 class="h4 mb-3">Arts & Humanities GE</h1>
								<div class="card">
									<table class="table table-striped table-hover">
										<thead>
											<tr>
												<th scope="col" style="width:50%">Course Number</th>
												<th scope="col" style="width:45%">Completed</th>
												<th scope="col" style="width:30%">Grade</th>
											</tr>
										</thead>
										<tbody>
											<?php
												foreach($ah as $value){
											?>
											<tr>
												<th scope="row"><?php echo $value["crs_num"]; ?></th>
												
												<?php 
													if(isset($value["crs_taken_grade"])){
												?>
												<td>
													<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2" viewBox="0 0 16 16">
														<path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
													</svg>
												</td>
												<td><?php echo $value["crs_taken_grade"];?></td>
												<?php 
													}
													else{
												?>
												<td></td>
												<td></td>
												<?php
													} 
												?>
											</tr>
											<?php
												}
											?>
										</tbody>
									</table>
								</div>
							</div>
							<div class="col-md-6">
								<h1 class="h4 mb-3">Natural Sciences & Mathematics GE</h1>
								<div class="card">
									<table class="table table-striped table-hover">
										<thead>
											<tr>
												<th scope="col" style="width:50%">Course Number</th>
												<th scope="col" style="width:45%">Completed</th>
												<th scope="col" style="width:30%">Grade</th>
											</tr>
										</thead>
										<tbody>
											<?php
												foreach($nsm as $value){
											?>
											<tr>
												<th scope="row"><?php echo $value["crs_num"]; ?></th>
												
												<?php 
													if(isset($value["crs_taken_grade"])){
												?>
												<td>
													<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2" viewBox="0 0 16 16">
														<path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
													</svg>
												</td>
												<td><?php echo $value["crs_taken_grade"];?></td>
												<?php 
													}
													else{
												?>
												<td></td>
												<td></td>
												<?php
													} 
												?>
											</tr>
											<?php
												}
											?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col-md-6">
								<h1 class="h4 mb-3">Social Sciences & Philosophy GE</h1>
								<div class="card">
									<table class="table table-striped table-hover">
										<thead>
											<tr>
												<th scope="col" style="width:50%">Course Number</th>
												<th scope="col" style="width:45%">Completed</th>
												<th scope="col" style="width:30%">Grade</th>
											</tr>
										</thead>
										<tbody>
											<?php
												foreach($ssp as $value){
											?>
											<tr>
												<th scope="row"><?php echo $value["crs_num"]; ?></th>
												
												<?php 
													if(isset($value["crs_taken_grade"])){
												?>
												<td>
													<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2" viewBox="0 0 16 16">
														<path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
													</svg>
												</td>
												<td><?php echo $value["crs_taken_grade"];?></td>
												<?php 
													}
													else{
												?>
												<td></td>
												<td></td>
												<?php
													} 
												?>
											</tr>
											<?php
												}
											?>
										</tbody>
									</table>
								</div>
							</div>
							<div class="col-md-6">
								<h1 class="h4 mb-3">Physical Education & NSTP</h1>
								<div class="card">
									<table class="table table-striped table-hover">
										<thead>
											<tr>
												<th scope="col" style="width:50%">Course Number</th>
												<th scope="col" style="width:45%">Completed</th>
												<th scope="col" style="width:30%">Grade</th>
											</tr>
										</thead>
										<tbody>
											<?php
												foreach($pe as $value){
											?>
											<tr>
												<th scope="row"><?php echo $value["crs_num"]; ?></th>
												
												<?php 
													if(isset($value["crs_taken_grade"])){
												?>
												<td>
													<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2" viewBox="0 0 16 16">
														<path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
													</svg>
												</td>
												<td><?php echo $value["crs_taken_grade"];?></td>
												<?php 
													}
													else{
												?>
												<td></td>
												<td></td>
												<?php
													} 
												?>
											</tr>
											<?php
												}
											?>
											<?php
												foreach($nstp as $value){
											?>
											<tr>
												<th scope="row"><?php echo $value["crs_num"]; ?></th>
												
												<?php 
													if(isset($value["crs_taken_grade"])){
												?>
												<td>
													<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2" viewBox="0 0 16 16">
														<path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
													</svg>
												</td>
												<td><?php echo $value["crs_taken_grade"];?></td>
												<?php 
													}
													else{
												?>
												<td></td>
												<td></td>
												<?php
													} 
												?>
											</tr>
											<?php
												}
											?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
						<div class="row justify-content-center">
							<div class="col-md-6">
								<h1 class="h4 mb-3">Legislated Course</h1>
								<div class="card">
									<table class="table table-striped table-hover">
										<thead>
											<tr>
												<th scope="col" style="width:50%">Course Number</th>
												<th scope="col" style="width:45%">Completed</th>
												<th scope="col" style="width:30%">Grade</th>
											</tr>
										</thead>
										<tbody>
											<?php
												foreach($legislated as $value){
											?>
											<tr>
												<th scope="row"><?php echo $value["crs_num"]; ?></th>
												
												<?php 
													if(isset($value["crs_taken_grade"])){
												?>
												<td>
													<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2" viewBox="0 0 16 16">
														<path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
													</svg>
												</td>
												<td><?php echo $value["crs_taken_grade"];?></td>
												<?php 
													}
													else{
												?>
												<td></td>
												<td></td>
												<?php
													} 
												?>
											</tr>
											<?php
												}
											?>
										</tbody>
									</table>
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

	<script src="../../js/app.js"></script>
	<script type="text/javascript">$("#categorized-display").hide();</script>

</body>

</html>