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

// Mengatur header agar browser mengunduh file sebagai Excel (.xls)
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Rekap_Absensi.xls");
?>

<h3>Data Rekap Kehadiran Anggota</h3>
<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>NISN</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Status</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $query = mysqli_query($koneksi, "SELECT attendances.*, members.nisn, members.nama, members.kelas 
                                         FROM attendances 
                                         JOIN members ON attendances.member_id = members.id 
                                         ORDER BY attendances.id DESC");
        while ($row = mysqli_fetch_assoc($query)) {
            echo "<tr>";
            echo "<td>".$no++."</td>";
            echo "<td>'".$row['nisn']."</td>";
            echo "<td>".$row['nama']."</td>";
            echo "<td>".$row['kelas']."</td>";
            echo "<td>".$row['tanggal']."</td>";
            echo "<td>".$row['waktu']."</td>";
            echo "<td>".$row['status']."</td>";
            echo "<td>".$row['keterangan']."</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>