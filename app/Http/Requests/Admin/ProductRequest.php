<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-products') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('products')->ignore($this->route('product'))],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'image' => ['nullable', File::image()->max(config('products.max_thumbnail_size_kb'))],
            'model_glb' => ['nullable', File::types(['glb'])->max(config('products.max_model_size_kb'))],
            'model_usdz' => ['nullable', File::types(['usdz'])->max(config('products.max_model_size_kb'))],
            'model_thumbnail' => ['nullable', File::image()->max(config('products.max_thumbnail_size_kb'))],
            'model_scale' => ['required', 'numeric', 'between:0.2,5'],
            'model_enabled' => ['nullable', 'boolean'],
            'remove_image' => ['nullable', 'boolean'],
            'remove_model_glb' => ['nullable', 'boolean'],
            'remove_model_usdz' => ['nullable', 'boolean'],
            'remove_model_thumbnail' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'model_glb.mimes' => 'The GLB model must be a valid binary glTF (.glb) file.',
            'model_usdz.mimes' => 'The iOS model must be a valid USDZ (.usdz) file.',
        ];
    }
}
