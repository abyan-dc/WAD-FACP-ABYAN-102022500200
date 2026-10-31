<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Driver</title>
    <style>
        /* CSS yang Anda tentukan */
        body { font-family: Verdana; margin: 30px; background-color: #f9f9f9;}
        .container { max-width: 600px; margin: 0 auto; background: #51eefc; padding: 50px; border-radius: 5px;}
        h2 { text-align: center; color: #303030; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555;}
        input[type="text"], input[type="number"], select { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        
        .btn-submit { background-color: #ffc54a; color: white; padding: 12px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; margin-top: 10px; margin-bottom: 10px;}
        .btn-submit:hover { background-color: #218838; }
        .btn-back { font-size: 12px; color: #1269cc; font-weight: bold; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        
         input[readonly] { background-color: #e9ecef; cursor: not-allowed; }
    </style>
</head>
<body>

<div class="container">
    <a href="{{ route('drivers.index') }}" class="btn-back">Kembali ke Data Driver</a>
    <h2>Detail Pengemudi</h2>
    
    <div class="form-group">
        <label>Nama Lengkap</label>
        <input type="text" value="{{ $driver->nama }}" readonly>
    </div>
    
    <div class="form-group">
        <label>Nomor SIM</label>
        <input type="text" value="{{ $driver->nomor_sim }}" readonly>
    </div>
    
    <div class="form-group">
        <label>Kontak (No. HP)</label>
        <input type="text" value="{{ $driver->kontak }}" readonly>
    </div>

    <div class="form-group">
        <label>Tarif per Hari</label>
        <input type="text" value="Rp {{ number_format($driver->tarif_hari, 0, ',', '.') }}" readonly>
    </div>
    
    <div class="form-group">
        <label>Status Keaktifan</label>
        <input type="text" value="{{ $driver->status_aktif }}" readonly>
    </div>
</div>

</body>
</html>