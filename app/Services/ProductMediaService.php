<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductMediaService
{
    private const FIELDS = [
        'image' => 'thumbnails',
        'model_glb' => 'models',
        'model_usdz' => 'models',
        'model_thumbnail' => 'thumbnails',
    ];

    public function sync(Product $product, array $files, array $remove = []): void
    {
        $disk = Storage::disk(config('products.disk'));

        foreach (self::FIELDS as $field => $folder) {
            $oldPath = $product->getAttribute($field);
            $newFile = $files[$field] ?? null;
            $shouldRemove = (bool) ($remove[$field] ?? false);

            if (! $newFile instanceof UploadedFile && ! $shouldRemove) {
                continue;
            }

            $newPath = null;

            if ($newFile instanceof UploadedFile) {
                $extension = strtolower($newFile->getClientOriginalExtension());
                $filename = Str::uuid()->toString().'.'.$extension;
                $newPath = $newFile->storeAs("products/{$product->id}/{$folder}", $filename, config('products.disk'));
            }

            $product->forceFill([$field => $newPath])->save();

            if ($oldPath && $oldPath !== $newPath) {
                $disk->delete($oldPath);
            }
        }
    }

    public function deleteAll(Product $product): void
    {
        Storage::disk(config('products.disk'))->deleteDirectory("products/{$product->id}");
    }
}
