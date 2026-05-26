{{-- resources/views/admin/exams/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Kelola Ujian')
@section('hide-footer') @endsection

@section('content')
<div class="flex min-h-screen bg-gray-50" style="padding-top:0">

    {{-- SIDEBAR --}}
    <aside class="w-64 bg-white border-r border-gray-200 fixed top-16 bottom-0 left-0
                  overflow-y-auto z-40 hidden md:block">

        {{-- User Info --}}
        <div class="p-5 border-b border-gray-100">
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

    {{-- MAIN --}}
    <main class="flex-1 md:ml-64 p-6 pt-8">

        @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-xl mb-5 text-sm flex items-center justify-between">
            <span>✅ {{ session('success') }}</span>
            <button onclick="this.parentElement.remove()">✕</button>
        </div>
        @endif

        <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900">Kelola Ujian</h1>
                <p class="text-gray-500 text-sm">Bank soal ujian per kursus</p>
            </div>
        </div>

        {{-- Grid Ujian per Kursus --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @forelse($exams as $exam)
            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-md transition">
                {{-- Header Card --}}
                <div class="p-5 border-b border-gray-100">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex-1 min-w-0">
                            <div class="text-xs text-green-600 font-bold uppercase tracking-wider mb-1">
                                {{ $exam->course->category }}
                            </div>
                            <div class="font-bold text-gray-900 text-sm leading-snug line-clamp-2">
                                {{ $exam->course->title }}
                            </div>
                        </div>
                        <span class="flex-shrink-0 text-xs font-semibold px-2 py-1 rounded-full
                                     {{ $exam->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $exam->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>

                {{-- Stats --}}
                <div class="grid grid-cols-3 divide-x divide-gray-100 border-b border-gray-100">
                    <div class="p-3 text-center">
                        <div class="text-lg font-extrabold text-gray-900">{{ $exam->questions_count }}</div>
                        <div class="text-xs text-gray-400">Soal</div>
                    </div>
                    <div class="p-3 text-center">
                        <div class="text-lg font-extrabold text-gray-900">{{ $exam->duration_minutes }}</div>
                        <div class="text-xs text-gray-400">Menit</div>
                    </div>
                    <div class="p-3 text-center">
                        <div class="text-lg font-extrabold text-green-600">{{ $exam->passing_score }}%</div>
                        <div class="text-xs text-gray-400">Min. Lulus</div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="p-4 flex gap-2">
                    <a href="{{ route('admin.exams.show', $exam) }}"
                       class="flex-1 text-center bg-green-600 text-white text-sm font-semibold
                              py-2.5 rounded-xl hover:bg-green-700 transition">
                        ✏️ Kelola Soal
                    </a>
                    <form method="POST" action="{{ route('admin.exams.toggle', $exam) }}">
                        @csrf @method('PATCH')
                        <button type="submit"
                                class="px-3 py-2.5 rounded-xl text-sm font-semibold transition border
                                       {{ $exam->is_active ? 'border-orange-200 text-orange-600 hover:bg-orange-50' : 'border-green-200 text-green-700 hover:bg-green-50' }}">
                            {{ $exam->is_active ? '⏸' : '▶' }}
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-16 bg-white rounded-2xl border border-gray-200">
                <div class="text-5xl mb-3">📋</div>
                <p class="text-gray-500 text-sm">Belum ada ujian. Buat kursus dulu untuk generate ujian otomatis.</p>
            </div>
            @endforelse
        </div>

    </main>
</div>
@endsection