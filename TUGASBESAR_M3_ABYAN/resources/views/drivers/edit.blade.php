<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Driver</title>
    <style>
        body { font-family: Verdana; margin: 30px; background-color: #f9f9f9; }
        .container { max-width: 500px; margin: 0 auto; background: #51eefe; padding: 50px; border-radius: 5px;}
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555;}
        input[type="text"], input[type="number"], select { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }

        .btn-back { display: inline-block; color: #0056b3; font-weight: bold; font-size: 13px;}
        .button-group { display: flex; gap: 10px; margin-top: 20px; }
        .btn-update { background-color: #ffc54a; color: black; padding: 12px; border: none; border-radius: 4px; cursor: pointer; flex: 1; font-size: 16px; font-weight: bold;}
        .btn-update:hover { background-color: #e0a800c4; }
        .btn-delete-large { background-color: #dc4141; color: white; padding: 12px; text-decoration: none; border-radius: 4px; flex: 1; text-align: center; font-size: 16px; font-weight: bold; }
        .btn-delete-large:hover { background-color: #c82333ec;}
    </style>
</head>
<body>

<div class="container">
    <a href="{{ route('drivers.index') }}" class="btn-back">Kembali ke Data Driver</a>
    <h2>Edit Data Driver</h2>
    
    <form action="{{ route('drivers.update', $driver->id) }}" method="POST" id="form-update">
        @csrf
        @method('PUT') 
        
        <div class="form-group">
            <label>Nama Driver</label>
            <input type="text" name="nama" value="{{ old('nama', $driver->nama) }}" required>
            @error('nama') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label>Nomor SIM</label>
            <input type="text" name="nomor_sim" value="{{ old('nomor_sim', $driver->nomor_sim) }}" required>
            @error('nomor_sim') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label>Kontak (No. HP)</label>
            <input type="text" name="kontak" value="{{ old('kontak', $driver->kontak) }}" required>
            @error('kontak') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Tarif per Hari (Rp)</label>
            <input type="number" name="tarif_hari" value="{{ old('tarif_hari', $driver->tarif_hari) }}" required>
            @error('tarif_hari') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label>Status Keaktifan</label>
            <select name="status_aktif">
                <option value="Aktif" {{ old('status_aktif', $driver->status_aktif) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Tidak Aktif" {{ old('status_aktif', $driver->status_aktif) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
            @error('status_aktif') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </form>

    <form action="{{ route('drivers.destroy', $driver->id) }}" method="POST" id="form-delete">
        @csrf
        @method('DELETE')
    </form>

    
    <div class="button-group">
        <button type="submit" form="form-update" class="btn-update">Update Data</button>
        <button type="submit" form="form-delete" class="btn-delete-large" onclick="return confirm('PERINGATAN: Apakah Anda yakin ingin menghapus data driver ini secara permanen?')">Hapus Driver</button>
    </div>
</div>

</body>
</html>