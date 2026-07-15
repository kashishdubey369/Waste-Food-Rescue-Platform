<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NGO Partners</title>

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
            padding: 60px 20px;
            text-align: center;
        }

        /* Search Box */

        .search-box {
            max-width: 500px;
            margin: auto;
        }

        /* NGO Cards */

        .ngo-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .ngo-card:hover {
            transform: translateY(-8px);
        }

        .ngo-card img {
            height: 220px;
            object-fit: cover;
        }

        /* Badge */

        .city-badge {
            background: #198754;
        }

        /* Mobile */

        @media(max-width:768px) {

            .page-header h1 {
                font-size: 2rem;
            }

        }
    </style>
</head>

<body>

    <?php include "partials/navbar.php"; ?>

    <!-- Header -->

    <section class="page-header">
        <h1>Our NGO Partners</h1>
        <p>Trusted organizations helping distribute food to those in need.</p>
    </section>

    <!-- Search -->

    <section class="py-4">
        <div class="container">

            <div class="search-box">

                <input type="text" id="searchInput" class="form-control form-control-lg"
                    placeholder="Search NGO or City">

            </div>

        </div>
    </section>

    <!-- NGO Cards -->

    <section class="pb-5">
        <div class="container">

            <div class="row g-4" id="ngoContainer">

                <!-- NGO 1 -->

                <div class="col-md-4 ngo-item">

                    <div class="card ngo-card h-100">

                        <img src="images/ngo1.jpg" class="card-img-top" alt="NGO">

                        <div class="card-body">

                            <h4>Helping Hands Foundation</h4>

                            <span class="badge city-badge mb-3">
                                Mumbai
                            </span>

                            <p>
                                Providing meals and support to
                                underprivileged families.
                            </p>

                            <p>
                                📞 +91 98765 43210
                            </p>

                            <p>
                                🕒 9 AM - 7 PM
                            </p>

                            <button class="btn btn-success w-100">

                                View Details

                            </button>

                        </div>

                    </div>

                </div>

                <!-- NGO 2 -->

                <div class="col-md-4 ngo-item">

                    <div class="card ngo-card h-100">

                        <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c" class="card-img-top">

                        <div class="card-body">

                            <h4>Food For All</h4>

                            <span class="badge city-badge mb-3">
                                Pune
                            </span>

                            <p>
                                Collecting surplus food and distributing
                                it to shelters.
                            </p>

                            <p>
                                📞 +91 91234 56789
                            </p>

                            <p>
                                🕒 8 AM - 8 PM
                            </p>

                            <button class="btn btn-success w-100">

                                View Details

                            </button>

                        </div>

                    </div>

                </div>

                <!-- NGO 3 -->

                <div class="col-md-4 ngo-item">

                    <div class="card ngo-card h-100">

                        <img src="images/ngo2.jpg" class="card-img-top" alt="NGO">

                        <div class="card-body">

                            <h4>Care & Share Trust</h4>

                            <span class="badge city-badge mb-3">
                                Nashik
                            </span>

                            <p>
                                Helping food reach needy communities
                                quickly and safely.
                            </p>

                            <p>
                                📞 +91 99887 77665
                            </p>

                            <p>
                                🕒 10 AM - 6 PM
                            </p>

                            <button class="btn btn-success w-100">

                                View Details

                            </button>

                        </div>

                    </div>

                </div>

                <!-- NGO 4 -->

                <div class="col-md-4 ngo-item">

                    <div class="card ngo-card h-100">

                        <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac" class="card-img-top">

                        <div class="card-body">

                            <h4>Hope Foundation</h4>

                            <span class="badge city-badge mb-3">
                                Thane
                            </span>

                            <p>
                                Working with volunteers to fight hunger.
                            </p>

                            <p>
                                📞 +91 90123 45678
                            </p>

                            <p>
                                🕒 9 AM - 5 PM
                            </p>

                            <button class="btn btn-success w-100">

                                View Details

                            </button>

                        </div>

                    </div>

                </div>

                <!-- NGO 5 -->

                <div class="col-md-4 ngo-item">

                    <div class="card ngo-card h-100">

                        <img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a" class="card-img-top">

                        <div class="card-body">

                            <h4>Smile Together NGO</h4>

                            <span class="badge city-badge mb-3">
                                Nagpur
                            </span>

                            <p>
                                Distributing food and essentials to needy families.
                            </p>

                            <p>
                                📞 +91 90909 12345
                            </p>

                            <p>
                                🕒 8 AM - 6 PM
                            </p>

                            <button class="btn btn-success w-100">

                                View Details

                            </button>

                        </div>

                    </div>

                </div>

                <!-- NGO 6 -->

                <div class="col-md-4 ngo-item">

                    <div class="card ngo-card h-100">

                        <img src="https://images.unsplash.com/photo-1517486808906-6ca8b3f04846" class="card-img-top">

                        <div class="card-body">

                            <h4>Feed The Future</h4>

                            <span class="badge city-badge mb-3">
                                Aurangabad
                            </span>

                            <p>
                                Reducing food waste through community partnerships.
                            </p>

                            <p>
                                📞 +91 98700 11122
                            </p>

                            <p>
                                🕒 9 AM - 8 PM
                            </p>

                            <button class="btn btn-success w-100">

                                View Details

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>

     <!-- Footer -->
    <footer class="bg-dark text-white text-center p-3">
        © 2026 Food Waste Rescue. All Rights Reserved.
    </footer>

    <script>

        /* NGO Search */

        const searchInput =
            document.getElementById("searchInput");

        searchInput.addEventListener("keyup", function () {

            let filter =
                this.value.toLowerCase();

            let cards =
                document.querySelectorAll(".ngo-item");

            cards.forEach(card => {

                let text =
                    card.innerText.toLowerCase();

                card.style.display =
                    text.includes(filter)
                        ? "block"
                        : "none";

            });

        });

    </script>

</body>

</html>