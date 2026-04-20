<?php 

include './constants.php';
include './controllers/settings.php';
include './includes/header.php';

$search_te = "";


?>


<body class="settings">

	<!-- SIDEBAR -->
	<?php include './includes/sideNav.php'; ?>
	<!-- SIDEBAR -->



	<!-- CONTENT -->
	<section id="content">
		<!-- NAVBAR -->
		<?php include './includes/topNav.php'; ?>
		<!-- NAVBAR -->

		<!-- MAIN -->
		<main>
			<div class="head-title">
				<div class="left">
					<h1>Settings</h1>
					<?php include './includes/messages.php'; ?>
					<ul class="breadcrumb">
						<li>
							<a href="#">Dashboard</a>
						</li>
						<li><i class='bx bx-chevron-right' ></i></li>
						<li>
							<a class="active" href="#">Settings</a>
						</li>
					</ul>
				</div>
				<a href="setup" class="btn-download">
					<i class='bx bx-plus-medical' ></i>
					<span class="text">Settings</span>
				</a>
			</div>



			<div class="table-data">
				<div class="order">
					<div class="head">
						<h3>Settings</h3>
						<i class='bx bx-search'></i>
						<i class='bx bx-filter'></i>
					</div>
					<table>
						<thead>
							<tr>
								
								<th>Site Title</th>
								<th>Site Description</th>
								<th>Max File Upload</th>
								<th>Site Logo</th>
								
							</tr>
						</thead>
						<tbody>
						<?php foreach ($records as $key => $row) : ?>
								<tr>
									
									<td><?= html_entity_decode($row['title']) ?></td>
									<td><?= html_entity_decode($row['description']) ?></td>
									<td><?= html_entity_decode($row['max_upload']) ?></td>
									<td><img src="<?= './uploads/' . $row['image'] ?>"></td>
												
								</tr>
						<?php endforeach; ?>
								
	
						</tbody>
					</table>
				</div>
			</div>
		</main>
		<!-- MAIN -->
		<!-- MAIN -->
	</section>
	<!-- CONTENT -->
	

	<script src="./assets2/script.js"></script>
	<script src="./assets2/nav-magic.js"></script>
</body>
</html>