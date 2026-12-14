{{-- Kartu program donasi di halaman publik. Variabel: $program --}}
<div class="card flex flex-col p-4">
    <p class="text-xs text-gray-500">{{ $program->category->name }}</p>
    <h3 class="font-bold">{{ $program->title }}</h3>
    <p class="mt-1 text-sm text-gray-600">{{ $program->summary }}</p>

    <div class="mt-auto pt-4">
        @include('partials.progress', ['value' => $program->progress()])
        <p class="mt-1 text-sm">
            <strong>{{ rupiah($program->collected()) }}</strong>
            <span class="text-gray-500">dari {{ rupiah($program->target_amount) }}</span>
        </p>
        <a href="{{ route('programs.show', $program->slug) }}" class="btn btn-primary mt-3 w-full text-center">Lihat Program</a>
    </div>
</div>
