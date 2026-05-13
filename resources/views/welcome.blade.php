<!DOCTYPE html>
<html>
<head>
    <title>Kedai Tadashi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Poppins', Arial, sans-serif;
            background: #e51c23;
            color: white;
        }

        .page {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
        }

        .hero {
            width: 100%;
            padding: 72px 24px 0;
            box-sizing: border-box;
            text-align: center;
        }

        .hero img {
            width: 130px;
            max-width: 130px;
            margin: 0 auto 24px;
        }

        .hero h1 {
            margin: 0;
            font-size: 42px;
            letter-spacing: 1px;
            line-height: 1.1;
        }

        .hero p {
            margin: 12px auto 0;
            color: #f5d13d;
            font-size: 20px;
            max-width: 320px;
        }

        .panel {
            width: 100%;
            background: #ece8c9;
            border-top-left-radius: 220px;
            border-top-right-radius: 220px;
            padding: 56px 24px 32px;
            box-sizing: border-box;
            color: #692804;
            text-align: center;
        }

        .panel h2 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            display: inline-block;
            margin-top: 28px;
            background: #e51c23;
            color: #ffeb6a;
            border-radius: 30px;
            padding: 16px 48px;
            text-decoration: none;
            font-weight: 700;
            box-shadow: 0 10px 20px rgba(0,0,0,0.12);
        }
    </style>
</head>
<body>

<div class="page">
    <div class="hero">
        <img src="https://cdn-icons-png.flaticon.com/512/3075/3075977.png" alt="Kedai Tadashi Logo">
        <h1>KEDAI TADASHI</h1>
        <p>Pedas Nampoll Bikin Nagihh</p>
    </div>

    <div class="panel">
        <h2>Yuk order sekarang!!</h2>
        <a href="/login" class="btn-primary">Get Started</a>
    </div>
</div>

</body>
</html>