{{-- resources/views/payment/history.blade.php --}}
@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4">
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:text-green-600">← Dashboard</a>
        <h1 class="text-2xl font-extrabold text-gray-900 mt-1">Riwayat Transaksi</h1>
        <p class="text-gray-500 text-sm">Semua riwayat pembayaran kamu</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        @foreach(['ID Transaksi','Kursus','Tanggal','Bank','Jumlah','Status'] as $th)
                        <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">{{ $th }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($payments as $p)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-4 text-xs font-mono text-gray-600">{{ $p->transaction_id }}</td>
                        <td class="px-5 py-4 text-sm font-medium text-gray-900">{{ Str::limit($p->course->title,30) }}</td>
                        <td class="px-5 py-4 text-xs text-gray-400">{{ $p->created_at->format('d M Y') }}</td>
                        <td class="px-5 py-4 text-sm text-gray-600">{{ $p->bank_name }}</td>
                        <td class="px-5 py-4 text-sm font-bold">Rp {{ number_format($p->amount,0,',','.') }}</td>
                        <td class="px-5 py-4">
                            @php $bc=['success'=>'bg-green-100 text-green-700','pending'=>'bg-amber-100 text-amber-700','failed'=>'bg-red-100 text-red-600'];
                            $bl=['success'=>'Berhasil','pending'=>'Menunggu Verifikasi','failed'=>'Gagal']; @endphp
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $bc[$p->status]??'' }}">
                                {{ $bl[$p->status]??$p->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-12 text-gray-400">Belum ada transaksi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">{{ $payments->links() }}</div>
        @endif
    </div>
</div>
</div>
@endsection