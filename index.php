<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Smart Waste Collection Management</title>


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {

            font-family: Arial, sans-serif;

            background: #f4f7f6;

            color: #222;

        }


        /* NAVIGATION BAR */

        .navbar {

            background: linear-gradient(
                90deg,
                #087f5b,
                #20c997
            );

            padding: 20px 70px;

            display: flex;

            justify-content: space-between;

            align-items: center;

        }


        .logo {

            color: white;

            font-size: 26px;

            font-weight: bold;

        }


        .nav-buttons a {

            color: white;

            text-decoration: none;

            margin-left: 15px;

            padding: 11px 25px;

            border: 2px solid white;

            border-radius: 25px;

            font-weight: bold;

        }


        .nav-buttons a:hover {

            background: white;

            color: #087f5b;

        }


        /* HERO SECTION */

        .hero {

            min-height: 520px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 60px 10%;

            background: linear-gradient(
                120deg,
                #d9fbe5,
                #effff5
            );

        }


        .hero-content {

            max-width: 650px;

        }


        .hero-content h1 {

            color: #087f5b;

            font-size: 48px;

            margin-bottom: 20px;

            line-height: 1.2;

        }


        .hero-content p {

            font-size: 20px;

            line-height: 1.6;

            margin-bottom: 30px;

        }


        .hero-buttons a {

            display: inline-block;

            text-decoration: none;

            padding: 14px 30px;

            margin-right: 15px;

            border-radius: 30px;

            font-weight: bold;

            font-size: 17px;

        }


        .login-btn {

            background: #087f5b;

            color: white;

        }


        .register-btn {

            background: white;

            color: #087f5b;

            border: 2px solid #087f5b;

        }


        .login-btn:hover {

            background: #056b4c;

        }


        .register-btn:hover {

            background: #087f5b;

            color: white;

        }


        .hero-image {

            font-size: 180px;

        }


        /* FEATURES */

        .features {

            padding: 60px 8%;

            text-align: center;

        }


        .features h2 {

            color: #087f5b;

            font-size: 36px;

            margin-bottom: 40px;

        }


        .feature-container {

            display: flex;

            justify-content: center;

            gap: 25px;

            flex-wrap: wrap;

        }


        .feature-card {

            width: 250px;

            min-height: 250px;

            padding: 30px 20px;

            background: white;

            border-radius: 20px;

            box-shadow: 0 8px 20px rgba(
                0,
                0,
                0,
                0.12
            );

            transition: 0.3s;

        }


        .feature-card:hover {

            transform: translateY(-8px);

        }


        .feature-icon {

            font-size: 55px;

            margin-bottom: 15px;

        }


        .feature-card h3 {

            color: #087f5b;

            margin-bottom: 15px;

            font-size: 22px;

        }


        .feature-card p {

            line-height: 1.5;

            color: #555;

        }


        /* ABOUT SECTION */

        .about {

            padding: 60px 12%;

            text-align: center;

            background: #e8fff3;

        }


        .about h2 {

            color: #087f5b;

            font-size: 35px;

            margin-bottom: 20px;

        }


        .about p {

            max-width: 850px;

            margin: auto;

            font-size: 18px;

            line-height: 1.7;

        }


        /* FOOTER */

        footer {

            background: #087f5b;

            color: white;

            text-align: center;

            padding: 22px;

        }


        /* MOBILE RESPONSIVE */

        @media (max-width: 768px) {


            .navbar {

                padding: 20px;

                flex-direction: column;

                gap: 20px;

            }


            .hero {

                flex-direction: column;

                text-align: center;

                padding: 50px 25px;

            }


            .hero-content h1 {

                font-size: 36px;

            }


            .hero-image {

                font-size: 100px;

                margin-top: 30px;

            }


            .nav-buttons a {

                margin: 5px;

            }

        }

    </style>

</head>


<body>


    <!-- NAVIGATION BAR -->

    <nav class="navbar">


        <div class="logo">

            ♻️ Smart Waste

        </div>


        <div class="nav-buttons">


            <!-- IMPORTANT: LOGIN OPENS LOGIN TYPE SELECTION -->

            <a href="select-role.php">

                Login

            </a>


            <a href="register.php">

                Register

            </a>


        </div>


    </nav>



    <!-- HERO SECTION -->

    <section class="hero">


        <div class="hero-content">


            <h1>

                Smart Waste Collection Management

            </h1>


            <p>

                A smart and efficient web-based system
                for managing waste collection requests.
                Users can submit requests and track their
                collection status easily.

            </p>


            <div class="hero-buttons">


                <!-- IMPORTANT: LOGIN OPENS LOGIN TYPE SELECTION -->

                <a href="select-role.php"
                   class="login-btn">

                    Login

                </a>


                <a href="register.php"
                   class="register-btn">

                    Create Account

                </a>


            </div>


        </div>


        <div class="hero-image">

            ♻️

        </div>


    </section>



    <!-- FEATURES SECTION -->

    <section class="features">


        <h2>

            Key Features

        </h2>


        <div class="feature-container">


            <div class="feature-card">


                <div class="feature-icon">

                    📝

                </div>


                <h3>

                    Easy Request

                </h3>


                <p>

                    Users can easily submit waste
                    collection requests with waste type,
                    quantity, address, and description.

                </p>


            </div>



            <div class="feature-card">


                <div class="feature-icon">

                    📊

                </div>


                <h3>

                    Track Requests

                </h3>


                <p>

                    Users can view and track the status
                    of their waste collection requests.

                </p>


            </div>



            <div class="feature-card">


                <div class="feature-icon">

                    👨‍💼

                </div>


                <h3>

                    Admin Management

                </h3>


                <p>

                    Administrators can manage waste
                    requests and update their status.

                </p>


            </div>



            <div class="feature-card">


                <div class="feature-icon">

                    💬

                </div>


                <h3>

                    User Feedback

                </h3>


                <p>

                    Users can submit feedback to help
                    improve the waste collection system.

                </p>


            </div>


        </div>


    </section>



    <!-- ABOUT SECTION -->

    <section class="about">


        <h2>

            About Our System

        </h2>


        <p>

            Smart Waste Collection Management is a web-based
            application designed to make waste collection
            more organized and efficient. Users can submit
            waste collection requests, while administrators
            can review requests and update their status from
            Pending to Approved and Collected.

        </p>


    </section>



    <!-- FOOTER -->

    <footer>


        <p>

            © 2026 Smart Waste Collection Management System

        </p>


    </footer>


</body>

</html>