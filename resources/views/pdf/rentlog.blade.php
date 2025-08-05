<!DOCTYPE html>
<html>
<head>
    <title>Laporan Log Peminjaman</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table, th, td { border: 1px solid #333; }
        th, td { padding: 6px; text-align: left; }
        h2, h4 { margin-bottom: 10px; }
    </style>
</head>
<body>

    <h2>Laporan Log Peminjaman Buku</h2>

    <h4>Rekapan Mingguan</h4>
    <table>
        <thead>
            <tr>
                <th>Minggu Ke-</th>
                <th>Tahun</th>
                <th>Total Peminjaman</th>
            </tr>
        </thead>
        <tbody>
            @foreach($weeklyLogs as $log)
                <tr>
                    <td>{{ $log->week_number }}</td>
                    <td>{{ $log->year }}</td>
                    <td>{{ $log->total_rent }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4>Rekapan Bulanan</h4>
    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Tahun</th>
                <th>Total Peminjaman</th>
            </tr>
        </thead>
        <tbody>
            @foreach($monthlyLogs as $log)
                <tr>
                    <td>{{ \Carbon\Carbon::createFromDate($log->year, $log->month, 1)->translatedFormat('F') }}</td>
                    <td>{{ $log->year }}</td>
                    <td>{{ $log->total_rent }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
