@php
    $products = $this->products;
    $categories = $this->categories;
@endphp

<section aria-labelledby="catalog-heading">
    <flux:card class="mb-8 bg-white/80! shadow-sm backdrop-blur dark:bg-white/5!">
        <div class="grid gap-4 lg:grid-cols-[1fr_15rem_9rem_auto] lg:items-end">
            <flux:input
                wire:model.live.debounce.300ms="search"
                icon="magnifying-glass"
                label="Search products"
                placeholder="Search by name, category, or feature..."
                clearable
            />

            <flux:select wire:model.live="category" label="Category">
                <flux:select.option value="all">All categories</flux:select.option>

                @foreach ($categories as $categoryOption)
                    <flux:select.option :value="(string) $categoryOption['id']">
                        {{ $categoryOption['name'] }}
                    </flux:select.option>
                @endforeach
            </flux:select>

            <flux:select wire:model.live="perPage" label="Per page">
                @foreach ($perPageOptions as $option)
                    <flux:select.option :value="(string) $option">{{ $option }}</flux:select.option>
                @endforeach
            </flux:select>

            <div class="pb-2 text-sm text-zinc-500 dark:text-zinc-400">
                <span class="font-semibold text-zinc-900 dark:text-white">{{ $this->resultCount }}</span>
                {{ Str::plural('result', $this->resultCount) }}
            </div>
        </div>
    </flux:card>

    <div class="mb-5 flex items-center justify-between">
        <div>
            <flux:heading id="catalog-heading" size="lg">Product catalog</flux:heading>
            <flux:text class="mt-1">
                Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }}
                of {{ $products->total() }} matching products.
            </flux:text>
        </div>

        <flux:badge color="emerald" icon="arrow-path" wire:loading wire:target="search,category,perPage,gotoPage,nextPage,previousPage">
            Updating
        </flux:badge>
    </div>

    @if ($products->isNotEmpty())
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($products as $product)
                <flux:card
                    wire:key="product-{{ $product->id }}"
                    wire:click="selectProduct({{ $product->id }})"
                    wire:keydown.enter="selectProduct({{ $product->id }})"
                    tabindex="0"
                    role="button"
                    class="group cursor-pointer overflow-hidden p-0! transition duration-200 hover:-translate-y-1 hover:shadow-xl hover:shadow-zinc-950/5 focus:outline-none focus:ring-2 focus:ring-violet-500 dark:hover:shadow-black/20"
                >
                    <div class="relative h-36 overflow-hidden bg-gradient-to-br {{ $product->accent }}">
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(255,255,255,0.35),transparent_24%)]"></div>
                        <flux:icon :name="$product->icon" class="absolute bottom-5 left-5 size-12 text-white/95 transition duration-200 group-hover:scale-110" />

                        @if ($product->featured)
                            <flux:badge color="amber" class="absolute right-4 top-4">Featured</flux:badge>
                        @endif
                    </div>

                    <div class="p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <flux:badge size="sm">{{ $product->category->name }}</flux:badge>
                                <flux:heading size="lg" class="mt-3">{{ $product->name }}</flux:heading>
                            </div>
                            <span class="text-lg font-semibold">${{ number_format((float) $product->price, 2) }}</span>
                        </div>

                        <flux:text class="mt-3 min-h-12 leading-6">{{ $product->description }}</flux:text>

                        <flux:button
                            wire:click.stop="selectProduct({{ $product->id }})"
                            variant="ghost"
                            icon:trailing="arrow-right"
                            class="mt-5 -ml-3"
                        >
                            View details
                        </flux:button>
                    </div>
                </flux:card>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $products->links('components.pagination') }}
        </div>

        @if ($products->hasMorePages())
            <div
                wire:key="page-prefetch-{{ $products->currentPage() }}-{{ $perPage }}"
                wire:intersect.once.margin.300px="prepareNextPage"
                class="mt-5 flex min-h-16 items-center justify-center"
                aria-label="Prepare next page"
            >
                <flux:text wire:loading wire:target="prepareNextPage">
                    Preparing the next page...
                </flux:text>

                @if ($nextPageReady)
                    <flux:badge wire:loading.remove wire:target="prepareNextPage" color="emerald" icon="check">
                        Next page is ready
                    </flux:badge>
                @endif
            </div>
        @endif
    @else
        <flux:card class="py-16 text-center">
            <flux:icon.magnifying-glass class="mx-auto size-10 text-zinc-400" />
            <flux:heading size="lg" class="mt-4">No products found</flux:heading>
            <flux:text class="mt-2">Try a different search phrase or category.</flux:text>
        </flux:card>
    @endif
</section>
