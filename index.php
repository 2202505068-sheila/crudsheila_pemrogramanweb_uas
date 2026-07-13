<?php 
include_once("config.php"); 

// Mengecek apakah pengguna sedang melakukan pencarian
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($mysqli, $_GET['search']);
    // Query mencari berdasarkan Nama Alat, Merek, atau Lokasi
    $query_str = "SELECT * FROM alat WHERE 
                  nama_alat LIKE '%$search%' OR 
                  merek LIKE '%$search%' OR 
                  lokasi LIKE '%$search%' 
                  ORDER BY id DESC";
} else {
    // Query default jika tidak ada pencarian
    $query_str = "SELECT * FROM alat ORDER BY id DESC";
}

$result = mysqli_query($mysqli, $query_str); 
?> 
 
<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM ALKES - Data Alat</title> 
    <style> 
        /* Reset & Base Styling (Dark Lilac Theme) */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            padding: 0; 
            background-color: #1a1625; /* Dark background dengan tint lilac */
            color: #e2e1e6; /* Teks terang */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container {
            width: 85%;
            margin: 30px auto;
            flex: 1;
        }

        /* Header Styling dengan Flexbox untuk Kanan-Kiri */
        .app-header {
            background: linear-gradient(135deg, #4c3c65, #2d2244); /* Gradasi Dark Lilac */
            padding: 20px 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
            margin-bottom: 25px;
            border-left: 5px solid #b39ddb; /* Border aksen lilac terang */
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-title h1 {
            margin: 0;
            font-size: 24px;
            color: #ffffff;
            letter-spacing: 0.5px;
        }

        .header-title p {
            margin: 5px 0 0 0;
            color: #b39ddb;
            font-size: 14px;
        }

        /* Widget Kanan Atas (Logo & Kolom Pencarian) */
        .header-widget {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        /* Logo Medis Rumah Sakit berbentuk Palang */
        .rs-logo {
            position: relative;
            width: 38px;
            height: 38px;
            background-color: rgba(179, 157, 219, 0.15);
            border-radius: 8px;
            border: 1px solid #b39ddb;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 0 10px rgba(179, 157, 219, 0.3);
            flex-shrink: 0;
        }

        .rs-logo::before, .rs-logo::after {
            content: '';
            position: absolute;
            background-color: #b39ddb; /* Warna palang lilac terang */
            border-radius: 2px;
        }

        .rs-logo::before {
            width: 8px;
            height: 24px;
        }

        .rs-logo::after {
            width: 24px;
            height: 8px;
        }

        /* Form & Input Pencarian */
        .search-form {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .search-input {
            padding: 8px 14px;
            width: 220px;
            background-color: #1e1929;
            border: 1px solid #512da8;
            border-radius: 6px;
            color: #ffffff;
            font-size: 14px;
            outline: none;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            border-color: #b39ddb;
            box-shadow: 0 0 8px rgba(179, 157, 219, 0.4);
        }

        .btn-cari {
            padding: 8px 14px;
            background-color: #7e57c2;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: background-color 0.2s;
        }

        .btn-cari:hover {
            background-color: #9575cd;
        }

        .btn-reset {
            padding: 8px 10px;
            background-color: #4c3c65;
            color: #b39ddb;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            border: 1px solid #512da8;
        }

        .btn-reset:hover {
            background-color: #512da8;
            color: white;
        }

        /* Button Tambah Data Styling */
        .btn-tambah {
            display: inline-block;
            padding: 10px 20px;
            background-color: #7e57c2; /* Medium Lilac */
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }
        .btn-tambah:hover { 
            background-color: #9575cd; 
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(126, 87, 194, 0.4);
        }

        /* Modern Table Styling */
        .table-responsive {
            overflow-x: auto;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
            border-radius: 12px;
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            background-color: #241e30; /* Warna baris tabel gelap */
        } 
        
        th { 
            background-color: #382d4b; /* Lilac gelap untuk header */
            color: #d1c4e9; 
            font-weight: 600;
            padding: 15px 18px;
            text-align: left;
            border-bottom: 3px solid #512da8;
            font-size: 15px;
            letter-spacing: 0.5px;
        } 
        
        td { 
            padding: 14px 18px; 
            text-align: left; 
            border-bottom: 1px solid #322942;
            color: #e2e1e6;
            font-size: 14px;
        }

        /* Zebra Striping (Baris Belang-Belang) */
        tr:nth-child(even) {
            background-color: #2b233a;
        }

        /* Hover Effect pada baris */
        tr:hover {
            background-color: #352b49;
            transition: background-color 0.2s ease;
        }

        /* Action Links Styling */
        .action-links a {
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            padding: 5px 10px;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .btn-edit {
            color: #b39ddb;
            background-color: rgba(179, 157, 219, 0.1);
            margin-right: 5px;
        }
        .btn-edit:hover {
            background-color: #b39ddb;
            color: #1a1625;
        }

        .btn-delete {
            color: #ef5350;
            background-color: rgba(239, 83, 80, 0.1);
        }
        .btn-delete:hover {
            background-color: #ef5350;
            color: white;
        }

        .empty-row {
            text-align: center; 
            padding: 30px !important; 
            color: #9e9e9e;
            font-style: italic;
        }

        /* Footer / Identitas Mahasiswa */
        footer {
            background-color: #13101c;
            text-align: center;
            padding: 15px;
            margin-top: 40px;
            border-top: 1px solid #2d2244;
            font-size: 13px;
            color: #8c829e;
        }
        footer span {
            color: #b39ddb;
            font-weight: bold;
        }
    </style> 
</head> 
<body> 

    <div class="container">
        <!-- Banner Header Terupdate dengan Kolom Pencarian -->
        <div class="app-header">
            <div class="header-title">
                <h1>SIM ALKES</h1>
                <p>Sistem Informasi Manajemen Alat Kesehatan</p>
            </div>
            
            <!-- Widget Kanan Atas: Logo RS + Kolom Pencarian -->
            <div class="header-widget">
                <div class="rs-logo" title="Sistem Medis Resmi"></div>
                
                <!-- Form Pencarian Alat -->
                <form action="index.php" method="GET" class="search-form">
                    <input type="text" name="search" class="search-input" placeholder="Cari nama alat / merek..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn-cari">Cari</button>
                    <?php if($search != ""): ?>
                        <a href="index.php" class="btn-reset">Reset</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Tombol Tambah Data Modern -->
        <a href="add.php" class="btn-tambah">+ Tambah Data Alat Baru</a>

        <!-- Pembungkus Tabel agar Responsive -->
        <div class="table-responsive">
            <table> 
                <thead>
                    <tr> 
                        <th>Nama Alat</th>
                        <th>Tahun</th>
                        <th>Merek</th>
                        <th>Lokasi</th>
                        <th style="width: 150px;">Aksi</th> 
                    </tr> 
                </thead>
                <tbody>
                    <?php 
                    if ($result && mysqli_num_rows($result) > 0) {
                        while($user_data = mysqli_fetch_array($result)) { 
                            echo "<tr>"; 
                            echo "<td><strong>".$user_data['nama_alat']."</strong></td>"; 
                            echo "<td>".$user_data['tahun']."</td>"; 
                            echo "<td>".$user_data['merek']."</td>"; 
                            echo "<td>".$user_data['lokasi']."</td>"; 
                            echo "<td class='action-links'>
                                    <a href='edit.php?id=".$user_data['id']."' class='btn-edit'>Edit</a>
                                    <a href='delete.php?id=".$user_data['id']."' class='btn-delete' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Delete</a>
                                  </td>";
                            echo "</tr>"; 
                        } 
                    } else {
                        echo "<tr><td colspan='5' class='empty-row'>Data yang Anda cari tidak ditemukan atau masih kosong.</td></tr>";
                    }
                    ?> 
                </tbody>
            </table> 
        </div>
    </div>

    <!-- Identitas Pemilik UAS (Sheila) -->
    <footer>
        Project UAS Pemrograman Web &copy; 2026 | Dikembangkan oleh: <span>SHEILA SYAFIRA ZEN (2202505068)</span>
    </footer>

</body> 
</html>