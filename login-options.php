<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Select Login Type - Smart Waste</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #d9fbe5, #effff5);
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(90deg, #087f5b, #20c997);
            padding: 20px 70px;
        }

        .logo {
            color: white;
            font-size: 26px;
            font-weight: bold;
        }

        .container {
            text-align: center;
            padding: 70px 20px;
        }

        .container h1 {
            color: #087f5b;
            font-size: 40px;
            margin-bottom: 15px;
        }

        .container p {
            font-size: 20px;
            margin-bottom: 40px;
        }

        .login-options {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .login-card {
            width: 280px;
            padding: 35px 25px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            transition: 0.3s;
        }

        .login-card:hover {
            transform: translateY(-8px);
        }

        .login-card .icon {
            font-size: 60px;
            margin-bottom: 15px;
        }

        .login-card h2 {
            color: #087f5b;
            margin-bottom: 15px;
        }

        .login-card p {
            font-size: 16px;
            margin-bottom: 25px;
        }

        .login-card a {
            display: inline-block;
            padding: 12px 30px;
            background: #087f5b;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
        }

        .login-card a:hover {
            background: #065f45;
        }

        .back-btn {
            display: inline-block;
            margin-top: 40px;
            color: #087f5b;
            text-decoration: none;
            font-weight: bold;
            font-size: 18px;
        }

    </style>

</head>

<body>


    <div class="navbar">

        <div class="logo">
            ♻️ Smart Waste
        </div>

    </div>


    <div class="container">

        <h1>
            Select Login Type
        </h1>

        <p>
            Please select your account type to continue
        </p>


        <div class="login-options">


            <!-- Admin -->

            <div class="login-card">

                <div class="icon">
                    👨‍💼
                </div>

                <h2>
                    Admin
                </h2>

                <p>
                    Login to manage users, waste requests,
                    and the complete system.
                </p>

                <a href="login.php?type=admin">
                    Admin Login
                </a>

            </div>


            <!-- Normal User -->

            <div class="login-card">

                <div class="icon">
                    👤
                </div>

                <h2>
                    User
                </h2>

                <p>
                    Login to request waste collection
                    and track your requests.
                </p>

                <a href="login.php?type=user">
                    User Login
                </a>

            </div>


            <!-- Test User -->

            <div class="login-card">

                <div class="icon">
                    🧪
                </div>

                <h2>
                    Test User
                </h2>

                <p>
                    Login using the test user account
                    for project demonstration.
                </p>

                <a href="login.php?type=testuser">
                    Test User Login
                </a>

            </div>


        </div>


        <a href="index.php" class="back-btn">
            ← Back to Home
        </a>

    </div>


</body>

</html>