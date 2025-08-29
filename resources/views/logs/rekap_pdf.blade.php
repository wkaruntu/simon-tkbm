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
            margin: 0;
            padding: 0;
        }

        .pdf-bg {
            position: fixed;
            top: -20mm;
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

        th,
        td {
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
    <div class="pdf-bg"></div>

    <h3>Rekap Kehadiran Pekerja</h3>
    @if($start && $end)
        <p>Periode: {{ \Carbon\Carbon::parse($start)->format('d-m-Y') }} s/d
            {{ \Carbon\Carbon::parse($end)->format('d-m-Y') }}
        </p>
    @endif
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>NIP</th>
                <th>Nama Pekerja</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Status</th>
                <th>Durasi Keterlambatan</th>
                <th>Durasi Kerja</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekap as $row)
                @php
                    $checkIn = $row->check_in ? \Carbon\Carbon::parse($row->check_in) : null;
                    $checkOut = $row->check_out ? \Carbon\Carbon::parse($row->check_out) : null;
                    $valid = $checkIn && $checkOut && $checkIn->lte($checkOut);

                    $status = $valid
                        ? ($checkIn->gt(\Carbon\Carbon::parse($row->date . ' 07:00:00')) ? 'Terlambat' : 'Tepat Waktu')
                        : '-';

                    $durasiKeterlambatan = $valid && $checkIn->gt(\Carbon\Carbon::parse($row->date . ' 07:00:00'))
                        ? \Carbon\Carbon::parse($row->date . ' 07:00:00')->diff($checkIn)->format('%h jam %i menit')
                        : '-';

                    $durasiKerja = $valid
                        ? $checkIn->diff($checkOut)->format('%h jam %i menit')
                        : '-';
                @endphp
                <tr>
                    <td>{{ \Carbon\Carbon::parse($row->date)->format('d-m-Y') }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ $row->worker_id }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ $row->worker_name }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ $row->check_in_formatted }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ $row->check_out_formatted }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ $status }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ $durasiKeterlambatan }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ $durasiKerja }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data rekap kehadiran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>