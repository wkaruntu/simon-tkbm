<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Kehadiran</title>
    <style>
        @page {
            size: A4;
            margin: 20mm;
        }

        body {
            font-family: sans-serif;
            font-size: 12px;
            position: relative;
            margin: 0;
            padding: 0;
        }

        /* Layer background */
        .pdf-bg {
            position: fixed;
            top: -20mm; /* sesuaikan offset agar pas */
            left: -20mm;
            width: 210mm;
            height: 297mm;
            background-image: url("{{ public_path('images/bg.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: -1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: rgba(238, 238, 238, 0.8);
        }

        h3 {
            text-align: center;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    {{-- Background Layer --}}
    <div class="pdf-bg"></div>

    <h3>Rekap Kehadiran Pekerja</h3>
    @if($start && $end)
        <p>Periode: {{ \Carbon\Carbon::parse($start)->format('d-m-Y') }} s/d {{ \Carbon\Carbon::parse($end)->format('d-m-Y') }}</p>
    @endif
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>ID Pekerja</th>
                <th>Nama Pekerja</th>
                <th>Check In</th>
                <th>Check Out</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekap as $row)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $row->worker_id }}</td>
                    <td>{{ $row->worker_name }}</td>
                    <td>{{ $row->check_in ? \Carbon\Carbon::parse($row->check_in)->format('H:i:s') : '-' }}</td>
                    <td>{{ $row->check_out ? \Carbon\Carbon::parse($row->check_out)->format('H:i:s') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data rekap kehadiran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
