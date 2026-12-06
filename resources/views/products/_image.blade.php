@php
    $lower = strtolower($product->name ?? '');
    if (str_contains($lower, 'srintil')) {
        $imgFile = 'img/srinthil_super.svg';
    } elseif (str_contains($lower, 'madura')) {
        $imgFile = 'img/madura_b.svg';
    } elseif (str_contains($lower, 'besuki') || str_contains($lower, 'kasturi')) {
        $imgFile = 'img/kasturi_a.svg';
    } elseif (str_contains($lower, 'temanggung') || str_contains($lower, 'jawa')) {
        $imgFile = 'img/jawa_b.svg';
    } elseif (($product->grade ?? 'A') === 'B' || ($product->grade ?? 'A') === 'C') {
        $imgFile = 'img/virginia_b.svg';
    } else {
        $imgFile = 'img/virginia_a.svg';
    }
@endphp
{{ asset($imgFile) }}
