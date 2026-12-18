<form action="{{ route('products.index') }}" method="GET">

    <div class="bg-light border rounded p-3 mb-4">

        <div class="form-row align-items-end">

            <div class="col-md-4 mb-2 mb-md-0">
                <label for="brand_id" class="small font-weight-bold mb-1">
                    Brand
                </label>

                <select name="brand_id" id="brand_id"
                        class="form-control form-control-sm">

                    <option value="">All Brands</option>

                    @foreach($brands as $id => $name)
                        <option value="{{ $id }}"
                            {{ request('brand_id') == $id ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-4 mb-2 mb-md-0">
                <label for="category_id" class="small font-weight-bold mb-1">
                    Category
                </label>

                <select name="category_id" id="category_id"
                        class="form-control form-control-sm">

                    <option value="">All Categories</option>

                    @foreach($categories as $id => $name)
                        <option value="{{ $id }}"
                            {{ request('category_id') == $id ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-3">
                <label for="sort">Sort By</label>

                <select name="sort" id="sort" class="form-control">

                    <option value="newest">
                        Newest First
                    </option>

                    <option value="name_asc"
                        {{ request('sort') == 'name_asc' ? 'selected' : '' }}>
                        Name A-Z
                    </option>

                    <option value="name_desc"
                        {{ request('sort') == 'name_desc' ? 'selected' : '' }}>
                        Name Z-A
                    </option>

                    <option value="price_asc"
                        {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                        Price Low to High
                    </option>

                    <option value="price_desc"
                        {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                        Price High to Low
                    </option>

                </select>
            </div>

            <div class="col-md-4 d-flex">

                <button type="submit"
                        class="btn btn-sm btn-primary px-3 mr-2">
                    Apply
                </button>

                <a href="{{ route('products.index') }}"
                   class="btn btn-sm btn-outline-secondary px-3">
                    Reset
                </a>

            </div>

        </div>

    </div>

</form>