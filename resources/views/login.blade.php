<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .top {
            padding: 60px 24px 24px;
            text-align: center;
        }

        .top img {
            width: 124px;
            margin-bottom: 18px;
        }

        .top h1 {
            margin: 0;
            font-size: 38px;
            letter-spacing: 1px;
        }

        .top p {
            margin: 12px auto 0;
            color: #ffdd59;
            font-size: 18px;
            max-width: 280px;
        }

        .card {
            background: #ece8c9;
            border-top-left-radius: 220px;
            border-top-right-radius: 220px;
            padding: 48px 24px 32px;
            box-sizing: border-box;
            min-height: calc(100vh - 180px);
        }

        .card h1 {
            margin: 0 0 30px;
            font-size: 32px;
            color: #8b0000;
            letter-spacing: 1px;
        }

        .field {
            width: 100%;
            max-width: 340px;
            margin: 0 auto 18px;
            text-align: left;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            color: #8b0000;
            font-weight: 700;
            letter-spacing: 0.4px;
            font-size: 14px;
        }

        .field input {
            width: 100%;
            border: none;
            outline: none;
            padding: 16px 18px;
            border-radius: 14px;
            background: #ddd;
            font-size: 16px;
            box-sizing: border-box;
        }

        .btn-primary {
            display: inline-block;
            margin-top: 20px;
            background: #e51c23;
            color: #ffeb6a;
            border-radius: 30px;
            padding: 16px 48px;
            text-decoration: none;
            font-weight: 700;
            border: none;
            cursor: pointer;
            width: 100%;
            max-width: 340px;
        }

        .btn-primary:hover {
            opacity: 0.95;
        }
    </style>
</head>
<body>

<div class="page">
    <div class="top">
        <img src="https://cdn-icons-png.flaticon.com/512/3075/3075977.png" alt="Kedai Tadashi Logo">

        <h1>KEDAI TADASHI</h1>
        <p>Pedas Nampoll Bikin Nagihh</p>
    </div>

    <div class="card">
        <h1>LOGIN</h1>

        <form action="/menu">
            <div class="field">
                <label for="email">EMAIL</label>
                <input id="email" type="email" placeholder="Email">
            </div>

            <div class="field">
                <label for="password">PASSWORD</label>
                <input id="password" type="password" placeholder="Password">
            </div>

            <button type="submit" class="btn-primary">LOGIN</button>
        </form>
    </div>
</div>

</body>
</html>