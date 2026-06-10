<div>
    <flux:modal wire:model.self="showDetails" name="product-details" class="md:w-[34rem]">
        @if ($product)
            <div class="-mx-6 -mt-6 mb-6 flex h-40 items-end overflow-hidden rounded-t-xl bg-gradient-to-br p-6 {{ $product['accent'] }}">
                <flux:icon :name="$product['icon']" class="size-14 text-white" />
            </div>

            <div class="flex items-start justify-between gap-5">
                <div>
                <flux:badge>{{ $product['category']['name'] }}</flux:badge>
                <flux:heading size="xl" class="mt-3">{{ $product['name'] }}</flux:heading>
            </div>
            <div class="text-right">
                <div class="text-2xl font-semibold">${{ number_format((float) $product['price'], 2) }}</div>
                    <flux:text>per month</flux:text>
                </div>
            </div>

            <flux:text class="mt-5 text-base! leading-7">{{ $product['description'] }}</flux:text>

            <div class="mt-6 grid grid-cols-3 gap-3">
                @foreach (['Live updates', 'Team ready', 'API access'] as $benefit)
                    <div class="rounded-lg bg-zinc-100 p-3 text-center text-xs font-medium dark:bg-white/5">
                        <flux:icon.check-circle class="mx-auto mb-2 size-5 text-emerald-500" />
                        {{ $benefit }}
                    </div>
                @endforeach
            </div>

            <div class="mt-7 flex justify-end gap-3">
                <flux:modal.close>
                    <flux:button variant="ghost">Close</flux:button>
                </flux:modal.close>
                <flux:button variant="primary" icon="sparkles">Start free trial</flux:button>
            </div>
        @endif
    </flux:modal>
</div>
