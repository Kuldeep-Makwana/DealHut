<x-header></x-header>

@section ('title', 'Deal Hut')

<link rel="stylesheet" href="/css/home.css">

<!-- Hero Banner -->
<section class="hero">
  <div class="hero-content">
    <h1>Big Sale on Lightings</h1>
    <p>Flat 30% Off on New Arrivals</p>
    <button onclick="window.location.href='{{ url('products') }}'">Shop Now</button>
  </div>
</section>

<!-- Categories -->
<section class="categories">
  @forelse($categories as $cat)
    <div class="cat-card">
      <img src="{{ asset('../images/' . $cat->name . '.jpg') }}" alt="{{ $cat->name }}">
      <h3>{{ $cat->name }}</h3>
      <p>{{ $cat->description }}</p>
    </div>
  @empty
    <p>No categories found.</p>
  @endforelse
</section>

<!-- Products -->
<h2 class="section-title">Products</h2>
<section class="products">
  @forelse($products as $prod)
    <div class="product">
      <img src="{{ asset('assets/images/' . $prod->image) }}" alt="{{ $prod->name }}">
      <h4>{{ $prod->name }}</h4>
      <p>₹ {{ number_format($prod->price, 2) }}</p>
      <button onclick="window.location.href='{{ url('cart/add/' . $prod->id) }}'">Add to Cart</button>
    </div>
  @empty
    <p>No products found.</p>
  @endforelse
</section>
