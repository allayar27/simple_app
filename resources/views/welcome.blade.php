@extends('layouts.app')

@section('content')
    <flux:container class="py-12 sm:py-16">
        <section class="mb-12 max-w-3xl">
            <flux:badge color="violet" icon="sparkles">Demo software marketplace</flux:badge>

            <flux:heading size="xl" level="1" class="mt-5 text-4xl! tracking-tight! sm:text-6xl!">
                Find the right tools
                <span class="text-violet-600 dark:text-violet-400">for the way you work.</span>
            </flux:heading>

            <flux:subheading size="lg" class="mt-5 max-w-2xl leading-8">
                Explore a collection of products for focused teams.
                Compare options, discover new favorites, and choose what fits your workflow.
            </flux:subheading>
        </section>

        <livewire:product-catalog />
        <livewire:product-details />
    </flux:container>
@endsection
