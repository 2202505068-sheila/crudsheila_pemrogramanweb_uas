<?php 
include_once("config.php"); 
// Mengambil data dari tabel alat dengan urutan dari yang terbaru
$result = mysqli_query($mysqli, "SELECT * FROM alat ORDER BY id DESC"); 
?> 
 
<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM BENGAL & ALKES - Data Alat</title> 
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

        /* Header Styling */
        .app-header {
            background: linear-gradient(135deg, #4c3c65, #2d2244); /* Gradasi Dark Lilac */
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
            margin-bottom: 25px;
            border-left: 5px solid #b39ddb; /* Border aksen lilac terang */
        }

        .app-header h1 {
            margin: 0;
            font-size: 24px;
            color: #ffffff;
            letter-spacing: 0.5px;
        }

        .app-header p {
            margin: 5px 0 0 0;
            color: #b39ddb;
            font-size: 14px;
        }

        /* Button Styling */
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
        <!-- Banner Header SIM BENGAL & ALKES -->
        <div class="app-header">
            <h1>SIM BENGAL & ALKES</h1>
            <p>Sistem Informasi Manajemen Bengkel & Alat Kesehatan</p>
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
                        echo "<tr><td colspan='5' class='empty-row'>Belum ada data alat kesehatan di bengkel.</td></tr>";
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