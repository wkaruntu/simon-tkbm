<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\Worker;
use App\Models\Log;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Mesin
        $machines = Machine::all();
        $totalMachines = $machines->count();
        $activeMachines = $machines->where('status', 'active')->count();
        $inactiveMachines = $machines->where('status', 'inactive')->count();

        // Pekerja
        $totalWorkers = Worker::count();

        // Log Absensi Hari Ini
        $today = now()->toDateString();
        $presentWorkers = Log::whereDate('timestamp', $today)
            ->distinct('worker_id')
            ->count('worker_id');
        $absentWorkers = $totalWorkers - $presentWorkers;

        $lateMoreThanFive = Log::select('worker_id', DB::raw('COUNT(*) as late_count'))
            ->whereTime('timestamp', '>', '07:00:00')
            ->groupBy('worker_id')
            ->having('late_count', '>', 5)
            ->count();

        // Log Kehadiran (Sync / Not Synced)
        $totalSynced = Log::where('sync', 1)->count();
        $totalNotSynced = Log::where('sync', 0)->count();
        $totalSyncColumn = Log::count('sync');

        return view('dashboard', compact(
            'machines',
            'totalMachines',
            'activeMachines',
            'inactiveMachines',
            'totalWorkers',
            'presentWorkers',
            'absentWorkers',
            'lateMoreThanFive',
            'totalSynced',
            'totalNotSynced',
            'totalSyncColumn'
        ));
    }
}
