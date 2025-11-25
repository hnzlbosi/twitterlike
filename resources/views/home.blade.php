<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            height: 100vh;
            display: grid;
            place-items: center;

            /* REPLACE gradient with solid color */
            background: #210635; 
            color: #F5D5E0;
        }

        .container {
            /* No gradient, solid card color */
            background: #420D4B;
            padding: 40px 30px;
            border-radius: 18px;

            /* Keep blur effect soft */
            box-shadow: 0 8px 30px rgba(0,0,0,0.4);
            text-align: center;
            width: 400px;
            box-sizing: border-box;
        }

        h1 {
            margin-bottom: 30px;
            font-weight: 600;
            color: #F5D5E0;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 12px 0;
            margin-bottom: 15px;
            border-radius: 12px;

            /* SOLID button color */
            background: #7B337E;  
            color: white;
            font-size: 16px;
            text-decoration: none;
            text-align: center;
            font-weight: 600;
            transition: 0.3s;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .btn:hover {
            background: #6667AB; /* Lighter shade from your palette */
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>ThoughtSpace</h1>

        <a href="{{ route('login') }}" class="btn">Login</a>
        <a href="{{ route('register') }}" class="btn">Sign Up</a>
    </div>
</body>
</html>
