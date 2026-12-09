@props(['status'])
@php [$label, $warna] = \App\Support\Label::STATUS[$status] ?? [$status, 'secondary']; @endphp
<span class="badge text-bg-{{ $warna }}">{{ $label }}</span>
