<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductViewerTest extends TestCase
{
    use RefreshDatabase;

    public function test_enabled_model_renders_single_dynamic_viewer_trigger(): void
    {
        Product::factory()->create([
            'name' => 'AR Chair',
            'slug' => 'ar-chair',
            'model_enabled' => true,
            'model_glb' => 'products/1/models/chair.glb',
            'model_usdz' => 'products/1/models/chair.usdz',
        ]);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('class="button js-open-3d-viewer"', false)
            ->assertSee('id="productModelModal"', false)
            ->assertSee('data-glb-url="/storage/products/1/models/chair.glb"', false)
            ->assertDontSee(config('app.url').'/storage/products/1/models/chair.glb', false);
    }

    public function test_product_without_enabled_model_keeps_normal_detail_link(): void
    {
        $product = Product::factory()->create(['model_enabled' => false, 'model_glb' => null]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertDontSee('js-open-3d-viewer', false);
    }
}
