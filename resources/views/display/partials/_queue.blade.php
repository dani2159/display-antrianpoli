@if (empty($sessions))
<div class="h-[60vh] flex items-center justify-center">
  <div class="text-center text-slate-700/90 text-2xl font-bold">Belum ada / telah berakhir sesi poli untuk hari ini
  </div>
</div>
@else
<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3">
  @foreach ($sessions as $s)
  @php
  $current = $s['current'] ?? null;
  $nowNo = $current->no_reg ?? '000';
  $nowName = $current->nm_pasien ?? '—';
  @endphp


  <div class="flex flex-col gap-2 rounded-card border border-slate-200 bg-slate-50 p-3 shadow-soft">
    <div class="text-center">
      <div
        class="inline-flex items-center justify-center rounded-full border border-accent/20 bg-white px-3 py-1 text-accent font-extrabold text-base">
        <span class="truncate">{{ $s['nm_poli'] }}</span>
      </div>
    </div>
    <div class="text-center text-slate-600 text-sm -mt-1 font-extrabold">{{ $s['nm_dokter'] }}</div>
    <div class="text-center text-4xl font-black tracking-wider text-slate-900">{{ $nowNo }}</div>
    <div class="text-center text-base font-semibold text-red-600 truncate">{{ $nowName }}</div>
    <div class="text-center text-2xs text-slate-600">{{ $s['status'] ?? '-' }}</div>
  </div>
  @endforeach
</div>
@endif