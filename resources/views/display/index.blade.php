<!DOCTYPE HTML>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Antrian Poliklinik | RS Rayhan Subang</title>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: '#51ba79',
                        accent: '#0073df',
                        footer: '#1c5ca4',
                    },
                    borderRadius: {
                        'card': '16px',
                    },
                    boxShadow: {
                        'soft': '0 6px 20px rgba(0,0,0,0.06)'
                    },
                    keyframes: {
                        ticker: {
                            '0%': { transform: 'translateX(0)' },
                            '100%': { transform: 'translateX(-100%)' },
                        }
                    },
                    animation: {
                        ticker: 'ticker 40s linear infinite',
                    }
                }
            }
        }
    </script>

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .slide-enter {
            opacity: 0;
        }

        .slide-leave {
            opacity: 0;
        }
    </style>
</head>

<body class="min-h-screen bg-white text-slate-900 overflow-hidden" x-data="displayApp()" x-init="init()">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 h-[calc(100vh-64px)] p-3">
        <section class="lg:col-span-2 flex flex-col gap-3">
            <!-- Header -->
            <header
                class="flex items-start justify-between rounded-card border border-slate-200 bg-white p-4 shadow-soft">
                <div class="w-full">
                    <h1 class="text-center  text-2xl md:text-3xl font-extrabold tracking-tight text-blue-800">
                        ANTRIAN POLIKLINIK<br>RAYHAN HOSPITAL
                    </h1>
                </div>
                <div class="text-right leading-tight mt-3">
                    <div class="text-xls md:text-base/none text-slate-600" x-text="nowDate"></div>
                    <div class="text-2xl md:text-3xl font-black tracking-wider" x-text="nowTime"></div>
                </div>
            </header>

            <!-- Queue -->
            <div class="flex-1 min-h-0 overflow-hidden">
                @if (!$antrianAktif)
                <div
                    class="h-[70vh] flex items-center justify-center rounded-card border border-slate-200 bg-white shadow-soft">
                    <div class="text-center text-slate-700">
                        <div class="text-2xl md:text-3xl font-extrabold">Pelayanan belum/ tidak berlangsung</div>
                        <p class="mt-2">Datang kembali pada jam praktik yang ditentukan.</p>
                    </div>
                </div>
                @else
                <div id="queue" x-html="queueHtml" class="h-full"></div>
                @endif
            </div>
        </section>

        <!-- Slider -->
        <aside class="relative rounded-card border border-slate-200 bg-white p-2 shadow-soft overflow-hidden"
            x-init="startSlider()">
            @forelse($promos as $i=>$p)
            <div
                class="absolute inset-0 transition-opacity duration-700 ease-in-out {{ $i === 0 ? 'opacity-100' : 'opacity-0' }}">
                @if ($p->media_type === 'image')
                <img src="{{ Storage::url($p->file_path) }}" alt="{{ $p->title }}"
                    class="w-full h-full object-contain rounded-card" />
                @else
                <video src="{{ Storage::url($p->file_path) }}" autoplay muted playsinline
                    class="w-full h-full object-contain rounded-card"></video>
                @endif
            </div>
            @empty
            <div class="absolute inset-0 flex items-center justify-center text-slate-500">
                Tidak ada konten promosi aktif
            </div>
            @endforelse
        </aside>
    </div>

    <footer
        class="fixed left-0 right-0 bottom-0 h-16 bg-footer text-white border-t border-slate-200/50 flex items-center justify-between px-3">
        <div class="relative flex-1 min-w-0 overflow-hidden" aria-label="pengumuman berjalan">
            <div class="inline-block whitespace-nowrap animate-ticker pl-[100%] text-lg font-semibold">
                <span>{{ $ticker }}</span>
            </div>
        </div>
        <div class="ml-3 shrink-0 text-[10px] md:text-xs whitespace-nowrap" aria-label="Made with love">
            Made with <span class="mx-1" aria-hidden="true">❤️</span> by IT Rayhan
        </div>
    </footer>

    <script>
        function displayApp() {
            return {
                nowDate: '',
                nowTime: '',
                queueHtml: `@include('display.partials._queue')`,
                init() {
                    this.tick();
                    setInterval(() => this.tick(), 1000);
                    @if ($antrianAktif)
                        setInterval(() => {
                            fetch(`{{ route('display.partial.queue') }}`)
                                .then(r => r.text())
                                .then(html => { this.queueHtml = html; })
                                .catch(() => { });
                        }, 15000);
                    @endif
                },
                startSlider() {
                    const slides = Array.from(document.querySelectorAll('aside > div.absolute'));
                    if (!slides.length) return;
                    let i = 0; let timer = null;
                    const show = (next) => {
                        slides.forEach((el, idx) => {
                            el.classList.toggle('opacity-100', idx === next);
                            el.classList.toggle('opacity-0', idx !== next);
                        });
                        // cleanup previous video
                        const prev = slides[(next - 1 + slides.length) % slides.length].querySelector('video');
                        if (prev) { try { prev.pause(); prev.currentTime = 0; prev.onended = null; } catch (_) { } }

                        const cur = slides[next];
                        const vid = cur.querySelector('video');
                        if (timer) { clearTimeout(timer); timer = null; }

                        if (vid) {
                            try { vid.loop = false; vid.muted = true; vid.currentTime = 0; vid.play().catch(() => { }); } catch (_) { }
                            vid.onended = () => { vid.onended = null; show((next + 1) % slides.length); };
                            const fallbackMs = Math.max(((vid.duration || 0) * 1000) + 500, 30000);
                            timer = setTimeout(() => { try { vid.onended = null; vid.pause(); } catch (_) { }; show((next + 1) % slides.length); }, fallbackMs);
                        } else {
                            timer = setTimeout(() => show((next + 1) % slides.length), 8000);
                        }
                    };
                    show(i);
                },
                tick() {
                    const d = new Date();
                    this.nowDate = d.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
                    const hh = String(d.getHours()).padStart(2, '0');
                    const mm = String(d.getMinutes()).padStart(2, '0');
                    const ss = String(d.getSeconds()).padStart(2, '0');
                    this.nowTime = `${hh}:${mm}:${ss}`;
                }
            }
        }
    </script>
</body>

</html>