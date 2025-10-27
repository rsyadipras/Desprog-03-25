<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="Assets/logo_beasiswa.png">
    <title>Riwayat Pengajuan Beasiswa</title>
    <link rel="stylesheet" href="styleRiwayat.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <!-- Header -->
   <!-- Header -->
    <header>
        <div class="logo">
            <img src="Assets/logo_beasiswa.png" alt="Logo">
        </div>
        <nav>
            <ul>
                <li><a href="landingPage.php">Beranda</a></li>
                <li><a href="<?php echo isset($_SESSION['username']) ? 'riwayatPengajuan.php' : 'login.php'; ?> ">Pengajuan</a></li>
            </ul>
        </nav>
        <div class="auth-links">
            <a href="../Process/logout.php" class="login">Logout</a>
        </div>
    </header>

    <!-- Riwayat Pengajuan -->
    <section class="history">
        <div class="add-application">
            <?php
            include "../Process/koneksi.php";

            $user_id = $_SESSION['user_id'];
            $sql = "SELECT COUNT(*) FROM pendaftar_beasiswa WHERE user_id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetchColumn();
            
            if ($result == 0) {
                // Jika belum pernah mendaftar, tautan akan aktif dan dapat diklik
                echo '<a href="formPendaftaran.php" id="submit-button" class="add-button">Tambahkan Pengajuan</a>';
            } else {
            }
        ?>

        </div>
        <table class="history-table">
            <thead>
                <tr>
                    <th>Nama Lengkap</th>
                    <th>Sekolah / Universitas</th>
                    <th>Jurusan</th>
                    <th>Nilai Rata-Rata</th>
                    <th>Tanggal Pendaftaran</th>
                    <th>Status</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include "../Process/koneksi.php";

                $sql = "SELECT * FROM pendaftar_beasiswa" ; // Update to correct table name if needed
                $stmt = $conn->prepare($sql);
                $stmt->execute();

                $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if ($result) {
                    foreach ($result as $row) {
                        echo "<tr>
                                <td>{$row['nama_lengkap']}</td>
                                <td>{$row['sekolah_universitas']}</td>
                                <td>{$row['jurusan']}</td>
                                <td>" . number_format($row['nilai_rata2'], 2) . "</td>
                                <td>" . (new DateTime($row['created_at']))->format('d M y') . "</td>
                                <td>{$row['status_seleksi']}</td>
                                <td>
                                    <a href='detailPendaftaran.php' class='detail-link'><i class='fas fa-info-circle' title='Info'></i></a>
                                    <a href='updatePendaftaran.php' class='edit-link'><i class='fas fa-pencil-alt' title='Edit'></i></a>
                                    <a href='../Process/process_delete.php' class='delete-link'><i class='fas fa-trash-alt' title='Hapus' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\");'></i></a>
                                </td>
                            </tr>";
                    }
                }
                ?>

            </tbody>
        </table>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Beasiswa Masyarakat Cerdas</p>
    </footer>

</body>
</html>
