<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us - Food Rescue</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/theme.css">

    <style>
        body {
            background: #f8f9fa;
        }

        /* Header */

        .page-header {
            background: #198754;
            color: white;
            padding: 80px 20px;
            text-align: center;
        }

        /* Sections */

        .section-padding {
            padding: 80px 0;
        }

        /* Cards */

        .info-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .1);
            transition: .3s;
        }

        .info-card:hover {
            transform: translateY(-8px);
        }

        /* Impact */

        .impact {
            background: #198754;
            color: white;
        }

        .impact h2 {
            font-size: 3rem;
            font-weight: bold;
        }

        /* Team */

        .team-img {
            height: 250px;
            object-fit: cover;
        }

        /* CTA */

        .cta {
            background: #198754;
            color: white;
        }

        @media(max-width:768px) {

            .page-header h1 {
                font-size: 2rem;
            }

            .impact h2 {
                font-size: 2rem;
            }

        }
    </style>
</head>

<body>

    <?php include "partials/navbar.php"; ?>

    <!-- Header -->

    <section class="page-header">
        <h1>About Food Rescue</h1>
        <p>Together we can reduce food waste and fight hunger.</p>
    </section>

    <!-- Mission -->

    <section class="section-padding">
        <div class="container">

            <div class="row align-items-center">

                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c"
                        class="img-fluid rounded shadow" alt="">
                </div>

                <div class="col-md-6 mt-4 mt-md-0">

                    <h2>Our Mission</h2>

                    <p>
                        Our mission is to connect food donors with NGOs and
                        ensure surplus food reaches people who need it most.
                        By reducing food waste, we create a more sustainable
                        and caring community.
                    </p>

                </div>

            </div>

        </div>
    </section>

    <!-- Vision -->

    <section class="section-padding bg-light">
        <div class="container">

            <div class="row align-items-center">

                <div class="col-md-6 order-2 order-md-1">

                    <h2>Our Vision</h2>

                    <p>
                        We envision a world where no edible food goes to waste
                        while millions suffer from hunger. Through technology,
                        community support, and NGO partnerships, we aim to
                        build a hunger-free future.
                    </p>

                </div>

                <div class="col-md-6 order-1 order-md-2 mb-4 mb-md-0">

                    <img src="https://images.unsplash.com/photo-1593113630400-ea4288922497"
                        class="img-fluid rounded shadow" alt="">

                </div>

            </div>

        </div>
    </section>

    <!-- Impact -->

    <section class="impact py-5">

        <div class="container">

            <div class="text-center mb-5">
                <h1>Our Impact</h1>
            </div>

            <div class="row text-center">

                <div class="col-md-3 mb-4">
                    <h2>500+</h2>
                    <p>Food Donors</p>
                </div>

                <div class="col-md-3 mb-4">
                    <h2>120+</h2>
                    <p>NGO Partners</p>
                </div>

                <div class="col-md-3 mb-4">
                    <h2>5000+</h2>
                    <p>Meals Served</p>
                </div>

                <div class="col-md-3 mb-4">
                    <h2>15+</h2>
                    <p>Cities Covered</p>
                </div>

            </div>

        </div>

    </section>

    <!-- Why Choose Us -->

    <section class="section-padding">

        <div class="container">

            <div class="text-center mb-5">
                <h1>Why Choose Us?</h1>
            </div>

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="card info-card p-4 h-100">

                        <h4>🌱 Reduce Waste</h4>

                        <p>
                            Prevent good food from ending up in landfills.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card info-card p-4 h-100">

                        <h4>❤️ Fight Hunger</h4>

                        <p>
                            Help provide meals to families in need.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card info-card p-4 h-100">

                        <h4>🤝 Trusted NGOs</h4>

                        <p>
                            Partnered with reliable NGOs across cities.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- Team -->

    <section class="section-padding bg-light">

        <div class="container">

            <div class="text-center mb-5">
                <h1>Meet Our Team</h1>
            </div>

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="card info-card">

                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330"
                            class="card-img-top team-img">

                        <div class="card-body text-center">

                            <h4>Priya Sharma</h4>

                            <p>Founder</p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card info-card">

                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e"
                            class="card-img-top team-img">

                        <div class="card-body text-center">

                            <h4>Rahul Verma</h4>

                            <p>Operations Head</p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card info-card">

                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80"
                            class="card-img-top team-img">

                        <div class="card-body text-center">

                            <h4>Anjali Patel</h4>

                            <p>NGO Coordinator</p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- CTA -->

    <section class="cta text-center py-5">

        <h2>Join Our Mission Today</h2>

        <p>
            Donate food and help create a hunger-free future.
        </p>

        <a href="donate.php" class="btn btn-light btn-lg">

            Donate Now

        </a>

    </section>

     <!-- Footer -->
    <footer class="bg-dark text-white text-center p-3">
        © 2026 Food Waste Rescue. All Rights Reserved.
    </footer>

</body>

</html>