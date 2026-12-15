<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DokuPaymentController extends Controller
{
    public function index()
    {
        return view('checkout');
    }

    public function process(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'customer_name' => 'required|string',
            'customer_email' => 'required|email',
        ]);

        $clientId = trim(config('services.doku.client_id'));
        $secretKey = trim(config('services.doku.secret_key'));
        $baseUrl = config('services.doku.url');

        $invoiceNumber = 'INV-' . time();
        $requestId = (string) Str::uuid(); // Menggunakan UUID lebih aman untuk Request-Id DOKU
        $timestamp = gmdate("Y-m-d\TH:i:s\Z");
        $targetPath = '/checkout/v1/payment';

        // 1. Susun payload sesuai standar spesifikasi DOKU Checkout
        $payload = [
            'order' => [
                'amount' => (int) $request->amount,
                'invoice_number' => $invoiceNumber,
                'currency' => 'IDR',
                'callback_url' => route('doku.index'),
                'auto_redirect' => true
            ],
            'customer' => [
                'name' => $request->customer_name,
                'email' => $request->customer_email,
            ]
        ];

        // 2. Buat JSON Body dengan opsi penataan yang konsisten
        $jsonBody = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        
        // 3. Hitung Digest (Hash SHA-256 dari string JSON mentah, lalu base64)
        $digestValue = base64_encode(hash('sha256', $jsonBody, true));

        // 4. Susun Component Signature persis sesuai urutan header DOKU
        $componentSignature = "Client-Id:" . $clientId . "\n" .
                              "Request-Id:" . $requestId . "\n" .
                              "Request-Timestamp:" . $timestamp . "\n" .
                              "Target-Path:" . $targetPath . "\n" .
                              "Digest:" . $digestValue;

        // 5. Generate HMAC-SHA256
        $signature = base64_encode(hash_hmac('sha256', $componentSignature, $secretKey, true));
        $finalSignature = "HMAC " . $signature;

        // 6. Kirim HTTP Request menggunakan body mentah (json string) agar tidak ada pergeseran format
        $response = Http::withHeaders([
            'Client-Id' => $clientId,
            'Request-Id' => $requestId,
            'Request-Timestamp' => $timestamp,
            'Signature' => $finalSignature,
            'Content-Type' => 'application/json',
        ])->send('POST', $baseUrl . $targetPath, [
            'body' => $jsonBody
        ]);

        if ($response->successful()) {
            $data = $response->json();
            return redirect($data['response']['payment']['url']);
        }

        return back()->withErrors('Gagal memproses pembayaran ke DOKU: ' . $response->body());
    }
}