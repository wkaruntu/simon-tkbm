<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black-700 dark:text-black-300 leading-tight">
            {{ __('Rekap Kehadiran Pekerja') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- Alert Sukses --}}
                @if(session('success'))
                    <div class="mb-4 p-4 rounded bg-green-100 text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Filter -->
                <form method="GET" action="{{ route('logs.rekap') }}"
                    class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                    <!-- Pilih Mesin -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Mesin</label>
                        <select name="machine_id" class="border-gray-300 rounded-md w-full">
                            <option value="">-- Pilih Mesin --</option>
                            @foreach ($machines as $machine)
                                <option value="{{ $machine->id }}" {{ request('machine_id') == $machine->id ? 'selected' : '' }}>
                                    {{ $machine->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Nama -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama</label>
                        <input type="text" name="name" value="{{ request('name') }}"
                            class="border-gray-300 rounded-md w-full">
                    </div>

                    <!-- Bulan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Bulan</label>
                        <select name="month" class="border-gray-300 rounded-md w-full">
                            <option value="">-- Pilih Bulan --</option>
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <!-- Tahun -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tahun</label>
                        <select name="year" class="border-gray-300 rounded-md w-full">
                            <option value="">-- Pilih Tahun --</option>
                            @for ($y = now()->year; $y >= 2020; $y--)
                                <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                    <!-- Tombol Cari -->
                    <div class="flex items-end">
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md w-full">Cari</button>
                    </div>
                </form>

                <!-- Sync All Data -->
                <div class="mb-4 flex gap-3">
                    <form action="{{ route('logs.syncAll') }}" method="POST"
                        onsubmit="return confirm('Yakin ingin sync semua data yang belum sync?')">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
                            Sinkronisasi Manual 
                        </button>
                    </form>

                    <!-- Start/Stop Scheduler -->
                    <button id="toggleScheduler" class="bg-green-500 text-white px-4 py-2 rounded">
                        Mulai Penjadwalan Otomatis
                    </button>
                </div>

                <!-- Echo -->
                <div id="echo" class="text-blue-600 font-semibold mb-2 hidden">
                    Penjadwalan Otomatis berjalan...
                </div>
                <div id="log-output" class="bg-gray-100 p-2 border rounded text-sm max-h-32 overflow-y-auto mb-4"></div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2 text-left">Tanggal</th>
                                <th class="border px-4 py-2 text-left">NIP</th>
                                <th class="border px-4 py-2 text-left">Nama</th>
                                <th class="border px-4 py-2 text-left">Check In</th>
                                <th class="border px-4 py-2 text-left">Check Out</th>
                                <th class="border px-4 py-2 text-left">Status</th>
                                <th class="border px-4 py-2 text-left">Keterlambatan</th>
                                <th class="border px-4 py-2 text-left">Durasi Kerja</th>
                                <th class="border px-4 py-2 text-left">SPK</th>
                                <th class="border px-4 py-2 text-left">Sync</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rekap as $row)
                                <tr>
                                    <td class="border px-4 py-2">{{ \Carbon\Carbon::parse($row->date)->format('d-m-Y') }}
                                    </td>
                                    <td class="border px-4 py-2">{{ $row->worker_id }}</td>
                                    <td class="border px-4 py-2">{{ $row->worker_name }}</td>
                                    <td class="border px-4 py-2">{{ $row->check_in_formatted }}</td>
                                    <td class="border px-4 py-2">{{ $row->check_out_formatted }}</td>
                                    <td class="border px-4 py-2">{{ $row->status }}</td>
                                    <td class="border px-4 py-2">{{ $row->late_duration }}</td>
                                    <td class="border px-4 py-2">{{ $row->duration }}</td>
                                    <td class="border px-4 py-2">{{ $row->spk }}</td>
                                    <td class="border px-4 py-2">
                                        @if ($row->sync == 1)
                                            <span
                                                class="px-2 py-1 text-xs font-semibold text-green-800 bg-green-200 rounded-full">
                                                Tersinkron
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-semibold text-red-800 bg-red-200 rounded-full">
                                                Belum Tersinkron
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="border px-4 py-2 text-center text-gray-500">
                                        Tidak ada data.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $rekap->links() }}
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let schedulerInterval = null;

            function startScheduler() {
                if (!schedulerInterval) {
                    schedulerInterval = setInterval(runSync, 1 * 60 * 1000); // 1 menit
                    runSync(); // langsung jalan pertama kali
                    localStorage.setItem('scheduler_running', 'true');

                    const btn = document.getElementById('toggleScheduler');
                    btn.textContent = "Hentikan Penjadwalan Otomatis";
                    btn.classList.remove('bg-green-500');
                    btn.classList.add('bg-red-500');
                    document.getElementById('echo').classList.remove('hidden');
                }
            }

            function stopScheduler() {
                clearInterval(schedulerInterval);
                schedulerInterval = null;
                localStorage.removeItem('scheduler_running');

                const btn = document.getElementById('toggleScheduler');
                btn.textContent = "Mulai Penjadwalan Otomatis";
                btn.classList.remove('bg-red-500');
                btn.classList.add('bg-green-500');
                document.getElementById('echo').classList.add('hidden');
            }

            document.getElementById('toggleScheduler').addEventListener('click', function () {
                if (!schedulerInterval) {
                    startScheduler();
                } else {
                    stopScheduler();
                }
            });

            // Saat halaman dimuat, cek apakah scheduler aktif di localStorage
            document.addEventListener('DOMContentLoaded', () => {
                if (localStorage.getItem('scheduler_running') === 'true') {
                    startScheduler();
                }
            });

            function runSync() {
                fetch('{{ route("run.sync") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                    .then(res => res.json())
                    .then(data => {
                        let logBox = document.getElementById('log-output');
                        let time = new Date().toLocaleTimeString();
                        logBox.innerHTML += `[${time}] ${data.message}<br>`;
                        logBox.scrollTop = logBox.scrollHeight;
                    })
                    .catch(err => {
                        let logBox = document.getElementById('log-output');
                        let time = new Date().toLocaleTimeString();
                        logBox.innerHTML += `[${time}] ERROR: ${err.message}<br>`;
                        logBox.scrollTop = logBox.scrollHeight;
                    });
            }
        </script>
    @endpush
</x-app-layout>