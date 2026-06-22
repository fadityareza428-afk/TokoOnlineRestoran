<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\OrderPlaced;

class CheckoutController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')->orderBy('created_at', 'desc')->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'nullable|string',
            'items.*.name' => 'required|string',
            'items.*.price' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
            'total' => 'required|integer',
        ]);

        try {
            $availableIds = MenuItem::where('is_available', true)->pluck('id')->map(fn($id) => (string) $id);
            $unavailable = [];

            foreach ($data['items'] as $it) {
                if (isset($it['id']) && $it['id'] !== '' && !$availableIds->contains($it['id'])) {
                    $unavailable[] = $it['name'];
                }
            }

            if (!empty($unavailable)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Item berikut tidak tersedia: ' . implode(', ', $unavailable),
                    'unavailable_items' => $unavailable,
                ], 409);
            }

            $refCode = 'INV-' . now()->format('ymd') . '-' . strtoupper(Str::random(6));

            $order = Order::create([
                'total' => $data['total'],
                'status' => 'pending',
                'reference_code' => $refCode,
            ]);

            foreach ($data['items'] as $it) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $it['id'] ?? null,
                    'name' => $it['name'],
                    'price' => $it['price'],
                    'quantity' => $it['quantity'],
                ]);
            }

            // attempt to send notification email to configured address (mail.from.address)
            try {
                $notifyTo = config('mail.from.address') ?: env('ORDER_NOTIFICATION_EMAIL', null);
                if ($notifyTo) {
                    Mail::to($notifyTo)->send(new OrderPlaced($order));
                }
            } catch (\Throwable $e) {
                Log::error('Order email failed: ' . $e->getMessage());
            }

            $order->load('items');

            $barcodeUrl = 'https://barcode.tec-it.com/barcode.ashx?data=' . urlencode($refCode) . '&code=Code128&translate-esc=true&dpi=96&imagetype=png';

            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'reference_code' => $refCode,
                'barcode_url' => $barcodeUrl,
                'order' => $order,
            ]);
        } catch (\Throwable $e) {
            Log::error('Checkout error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal membuat pesanan'], 500);
        }
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}
