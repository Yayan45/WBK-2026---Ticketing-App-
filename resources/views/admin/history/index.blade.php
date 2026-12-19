<x-layouts.admin title="History Pembelian">
    <div class="container p-10 mx-auto">
        <div class="flex">
            <h1 class="mb-4 text-3xl font-semibold">History Pembelian</h1>
        </div>
        <div class="p-5 overflow-x-auto bg-white shadow-xs rounded-box">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pembeli</th>
                        <th>Event</th>
                        <th>Tanggal Pembelian</th>
                        <th>Total Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($histories as $index => $history)
                    <tr>
                        <th>{{ $index + 1 }}</th>
                        <td>{{ $history->user->name }}</td>
                        <td>{{ $history->event?->judul ?? '-' }}</td>
                        <td>{{ $history->created_at->format('d M Y') }}</td>
                        <td>{{ number_format($history->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('admin.histories.show', $history->id) }}" class="text-white btn btn-sm btn-info">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada history pembelian tersedia.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>
