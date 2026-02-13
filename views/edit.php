<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Karyawan</title>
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
            max-width: 600px;
            margin: 0 auto;
            background-color: #F2F2F2;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 40px;
        }
        
        h1 {
            font-size: 24px;
            color: #000000;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #000000;
            font-size: 14px;
        }
        
        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #A5A5A5;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background-color: #595959;
            color: #F2F2F2;
        }
        
        .btn-secondary {
            background-color: #A5A5A5;
            color: #000000;
            margin-left: 10px;
        }
        
        .tombol {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Karyawan</h1>
        
        <form action="index.php?action=update" method="POST">
            <input type="hidden" name="id" value="<?php echo $data_karyawan->id; ?>">
            
            <div class="form-group">
                <label>Nama Karyawan</label>
                <input type="text" name="nama_karyawan" value="<?php echo $data_karyawan->nama_karyawan; ?>" required>
            </div>

            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="<?php echo $data_karyawan->tanggal_lahir; ?>" required>
            </div>

            <div class="form-group">
                <label>Jabatan</label>
                <select name="id_jabatan" required>
                    <option value="">Pilih Jabatan</option>
                    <?php foreach($data_jabatan as $jabatan): ?>
                        <option value="<?php echo $jabatan['id_jabatan']; ?>"
                                <?php if($jabatan['id_jabatan'] == $data_karyawan->id_jabatan) echo 'selected'; ?>>
                            <?php echo $jabatan['nama_jabatan']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Kota Asal</label>
                <select name="id_kota" required>
                    <option value="">Pilih Kota</option>
                    <?php foreach($data_kota as $kota): ?>
                        <option value="<?php echo $kota['id_kota']; ?>"
                                <?php if($kota['id_kota'] == $data_karyawan->id_kota) echo 'selected'; ?>>
                            <?php echo $kota['nama_kota']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="tombol">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>