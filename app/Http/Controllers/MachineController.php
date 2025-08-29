<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class MachineController extends Controller
{
    /**
     * Menampilkan halaman utama manajemen mesin.
     */
    public function index()
    {
        // Mengambil data mesin dengan paginasi
        $machines = Machine::latest()->paginate(10); 
        return view('machines.index', compact('machines'));
    }

    /**
     * Menyimpan data mesin baru dari request AJAX.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'ip_address' => 'required|ipv4|unique:machines,ip_address',
            'username' => 'required|string|max:255',
            'password' => 'required|string|min:8',
            'status' => 'required|in:active,inactive',
        ]);

        // Jika validasi gagal, kembalikan response JSON dengan error
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Buat record baru di database
        Machine::create($request->all());

        // Kembalikan response JSON sukses
        return response()->json(['success' => 'Machine created successfully.']);
    }

    /**
     * Mengambil data satu mesin untuk ditampilkan di modal edit.
     */
    public function show(Machine $machine)
    {
        // Kembalikan data mesin sebagai JSON
        return response()->json($machine);
    }

    /**
     * Mengupdate data mesin dari request AJAX.
     */
    public function update(Request $request, Machine $machine)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'ip_address' => ['required', 'ipv4', Rule::unique('machines')->ignore($machine->id)],
            'username' => 'required|string|max:255',
            'password' => 'nullable|string|min:8',
            'status' => 'required|in:active,inactive',
        ]);

        // Jika validasi gagal, kembalikan response JSON dengan error
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Siapkan data untuk diupdate
        $data = $request->except('password');
        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        // Update record di database
        $machine->update($data);

        // Kembalikan response JSON sukses
        return response()->json(['success' => 'Machine updated successfully.']);
    }

    /**
     * Menghapus data mesin.
     */
    public function destroy(Machine $machine)
    {
        // Hapus record
        $machine->delete();

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('machines.index')
                         ->with('success', 'Machine deleted successfully.');
    }
}
