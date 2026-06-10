@blaze(memo: true)

@props([
    'label',
    'status' => 'active',
])

<span {{ $attributes->class('hidden items-center gap-1.5 rounded-full border border-zinc-200 bg-white px-2.5 py-1 text-xs font-medium text-zinc-600 shadow-sm sm:inline-flex dark:border-white/10 dark:bg-white/5 dark:text-zinc-300') }}>
    <span class="size-1.5 rounded-full {{ $status === 'compiled' ? 'bg-amber-400' : 'bg-emerald-500' }}"></span>
    {{ $label }}
</span>
