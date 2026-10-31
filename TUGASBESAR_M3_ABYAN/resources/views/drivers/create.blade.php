<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Driver</title>
    <style>
        body { font-family: Verdana; margin: 30px; background-color: #f9f9f9;}
        .container { max-width: 600px; margin: 0 auto; background: #51eefc; padding: 50px; border-radius: 5px;}
        h2 { text-align: center; color: #303030; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555;}
        input[type="text"], input[type="number"], select { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn-submit { background-color: #ffc54a; color: white; padding: 12px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; margin-top: 10px; margin-bottom: 10px;}
        .btn-submit:hover { background-color: #218838; }
        .btn-back {font-size: 12px; color: #1269cc; font-weight: bold;} 
    </style>
</head>
<body>

<div class="container">
    <!-- Tombol kembali menggunakan route -->
    <a href="{{ route('drivers.index') }}" class="btn-back">Kembali ke Data Driver</a>
    <h2>Tambah Driver Baru</h2>
    
    <!-- Form mengarah ke route 'drivers.store' dengan method POST -->
    <form action="{{ route('drivers.store') }}" method="POST">
        <!-- @csrf WAJIB ada di setiap form Laravel untuk keamanan -->
        @csrf
        
        <div class="form-group">
            <label>Nama Driver</label>
            <input type="text" name="nama" value="{{ old('nama') }}" required>
            <!-- Menampilkan pesan error jika validasi Controller gagal -->
            @error('nama') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label>Nomor SIM</label>
            <input type="text" name="nomor_sim" value="{{ old('nomor_sim') }}" required>
            @error('nomor_sim') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label>Kontak (No. HP)</label>
            <input type="text" name="kontak" value="{{ old('kontak') }}" required>
            @error('kontak') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Tarif per Hari (Rp)</label>
            <input type="number" name="tarif_hari" value="{{ old('tarif_hari') }}" required>
            @error('tarif_hari') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label>Status Keaktifan</label>
            <select name="status_aktif">
                <option value="Aktif" {{ old('status_aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Tidak Aktif" {{ old('status_aktif') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
            @error('status_aktif') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        
        <button type="submit" class="btn-submit">Simpan Data Driver</button>
    </form>
</div>

</body>
</html>