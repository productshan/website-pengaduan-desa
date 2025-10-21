<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengaduan Bulanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th,
        .table td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .table th {
            background-color: #f4f4f4;
        }

        table td {
            word-wrap: break-word;
            word-break: break-word;
            white-space: normal;
            max-width: 200px;
            /* Batasi lebar kolom jika perlu */
        }

        @page {
            size: A4;
            margin: 20mm;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Laporan Pengaduan Bulan {{ $bulanTahun }}</h2>
    </div>

    <div>
        <strong>Total Pengaduan: </strong>{{ $totalPengaduan }}
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Masyarakat</th>
                <th>Deskripsi Pengaduan</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Jam</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengaduans as $index => $pengaduan)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $pengaduan->masyarakat->name }}</td>
                <td>{{ $pengaduan->deskripsi }}</td>
                <td>{{ ucfirst($pengaduan->status) }}</td>
                <td>{{ $pengaduan->created_at->format('d-m-Y') }}</td>
                <td>{{ $pengaduan->created_at->format('H:i:s') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>