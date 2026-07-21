@php($editing = isset($product))

@if ($errors->any())
    <div class="validation-summary" role="alert"><strong>Please correct the highlighted fields.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<section class="form-section">
    <div class="form-section__heading"><h2>Product details</h2><p>Core storefront information.</p></div>
    <div class="form-grid">
        <label>Name<input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required>@error('name')<span class="field-error">{{ $message }}</span>@enderror</label>
        <label>Slug<input type="text" name="slug" value="{{ old('slug', $product->slug ?? '') }}" required>@error('slug')<span class="field-error">{{ $message }}</span>@enderror</label>
        <label>Price<input type="number" name="price" min="0" step="0.01" value="{{ old('price', $product->price ?? '0.00') }}" required>@error('price')<span class="field-error">{{ $message }}</span>@enderror</label>
        <label>Product image<input type="file" name="image" accept="image/jpeg,image/png,image/webp">@error('image')<span class="field-error">{{ $message }}</span>@enderror
            @if ($editing && $product->image)<span class="current-file">Current: {{ basename($product->image) }}</span><span class="checkbox"><input type="checkbox" name="remove_image" value="1"> Remove current image</span>@endif
        </label>
        <label class="form-grid__full">Description<textarea name="description" rows="5">{{ old('description', $product->description ?? '') }}</textarea>@error('description')<span class="field-error">{{ $message }}</span>@enderror</label>
    </div>
</section>

<section class="form-section">
    <div class="form-section__heading"><h2>3D Model and AR</h2><p>GLB powers web and Android. USDZ enables Apple Quick Look on iPhone and iPad.</p></div>
    <div class="form-grid">
        <label>GLB model<input type="file" name="model_glb" accept=".glb,model/gltf-binary">@error('model_glb')<span class="field-error">{{ $message }}</span>@enderror
            @if ($editing && $product->model_glb)<span class="current-file">Current: {{ basename($product->model_glb) }}</span><span class="checkbox"><input type="checkbox" name="remove_model_glb" value="1"> Remove current GLB</span>@endif
        </label>
        <label>USDZ model<input type="file" name="model_usdz" accept=".usdz,model/vnd.usdz+zip">@error('model_usdz')<span class="field-error">{{ $message }}</span>@enderror
            @if ($editing && $product->model_usdz)<span class="current-file">Current: {{ basename($product->model_usdz) }}</span><span class="checkbox"><input type="checkbox" name="remove_model_usdz" value="1"> Remove current USDZ</span>@endif
        </label>
        <label>Optional 3D thumbnail<input type="file" name="model_thumbnail" accept="image/jpeg,image/png,image/webp">@error('model_thumbnail')<span class="field-error">{{ $message }}</span>@enderror
            @if ($editing && $product->model_thumbnail)<span class="current-file">Current: {{ basename($product->model_thumbnail) }}</span><span class="checkbox"><input type="checkbox" name="remove_model_thumbnail" value="1"> Remove current thumbnail</span>@endif
        </label>
        <label>Default model scale<input type="number" name="model_scale" min="0.2" max="5" step="0.1" value="{{ old('model_scale', $product->model_scale ?? '1.0') }}" required><span class="field-hint">Between 0.2 and 5.0.</span>@error('model_scale')<span class="field-error">{{ $message }}</span>@enderror</label>
        <label class="checkbox form-grid__full"><input type="checkbox" name="model_enabled" value="1" @checked(old('model_enabled', $product->model_enabled ?? false))> Enable the 3D and AR viewer</label>
        <p class="field-hint form-grid__full">Maximum model size: {{ number_format(config('products.max_model_size_kb') / 1024) }} MB. Maximum thumbnail size: {{ number_format(config('products.max_thumbnail_size_kb') / 1024) }} MB.</p>
    </div>
</section>
