<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Worker extends Model
{
    use HasFactory;

    protected $fillable = [
        'worker_name',
        'employee_id',
        'employee_type',
        'start_date',
        'end_date',
        'photo',
        'machine_id'
    ];

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }

    public static function getDataWithMesin()
    {
        return DB::table('machines')
            ->join('workers', 'machines.machine_id', '=', 'workers.machine_id')
            ->select('machines.*', 'workers.nama')
            ->get();
    }
    
}
