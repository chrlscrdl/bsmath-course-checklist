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
	<title>Recycle Bin</title>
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
					<button type="submit" class="btn btn-default modal-form-submit" style="background-color: #7b1113; color: white;"></button>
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
						<li class="sidebar-item">
							<a style="text-decoration: none" class="sidebar-link" href="students.php">
								<i class="align-middle" data-feather="book-open"></i><span class="align-middle">Students</span>
	            			</a>
						</li>
						<li class="sidebar-item">
							<a style="text-decoration: none" data-target="#forms" data-toggle="collapse" class="sidebar-link collapsed">
								<i class="align-middle" data-feather="list"></i> <span class="align-middle">Courses</span>
	            			</a>
							<ul id="forms" class="sidebar-dropdown list-unstyled collapse" data-parent="#sidebar">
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
							<a style="text-decoration: none" class="sidebar-link" style="text-decoration: none" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showRecoveryForm('RECYCLE_BIN')">
								<i class="align-middle" data-feather="refresh-ccw"></i> <span class="align-middle">Recover</span>
							</a>
						</li>
						<li class="sidebar-item active">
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
					<h1 class="h3 mb-3">Recycle Bin</h1>
						<div class="col-12">
						<div class="card">
							<table class="table table-striped table-hover">
								<thead>
									<tr>
										<th scope="col" style="width:15%">ID</th>
										<th scope="col" style="width:20%">Date Deleted</th>
										<th scope="col" style="width:20%">Deleted With</th>
										<th scope="col" style="width:20%">Table</th>
										<th scope="col" style="width:20%">Primary Key</th>
										<th scope="col">Actions</th>
									</tr>
								</thead>
								<tbody class="table-contents">
									<?php
										$sql = "SELECT bin_id, deleted_date, deleted_with_id, table_name, table_primarykey FROM RECYCLE_BIN";
										$result = $conn->query($sql);
										while($row = $result->fetch_assoc()){
									?>
									<tr>
										<th scope="row"><?php echo $row["bin_id"];?></th>
										<td><?php echo $row["deleted_date"];?></td>
										<td><?php echo $row["deleted_with_id"];?></td>
										<td><?php echo $row["table_name"];?></td>
										<td><?php echo $row["table_primarykey"];?></td>
										<td>
											<button style="text-decoration: none; background-color: #7b1113; color: white;" class="btn btn-default btn-sm" href="#" data-bs-toggle="modal" data-bs-target="#modal" onclick="showRestoreForm('<?php echo $row["bin_id"];?>');">Restore</button>
										</td>
									</tr>
									<?php
										}
									?>
								</tbody>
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

</body>

</html>