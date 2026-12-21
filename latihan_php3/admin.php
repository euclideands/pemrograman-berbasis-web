<?php
session_start();

include "koneksi.php";

//check jika belum ada user yang login arahkan ke halaman login
if (!isset($_SESSION['username'])) {
	header("location:login.php");
}
?>
<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Nabil's Daily Journal | Admin</title>
	<link rel="icon" href="img/logo.png" />
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" />
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" />
	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<style>
		:root {
			--bs-body-font-family: "Montserrat", sans-serif;
			--bs-primary: #002060;
			--bs-primary-rgb: 0, 32, 96;
			--bs-success: #21ab4b;
			--bs-success-rgb: 33, 171, 75;
		}
	</style>
</head>

<body class="min-vh-100 d-flex flex-column">
	<!-- nav begin -->
	<nav class="navbar navbar-expand-sm bg-primary sticky-top" data-bs-theme="dark">
		<div class="container">
			<a class="navbar-brand fw-bold" target="_blank" href=".">Nabil's Daily Journal</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarSupportedContent">
				<ul class="navbar-nav ms-auto mb-2 mb-lg-0">
					<li class="nav-item">
						<a class="nav-link" href="admin.php?page=dashboard">Dashboard</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="admin.php?page=article">Article</a>
					</li>
					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
							<?= $_SESSION['username'] ?>
						</a>
						<ul class="dropdown-menu dropdown-menu-end">
							<li><a class="dropdown-item" href="logout.php">Logout</a></li>
						</ul>
					</li>
				</ul>
			</div>
		</div>
	</nav>
	<!-- nav end -->

	<!-- content begin -->
	<section id="content" class="p-5 flex-grow-1">
		<div class="container">
			<?php
			if (isset($_GET['page'])) {
				$page = $_GET['page'];
			} else {
				$page = "dashboard";
			}

			echo '<h4 class="lead display-6 pb-2 border-bottom border-primary-subtle">' . $page . '</h4>';
			include($page . ".php");
			?>
		</div>
	</section>
	<!-- content end -->

	<!-- footer begin -->
	<footer class="text-center p-3 bg-primary text-white">
		<div>
			<a href="https://www.linkedin.com/in/nabhannabilah"><i class="bi bi-linkedin h2 p-2 text-white"></i></a>
			<a href="https://github.com/euclideands"><i class="bi bi-github h2 p-2 text-white"></i></a>
			<a href="https://wa.me/6281546858213"><i class="bi bi-whatsapp h2 p-2 text-white"></i></a>
		</div>
		<div>Nabhan Nabilah &copy; 2026</div>
	</footer>
	<!-- footer end -->

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
