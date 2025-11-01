<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome!</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            display: grid;
            place-items: center;
            min-height: 80vh;
            text-align: center;
        }
        .link-button {
            display: inline-block;
            padding: 12px 24px;
            font-size: 1.2rem;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div>
        <h1>Welcome!</h1>
        <p>Please register to continue.</p>
        <br>

        <a href="{{ route('register') }}" class="link-button">
            Register Now
        </a>
    </div>
</body>
</html>