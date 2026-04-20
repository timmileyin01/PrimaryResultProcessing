<?php

include './constants.php';
include './controllers/results.php';
include './includes/header.php';

$what_page = 'results';



/*
foreach ($records001 as $key => $value) {
	$admin_no = $value['admin_no'];
	$position = $value['rank'];

	$percent_update = "UPDATE `percentage` SET `position`= $position WHERE `admin_no` = $admin_no";
            $exec = $conn->query($percent_update);
}*/
        

$search_te = "";


$lessons = array();

//get the total numbers of rows
if (isset($_POST['search-btn']) || isset($_POST['search-term'])) {
	$start = 0;
	$rows_per_page = 20;
	$search_term = $_POST['search-term'];
	$sql = "SELECT * FROM `results` WHERE `admin_no` LIKE  '$search_term' OR `student_name` LIKE  '$search_term' ORDER BY `id` DESC LIMIT $start, $rows_per_page";
	$stmt = $conn->prepare($sql);
	$stmt->execute();
	$records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
	$nr_of_rows = count($records);
} else {
	$start = 0;
	$rows_per_page = 20;
	$sql_row = "SELECT * FROM results ORDER BY `id` DESC";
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


$sql = "SELECT * FROM results ORDER BY `id` DESC LIMIT $start, $rows_per_page";


$stmt = $conn->prepare($sql);
$stmt->execute();
$records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);


$search_te = "";

if (isset($_POST['search-term'])) {
	$search_term = '%' . $_POST['search-term'] . '%';
	$sql = "SELECT * FROM `results` WHERE `admin_no` LIKE  '$search_term' OR `student_name` LIKE  '$search_term' ORDER BY `id` DESC LIMIT $start, $rows_per_page";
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

<body class="results">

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
				<h1>Manage Results</h1>
				<?php include './includes/messages.php'; ?>
				<ul class="breadcrumb">
					<li>
						<a href="./">Dashboard</a>
					</li>
					<li><i class='bx bx-chevron-right'></i></li>
					<li>
						<a class="active" href="manage-results.php">Manage Results</a>
					</li>
				</ul>
			</div>
			<a href="add-result" class="btn-download">
				<i class='bx bxs-cloud-download'></i>
				<span class="text">Add Result</span>
			</a>
		</div>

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
							<th>Name</th>
							<th>Subject</th>
							<th>C.A. Score</th>
							<th>Exam Score</th>
							<th>Total Score</th>							
							<th>Remark</th>
							
							<th></th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						<?php 

						foreach ($records as $key => $row) {
						?>

							<tr>
								<td><?= $key + 1 ?></td>
								<td><?= $row['matric_id'] ?></td>
								<td><?php $student_n = selectOne('students', ['matric_id' => $row['matric_id']]);
									
									echo $student_n['sname'] . ' ' . $student_n['fname'];
									
									
									?></td>
								<td>
									<?php $subject = selectOne('subjects', ['id' => $row['subject_id']]);
									
									echo $subject['subject'];
									
									
									?>
									
									</td>
								<td><?= $row['ca_score'] ?></td>
								
								<td><?= $row['exam_score'] ?></td>
								<td><?= $row['total_score'] ?></td>
								<td><?= $row['remark'] ?></td>
								
								
								<td><a href="edit-result?id=<?= $row['id'] ?>" class="status completed">Edit</a></td>
								<td><a href="results?del_id=<?= $row['id'] ?>" class="status pending">Delete</a></td>
							</tr>
						<?php } ?>


					</tbody>
				</table>
				<div class="page-info">
                <div class="page_num_info">
                    <?php
                    if (!isset($_GET['page-nr'])) {
                        $page = 1;
                    } else {
                        $page = $_GET['page-nr'];
                    }
                    ?>
                    Showing <?= $page ?> of <?= $pages ?> page(s)
                </div>
                <div class="pagination">
                    <a href="?page-nr=1">First</a>

                    <?php
                    if (isset($_GET['page-nr']) && $_GET['page-nr'] > 1) {
                    ?>
                        <a href="?page-nr=<?= $_GET['page-nr'] - 1 ?>">Previous</a>
                    <?php
                    } else {
                    ?>
                        <a>Previous</a>
                    <?php
                    }
                    ?>


                    <div class="page-numbers">
                        <?php
                        for ($counter = 1; $counter <= $pages; $counter++) {
                        ?>
                            <a href="?page-nr=<?= $counter ?>"><?= $counter ?></a>
                        <?php
                        }
                        ?>
                    </div>


                    <?php
                    if (!isset($_GET['page-nr'])) {
                    ?>
                        <a href="?page-nr=2">Next</a>
                        <?php
                    } else {
                        if ($_GET['page-nr'] >= $pages) {
                        ?>
                            <a>Next</a>
                        <?php
                        } else {
                        ?>
                            <a href="?page-nr=<?= $_GET['page-nr'] + 1 ?>">Next</a>
                    <?php
                        }
                    }
                    ?>

                    <a href="?page-nr=<?= $pages ?>">Last</a>
                </div>
            </div>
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