<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tweet</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body { 
            font-family: 'Poppins', sans-serif;
            background: #210635; /* Dark purple background */
            padding: 40px 10px;
            margin: 0;
        }

        /* Back link */
        .back-link {
            color: #F5D5E0;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
        }

        /* Centered Glass Card */
        .container {
            width: 100%;
            max-width: 550px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 30px;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 6px 25px rgba(0,0,0,0.4);
            color: #F5D5E0;
        }

        h1 {
            margin-bottom: 20px;
            font-size: 22px;
            font-weight: 600;
            text-align: center;
            color: #F5D5E0;
        }

        textarea {
            width: 100%;
            height: 130px;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.25);
            background: rgba(255,255,255,0.12);
            color: white;
            font-size: 15px;
            resize: none;
            outline: none;
            box-sizing: border-box;
            margin-bottom: 12px;
        }

        textarea::placeholder {
            color: #ddd;
        }

        /* Save Button */
        button {
            width: 60%;
            padding: 12px 0;
            background: #7B337E;
            color: white;
            font-size: 15px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 600;
            display: block;
            margin: 15px auto 0 auto;
        }

        button:hover {
            background: #6667AB;
        }
    </style>
</head>

<body>

    <a href="{{ route('profile') }}" class="back-link">←</a>

    <div class="container">
        <h1>Edit Your Tweet</h1>

        <form action="{{ route('tweet.update', $tweet->id) }}" method="POST">
            @csrf
            @method('PUT')

            <textarea name="content" maxlength="280" required>{{ $tweet->content }}</textarea>

            <button type="submit">DONE</button>
        </form>
    </div>

</body>
</html>
