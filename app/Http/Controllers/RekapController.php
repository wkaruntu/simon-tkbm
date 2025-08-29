<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class RekapController extends Controller
{
    public function cetakRekap(Request $request)
    {
        $start = $request->input('start');
        $end = $request->input('end');

        $rekap = DB::table('logs')
            ->select(
                DB::raw('DATE(created_at) as tanggal'),
                'worker_id',
                'worker_name',
                DB::raw('MIN(created_at) as check_in'),
                DB::raw('MAX(created_at) as check_out')
            )
            ->when($start && $end, function ($query) use ($start, $end) {
                $query->whereBetween(DB::raw('DATE(created_at)'), [$start, $end]);
            })
            ->groupBy('tanggal', 'worker_id', 'worker_name')
            ->orderBy('tanggal', 'asc')
            ->get();

        $data = [
            'rekap' => $rekap,
            'start' => $start,
            'end' => $end
        ];

        $pdf = Pdf::loadView('rekap', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', true);

        return $pdf->stream('rekap-kehadiran.pdf');
    }

    public function syncAll()
    {
        $updatedCount = DB::table('logs')
            ->where('sync', 0)
            ->update(['sync' => 1]);

        return redirect()->back()->with('success', "Semua data berhasil di-sync. Total: {$updatedCount} data.");
    }

    public function runSync()
    {
        $updatedCount = DB::table('logs')
            ->where('sync', 0)
            ->update(['sync' => 1]);

        return response()->json([
            'message' => "Penjadwalan Otomatis dijalankan. Total: {$updatedCount} data berhasil tersinkron."
        ]);
    }


}
