<x-header></x-header>

<title>Deal Hut - Home</title>
@section ('title', 'Your Cart')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="css/cart.css">

<div class="cart-container">
  <!-- Cart Items -->
  <div class="cart-items">
    <h2>Your Cart <i class="fa-solid fa-cart-shopping"></i></h2>

    @if(empty($cart))
      <div class="empty">
        <h3>Your cart is empty</h3>
        <a href="{{ url('/') }}" class="checkout-btn">Continue Shopping</a>
      </div>
    @else
      <form method="post" action="{{ route('cart.update') }}" id="cart-form">
        @csrf
        @foreach($cart as $id => $item)
        <div class="cart-item" id="item_{{ $id }}">
          @php
            $images = explode(',', $item['image']);
          @endphp
          <img src="{{ asset('images/' . trim($images[0])) }}" alt="Product">
          <div class="item-details">
            <h4>{{ $item['name'] }}</h4>
            <p>₹{{ number_format($item['price'],2) }}</p>
          </div>
          <div class="item-actions">
            <button type="button" class="qty-btn minus" onclick="adjustQty({{ $id }}, -1)">-</button>
            <input type="number" name="qty[{{ $id }}]" id="qty_{{ $id }}" 
                   value="{{ $item['quantity'] }}" readonly 
                   style="border:none;text-align:right;width:40px;background:#f5f5f5;">
            <button type="button" class="qty-btn plus" onclick="adjustQty({{ $id }}, 1)">+</button>
            <span id="price_{{ $id }}" data-unit="{{ $item['price'] }}">
              ₹{{ $item['price'] * $item['quantity'] }}
            </span>
            <a href="{{ route('cart.remove', $id) }}" class="remove-btn" style="margin-left:10px;color:red;">
              <i class="fa fa-trash"></i>
            </a>
          </div>
        </div>
        @endforeach

        <button type="submit" name="update_qty" class="checkout-btn" style="margin-top:20px;">
          <i class="fa-solid fa-pen-to-square"></i> Update Cart
        </button>
      </form>
    @endif
  </div>

  <!-- Cart Summary -->
  @if(!empty($cart))
  <div class="cart-summary" id="cart-summary">
    <h3><i class="fa-solid fa-list-check"></i> Order Summary </h3>
    <div class="summary-line"><span>Subtotal</span><span id="summary-subtotal">₹{{ $totals['subtotal'] }}</span></div>
    <div class="summary-line"><span>Discount</span><span id="summary-discount">- ₹{{ $totals['discount'] }}</span></div>
    <div class="summary-line">
      <span>Shipping</span>
      <span id="summary-shipping">{{ $totals['shipping'] == 0 ? 'Free' : '₹'.$totals['shipping'] }}</span>
    </div>
    <hr>
    <div class="summary-line"><strong>Total</strong><strong id="summary-total">₹{{ $totals['total'] }}</strong></div>
    <a href="{{ url('checkout') }}" class="checkout-btn">
      <i class="fa-solid fa-credit-card"></i> Proceed to Checkout
    </a>
  </div>
  @endif
</div>

<script>
let cartItems = @json($cart);

function calculateTotals() {
    let subtotal = 0;
    for (let key in cartItems) {
        subtotal += cartItems[key].price * cartItems[key].quantity;
    }
    let discount = subtotal > 2000 ? 200 : 0;
    let shipping = subtotal > 1000 ? 0 : 100;
    let total = subtotal - discount + shipping;

    document.getElementById('summary-subtotal').textContent = '₹' + subtotal;
    document.getElementById('summary-discount').textContent = '- ₹' + discount;
    document.getElementById('summary-shipping').textContent = shipping == 0 ? 'Free' : '₹' + shipping;
    document.getElementById('summary-total').textContent = '₹' + total;
}

function adjustQty(id, change) {
    if (!cartItems[id]) return;
    cartItems[id].quantity += change;

    if (cartItems[id].quantity <= 0) {
        delete cartItems[id];
        const el = document.getElementById('item_' + id);
        if (el) el.remove();
    } else {
        const input = document.getElementById('qty_' + id);
        input.value = cartItems[id].quantity;
        const priceSpan = document.getElementById('price_' + id);
        const unitPrice = parseFloat(priceSpan.dataset.unit);
        priceSpan.textContent = '₹' + (unitPrice * cartItems[id].quantity);
    }

    calculateTotals();
}
</script>