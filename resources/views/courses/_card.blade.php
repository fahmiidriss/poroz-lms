{{-- resources/views/courses/_card.blade.php --}}

@php
    $gradients = [
        'Data Science' => 'linear-gradient(135deg,#1D4ED8,#1E3A8A)',
        'Desain'       => 'linear-gradient(135deg,#0F766E,#134E4A)',
        'Marketing'    => 'linear-gradient(135deg,#7C3AED,#4C1D95)',
        'Pemrograman'  => 'linear-gradient(135deg,#B45309,#92400E)',
        'Bisnis'       => 'linear-gradient(135deg,#BE185D,#831843)',
    ];
    $icons = [
        'Data Science' => '🐍',
        'Desain'       => '🎨',
        'Marketing'    => '📱',
        'Pemrograman'  => '⚛️',
        'Bisnis'       => '💼',
    ];
    $bg   = $gradients[$course->category] ?? 'linear-gradient(135deg,#1D4ED8,#1E3A8A)';
    $icon = $icons[$course->category] ?? '📚';
@endphp

<a href="{{ route('courses.show', $course) }}"
   class="group bg-white rounded-2xl border border-gray-200 overflow-hidden
          transition hover:-translate-y-1 hover:shadow-xl hover:border-green-200 block">

    {{-- Thumbnail --}}
    <div class="relative h-48 flex items-center justify-center"
         style="background: {{ $bg }}">

        {{-- Badge --}}
        @if($course->badge)
        <span class="absolute top-3 left-3 bg-amber-500 text-white text-xs
                     font-bold px-3 py-1 rounded-full z-10">
            {{ $course->badge }}
        </span>
        @endif

        {{-- Thumbnail Image atau Icon --}}
        @if($course->thumbnail)
            <img src="{{ Storage::url($course->thumbnail) }}"
                 alt="{{ $course->title }}"
                 class="w-full h-full object-cover">
        @else
            <span class="text-6xl">{{ $icon }}</span>
        @endif
    </div>

    {{-- Body --}}
    <div class="p-5">
        {{-- Kategori --}}
        <div class="text-xs text-green-600 font-bold uppercase tracking-wider mb-2">
            {{ $course->category }}
        </div>

        {{-- Judul --}}
        <h3 class="font-bold text-gray-900 text-base leading-snug mb-3 line-clamp-2
                   group-hover:text-green-700 transition">
            {{ $course->title }}
        </h3>

        {{-- Meta --}}
        <div class="flex flex-wrap gap-3 text-xs text-gray-500 mb-4">
            <span>👨‍🏫 {{ $course->instructor_name }}</span>
            <span>⏱ {{ $course->duration }}</span>
            <span>📹 {{ $course->lessons->count() }} video</span>
        </div>

        {{-- Harga & Rating --}}
        <div class="flex items-center justify-between pt-3 border-t border-gray-100">
            <div>
                <span class="text-xl font-extrabold text-green-600">
                    Rp {{ number_format($course->price, 0, ',', '.') }}
                </span>
                @if($course->original_price)
                <span class="text-xs text-gray-400 line-through ml-1">
                    Rp {{ number_format($course->original_price, 0, ',', '.') }}
                </span>
                @endif
            </div>
            <div class="flex items-center gap-1 text-sm font-semibold text-gray-700">
                <span class="text-amber-400">★</span>
                {{ $course->rating }}
                <span class="text-gray-400 font-normal text-xs">
                    ({{ number_format($course->students_count, 0, ',', '.') }})
                </span>
            </div>
        </div>
    </div>

</a>