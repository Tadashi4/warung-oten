<!DOCTYPE html>
<html>
<head>
    <title>My Cart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Poppins', Arial, sans-serif;
            background: #e51c23;
            color: #3c0b0b;
        }

        .page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header {
            background: #9b0000;
            padding: 24px 24px 20px;
            border-bottom-left-radius: 40px;
            border-bottom-right-radius: 40px;
            text-align: center;
            color: white;
        }

        .header .logo {
            width: 96px;
            margin-bottom: 14px;
        }

        .header h1 {
            margin: 0;
            font-size: 30px;
            letter-spacing: 0.8px;
        }

        .header p {
            margin: 10px auto 0;
            color: #ffdd59;
            font-size: 16px;
            max-width: 280px;
            line-height: 1.4;
        }

        .content {
            padding: 20px 20px 100px;
            box-sizing: border-box;
        }

        .section-title {
            text-align: center;
            margin-top: 20px;
            margin-bottom: 16px;
        }

        .section-title span {
            display: inline-flex;
            padding: 10px 40px;
            background: #ece8c9;
            color: #8b0000;
            border-radius: 24px;
            font-weight: 700;
            font-size: 16px;
        }

        .cart-item {
            background: #ece8c9;
            border-radius: 24px;
            display: flex;
            gap: 16px;
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            align-items: center;
        }

        .cart-item img {
            width: 90px;
            height: 90px;
            border-radius: 18px;
            object-fit: cover;
        }

        .cart-info {
            flex: 1;
        }

        .cart-info h3 {
            margin: 0 0 8px;
            font-size: 18px;
            color: #8b0000;
        }

        .cart-info p {
            margin: 4px 0;
            color: #6c2a2a;
            font-size: 14px;
        }

        .cart-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
        }

        .qty {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 8px 12px;
            border-radius: 999px;
            box-shadow: inset 0 0 0 1px rgba(0,0,0,0.08);
            color: #8b0000;
            font-weight: 700;
        }

        .remove {
            background: rgba(0,0,0,0.08);
            color: #8b0000;
            border: none;
            border-radius: 12px;
            width: 30px;
            height: 30px;
            cursor: pointer;
        }

        .summary {
            background: #ece8c9;
            border-radius: 24px;
            padding: 18px 18px 24px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            color: #6c2a2a;
        }

        .summary-row.total {
            font-weight: 800;
            color: #8b0000;
            font-size: 18px;
        }

        .checkout {
            display: block;
            margin-top: 14px;
            width: 100%;
            background: #ffeb3b;
            color: #9b0000;
            text-align: center;
            padding: 16px 0;
            border-radius: 24px;
            text-decoration: none;
            font-weight: 800;
            box-shadow: 0 12px 20px rgba(0,0,0,0.12);
        }

        .bottom-nav {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 12px 24px;
            background: #9b0000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top-left-radius: 24px;
            border-top-right-radius: 24px;
            box-shadow: 0 -10px 30px rgba(0,0,0,0.2);
        }

        .nav-button {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            font-size: 12px;
        }

        .nav-button.active {
            color: #ffeb6a;
        }
    </style>
</head>
<body>
<div class="page">
    <div class="header">
        <img class="logo" src="https://cdn-icons-png.flaticon.com/512/3075/3075977.png" alt="Kedai Tadashi Logo">
        <h1>KEDAI TADASHI</h1>
        <p>Pedas Nampoll Bikin Nagihh</p>
    </div>

    <div class="content">
        <div class="section-title"><span>MY CART</span></div>

        @php
            $cartItems = $menus->take(2);
            $subtotal = $cartItems->sum('harga');
            $delivery = 5000;
            $ppn = 4000;
            $total = $subtotal + $delivery + $ppn;
        @endphp

        @foreach($cartItems as $item)
            <div class="cart-item">
                <img src="{{ $item->gambar }}" alt="{{ $item->nama }}">
                <div class="cart-info">
                    <h3>{{ $item->nama }}</h3>
                    <p>LEVEL 0</p>
                    <p>Rp {{ number_format($item->harga) }}</p>
                </div>
                <div class="cart-meta">
                    <button class="remove">×</button>
                    <div class="qty">1</div>
                </div>
            </div>
        @endforeach

        <div class="summary">
            <div class="summary-row">
                <span>Subtotal</span>
                <span>Rp {{ number_format($subtotal) }}</span>
            </div>
            <div class="summary-row">
                <span>Delivery Fee</span>
                <span>Rp {{ number_format($delivery) }}</span>
            </div>
            <div class="summary-row">
                <span>PPN</span>
                <span>Rp {{ number_format($ppn) }}</span>
            </div>
            <div class="summary-row total">
                <span>Total</span>
                <span>Rp {{ number_format($total) }}</span>
            </div>
            <a href="/menu" class="checkout">Checkout (Rp {{ number_format($total) }})</a>
        </div>
    </div>

    <div class="bottom-nav">
        <a href="/menu" class="nav-button">
            <span>🏠</span>
            <span>Home</span>
        </a>
        <a href="#" class="nav-button">
            <span>❤️</span>
            <span>Fav</span>
        </a>
        <a href="/cart" class="nav-button active">
            <span>🛒</span>
            <span>Cart</span>
        </a>
    </div>
</div>
</body>
</html>
