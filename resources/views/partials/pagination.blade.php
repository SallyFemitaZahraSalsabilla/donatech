@if ($paginator->hasPages())
    <nav class="flex flex-wrap items-center justify-between gap-3 text-sm" aria-label="Navigasi halaman">
        <p class="text-slate-500">
            @if (method_exists($paginator, 'total'))
                Menampilkan <span class="font-semibold text-slate-700">{{ $paginator->firstItem() }}</span>
                – <span class="font-semibold text-slate-700">{{ $paginator->lastItem() }}</span>
                dari <span class="font-semibold text-slate-700">{{ $paginator->total() }}</span> data
            @else
                Halaman {{ $paginator->currentPage() }}
            @endif
        </p>

        <div class="inline-flex overflow-hidden rounded-lg border border-slate-200 bg-white">
            @if ($paginator->onFirstPage())
                <span class="px-3 py-1.5 text-slate-300">&laquo; Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3 py-1.5 text-slate-600 hover:bg-slate-50">&laquo; Sebelumnya</a>
            @endif

            @isset($elements)
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="hidden border-l border-slate-200 px-3 py-1.5 text-slate-400 sm:inline">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="hidden border-l border-slate-200 bg-brand-600 px-3 py-1.5 font-semibold text-white sm:inline">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="hidden border-l border-slate-200 px-3 py-1.5 text-slate-600 hover:bg-slate-50 sm:inline">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            @endisset

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="border-l border-slate-200 px-3 py-1.5 text-slate-600 hover:bg-slate-50">Berikutnya &raquo;</a>
            @else
                <span class="border-l border-slate-200 px-3 py-1.5 text-slate-300">Berikutnya &raquo;</span>
            @endif
        </div>
    </nav>
@endif
