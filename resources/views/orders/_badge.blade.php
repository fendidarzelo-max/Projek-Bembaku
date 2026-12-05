@php
    $map = ['menunggu' => 'warning text-dark', 'dibayar' => 'primary', 'dikirim' => 'info text-dark', 'selesai' => 'success', 'dibatalkan' => 'danger'];
@endphp
<span class="badge bg-{{ $map[$status] ?? 'secondary' }}">{{ $status }}</span>
