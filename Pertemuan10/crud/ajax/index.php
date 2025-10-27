<?php
include 'auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" integrity="sha512-HK5fgLBL+xu6dm/Ii3z4xhlSUyZgTT9tuc/hSrtw6uzJOvgRr2a9jyxxT1ely+B+xFAmJKVSTbpM/CuL7qxO8w==" crossorigin="anonymous" />
	<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.23/css/dataTables.bootstrap4.min.css" />	
    <title>Data Anggota</title>
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
		<a class="navbar-brand" href="index.php" style="color:#fff;">
			CRUD Dengan AJAX
		</a>
	</nav>
	<div class="container">
		<h2 align="center" style="margin: 30px;">Data Anggota</h2>

		<form method="post" class="form-data" id="form-data">
			<div class="row">
				<div class="col-sm-6">
					<div class="form-group">
						<label>Nama</label>
						<input type="hidden" name="id" id="id">
						<input type="text" name="nama" id="nama" class="form-control" required="true">
						<span class="text-danger" id="err_nama" class="error-message"></span>
					</div>
				</div>
				<div class="col-sm-6">
					<div class="form-group">
						<label>Jenis Kelamin</label><br>
						<input type="radio" name="jenis_kelamin" id="jenkel1" value="L" required="true"> Laki-Laki
						<input type="radio" name="jenis_kelamin" id="jenkel2" value="P"> Perempuan
						<br>
						<span class="text-danger" id="err_jenis_kelamin" class="error-message"></span>
					</div>
				</div>
			</div>
			<div class="form-group">
				<label>Alamat</label>
				<textarea name="alamat" id="alamat" class="form-control" required="true"></textarea>
				<span class="text-danger" id="err_alamat" class="error-message"></span>
			</div>
			<div class="form-group">
				<label>No Telepon</label>
				<input type="text" name="no_telp" id="no_telp" class="form-control" required="true">
				<span class="text-danger" id="err_no_telp" class="error-message"></span>
			</div>
			<div class="form-group">
				<button type="button" name="simpan" id="simpan" class="btn btn-primary">
					<i class="fa fa-save"></i> Simpan
				</button>
			</div>
		</form>
		<hr>
		<div class="data"></div>
	</div>
	<div class="text-center">© <?php echo date('Y'); ?> Copyright
		<a href="https://google.com/"> Desain Dan Pemrograman Web</a>
	</div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script type="text/javascript" src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
	<script type="text/javascript" src="https://cdn.datatables.net/1.10.23/js/dataTables.bootstrap4.min.js"></script>
        <script type="text/javascript">
        $(document).ready(function(){
			// Setup CSRF Token untuk semua request AJAX
			$.ajaxSetup({
				headers: {
					'Csrf-Token': $('meta[name="csrf-token"]').attr('content')
				}
			});
			
			// Memuat data tabel saat halaman pertama kali dibuka
			$('.data').load("data.php");

			// --- AWAL DARI SCRIPT YANG BARU DISISIPKAN ---
			$('#simpan').click(function() {
				// Mengambil data dari form
				var data = $('.form-data').serialize();
				// Mengambil nilai untuk validasi manual
				var nama = document.getElementById("nama").value;
				var alamat = document.getElementById("alamat").value;
				var no_telp = document.getElementById("no_telp").value;

				// Validasi Sederhana Sisi Klien
				if (nama == "") {
					document.getElementById("err_nama").innerHTML = "Nama Harus Diisi";
				} else {
					document.getElementById("err_nama").innerHTML = "";
				}
				if (alamat == "") {
					document.getElementById("err_alamat").innerHTML = "Alamat Harus Diisi";
				} else {
					document.getElementById("err_alamat").innerHTML = "";
				}
				if (document.getElementById("jenkel1").checked == false && document.getElementById("jenkel2").checked == false) {
					document.getElementById("err_jenis_kelamin").innerHTML = "Jenis Kelamin Harus Dipilih";
				} else {
					document.getElementById("err_jenis_kelamin").innerHTML = "";
				}
				if (no_telp == "") {
					document.getElementById("err_no_telp").innerHTML = "No Telepon Harus Diisi";
				} else {
					document.getElementById("err_no_telp").innerHTML = "";
				}

				// Jika semua validasi lolos, kirim data via AJAX
				if (nama != "" && alamat != "" && (document.getElementById("jenkel1").checked == true || document.getElementById("jenkel2").checked == true) && no_telp != "") {
					$.ajax({
						type: 'POST',
						url: "form_action.php", // File yang akan memproses simpan/update data
						data: data,
						success: function() {
							// Jika sukses, muat ulang data tabel
							$('.data').load("data.php");
							// Kosongkan ID (untuk mencegah update) dan reset form
							document.getElementById("id").value = "";
							document.getElementById("form-data").reset();
						},
						error: function(response) {
							// Tampilkan error di console jika gagal
							console.log(response.responseText);
						}
					});
				}
			});
		});
    </script>
</body>
</html>