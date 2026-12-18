<div class="form-group">
    <label for="name">Product Name</label>

    <input type="text" name="name" id="name"
        value="{{ old('name', $product->name) }}"
        class="form-control @error('name') is-invalid @enderror"
        required>

    @error('name')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="description">Description</label>

    <textarea name="description" id="description"
        class="form-control @error('description') is-invalid @enderror"
        rows="3">{{ old('description', $product->description) }}</textarea>

    @error('description')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="price">Price</label>

    <input type="number" name="price" id="price"
        value="{{ old('price', $product->price) }}"
        class="form-control @error('price') is-invalid @enderror"
        step="0.01" min="0" required>

    @error('price')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="size">Size</label>

    <input type="text" name="size" id="size"
        value="{{ old('size', $product->size) }}"
        class="form-control @error('size') is-invalid @enderror"
        required>

    @error('size')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="image">Image</label>

    <input type="file" name="image" id="image"
        class="form-control-file @error('image') is-invalid @enderror"
        accept="image/jpeg,image/png,image/webp">

    @error('image')
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="brand_id">Brand</label>

    <select name="brand_id" id="brand_id"
        class="form-control @error('brand_id') is-invalid @enderror"
        required>

        @foreach($brands as $id => $name)
            <option {{ $id == old('brand_id', $product->brand_id) ? 'selected' : '' }}
                value="{{ $id }}">
                {{ $name }}
            </option>
        @endforeach

    </select>

    @error('brand_id')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="category_id">Category</label>

    <select name="category_id" id="category_id"
        class="form-control @error('category_id') is-invalid @enderror"
        required>

        @foreach($categories as $id => $name)
            <option {{ $id == old('category_id', $product->category_id) ? 'selected' : '' }}
                value="{{ $id }}">
                {{ $name }}
            </option>
        @endforeach

    </select>

    @error('category_id')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<button type="submit" class="btn btn-success">Save Product</button>

<a href="{{ route('products.index') }}" class="btn btn-secondary">
    Cancel
</a>