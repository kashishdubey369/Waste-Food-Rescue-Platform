<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Food Waste Rescue</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/theme.css">

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <?php include "partials/navbar.php"; ?>

    <!-- Hero Section -->
    <section class="hero d-flex align-items-center">
        <div class="container text-center">

            <h1 class="display-4 fw-bold">
                Reduce Food Waste,<br>
                Feed Those In Need
            </h1>

            <p class="lead mt-3">
                Connect food donors with NGOs and
                help fight hunger in your community.
            </p>

            <button class="btn btn-success btn-lg mt-3" onclick="window.location.href='donate.php'">
                Donate Now
            </button>

        </div>
    </section>

    <!-- How It Works -->
    <section class="py-5">
        <div class="container">

            <h2 class="text-center mb-5">
                How It Works
            </h2>

            <div class="row text-center">

                <div class="col-md-4">
                    <h1>🍱</h1>
                    <h4>Donate Food</h4>
                    <p>Share surplus food with NGOs.</p>
                </div>

                <div class="col-md-4">
                    <h1>🚚</h1>
                    <h4>NGO Collects</h4>
                    <p>NGOs collect donated food.</p>
                </div>

                <div class="col-md-4">
                    <h1>❤️</h1>
                    <h4>Help People</h4>
                    <p>Food reaches needy families.</p>
                </div>

            </div>
        </div>
    </section>

    <section class="stats py-5">
    <div class="container">
        <div class="row text-center">

            <div class="col-md-3">
                <h2 id="donors">0</h2>
                <p>Active Donors</p>
            </div>

            <div class="col-md-3">
                <h2 id="matches">0</h2>
                <p>Successful Pickups</p>
            </div>

            <div class="col-md-3">
                <h2 id="meals">0</h2>
                <p>Lbs Of Food Listed</p>
            </div>

            <div class="col-md-3">
                <h2 id="cities">0</h2>
                <p>Cities Covered</p>
            </div>

        </div>
    </div>
</section>
    <section class="py-5">
        <div class="container">

            <h2 class="text-center mb-5">
                Why Donate Through Us?
            </h2>

            <div class="row">

                <div class="col-md-4">
                    <div class="card p-4 h-100 shadow">
                        <h4>🌱 Reduce Waste</h4>
                        <p>
                            Prevent good food from ending up in landfills.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-4 h-100 shadow">
                        <h4>❤️ Help Communities</h4>
                        <p>
                            Support families and individuals facing hunger.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-4 h-100 shadow">
                        <h4>🤝 Connect NGOs</h4>
                        <p>
                            Work directly with trusted organizations.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <section class="cta text-center py-5">

        <h2>
            Ready To Make A Difference?
        </h2>

        <p>
            Donate your surplus food today.
        </p>

        <a href="donate.php" class="btn btn-light btn-lg">
    Donate Now
</a>

    </section>

    <section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5">What Our Partners Say</h2>

    <div class="row g-4">

      <div class="col-md-4">
        <div class="card p-4 h-100 shadow">
          <h5>⭐⭐⭐⭐⭐</h5>
          <p>
            Food Rescue helped us distribute over
            500 meals in a single week.
          </p>
          <strong>- Helping Hands Foundation</strong>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card p-4 h-100 shadow">
          <h5>⭐⭐⭐⭐⭐</h5>
          <p>
            The donation process is simple and
            efficient for both donors and NGOs.
          </p>
          <strong>- Food For All</strong>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card p-4 h-100 shadow">
          <h5>⭐⭐⭐⭐⭐</h5>
          <p>
            We were able to reduce food waste and
            help more families.
          </p>
          <strong>- Care & Share Trust</strong>
        </div>
      </div>

    </div>
  </div>
</section>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center p-3">
        © 2026 Food Waste Rescue. All Rights Reserved.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>

function animateCounter(id, target) {

    let count = 0;

    let increment = Math.max(target / 100, 1);

    let counter = document.getElementById(id);

    if (!counter) return;

    let timer = setInterval(() => {

        count += increment;

        if(count >= target){

            counter.innerText = target + (target > 0 ? "+" : "");

            clearInterval(timer);

        } else {

            counter.innerText = Math.floor(count);

        }

    }, 20);

}

window.addEventListener("load", async () => {

    try {
        const res = await fetch("get_stats.php");
        const data = await res.json();

        if (data.success) {
            animateCounter("donors", data.stats.donors);
            animateCounter("matches", data.stats.matches);
            animateCounter("meals", data.stats.meals);
            animateCounter("cities", data.stats.cities);
            return;
        }
    } catch (e) {
        // fall through to zeros below if the API isn't reachable yet
    }

    animateCounter("donors", 0);
    animateCounter("matches", 0);
    animateCounter("meals", 0);
    animateCounter("cities", 0);

});

</script>

</body>

</html>