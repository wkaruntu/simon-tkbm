<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Machine;
use App\Models\Log;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log as SystemLog;
use Illuminate\Pagination\LengthAwarePaginator;

class LogsController extends Controller
{
    /**
     * Tampilkan halaman index log.
     * Tidak memanggil API saat pertama dibuka; hanya saat user klik "Cari".
     */
    public function index(Request $request)
    {
        $machines = Machine::all();

        $selectedMachineId = $request->input('machine_id');
        $employeeId = $request->input('employee_id');
        $name = $request->input('worker_name'); // konsisten dengan name field pada form
        $startTime = $request->input('start_time');
        $endTime = $request->input('end_time');

        $allLogs = collect();

        // Hanya tarik data API bila user klik "Cari" (ada param yang terkirim)
        $isFilterRequest = $request->hasAny(['machine_id', 'employee_id', 'worker_name', 'start_time', 'end_time']);

        if ($isFilterRequest) {
            $machinesToFetch = $selectedMachineId
                ? $machines->where('id', (int) $selectedMachineId)
                : $machines;

            foreach ($machinesToFetch as $machine) {
                if (empty($machine->ip_address)) {
                    continue;
                }

                $url = "http://{$machine->ip_address}:8000/api/logs";

                try {
                    $response = Http::timeout(15)->get($url);

                    if ($response->successful()) {
                        $logs = $response->json();

                        if (is_array($logs)) {
                            foreach ($logs as $log) {
                                $allLogs->push([
                                    // untuk tampilan, kita sertakan nama mesin
                                    'machine_name' => $machine->name,
                                    'worker_id' => $log['worker_id'] ?? '',
                                    'worker_name' => $log['worker_name'] ?? '',
                                    'status' => $log['status'] ?? '',
                                    'timestamp' => $log['timestamp'] ?? '',
                                    'photo_url' => isset($log['photo_url'])
                                        ? str_replace('\\/', '/', $log['photo_url'])
                                        : null,
                                ]);
                            }
                        }
                    } else {
                        SystemLog::warning("API {$machine->name} {$machine->ip_address} balas status " . $response->status());
                    }
                } catch (\Throwable $e) {
                    SystemLog::error("Gagal panggil API {$machine->name} ({$machine->ip_address}): " . $e->getMessage());
                }
            }
        }

        // Filter sisi server (setelah data dari API terbentuk)
        $filtered = $allLogs->filter(function ($item) use ($employeeId, $name, $startTime, $endTime) {
            if ($employeeId && stripos((string) $item['worker_id'], (string) $employeeId) === false) {
                return false;
            }
            if ($name && stripos((string) $item['worker_name'], (string) $name) === false) {
                return false;
            }
            // Filter tanggal (string YYYY-MM-DD HH:ii:ss masih aman secara leksikografis)
            if ($startTime && $endTime) {
                return $item['timestamp'] >= $startTime . ' 00:00:00'
                    && $item['timestamp'] <= $endTime . ' 23:59:59';
            } elseif ($startTime) {
                return $item['timestamp'] >= $startTime . ' 00:00:00';
            } elseif ($endTime) {
                return $item['timestamp'] <= $endTime . ' 23:59:59';
            }
            return true;
        });

        // Urutkan terbaru
        $sorted = $filtered->sortByDesc('timestamp')->values();

        // Pagination manual (karena kita pegang collection)
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $sorted->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $workers = new LengthAwarePaginator(
            $currentItems,
            $sorted->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        if ($request->ajax()) {
            return view('logs.partials.table', compact('workers'))->render();
        }

        return view('logs.index', compact(
            'machines',
            'workers',
            'selectedMachineId',
            'employeeId',
            'name',
            'startTime',
            'endTime'
        ));
    }

    /**
     * Sinkron dari satu mesin terpilih dan simpan ke DB logs.
     * Harus menerima parameter machine_id dari form.
     */
    public function syncToLog(Request $request)
    {
        $request->validate([
            'machine_id' => ['required', 'integer', 'exists:machines,id'],
        ]);

        $machineId = (int) $request->input('machine_id');
        $machine = Machine::find($machineId);

        if (!$machine || empty($machine->ip_address)) {
            return back()->with('error', 'Mesin tidak ditemukan atau IP kosong.');
        }

        $url = "http://{$machine->ip_address}:8000/api/logs";

        try {
            $response = Http::timeout(15)->get($url);

            if (!$response->successful()) {
                return back()->with('error', "Gagal ambil data dari {$machine->name} (status {$response->status()}).");
            }

            $logs = $response->json();
            if (!is_array($logs)) {
                return back()->with('error', 'Format data API tidak valid.');
            }

            $saved = 0;
            foreach ($logs as $logData) {
                // Kunci komposit untuk hindari duplikasi
                $match = [
                    'machine_id' => $machine->id,
                    'worker_id' => $logData['worker_id'] ?? null,
                    'timestamp' => $logData['timestamp'] ?? null,
                ];

                // Jika salah satu kunci kosong, skip
                if (empty($match['worker_id']) || empty($match['timestamp'])) {
                    continue;
                }

                Log::updateOrCreate(
                    $match,
                    [
                        'worker_name' => $logData['worker_name'] ?? null,
                        'status' => $logData['status'] ?? null,
                        'photo_url' => isset($logData['photo_url']) ? str_replace('\\/', '/', $logData['photo_url']) : null,
                    ]
                );
                $saved++;
            }

            return back()->with('success', "Data dari {$machine->name} berhasil tersimpan.");
        } catch (\Throwable $e) {
            SystemLog::error("SyncOne error {$machine->name}: " . $e->getMessage());
            return back()->with('error', 'Gagal menghubungi API.');
        }
    }

    /**
     * Sinkron dari semua mesin terdaftar.
     */
    public function syncLogs(Request $request)
    {
        $machines = Machine::all();
        $totalLogsSaved = 0;
        $failedMachines = [];

        foreach ($machines as $machine) {
            if (empty($machine->ip_address)) {
                continue;
            }

            $url = "http://{$machine->ip_address}:8000/api/logs";

            try {
                $response = Http::timeout(15)->get($url);

                if ($response->successful()) {
                    $logs = $response->json();

                    if (is_array($logs)) {
                        foreach ($logs as $logData) {
                            $match = [
                                'machine_id' => $machine->id,
                                'worker_id' => $logData['worker_id'] ?? null,
                                'timestamp' => $logData['timestamp'] ?? null,
                            ];

                            if (empty($match['worker_id']) || empty($match['timestamp'])) {
                                continue;
                            }

                            Log::updateOrCreate(
                                $match,
                                [
                                    'worker_name' => $logData['worker_name'] ?? null,
                                    'status' => $logData['status'] ?? null,
                                    'photo_url' => isset($logData['photo_url']) ? str_replace('\\/', '/', $logData['photo_url']) : null,
                                ]
                            );

                            $totalLogsSaved++;
                        }
                    }
                } else {
                    $failedMachines[] = $machine->name;
                    SystemLog::error("Gagal fetch {$machine->name} ({$machine->ip_address}) status " . $response->status());
                }
            } catch (\Throwable $e) {
                $failedMachines[] = $machine->name;
                SystemLog::error("Exception fetch {$machine->name} ({$machine->ip_address}): " . $e->getMessage());
            }
        }

        $message = "Sinkron selesai. Tersimpan/terbarui {$totalLogsSaved} entri.";
        if (!empty($failedMachines)) {
            $message .= " Tidak terhubung ke: " . implode(', ', array_unique($failedMachines)) . ".";
            return redirect()->route('logs.index')->with('error', $message);
        }

        return redirect()->route('logs.index')->with('success', $message);
    }

    public function rekap(Request $request)
    {
        $machineId = $request->machine_id;
        $name = $request->name;
        $month = $request->month;
        $year = $request->year;

        $rekap = $this->getRekapData($machineId, null, null, $name, $month, $year);
        $machines = Machine::all();

        return view('logs.rekap', compact('rekap', 'machines'));
    }



    private function getRekapData(
        $machineId = null,
        $startDate = null,
        $endDate = null,
        $name = null,
        $month = null,
        $year = null
    ) {
        $query = Log::select(
            'worker_id',
            'worker_name',
            DB::raw('DATE(timestamp) as date'),
            DB::raw("MIN(CASE WHEN status = 'checkin' THEN timestamp END) as check_in"),
            DB::raw("MAX(CASE WHEN status = 'checkout' THEN timestamp END) as check_out"),
            DB::raw('MAX(spk) as spk'),   // Ambil nilai spk terakhir/hari itu
            DB::raw('MAX(sync) as sync')  // Ambil nilai sync terakhir/hari itu
        )
            ->groupBy('worker_id', 'worker_name', DB::raw('DATE(timestamp)'))
            ->orderBy('date', 'asc');

        if ($machineId) {
            $query->where('machine_id', $machineId);
        }
        if ($name) {
            $query->where('worker_name', 'like', "%{$name}%");
        }
        if ($month) {
            $query->whereMonth('timestamp', $month);
        }
        if ($year) {
            $query->whereYear('timestamp', $year);
        }
        if ($startDate && $endDate) {
            $query->whereBetween('timestamp', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);
        } elseif ($startDate) {
            $query->whereDate('timestamp', '>=', $startDate);
        } elseif ($endDate) {
            $query->whereDate('timestamp', '<=', $endDate);
        }

        $data = $query->paginate(10)->withQueryString();

        // Format hasilnya sama seperti versi awal
        $data->getCollection()->transform(function ($item) {
            $checkIn = $item->check_in ? Carbon::parse($item->check_in) : null;
            $checkOut = $item->check_out ? Carbon::parse($item->check_out) : null;

            $item->check_in_formatted = $checkIn ? $checkIn->format('H:i:s') : '-';
            $item->check_out_formatted = $checkOut ? $checkOut->format('H:i:s') : '-';

            if ($checkIn && $checkOut && $checkIn->lte($checkOut)) {
                $item->duration = $checkIn->diff($checkOut)->format('%h jam %i menit');

                $batasMasuk = Carbon::parse($item->date . ' 07:00:00');
                if ($checkIn->gt($batasMasuk)) {
                    $item->late_duration = $batasMasuk->diff($checkIn)->format('%h jam %i menit');
                    $item->status = 'Terlambat';
                } else {
                    $item->late_duration = '-';
                    $item->status = 'Tepat Waktu';
                }
            } else {
                $item->duration = '-';
                $item->late_duration = '-';
                $item->status = '-';
            }

            return $item;
        });

        return $data;
    }

}
