<div style="background:#E9F1FA;padding:40px;font-family:Arial,sans-serif;color:#142D3B">
    <div style="max-width:600px;margin:auto">
        <h1 style="color:#00ABE4">CONCERTIFY — E-TICKET</h1>
        <h2>Pendaftaran Anda berhasil</h2>
        <p>Halo {{ $registration->attendee->name }}, tiket untuk <strong>{{ $registration->event->name }}</strong> sudah terbit.</p>
        <p style="color:#526B7A">{{ $registration->event->starts_at->format('d M Y · H:i') }} WIB · {{ $registration->event->location }}</p>
        <p>Kode registrasi: <strong>{{ $registration->code }}</strong></p>

        @foreach($registration->tickets as $ticket)
            <div style="background:#FFFFFF;border:1px solid #00ABE4;border-radius:16px;padding:16px;margin-top:12px;text-align:center">
                @if($ticket->qr_path)
                    <img src="{{ $message->embed(storage_path('app/public/'.$ticket->qr_path)) }}" alt="QR E-Ticket {{ $ticket->code }}" style="width:180px;height:180px;display:block;margin:0 auto 12px">
                @endif
                <p style="text-align:center"><strong>{{ $ticket->code }}</strong></p>
                <p style="text-align:center">{{ $ticket->ticketCategory->name }} · Seat {{ $ticket->seat_number }}</p>
                <p style="text-align:center">{{ $registration->attendee->name }} · {{ $registration->attendee->email }}</p>
            </div>
        @endforeach

        <p>Tunjukkan QR Code masing-masing tiket kepada petugas saat check-in.</p>
        <p style="color:#526B7A;font-size:12px">© CONCERTIFY</p>
    </div>
</div>
