@if ($paginator->hasPages())
    <nav
        role="navigation"
        aria-label="Pagination Navigation"
        class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
    >
        <p class="text-sm text-zinc-500 dark:text-zinc-400">
            Page
            <span class="font-semibold text-zinc-900 dark:text-white">{{ $paginator->currentPage() }}</span>
            of
            <span class="font-semibold text-zinc-900 dark:text-white">{{ $paginator->lastPage() }}</span>
        </p>

        <div class="flex items-center gap-2">
            @if ($paginator->onFirstPage())
                <span
                    aria-disabled="true"
                    aria-label="Previous page"
                    class="inline-flex size-10 cursor-not-allowed items-center justify-center rounded-xl border border-zinc-200 bg-zinc-100 text-zinc-400 dark:border-white/10 dark:bg-white/5 dark:text-zinc-600"
                >
                    <flux:icon.chevron-left class="size-4" />
                </span>
            @else
                <button
                    type="button"
                    wire:click="previousPage('{{ $paginator->getPageName() }}')"
                    wire:loading.attr="disabled"
                    aria-label="Previous page"
                    class="inline-flex size-10 items-center justify-center rounded-xl border border-zinc-200 bg-white text-zinc-700 shadow-sm transition hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2 dark:border-white/10 dark:bg-white/5 dark:text-zinc-300 dark:hover:border-violet-500/50 dark:hover:bg-violet-500/10 dark:hover:text-violet-300 dark:focus:ring-offset-zinc-950"
                >
                    <flux:icon.chevron-left class="size-4" />
                </button>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex size-10 items-center justify-center text-sm font-medium text-zinc-400">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page === $paginator->currentPage())
                            <span
                                wire:key="pagination-current-{{ $page }}"
                                aria-current="page"
                                aria-label="Current page, page {{ $page }}"
                                class="inline-flex size-10 items-center justify-center rounded-xl bg-violet-600 text-sm font-bold text-white shadow-lg shadow-violet-600/30 ring-2 ring-violet-300 ring-offset-2 ring-offset-white dark:bg-violet-500 dark:ring-violet-700 dark:ring-offset-zinc-950"
                            >
                                {{ $page }}
                            </span>
                        @else
                            <button
                                wire:key="pagination-page-{{ $page }}"
                                type="button"
                                wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                                aria-label="Go to page {{ $page }}"
                                class="inline-flex size-10 items-center justify-center rounded-xl border border-zinc-200 bg-white text-sm font-semibold text-zinc-700 shadow-sm transition hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2 dark:border-white/10 dark:bg-white/5 dark:text-zinc-300 dark:hover:border-violet-500/50 dark:hover:bg-violet-500/10 dark:hover:text-violet-300 dark:focus:ring-offset-zinc-950"
                            >
                                {{ $page }}
                            </button>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <button
                    type="button"
                    wire:click="nextPage('{{ $paginator->getPageName() }}')"
                    wire:loading.attr="disabled"
                    aria-label="Next page"
                    class="inline-flex size-10 items-center justify-center rounded-xl border border-zinc-200 bg-white text-zinc-700 shadow-sm transition hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2 dark:border-white/10 dark:bg-white/5 dark:text-zinc-300 dark:hover:border-violet-500/50 dark:hover:bg-violet-500/10 dark:hover:text-violet-300 dark:focus:ring-offset-zinc-950"
                >
                    <flux:icon.chevron-right class="size-4" />
                </button>
            @else
                <span
                    aria-disabled="true"
                    aria-label="Next page"
                    class="inline-flex size-10 cursor-not-allowed items-center justify-center rounded-xl border border-zinc-200 bg-zinc-100 text-zinc-400 dark:border-white/10 dark:bg-white/5 dark:text-zinc-600"
                >
                    <flux:icon.chevron-right class="size-4" />
                </span>
            @endif
        </div>
    </nav>
@endif
