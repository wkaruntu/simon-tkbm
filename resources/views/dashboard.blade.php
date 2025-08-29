<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black-700 dark:text-black-300 leading-tight">
            {{ __('Dasbor') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- Kartu: Mesin --}}
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-4">Mesin</h3>
                <p class="text-3xl font-bold">{{ $totalMachines }}</p>
                <p class="text-sm text-gray-500">Mesin Terdaftar</p>

                <div class="mt-4 space-y-1">
                    <div>
                        <span class="text-green-600 font-medium">Aktif:</span>
                        <span>{{ $activeMachines }}</span>
                    </div>
                    <div>
                        <span class="text-red-600 font-medium">Tidak Aktif:</span>
                        <span>{{ $inactiveMachines }}</span>
                    </div>
                </div>

                <div class="mt-4">
                    <h4 class="font-semibold">Daftar Mesin:</h4>
                    <ul class="list-disc ml-5 text-sm text-gray-700">
                        @foreach($machines as $machine)
                            <li>
                                {{ $machine->name }}
                                <span
                                    class="ml-1 text-xs px-2 py-0.5 rounded-full
                                        {{ $machine->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $machine->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Kartu: Pekerja --}}
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-4">Pekerja</h3>
                <p class="text-3xl font-bold">{{ $totalWorkers }}</p>
                <p class="text-sm text-gray-500">Pekerja Terdaftar di Middleware</p>
            </div>

            {{-- Kartu: Log Kehadiran --}}
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-4">Log Kehadiran</h3>
                <p class="text-blue-600 font-medium mt-2">Total Log Kehadiran Tersimpan:</p> {{ $totalSyncColumn }}
                <p class="text-green-600 font-medium">Tersinkron:</p> {{ $totalSynced }}<br>
                <p class="text-red-600 font-medium mt-2">Belum Tersinkron:</p> {{ $totalNotSynced }}<br>
            </div>

        </div>
    </div>
</x-app-layout>