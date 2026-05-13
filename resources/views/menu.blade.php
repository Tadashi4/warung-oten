<!DOCTYPE html>
<html>
<head>
    <title>Menu</title>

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
            flex: 1;
            padding: 20px 20px 90px;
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

        .card {
            background: #ece8c9;
            border-radius: 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            margin-bottom: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        .card img {
            width: 100px;
            height: 100px;
            border-radius: 18px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .info {
            flex: 1;
        }

        .info h3 {
            margin: 0 0 10px;
            font-size: 20px;
            color: #8b0000;
        }

        .info .levels {
            margin: 0 0 10px;
            color: #7b2b2b;
            font-size: 14px;
            line-height: 1.6;
        }

        .price-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .price {
            color: #c71a1a;
            font-weight: 800;
            font-size: 16px;
        }

        .add-button {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            border: none;
            background: #e51c23;
            color: #ffeb6a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 6px 14px rgba(0,0,0,0.12);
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

        .nav-icon {
            width: 24px;
            height: 24px;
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
        <div class="section-title"><span>MENU</span></div>

        @foreach($menus as $menu)
<div class="card">
            <img src="{{ $menu->gambar }}" alt="{{ $menu->nama }}">

            <div class="info">
                <h3>{{ $menu->nama }}</h3>
                <p class="levels">Level 0<br>Level 1<br>Level 2<br>Level 3</p>
                <div class="price-row">
                    <span class="price">Rp {{ number_format($menu->harga) }}</span>
                    <button class="add-button">+</button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="bottom-nav">
        <a href="/menu" class="nav-button active">
            <span class="nav-icon">🏠</span>
            <span>Home</span>
        </a>
        <a href="#" class="nav-button">
            <span class="nav-icon">❤️</span>
            <span>Fav</span>
        </a>
        <a href="/cart" class="nav-button">
            <span class="nav-icon">🛒</span>
            <span>Cart</span>
        </a>
    </div>
</div>

</body>
</html>