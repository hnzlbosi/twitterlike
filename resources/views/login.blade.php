<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Twitter3</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        /* SOLID BACKGROUND */
        body {
            background: #210635;
            display: grid;
            place-items: center;
            color: white;
        }

        /* Card (glass effect OK, no gradient) */
        .card {
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);

            padding: 40px 30px;
            width: 420px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.4);
            border: 1px solid rgba(255,255,255,0.15);

            animation: fade 0.7s ease-in-out;
            text-align: center;
            position: relative;
        }

        @keyframes fade {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .home-arrow {
            position: absolute;
            top: 15px;
            left: 15px;
            font-size: 20px;
            color: #F5D5E0;
            text-decoration: none;
            font-weight: 600;
        }

        h2 {
            margin-bottom: 30px;
            font-weight: 600;
            color: #F5D5E0;
        }

        /* Inputs — no gradient */
        input {
            width: 100%;
            padding: 10px;
            height: 40px;
            margin-bottom: 18px;
            border-radius: 10px;

            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255,255,255,0.25);
            color: white;
            font-size: 14px;

            outline: none;
            box-sizing: border-box;
        }

        input::placeholder {
            color: #eee;
        }

        /* SOLID button using palette color */
        .login-btn {
            width: 70%;
            padding: 10px;
            background: #7B337E;    /* solid moon color */
            color: #fff;
            font-size: 14px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
            margin: 0 auto 10px auto;
            display: block;
        }

        /* Slightly lighter color on hover */
        .login-btn:hover {
            background: #6667AB;
        }

        .login-link {
            margin-top: 10px;
            font-size: 14px;
        }

        a {
            color: #F5D5E0;
            text-decoration: none;
            font-weight: 600;
        }

        a:hover {
            text-decoration: underline;
        }

        .error {
            background-color: rgba(255, 0, 0, 0.2);
            color: #ffb3b3;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }

    </style>
</head>

<body>

    <div class="card">

        <a href="{{ route('home') }}" class="home-arrow">&#8592;</a>

        <h2>Login</h2>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" class="login-btn">Login</button>
        </form>

        <div class="login-link">
            Don't have an account? <a href="{{ route('register') }}">Sign up here</a>
        </div>

    </div>

</body>
</html>
