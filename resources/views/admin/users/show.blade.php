{{-- resources/views/admin/users/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Detail Pengguna — ' . $user->name)
@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4">
<div class="max-w-4xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('admin.dashboard') }}?tab=users" class="text-sm text-gray-500 hover:text-green-600">← Kembali</a>
        <h1 class="text-2xl font-extrabold text-gray-900 mt-1">Detail Pengguna</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Info User --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-5">
            <div class="text-center mb-4">
                <div class="w-16 h-16 rounded-full bg-green-600 text-white font-bold text-2xl
                            flex items-center justify-center mx-auto mb-3">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="font-bold text-gray-900">{{ $user->name }}</div>
                <div class="text-sm text-gray-500">{{ $user->email }}</div>
                <span class="inline-block mt-2 bg-green-100 text-green-700 text-xs font-semibold px-2 py-1 rounded-full">
                    Aktif
                </span>
            </div>
            <div class="space-y-3 text-sm border-t border-gray-100 pt-4">
                <div>
                    <span class="text-gray-400 text-xs">No. Telepon</span>
                    <div class="font-medium text-gray-800">{{ $user->phone ?? '-' }}</div>
                </div>
                <div>
                    <span class="text-gray-400 text-xs">Kota</span>
                    <div class="font-medium text-gray-800">{{ $user->city ?? '-' }}</div>
                </div>
                <div>
                    <span class="text-gray-400 text-xs">Bergabung</span>
                    <div class="font-medium text-gray-800">{{ $user->created_at->format('d M Y') }}</div>
                </div>
                <div>
                    <span class="text-gray-400 text-xs">Kursus Diambil</span>
                    <div class="font-medium text-gray-800">{{ $enrollments->count() }} kursus</div>
                </div>
                <div>
                    <span class="text-gray-400 text-xs">Sertifikat</span>
                    <div class="font-medium text-green-600 font-bold">{{ $certificates->count() }} sertifikat</div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-5">

            {{-- Kursus yang Dimiliki --}}
            <div class="bg-white rounded-2xl border border-gray-200">
                <div class="px-5 py-4 border-b border-gray-100">
                    <div class="font-bold text-gray-900">📚 Kursus yang Dimiliki</div>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($enrollments as $enr)
                    <div class="px-5 py-3 flex items-center justify-between">
                        <div>
                            <div class="text-sm font-semibold text-gray-900">{{ $enr->course->title }}</div>
                            <div class="text-xs text-gray-400">
                                Terdaftar {{ $enr->enrolled_at ? \Carbon\Carbon::parse($enr->enrolled_at)->format('d M Y') : '-' }}
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs font-bold text-green-600">{{ $enr->progress_percent }}%</div>
                            <div class="w-16 h-1.5 bg-gray-100 rounded-full mt-1 overflow-hidden">
                                <div class="h-full bg-green-500 rounded-full" style="width:{{ $enr->progress_percent }}%"></div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="px-5 py-6 text-center text-gray-400 text-sm">Belum ada kursus</div>
                    @endforelse
                </div>
            </div>

            {{-- Riwayat Pembayaran --}}
            <div class="bg-white rounded-2xl border border-gray-200">
                <div class="px-5 py-4 border-b border-gray-100">
                    <div class="font-bold text-gray-900">💳 Riwayat Pembayaran</div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                @foreach(['Kursus','Jumlah','Status','Tanggal'] as $th)
                                <th class="text-left px-4 py-3 text-xs font-bold text-gray-500 uppercase">{{ $th }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($payments as $p)
                            <tr>
                                <td class="px-4 py-3 text-xs text-gray-700">{{ Str::limit($p->course->title,25) }}</td>
                                <td class="px-4 py-3 text-sm font-bold">Rp {{ number_format($p->amount,0,',','.') }}</td>
                                <td class="px-4 py-3">
                                    @php $bc=['success'=>'bg-green-100 text-green-700','pending'=>'bg-amber-100 text-amber-700','failed'=>'bg-red-100 text-red-600']; @endphp
                                    <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $bc[$p->status]??'' }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-400">{{ $p->created_at->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-6 text-gray-400 text-sm">Belum ada transaksi</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Sertifikat --}}
            @if($certificates->count() > 0)
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <div class="font-bold text-gray-900 mb-3">🏆 Sertifikat</div>
                @foreach($certificates as $cert)
                <div class="flex items-center justify-between p-3 bg-green-50 rounded-xl border border-green-100 mb-2">
                    <div>
                        <div class="text-sm font-semibold text-gray-900">{{ Str::limit($cert->course->title, 35) }}</div>
                        <div class="text-xs text-gray-400">{{ $cert->certificate_number }} · Nilai {{ $cert->score }}%</div>
                    </div>
                    <a href="{{ route('certificate.show', $cert) }}" target="_blank"
                       class="text-xs text-green-600 font-semibold hover:underline">Lihat</a>
                </div>
                @endforeach
            </div>
            @endif

        </div>
    </div>
</div>
</div>
@endsection