<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductMediaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_admin_can_create_product_with_glb_and_usdz_models(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Modern Sofa',
            'slug' => 'modern-sofa',
            'description' => 'A comfortable sofa.',
            'price' => '1299.00',
            'model_scale' => '1.2',
            'model_enabled' => '1',
            'model_glb' => UploadedFile::fake()->create('sofa.glb', 32, 'model/gltf-binary'),
            'model_usdz' => UploadedFile::fake()->create('sofa.usdz', 32, 'model/vnd.usdz+zip'),
            'model_thumbnail' => UploadedFile::fake()->image('sofa.jpg'),
        ]);

        $product = Product::where('slug', 'modern-sofa')->firstOrFail();
        $response->assertRedirect(route('admin.products.edit', $product));
        $this->assertTrue($product->model_enabled);
        $this->assertStringStartsWith("products/{$product->id}/models/", $product->model_glb);
        $this->assertStringEndsWith('.glb', $product->model_glb);
        Storage::disk('public')->assertExists($product->model_glb);
        Storage::disk('public')->assertExists($product->model_usdz);
        Storage::disk('public')->assertExists($product->model_thumbnail);
    }

    public function test_replacing_model_deletes_old_file(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['model_glb' => 'products/1/models/old.glb']);
        Storage::disk('public')->put($product->model_glb, 'old');

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => $product->price,
            'model_scale' => 1,
            'model_enabled' => 1,
            'model_glb' => UploadedFile::fake()->create('replacement.glb', 32, 'model/gltf-binary'),
        ])->assertSessionHasNoErrors();

        $newPath = $product->fresh()->model_glb;
        Storage::disk('public')->assertMissing('products/1/models/old.glb');
        Storage::disk('public')->assertExists($newPath);
    }

    public function test_non_admin_cannot_manage_products(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.products.index'))->assertForbidden();
    }

    public function test_wrong_model_type_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Unsafe Model',
            'slug' => 'unsafe-model',
            'price' => 10,
            'model_scale' => 1,
            'model_glb' => UploadedFile::fake()->create('model.glb', 10, 'text/plain'),
        ])->assertInvalid('model_glb');

        $this->assertDatabaseMissing('products', ['slug' => 'unsafe-model']);
    }
}
