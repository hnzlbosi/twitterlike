<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | Twitter3</title>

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

        /* Card with blur — no gradient */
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
            box-sizing: border-box;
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
            margin-bottom: 20px;
            font-weight: 600;
            color: #F5D5E0;
        }

        input, select {
            width: 100%;
            padding: 10px;
            height: 40px;
            margin-bottom: 15px;
            border-radius: 10px;

            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);

            color: white;
            font-size: 14px;
            outline: none;
            box-sizing: border-box;
        }

        input::placeholder {
            color: #eee;
        }

        /* Birthdate row */
        .birthdate-selects {
            display: flex;
            gap: 8px;
            margin-bottom: 15px;
        }

        .birthdate-selects select {
            flex: 1;
            background: rgba(255, 255, 255, 0.85);
            color: black;
        }

        .birthdate-selects select option {
            color: black;
        }

        /* SOLID BUTTON (keeping same alignment & size) */
        button {
            width: 60%;
            padding: 10px;
            background: #7B337E; /* solid moon color */
            color: #fff;
            font-size: 14px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
            margin: 0 auto;
            display: block;
        }

        button:hover {
            background: #6667AB;
        }

        .login-link {
            text-align: center;
            margin-top: 12px;
            font-size: 13px;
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
            padding: 8px;
            border-radius: 8px;
            margin-bottom: 12px;
            font-size: 13px;
        }
    </style>
</head>

<body>
    <div class="card">
        <a href="{{ route('home') }}" class="home-arrow">&#8592;</a>

        <h2>Create Your Account</h2>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <input type="text" name="name" placeholder="Name" value="{{ old('name') }}" required>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            <input type="password" name="password" placeholder="Password" required>

            <div class="birthdate-selects">
                <select name="month" required>
                    <option value="" disabled selected>Month</option>
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ old('month') == $m ? 'selected' : '' }}>
                            {{ date('F', mktime(0,0,0,$m,1)) }}
                        </option>
                    @endfor
                </select>

                <select name="day" required>
                    <option value="" disabled selected>Day</option>
                    @for ($d = 1; $d <= 31; $d++)
                        <option value="{{ $d }}" {{ old('day') == $d ? 'selected' : '' }}>
                            {{ $d }}
                        </option>
                    @endfor
                </select>

                <select name="year" required>
                    <option value="" disabled selected>Year</option>
                    @for ($y = date('Y'); $y >= 1900; $y--)
                        <option value="{{ $y }}" {{ old('year') == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>
            </div>

            <button type="submit">Sign Up</button>
        </form>

        <div class="login-link">
            Already have an account? <a href="{{ route('login') }}">Log in</a>
        </div>
    </div>
</body>
</html>
