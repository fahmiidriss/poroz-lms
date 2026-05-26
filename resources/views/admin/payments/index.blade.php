{{-- resources/views/admin/payments/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Kelola Pembayaran')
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
        @if(session('error'))
        <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-xl mb-5 text-sm">
            ❌ {{ session('error') }}
        </div>
        @endif

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900">Kelola Pembayaran</h1>
                <p class="text-gray-500 text-sm">Verifikasi dan kelola semua transaksi</p>
            </div>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            @foreach([
                ['💰','Total Transaksi', $stats['total'], 'green'],
                ['⏳','Menunggu', $stats['pending'], 'amber'],
                ['✅','Berhasil', $stats['success'], 'green'],
                ['❌','Gagal/Ditolak', $stats['failed'], 'red'],
            ] as [$icon,$label,$val,$color])
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <div class="text-2xl mb-1">{{ $icon }}</div>
                <div class="text-xl font-extrabold text-gray-900">{{ $val }}</div>
                <div class="text-xs text-gray-500">{{ $label }}</div>
            </div>
            @endforeach
        </div>

        {{-- Filter Tab --}}
        <div class="flex gap-2 mb-5 flex-wrap">
            @foreach([
                ['','Semua', $stats['total']],
                ['pending','⏳ Pending', $stats['pending']],
                ['success','✅ Berhasil', $stats['success']],
                ['failed','❌ Gagal', $stats['failed']],
            ] as [$s,$l,$count])
            <a href="{{ route('admin.payments.index', ['status'=>$s]) }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold transition flex items-center gap-2
                      {{ request('status','')===$s
                         ? 'bg-green-600 text-white'
                         : 'bg-white border border-gray-200 text-gray-600 hover:border-green-300' }}">
                {{ $l }}
                <span class="text-xs {{ request('status','')===$s ? 'bg-white/20' : 'bg-gray-100' }} px-1.5 py-0.5 rounded-full">
                    {{ $count }}
                </span>
            </a>
            @endforeach
        </div>

        {{-- Tabel --}}
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">ID Transaksi</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">Pengguna</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">Kursus</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">Bank</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">Jumlah</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">Tanggal</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">Status</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($payments as $payment)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-4 text-xs font-mono text-gray-600">
                                {{ $payment->transaction_id }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-sm font-semibold text-gray-900">{{ $payment->user->name }}</div>
                                <div class="text-xs text-gray-400">{{ $payment->user->email }}</div>
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-600 max-w-[180px]">
                                <div class="truncate">{{ $payment->course->title }}</div>
                            </td>
                            <td class="px-5 py-4 text-sm text-gray-600">{{ $payment->bank_name }}</td>
                            <td class="px-5 py-4">
                                <div class="text-sm font-bold text-gray-900">
                                    Rp {{ number_format($payment->amount,0,',','.') }}
                                </div>
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-400">
                                {{ $payment->created_at->format('d M Y') }}<br>
                                {{ $payment->created_at->format('H:i') }}
                            </td>
                            <td class="px-5 py-4">
                                @php
                                    $bc = ['success'=>'bg-green-100 text-green-700','pending'=>'bg-amber-100 text-amber-700','failed'=>'bg-red-100 text-red-600'];
                                    $bl = ['success'=>'✓ Berhasil','pending'=>'⏳ Pending','failed'=>'✗ Ditolak'];
                                @endphp
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $bc[$payment->status] ?? '' }}">
                                    {{ $bl[$payment->status] ?? $payment->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-col gap-1.5">
                                    {{-- Bukti Transfer --}}
                                    @if($payment->proof_image)
                                    <a href="{{ route('admin.payments.proof', $payment) }}" target="_blank"
                                       class="bg-gray-100 text-gray-700 text-xs font-medium px-3 py-1.5
                                              rounded-lg hover:bg-gray-200 transition text-center">
                                        📎 Lihat Bukti
                                    </a>
                                    @endif

                                    {{-- Tombol Verifikasi (hanya jika pending) --}}
                                    @if($payment->status === 'pending')
                                    <form method="POST" action="{{ route('admin.payments.verify', $payment) }}">
                                        @csrf
                                        <button type="submit"
                                                class="w-full bg-green-600 text-white text-xs font-bold
                                                       px-3 py-1.5 rounded-lg hover:bg-green-700 transition"
                                                onclick="return confirm('Verifikasi pembayaran ini?')">
                                            ✓ Verifikasi
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.payments.reject', $payment) }}">
                                        @csrf
                                        <button type="submit"
                                                class="w-full bg-red-500 text-white text-xs font-bold
                                                       px-3 py-1.5 rounded-lg hover:bg-red-600 transition"
                                                onclick="return confirm('Tolak pembayaran ini?')">
                                            ✗ Tolak
                                        </button>
                                    </form>
                                    @elseif($payment->status === 'success')
                                    <div class="text-xs text-gray-400 text-center">
                                        Diverifikasi<br>{{ $payment->verified_at?->format('d M Y') }}
                                    </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-16 text-gray-400">
                                <div class="text-5xl mb-3">💰</div>
                                <p class="text-sm">Tidak ada transaksi ditemukan</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($payments->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">
                {{ $payments->withQueryString()->links() }}
            </div>
            @endif
        </div>

    </main>
</div>
@endsection