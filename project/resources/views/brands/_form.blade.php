<div class="form-group">
    <label for="name">Brand Name</label>

    <input type="text" name="name" id="name"
        value="{{ old('name', $brand->name) }}"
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
        rows="3">{{ old('description', $brand->description) }}</textarea>

    @error('description')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<button type="submit" class="btn btn-success">Save Brand</button>

<a href="{{ route('brands.index') }}" class="btn btn-secondary">
    Cancel
</a>