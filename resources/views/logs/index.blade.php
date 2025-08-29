<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black-700 dark:text-black-300 leading-tight">
            {{ __('Log Utama') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="mb-4 p-3 rounded bg-green-50 text-green-700 border border-green-200">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-4 p-3 rounded bg-red-50 text-red-700 border border-red-200">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <!-- Sidebar Filter & Sync -->
                    <div class="bg-white p-4 rounded-lg border shadow">
                        <h3 class="text-lg font-semibold mb-4">Filter Log</h3>

                        {{-- Form Filter (GET via AJAX) --}}
                        <form id="filterForm" class="space-y-3">
                            <!-- Mesin -->
                            <div>
                                <label for="machine_id" class="block font-medium text-gray-700">Mesin</label>
                                <select name="machine_id" id="machine_id" class="w-full border-gray-300 rounded-md">
                                    <option value="">-- Pilih Mesin --</option>
                                    @foreach ($machines as $machine)
                                        <option value="{{ $machine->id }}" {{ ($selectedMachineId == $machine->id) ? 'selected' : '' }}>
                                            {{ $machine->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- ID Pekerja -->
                            <div>
                                <label for="employee_id" class="block font-medium text-gray-700">ID Pekerja</label>
                                <input type="text" name="employee_id" id="employee_id" value="{{ $employeeId ?? '' }}"
                                       class="w-full border-gray-300 rounded-md">
                            </div>

                            <!-- Nama -->
                            <div>
                                <label for="worker_name" class="block font-medium text-gray-700">Nama</label>
                                <input type="text" name="worker_name" id="worker_name" value="{{ $name ?? '' }}"
                                       class="w-full border-gray-300 rounded-md">
                            </div>

                            <!-- Waktu Mulai -->
                            <div>
                                <label for="start_time" class="block font-medium text-gray-700">Waktu Mulai</label>
                                <input type="date" name="start_time" id="start_time" value="{{ $startTime ?? '' }}"
                                       class="w-full border-gray-300 rounded-md">
                            </div>

                            <!-- Waktu Selesai -->
                            <div>
                                <label for="end_time" class="block font-medium text-gray-700">Waktu Selesai</label>
                                <input type="date" name="end_time" id="end_time" value="{{ $endTime ?? '' }}"
                                       class="w-full border-gray-300 rounded-md">
                            </div>

                            <!-- Tombol Cari -->
                            <div class="space-y-2 pt-2">
                                <button type="submit"
                                        class="bg-blue-600 hover:bg-blue-700 text-white w-full px-4 py-2 rounded-md transition">
                                    Cari
                                </button>
                            </div>
                        </form>

                        <hr class="my-4">

                        <!-- Sinkron dari mesin terpilih -->
                        <form id="syncOneForm" action="{{ route('logs.syncOne') }}" method="POST" class="space-y-2">
                            @csrf
                            <input type="hidden" name="machine_id" id="sync_machine_id" value="{{ $selectedMachineId ?? '' }}">
                            <button type="submit"
                                    class="bg-green-600 hover:bg-green-700 text-white w-full px-4 py-2 rounded-md transition">
                                Simpan ke DB Log
                            </button>
                        </form>

                        <!-- Sinkron semua mesin -->
                    </div>

                    <!-- Tabel -->
                    <div class="md:col-span-3">
                        <div id="workersTable">
                            @include('logs.partials.table', ['workers' => $workers])
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- AJAX untuk Filter & Paginasi -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterForm      = document.getElementById('filterForm');
            const machineSelect   = document.getElementById('machine_id');
            const syncMachineInput= document.getElementById('sync_machine_id');

            // sinkronkan hidden input di form syncOne dengan pilihan mesin pada filter
            function syncSelectedMachine() {
                if (syncMachineInput && machineSelect) {
                    syncMachineInput.value = machineSelect.value || '';
                }
            }
            machineSelect?.addEventListener('change', syncSelectedMachine);
            syncSelectedMachine();

            function loadData(url) {
                const formData = new FormData(filterForm);
                const params   = new URLSearchParams(formData).toString();

                fetch(url + '?' + params, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => res.text())
                .then(html => {
                    document.getElementById('workersTable').innerHTML = html;
                    initPaginationLinks();
                })
                .catch(() => {
                    // optional: tampilkan notif error ringan
                });
            }

            function initPaginationLinks() {
                document.querySelectorAll('#workersTable .pagination a').forEach(link => {
                    link.addEventListener('click', function (e) {
                        e.preventDefault();
                        loadData(this.href.split('?')[0]); // path tanpa query lama
                    });
                });
            }

            filterForm.addEventListener('submit', function (e) {
                e.preventDefault();
                loadData("{{ route('logs.index') }}");
            });

            // saat pertama kali load halaman, JANGAN panggil API.
            // tabel akan kosong (paginator kosong) sampai user klik "Cari".
            initPaginationLinks();
        });
    </script>
</x-app-layout>
