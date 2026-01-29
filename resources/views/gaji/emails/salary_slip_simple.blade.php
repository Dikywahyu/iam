@component('mail::message')
# Halo! {{ $employee->name }}

Informasi slip gaji Anda untuk periode **{{ $period->name }}** sudah tersedia.

Silakan klik tombol di bawah untuk melihat detail gaji Anda:

@component('mail::button', ['url' => $url])
Lihat Detail Gaji
@endcomponent

Terima kasih, Keuangan Cipta Wacana University
@endcomponent