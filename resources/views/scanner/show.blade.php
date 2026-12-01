<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Scanner · {{ $link->event->name }}</title>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <style>
        body{margin:0;background:#E9F1FA;color:#142D3B;font-family:Arial,sans-serif}
        main{max-width:480px;margin:auto;padding:16px}
        .back-link{display:inline-flex;align-items:center;gap:8px;margin-bottom:16px;padding:10px 14px;border:1px solid #C7D8E5;border-radius:10px;background:#FFFFFF;color:#142D3B;font-size:14px;font-weight:bold;text-decoration:none}
        .back-link:hover{background:#E9F1FA;border-color:#00ABE4}
        .head{display:flex;justify-content:space-between;gap:12px}
        .count{color:#526B7A;font-weight:bold;text-align:right}
        #reader{border:1px solid #00ABE4!important;border-radius:16px;overflow:hidden;background:#FFFFFF}
        .card{margin-top:16px;padding:16px;border-radius:16px;border:1px solid #00ABE4;background:#FFFFFF}
        .manual{display:flex;gap:8px}
        .manual input{min-width:0;flex:1;padding:14px;border-radius:10px;border:1px solid #00ABE4;background:#FFFFFF;color:#142D3B}
        .manual button{border:0;border-radius:10px;background:#00ABE4;color:#FFFFFF;padding:0 16px;font-weight:bold}
        .result{display:none;margin-top:16px;padding:16px;border-radius:12px;color:#142D3B;line-height:1.55}
        .VALID{background:#E9F1FA;border:1px solid #00ABE4}
        .ALREADY_USED,.EXPIRED,.CANCELLED,.INVALID{background:#450a0a;border:1px solid #ef4444;color:#FFFFFF}
        .result p{margin:8px 0}
    </style>
</head>
<body>
<main>
    <a class="back-link" href="{{ route('admin.scanners') }}"><span aria-hidden="true">←</span> Kembali ke Admin</a>
    <div class="head">
        <div><small>CONCERTIFY SCANNER</small><h2>{{ $link->event->name }}</h2></div>
        <div class="count"><span id="count">{{ $checkedIn }}</span><br><small>CHECK-IN</small></div>
    </div>
    <div id="reader"></div>
    <div class="card">
        <p>Masukkan kode tiket manual</p>
        <div class="manual"><input id="code" placeholder="Kode tiket atau QR"><button id="submit">Validasi</button></div>
    </div>
    <div id="result" class="result" role="status" aria-live="polite"></div>
</main>
<script>
const endpoint = @json(route('scanner.validate', $token));
const csrf = document.querySelector('meta[name="csrf-token"]').content;
let scanning = true;

function addDetail(box, label, value) {
    if (!value) return;
    const row = document.createElement('p');
    const title = document.createElement('strong');
    title.textContent = `${label}: `;
    row.append(title, document.createTextNode(value));
    box.append(row);
}

async function validate(code) {
    if (!code) return;
    const box = document.getElementById('result');
    box.replaceChildren();
    box.className = 'result';
    box.style.display = 'block';

    try {
        const response = await fetch(endpoint, {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json'},
            body: JSON.stringify({code})
        });
        const result = await response.json();
        box.classList.add(result.code || 'INVALID');

        const heading = document.createElement('strong');
        heading.textContent = result.code === 'VALID'
            ? 'STATUS: TIKET VALID'
            : result.code === 'ALREADY_USED'
                ? 'STATUS: TIKET SUDAH DIGUNAKAN'
                : `STATUS: ${result.code || 'INVALID'}`;
        box.append(heading);
        addDetail(box, 'Pesan', result.message);

        if (result.data) {
            addDetail(box, 'Nama', result.data.name);
            addDetail(box, 'Ticket Code', result.data.code);
            addDetail(box, 'Kategori', result.data.category);
            addDetail(box, 'Seat', result.data.seat);
            addDetail(box, 'Status Check-in', result.code === 'VALID' ? 'Berhasil' : 'Sudah digunakan');
            addDetail(box, 'Check-in sebelumnya (WIB)', result.data.checked_in_at);
        }

        if (result.code === 'VALID') {
            document.getElementById('count').textContent = Number(document.getElementById('count').textContent) + 1;
        }
    } catch (error) {
        box.classList.add('INVALID');
        const message = document.createElement('p');
        message.textContent = 'Validasi gagal. Periksa koneksi dan coba lagi.';
        box.append(message);
    }
}

document.getElementById('submit').addEventListener('click', () => validate(document.getElementById('code').value.trim()));
document.getElementById('code').addEventListener('keydown', event => {
    if (event.key === 'Enter') validate(event.currentTarget.value.trim());
});

if (window.Html5Qrcode) {
    const scanner = new Html5Qrcode('reader');
    scanner.start({facingMode: 'environment'}, {fps: 10, qrbox: {width: 220, height: 220}}, text => {
        if (!scanning) return;
        scanning = false;
        document.getElementById('code').value = text;
        validate(text).finally(() => setTimeout(() => { scanning = true; }, 1800));
    }).catch(() => {
        document.getElementById('reader').textContent = 'Kamera tidak tersedia. Gunakan input manual.';
    });
}
</script>
</body>
</html>
