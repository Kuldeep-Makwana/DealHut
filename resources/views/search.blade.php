<x-header></x-header>

@section ('title', 'search')

<link rel="stylesheet" href="css/search.css">

<!-- Filters & Sorting -->
<section class="filters-sort">
  <div class="filters">
    <label for="price">Filter by Price:</label>
    <select id="price">
      <option value="all">All</option>
      <option value="500">Under ₹500</option>
      <option value="500-1000">₹500 - ₹1000</option>
      <option value="1000">₹1000+</option>
    </select>

    <label for="rating">Filter by Rating:</label>
    <select id="rating">
      <option value="all">All</option>
      <option value="4">4★ & above</option>
      <option value="3">3★ & above</option>
    </select>
  </div>

  <div class="sort">
    <label for="sort">Sort by:</label>
    <select id="sort">
      <option value="popularity">Popularity</option>
      <option value="low-high">Price: Low to High</option>
      <option value="high-low">Price: High to Low</option>
      <option value="newest">Newest First</option>
    </select>
  </div>
</section>

<main class="container">
  @if($search)
  @endif

  <section class="products" id="product-list">
    @if($products->count() > 0)
      @foreach($products as $product)
        <div class="product" data-price="{{ $product->price }}" data-rating="4">
          <a href="{{ url('product/' . $product->id) }}">
            @php
              $images = explode(',', $product->image);
            @endphp
            <img src="{{ asset('images/' . trim($images[0])) }}" alt="{{ $product->name }}">
          </a>
          <h4>{{ $product->name }}</h4>
          <p>₹{{ number_format($product->price, 2) }}</p>
          <form action="{{ route('cart.index') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $product->id }}">
            <button type="submit">Add to Cart</button>
          </form>
        </div>
      @endforeach
    @else
      <p>No products found.</p>
    @endif
  </section>
</main>

<script src="js/search.js"></script>
