<?php
//memulai session atau melanjutkan session yang sudah ada
session_start();

//menyertakan code dari file koneksi
include "koneksi.php";

//check jika sudah ada user yang login arahkan ke halaman admin
if (isset($_SESSION['username'])) {
	header("location:admin.php");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$username = $_POST['user'];

	//menggunakan fungsi enkripsi md5 supaya sama dengan password yang tersimpan di database
	$password = md5($_POST['pass']);

	//prepared statement
	$stmt = $conn->prepare("SELECT username FROM user WHERE username=? AND password=?");

	//parameter binding
	$stmt->bind_param("ss", $username, $password);

	//database executes the statement
	$stmt->execute();

	//menampung hasil eksekusi
	$hasil = $stmt->get_result();

	//mengambil baris dari hasil sebagai array asosiatif
	$row = $hasil->fetch_array(MYSQLI_ASSOC);

	//check apakah ada baris hasil data user yang cocok
	if (!empty($row)) {
		//jika ada, simpan variable username pada session
		$_SESSION['username'] = $row['username'];

		//mengalihkan ke halaman admin
		header("location:admin.php");
	} else {
		//jika tidak ada (gagal), kembali ke halaman login
		echo "<script>
			alert('Username atau password salah');
			document.location='login.php';
		</script>";
	}

	//menutup koneksi database
	$stmt->close();
	$conn->close();
} else {
?>
<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Login | Nabil's Daily Journal</title>
	<link rel="icon" href="img/logo.png" />
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" />
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" />
	<style>
		:root {
			--bs-body-font-family: "Montserrat", sans-serif;
			--bs-primary: #002060;
			--bs-primary-rgb: 0, 32, 96;
			--bs-primary-bg-subtle: #e6ebf4;
		}
	</style>
</head>

<body class="bg-primary-subtle">
	<div class="container mt-5 pt-5">
		<div class="row">
			<div class="col-12 col-sm-8 col-md-6 m-auto">
				<div class="card border-0 shadow rounded-5">
					<div class="card-body">
						<div class="text-center mb-3">
							<i class="bi bi-person-circle h1 display-4 text-primary"></i>
							<p>Nabil's Daily Journal</p>
							<hr />
						</div>
						<form action="" method="post">
							<input type="text" name="user" class="form-control my-4 py-2 rounded-4" placeholder="Username" />
							<input type="password" name="pass" class="form-control my-4 py-2 rounded-4" placeholder="Password" />
							<div class="text-center my-3 d-grid">
								<button class="btn btn-success rounded-4">Login</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>

</html>
<?php
}
?>
