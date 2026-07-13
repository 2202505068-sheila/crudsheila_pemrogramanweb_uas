<?php 
// Memproses data ketika tombol Submit diklik
if(isset($_POST['Submit'])) { 
    $nama_alat = $_POST['nama_alat']; 
    $tahun     = $_POST['tahun']; 
    $merek     = $_POST['merek']; 
    $lokasi    = $_POST['lokasi']; 

    include_once("config.php"); 

    // Query untuk memasukkan data ke tabel alat
    $result = mysqli_query($mysqli, "INSERT INTO alat(nama_alat, tahun, merek, lokasi) VALUES('$nama_alat', '$tahun', '$merek', '$lokasi')"); 

    if($result) {
        // Jika berhasil, otomatis kembali ke halaman utama index.php
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($mysqli);
    }
} 
?>

<!DOCTYPE html> 
<html> 
<head> 
    <title>Add Alat</title> 
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-table { width: 35%; border: 0; }
        .form-table td { padding: 8px; border: none; }
        input[type="text"] { width: 100%; padding: 6px; box-sizing: border-box; }
        input[type="submit"] { padding: 8px 15px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        input[type="submit"]:hover { background-color: #45a049; }
        .btn-back { display: inline-block; margin-bottom: 15px; color: #0066cc; text-decoration: none; }
        .btn-back:hover { text-decoration: underline; }
    </style>
</head> 
<body> 
    
    <h2>Tambah Data Alat</h2>
    <a href="index.php" class="btn-back">&larr; Kembali ke Beranda</a>

    <form action="add.php" method="post" name="form1"> 
        <table class="form-table"> 
            <tr> 
                <td>Nama Alat</td> 
                <td><input type="text" name="nama_alat" required></td> 
            </tr> 
            <tr> 
                <td>Tahun</td> 
                <td><input type="text" name="tahun" required></td> 
            </tr> 
            <tr> 
                <td>Merek</td> 
                <td><input type="text" name="merek" required></td> 
            </tr> 
            <tr> 
                <td>Lokasi</td> 
                <td><input type="text" name="lokasi" required></td> 
            </tr> 
            <tr> 
                <td></td> 
                <td><input type="submit" name="Submit" value="Simpan Data"></td> 
            </tr> 
        </table> 
    </form> 

</body> 
</html>