@extends('layouts.app')
@section('title', 'Semua Pelatihan')

@section('content')
<div class="min-h-screen bg-gray-50">

    {{-- Header Halaman --}}
    <div class="bg-white border-b border-gray-200 py-10 px-6">
        <div class="max-w-7xl mx-auto">
            <span class="inline-block bg-green-50 text-green-700 border border-green-100
                         px-4 py-1.5 rounded-full text-sm font-semibold mb-3">
                📚 Semua Kursus
            </span>
            <h1 class="text-4xl font-extrabold text-gray-900 mb-2">Pilih Pelatihan Terbaik</h1>
            <p class="text-gray-500">{{ $courses->total() }} kursus tersedia untuk kamu</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-10">

        {{-- Filter & Search --}}
        <form method="GET" action="{{ route('courses.index') }}"
              class="flex flex-wrap gap-3 mb-8 items-center">

            {{-- Search --}}
            <div class="relative flex-1 min-w-[220px]">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">🔍</span>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari kursus..."
                       class="w-full pl-9 pr-4 py-2.5 border border-gray-200 rounded-lg
                              text-sm focus:outline-none focus:border-green-500">
            </div>

            {{-- Filter Kategori --}}
            <select name="category"
                    onchange="this.form.submit()"
                    class="border border-gray-200 rounded-lg px-4 py-2.5 text-sm
                           focus:outline-none focus:border-green-500 bg-white">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                    {{ $cat }}
                </option>
                @endforeach
            </select>

            {{-- Sort --}}
            <select name="sort"
                    onchange="this.form.submit()"
                    class="border border-gray-200 rounded-lg px-4 py-2.5 text-sm
                           focus:outline-none focus:border-green-500 bg-white">
                <option value=""       {{ request('sort') == ''          ? 'selected':'' }}>Terpopuler</option>
                <option value="rating" {{ request('sort') == 'rating'    ? 'selected':'' }}>Rating Tertinggi</option>
                <option value="price_asc"  {{ request('sort') == 'price_asc'  ? 'selected':'' }}>Harga Termurah</option>
                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected':'' }}>Harga Termahal</option>
            </select>

            {{-- Tombol Search --}}
            <button type="submit"
                    class="bg-green-700 text-white font-semibold px-5 py-2.5
                           rounded-lg text-sm hover:bg-green-800 transition">
                Cari
            </button>

            {{-- Reset --}}
            @if(request()->hasAny(['search','category','sort']))
            <a href="{{ route('courses.index') }}"
               class="text-sm text-gray-500 hover:text-red-500 transition font-medium">
                ✕ Reset
            </a>
            @endif

        </form>

        {{-- Filter aktif --}}
        @if(request('category') || request('search'))
        <div class="flex flex-wrap gap-2 mb-6">
            <span class="text-sm text-gray-500">Filter aktif:</span>
            @if(request('category'))
            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                {{ request('category') }}
            </span>
            @endif
            @if(request('search'))
            <span class="bg-purple-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                "{{ request('search') }}"
            </span>
            @endif
        </div>
        @endif

        {{-- Grid Kursus --}}
        @if($courses->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($courses as $course)
                    @include('courses._card', ['course' => $course])
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-10">
                {{ $courses->withQueryString()->links() }}
            </div>

        @else
            {{-- Kosong --}}
            <div class="text-center py-24">
                <div class="text-6xl mb-4">🔍</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Kursus tidak ditemukan</h3>
                <p class="text-gray-500 mb-6">
                    Tidak ada kursus yang cocok dengan filter kamu.
                </p>
                <a href="{{ route('courses.index') }}"
                   class="bg-green-600 text-white font-semibold px-6 py-3 rounded-xl hover:bg-green-700">
                    Lihat Semua Kursus
                </a>
            </div>
        @endif

    </div>
</div>
@endsection