<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Karyawan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #CCCCCC;
            padding: 40px 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: #F2F2F2;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .header {
            padding: 30px;
            border-bottom: 1px solid #CCCCCC;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        h1 {
            font-size: 24px;
            color: #000000;
        }
        
        .btn {
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .btn-primary {
            background-color: #595959;
            color: #F2F2F2;
        }
        
        .btn-secondary {
            background-color: #A5A5A5;
            color: #000000;
            padding: 6px 14px;
            font-size: 13px;
        }
        
        .btn-delete {
            background-color: #7F7F7F;
            color: #F2F2F2;
            padding: 6px 14px;
            font-size: 13px;
        }
        
        .pesan {
            padding: 15px 30px;
            background-color: #e8f5e9;
            color: #2e7d32;
            border-bottom: 1px solid #CCCCCC;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background-color: #595959;
            color: #F2F2F2;
            padding: 15px 30px;
            text-align: left;
            font-size: 13px;
        }
        
        td {
            padding: 15px 30px;
            border-bottom: 1px solid #CCCCCC;
            font-size: 14px;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            background-color: #CCCCCC;
            color: #000000;
            border-radius: 12px;
            font-size: 12px;
        }
        
        .aksi {
            display: flex;
            gap: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Data Karyawan</h1>
            <a href="index.php?action=create" class="btn btn-primary">+ Tambah Karyawan</a>
        </div>
        
        <?php if(isset($_GET['pesan'])): ?>
            <div class="pesan">
                <?php 
                if($_GET['pesan'] == 'berhasil_tambah') echo 'Data berhasil ditambahkan';
                if($_GET['pesan'] == 'berhasil_update') echo 'Data berhasil diupdate';
                if($_GET['pesan'] == 'berhasil_hapus') echo 'Data berhasil dihapus';
                if($_GET['pesan'] == 'gagal') echo 'Terjadi kesalahan';
                ?>
            </div>
        <?php endif; ?>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Tanggal Lahir</th>
                    <th>Jabatan</th>
                    <th>Kota</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data_karyawan as $row): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['nama_karyawan']; ?></td>
                        <td><?php echo date('d M Y', strtotime($row['tanggal_lahir'])); ?></td>
                        <td><span class="badge"><?php echo $row['nama_jabatan']; ?></span></td>
                        <td><?php echo $row['nama_kota']; ?></td>
                        <td>
                            <div class="aksi">
                                <a href="index.php?action=edit&id=<?php echo $row['id']; ?>" class="btn btn-secondary">Edit</a>
                                <a href="index.php?action=delete&id=<?php echo $row['id']; ?>" class="btn btn-delete">Hapus</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>