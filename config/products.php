<?php

return [
    'disk' => env('PRODUCT_MEDIA_DISK', 'public'),
    'max_model_size_kb' => (int) env('PRODUCT_MODEL_MAX_SIZE_KB', 51200),
    'max_thumbnail_size_kb' => (int) env('PRODUCT_THUMBNAIL_MAX_SIZE_KB', 5120),
];
