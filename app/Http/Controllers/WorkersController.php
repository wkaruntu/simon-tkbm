<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Machine;
use App\Models\Log;
use App\Models\Worker;
use Illuminate\Support\Facades\Http;

class WorkersController extends Controller
{
    /**
     * Menampilkan data pekerja dari mesin absen (API)
     */
    public function index(Request $request)
    {
        $machines = Machine::all();
        $selectedMachineId = $request->input('machine_id');
        $search = $request->input('search');
        $workers = collect();

        if ($selectedMachineId) {
            $machine = $machines->firstWhere('id', $selectedMachineId);

            if ($machine && !empty($machine->ip_address)) {
                $ip = $machine->ip_address;
                $url = "http://{$ip}:8000/api/logs";

                try {
                    $response = Http::timeout(10)->get($url);

                    if ($response->ok()) {
                        $apiResponse = $response->json();
                        $allWorkersFromApi = isset($apiResponse[0]) && is_array($apiResponse)
                            ? collect($apiResponse)
                            : collect([$apiResponse]);

                        if ($allWorkersFromApi->isNotEmpty()) {
                            $workers = $allWorkersFromApi->filter(function ($worker) use ($selectedMachineId) {
                                return is_array($worker)
                                    && isset($worker['machine_id'])
                                    && $worker['machine_id'] == $selectedMachineId;
                            });
                        }
                    }
                } catch (\Exception $e) {
                    return view('workers.index', compact('machines', 'workers', 'selectedMachineId'))
                        ->with('error', 'Gagal menghubungi API: ' . $e->getMessage());
                }
            }
        }

        // Filter berdasarkan nama pekerja (case-insensitive)
        if (!empty($search)) {
            $workers = $workers->filter(function ($worker) use ($search) {
                return stripos($worker['worker_name'] ?? '', $search) !== false;
            });
        }

        return view('workers.index', compact('machines', 'workers', 'selectedMachineId'));
    }

    /**
     * Menyimpan data pekerja dari mesin ke tabel workers
     */
    public function syncToWorker(Request $request)
    {
        $machineId = $request->input('machine_id');
        $machine = Machine::find($machineId);

        if (!$machine || empty($machine->ip_address)) {
            return back()->with('error', 'Mesin tidak ditemukan atau IP kosong.');
        }

        $url = "http://{$machine->ip_address}:8000/api/logs";

        try {
            $response = Http::timeout(10)->get($url);

            if ($response->ok()) {
                $apiResponse = $response->json();
                $allWorkersFromApi = isset($apiResponse[0]) && is_array($apiResponse)
                    ? collect($apiResponse)
                    : collect([$apiResponse]);

                $savedCount = 0;

                foreach ($allWorkersFromApi as $worker) {
                    if (!is_array($worker) || empty($worker['worker_name'])) {
                        continue;
                    }

                    Worker::updateOrCreate(
                        [
                            'worker_name' => $worker['worker_name'] ?? null, // jadi patokan utama biar tidak duplikat
                        ],
                        [
                            'employee_id' => $worker['worker_id'] ?? null,
                            'machine_id' => $worker['machine_id'] ?? null,
                            'employee_type' => $worker['employee_type'] ?? null,
                            'start_date' => $worker['start_date'] ?? null,
                            'end_date' => $worker['end_date'] ?? null,
                            'photo' => isset($worker['photo_url']) ? str_replace('\\/', '/', $worker['photo_url']) : null,
                        ]
                    );



                    $savedCount++;
                }

                return back()->with('success', "Data berhasil disinkronkan.");
            } else {
                return back()->with('error', 'API mengembalikan status error: ' . $response->status());
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghubungi API: ' . $e->getMessage());
        }
    }

    /**
     * Menyimpan data pekerja ke tabel logs
     */
    public function syncToLog(Request $request)
    {
        $machineId = $request->input('machine_id');
        $machine = Machine::find($machineId);

        if (!$machine || empty($machine->ip_address)) {
            return back()->with('error', 'Mesin tidak ditemukan atau IP kosong.');
        }

        $url = "http://{$machine->ip_address}:8000/api/logs";

        try {
            $response = Http::timeout(10)->get($url);

            if ($response->ok()) {
                $apiResponse = $response->json();
                $allWorkersFromApi = isset($apiResponse[0]) && is_array($apiResponse)
                    ? collect($apiResponse)
                    : collect([$apiResponse]);

                foreach ($allWorkersFromApi as $worker) {
                    if (!is_array($worker)) {
                        continue;
                    }

                    Log::updateOrCreate(
                        [
                            'id' => $worker['id'] ?? null,
                        ],
                        [
                            'worker_id' => $worker['worker_id'] ?? null,
                            'worker_name' => $worker['worker_name'] ?? null,
                            'start_date' => $worker['start_date'] ?? null,
                            'end_date' => $worker['end_date'] ?? null,
                            'photo_url' => isset($worker['photo_url']) ? str_replace('\\/', '/', $worker['photo_url']) : null,
                            'timestamp' => $worker['timestamp'] ?? null,
                            'status' => $worker['status'] ?? null,
                            'machine_id' => $worker['machine_id'] ?? null,
                        ]
                    );
                }

                return back()->with('success', 'Data berhasil disinkronkan ke Logs.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghubungi API: ' . $e->getMessage());
        }

        return back()->with('error', 'Tidak ada data yang disimpan.');
    }

    /**
     * Menampilkan data pekerja yang sudah tersimpan di DB
     */
    public function pekerja(Request $request)
    {
        $machines = Machine::all();
        $selectedMachineId = $request->input('machine_id');
        $search = $request->input('search');

        $query = Worker::query();

        if ($selectedMachineId) {
            $query->where('machine_id', $selectedMachineId);
        }

        if (!empty($search)) {
            $query->where('worker_name', 'like', '%' . $search . '%');
        }

        $workers = $query->orderBy('worker_name')->get();

        return view('workers.pekerja', [
            'machines' => $machines,
            'selectedMachineId' => $selectedMachineId,
            'workers' => $workers
        ]);
    }
}
