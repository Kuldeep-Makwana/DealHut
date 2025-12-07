<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="/css/style.css">
  <title>@yield('title')</title>
</head>

<header>
  <div class="logo">Deal Hut</div>
  <nav>
    <ul>
      <li><a href="{{ url('/') }}">Home</a></li>
      <li><a href="#">Lighting</a></li>
      <li><a href="#">Gifts</a></li>
      <li><a href="#">Soft Toys</a></li>
      <li><a href="#">About</a></li>
      <li><a href="#">Contact</a></li>
    </ul>
  </nav>
  <div class="icons">
    <!-- Search Bar -->
    <div class="search-bar">
      <form action="{{ url('search') }}" method="GET">
        <input type="text" name="search" placeholder="Search..." required>
        <button type="submit"><i class="fa fa-search"></i></button>
      </form>
    </div>

    <!-- Cart Icon -->
    <a href="{{ url('cart') }}" title="View Cart" class="cart-link">
      <i class="fa fa-shopping-cart"></i>
      @if ($cartCount > 0)
        <span class="cart-count">{{$cartCount}}</span>
      @endif
    </a>

    <!-- User Icon -->
    <a href="{{url ('login')}}" title="User Login">
      <i class="fa fa-user"></i>
    </a>
  </div>
</header>

<body>
