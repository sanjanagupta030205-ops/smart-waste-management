<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Select Login Type - Smart Waste Management</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {

            min-height: 100vh;

            background: linear-gradient(
                135deg,
                #d8f3dc,
                #b7e4c7
            );

            padding: 50px 20px;

        }

        .container {

            max-width: 1450px;

            margin: auto;

            text-align: center;

        }

        .title {

            color: #087f5b;

            font-size: 48px;

            margin-bottom: 15px;

        }

        .subtitle {

            font-size: 24px;

            margin-bottom: 45px;

            color: #222;

        }

        .roles {

            display: grid;

            grid-template-columns: repeat(4, 1fr);

            gap: 30px;

        }

        .role-card {

            background: white;

            padding: 45px 30px;

            border-radius: 25px;

            box-shadow: 0 10px 25px rgba(0,0,0,0.15);

            transition: 0.3s;

            min-height: 405px;

            display: flex;

            flex-direction: column;

            justify-content: space-between;

        }

        .role-card:hover {

            transform: translateY(-10px);

            box-shadow: 0 15px 30px rgba(0,0,0,0.22);

        }

        .role-icon {

            font-size: 75px;

            margin-bottom: 20px;

        }

        .role-card h2 {

            color: #087f5b;

            font-size: 30px;

            margin-bottom: 20px;

        }

        .role-card p {

            font-size: 17px;

            line-height: 1.5;

            color: #333;

            min-height: 55px;

            margin-bottom: 25px;

        }

        .role-card a {

            display: block;

            padding: 16px;

            color: white;

            text-decoration: none;

            border-radius: 12px;

            font-size: 18px;

            font-weight: bold;

            transition: 0.3s;

        }

        /* ADMIN */

        .admin-card {

            border-top: 7px solid #e8590c;

        }

        .admin-card a {

            background: #e8590c;

        }

        .admin-card a:hover {

            background: #c2410c;

        }

        /* USER */

        .user-card {

            border-top: 7px solid #087f5b;

        }

        .user-card a {

            background: #087f5b;

        }

        .user-card a:hover {

            background: #056b4d;

        }

        /* TEST USER */

        .test-card {

            border-top: 7px solid #1971c2;

        }

        .test-card a {

            background: #1971c2;

        }

        .test-card a:hover {

            background: #155a9c;

        }

        /* COLLECTOR */

        .collector-card {

            border-top: 7px solid #20c997;

        }

        .collector-card a {

            background: #20c997;

        }

        .collector-card a:hover {

            background: #087f5b;

        }

        .register {

            margin-top: 45px;

            font-size: 20px;

            color: #087f5b;

            font-weight: bold;

        }

        .register a {

            color: #e8590c;

            text-decoration: none;

        }

        .register a:hover {

            text-decoration: underline;

        }

        @media (max-width: 1100px) {

            .roles {

                grid-template-columns: repeat(2, 1fr);

            }

        }

        @media (max-width: 600px) {

            .title {

                font-size: 34px;

            }

            .subtitle {

                font-size: 19px;

            }

            .roles {

                grid-template-columns: 1fr;

            }

        }

    </style>

</head>

<body>

    <div class="container">

        <h1 class="title">

            ♻️ Smart Waste Management

        </h1>

        <p class="subtitle">

            Please select your login type

        </p>


        <div class="roles">


            <!-- ADMIN -->

            <div class="role-card admin-card">

                <div>

                    <div class="role-icon">

                        👑

                    </div>

                    <h2>

                        Admin

                    </h2>

                    <p>

                        Manage users, waste requests and feedback.

                    </p>

                </div>

                <a href="login.php">

                    Login as Admin

                </a>

            </div>


            <!-- USER -->

            <div class="role-card user-card">

                <div>

                    <div class="role-icon">

                        👤

                    </div>

                    <h2>

                        User

                    </h2>

                    <p>

                        Submit and track your waste collection requests.

                    </p>

                </div>

                <a href="login.php">

                    Login as User

                </a>

            </div>


            <!-- TEST USER -->

            <div class="role-card test-card">

                <div>

                    <div class="role-icon">

                        🧪

                    </div>

                    <h2>

                        Test User

                    </h2>

                    <p>

                        Test the Smart Waste Management System.

                    </p>

                </div>

                <a href="login.php">

                    Login as Test User

                </a>

            </div>


            <!-- COLLECTOR -->

            <div class="role-card collector-card">

                <div>

                    <div class="role-icon">

                        🚛

                    </div>

                    <h2>

                        Collector

                    </h2>

                    <p>

                        Collect and manage assigned waste requests.

                    </p>

                </div>

                <a href="login.php">

                    Login as Collector

                </a>

            </div>


        </div>


        <div class="register">

            ✨ Don't have an account?

            <a href="register.php">

                Register here

            </a>

        </div>

    </div>

</body>

</html>