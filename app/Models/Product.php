<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'price', 'image', 'model_glb',
        'model_usdz', 'model_thumbnail', 'model_scale', 'model_enabled',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'model_scale' => 'decimal:2',
            'model_enabled' => 'boolean',
        ];
    }

    public function publicUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $disk = config('products.disk');
        $url = Storage::disk($disk)->url($path);

        // Local public files must follow the host used for the current request.
        // An absolute APP_URL here breaks model-viewer when the site is opened
        // through localhost, a LAN address, a tunnel, or a different port.
        if (config("filesystems.disks.{$disk}.driver") === 'local') {
            $relativeUrl = parse_url($url, PHP_URL_PATH);

            return '/'.ltrim($relativeUrl ?: $url, '/');
        }

        return $url;
    }

    public function hasModelViewer(): bool
    {
        return $this->model_enabled && filled($this->model_glb);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
