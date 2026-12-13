<?php

use Illuminate\Support\Facades\Route;

$renderVoucher = function () {
    $html = '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Nusacart Voucher</title><style>body{font-family:Arial,sans-serif;background:#f4f6f9;margin:0;padding:20px;color:#1f2937}.card{max-width:480px;margin:0 auto;background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 12px rgba(0,0,0,.08)}.badge{display:inline-block;background:#fee2e2;color:#b91c1c;font-weight:bold;padding:4px 10px;border-radius:999px;font-size:12px}h1{margin:12px 0 6px;font-size:22px}.voucher{border:1px dashed #ef4444;background:#fff5f5;border-radius:8px;padding:12px;margin-top:14px}.code{font-size:18px;font-weight:bold;color:#dc2626;letter-spacing:1px}</style></head><body><div class="card"><span class="badge">Nusacart Promo</span><h1>Portal Voucher &amp; Diskon</h1><p>Halaman voucher Nusacart berhasil tampil lewat Ngrok.</p><div class="voucher"><div>Kode Voucher Aktif:</div><div class="code">NUSAHEMAT50</div><p style="margin:6px 0 0;font-size:12px;">Diskon hingga 50% untuk transaksi terpilih.</p></div></div></body></html>';
    return response($html, 200)->header('Content-Type', 'text/html; charset=UTF-8');
};

Route::get('/', $renderVoucher);
Route::get('/vouchers', $renderVoucher);
Route::get('/api/users', function () {
    return \App\Models\User::all();
});