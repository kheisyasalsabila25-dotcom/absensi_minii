<?php
// Koneksi database langsung di dalam file
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_absensi";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Proses simpan data saat tombol submit absensi diklik
if (isset($_POST['simpan_absen'])) {
    $member_id  = $_POST['member_id'];
    $status     = $_POST['status'];
    $keterangan = $_POST['keterangan'];
    $tanggal    = date('Y-m-d');
    $waktu      = date('H:i:s');

    mysqli_query($koneksi, "INSERT INTO attendances (member_id, tanggal, waktu, status, keterangan) 
                            VALUES ('$member_id', '$tanggal', '$waktu', '$status', '$keterangan')");
    echo "<script>alert('Absen berhasil dicatat!'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Absensi Mini</title>
    <!-- Menggunakan Bootstrap 5 untuk tampilan -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4 text-center">Aplikasi Absensi Mini</h2>

    <div class="row">
        <!-- Form Cek-In Absen -->
        <div class="col-md-5">
            <div class="card shadow p-4 mb-4">
                <h4>Form Cek-In / Kehadiran</h4>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Pilih Anggota</label>
                        <select name="member_id" class="form-control" required>
                            <option value="">-- Pilih Anggota --</option>
                            <?php
                            $members = mysqli_query($koneksi, "SELECT * FROM members");
                            while ($row = mysqli_fetch_assoc($members)) {
                                echo "<option value='".$row['id']."'>".$row['nama']." (".$row['nisn'].")</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status Kehadiran</label>
                        <select name="status" class="form-control" required>
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Sakit">Sakit</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="2"></textarea>
                    </div>

                    <button type="submit" name="simpan_absen" class="btn btn-primary w-100">Simpan Absen</button>
                </form>
            </div>
        </div>

        <!-- Tabel Rekap Kehadiran -->
        <div class="col-md-7">
            <div class="card shadow p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Riwayat Kehadiran Hari Ini</h4>
                    <a href="export_excel.php" class="btn btn-success btn-sm">Export ke Excel</a>
                </div>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Waktu</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query_absen = mysqli_query($koneksi, "SELECT attendances.*, members.nama FROM attendances JOIN members ON attendances.member_id = members.id ORDER BY attendances.id DESC");
                        while ($absen = mysqli_fetch_assoc($query_absen)) {
                            echo "<tr>";
                            echo "<td>".$no++."</td>";
                            echo "<td>".$absen['nama']."</td>";
                            echo "<td>".$absen['waktu']."</td>";
                            echo "<td><span class='badge bg-success'>".$absen['status']."</span></td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>