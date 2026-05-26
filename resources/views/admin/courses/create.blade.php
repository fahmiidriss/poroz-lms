{{-- resources/views/admin/courses/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Tambah Kursus Baru')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4">
<div class="max-w-2xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('admin.dashboard') }}?tab=courses"
           class="text-sm text-gray-500 hover:text-green-600">← Kembali</a>
        <h1 class="text-2xl font-extrabold text-gray-900 mt-1">Tambah Kursus Baru</h1>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('admin.courses.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Judul Kursus <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                              focus:outline-none focus:border-green-500"
                       placeholder="Contoh: Python untuk Data Science">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Deskripsi <span class="text-red-500">*</span>
                </label>
                <textarea name="description" rows="4" required
                          class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                 focus:outline-none focus:border-green-500"
                          placeholder="Deskripsi lengkap kursus...">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori *</label>
                    <select name="category" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                   focus:outline-none focus:border-green-500 bg-white">
                        <option value="">Pilih Kategori</option>
                        @foreach(['Desain','Marketing','Pemrograman','Bisnis','Kualifikasi 3','Kualifikasi 4','Kualifikasi 5','Kualifikasi 6','Kualifikasi 7'] as $cat)
                        <option value="{{ $cat }}" {{ old('category')===$cat?'selected':'' }}>
                            {{ $cat }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Level</label>
                    <select name="level"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                   focus:outline-none focus:border-green-500 bg-white">
                        @foreach(['Semua Level','Pemula','Menengah','Mahir'] as $l)
                        <option value="{{ $l }}" {{ old('level')===$l?'selected':'' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Instruktur *</label>
                <input type="text" name="instructor_name" value="{{ old('instructor_name') }}" required
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                              focus:outline-none focus:border-green-500"
                       placeholder="Nama lengkap instruktur">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Harga (Rp) *</label>
                    <input type="number" name="price" value="{{ old('price') }}" required min="0"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:outline-none focus:border-green-500"
                           placeholder="499000">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Harga Coret (Rp)</label>
                    <input type="number" name="original_price" value="{{ old('original_price') }}" min="0"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:outline-none focus:border-green-500"
                           placeholder="799000">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Durasi</label>
                    <input type="text" name="duration" value="{{ old('duration') }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:outline-none focus:border-green-500"
                           placeholder="Contoh: 42 jam">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Badge</label>
                    <input type="text" name="badge" value="{{ old('badge') }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:outline-none focus:border-green-500"
                           placeholder="Best Seller / Hot / New">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Thumbnail</label>
                <input type="file" name="thumbnail" accept="image/*"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                              focus:outline-none focus:border-green-500">
            </div>

            <div class="mb-5">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1"
                           {{ old('is_published') ? 'checked' : '' }}
                           class="w-4 h-4 accent-green-600">
                    <span class="text-sm text-gray-700">Publish kursus (langsung tampil ke publik)</span>
                </label>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="flex-1 bg-green-600 text-white font-bold py-3 rounded-xl
                               hover:bg-green-700 transition">
                    Simpan Kursus
                </button>
                <a href="{{ route('admin.dashboard') }}?tab=courses"
                   class="flex-1 text-center border border-gray-200 text-gray-700 font-semibold
                          py-3 rounded-xl hover:border-gray-300 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
</div>
@endsection