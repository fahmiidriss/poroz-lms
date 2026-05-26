{{-- resources/views/admin/courses/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Kelola Pelatihan')
@section('hide-footer') @endsection

@section('content')
<div class="flex min-h-screen bg-gray-50" style="padding-top:0">

    {{-- SIDEBAR --}}
    <aside class="w-64 bg-white border-r border-gray-200 fixed top-16 bottom-0 left-0
                  overflow-y-auto z-40 hidden md:block">

        {{-- User Info --}}
        <div class="p-5 border-b border-gray-100">
            <div class="w-12 h-12 rounded-full bg-red-500 text-white font-bold text-lg
                        flex items-center justify-center mb-3">PI</div>
            <div class="font-bold text-gray-900 text-sm">Poroz Institut</div>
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

        {{-- Flash --}}
        @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-xl mb-5 text-sm flex items-center justify-between">
            <span>✅ {{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">✕</button>
        </div>
        @endif

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900">Kelola Pelatihan</h1>
                <p class="text-gray-500 text-sm">{{ $courses->total() }} kursus terdaftar</p>
            </div>
            <a href="{{ route('admin.courses.create') }}"
               class="bg-green-600 text-white font-semibold px-5 py-2.5 rounded-xl text-sm hover:bg-green-700 transition flex items-center gap-2">
                + Tambah Kursus
            </a>
        </div>

        {{-- Search & Filter --}}
        <form method="GET" action="{{ route('admin.courses.index') }}"
              class="flex flex-wrap gap-3 mb-5">
            <div class="relative flex-1 min-w-[200px]">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">🔍</span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari judul kursus..."
                       class="w-full pl-9 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-green-500">
            </div>
            <select name="category" onchange="this.form.submit()"
                    class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-green-500">
                <option value="">Semua Kategori</option>
                @foreach(['Desain','Marketing','Pemrograman','Bisnis','Kualifikasi 3','Kualifikasi 4','Kualifikasi 5','Kualifikasi 6','Kualifikasi 7'] as $cat)
                <option value="{{ $cat }}" {{ request('category')===$cat?'selected':'' }}>{{ $cat }}</option>
                @endforeach
            </select>
            <select name="status" onchange="this.form.submit()"
                    class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-green-500">
                <option value="">Semua Status</option>
                <option value="published" {{ request('status')==='published'?'selected':'' }}>Published</option>
                <option value="draft" {{ request('status')==='draft'?'selected':'' }}>Draft</option>
            </select>
            <button type="submit" class="bg-green-600 text-white font-semibold px-4 py-2.5 rounded-xl text-sm hover:bg-green-700">Cari</button>
            @if(request()->hasAny(['search','category','status']))
            <a href="{{ route('admin.courses.index') }}" class="text-sm text-gray-500 hover:text-red-500 self-center">✕ Reset</a>
            @endif
        </form>

        {{-- Tabel --}}
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Kursus</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Harga</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Peserta</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Lesson</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($courses as $course)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl flex-shrink-0"
                                         style="background:linear-gradient(135deg,#1D4ED8,#1E3A8A)">
                                        @php
                                            $icons=['Desain'=>'🎨','Marketing'=>'📱','Pemrograman'=>'⚛️','Bisnis'=>'💼','Kualifikasi 3'=>'🎓','Kualifikasi 4'=>'🎖️','Kualifikasi 5'=>'🏅','Kualifikasi 6'=>'🏆','Kualifikasi 7'=>'🥇'];
                                            echo $icons[$course->category] ?? '📚';
                                        @endphp
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900 max-w-xs truncate">
                                            {{ $course->title }}
                                        </div>
                                        <div class="text-xs text-gray-400">{{ $course->instructor_name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="bg-green-50 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                    {{ $course->category }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-sm font-bold text-gray-900">Rp {{ number_format($course->price,0,',','.') }}</div>
                                @if($course->original_price)
                                <div class="text-xs text-gray-400 line-through">Rp {{ number_format($course->original_price,0,',','.') }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-sm text-gray-700">{{ number_format($course->students_count,0,',','.') }}</td>
                            <td class="px-5 py-4 text-sm text-gray-700">{{ $course->lessons->count() }} video</td>
                            <td class="px-5 py-4">
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                                             {{ $course->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $course->is_published ? '✓ Published' : '○ Draft' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    {{-- Lesson --}}
                                    <a href="{{ route('admin.courses.show', $course) }}"
                                       class="bg-gray-100 text-gray-700 text-xs font-medium px-3 py-1.5 rounded-lg hover:bg-green-50 hover:text-green-700 transition"
                                       title="Kelola Lesson">
                                        📹 Lesson
                                    </a>
                                    {{-- Edit --}}
                                    <a href="{{ route('admin.courses.edit', $course) }}"
                                       class="bg-amber-50 text-amber-700 text-xs font-medium px-3 py-1.5 rounded-lg hover:bg-amber-100 transition"
                                       title="Edit Kursus">
                                        ✏️ Edit
                                    </a>
                                    {{-- Toggle Publish --}}
                                    <form method="POST" action="{{ route('admin.courses.toggle', $course) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                                class="{{ $course->is_published ? 'bg-orange-50 text-orange-600 hover:bg-orange-100' : 'bg-green-50 text-green-700 hover:bg-green-100' }} text-xs font-medium px-3 py-1.5 rounded-lg transition"
                                                title="{{ $course->is_published ? 'Jadikan Draft' : 'Publish' }}">
                                            {{ $course->is_published ? '○ Draft' : '✓ Publish' }}
                                        </button>
                                    </form>
                                    {{-- Hapus --}}
                                    <form method="POST" action="{{ route('admin.courses.destroy', $course) }}"
                                          onsubmit="return confirm('Hapus kursus \'{{ addslashes($course->title) }}\'?\nSemua lesson & ujian juga akan terhapus!')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-50 text-red-600 text-xs font-medium px-3 py-1.5 rounded-lg hover:bg-red-100 transition"
                                                title="Hapus">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-16 text-gray-400">
                                <div class="text-5xl mb-3">📚</div>
                                <p class="text-sm font-medium">Belum ada kursus</p>
                                <a href="{{ route('admin.courses.create') }}"
                                   class="text-green-600 text-sm font-semibold hover:underline mt-1 inline-block">
                                    + Tambah kursus pertama
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($courses->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">
                {{ $courses->withQueryString()->links() }}
            </div>
            @endif
        </div>

    </main>
</div>
@endsection