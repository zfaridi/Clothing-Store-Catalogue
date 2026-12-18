@if(in_array($product->id, session('wishlist', []), true))

    <form action="{{ route('wishlist.destroy', $product->id) }}"
          method="POST" class="d-inline">

        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-sm btn-dark">
            Remove from Wishlist
        </button>

    </form>

@else

    <form action="{{ route('wishlist.store', $product->id) }}"
          method="POST" class="d-inline">

        @csrf

        <button type="submit" class="btn btn-sm btn-outline-dark">
            Add to Wishlist
        </button>

    </form>

@endif