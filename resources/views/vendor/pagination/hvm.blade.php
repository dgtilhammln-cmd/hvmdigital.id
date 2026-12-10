@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex flex-col sm:flex-row items-center justify-between gap-4 w-full">
        {{-- Info Jumlah Data --}}
        <p class="text-xs sm:text-sm text-black/70 dark:text-gray-400 font-light">
            Menampilkan
            @if ($paginator->firstItem())
                <span class="font-semibold text-black dark:text-white">{{ $paginator->firstItem() }}</span>
                -
                <span class="font-semibold text-black dark:text-white">{{ $paginator->lastItem() }}</span>
            @else
                {{ $paginator->count() }}
            @endif
            dari
            <span class="font-semibold text-black dark:text-white">{{ $paginator->total() }}</span>
            hasil
        </p>

        {{-- Tombol Navigasi Halaman --}}
        <span class="relative z-0 inline-flex items-center gap-1.5 rounded-2xl p-1.5 bg-gradient-to-r from-gray-100 via-gray-50 to-gray-100 dark:bg-none dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/15 shadow-sm">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}"
                      class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white/60 dark:bg-white/5 text-black/30 dark:text-white/25 cursor-not-allowed">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}"
                   class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white dark:bg-white/5 text-black dark:text-white/80 hover:bg-gradient-to-r hover:from-[#009b4b] hover:to-[#7de71e] hover:text-white dark:hover:from-[#075749] dark:hover:to-[#9acb03] border border-gray-200/80 dark:border-white/10 transition-all duration-200 shadow-xs">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span aria-disabled="true" class="inline-flex items-center justify-center w-9 h-9 text-xs font-medium text-black/50 dark:text-white/40">
                        {{ $element }}
                    </span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="inline-flex items-center justify-center min-w-[2.25rem] h-9 px-3 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] shadow-md">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" aria-label="{{ __('Go to page :page', ['page' => $page]) }}"
                               class="inline-flex items-center justify-center min-w-[2.25rem] h-9 px-3 rounded-xl text-xs font-semibold bg-white dark:bg-white/5 text-black dark:text-white/80 hover:bg-gradient-to-r hover:from-[#009b4b] hover:to-[#7de71e] hover:text-white dark:hover:from-[#075749] dark:hover:to-[#9acb03] border border-gray-200/80 dark:border-white/10 transition-all duration-200">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}"
                   class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white dark:bg-white/5 text-black dark:text-white/80 hover:bg-gradient-to-r hover:from-[#009b4b] hover:to-[#7de71e] hover:text-white dark:hover:from-[#075749] dark:hover:to-[#9acb03] border border-gray-200/80 dark:border-white/10 transition-all duration-200 shadow-xs">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </a>
            @else
                <span aria-disabled="true" aria-label="{{ __('pagination.next') }}"
                      class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white/60 dark:bg-white/5 text-black/30 dark:text-white/25 cursor-not-allowed">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </span>
            @endif
        </span>
    </nav>
@endif
