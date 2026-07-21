# Laravel 3D Product Viewer and AR

A Laravel 13 storefront with admin-managed GLB/USDZ product models, a lazy-loaded Google `model-viewer` modal, Android Scene Viewer/WebXR support, and Apple Quick Look support.

## Local setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
npm run build
php artisan serve
```

For local development only, `php artisan db:seed` creates `admin@example.com` with Laravel's factory password (`password`). Change it immediately if the environment is shared. Existing applications should set `is_admin` on their real administrator account instead.

The media disk and upload limits are configurable:

```dotenv
PRODUCT_MEDIA_DISK=public
PRODUCT_MODEL_MAX_SIZE_KB=51200
PRODUCT_THUMBNAIL_MAX_SIZE_KB=5120
```

The selected Flysystem disk must expose a public URL. Local files use `public/storage`; cloud disks use the URL configured for that disk. Uploaded media is stored under `products/{id}/models` and `products/{id}/thumbnails` with generated UUID filenames.

## Verification

```bash
php artisan test
./vendor/bin/pint --test
npm run build
```

Browser AR requires HTTPS outside localhost. Android should be checked on a supported ARCore device, and Quick Look on a physical iPhone/iPad with a valid USDZ upload. Desktop browsers retain camera controls when AR is unavailable.
