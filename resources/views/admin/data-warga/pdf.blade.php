<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Warga RT 04/11</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        h2, h3, h4 {
            margin: 2px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #999;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>PEMERINTAH KABUPATEN BANDUNG</h2>
        <h3>SISTEM INFORMASI KEPENDUDUKAN RT 04/11 - CIBURUY</h3>
        <h4>LAPORAN DATA WARGA</h4>
        <p><small>Tanggal Cetak: {{ date('d-m-Y H:i') }}</small></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Warga</th>
                <th>NIK</th>
                <th>L/P</th>
                <th>Komplek / No. Rumah</th>
                <th>Hubungan</th>
                <th>No. HP</th>
            </tr>
        </thead>
        <tbody>
            @foreach($warga as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->nik }}</td>
                <td>{{ $item->jenis_kelamin }}</td>
                <td>{{ $item->keluarga?->rumah?->komplek?->nama_komplek ?? '-' }} / {{ $item->keluarga?->rumah?->nomor_rumah ?? '-' }}</td>
                <td>{{ $item->hubungan_keluarga }}</td>
                <td>{{ $item->no_hp ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
