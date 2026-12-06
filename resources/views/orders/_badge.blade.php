@php
    $map = [
        'menunggu'   => 'bg-amber-100 text-amber-800 border border-amber-200',
        'dibayar'    => 'bg-blue-100 text-blue-800 border border-blue-200',
        'dikirim'    => 'bg-indigo-100 text-indigo-800 border border-indigo-200',
        'selesai'    => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
        'dibatalkan' => 'bg-red-100 text-red-700 border border-red-200',
    ];
@endphp
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wide {{ $map[$status] ?? 'bg-gray-100 text-gray-700' }}">
    {{ $status }}
</span>
