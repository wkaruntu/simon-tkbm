<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black-700 dark:text-black-300 leading-tight">
            {{ __('Manajemen Mesin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-50 dark:bg-black-700 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <!-- Tombol Tambah & Notifikasi -->
                    <div class="flex justify-end items-center mb-6">
                        <div id="notification" class="hidden transition-opacity duration-300"></div>
                        <button onclick="openCreateModal()" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            Tambah Mesin Baru
                        </button>
                    </div>

                    <!-- Tabel Data Mesin -->
                    <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
                        <table class="w-full text-sm text-left text-white-500 dark:text-white-400">
                            <thead class="text-xs text-blue-700 uppercase bg-blue-50 dark:bg-blue-700 dark:text-blue-400">
                                <tr>
                                    <th scope="col" class="py-3 px-6 font-medium text-white-900 whitespace-nowrap dark:text-white">Nama Mesin</th>
                                    <th scope="col" class="py-3 px-6 font-medium text-white-900 whitespace-nowrap dark:text-white">Alamat IP</th>
                                    <th scope="col" class="py-3 px-6 font-medium text-white-900 whitespace-nowrap dark:text-white">Nama Pengguna</th>
                                    <th scope="col" class="py-3 px-6 font-medium text-white-900 whitespace-nowrap dark:text-white">Status</th>
                                    <th scope="col" class="py-3 px-6 font-medium text-white-900 whitespace-nowrap dark:text-white text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($machines as $machine)
                                <tr class="bg-white border-b dark:bg-white-800 dark:border-white-700 hover:bg-white-50 dark:hover:bg-white-600">
                                    <td class="py-4 px-6 font-medium text-white-900 whitespace-nowrap dark:text-black">{{ $machine->name }}</td>
                                    <td class="py-4 px-6 font-medium text-white-900 whitespace-nowrap dark:text-black">{{ $machine->ip_address }}</td>
                                    <td class="py-4 px-6 font-medium text-white-900 whitespace-nowrap dark:text-black">{{ $machine->username }}</td>
                                    <td class="py-4 px-6 font-medium text-white-900 whitespace-nowrap dark:text-black">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $machine->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $machine->status == 'active' ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <button onclick="openEditModal({{ $machine->id }})" class="font-medium text-blue-600 dark:text-blue-500 hover:underline mr-3">Ubah</button>
                                        <button onclick="openDeleteModal({{ $machine->id }})" class="font-medium text-red-600 dark:text-red-500 hover:underline">Hapus</button>
                                    </td>
                                </tr>
                                @empty
                                    <tr class="bg-white border-b dark:bg-white-800 dark:border-white-700">
                                        <td colspan="5" class="py-4 px-6 text-center text-gray-500 dark:text-gray-400">Tidak ada data mesin.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk Create/Edit -->
<div id="machineModal" class="fixed inset-0 z-50 items-center justify-center hidden bg-black bg-opacity-50 transition-opacity">
    <div class="relative bg-white rounded-lg shadow-xl max-w-lg w-full p-6 mx-4 sm:mx-0">
        <div class="flex items-start justify-between pb-4 border-b rounded-t border-gray-300">
            <h3 id="modalTitle" class="text-xl font-semibold text-gray-900">Tambah/Ubah Mesin</h3>
            <button type="button" onclick="closeMachineModal()" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
        <form id="machineForm" class="space-y-4 mt-4">
            @csrf
            <input type="hidden" id="methodField" name="_method" value="POST">
            <div id="errorMessages" class="hidden p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg"></div>
            <div>
                <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Nama Mesin</label>
                <input type="text" name="name" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
            </div>
            <div>
                <label for="ip_address" class="block mb-2 text-sm font-medium text-gray-900">Alamat IP</label>
                <input type="text" name="ip_address" id="ip_address" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
            </div>
            <div>
                <label for="username" class="block mb-2 text-sm font-medium text-gray-900">Nama Pengguna</label>
                <input type="text" name="username" id="username" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
            </div>
            <div>
                <label for="password" class="block mb-2 text-sm font-medium text-gray-900">Kata Sandi</label>
                <input type="password" name="password" id="password" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                <small id="passwordHelp" class="text-gray-500"></small>
            </div>
            <div>
                <label for="status" class="block mb-2 text-sm font-medium text-gray-900">Status</label>
                <select id="status" name="status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                    <option value="active">Aktif</option>
                    <option value="inactive">Tidak Aktif</option>
                </select>
            </div>
            <div class="flex justify-end pt-4 border-t border-gray-200">
                <button type="button" onclick="closeMachineModal()" class="text-gray-700 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg border border-gray-300 text-sm font-medium px-5 py-2.5 hover:text-gray-900 mr-2">Batal</button>
                <button id="submitButton" type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5">Simpan</button>
            </div>
        </form>
    </div>
</div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="fixed inset-0 z-50 items-center justify-center hidden bg-black bg-opacity-50">
        <div class="relative bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full p-6 mx-4 sm:mx-0">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Apakah Anda yakin ingin menghapus mesin ini?</h3>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-end">
                    <button type="button" onclick="closeDeleteModal()" class="mr-2 px-4 py-2 rounded-lg bg-gray-300 text-gray-800 hover:bg-gray-400">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">Hapus</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const machineModal = document.getElementById('machineModal');
        const machineForm = document.getElementById('machineForm');
        const modalTitle = document.getElementById('modalTitle');
        const submitButton = document.getElementById('submitButton');
        const passwordHelp = document.getElementById('passwordHelp');
        const methodField = document.getElementById('methodField');
        const errorMessages = document.getElementById('errorMessages');

        // Open Create Modal
        function openCreateModal() {
            machineForm.reset();
            machineForm.action = "{{ route('machines.store') }}";
            methodField.value = "POST";
            modalTitle.textContent = "Tambah Mesin Baru";
            submitButton.textContent = "Simpan Mesin";
            passwordHelp.textContent = "";
            document.getElementById('password').required = true;
            errorMessages.classList.add('hidden');
            machineModal.classList.remove('hidden');
            machineModal.classList.add('flex');
        }

        // Open Edit Modal
        async function openEditModal(id) {
            machineForm.reset();
            errorMessages.classList.add('hidden');

            try {
                const response = await fetch(`/machines/${id}`);
                if (!response.ok) throw new Error('Mesin tidak ditemukan');
                const machine = await response.json();

                machineForm.action = `/machines/${id}`;
                methodField.value = "PUT";
                modalTitle.textContent = "Ubah Mesin";
                submitButton.textContent = "Perbarui Mesin";
                passwordHelp.textContent = "Kosongkan jika tidak ingin mengubah kata sandi.";
                document.getElementById('password').required = false;

                document.getElementById('name').value = machine.name;
                document.getElementById('ip_address').value = machine.ip_address;
                document.getElementById('username').value = machine.username;
                document.getElementById('status').value = machine.status;

                machineModal.classList.remove('hidden');
                machineModal.classList.add('flex');
            } catch (error) {
                console.error('Error fetching machine data:', error);
                showNotification('Gagal memuat data mesin.', 'red');
            }
        }

        // Close Modal
        function closeMachineModal() {
            machineModal.classList.add('hidden');
            machineModal.classList.remove('flex');
        }

        // Handle form submit
        machineForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const url = this.action;

            if (methodField.value === 'PUT') {
                formData.append('_method', 'PUT');
            }

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                const result = await response.json();

                if (!response.ok) {
                    if (result.errors) {
                        let errorsHtml = '<ul>';
                        for (const error of Object.values(result.errors)) {
                            errorsHtml += `<li>${error[0]}</li>`;
                        }
                        errorsHtml += '</ul>';
                        errorMessages.innerHTML = errorsHtml;
                        errorMessages.classList.remove('hidden');
                    }
                    throw new Error(result.message || 'Terjadi kesalahan.');
                }

                closeMachineModal();
                showNotification(result.success, 'green');
                setTimeout(() => window.location.reload(), 1500);

            } catch (error) {
                console.error('Form submission error:', error);
                if (!errorMessages.innerHTML) {
                    showNotification('Terjadi kesalahan tak terduga. Silakan coba lagi.', 'red');
                }
            }
        });

        // Notification
        function showNotification(message, color) {
            const notification = document.getElementById('notification');
            notification.textContent = message;
            notification.className = `p-2 rounded-lg text-sm text-white bg-${color}-500`;
            notification.classList.remove('hidden');
            setTimeout(() => {
                notification.classList.add('hidden');
            }, 3000);
        }

        // Delete modal
        const deleteModal = document.getElementById('deleteModal');
        const deleteForm = document.getElementById('deleteForm');
        function openDeleteModal(id) {
            deleteForm.action = `/machines/${id}`;
            deleteModal.classList.remove('hidden');
            deleteModal.classList.add('flex');
        }
        function closeDeleteModal() {
            deleteModal.classList.add('hidden');
            deleteModal.classList.remove('flex');
        }
    </script>
</x-app-layout>
