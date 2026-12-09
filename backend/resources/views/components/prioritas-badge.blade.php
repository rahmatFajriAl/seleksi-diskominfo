@props(['prioritas' => null])
@if ($prioritas && isset(\App\Support\Label::PRIORITAS[$prioritas]))
    @php [$label, $warna] = \App\Support\Label::PRIORITAS[$prioritas]; @endphp
    <span class="badge text-bg-{{ $warna }}">{{ $label }}</span>
@else
    <span class="text-muted">-</span>
@endif
