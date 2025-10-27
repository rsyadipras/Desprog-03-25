<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="Assets/logo_beasiswa.png">
    <title>Dashboard | Admin Beasiswa</title>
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
        <div class="auth-links">
            <a href="../Process/logout.php" class="login">Logout</a>
        </div>
    </header>

    <!-- Riwayat Pengajuan -->
    <section class="history">
        <div class="add-application">
            <?php
            include "../Process/koneksi.php";

            $sql = "SELECT COUNT(*) FROM pendaftar_beasiswa";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchColumn();
            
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
                                    <a href='detailAdmin.php?id={$row['user_id']}' class='detail-link'><i class='fas fa-info-circle' title='Info'></i></a>
                                    <a href='../Process/process_setujui.php?id={$row['user_id']}' style='
                                                                                padding: 5px 5px;
                                                                                font-size: 16px;
                                                                                font-weight: bold;
                                                                                border: none;
                                                                                border-radius: 5px;
                                                                                cursor: pointer;
                                                                                text-decoration: none;
                                                                                color: white;
                                                                                background-color: #28a745;
                                                                                margin: 5px;'
                                                                                >Setujui</a>
                                    <a href='../Process/process_tolak.php?id={$row['user_id']}' style='
                                                                                padding: 5px 9px;
                                                                                font-size: 16px;
                                                                                font-weight: bold;
                                                                                border: none;
                                                                                border-radius: 5px;
                                                                                cursor: pointer;
                                                                                text-decoration: none;
                                                                                color: white;
                                                                                background-color: #dc3545;
                                                                                margin: 5px;'
                                                                                >Tolak</a>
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
