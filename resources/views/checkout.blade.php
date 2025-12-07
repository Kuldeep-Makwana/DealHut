<x-header></x-header>

@section ('title', 'Checkout')

<link rel="stylesheet" href="css/checkout.css">

@if (session('order_success'))
<div id="toast" class="toast show">✅ Thank you for your order!</div>
@endif

<div class="checkout-container">
  <h2>Checkout</h2>
  <div class="checkout-grid">

    <!-- Billing -->
    <div class="billing">
      <h3><i class="fa-solid fa-user"></i> Billing Details</h3>
      <form action="{{ route('checkout.place') }}" method="POST" id="checkout-form">
        @csrf
        <div class="form-grid">
          <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" required>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
          </div>
        </div>

        <div class="form-grid">
          <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" required>
          </div>
          <div class="form-group">
            <label>ZIP Code</label>
            <input type="text" name="zip" required>
          </div>
        </div>

        <div class="form-group">
          <label>Address</label>
          <textarea name="address" required></textarea>
        </div>

        <div class="form-group">
          <label>City</label>
          <input type="text" name="city" required>
        </div>

        <div class="form-group">
          <label>Payment Method</label>
          <div class="payment-options">
              <label><input type="radio" name="payment" value="cod" required> Cash on Delivery</label>
              <label><input type="radio" name="payment" value="card"> Credit/Debit Card</label>
              <label><input type="radio" name="payment" value="upi"> UPI</label>
          </div>
        </div>

        <button type="submit" class="checkout-btn">
          <i class="fa-solid fa-bag-shopping"></i> Place Order
        </button>
      </form>
    </div>

    <!-- Order Summary -->
    <div class="order-summary">
      <h3><i class="fa-solid fa-list-check"></i> Order Summary</h3>
      @foreach ($cartItems as $id => $item)
        <div class="summary-item">
          <span>{{ $item['name'] }} (x{{ $item['quantity'] }})</span>
          <span>₹{{ $item['price'] * $item['quantity'] }}</span>
        </div>
      @endforeach
      <hr>
      <div class="summary-line"><span>Subtotal</span><span>₹{{ $totals['subtotal'] }}</span></div>
      <div class="summary-line"><span>Discount</span><span>- ₹{{ $totals['discount'] }}</span></div>
      <div class="summary-line"><span>Shipping</span><span>{{ $totals['shipping'] == 0 ? 'Free' : '₹'.$totals['shipping'] }}</span></div>
      <hr>
      <div class="summary-line total"><strong>Total</strong><strong>₹{{ $totals['total'] }}</strong></div>
    </div>
  </div>
</div>

<style>
.toast {
  visibility: hidden;
  min-width: 250px;
  background-color: #16a34a;
  color: #fff;
  text-align: center;
  border-radius: 8px;
  padding: 14px;
  position: fixed;
  z-index: 9999;
  left: 50%;
  top: 20px;
  transform: translateX(-50%);
  font-size: 16px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  opacity: 0;
  transition: opacity 0.5s, top 0.5s;
}
.toast.show {
  visibility: visible;
  opacity: 1;
  top: 40px;
}
</style>
