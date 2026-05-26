@extends('layouts.app')
@section('title', 'Dashboard')
@section('hide-footer') @endsection

@section('content')
<div class="flex min-h-screen bg-gray-50" style="padding-top:0">

    {{-- ═══ SIDEBAR ═══ --}}
    <aside class="w-64 bg-white border-r border-gray-200 fixed top-16 bottom-0 left-0
                  overflow-y-auto z-40 hidden md:block">

        {{-- User Info --}}
        <div class="p-5 mt-8 border-b border-gray-100">
            <div class="w-12 h-12 rounded-full bg-green-700 text-white font-bold text-lg
                        flex items-center justify-center mb-3">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="font-bold text-gray-900 text-sm">{{ auth()->user()->name }}</div>
            <div class="text-xs text-gray-500">{{ auth()->user()->email }}</div>
            <span class="inline-block mt-1 bg-green-50 text-green-600 text-xs font-semibold
                         px-2 py-0.5 rounded-full">Peserta</span>
        </div>

        {{-- Menu --}}
        <nav class="p-3">
            <div class="text-xs font-bold text-gray-400 uppercase tracking-wider px-3 py-2">Menu Utama</div>
            @php
            $menus = [
                ['tab'=>'overview',      'icon'=>'🏠', 'label'=>'Dashboard'],
                ['tab'=>'my-courses',    'icon'=>'📚', 'label'=>'Kursus Saya'],
                ['tab'=>'transactions',  'icon'=>'💳', 'label'=>'Transaksi'],
                ['tab'=>'certificates',  'icon'=>'🏆', 'label'=>'Sertifikat'],
            ];
            $activeTab = request('tab', 'overview');
            @endphp
            @foreach($menus as $menu)
            <a href="?tab={{ $menu['tab'] }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
                      transition mb-1
                      {{ $activeTab === $menu['tab']
                         ? 'bg-green-50 text-green-700 font-semibold'
                         : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <span>{{ $menu['icon'] }}</span>
                {{ $menu['label'] }}
            </a>
            @endforeach

            <div class="text-xs font-bold text-gray-400 uppercase tracking-wider px-3 py-2 mt-2">Akun</div>
            <a href="?tab=profile"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
                      transition mb-1
                      {{ $activeTab === 'profile'
                         ? 'bg-green-50 text-green-700 font-semibold'
                         : 'text-gray-600 hover:bg-gray-50' }}">
                <span>👤</span> Edit Profil
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm
                               font-medium text-red-500 hover:bg-red-50 transition w-full text-left">
                    <span>🚪</span> Keluar
                </button>
            </form>
        </nav>
    </aside>

    {{-- ═══ MAIN CONTENT ═══ --}}
    <main class="flex-1 md:ml-64 p-6 pt-8">

        @php $activeTab = request('tab', 'overview'); @endphp

        {{-- ─── OVERVIEW ─────────────────────────────── --}}
        @if($activeTab === 'overview')

        <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900">
                    Halo, {{ explode(' ', auth()->user()->name)[0] }}! 👋
                </h1>
                <p class="text-gray-500 text-sm">Lanjutkan perjalanan belajarmu hari ini</p>
            </div>
            <a href="{{ route('courses.index') }}"
               class="bg-green-600 text-white font-semibold px-5 py-2.5 rounded-xl
                      text-sm hover:bg-green-700 transition">
                + Tambah Kursus
            </a>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            @foreach([
                ['📚','blue',   $totalCourses,     'Kursus Aktif'],
                ['✅','green',  $completedCourses,  'Kursus Selesai'],
                ['📋','amber',  $enrollments->count(), 'Total Enrollment'],
                ['🏆','purple', $certificates->count(),'Sertifikat'],
            ] as [$icon,$color,$val,$label])
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl mb-3
                            bg-{{ $color }}-50">{{ $icon }}</div>
                <div class="text-2xl font-extrabold text-gray-900">{{ $val }}</div>
                <div class="text-xs text-gray-500">{{ $label }}</div>
            </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            {{-- Kursus Saya --}}
            <div class="bg-white rounded-2xl border border-gray-200">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div class="font-bold text-gray-900">Kursus Saya</div>
                    <a href="?tab=my-courses" class="text-xs text-green-600 font-semibold hover:underline">
                        Lihat Semua
                    </a>
                </div>
                <div class="p-4 space-y-3">
                    @forelse($enrollments->take(3) as $enrollment)
                    <div class="flex items-center gap-3 p-3 rounded-xl border border-gray-100
                                hover:border-green-200 hover:bg-green-50 transition">
                        <div class="w-12 h-12 rounded-xl flex-shrink-0 flex items-center justify-center text-2xl"
                             style="background:linear-gradient(135deg,#1D4ED8,#1E3A8A)">
                            @php
                                $icons = ['Data Science'=>'🐍','Desain'=>'🎨','Marketing'=>'📱','Pemrograman'=>'⚛️','Bisnis'=>'💼'];
                                echo $icons[$enrollment->course->category] ?? '📚';
                            @endphp
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-semibold text-gray-900 truncate">
                                {{ $enrollment->course->title }}
                            </div>
                            <div class="flex items-center gap-2 mt-1">
                                <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-green-500 rounded-full"
                                         style="width:{{ $enrollment->progress_percent }}%"></div>
                                </div>
                                <span class="text-xs font-bold text-green-600 flex-shrink-0">
                                    {{ $enrollment->progress_percent }}%
                                </span>
                            </div>
                        </div>
                        <a href="{{ route('learn.index', $enrollment->course) }}"
                           class="bg-green-600 text-white text-xs font-semibold px-3 py-1.5
                                  rounded-lg hover:bg-green-700 transition flex-shrink-0">
                            Lanjut
                        </a>
                    </div>
                    @empty
                    <div class="text-center py-8 text-gray-400">
                        <div class="text-4xl mb-2">📚</div>
                        <p class="text-sm">Belum ada kursus</p>
                        <a href="{{ route('courses.index') }}"
                           class="text-green-600 text-sm font-semibold hover:underline mt-1 inline-block">
                            Mulai belajar →
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>

            <div class="space-y-5">
                {{-- Transaksi Terbaru --}}
                <div class="bg-white rounded-2xl border border-gray-200">
                    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div class="font-bold text-gray-900">Transaksi Terbaru</div>
                        <a href="?tab=transactions" class="text-xs text-green-600 font-semibold hover:underline">
                            Lihat Semua
                        </a>
                    </div>
                    <div class="p-4 space-y-3">
                        @forelse($payments->take(3) as $payment)
                        <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                            <div>
                                <div class="text-sm font-semibold text-gray-900">
                                    {{ Str::limit($payment->course->title, 25) }}
                                </div>
                                <div class="text-xs text-gray-400">{{ $payment->created_at->format('d M Y') }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-bold text-gray-800">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </div>
                                @php
                                    $badgeClass = ['success'=>'bg-green-100 text-green-700','pending'=>'bg-amber-100 text-amber-700','failed'=>'bg-red-100 text-red-600'];
                                    $badgeLabel = ['success'=>'Berhasil','pending'=>'Menunggu','failed'=>'Gagal'];
                                @endphp
                                <span class="text-xs font-semibold px-2 py-0.5 rounded-full
                                             {{ $badgeClass[$payment->status] ?? '' }}">
                                    {{ $badgeLabel[$payment->status] ?? $payment->status }}
                                </span>
                            </div>
                        </div>
                        @empty
                        <p class="text-sm text-gray-400 text-center py-4">Belum ada transaksi</p>
                        @endforelse
                    </div>
                </div>

                {{-- Sertifikat --}}
                <div class="bg-white rounded-2xl border border-gray-200">
                    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div class="font-bold text-gray-900">Sertifikat</div>
                        <a href="?tab=certificates" class="text-xs text-green-600 font-semibold hover:underline">
                            Lihat Semua
                        </a>
                    </div>
                    <div class="p-4">
                        @forelse($certificates->take(2) as $cert)
                        <div class="flex items-center gap-3 p-3 bg-green-50 rounded-xl border border-green-100 mb-2">
                            <div class="text-3xl">🏆</div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-semibold text-gray-900 truncate">
                                    {{ $cert->course->title }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $cert->issued_at->format('d M Y') }} · Nilai {{ $cert->score }}%
                                </div>
                            </div>
                            <a href="{{ route('certificate.show', $cert) }}"
                               class="text-xs text-green-600 font-semibold hover:underline flex-shrink-0">
                                Lihat
                            </a>
                        </div>
                        @empty
                        <div class="text-center py-6 text-gray-400">
                            <div class="text-4xl mb-2">🏆</div>
                            <p class="text-sm">Belum ada sertifikat</p>
                            <p class="text-xs mt-1">Selesaikan kursus & ikuti ujian</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- ─── MY COURSES ───────────────────────────── --}}
        @elseif($activeTab === 'my-courses')

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900">Kursus Saya</h1>
                <p class="text-gray-500 text-sm">Semua pelatihan yang kamu ikuti</p>
            </div>
            <a href="{{ route('courses.index') }}"
               class="bg-green-600 text-white font-semibold px-5 py-2.5 rounded-xl
                      text-sm hover:bg-green-700 transition">+ Tambah Kursus</a>
        </div>

        <div class="space-y-4">
            @forelse($enrollments as $enrollment)
            <div class="bg-white rounded-2xl border border-gray-200 p-5 flex items-center gap-5 flex-wrap">
                <div class="w-16 h-16 rounded-xl flex-shrink-0 flex items-center justify-center text-3xl"
                     style="background:linear-gradient(135deg,#1D4ED8,#1E3A8A)">
                    @php echo $icons[$enrollment->course->category] ?? '📚' @endphp
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-bold text-gray-900 mb-1">{{ $enrollment->course->title }}</div>
                    <div class="text-sm text-gray-500 mb-3">
                        {{ $enrollment->course->instructor_name }} · {{ $enrollment->course->category }}
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden max-w-xs">
                            <div class="h-full bg-green-500 rounded-full transition-all"
                                 style="width:{{ $enrollment->progress_percent }}%"></div>
                        </div>
                        <span class="text-sm font-bold text-green-600">
                            {{ $enrollment->progress_percent }}%
                        </span>
                    </div>
                </div>
                <div class="flex flex-col gap-2 flex-shrink-0">
                    <a href="{{ route('learn.index', $enrollment->course) }}"
                       class="bg-green-600 text-white text-sm font-semibold px-4 py-2
                              rounded-xl hover:bg-green-700 transition text-center">
                        ▶ Lanjut Belajar
                    </a>
                    @if($enrollment->progress_percent >= 80)
                    <a href="{{ route('exam.show', $enrollment->course) }}"
                       class="bg-green-600 text-white text-sm font-semibold px-4 py-2
                              rounded-xl hover:bg-green-700 transition text-center">
                        📋 Ikuti Ujian
                    </a>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center py-20 bg-white rounded-2xl border border-gray-200">
                <div class="text-6xl mb-4">📚</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Belum ada kursus</h3>
                <p class="text-gray-500 mb-5">Mulai belajar dengan memilih kursus yang kamu suka</p>
                <a href="{{ route('courses.index') }}"
                   class="bg-green-600 text-white font-semibold px-6 py-3 rounded-xl hover:bg-green-700">
                    Jelajahi Kursus
                </a>
            </div>
            @endforelse
        </div>

        {{-- ─── TRANSACTIONS ─────────────────────────── --}}
        @elseif($activeTab === 'transactions')

        <h1 class="text-2xl font-extrabold text-gray-900 mb-2">Riwayat Transaksi</h1>
        <p class="text-gray-500 text-sm mb-6">Semua riwayat pembayaran kamu</p>

        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            @foreach(['ID Transaksi','Kursus','Tanggal','Bank','Jumlah','Status'] as $th)
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                {{ $th }}
                            </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($payments as $payment)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-4 text-xs font-mono text-gray-600">
                                {{ $payment->transaction_id }}
                            </td>
                            <td class="px-5 py-4 text-sm font-medium text-gray-900">
                                {{ Str::limit($payment->course->title, 30) }}
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-400">
                                {{ $payment->created_at->format('d M Y') }}
                            </td>
                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ $payment->bank_name }}
                            </td>
                            <td class="px-5 py-4 text-sm font-bold text-gray-900">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4">
                                @php
                                    $bc = ['success'=>'bg-green-100 text-green-700','pending'=>'bg-amber-100 text-amber-700','failed'=>'bg-red-100 text-red-600'];
                                    $bl = ['success'=>'Berhasil','pending'=>'Menunggu Verifikasi','failed'=>'Gagal'];
                                @endphp
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $bc[$payment->status] ?? '' }}">
                                    {{ $bl[$payment->status] ?? $payment->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-gray-400">
                                Belum ada transaksi
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ─── CERTIFICATES ─────────────────────────── --}}
        @elseif($activeTab === 'certificates')

        <h1 class="text-2xl font-extrabold text-gray-900 mb-2">Sertifikat Saya</h1>
        <p class="text-gray-500 text-sm mb-6">Sertifikat yang sudah kamu raih</p>

        @if($certificates->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach($certificates as $cert)
            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden
                        hover:shadow-lg transition hover:-translate-y-0.5">
                <div class="h-28 flex items-center justify-center text-5xl"
                     style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8)">
                    🏆
                </div>
                <div class="p-5">
                    <div class="text-xs text-green-600 font-bold uppercase tracking-wider mb-1">
                        {{ $cert->course->category }}
                    </div>
                    <div class="font-bold text-gray-900 mb-1 text-sm">{{ $cert->course->title }}</div>
                    <div class="text-xs text-gray-400 mb-3">
                        Diterbitkan {{ $cert->issued_at->format('d M Y') }} · Nilai
                        <span class="text-green-600 font-bold">{{ $cert->score }}%</span>
                    </div>
                    <div class="text-xs font-mono text-gray-400 mb-4">
                        {{ $cert->certificate_number }}
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('certificate.show', $cert) }}"
                           class="flex-1 text-center bg-green-600 text-white text-sm font-semibold
                                  py-2 rounded-xl hover:bg-green-700 transition">
                            👁 Lihat
                        </a>
                        <a href="{{ route('certificate.download', $cert) }}"
                           class="flex-1 text-center border border-gray-200 text-gray-700 text-sm
                                  font-semibold py-2 rounded-xl hover:border-green-400 hover:text-green-600 transition">
                            📥 Download
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-20 bg-white rounded-2xl border border-gray-200">
            <div class="text-6xl mb-4">🏆</div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Belum ada sertifikat</h3>
            <p class="text-gray-500 mb-2">Selesaikan kursus dan lulus ujian untuk mendapatkan sertifikat</p>
            <p class="text-sm text-gray-400">Nilai minimum kelulusan: 75%</p>
        </div>
        @endif

        @if(session('status') === 'profile-updated')
<div style="background:#DCFCE7;border:1px solid #86EFAC;border-radius:12px;
            padding:14px 18px;margin-bottom:20px;
            display:flex;align-items:center;gap:10px">
    <span>✅</span>
    <span style="font-size:14px;color:#166534;font-weight:600">
        Profil berhasil diperbarui!
    </span>
    <button onclick="this.parentElement.remove()"
            style="margin-left:auto;background:none;border:none;
                   cursor:pointer;color:#166534;font-size:18px">✕</button>
</div>
@endif

        {{-- ─── PROFILE ───────────────────────────────── --}}
        @elseif($activeTab === 'profile')

        <h1 class="text-2xl font-extrabold text-gray-900 mb-6">Edit Profil</h1>

        <div class="bg-white rounded-2xl border border-gray-200 max-w-xl">
            <div class="px-6 py-5 border-b border-gray-100">
                <div class="font-bold text-gray-900">Informasi Pribadi</div>
            </div>
            <div class="p-6">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    {{-- Avatar --}}
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 rounded-full bg-green-600 text-white font-bold
                                    text-2xl flex items-center justify-center">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-gray-400">{{ auth()->user()->email }}</div>
                        </div>
                    </div>

                    @foreach([
                        ['text','name','Nama Lengkap',auth()->user()->name],
                        ['email','email','Email',auth()->user()->email],
                        ['tel','phone','No. Telepon',auth()->user()->phone],
                        ['text','city','Kota',auth()->user()->city],
                    ] as [$type,$name,$label,$val])
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">{{ $label }}</label>
                        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $val) }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                      focus:outline-none focus:border-green-500">
                        @error($name) <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    @endforeach

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Bio</label>
                        <textarea name="bio" rows="3"
                                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                         focus:outline-none focus:border-green-500"
                                  placeholder="Ceritakan sedikit tentang dirimu...">{{ old('bio', auth()->user()->bio) }}</textarea>
                    </div>

                    <div class="border-t border-gray-100 pt-4 mt-4 mb-4">
                        <div class="text-sm font-bold text-gray-700 mb-3">Ganti Password (opsional)</div>
                        <div class="mb-3">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Password Baru</label>
                            <input type="password" name="password"
                                   placeholder="Kosongkan jika tidak ingin mengganti"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation"
                                   placeholder="Ulangi password baru"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-500">
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full bg-green-600 text-white font-bold py-3 rounded-xl
                                   hover:bg-green-700 transition">
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
        @endif

    </main>
</div>
@endsection