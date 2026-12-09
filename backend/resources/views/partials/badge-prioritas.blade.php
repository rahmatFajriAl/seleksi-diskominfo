@if($prioritas)
    <span class="badge text-bg-{{ \App\Support\Tampilan::prioritasWarna($prioritas) }}">{{ \App\Support\Tampilan::prioritasLabel($prioritas) }}</span>
@else
    <span class="text-muted">Belum ditetapkan</span>
@endif
