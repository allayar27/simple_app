<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class ProductCatalog extends Component
{
    use WithPagination;

    public string $search = '';

    public string $category = 'all';

    public int $perPage = 5;

    public bool $nextPageReady = false;

    /** @var list<int> */
    public array $perPageOptions = [5, 10, 20];

    #[Computed]
    public function categories(): array
    {
        return Category::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (Category $category): array => [
                'id' => $category->id,
                'name' => $category->name,
            ])
            ->all();
    }

    #[Computed]
    public function products(): LengthAwarePaginator
    {
        return $this->productQuery()
            ->with('category:id,name')
            ->latest()
            ->paginate($this->perPage);
    }

    #[Computed]
    public function resultCount(): int
    {
        return $this->products->total();
    }

    public function updatedSearch(): void
    {
        $this->resetCatalogPage();
    }

    public function updatedCategory(): void
    {
        $this->resetCatalogPage();
    }

    public function updatedPerPage(int $value): void
    {
        if (! in_array($value, $this->perPageOptions, true)) {
            $this->perPage = 5;
        }

        $this->resetCatalogPage();
    }

    public function updatedPaginators(): void
    {
        $this->nextPageReady = false;
    }

    public function prepareNextPage(): void
    {
        if (! $this->products->hasMorePages()) {
            return;
        }

        $this->nextPageReady = $this->productQuery()
            ->latest()
            ->forPage($this->products->currentPage() + 1, $this->perPage)
            ->exists();
    }

    public function selectProduct(int $productId): void
    {
        $this->dispatch('product-selected', productId: $productId);
    }

    public function render(): View
    {
        return view('livewire.product-catalog');
    }

    private function resetCatalogPage(): void
    {
        $this->nextPageReady = false;
        $this->resetPage();

        unset($this->products, $this->resultCount);
    }

    private function productQuery(): Builder
    {
        return Product::query()
            ->when($this->category !== 'all', function (Builder $query): void {
                $query->where('category_id', (int) $this->category);
            })
            ->when(trim($this->search) !== '', function (Builder $query): void {
                $search = '%'.trim($this->search).'%';

                $query->where(function (Builder $query) use ($search): void {
                    $query
                        ->where('name', 'like', $search)
                        ->orWhere('description', 'like', $search)
                        ->orWhereHas('category', fn (Builder $query) => $query->where('name', 'like', $search));
                });
            });
    }
}
