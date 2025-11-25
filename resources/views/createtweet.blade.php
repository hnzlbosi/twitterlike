<!DOCTYPE html>
<html>
<head>
    <title>Create Tweet</title>
    <style>
        body { 
            font-family: 'Poppins', sans-serif;
            background: #210635;  /* Dark purple background like homepage */
            padding: 40px 10px;
            margin: 0;
        }

        /* Centered Card */
        .container { 
            width: 100%;
            max-width: 550px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.08); /* translucent purple */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 30px;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 6px 25px rgba(0,0,0,0.4);
            color: #F5D5E0;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            font-size: 22px;
            font-weight: 600;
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

        /* Tweet Button */
        button {
            width: 60%;
            padding: 12px 0;
            background: #7B337E; /* purple button */
            color: white;
            font-size: 15px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 600;
        }

        button:hover {
            background: #6667AB;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Write Your Thoughts</h2>

    <form action="{{ route('tweet.store') }}" method="POST">
        @csrf
        <textarea name="content" placeholder="What's happening?" maxlength="280" required></textarea>
        <button type="submit">POST</button>
    </form>
</div>

</body>
</html>
