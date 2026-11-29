<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SpaceFlow</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;

            background:
                linear-gradient(
                    135deg,
                    #f7fbfc,
                    #eaf7f6
                );

            font-family: Arial, sans-serif;
        }

        .welcome-box {
            width: 500px;
            text-align: center;

            background: white;
            padding: 50px;

            border-radius: 25px;

            box-shadow:
                0 20px 50px rgba(0, 0, 0, 0.08);
        }

        .logo {
            width: 280px;
            max-width: 100%;
            margin-bottom: 25px;
        }

        h2 {
            color: #0b3558;
            margin-bottom: 10px;
        }

        p {
            color: #777;
            margin-bottom: 30px;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .btn {
            padding: 12px 30px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
        }

        .login {
            background: #078f91;
            color: white;
        }

        .register {
            border: 2px solid #078f91;
            color: #078f91;
        }
    </style>
</head>

<body>

<div class="welcome-box">

    <img
        src="{{ asset('images/SpaceFlow.png') }}"
        class="logo"
        alt="SpaceFlow"
    >

    <h2>Welcome to SpaceFlow</h2>

    <p>
        Center & Space Booking Management System
    </p>

    <div class="buttons">

        <a href="{{ route('login') }}"
           class="btn login">
            Login
        </a>



    </div>

</div>

</body>
</html>
