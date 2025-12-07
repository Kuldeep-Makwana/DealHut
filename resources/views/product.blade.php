<x-header></x-header>

@section ('title', 'Product')

<link rel="stylesheet" href="/css/product.css">

<style>
.toast {
  visibility: hidden;
  min-width: 250px;
  background-color: #333;
  color: #fff;
  text-align: center;
  border-radius: 8px;
  padding: 16px;
  position: fixed;
  z-index: 9999;
  left: 50%;
  bottom: 30px;
  transform: translateX(-50%);
  font-size: 1rem;
  opacity: 0;
  transition: opacity 0.5s, bottom 0.5s;
}
.toast.show { visibility: visible; opacity: 1; bottom: 50px; }
.toast.success { background-color: #28a745; }
.toast.error { background-color: #dc3545; }
</style>

<main>
  <section class="product-container">
    <div class="gallery">
  @php
    $images = explode(',', $product->image); // Split comma-separated images
  @endphp

  <!-- Show the first image as main -->
  <img src="{{ asset('images/' . trim($images[0])) }}" class="main-img" id="main-img" alt="{{ $product->name }}">

  <div class="thumbnails">
    @foreach ($images as $index => $img)
      <img src="{{ asset('images/' . trim($img)) }}"
           class="{{ $index === 0 ? 'active' : '' }}"
           onclick="changeImage(this)">
    @endforeach
  </div>
</div>


    <div class="details">
      <h1>{{ $product->name }}</h1>
      <p class="price">₹{{ number_format($product->price, 2) }}</p>

      <p class="stock">
        @if ($product->stock > 0)
          In Stock ({{ $product->stock }} left)
        @else
          <span style="color:red;">Out of Stock</span>
        @endif
      </p>

      <div class="buttons">
        @if ($product->stock > 0)
          <form method="POST" action="{{ route('product.addToCart', $product->id) }}">
            @csrf
            <button type="submit" class="add-cart">Add to Cart</button>
                    <button class="buy-now">Buy Now</button>

          </form>
        @endif
      </div>
    </div>
  </section>

  <section class="description">
    <h2>Product Description</h2>
    <p>{!! nl2br(e($product->description)) !!}</p>
  </section>

  <section class="reviews">
    <h2>Customer Reviews</h2>
    <div class="review">
      <strong>Rohan ⭐⭐⭐⭐</strong>
      <p>Great product, good lighting and looks premium!</p>
    </div>
    <div class="review">
      <strong>Anita ⭐⭐⭐⭐⭐</strong>
      <p>Loved it. Perfect for my study table.</p>
    </div>
  </section>

  <section class="related">
    <h2>Related Products</h2>
    <div class="products">
      @if ($related->count())
        @foreach ($related as $r)
          <div class="product">
            <a href="{{ route('product.show', $r->id) }}">
              <img src="{{ asset('../images/' . $r->image) }}" alt="{{ $r->name }}">
            </a>
            <h4>{{ $r->name }}</h4>
            <p>₹{{ number_format($r->price, 2) }}</p>
            <form method="POST" action="{{ route('product.addToCart', $r->id) }}">
              @csrf
              <button type="submit">Add to Cart</button>
            </form>
          </div>
        @endforeach
      @else
        <p>No related products found.</p>
      @endif
    </div>
  </section>
</main>

<div id="toast" class="toast"></div>

<script>
function changeImage(el){
  document.getElementById("main-img").src = el.src;
  document.querySelectorAll(".thumbnails img").forEach(img => img.classList.remove("active"));
  el.classList.add("active");
}

function showToast(message, type="success") {
  var toast = document.getElementById("toast");
  toast.className = "toast " + type;
  toast.textContent = message;
  toast.classList.add("show");
  setTimeout(() => toast.classList.remove("show"), 4000);
}

@if(session('toast') === 'success')
  showToast("Item added to cart successfully!", "success");
@elseif(session('toast') === 'outofstock')
  showToast("Sorry, this product is out of stock.", "error");
@elseif(session('toast') === 'invalid')
  showToast("Invalid product!", "error");
@endif
</script>
