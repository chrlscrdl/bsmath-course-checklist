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
	<link rel="shortcut icon" href="../../img/icons/favicon.ico" />
	<title>Students</title>
	<link href="../../css/app.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW" crossorigin="anonymous"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="tools.js"></script>
	<style>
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
					<button type="submit" class="btn btn-default modal-form-submit" style="background-color: #7b1113; color: white"></button>
				</div>
			</div>
		</div>
	</div>
	
	<div class="modal fade" id="report-modal" data-bs-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
		<div class="modal-lg modal-dialog modal-dialog-centered modal-dialog-scrollable">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-report-label"></h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body" id="modal-report">
				
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>
	<div class="wrapper">
		<nav id="sidebar" class="sidebar">
			<div class="sidebar-content js-simplebar">
				<a style="text-decoration: none" class="sidebar-brand" href="../index.php">
					<img src="../../img/icons/favicon.ico" width="12.5%">
					<span class="align-middle">University of the Philippines Baguio</span>
				</a>
        		<ul class="sidebar-nav">
        			<li class="sidebar-item ">
        				<a style="text-decoration: none" class="sidebar-link" href="../index.php">
        					<i data-feather="home"></i></i><span class="align-middle">Home</span>
        				</a>
        			</li>
        			<li class="sidebar-header">Tables</li>
						<li class="sidebar-item active">
							<a style="text-decoration: none" class="sidebar-link" href="students.php">
								<i class="align-middle" data-feather="book-open"></i><span class="align-middle">Students</span>
	            			</a>
						</li>
						<li class="sidebar-item">
							<a style="text-decoration: none" data-target="#types" data-toggle="collapse" class="sidebar-link collapsed">
								<i class="align-middle" data-feather="list"></i> <span class="align-middle">Courses</span>
	            			</a>
							<ul id="types" class="sidebar-dropdown list-unstyled collapse" data-parent="#sidebar">
								<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="showall.php">Show All</a></li>
								<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="requiredcourses.php">Required by University</a></li>
								<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="requiredprograms.php">Required for Program</a></li>
								<li class="sidebar-item"><a style="text-decoration: none" class="sidebar-link" href="electiveprograms.php">Qualified Electives</a></li>
							</ul>
						</li>
						<li class="sidebar-item">
							<a style="text-decoration: none" class="sidebar-link" href="coursestaken.php">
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
							<a style="text-decoration: none" class="sidebar-link" style="text-decoration: none" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showRecoveryForm('STUDENT')">
								<i class="align-middle" data-feather="refresh-ccw"></i> <span class="align-middle">Recover</span>
							</a>
						</li>
						<li class="sidebar-item">
							<a style="text-decoration: none" class="sidebar-link" href="recyclebin.php">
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
								<img src="../../img/avatars/avatar.png" class="avatar img-fluid rounded mr-1" alt="Charles Hall" />
								<span class="text-dark">Admin 
									<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-chevron-down" viewBox="0 0 16 16">
										<path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
									</svg>
								</span>
							</a>
							<div class="dropdown-menu dropdown-menu-right">
								<a style="text-decoration: none" class="dropdown-item" href="../../logout.php">Log out</a>
							</div>
						</li>
					</ul>
				</div>
			</nav>
			<main class="content">
				<div class="container-fluid p-0">
					<h1 class="h3 mb-3">List of Students</h1>
					<div class="col-md-auto">
						<div class="card">
							<table class="table table-striped table-hover table-responsive">
								<thead>
									<tr>
										<th scope="col" style="width:13%">Student Number</th>
										<th scope="col" style="width:16%">Password</th>
										<th scope="col" style="width:16%">Last Name</th>
										<th scope="col" style="width:23%">First Name</th>
										<th scope="col" style="width:10%">Middle Name</th>
										<th scope="col" style="width:12%">Program</th>
										<th scope="col" style="width:5%">GWA</th>
										<th colspan="3">Actions</th>
									</tr>
								</thead>
								<tbody class = "table-contents">
									<?php
										$sql = "SELECT * FROM STUDENT";
										$result = $conn->query($sql);
										while($row = $result->fetch_assoc()){
									?>
									<tr>
										<th scope="row"><?php echo $row["stu_num"]; ?></th>
										<td><?php echo $row["stu_password"]; ?></td>
										<td><?php echo $row["stu_lname"]; ?></td>
										<td><?php echo $row["stu_fname"]; ?></td>
										<td><?php echo $row["stu_init"]; ?></td>
										<td><?php echo $row["stu_program"]; ?></td>
										<td><?php echo $row["stu_gwa"]; ?></td>
										<td>
											<a style="text-decoration: none" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showEditForm('STUDENT', '<?php echo $row["stu_num"]; ?>')">
												<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7b1113" class="bi bi-pencil-fill" viewBox="0 0 16 16">
													<path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11l.178-.178z"/>
												</svg>
											</a>
										</td>
										<td>
											<a style="text-decoration: none" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showDeleteForm('STUDENT', '<?php echo $row["stu_num"]; ?>')">
												<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7b1113" class="bi bi-trash-fill" viewBox="0 0 16 16">
													<path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1H2.5zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5zM8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5zm3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0z"/>
												</svg>
											</a>
										</td>
										<td>
											<a style="text-decoration: none" href="#" data-bs-toggle="modal" data-bs-target="#report-modal" onclick="createReport('<?php echo $row["stu_num"]; ?>')">
												<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7b1113" class="bi bi-clipboard-data" viewBox="0 0 16 16">
													<path d="M4 11a1 1 0 1 1 2 0v1a1 1 0 1 1-2 0v-1zm6-4a1 1 0 1 1 2 0v5a1 1 0 1 1-2 0V7zM7 9a1 1 0 0 1 2 0v3a1 1 0 1 1-2 0V9z"/>
													<path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1z"/>
													<path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5h3zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3z"/>
												</svg>
											</a>
										</td>
									</tr>
									<?php
										}
									?>
									</tbody>
									<tfoot>
										<tr>
											<td class="table-primary" data-bs-toggle="modal" data-bs-target="#modal" colspan="10" style="text-align: center; cursor: pointer; background-color: #7b1113; color: white;" onclick="showInsertForm('STUDENT')">
												<strong>Insert a value...</strong>
											</td>
										</tr>
									</tfoot>
								</table>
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
							<ul class="list-inline">
								<strong>BS Mathematics Checklist</strong>
							</ul>
						</div>
					</div>
				</div>
			</footer>
		</div>
	</div>
	
	<script src="../../js/app.js"></script>
	<script type="text/javascript">
		function createReport(stunum){
			$("#modal-report-label").html("Report for Student " + stunum);
			$("#modal-report").load(encodeURI("../tools/report.php?stunum=" + stunum));
		}
	</script>
</body>
</html>