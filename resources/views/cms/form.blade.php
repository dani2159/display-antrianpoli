<!DOCTYPE HTML>
<html>

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CMS Antrian | RS Rayhan Subang</title>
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
            secondary: '#6b7280',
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
  <div class="max-w-3xl mx-auto p-6">
    <div class="flex items-center justify-between mb-4">
      <h1 class="text-2xl md:text-3xl font-extrabold text-gray-800">Form Konten Promosi</h1>
      <div class="flex gap-2">
        <a href="{{ route('cms.contents.index') }}"
          class="inline-flex items-center rounded-lg bg-secondary px-4 py-2 text-white hover:opacity-90 transition">Kembali</a>
        <a href="{{ route('display') }}"
          class="inline-flex items-center rounded-lg bg-gray-300 px-4 py-2 text-gray-800 hover:bg-gray-400 transition">Lihat
          Display</a>
      </div>
    </div>

    @if (session('ok'))
    <div class="mb-4 rounded-lg bg-successBg text-successText px-4 py-3">{{ session('ok') }}</div>
    @endif

    @if ($errors->any())
    <div class="mb-4 rounded-lg bg-errorBg text-errorText p-4">
      <div class="font-bold mb-2">Periksa kembali input Anda:</div>
      <ul class="list-disc pl-6">
        @foreach ($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <div class="rounded-card bg-card shadow-soft border border-border p-6">
      <form method="POST" enctype="multipart/form-data"
        action="{{ $item->exists ? route('cms.contents.update', $item) : route('cms.contents.store') }}"
        class="space-y-5">
        @csrf
        @if ($item->exists)
        @method('PUT')
        @endif

        <!-- Title -->
        <div>
          <label for="title" class="block mb-2 text-gray-600 font-semibold">Judul</label>
          <input type="text" id="title" name="title" value="{{ old('title', $item->title) }}" required
            placeholder="Judul konten"
            class="w-full rounded-lg bg-inputBg border border-border px-3.5 py-2.5 text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-primary/60" />
        </div>

        <!-- Grid: media type + display order -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label for="media_type" class="block mb-2 text-gray-600 font-semibold">Tipe Media</label>
            <select id="media_type" name="media_type" required
              class="w-full rounded-lg bg-inputBg border border-border px-3.5 py-2.5 text-gray-900 focus:ring-2 focus:ring-primary/60">
              <option value="image" @selected(old('media_type', $item->media_type ?: 'image') === 'image')>Gambar
              </option>
              <option value="video" @selected(old('media_type', $item->media_type ?: 'image') === 'video')>Video
              </option>
            </select>
          </div>
          <div>
            <label for="display_order" class="block mb-2 text-gray-600 font-semibold">Urutan Tampil</label>
            <input type="number" id="display_order" name="display_order"
              value="{{ old('display_order', $item->display_order ?? 0) }}" min="0"
              class="w-full rounded-lg bg-inputBg border border-border px-3.5 py-2.5 text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-primary/60" />
          </div>
        </div>

        <!-- File -->
        <div>
          <label for="file" class="block mb-2 text-gray-600 font-semibold">File Media {{ $item->exists ? '(opsional saat
            edit)' : '(wajib saat tambah)' }}</label>
          <input type="file" id="file" name="file" @if(!$item->exists) required @endif accept="image/*,video/*"
          class="block w-full text-sm text-gray-600 file:mr-4 file:rounded-md file:border-0 file:bg-gray-200 file:px-4
          file:py-2 file:text-gray-800 hover:file:bg-gray-300"/>
          <p class="mt-1 text-sm text-gray-500">Maksimal 10MB. Tipe yang didukung: gambar (JPG, PNG, GIF), video (MP4,
            WEBM).</p>
        </div>

        @if ($item->exists && $item->file_path)
        <div>
          <label class="block mb-2 text-gray-600 font-semibold">Pratinjau Saat Ini</label>
          <div class="flex items-center justify-center min-h-[180px] rounded-lg bg-gray-100 border border-border p-3">
            @if ($item->media_type === 'image')
            <img class="max-w-full max-h-80 object-contain rounded-md" src="{{ Storage::url($item->file_path) }}"
              alt="{{ $item->title }}" />
            @else
            <video class="max-w-full max-h-80 object-contain rounded-md" src="{{ Storage::url($item->file_path) }}"
              controls muted></video>
            @endif
          </div>
          <p class="mt-2 text-sm text-gray-500">Mengunggah file baru akan menggantikan media ini.</p>
        </div>
        @endif

        <!-- Schedule -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label for="starts_at" class="block mb-2 text-gray-600 font-semibold">Mulai Tayang</label>
            <input type="datetime-local" id="starts_at" name="starts_at"
              value="{{ old('starts_at', optional($item->starts_at)->format('Y-m-d\\TH:i')) }}"
              class="w-full rounded-lg bg-inputBg border border-border px-3.5 py-2.5 text-gray-900 focus:ring-2 focus:ring-primary/60" />
            <p class="mt-1 text-sm text-gray-500">Kosongkan untuk langsung tayang.</p>
          </div>
          <div>
            <label for="ends_at" class="block mb-2 text-gray-600 font-semibold">Selesai Tayang</label>
            <input type="datetime-local" id="ends_at" name="ends_at"
              value="{{ old('ends_at', optional($item->ends_at)->format('Y-m-d\\TH:i')) }}"
              class="w-full rounded-lg bg-inputBg border border-border px-3.5 py-2.5 text-gray-900 focus:ring-2 focus:ring-primary/60" />
            <p class="mt-1 text-sm text-gray-500">Kosongkan bila tidak ada tanggal selesai.</p>
          </div>
        </div>

        <!-- Active -->
        <div>
          <label class="inline-flex items-center gap-3 select-none">
            <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active',
              $item->is_active))
            class="h-5 w-5 rounded border-border bg-inputBg text-primary focus:ring-primary"/>
            <span class="text-gray-800">Aktif</span>
          </label>
        </div>

        <!-- Actions -->
        <div class="flex flex-wrap gap-3 pt-2">
          <button type="submit"
            class="inline-flex items-center rounded-lg bg-primary px-5 py-2.5 font-semibold text-white hover:opacity-90 active:scale-95 transition">{{
            $item->exists ? 'Simpan Perubahan' : 'Simpan' }}</button>
          <a href="{{ route('cms.contents.index') }}"
            class="inline-flex items-center rounded-lg bg-secondary px-5 py-2.5 text-white hover:opacity-90 transition">Batal</a>
        </div>
      </form>
    </div>

  </div>
</body>

</html>