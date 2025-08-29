<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ __('Data Pekerja Tersimpan') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Filter Mesin + Search --}}
            <form method="GET" action="{{ route('workers.pekerja') }}" class="mb-4 flex items-center space-x-2">
                <select name="machine_id" class="border-gray-300 rounded-md shadow-sm">
                    <option value="">-- Pilih Mesin --</option>
                    @foreach($machines as $machine)
                        <option value="{{ $machine->id }}" {{ $selectedMachineId == $machine->id ? 'selected' : '' }}>
                            {{ $machine->name }}
                        </option>
                    @endforeach
                </select>

                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama pekerja..."
                    class="border-gray-300 rounded-md shadow-sm px-3 py-2">

                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                    Tampilkan
                </button>
            </form>

            {{-- Tabel Data Pekerja --}}
            <div class="bg-white shadow-sm rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left">Mesin</th>
                            <th class="px-4 py-2 text-left">Nama Pekerja</th>
                            <th class="px-4 py-2 text-left">ID Pekerja</th>
                            <th class="px-4 py-2 text-left">Tanggal Mulai</th>
                            <th class="px-4 py-2 text-left">Tanggal Selesai</th>
                            <th class="px-4 py-2 text-left">Foto</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($workers as $worker)
                            <tr>
                                <td class="px-4 py-2">{{ $worker->machine->name ?? '-' }}</td>
                                <td class="px-4 py-2">{{ $worker->worker_name ?? '-' }}</td>
                                <td class="px-4 py-2">{{ $worker->employee_id ?? '-' }}</td>
                                <td class="px-4 py-2">
                                    {{ $worker->start_date ? \Carbon\Carbon::parse($worker->start_date)->format('d-m-Y') : '-' }}
                                </td>
                                <td class="px-4 py-2">
                                    {{ $worker->end_date ? \Carbon\Carbon::parse($worker->end_date)->format('d-m-Y') : '-' }}
                                </td>
                                <td class="px-4 py-2">
                                    @if(!empty($worker->photo))
                                        <img src="{{ $worker->photo }}" alt="Foto" class="h-10 w-10 rounded-full object-cover">
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-4 text-center text-gray-500">
                                    Tidak ada data pekerja.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
