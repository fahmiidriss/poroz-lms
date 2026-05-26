@extends('layouts.app')
@section('title', $course->title)

@section('content')
<div class="min-h-screen bg-gray-50">

    {{-- ═══════════════════════════════════════
         HERO DETAIL KURSUS
    ═══════════════════════════════════════ --}}
    <div style="background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%)" class="py-12 px-6">
        <div class="max-w-7xl mx-auto">

            {{-- Breadcrumb --}}
            <div class="text-sm mb-6" style="color:rgba(255,255,255,.5)">
                <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                <span class="mx-2">/</span>
                <a href="{{ route('courses.index') }}" class="hover:text-white transition">Pelatihan</a>
                <span class="mx-2">/</span>
                <span style="color:rgba(255,255,255,.8)">{{ Str::limit($course->title, 40) }}</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 items-start">

                {{-- Kiri: Info Kursus --}}
                <div class="lg:col-span-2">

                    {{-- Kategori --}}
                    <span class="inline-block bg-green-500/20 text-green-300 border border-green-500/30
                                 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">
                        {{ $course->category }}
                    </span>

                    {{-- Judul --}}
                    <h1 class="text-3xl lg:text-4xl font-extrabold text-white leading-tight mb-4">
                        {{ $course->title }}
                    </h1>

                    {{-- Deskripsi --}}
                    <p class="text-base leading-relaxed mb-6" style="color:rgba(255,255,255,.75)">
                        {{ $course->description }}
                    </p>

                    {{-- Meta --}}
                    <div class="flex flex-wrap gap-5 mb-6">
                        <div class="flex items-center gap-2" style="color:rgba(255,255,255,.7)">
                            <span class="text-amber-400">★</span>
                            <strong class="text-white">{{ $course->rating }}</strong>
                            <span class="text-sm">({{ number_format($course->students_count, 0, ',', '.') }} peserta)</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm" style="color:rgba(255,255,255,.7)">
                            ⏱ {{ $course->duration }}
                        </div>
                        <div class="flex items-center gap-2 text-sm" style="color:rgba(255,255,255,.7)">
                            📹 {{ $lessons->count() }} video
                        </div>
                        <div class="flex items-center gap-2 text-sm" style="color:rgba(255,255,255,.7)">
                            📊 {{ $course->level }}
                        </div>
                    </div>

                    {{-- Instruktur --}}
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-green-500 flex items-center justify-center
                                    text-white font-bold text-sm flex-shrink-0">
                            {{ strtoupper(substr($course->instructor_name, 0, 1)) }}
                        </div>
                        <div style="color:rgba(255,255,255,.7)" class="text-sm">
                            Instruktur: <strong class="text-white">{{ $course->instructor_name }}</strong>
                        </div>
                    </div>

                </div>

                {{-- Kanan: Card Pembelian --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden sticky top-20">

                        {{-- Preview Video / Thumbnail --}}
                        <div class="relative h-48 flex items-center justify-center cursor-pointer group"
                             style="background: linear-gradient(135deg,#1D4ED8,#1E3A8A)"
                             onclick="alert('Preview video tersedia setelah login')">
                            @if($course->thumbnail)
                                <img src="{{ Storage::url($course->thumbnail) }}"
                                     class="w-full h-full object-cover" alt="{{ $course->title }}">
                            @else
                                @php
                                    $icons = ['Data Science'=>'🐍','Desain'=>'🎨','Marketing'=>'📱','Pemrograman'=>'⚛️','Bisnis'=>'💼'];
                                    $icon  = $icons[$course->category] ?? '📚';
                                @endphp
                                <span class="text-7xl">{{ $icon }}</span>
                            @endif
                            {{-- Play button overlay --}}
                            <div class="absolute inset-0 bg-black/30 flex items-center justify-center
                                        opacity-0 group-hover:opacity-100 transition">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center
                                            justify-center text-green-700 text-2xl shadow-lg">
                                    ▶
                                </div>
                            </div>
                            <div class="absolute bottom-3 left-0 right-0 text-center">
                                <span class="bg-black/60 text-white text-xs px-3 py-1 rounded-full">
                                    🔒 Preview tersedia setelah login
                                </span>
                            </div>
                        </div>

                        <div class="p-6">
                            {{-- Harga --}}
                            <div class="mb-1">
                                <span class="text-3xl font-extrabold text-green-600">
                                    Rp {{ number_format($course->price, 0, ',', '.') }}
                                </span>
                            </div>
                            @if($course->original_price)
                            <div class="flex items-center gap-2 mb-5">
                                <span class="text-gray-400 line-through text-sm">
                                    Rp {{ number_format($course->original_price, 0, ',', '.') }}
                                </span>
                                <span class="bg-red-100 text-red-600 text-xs font-bold px-2 py-0.5 rounded-full">
                                    Hemat {{ round((1 - $course->price/$course->original_price)*100) }}%
                                </span>
                            </div>
                            @endif

                            {{-- Tombol Aksi --}}
                            @auth
                                @if($isEnrolled)
                                    {{-- Sudah beli → langsung belajar --}}
                                    <a href="{{ route('learn.index', $course) }}"
                                       class="block w-full text-center bg-green-600 text-white font-bold
                                              py-3.5 rounded-xl hover:bg-green-700 transition mb-3">
                                        ▶ Lanjutkan Belajar
                                    </a>
                                    <div class="text-center text-xs text-gray-400">
                                        Progress: {{ $progress }}% selesai
                                    </div>
                                    {{-- Progress bar --}}
                                    <div class="h-1.5 bg-gray-100 rounded-full mt-2 overflow-hidden">
                                        <div class="h-full bg-green-500 rounded-full"
                                             style="width: {{ $progress }}%"></div>
                                    </div>
                                @else
                                    {{-- Belum beli --}}
                                    <a href="{{ route('payment.show', $course) }}"
                                       class="block w-full text-center bg-green-600 text-white font-bold
                                              py-3.5 rounded-xl hover:bg-green-700 transition
                                              hover:shadow-lg hover:-translate-y-0.5 mb-3">
                                        Beli Sekarang
                                    </a>
                                    <button onclick="alert('Ditambahkan ke wishlist ❤️')"
                                            class="w-full text-center border border-gray-200 text-gray-700
                                                   font-medium py-3 rounded-xl hover:border-green-400
                                                   hover:text-green-600 transition text-sm">
                                        ♡ Simpan ke Wishlist
                                    </button>
                                @endif
                            @else
                                {{-- Belum login --}}
                                <a href="{{ route('login') }}"
                                   class="block w-full text-center bg-green-600 text-white font-bold
                                          py-3.5 rounded-xl hover:bg-green-700 transition mb-3">
                                    Login untuk Membeli
                                </a>
                                <a href="{{ route('register') }}"
                                   class="block w-full text-center border border-gray-200 text-gray-700
                                          font-medium py-3 rounded-xl hover:border-green-400
                                          hover:text-green-600 transition text-sm">
                                    Daftar Gratis
                                </a>
                            @endauth

                            {{-- Yang Didapat --}}
                            <div class="mt-5 pt-5 border-t border-gray-100">
                                <h4 class="text-xs font-bold text-gray-700 uppercase tracking-wider mb-3">
                                    Yang Kamu Dapatkan:
                                </h4>
                                @foreach([
                                    $lessons->count() . ' video HD pembelajaran',
                                    'Akses materi seumur hidup',
                                    'Sertifikat resmi setelah lulus',
                                    'Forum diskusi & tanya jawab',
                                    'Materi PDF (jika tersedia)',
                                ] as $item)
                                <div class="flex items-start gap-2 mb-2 text-sm text-gray-600">
                                    <span class="text-green-500 font-bold flex-shrink-0 mt-0.5">✓</span>
                                    {{ $item }}
                                </div>
                                @endforeach
                            </div>

                            <p class="text-center text-xs text-gray-400 mt-4">
                                ⚡ Garansi uang kembali 30 hari
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════
         BODY: KURIKULUM + INFO TAMBAHAN
    ═══════════════════════════════════════ --}}
    <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            {{-- Konten Utama --}}
            <div class="lg:col-span-2 space-y-8">

                {{-- Apa yang akan dipelajari --}}
                <div class="bg-white rounded-2xl border border-gray-200 p-7">
                    <h2 class="text-xl font-bold text-gray-900 mb-5">📌 Apa yang Akan Kamu Pelajari</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach([
                            'Memahami konsep dasar hingga mahir',
                            'Mengerjakan proyek nyata dari industri',
                            'Teknik terbaik yang dipakai profesional',
                            'Best practice dan standar industri',
                            'Studi kasus dan latihan soal',
                            'Tips dan trik dari instruktur berpengalaman',
                        ] as $point)
                        <div class="flex items-start gap-3">
                            <span class="text-green-500 font-bold mt-0.5 flex-shrink-0">✓</span>
                            <span class="text-sm text-gray-700">{{ $point }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Kurikulum --}}
                <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                    <div class="px-7 py-5 border-b border-gray-100">
                        <h2 class="text-xl font-bold text-gray-900">📚 Kurikulum Pelatihan</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            {{ $lessons->count() }} sesi ·
                            Total durasi {{ $course->duration }}
                        </p>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @foreach($lessons as $i => $lesson)
                        <div class="flex items-center gap-4 px-7 py-4
                                    {{ $lesson->is_preview ? 'hover:bg-green-50 cursor-pointer' : '' }}
                                    transition">

                            {{-- Nomor --}}
                            <div class="w-9 h-9 rounded-full flex items-center justify-center
                                        text-sm font-bold flex-shrink-0
                                        {{ $lesson->is_preview ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-500' }}">
                                {{ $i + 1 }}
                            </div>

                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <div class="font-medium text-gray-900 text-sm">
                                    {{ $lesson->title }}
                                </div>
                                <div class="text-xs text-gray-400 mt-0.5">
                                    ⏱ {{ $lesson->duration_minutes }} menit
                                    @if($lesson->pdf_path)
                                        · 📄 Materi PDF tersedia
                                    @endif
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="flex-shrink-0">
                                @if($lesson->is_preview)
                                    <span class="bg-green-100 text-green-700 text-xs
                                                 font-semibold px-2.5 py-1 rounded-full">
                                        Preview Gratis
                                    </span>
                                @elseif($isEnrolled)
                                    <span class="text-green-500 text-lg">▶</span>
                                @else
                                    <span class="text-gray-300 text-lg">🔒</span>
                                @endif
                            </div>

                        </div>
                        @endforeach
                    </div>

                    {{-- CTA jika belum beli --}}
                    @if(!$isEnrolled)
                    <div class="px-7 py-5 bg-green-50 border-t border-green-100 text-center">
                        <p class="text-sm text-green-700 font-medium">
                            🔓 Beli kursus ini untuk akses semua {{ $lessons->count() }} video pembelajaran
                        </p>
                    </div>
                    @endif
                </div>

                {{-- Tentang Instruktur --}}
                <div class="bg-white rounded-2xl border border-gray-200 p-7">
                    <h2 class="text-xl font-bold text-gray-900 mb-5">👨‍🏫 Tentang Instruktur</h2>
                    <div class="flex items-start gap-4">
                        <div class="w-16 h-16 rounded-full bg-green-600 text-white font-bold
                                    text-2xl flex items-center justify-center flex-shrink-0">
                            {{ strtoupper(substr($course->instructor_name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="font-bold text-gray-900 text-lg">{{ $course->instructor_name }}</div>
                            <div class="text-sm text-green-600 font-medium mb-3">
                                Instruktur {{ $course->category }}
                            </div>
                            <p class="text-sm text-gray-600 leading-relaxed">
                                Praktisi industri berpengalaman dengan keahlian mendalam di bidang
                                {{ $course->category }}. Telah mengajar lebih dari
                                {{ number_format($course->students_count, 0, ',', '.') }} peserta
                                dan berkomitmen memberikan materi terbaik yang relevan dengan kebutuhan industri.
                            </p>
                            <div class="flex gap-4 mt-3 text-sm text-gray-500">
                                <span>⭐ Rating {{ $course->rating }}</span>
                                <span>👥 {{ number_format($course->students_count, 0, ',', '.') }} peserta</span>
                                <span>📹 {{ $lessons->count() }} video</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Ujian & Sertifikat --}}
                <div class="bg-gradient-to-r from-green-600 to-green-800 rounded-2xl p-7 text-white">
                    <div class="flex items-start gap-4">
                        <div class="text-4xl">🏆</div>
                        <div>
                            <h3 class="text-xl font-bold mb-2">Ujian & Sertifikat Otomatis</h3>
                            <p class="text-green-100 text-sm leading-relaxed mb-4">
                                Selesaikan semua materi, ikuti ujian akhir, dan dapatkan sertifikat
                                resmi secara otomatis jika lulus dengan nilai minimal
                                <strong class="text-white">75%</strong>.
                            </p>
                            <div class="flex flex-wrap gap-3 text-sm">
                                <span class="bg-white/15 border border-white/20 px-3 py-1.5 rounded-full">
                                    📋 Ujian pilihan ganda
                                </span>
                                <span class="bg-white/15 border border-white/20 px-3 py-1.5 rounded-full">
                                    ⏱ 30 menit pengerjaan
                                </span>
                                <span class="bg-white/15 border border-white/20 px-3 py-1.5 rounded-full">
                                    🎯 Min. nilai 75%
                                </span>
                                <span class="bg-white/15 border border-white/20 px-3 py-1.5 rounded-full">
                                    📄 PDF terverifikasi
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Sidebar Kanan (Mobile: tersembunyi, sudah ada di atas) --}}
            <div class="hidden lg:block lg:col-span-1">

                {{-- Kursus Terkait --}}
                <div class="bg-white rounded-2xl border border-gray-200 p-5">
                    <h3 class="font-bold text-gray-900 mb-4 text-sm uppercase tracking-wider">
                        Kursus Terkait
                    </h3>
                    @php
                        $related = \App\Models\Course::where('category', $course->category)
                                    ->where('id', '!=', $course->id)
                                    ->where('is_published', true)
                                    ->take(3)
                                    ->get();
                    @endphp
                    @forelse($related as $rel)
                    <a href="{{ route('courses.show', $rel) }}"
                       class="flex gap-3 mb-4 pb-4 border-b border-gray-100 last:border-0
                              last:mb-0 last:pb-0 hover:opacity-75 transition">
                        <div class="w-14 h-14 rounded-xl flex-shrink-0 flex items-center justify-center text-2xl"
                             style="background:linear-gradient(135deg,#1D4ED8,#1E3A8A)">
                            @php echo $icons[$rel->category] ?? '📚' @endphp
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-gray-900 line-clamp-2 leading-snug mb-1">
                                {{ $rel->title }}
                            </div>
                            <div class="text-xs font-bold text-green-600">
                                Rp {{ number_format($rel->price, 0, ',', '.') }}
                            </div>
                        </div>
                    </a>
                    @empty
                    <p class="text-sm text-gray-400 text-center py-4">
                        Tidak ada kursus terkait
                    </p>
                    @endforelse
                </div>

            </div>

        </div>
    </div>

</div>
@endsection