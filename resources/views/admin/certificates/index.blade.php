@extends('layouts.app')
@section('title', 'Kelola Sertifikat')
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

    <main class="flex-1 md:ml-64 p-6 pt-8">

        @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-xl mb-5 text-sm flex items-center justify-between">
            <span>✅ {{ session('success') }}</span>
            <button onclick="this.parentElement.remove()">✕</button>
        </div>
        @endif
        @if(session('error'))
        <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-xl mb-5 text-sm">
            ❌ {{ session('error') }}
        </div>
        @endif

        <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900">Kelola Sertifikat</h1>
                <p class="text-gray-500 text-sm">Upload dan kelola sertifikat peserta</p>
            </div>
            <a href="{{ route('admin.certificates.create') }}"
               class="bg-green-600 text-white font-semibold px-5 py-2.5 rounded-xl text-sm hover:bg-green-700 transition">
                + Buat Sertifikat
            </a>
        </div>

        {{-- Filter --}}
        <form method="GET" class="flex flex-wrap gap-3 mb-5">
            <div class="relative flex-1 min-w-[220px]">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">🔍</span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama peserta..."
                       class="w-full pl-9 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-green-500">
            </div>
            <select name="status" onchange="this.form.submit()"
                    class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none">
                <option value="">Semua Status</option>
                <option value="uploaded" {{ request('status')==='uploaded'?'selected':'' }}>✅ PDF Tersedia</option>
                <option value="pending" {{ request('status')==='pending'?'selected':'' }}>⏳ Belum Ada PDF</option>
            </select>
            <button type="submit" class="bg-green-600 text-white font-semibold px-4 py-2.5 rounded-xl text-sm">Cari</button>
            @if(request()->hasAny(['search','status']))
            <a href="{{ route('admin.certificates.index') }}" class="text-sm text-gray-500 hover:text-red-500 self-center">✕ Reset</a>
            @endif
        </form>

        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">No. Sertifikat</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">Peserta</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">Kursus</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">Nilai</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">Tanggal</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">PDF</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($certificates as $cert)
                        <tr class="hover:bg-gray-50" id="cert-row-{{ $cert->id }}">
                            <td class="px-5 py-4 text-xs font-mono text-gray-600">{{ $cert->certificate_number }}</td>
                            <td class="px-5 py-4">
                                <div class="text-sm font-semibold text-gray-900">{{ $cert->user->name }}</div>
                                <div class="text-xs text-gray-400">{{ $cert->user->email }}</div>
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-600 max-w-[180px] truncate">{{ $cert->course->title }}</td>
                            <td class="px-5 py-4">
                                <span class="text-sm font-bold text-green-600">{{ $cert->score }}%</span>
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-400">{{ $cert->issued_at->format('d M Y') }}</td>
                            <td class="px-5 py-4">
                                @if($cert->pdf_path)
                                    <span class="bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                        ✅ Tersedia
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-600 text-xs font-semibold px-2.5 py-1 rounded-full">
                                        ❌ Belum Upload
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-col gap-1.5">

                                    {{-- Upload / Ganti PDF --}}
                                    <button onclick="toggleUpload({{ $cert->id }})"
                                            class="bg-green-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg hover:bg-green-700 transition">
                                        {{ $cert->pdf_path ? '🔄 Ganti PDF' : '⬆️ Upload PDF' }}
                                    </button>

                                    {{-- Hapus --}}
                                    <form method="POST" action="{{ route('admin.certificates.destroy', $cert) }}"
                                          onsubmit="return confirm('Hapus sertifikat ini?')">
                                        @csrf @method('DELETE')
                                        <button class="w-full bg-red-50 text-red-600 text-xs font-semibold px-3 py-1.5 rounded-lg hover:bg-red-100 transition">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </div>

                                {{-- Form Upload PDF (hidden) --}}
                                <div id="upload-{{ $cert->id }}" class="hidden mt-3">
                                    <form method="POST"
                                          action="{{ route('admin.certificates.upload', $cert) }}"
                                          enctype="multipart/form-data">
                                        @csrf
                                        <div class="border-2 border-dashed border-green-300 rounded-xl p-3 text-center
                                                    hover:border-green-500 hover:bg-green-50 transition cursor-pointer mb-2"
                                             onclick="document.getElementById('pdf-{{ $cert->id }}').click()">
                                            <p class="text-xs text-gray-500">
                                                📄 <span class="text-green-600 font-semibold">Pilih file PDF</span>
                                            </p>
                                            <p class="text-xs text-green-600 mt-1" id="pdf-name-{{ $cert->id }}"></p>
                                        </div>
                                        <input type="file" name="pdf_file" id="pdf-{{ $cert->id }}"
                                               accept="application/pdf" class="hidden" required
                                               onchange="document.getElementById('pdf-name-{{ $cert->id }}').textContent = '✅ ' + this.files[0].name">
                                        <div class="flex gap-2">
                                            <button type="submit"
                                                    class="flex-1 bg-green-600 text-white text-xs font-bold py-2 rounded-lg hover:bg-green-700">
                                                Upload
                                            </button>
                                            <button type="button" onclick="toggleUpload({{ $cert->id }})"
                                                    class="px-3 border border-gray-200 text-gray-600 text-xs rounded-lg hover:bg-gray-50">
                                                Batal
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-16 text-gray-400">
                                <div class="text-5xl mb-3">🏆</div>
                                <p class="text-sm">Belum ada sertifikat</p>
                                <a href="{{ route('admin.certificates.create') }}"
                                   class="text-green-600 text-sm font-semibold hover:underline mt-1 inline-block">
                                    + Buat sertifikat pertama
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($certificates->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">{{ $certificates->withQueryString()->links() }}</div>
            @endif
        </div>
    </main>
</div>

@push('scripts')
<script>
function toggleUpload(id) {
    const el = document.getElementById('upload-' + id);
    el.classList.toggle('hidden');
}
</script>
@endpush
@endsection