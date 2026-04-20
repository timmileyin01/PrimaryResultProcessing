<?php
include './constants.php';
include './controllers/students.php';
include './includes/header.php';

$what_page = 'students';

$users = array();


//get the total numbers of rows
if (isset($_POST['search-btn']) || isset($_POST['search-term'])) {
	$start = 0;
	$rows_per_page = 100;
	$search_term = $_POST['search-term'];
	$sql = "SELECT * FROM `students` WHERE `fname` LIKE  '$search_term' OR `mname` LIKE  '$search_term' OR `sname` LIKE  '$search_term' LIMIT $start, $rows_per_page";
	$stmt = $conn->prepare($sql);
	$stmt->execute();
	$records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
	$nr_of_rows = count($records);
} else {
	$start = 0;
	$rows_per_page = 5;
	$sql_row = "SELECT * FROM students";
	$row_record = prepare_sql($sql_row);
	$nr_of_rows = $row_record->num_rows;
}


//calculating number of pages
$pages = ceil($nr_of_rows / $rows_per_page);

//if the user clicks on the pagination buttons a new stating point is set
if (isset($_GET['page-nr'])) {
	$page = $_GET['page-nr'] - 1;
	$start = $page * $rows_per_page;
}


$sql = "SELECT * FROM students LIMIT $start, $rows_per_page";


$stmt = $conn->prepare($sql);
$stmt->execute();
$records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);


$search_te = "";

if (isset($_POST['search-term'])) {
	$search_term = '%' . $_POST['search-term'] . '%';
	$sql = "SELECT * FROM `students` WHERE `sname` LIKE  '$search_term' OR `fname` LIKE  '$search_term' OR `mname` LIKE  '$search_term' LIMIT $start, $rows_per_page";
	$stmt = $conn->prepare($sql);
	$stmt->execute();
	$records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
	$search_te = $_POST['search-term'];
}




if (isset($_GET['page-nr'])) {
	$id_pagination = $_GET['page-nr'];
} else {
	$id_pagination = 1;
}



?>

<body class="students">

	<!-- SIDEBAR -->
	<?php include './includes/sideNav.php'; ?>
	<!-- SIDEBAR -->



	<!-- CONTENT -->
	<section id="content">
		<!-- NAVBAR -->
		<?php include './includes/topNav.php'; ?>
	<!-- nav bar -->

	<!-- MAIN -->
	<main>
		<div class="head-title">
			<div class="left">
				<h1>Manage Students</h1>
				<?php include './includes/messages.php'; ?>
				<ul class="breadcrumb">
					<li>
						<a href="index.php">Dashboard</a>
					</li>
					<li><i class='bx bx-chevron-right'></i></li>
					<li>
						<a class="active" href="#">Manage Students</a>
					</li>
				</ul>
			</div>
			<a href="add-student" class="btn-download">
				<i class='bx bxs-cloud-download'></i>
				<span class="text">Add Student</span>
			</a>
		</div>

		<div class="table-data">
			<div class="order">
				<div class="head">
					<h3>Students</h3>
					<i class='bx bx-search'></i>
					<i class='bx bx-filter'></i>
				</div>
				<table>
					<thead>
						<tr>
							<th>S/N</th>
							<th>Admin No.</th>
							<th>Name</th>
							<th>Gender</th>							
							<th></th>
							<th></th>
							<th></th>
						</tr>
					</thead>
					<tbody>
					<?php $sql = "SELECT * FROM `students`"; 
                $stmt = $conn->prepare($sql);
                $stmt->execute();
                $records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                
                foreach ($records as $key => $row) {
                ?>
						<tr>
							<td><?= $key + 1 ?></td>
							<td><?= $row['matric_id'] ?></td>
							<td>
								<p><?= $row['fname'] .' '. $row['mname'] .' '. $row['sname'] ?></p>
							</td>
							<td><?= $row['gender'] ?></td>
							
							<td>

							<form action="add-result" method="post">
								<input type="hidden" name="res_id" value="<?= $row['id'] ?>">
								<input type="submit" style="cursor: pointer;" class="status process" value="Add Result" name="add-res_id">
							</form>
							</td>
							<td><a href="edit-student?id=<?= $row['id'] ?>" class="status completed">Edit</a></td>
							<td><a href="students?del_id=<?= $row['id'] ?>" class="status pending">Delete</a></td>
						</tr>
						<?php } ?>


					</tbody>
				</table>
			</div>
		</div>
	</main>
	<!-- MAIN -->
</section>
<!-- CONTENT -->


<script src="./assets2/script.js"></script>
	<script src="./assets2/nav-magic.js"></script>
</body>
</html>