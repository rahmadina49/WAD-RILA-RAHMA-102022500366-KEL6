<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nusacart - Portal Voucher & Diskon</title>
<style>
  *{box-sizing:border-box;margin:0;padding:0;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif}
  body{background:#f3f4f6;color:#111827;padding:16px}
  .container{max-width:460px;margin:0 auto}
  .header{background:linear-gradient(135deg,#dc2626,#ea580c);color:#fff;padding:20px;border-radius:16px;margin-bottom:16px;box-shadow:0 8px 20px rgba(220,38,38,.2)}
  .header h1{font-size:20px;margin-bottom:4px}
  .header p{font-size:13px;opacity:.9}
  .card{background:#fff;border-radius:14px;padding:16px;margin-bottom:12px;box-shadow:0 2px 8px rgba(0,0,0,.06);border-left:5px solid #dc2626}
  .tag{display:inline-block;background:#fee2e2;color:#b91c1c;font-size:11px;font-weight:700;padding:3px 10px;border-radius:99px;margin-bottom:8px}
  .title{font-size:16px;font-weight:700;margin-bottom:4px}
  .desc{font-size:13px;color:#4b5563;margin-bottom:12px}
  .code-box{display:flex;justify-content:space-between;align-items:center;background:#f9fafb;border:1.5px dashed #d1d5db;padding:10px 12px;border-radius:10px}
  .code{font-family:monospace;font-size:15px;font-weight:700;color:#dc2626;letter-spacing:1px}
  .btn{background:#dc2626;color:#fff;border:none;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer}
</style>
</head>
<body>
<div class="container">
  <div class="header">
    <h1>Nusacart Voucher</h1>
    <p>Klaim promo & diskon spesial belanja Anda</p>
  </div>
  <div class="card">
    <span class="tag">DISKON 50%</span>
    <div class="title">Promo Pengguna Baru Nusacart</div>
    <div class="desc">Potongan langsung 50% maks. Rp25.000 untuk semua kategori produk.</div>
    <div class="code-box">
      <span class="code">NUSAHEMAT50</span>
      <button class="btn" onclick="alert('Kode NUSAHEMAT50 berhasil disalin!')">Klaim</button>
    </div>
  </div>
  <div class="card" style="border-left-color:#ea580c">
    <span class="tag" style="background:#ffedd5;color:#c2410c">GRATIS ONGKIR</span>
    <div class="title">Gratis Ongkir Se-Indonesia</div>
    <div class="desc">Minimal belanja Rp30.000 tanpa batas waktu pengiriman.</div>
    <div class="code-box">
      <span class="code" style="color:#c2410c">ONGKIRFREE</span>
      <button class="btn" style="background:#ea580c" onclick="alert('Kode ONGKIRFREE berhasil disalin!')">Klaim</button>
    </div>
  </div>
</div>
</body>
</html>
