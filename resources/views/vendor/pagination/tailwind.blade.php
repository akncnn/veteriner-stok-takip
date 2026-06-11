@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Sayfalama Gezinme') }}">
        {{-- Mobil Görünüm --}}
        <div class="flex gap-2 items-center justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center px-4 py-2 text-sm font-bold text-slate-400 bg-white border border-slate-200 cursor-not-allowed leading-5 rounded-2xl">
                    {!! __('Geri') !!}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center px-4 py-2 text-sm font-bold text-emerald-600 bg-white border border-emerald-100 leading-5 rounded-2xl hover:bg-emerald-50 transition ease-in-out duration-150">
                    {!! __('Geri') !!}
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center px-4 py-2 text-sm font-bold text-emerald-600 bg-white border border-emerald-100 leading-5 rounded-2xl hover:bg-emerald-50 transition ease-in-out duration-150">
                    {!! __('İleri') !!}
                </a>
            @else
                <span class="inline-flex items-center px-4 py-2 text-sm font-bold text-slate-400 bg-white border border-slate-200 cursor-not-allowed leading-5 rounded-2xl">
                    {!! __('İleri') !!}
                </span>
            @endif
        </div>

        {{-- Masaüstü Görünüm --}}
        <div class="hidden sm:flex-1 sm:flex sm:gap-4 sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-slate-500 leading-5">
                    {!! __('Toplam') !!}
                    <span class="font-black text-slate-800">{{ $paginator->total() }}</span>
                    {!! __('sonuçtan') !!}
                    <span class="font-black text-slate-800">{{ $paginator->firstItem() }}</span>
                    {!! __('ile') !!}
                    <span class="font-black text-slate-800">{{ $paginator->lastItem() }}</span>
                    {!! __('arası gösteriliyor') !!}
                </p>
            </div>

            <div>
                <span class="inline-flex shadow-sm rounded-2xl overflow-hidden border border-slate-100">
                    {{-- Geri Sayfa Oku --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true">
                            <span class="inline-flex items-center px-3 py-2 text-sm font-medium text-slate-300 bg-white cursor-not-allowed leading-5" aria-hidden="true">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </span>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center px-3 py-2 text-sm font-medium text-emerald-600 bg-white leading-5 hover:bg-emerald-50 transition ease-in-out duration-150">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    @endif

                    {{-- Sayfa Numaraları --}}
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span aria-disabled="true">
                                <span class="inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-slate-400 bg-white cursor-default leading-5">{{ $element }}</span>
                            </span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page">
                                        <span class="inline-flex items-center px-4 py-2 -ml-px text-sm font-black text-white bg-emerald-500 cursor-default leading-5">{{ $page }}</span>
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="inline-flex items-center px-4 py-2 -ml-px text-sm font-bold text-slate-600 bg-white leading-5 hover:bg-emerald-50 hover:text-emerald-700 transition ease-in-out duration-150">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- İleri Sayfa Oku --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center px-3 py-2 -ml-px text-sm font-medium text-emerald-600 bg-white leading-5 hover:bg-emerald-50 transition ease-in-out duration-150">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    @else
                        <span aria-disabled="true">
                            <span class="inline-flex items-center px-3 py-2 -ml-px text-sm font-medium text-slate-300 bg-white cursor-not-allowed leading-5" aria-hidden="true">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                            </span>
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif