<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>E-Ticket {{ $ticket->code }} — CONCERTIFY</title>
    <style>
        body{margin:0;padding:32px;background:#E9F1FA;color:#142D3B;font-family:Arial,sans-serif}
        article{max-width:680px;margin:auto;overflow:hidden;border:1px solid #00ABE4;border-radius:20px;background:#FFFFFF;color:#142D3B}
        header,section,footer{padding:24px}
        header{border-bottom:1px dashed #00ABE4}
        h1{margin:12px 0;font-size:26px}
        .brand{display:flex;align-items:center;gap:10px;color:#00ABE4;font-size:13px;font-weight:800;letter-spacing:2px}
        .brand img{width:38px;height:38px}
        .details{display:grid;grid-template-columns:1fr 1fr;gap:18px}
        .label{margin-bottom:5px;color:#526B7A;font-size:12px}
        .value{font-weight:700}
        .seat{display:inline-block;margin-top:20px;padding:12px 16px;border-radius:10px;background:#E9F1FA;color:#142D3B;font-weight:800}
        .qr{display:block;width:210px;height:210px;margin:24px auto 0}
        footer{border-top:1px solid #00ABE4;color:#526B7A;font-size:12px}
        @media print{body{padding:0;background:#FFFFFF}article{border:0}}
        @media(max-width:480px){body{padding:12px}.details{grid-template-columns:1fr}}
    </style>
</head>
<body>
<article>
    <header>
        <div class="brand"><img src="{{ asset('concertify-mark.svg') }}" alt=""> CONCERTIFY — E-TICKET</div>
        <h1>{{ $ticket->event->name }}</h1>
        <p>{{ $ticket->event->starts_at->format('d F Y · H:i') }} WIB · {{ $ticket->event->location }}</p>
    </header>
    <section>
        <div class="details">
            <div><p class="label">Nama pengunjung</p><p class="value">{{ $ticket->attendee->name }}</p></div>
            <div><p class="label">Email</p><p class="value">{{ $ticket->attendee->email }}</p></div>
            <div><p class="label">Kode tiket</p><p class="value">{{ $ticket->code }}</p></div>
            <div><p class="label">Kategori</p><p class="value">{{ $ticket->ticketCategory->name }}</p></div>
        </div>
        <div class="seat">SEAT {{ $ticket->seat_number }}</div>
        <img class="qr" src="{{ $qrCode }}" alt="QR E-Ticket {{ $ticket->code }}">
    </section>
    <footer>QR Code berlaku satu kali untuk check-in. Tunjukkan tiket ini kepada petugas saat memasuki event.</footer>
</article>
</body>
</html>
