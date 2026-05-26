@extends('layouts.app')
@section('title', 'Pembayaran — ' . $course->title)

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4">
<div class="max-w-2xl mx-auto">

    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('courses.show', $course) }}"
           class="text-sm text-gray-500 hover:text-green-600 transition">← Kembali ke Detail Kursus</a>
        <h1 class="text-2xl font-extrabold text-gray-900 mt-2">Pembayaran Kursus</h1>
        <p class="text-gray-500 text-sm">Selesaikan pembayaran untuk mengakses kursus</p>
    </div>

    {{-- Detail Pesanan --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-5">
        <h3 class="font-bold text-gray-900 mb-4">📦 Detail Pesanan</h3>
        <div class="flex gap-4 items-center p-4 bg-gray-50 rounded-xl border border-gray-100">
            <div class="w-16 h-16 rounded-xl flex items-center justify-center text-3xl flex-shrink-0"
                 style="background:linear-gradient(135deg,#1D4ED8,#1E3A8A)">
                @php
                    $icons = ['Data Science'=>'🐍','Desain'=>'🎨','Marketing'=>'📱','Pemrograman'=>'⚛️','Bisnis'=>'💼'];
                    echo $icons[$course->category] ?? '📚';
                @endphp
            </div>
            <div class="flex-1 min-w-0">
                <div class="font-bold text-gray-900 text-sm">{{ $course->title }}</div>
                <div class="text-xs text-gray-500 mt-1">{{ $course->instructor_name }} · {{ $course->duration }}</div>
            </div>
            <div class="text-right flex-shrink-0">
                <div class="text-xl font-extrabold text-green-600">
                    Rp {{ number_format($course->price, 0, ',', '.') }}
                </div>
                @if($course->original_price)
                <div class="text-xs text-gray-400 line-through">
                    Rp {{ number_format($course->original_price, 0, ',', '.') }}
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Pilih Bank --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-5">
        <h3 class="font-bold text-gray-900 mb-4">🏦 Pilih Bank Transfer</h3>

        @php
        $banks = [
            ['id'=>'BCA',     'name'=>'Bank BCA',     'acc'=>'8888-0012-3456', 'an'=>'Poroz Institut Indonesia', 'color'=>'#003087', 'bg'=>'#F0F7FF'],
            ['id'=>'Mandiri', 'name'=>'Bank Mandiri', 'acc'=>'1230-0056-7890', 'an'=>'Poroz Institut Indonesia', 'color'=>'#003087', 'bg'=>'#FFFDE7'],
            ['id'=>'BNI',     'name'=>'Bank BNI',     'acc'=>'0001-2345-678',  'an'=>'Poroz Institut Indonesia', 'color'=>'#E65400', 'bg'=>'#FFF3E0'],
            ['id'=>'BRI',     'name'=>'Bank BRI',     'acc'=>'1234-5678-9012', 'an'=>'Poroz Institut Indonesia', 'color'=>'#003F87', 'bg'=>'#F0F7FF'],
        ];
        @endphp

        <div class="space-y-3" id="bankList">
            @foreach($banks as $bank)
            <label class="flex items-center gap-4 p-4 rounded-xl border-2 border-gray-200
                          cursor-pointer hover:border-green-400 transition has-[:checked]:border-green-500
                          has-[:checked]:bg-green-50">
                <input type="radio" name="selected_bank" value="{{ $bank['id'] }}"
                       class="accent-green-600 w-4 h-4 flex-shrink-0"
                       {{ $loop->first ? 'checked' : '' }}
                       onchange="updateBankInfo(this)">
                <div class="w-20 h-10 rounded-lg flex items-center justify-center font-extrabold text-sm flex-shrink-0"
                     style="background:{{ $bank['bg'] }};color:{{ $bank['color'] }}">
                    {{ $bank['id'] }}
                </div>
                <div class="flex-1">
                    <div class="font-semibold text-gray-900 text-sm">{{ $bank['name'] }}</div>
                    <div class="text-xs text-gray-500">
                        No. Rek: <strong>{{ $bank['acc'] }}</strong> a.n. {{ $bank['an'] }}
                    </div>
                </div>
            </label>
            @endforeach
        </div>

        {{-- Info Transfer --}}
        <div class="mt-4 p-4 bg-amber-50 rounded-xl border border-amber-200">
            <div class="font-bold text-amber-700 text-sm mb-2">⚠️ Petunjuk Transfer:</div>
            <ol class="text-sm text-gray-600 space-y-1 list-decimal list-inside">
                <li>Transfer tepat sejumlah <strong class="text-green-600">Rp {{ number_format($course->price, 0, ',', '.') }}</strong></li>
                <li>Upload bukti transfer di bawah ini</li>
                <li>Admin akan memverifikasi dalam <strong>1-3 jam kerja</strong></li>
                <li>Akses kursus aktif otomatis setelah konfirmasi</li>
            </ol>
        </div>
    </div>

    {{-- Form Upload Bukti --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-5">
        <h3 class="font-bold text-gray-900 mb-4">📎 Upload Bukti Transfer</h3>

        <form action="{{ route('payment.store', $course) }}"
              method="POST"
              enctype="multipart/form-data"
              id="paymentForm">
            @csrf

            {{-- Hidden bank name --}}
            <input type="hidden" name="bank_name" id="bankNameInput" value="BCA">

            {{-- Upload Area --}}
            <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center
                        hover:border-green-400 hover:bg-green-50 transition cursor-pointer mb-4"
                 onclick="document.getElementById('proofInput').click()">
                <div class="text-4xl mb-3">📸</div>
                <p class="text-sm text-gray-500">
                    <span class="text-green-600 font-semibold">Klik untuk upload</span> atau drag & drop
                </p>
                <p class="text-xs text-gray-400 mt-1">PNG, JPG, PDF — Maks 5MB</p>
                <p class="text-sm text-green-600 font-medium mt-2" id="proofFileName"></p>
            </div>
            <input type="file" name="proof_image" id="proofInput"
                   accept="image/png,image/jpeg,image/jpg,application/pdf"
                   class="hidden" required
                   onchange="showProofName(this)">
            @error('proof_image')
                <p class="text-red-500 text-xs mb-3">{{ $message }}</p>
            @enderror

            {{-- Catatan --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Catatan (opsional)
                </label>
                <textarea name="notes" rows="2"
                          placeholder="Tambahkan catatan untuk admin..."
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm
                                 focus:outline-none focus:border-green-500">{{ old('notes') }}</textarea>
            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="w-full bg-green-600 text-white font-bold py-4 rounded-xl
                           hover:bg-green-700 transition text-base">
                📤 Kirim Bukti Pembayaran
            </button>
            <p class="text-center text-xs text-gray-400 mt-3">
                Pembayaran diverifikasi dalam 1-3 jam kerja · Garansi 30 hari
            </p>
        </form>
    </div>

</div>
</div>

@push('scripts')
<script>
function showProofName(input) {
    if (input.files && input.files[0]) {
        const size = (input.files[0].size / (1024*1024)).toFixed(1);
        document.getElementById('proofFileName').textContent =
            '✅ ' + input.files[0].name + ' (' + size + ' MB)';
    }
}
function updateBankInfo(radio) {
    document.getElementById('bankNameInput').value = radio.value;
}
</script>
@endpush
@endsection