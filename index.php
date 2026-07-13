<?php 
include_once("config.php"); 
// Mengambil data dari tabel alat dengan urutan dari yang terbaru
$result = mysqli_query($mysqli, "SELECT * FROM alat ORDER BY id DESC"); 
?> 
 
<!DOCTYPE html> 
<html> 
<head> 
    <title>Sim Rs - Data Alat</title> 
    <style> 
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { background-color: orange; color: white; } 
        table { width: 80%; border-collapse: collapse; margin-top: 10px; } 
        th, td { border: 1px solid black; padding: 8px; text-align: left; } 
        
        /* Gaya tombol tambah data */
        .btn-tambah {
            display: inline-block;
            padding: 8px 15px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .btn-tambah:hover { background-color: #45a049; }
    </style> 
</head> 
<body> 

    <h2>Daftar Data Alat</h2>

    <!-- Tombol mengarah ke add.php -->
    <a href="add.php" class="btn-tambah">+ Tambah Data Alat</a>

    <table> 
        <tr class="header"> 
            <th>Nama Alat</th><th>Tahun</th><th>Merek</th><th>Lokasi</th><th>Aksi</th> 
        </tr> 
        <?php 
        // Memeriksa jika ada data di database
        if ($result && mysqli_num_rows($result) > 0) {
            while($user_data = mysqli_fetch_array($result)) { 
                echo "<tr>"; 
                echo "<td>".$user_data['nama_alat']."</td>"; 
                echo "<td>".$user_data['tahun']."</td>"; 
                echo "<td>".$user_data['merek']."</td>"; 
                echo "<td>".$user_data['lokasi']."</td>"; 
                echo "<td>
                        <a href='edit.php?id=".$user_data['id']."'>Edit</a> | 
                        <a href='delete.php?id=".$user_data['id']."' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Delete</a>
                      </td>";
                echo "</tr>"; 
            } 
        } else {
            // Tampilan jika data masih kosong
            echo "<tr><td colspan='5' style='text-align:center; padding: 20px; color: #777;'>Belum ada data alat. Silakan tambah data terlebih dahulu.</td></tr>";
        }
        ?> 
    </table> 

</body> 
</html>