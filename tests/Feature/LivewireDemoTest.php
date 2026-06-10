<?php

namespace Tests\Feature;

use App\Livewire\ProductCatalog;
use App\Livewire\ProductDetails;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LivewireDemoTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_the_livewire_demo(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Livewire Lab')
            ->assertSee('wire:name="product-catalog"', escape: false)
            ->assertSee('wire:name="product-details"', escape: false);
    }

    public function test_catalog_filters_products_with_computed_properties(): void
    {
        $category = Category::factory()->create(['name' => 'Developer Tools']);

        Product::factory()->for($category)->create([
            'name' => 'Forge Deploy',
            'description' => 'Deploy applications with instant rollbacks.',
        ]);

        Product::factory()->for($category)->create([
            'name' => 'Pulse Analytics',
            'description' => 'Analytics dashboards for product teams.',
        ]);

        $component = Livewire::test(ProductCatalog::class)
            ->set('search', 'deploy')
            ->assertSee('Forge Deploy')
            ->assertDontSee('Pulse Analytics');

        $this->assertSame(1, $component->get('resultCount'));
    }

    public function test_catalog_uses_strict_dynamic_pagination(): void
    {
        $category = Category::factory()->create();
        Product::factory()->count(12)->for($category)->create();

        $component = Livewire::test(ProductCatalog::class)
            ->assertSet('perPage', 5);

        $this->assertSame(5, $component->get('products')->count());
        $this->assertSame(12, $component->get('resultCount'));

        $component
            ->call('prepareNextPage')
            ->assertSet('nextPageReady', true)
            ->assertSet('paginators.page', 1);

        $component
            ->call('gotoPage', 2)
            ->assertSet('paginators.page', 2);

        $this->assertSame(5, $component->get('products')->count());
        $this->assertSame(2, $component->get('products')->currentPage());

        $component
            ->set('perPage', 10)
            ->assertSet('perPage', 10)
            ->assertSet('paginators.page', 1);

        $this->assertSame(10, $component->get('products')->count());
    }

    public function test_catalog_dispatches_the_selected_database_product(): void
    {
        $product = Product::factory()->create();

        Livewire::test(ProductCatalog::class)
            ->call('selectProduct', $product->id)
            ->assertDispatched('product-selected', productId: $product->id);
    }

    public function test_details_component_loads_the_product_and_category_from_database(): void
    {
        $category = Category::factory()->create(['name' => 'Developer Tools']);
        $product = Product::factory()->for($category)->create(['name' => 'Forge Deploy']);

        Livewire::test(ProductDetails::class)
            ->dispatch('product-selected', productId: $product->id)
            ->assertSet('showDetails', true)
            ->assertSet('product.id', $product->id)
            ->assertSet('product.category.name', 'Developer Tools')
            ->assertSee('Forge Deploy');
    }
}
