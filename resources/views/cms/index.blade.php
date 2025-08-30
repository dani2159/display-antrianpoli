<!-- resources/views/cms/index.blade.php (Tailwind - Bright Theme) -->
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CMS - Promo Contents</title>

  <!-- Tailwind CSS (CDN). For production, prefer Vite + @tailwind directives. -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            bg: '#f9fafb',
            card: '#ffffff',
            text: '#1f2937',
            muted: '#6b7280',
            border: '#e5e7eb',
            primary: '#2563eb',
            secondary: '#9ca3af',
            danger: '#dc2626',
            successBg: '#d1fae5',
            successText: '#065f46',
            errorBg: '#fee2e2',
            errorText: '#7f1d1d',
            inputBg: '#f3f4f6'
          },
          borderRadius: {
            card: '12px',
          },
          boxShadow: {
            soft: '0 4px 12px rgba(0,0,0,0.1)'
          },
        }
      }
    }
  </script>
</head>

<body class="min-h-screen bg-bg text-text font-sans">
  <div class="max-w-6xl mx-auto p-6">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-3xl font-extrabold text-gray-800">Konten Promosi</h1>
      <a href="{{ route('cms.contents.create') }}"
        class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 font-semibold text-white hover:opacity-90 active:scale-95 transition">
        <span class="text-lg">＋</span> Konten Baru
      </a>
    </div>

    @if (session('ok'))
    <div class="mb-4 rounded-lg bg-successBg text-successText px-4 py-3">{{ session('ok') }}</div>
    @endif

    <div class="rounded-card bg-card shadow-soft border border-border">
      @if ($items->count() === 0)
      <div class="p-6 text-muted">Belum ada konten. Klik <span class="font-semibold text-text">"Konten Baru"</span>
        untuk menambahkan.</div>
      @else
      <div class="px-6 pt-6 text-muted">Total: {{ $items->total() }} item</div>
      <div class="p-4">
        <div class="overflow-auto rounded-xl border border-border">
          <table class="min-w-full bg-white">
            <thead class="bg-gray-100">
              <tr>
                <th class="text-left text-gray-600 font-semibold px-4 py-3 border-b">#</th>
                <th class="text-left text-gray-600 font-semibold px-4 py-3 border-b">Judul</th>
                <th class="text-left text-gray-600 font-semibold px-4 py-3 border-b">Tipe</th>
                <th class="text-left text-gray-600 font-semibold px-4 py-3 border-b">Media</th>
                <th class="text-left text-gray-600 font-semibold px-4 py-3">Aktif</th>
                <th class="text-left text-gray-600 font-semibold px-4 py-3">Urutan</th>
                <th class="text-left text-gray-600 font-semibold px-4 py-3">Jadwal</th>
                <th class="text-left text-gray-600 font-semibold px-4 py-3">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              @foreach ($items as $i => $item)
              <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 align-top">{{ ($items->currentPage() - 1) * $items->perPage() + $i + 1 }}</td>
                <td class="px-4 py-3 align-top">
                  <div class="font-bold text-gray-800">{{ $item->title }}</div>
                </td>
                <td class="px-4 py-3 align-top capitalize">{{ $item->media_type }}</td>
                <td class="px-4 py-3 align-top">
                  @if ($item->media_type === 'image')
                  <img class="max-h-16 rounded-md" src="{{ Storage::url($item->file_path) }}"
                    alt="{{ $item->title }}" />
                  @else
                  <button type="button"
                    class="inline-flex items-center gap-2 rounded-md bg-white ring-1 ring-gray-300 px-3 py-1.5 text-gray-700 hover:bg-gray-50 cursor-pointer"
                    @click="showMedia('{{ Storage::url($item->file_path) }}','video','{{ $item->title }}')">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                      <path
                        d="M8 5h8a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H8a3 3 0 0 1-3-3V8a3 3 0 0 1 3-3zm4.75 4.667-3.5 2.1a.5.5 0 0 0 0 .866l3.5 2.1a.5.5 0 0 0 .75-.433v-4.2a.5.5 0 0 0-.75-.433z" />
                    </svg>
                    <span>Lihat</span>
                  </button>
                  @endif
                </td>
                <td class="px-4 py-3 align-top">{{ $item->is_active ? 'Ya' : 'Tidak' }}</td>
                <td class="px-4 py-3 align-top">{{ $item->display_order }}</td>
                <td class="px-4 py-3 align-top text-sm">
                  <div>Mulai: {{ optional($item->starts_at)->format('Y-m-d H:i') ?? '-' }}</div>
                  <div>Selesai: {{ optional($item->ends_at)->format('Y-m-d H:i') ?? '-' }}</div>
                </td>
                <td class="px-4 py-3 align-top">
                  <div class="flex flex-wrap gap-2">
                    <a class="inline-flex items-center rounded-md bg-secondary px-3 py-1.5 text-white hover:opacity-90 transition"
                      href="{{ route('cms.contents.edit', $item) }}">Edit</a>
                    <form method="POST" action="{{ route('cms.contents.destroy', $item) }}"
                      onsubmit="return confirm('Hapus konten ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit"
                        class="inline-flex items-center rounded-md bg-danger px-3 py-1.5 text-white hover:opacity-90 transition">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      <div class="px-6 pb-6">
        <div class="mt-4">{{ $items->links() }}</div>
      </div>
      @endif
    </div>

    <div class="mt-6">
      <a href="{{ route('display') }}"
        class="inline-flex items-center rounded-lg bg-secondary px-4 py-2 text-white hover:opacity-90 transition">Lihat
        Halaman Display</a>
    </div>
  </div>
  <!-- Global Media Modal (hidden by default) -->
  <div x-cloak x-show="open" x-transition.opacity.style.500ms
    class="fixed inset-0 z-[100] flex items-center justify-center" style="display:none"
    @keydown.escape.window="close()">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black/80" @click="close()"></div>
    <!-- Fullscreen Media -->
    <div class="relative z-10 w-screen h-screen flex items-center justify-center">
      <!-- Close -->
      <button class="absolute top-4 right-4 rounded-full bg-white/90 text-gray-800 hover:bg-white px-3 py-1.5 shadow"
        @click="close()">✕ Tutup</button>
      <template x-if="type === 'image'">
        <img :src="url" alt="preview" class="w-screen h-screen object-contain select-none" />
      </template>
      <template x-if="type === 'video'">
        <video :src="url" class="w-screen h-screen object-contain" controls playsinline></video>
      </template>
    </div>
  </div>

  <script>
    function cms() {
      return {
        open: false,
        url: '',
        type: 'image',
        title: '',
        showMedia(u, t, ttl) {
          this.url = u; this.type = t; this.title = ttl || 'Media';
          this.open = true;
          try { document.documentElement.classList.add('overflow-hidden'); } catch (e) { }
        },
        close() {
          this.open = false; this.url = '';
          try { document.documentElement.classList.remove('overflow-hidden'); } catch (e) { }
        }
      }
    }
  </script>

  </div>
</body>

</html>