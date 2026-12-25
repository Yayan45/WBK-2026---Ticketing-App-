<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\DetailOrder;
use App\Models\Order;
use App\Models\Tiket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
  {
    $user = Auth::user();
    $orders = Order::where('user_id', $user->id)->with('event')->orderBy('created_at', 'desc')->get();
    
    return view('orders.index', compact('orders'));
  }

  // show a specific order
  public function show(Order $order)
  {
    // user hanya boleh melihat pesanannya sendiri
    abort_unless($order->user_id === Auth::id(), 403);

    $order->load('detailOrders.tiket', 'event', 'tipePembayaran');
    return view('orders.show', compact('order'));
  }

  // store an order (AJAX POST)
  public function store(Request $request)
  {

    $data = $request->validate([
      'event_id' => 'required|exists:events,id',
      'tipe_pembayaran_id' => 'required|integer|exists:tipe_pembayarans,id',
      'items' => 'required|array|min:1',
      // distinct: tiket yang sama tidak boleh muncul dua kali
      'items.*.tiket_id' => 'required|integer|distinct|exists:tikets,id',
      'items.*.jumlah' => 'required|integer|min:1',
    ]);

    $user = Auth::user();

    try {
      // transaction
      $order = DB::transaction(function () use ($data, $user) {
        $total = 0;
        $lines = [];

        // urutkan berdasarkan id agar urutan lock konsisten (mengurangi risiko deadlock)
        foreach (collect($data['items'])->sortBy('tiket_id') as $it) {
          // tiket harus milik event yang dipesan
          $t = Tiket::where('event_id', $data['event_id'])
            ->lockForUpdate()
            ->findOrFail($it['tiket_id']);

          if ($t->stok < $it['jumlah']) {
            throw new \Exception("Stok tidak cukup untuk tipe: {$t->tipe}");
          }

          // harga diambil dari database, bukan dari client
          $subtotal = $t->harga * $it['jumlah'];
          $total += $subtotal;
          $lines[] = [$t, $it['jumlah'], $subtotal];
        }

        $order = Order::create([
          'user_id' => $user->id,
          'event_id' => $data['event_id'],
          'tipe_pembayaran_id' => $data['tipe_pembayaran_id'],
          'order_date' => Carbon::now(),
          'total_harga' => $total,
        ]);

        foreach ($lines as [$t, $jumlah, $subtotal]) {
          DetailOrder::create([
            'order_id' => $order->id,
            'tiket_id' => $t->id,
            'jumlah' => $jumlah,
            'subtotal_harga' => $subtotal,
          ]);

          // reduce stock
          $t->decrement('stok', $jumlah);
        }

        return $order;
      });

      // flash success message to session so it appears after redirect
      session()->flash('success', 'Pesanan berhasil dibuat.');

      return response()->json(['ok' => true, 'order_id' => $order->id, 'redirect' => route('orders.index')]);
    } catch (\Exception $e) {
      return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
    }
  }
}
