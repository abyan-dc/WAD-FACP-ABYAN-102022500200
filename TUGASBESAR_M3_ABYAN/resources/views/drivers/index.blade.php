<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Driver - Laravel</title>
    <style>
        body { font-family: Verdana; margin: 30px; background-color: #f9f9f9;}
        .container { max-width: 1000px; margin: 0 auto; background: #51eefc; padding: 50px; border-radius: 5px;}
        h2 { color: #333; margin-bottom: 20px; }

        table { width: 100%; border-collapse: collapse; margin-top: 5px;}
        table, th, td { border: 1px solid #303030;}
        th, td { padding: 12px; text-align: left;}
        th { background-color: #6d9ac7; color: white;}

        .btn { padding: 8px 12px; text-decoration: none; border-radius: 4px; color: white; display: inline-block; cursor: pointer; }
        .btn-add { background-color: #1269cc; margin-bottom: 5px; font-weight: bold;}
        .btn-edit { background-color: #ffc107; color: black; font-size: 13px;}

        .status-aktif { color: #fdfdfd; font-weight: bold; background: #ffc54a; font-size: 14px; padding: 5px 15px; border-radius: 5px;}
        .status-nonaktif { color: #ffffff; font-weight: bold; background: #FF9494; font-size: 14px; padding: 5px 15px; border-radius: 5px;}
    </style>
</head>
<body>

<div class="container">
    <h2>Manajemen Data Pengemudi</h2>
    
    
    <div style="text-align: right;">
        <a href="{{ route('drivers.create') }}" class="btn btn-add">Tambah Driver Baru</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Driver</th>
                <th>Nomor SIM</th>
                <th>Kontak</th>
                <th>Tarif/hari</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <!-- Pembuka Forelse -->
            @forelse($drivers as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row->nama }}</td>
                    <td>{{ $row->nomor_sim }}</td>
                    <td>{{ $row->kontak }}</td>
                    <td>Rp {{ number_format($row->tarif_hari, 0, ',', '.') }}</td>
                    <td>
                        <span class="{{ $row->status_aktif == 'Aktif' ? 'status-aktif' : 'status-nonaktif' }}">
                            {{ $row->status_aktif }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('drivers.show', $row->id) }}" class="btn" style="background-color: #17a2b8; color: white; font-size: 13px;">Detail</a>
                        <a href="{{ route('drivers.edit', $row->id) }}" class="btn btn-edit">Edit</a>
                    </td>
                </tr>
            <!-- Jika database kosong, jalankan blok ini -->
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Belum ada data driver yang terdaftar.</td>
                </tr>
            <!-- Penutup wajib Forelse -->
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>