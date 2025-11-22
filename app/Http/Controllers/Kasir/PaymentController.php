<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\MidtransQrisService;

class PaymentController extends Controller
{
    public function create(Order $order)
    {
        if (!in_array($order->status, ['ordered', 'done'])) {
            return back()->with('success', 'Order tidak valid untuk pembayaran.');
        }
        $methods = ['cash' => 'Cash', 'qris' => 'QRIS', 'card' => 'Kartu'];
        return view('kasir.payments.create', compact('order', 'methods'));
    }

    public function store(Request $request, Order $order)
    {
        if (!in_array($order->status, ['ordered', 'done'])) {
            return back()->with('success', 'Order tidak valid untuk pembayaran.');
        }

        $data = $request->validate([
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:50',
        ]);

        // Mock QRIS flow: if method is qris, redirect to QR display page instead of immediately storing payment
        if ($data['payment_method'] === 'qris') {
            // Simpan amount di query agar bisa ditampilkan pada halaman QR
            return redirect()->route('kasir.payments.qris', [
                'order' => $order->id,
                'amount' => $data['amount'],
            ]);
        }

        DB::transaction(function () use ($order, $data) {
            Payment::create([
                'order_id' => $order->id,
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'],
                'payment_date' => now(),
            ]);

            $paid = $order->paid_amount + $data['amount'];
            $status = $paid >= $order->total_amount ? 'paid' : $order->status;
            $order->update([
                'paid_amount' => $paid,
                'payment_method' => $data['payment_method'],
                'status' => $status,
            ]);

            ActivityLog::create([
                'user_id' => auth()->id(),
                'activity' => "Pembayaran order {$order->order_number} sebesar Rp {$data['amount']} via {$data['payment_method']}",
            ]);
        });

        return redirect()->route('kasir.payments.receipt', $order)->with('success', 'Pembayaran berhasil diproses.');
    }

    // Tampilkan halaman QR (mock) untuk pelanggan melakukan scan
    public function qris(Request $request, Order $order)
    {
        if (!in_array($order->status, ['ordered', 'done'])) {
            return back()->with('success', 'Order tidak valid untuk pembayaran.');
        }

        $amount = (float) ($request->query('amount') ?? max($order->total_amount - $order->paid_amount, 0));

        $qr_payload = null; // demo text QR
        $qr_string = null;  // provider QR EMV string
        $qr_url = null;     // provider QR image URL if any

        $service = new MidtransQrisService();
        if ($service->isConfigured()) {
            // Create or reuse a pending QR payment for this order (simple approach: always create new)
            try {
                $res = $service->createCharge($order, $amount);

                // Simpan payment record pending
                $payment = Payment::create([
                    'order_id' => $order->id,
                    'amount' => $amount,
                    'payment_method' => 'qris',
                    'payment_date' => now(),
                    'provider' => 'midtrans',
                    'provider_ref' => $res['provider_ref'] ?? null,
                    'qr_string' => $res['qr_string'] ?? null,
                    'qr_url' => $res['qr_url'] ?? null,
                    'gateway_status' => 'pending',
                ]);

                $qr_string = $payment->qr_string;
                $qr_url = $payment->qr_url;
            } catch (\Throwable $e) {
                // Fallback ke demo jika gagal
                $qr_payload = sprintf(
                    'STORE=CaffeCoffe;ORDER=%s;AMOUNT=%.2f;TIME=%s',
                    $order->order_number,
                    $amount,
                    now()->toIso8601String()
                );
            }
        } else {
            // Demo QR tanpa provider
            $qr_payload = sprintf(
                'STORE=CaffeCoffe;ORDER=%s;AMOUNT=%.2f;TIME=%s',
                $order->order_number,
                $amount,
                now()->toIso8601String()
            );
        }

        return view('kasir.payments.qris', compact('order', 'amount', 'qr_payload', 'qr_string', 'qr_url'));
    }

    // Konfirmasi pembayaran QRIS (mock). Di real integration, ini dilakukan via webhook dari provider.
    public function qrisConfirm(Request $request, Order $order)
    {
        if (!in_array($order->status, ['ordered', 'done'])) {
            return back()->with('success', 'Order tidak valid untuk pembayaran.');
        }

        $data = $request->validate([
            'amount' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($order, $data) {
            Payment::create([
                'order_id' => $order->id,
                'amount' => $data['amount'],
                'payment_method' => 'qris',
                'payment_date' => now(),
            ]);

            $paid = $order->paid_amount + $data['amount'];
            $status = $paid >= $order->total_amount ? 'paid' : $order->status;
            $order->update([
                'paid_amount' => $paid,
                'payment_method' => 'qris',
                'status' => $status,
            ]);

            ActivityLog::create([
                'user_id' => auth()->id(),
                'activity' => "Pembayaran QRIS (mock) order {$order->order_number} sebesar Rp {$data['amount']}",
            ]);
        });

        return redirect()->route('kasir.payments.receipt', $order)->with('success', 'Pembayaran QRIS berhasil dikonfirmasi.');
    }

    // Polling status sederhana untuk QRIS (mengembalikan status latest payment QRIS)
    public function qrisStatus(Order $order)
    {
        $payment = $order->payments()
            ->where('payment_method', 'qris')
            ->orderByDesc('id')
            ->first();

        if (!$payment) {
            return response()->json(['status' => 'none']);
        }

        return response()->json([
            'status' => $payment->gateway_status ?? ($order->status === 'paid' ? 'success' : 'pending'),
            'order_status' => $order->status,
        ]);
    }

    // Webhook penerimaan notifikasi Midtrans (sederhana, tanpa verifikasi signature mendalam; tambahkan untuk produksi)
    public function midtransWebhook(Request $request)
    {
        $payload = $request->all();
        $transactionId = $payload['transaction_id'] ?? null;
        $orderId = $payload['order_id'] ?? null;
        $statusMapped = (new MidtransQrisService())->mapWebhookStatus($payload);

        if (!$transactionId && !$orderId) {
            return response()->json(['ok' => true]);
        }

        // Cari payment berdasarkan provider_ref atau terakhir untuk order
        $payment = Payment::query()
            ->when($transactionId, fn($q) => $q->where('provider_ref', $transactionId))
            ->when(!$transactionId && $orderId, fn($q) => $q->where('provider_ref', $orderId))
            ->orderByDesc('id')
            ->first();

        if ($payment) {
            $payment->gateway_status = $statusMapped;
            if ($statusMapped === 'success' && !$payment->paid_at) {
                $payment->paid_at = now();
            }
            $payment->save();

            // Update order jika success
            $order = $payment->order;
            if ($statusMapped === 'success' && in_array($order->status, ['ordered','done'])) {
                DB::transaction(function () use ($order, $payment) {
                    $paid = $order->paid_amount + $payment->amount;
                    $status = $paid >= $order->total_amount ? 'paid' : $order->status;
                    $order->update([
                        'paid_amount' => $paid,
                        'payment_method' => 'qris',
                        'status' => $status,
                    ]);

                    ActivityLog::create([
                        'user_id' => auth()->id() ?: null,
                        'activity' => "Webhook Midtrans: pembayaran QRIS order {$order->order_number} sebesar Rp {$payment->amount} -> {$status}",
                    ]);
                });
            }
        }

        return response()->json(['ok' => true]);
    }

    public function receipt(Order $order)
    {
        $order->load(['items.menu', 'payments']);
        return view('kasir.payments.receipt', compact('order'));
    }

    public function receiptPdf(Order $order)
    {
        $order->load(['items.menu', 'payments']);
        $pdf = Pdf::loadView('kasir.payments.receipt_pdf', [
            'order' => $order,
            'generated_at' => now(),
        ])->setPaper('a5', 'portrait');

        return $pdf->download('struk-'.$order->order_number.'.pdf');
    }
}
