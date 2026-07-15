<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Us - Food Rescue</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/theme.css">

    <style>
        body {
            background: #f8f9fa;
        }

        .page-header {
            background: #198754;
            color: white;
            padding: 80px 20px;
            text-align: center;
        }

        .contact-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .1);
        }

        .info-box {
            background: #198754;
            color: white;
            border-radius: 15px;
            padding: 25px;
            height: 100%;
        }

        .social-links a {
            text-decoration: none;
            color: white;
            font-size: 1.2rem;
            display: block;
            margin-bottom: 10px;
        }

        .faq-section {
            background: white;
        }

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

        <h1>Contact Us</h1>

        <p>
            Have questions? We'd love to hear from you.
        </p>

    </section>

    <!-- Contact Section -->

    <section class="py-5">

        <div class="container">

            <div class="row g-4">

                <!-- Contact Form -->

                <div class="col-lg-8">

                    <div class="contact-card">

                        <h2 class="mb-4">Send Us a Message</h2>

                        <form action="savecontact.php" method="POST" id="contactForm">

  <div class="mb-3">
    <label class="form-label">Full Name</label>
    <input type="text" class="form-control" name="name" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" class="form-control" name="email" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Subject</label>
    <input type="text" class="form-control" name="subject" required>
  </div>

  <div class="mb-4">
    <label class="form-label">Message</label>
    <textarea class="form-control" rows="5" name="message" required></textarea>
  </div>

  <button type="submit" class="btn btn-success w-100">Send Message</button>
</form>


                    </div>

                </div>

                <!-- Contact Info -->

                <div class="col-lg-4">

                    <div class="info-box">

                        <h3>Contact Information</h3>

                        <hr>

                        <p>
                            📍 Mumbai, Maharashtra, India
                        </p>

                        <p>
                            📞 +91 98765 43210
                        </p>

                        <p>
                            📧 foodrescue@gmail.com
                        </p>

                        <p>
                            🕒 Mon - Sat : 9 AM - 7 PM
                        </p>

                        <hr>

                        <h4>Follow Us</h4>

                        <div class="social-links">

                            <a href="#">
                                📘 Facebook
                            </a>

                            <a href="#">
                                📸 Instagram
                            </a>

                            <a href="#">
                                🐦 Twitter
                            </a>

                            <a href="#">
                                💼 LinkedIn
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- FAQ Section -->

    <section class="faq-section py-5">

        <div class="container">

            <h2 class="text-center mb-5">
                Frequently Asked Questions
            </h2>

            <div class="accordion" id="faqAccordion">

                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#faq1">

                            What type of food can I donate?

                        </button>

                    </h2>

                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">

                        <div class="accordion-body">

                            You can donate freshly cooked food,
                            packed food, fruits, vegetables,
                            and bakery items.

                        </div>

                    </div>

                </div>

                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">

                            How quickly will NGOs collect food?

                        </button>

                    </h2>

                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">

                        <div class="accordion-body">

                            Collection time depends on location
                            and food expiry time. Urgent donations
                            are prioritized.

                        </div>

                    </div>

                </div>

                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">

                            Is there any donation fee?

                        </button>

                    </h2>

                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">

                        <div class="accordion-body">

                            No. Food donation through Food Rescue
                            is completely free.

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- Success Modal -->

    <div class="modal fade" id="successModal" tabindex="-1">

        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Message Sent
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    ✅ Thank you for contacting us.

                    We will get back to you soon.

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">

                        OK

                    </button>

                </div>

            </div>

        </div>

    </div>

     <!-- Footer -->
    <footer class="bg-dark text-white text-center p-3">
        © 2026 Food Waste Rescue. All Rights Reserved.
    </footer>

    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        document.getElementById("contactForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch("savecontact.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        const modal = new bootstrap.Modal(document.getElementById("successModal"));
        modal.show();
        this.reset();
    })
    .catch(error => console.error("Error:", error));
});


    </script>

</body>

</html>