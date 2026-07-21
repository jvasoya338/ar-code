<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Product;
use App\Services\ProductMediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class ProductController extends Controller
{
    public function __construct(private readonly ProductMediaService $media) {}

    public function index(): View
    {
        return view('admin.products.index', ['products' => Product::query()->latest()->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin.products.create');
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $this->productData($request);
        $product = Product::create($data);

        try {
            $this->media->sync($product, $request->allFiles());
        } catch (Throwable $exception) {
            $this->media->deleteAll($product);
            $product->delete();
            throw $exception;
        }

        return redirect()->route('admin.products.edit', $product)->with('status', 'Product created.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($this->productData($request));
        $this->media->sync($product, $request->allFiles(), $this->removals($request));

        return back()->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->media->deleteAll($product);
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Product deleted.');
    }

    private function productData(ProductRequest $request): array
    {
        return [
            ...$request->safe()->only(['name', 'slug', 'description', 'price', 'model_scale']),
            'model_enabled' => $request->boolean('model_enabled'),
        ];
    }

    private function removals(ProductRequest $request): array
    {
        return [
            'image' => $request->boolean('remove_image'),
            'model_glb' => $request->boolean('remove_model_glb'),
            'model_usdz' => $request->boolean('remove_model_usdz'),
            'model_thumbnail' => $request->boolean('remove_model_thumbnail'),
        ];
    }
}
