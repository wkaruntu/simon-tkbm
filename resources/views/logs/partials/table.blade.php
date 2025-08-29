<table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-gray-50">
        <tr>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">ID Pekerja</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama Pekerja</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Foto</th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
        @forelse ($workers as $worker)
            @php
                // Jika data dari API (array), akses seperti array
                $workerId = is_array($worker) ? ($worker['worker_id'] ?? '-') : ($worker->worker_id ?? '-');
                $workerName = is_array($worker) ? ($worker['worker_name'] ?? '-') : ($worker->worker_name ?? '-');
                $status = is_array($worker) ? ($worker['status'] ?? '-') : ($worker->status ?? '-');
                $timestamp = is_array($worker) ? ($worker['timestamp'] ?? '-') : ($worker->timestamp ?? '-');
                $photoUrl = is_array($worker) ? ($worker['photo_url'] ?? null) : ($worker->photo_url ?? null);
            @endphp

            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2">{{ $workerId }}</td>
                <td class="px-4 py-2">{{ $workerName }}</td>
                <td class="px-4 py-2">
                    @php
                        $st = strtolower($status);
                        $badge = 'bg-gray-100 text-gray-700';
                        $label = $status;
                        if (in_array($st, ['checkin', 'check-in', 'in'])) {
                            $badge = 'bg-green-100 text-green-700';
                            $label = 'Check-In';
                        } elseif (in_array($st, ['checkout', 'check-out', 'out'])) {
                            $badge = 'bg-red-100 text-red-700';
                            $label = 'Check-Out';
                        }
                    @endphp
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $badge }}">{{ $label }}</span>
                </td>
                <td class="px-4 py-2">{{ $timestamp }}</td>
                <td class="px-4 py-2 border text-center">
                    @if (!empty($photoUrl))
                        @php $photoUrl = str_replace('\\/', '/', $photoUrl); @endphp
                        <img src="{{ $photoUrl }}" alt="Foto"
                             class="h-12 w-12 rounded-full mx-auto cursor-pointer hover:opacity-75 transition"
                             onclick="window.dispatchEvent(new CustomEvent('openPhotoModal', { detail: { url: '{{ $photoUrl }}' } }))">
                    @else
                        -
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-4 py-2 text-center text-gray-500">
                    Data tidak ditemukan.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{-- Paginasi --}}
<div class="mt-4">
    {{ $workers->appends(request()->query())->links() }}
</div>
