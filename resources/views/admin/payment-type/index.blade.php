<x-layouts.admin title="Manajemen Tipe Pembayaran">
    <div class="container mx-auto p-10">
        @if (session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error mb-4">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error mb-4">{{ $errors->first() }}</div>
        @endif

        <div class="flex">
            <h1 class="text-3xl font-semibold mb-4">Manajemen Tipe Pembayaran</h1>
            <button class="btn btn-primary ml-auto" onclick="add_modal.showModal()">Tambah Tipe</button>
        </div>

        <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th class="w-1/2">Nama Tipe Pembayaran</th>
                        <th>Dipakai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tipePembayarans as $tipe)
                        <tr>
                            <th>{{ $loop->iteration }}</th>
                            <td>{{ $tipe->nama }}</td>
                            <td>{{ $tipe->orders_count }} pesanan</td>
                            <td class="flex gap-2">
                                <button class="btn btn-sm btn-primary" onclick="openEditModal(this)"
                                    data-url="{{ route('admin.payment-types.update', $tipe) }}"
                                    data-nama="{{ $tipe->nama }}">Edit</button>
                                <button class="btn btn-sm bg-red-500 text-white" onclick="openDeleteModal(this)"
                                    data-url="{{ route('admin.payment-types.destroy', $tipe) }}">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada tipe pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <dialog id="add_modal" class="modal">
        <form method="POST" action="{{ route('admin.payment-types.store') }}" class="modal-box">
            @csrf
            <h3 class="text-lg font-bold mb-4">Tambah Tipe Pembayaran</h3>
            <input type="text" name="nama" maxlength="100" required class="input input-bordered w-full"
                placeholder="Contoh: Transfer Bank" />
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <button class="btn" type="button" onclick="add_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    <dialog id="edit_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('PUT')
            <h3 class="text-lg font-bold mb-4">Edit Tipe Pembayaran</h3>
            <input type="text" name="nama" id="edit_nama" maxlength="100" required class="input input-bordered w-full" />
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <button class="btn" type="button" onclick="edit_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    <dialog id="delete_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('DELETE')
            <h3 class="text-lg font-bold mb-4">Hapus Tipe Pembayaran</h3>
            <p>Apakah Anda yakin ingin menghapus tipe pembayaran ini?</p>
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Hapus</button>
                <button class="btn" type="button" onclick="delete_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    <script>
        function openEditModal(button) {
            document.querySelector('#edit_modal form').action = button.dataset.url;
            document.getElementById('edit_nama').value = button.dataset.nama;
            edit_modal.showModal();
        }

        function openDeleteModal(button) {
            document.querySelector('#delete_modal form').action = button.dataset.url;
            delete_modal.showModal();
        }
    </script>
</x-layouts.admin>
