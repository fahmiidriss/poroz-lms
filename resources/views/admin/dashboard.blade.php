{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('hide-footer') @endsection

@section('content')
<div class="flex min-h-screen bg-gray-50" style="padding-top:0">

    {{-- ═══════════════════════════════════
         SIDEBAR
    ═══════════════════════════════════ --}}
    <aside class="w-64 bg-white border-r border-gray-200 fixed top-16 bottom-0 left-0
                  overflow-y-auto z-40 hidden md:block">

        {{-- User Info --}}
        <div class="p-5 mt-8 border-b border-gray-100">
            <div class="w-12 h-12 rounded-full bg-red-500 text-white font-bold text-lg
                        flex items-center justify-center mb-3">AP</div>
            <div class="font-bold text-gray-900 text-sm">Admin Poroz Institut</div>
            <div class="text-xs text-gray-500">{{ auth()->user()->email }}</div>
            <span class="inline-block mt-1 bg-red-50 text-red-600 text-xs font-semibold
                         px-2 py-0.5 rounded-full">Administrator</span>
        </div>

        {{-- Navigation --}}
        <nav class="p-3">
            <div class="text-xs font-bold text-gray-400 uppercase tracking-wider px-3 py-2">
                Dashboard
            </div>

            {{-- Overview --}}
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition mb-1
                      {{ request()->routeIs('admin.dashboard')
                         ? 'bg-red-50 text-red-700 font-semibold'
                         : 'text-gray-600 hover:bg-gray-50' }}">
                📊 Overview
            </a>

            <div class="text-xs font-bold text-gray-400 uppercase tracking-wider px-3 py-2 mt-2">
                Kelola
            </div>

            {{-- Kelola Pelatihan --}}
            <a href="{{ route('admin.courses.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition mb-1
                      {{ request()->routeIs('admin.courses*')
                         ? 'bg-red-50 text-red-700 font-semibold'
                         : 'text-gray-600 hover:bg-gray-50' }}">
                📚 Kelola Pelatihan
            </a>

            {{-- Kelola Ujian --}}
            <a href="{{ route('admin.exams.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition mb-1
                      {{ request()->routeIs('admin.exams*')
                         ? 'bg-red-50 text-red-700 font-semibold'
                         : 'text-gray-600 hover:bg-gray-50' }}">
                📋 Kelola Ujian
            </a>

            {{-- Pengguna --}}
            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition mb-1
                      {{ request()->routeIs('admin.users*')
                         ? 'bg-red-50 text-red-700 font-semibold'
                         : 'text-gray-600 hover:bg-gray-50' }}">
                👥 Pengguna
            </a>

            {{-- Pembayaran --}}
            @php $pendingCount = \App\Models\Payment::where('status','pending')->count(); @endphp
            <a href="{{ route('admin.payments.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition mb-1
                      {{ request()->routeIs('admin.payments*')
                         ? 'bg-red-50 text-red-700 font-semibold'
                         : 'text-gray-600 hover:bg-gray-50' }}">
                💰 Pembayaran
                @if($pendingCount > 0)
                <span class="ml-auto bg-red-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">
                    {{ $pendingCount }}
                </span>
                @endif
            </a>

            {{-- Sertifikat --}}
            <a href="{{ route('admin.certificates.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition mb-1
                      {{ request()->routeIs('admin.certificates*')
                         ? 'bg-red-50 text-red-700 font-semibold'
                         : 'text-gray-600 hover:bg-gray-50' }}">
                🏆 Sertifikat
            </a>

            {{-- Logout --}}
            <div class="border-t border-gray-100 mt-3 pt-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
                                   text-red-500 hover:bg-red-50 transition w-full text-left">
                        🚪 Keluar
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    {{-- ═══════════════════════════════════
         MAIN CONTENT
    ═══════════════════════════════════ --}}
    <main class="flex-1 md:ml-64 p-6 pt-8">

        {{-- Flash Messages --}}
        @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3
                    rounded-xl mb-5 text-sm flex items-center justify-between">
            <span>✅ {{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">✕</button>
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3
                    rounded-xl mb-5 text-sm flex items-center justify-between">
            <span>❌ {{ session('error') }}</span>
            <button onclick="this.parentElement.remove()">✕</button>
        </div>
        @endif

        {{-- ═══════════════════════════════
             HEADER
        ═══════════════════════════════ --}}
        <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900">Admin Dashboard</h1>
                <p class="text-gray-500 text-sm">
                    {{ now()->translatedFormat('l, d F Y') }}
                </p>
            </div>
            <div class="flex gap-2 flex-wrap">
                <a href="{{ route('admin.courses.create') }}"
                   class="bg-green-600 text-white font-semibold px-4 py-2 rounded-xl text-sm hover:bg-green-700 transition">
                    + Tambah Kursus
                </a>
                <a href="{{ route('admin.certificates.create') }}"
                   class="bg-green-600 text-white font-semibold px-4 py-2 rounded-xl text-sm hover:bg-green-700 transition">
                    + Upload Sertifikat
                </a>
            </div>
        </div>

        {{-- ═══════════════════════════════
             STATS CARDS
        ═══════════════════════════════ --}}
        @php
            $totalUsers        = \App\Models\User::where('role','user')->count();
            $totalCourses      = \App\Models\Course::count();
            $totalRevenue      = \App\Models\Payment::where('status','success')->sum('amount');
            $totalCertificates = \App\Models\Certificate::count();
            $pendingPayments   = \App\Models\Payment::where('status','pending')->count();
            $totalEnrollments  = \App\Models\Enrollment::count();
        @endphp

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center text-xl mb-3">👥</div>
                <div class="text-2xl font-extrabold text-gray-900">{{ number_format($totalUsers) }}</div>
                <div class="text-xs text-gray-500">Total Pengguna</div>
            </div>
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center text-xl mb-3">📚</div>
                <div class="text-2xl font-extrabold text-gray-900">{{ $totalCourses }}</div>
                <div class="text-xs text-gray-500">Total Kursus</div>
            </div>
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-xl mb-3">💰</div>
                <div class="text-xl font-extrabold text-gray-900">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </div>
                <div class="text-xs text-gray-500">Total Pendapatan</div>
            </div>
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center text-xl mb-3">🏆</div>
                <div class="text-2xl font-extrabold text-gray-900">{{ $totalCertificates }}</div>
                <div class="text-xs text-gray-500">Sertifikat Terbit</div>
            </div>
        </div>

        {{-- Stats baris ke-2 --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-xl mb-3">⏳</div>
                <div class="text-2xl font-extrabold text-{{ $pendingPayments > 0 ? 'red' : 'gray' }}-{{ $pendingPayments > 0 ? '600' : '900' }}">
                    {{ $pendingPayments }}
                </div>
                <div class="text-xs text-gray-500">Pembayaran Pending</div>
            </div>
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center text-xl mb-3">📋</div>
                <div class="text-2xl font-extrabold text-gray-900">{{ $totalEnrollments }}</div>
                <div class="text-xs text-gray-500">Total Enrollment</div>
            </div>
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center text-xl mb-3">✅</div>
                <div class="text-2xl font-extrabold text-gray-900">
                    {{ \App\Models\Payment::where('status','success')->count() }}
                </div>
                <div class="text-xs text-gray-500">Transaksi Berhasil</div>
            </div>
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-xl mb-3">📹</div>
                <div class="text-2xl font-extrabold text-gray-900">
                    {{ \App\Models\Lesson::count() }}
                </div>
                <div class="text-xs text-gray-500">Total Lesson</div>
            </div>
        </div>

        {{-- ═══════════════════════════════
             GRID KONTEN UTAMA
        ═══════════════════════════════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">

            {{-- Pembayaran Pending --}}
            <div class="bg-white rounded-2xl border border-gray-200">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div class="font-bold text-gray-900">⏳ Pembayaran Menunggu Verifikasi</div>
                    <a href="{{ route('admin.payments.index') }}?status=pending"
                       class="text-xs text-green-600 hover:underline font-medium">
                        Lihat Semua →
                    </a>
                </div>
                @php
                    $pendingTrx = \App\Models\Payment::where('status','pending')
                                    ->with(['user','course'])->latest()->take(5)->get();
                @endphp
                @if($pendingTrx->isEmpty())
                <div class="py-10 text-center text-gray-400">
                    <div class="text-4xl mb-2">🎉</div>
                    <p class="text-sm">Tidak ada pembayaran pending</p>
                </div>
                @else
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left px-4 py-3 text-xs font-bold text-gray-500 uppercase">Pengguna</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-gray-500 uppercase">Kursus</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-gray-500 uppercase">Jumlah</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($pendingTrx as $trx)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                    {{ $trx->user->name }}
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500">
                                    {{ Str::limit($trx->course->title, 22) }}
                                </td>
                                <td class="px-4 py-3 text-sm font-bold">
                                    Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <form method="POST"
                                              action="{{ route('admin.payments.verify', $trx) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="bg-green-600 text-white text-xs font-bold
                                                           px-2.5 py-1.5 rounded-lg hover:bg-green-700">
                                                ✓ Acc
                                            </button>
                                        </form>
                                        <form method="POST"
                                              action="{{ route('admin.payments.reject', $trx) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="bg-red-500 text-white text-xs font-bold
                                                           px-2.5 py-1.5 rounded-lg hover:bg-red-600">
                                                ✗ Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>

            {{-- Kursus Terlaris --}}
            <div class="bg-white rounded-2xl border border-gray-200">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div class="font-bold text-gray-900">📚 Kursus Terlaris</div>
                    <a href="{{ route('admin.courses.index') }}"
                       class="text-xs text-green-600 hover:underline font-medium">
                        Kelola →
                    </a>
                </div>
                <div class="p-4">
                    @php
                        $topCourses = \App\Models\Course::orderBy('students_count','desc')->take(5)->get();
                    @endphp
                    @forelse($topCourses as $i => $c)
                    <div class="flex items-center gap-3 py-2.5 border-b border-gray-50 last:border-0">
                        <div class="w-7 h-7 rounded-lg bg-gray-100 text-gray-500 font-extrabold
                                    text-sm flex items-center justify-center flex-shrink-0">
                            #{{ $i + 1 }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-semibold text-gray-900 truncate">
                                {{ $c->title }}
                            </div>
                            <div class="text-xs text-gray-400">
                                {{ number_format($c->students_count, 0, ',', '.') }} peserta
                                · ⭐ {{ $c->rating }}
                            </div>
                        </div>
                        <div class="text-sm font-bold text-green-600 flex-shrink-0">
                            Rp {{ number_format($c->price, 0, ',', '.') }}
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8 text-gray-400 text-sm">
                        Belum ada kursus
                    </div>
                    @endforelse
                </div>
            </div>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            {{-- Pengguna Terbaru --}}
            <div class="bg-white rounded-2xl border border-gray-200">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div class="font-bold text-gray-900">👥 Pengguna Terbaru</div>
                    <a href="{{ route('admin.users.index') }}"
                       class="text-xs text-green-600 hover:underline font-medium">
                        Lihat Semua →
                    </a>
                </div>
                @php
                    $latestUsers = \App\Models\User::where('role','user')
                                    ->withCount('enrollments')
                                    ->latest()->take(5)->get();
                @endphp
                @if($latestUsers->isEmpty())
                <div class="py-8 text-center text-gray-400 text-sm">Belum ada pengguna</div>
                @else
                <div class="divide-y divide-gray-100">
                    @foreach($latestUsers as $u)
                    <div class="px-5 py-3 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-green-600 text-white font-bold
                                    text-sm flex items-center justify-center flex-shrink-0">
                            {{ strtoupper(substr($u->name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-semibold text-gray-900 truncate">{{ $u->name }}</div>
                            <div class="text-xs text-gray-400 truncate">{{ $u->email }}</div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <span class="bg-green-50 text-green-700 text-xs font-semibold px-2 py-0.5 rounded-full">
                                {{ $u->enrollments_count }} kursus
                            </span>
                            <div class="text-xs text-gray-400 mt-0.5">
                                {{ $u->created_at->format('d M Y') }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Sertifikat Terbaru --}}
            <div class="bg-white rounded-2xl border border-gray-200">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div class="font-bold text-gray-900">🏆 Sertifikat Terbaru</div>
                    <a href="{{ route('admin.certificates.index') }}"
                       class="text-xs text-green-600 hover:underline font-medium">
                        Kelola →
                    </a>
                </div>
                @php
                    $latestCerts = \App\Models\Certificate::with(['user','course'])
                                    ->latest()->take(5)->get();
                @endphp
                @if($latestCerts->isEmpty())
                <div class="py-8 text-center text-gray-400">
                    <div class="text-4xl mb-2">🏆</div>
                    <p class="text-sm">Belum ada sertifikat</p>
                    <a href="{{ route('admin.certificates.create') }}"
                       class="text-green-600 text-sm font-semibold hover:underline mt-1 inline-block">
                        + Upload sertifikat pertama
                    </a>
                </div>
                @else
                <div class="divide-y divide-gray-100">
                    @foreach($latestCerts as $cert)
                    <div class="px-5 py-3 flex items-center gap-3">
                        <div class="text-2xl flex-shrink-0">🏆</div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-semibold text-gray-900">{{ $cert->user->name }}</div>
                            <div class="text-xs text-gray-400 truncate">
                                {{ Str::limit($cert->course->title, 30) }}
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <div class="text-sm font-bold text-green-600">{{ $cert->score }}%</div>
                            @if($cert->pdf_path)
                            <span class="text-xs text-green-500 font-medium">✅ PDF Ada</span>
                            @else
                            <span class="text-xs text-red-400 font-medium">❌ Belum Upload</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

        </div>

    </main>
</div>
@endsection