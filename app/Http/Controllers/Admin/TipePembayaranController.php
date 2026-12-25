<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipePembayaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TipePembayaranController extends Controller
{
    // READ
    public function index()
    {
        $tipePembayarans = TipePembayaran::withCount('orders')->orderBy('nama')->get();

        return view('admin.payment-type.index', compact('tipePembayarans'));
    }

    // CREATE
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('tipe_pembayarans', 'nama')],
        ]);

        TipePembayaran::create($data);

        return redirect()->route('admin.payment-types.index')
            ->with('success', 'Tipe pembayaran berhasil ditambahkan.');
    }

    // UPDATE
    public function update(Request $request, TipePembayaran $tipePembayaran)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100',
                Rule::unique('tipe_pembayarans', 'nama')->ignore($tipePembayaran->id)],
        ]);

        $tipePembayaran->update($data);

        return redirect()->route('admin.payment-types.index')
            ->with('success', 'Tipe pembayaran berhasil diperbarui.');
    }

    // DELETE
    public function destroy(TipePembayaran $tipePembayaran)
    {
        // Tipe yang sudah dipakai transaksi tidak boleh dihapus
        if ($tipePembayaran->orders()->exists()) {
            return redirect()->route('admin.payment-types.index')
                ->with('error', 'Tipe pembayaran sudah dipakai pada pesanan, tidak dapat dihapus.');
        }

        $tipePembayaran->delete();

        return redirect()->route('admin.payment-types.index')
            ->with('success', 'Tipe pembayaran berhasil dihapus.');
    }
}
