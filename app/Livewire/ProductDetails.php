<?php

namespace App\Livewire;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class ProductDetails extends Component
{
    /** @var array<string, mixed>|null */
    public ?array $product = null;

    public bool $showDetails = false;

    #[On('product-selected')]
    public function showProduct(int $productId): void
    {
        $product = Product::query()
            ->with('category:id,name')
            ->find($productId);

        $this->product = $product?->toArray();
        $this->showDetails = $product !== null;
    }

    public function render(): View
    {
        return view('livewire.product-details');
    }
}
