<?php

include './constants.php';
include './controllers/staff.php';
include './includes/header.php';

$search_te = "";


$percentages = "SELECT * FROM percentage ORDER BY position";
$stmt001 = $conn->prepare($percentages);
$stmt001->execute();
$records001 = $stmt001->get_result()->fetch_all(MYSQLI_ASSOC);





$sql1_row = "SELECT * FROM results";
$row1_record = prepare_sql($sql1_row);
$nr1_of_rows = $row1_record->num_rows;

$sql2_row = "SELECT * FROM students";
$row2_record = prepare_sql($sql2_row);
$nr2_of_rows = $row2_record->num_rows;

$sql3_row = "SELECT * FROM staff";
$row3_record = prepare_sql($sql3_row);
$nr3_of_rows = $row3_record->num_rows;

$sql4_row = "SELECT * FROM subjects";
$row4_record = prepare_sql($sql4_row);
$nr4_of_rows = $row4_record->num_rows;



?>

<body class="dashboard">

	<!-- SIDEBAR -->
	<?php include './includes/sideNav.php'; ?>

	<!-- SIDEBAR -->



	<!-- CONTENT -->
	<section id="content">

		<!-- nav bar -->
		<?php include 'includes/topNav.php'; ?>
		<!-- nav bar -->

		<!-- MAIN -->
		<main>
			<div class="head-title">
				<div class="left">
					<h1>Dashboard</h1>
					<?php include './includes/messages.php'; ?>
					<ul class="breadcrumb">
						<li>
							<a href="index.php">Dashboard</a>
						</li>
						<li><i class='bx bx-chevron-right'></i></li>
						<li>
							<a class="active" href="index.php">Home</a>
						</li>
					</ul>
				</div>
			</div>

			<ul class="box-info">
				<li>
					<i class='bx bxs-calendar-check'></i>
					<span class="text">
						<h3><?= $nr1_of_rows ?></h3>
						<p>Results</p>
					</span>
				</li>
				<li>
					<i class='bx bxs-group'></i>
					<span class="text">
						<h3><?= $nr2_of_rows ?></h3>
						<p>Students</p>
					</span>
				</li>
				<li>
					<i class='bx bxs-dollar-circle'></i>
					<span class="text">
						<h3><?= $nr4_of_rows ?></h3>
						<p>Subjects</p>
					</span>
				</li>
			</ul>




			<div class="table-data">
				<div class="order">
					<div class="head">
						<h3>Results</h3>
						<i class='bx bx-search'></i>
						<i class='bx bx-filter'></i>
					</div>
					<table>
						<thead>
							<tr>
								<th>S/N</th>
								<th>Admin No.</th>
								<th>Student Name</th>
								
								<th>Percentage</th>
								<th>Position</th>

							</tr>
						</thead>
						<tbody>
							<?php

							foreach ($records001 as $key => $row) {
							?>

								<tr>
									<td><?= $key + 1 ?></td>
									<td><?= $row['admin_no'] ?></td>
									<td><?php $student_n = selectOne('students', ['admin_no' => $row['admin_no']]);
									
									echo $student_n['sname'] . ' ' . $student_n['fname'];
									
									
									?></td>
									
									<td><?= $row['percentage'] ?></td>
									<td><?= $row['position'] ?></td>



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