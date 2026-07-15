# 🍲 Food Rescue

A full-stack web platform that connects food donors with NGOs to reduce food waste and help feed people in need — built as a personal learning project to practice full-stack development (PHP, MySQL, and a real request/approval workflow, not just CRUD).

## What it does

- **Donors** list surplus food (bakery items, cooked meals, produce) with quantity, location, and expiry
- **NGOs** browse available listings and request a pickup
- **Donors** accept or reject requests from their dashboard
- Both sides get **email notifications** at each step (new request, accepted, rejected)
- Listings automatically hide once expired or claimed — no manual cleanup needed

## Features

- Role-based accounts (Donor / NGO) with different permissions enforced server-side
- Live listings page that auto-refreshes and supports search/filter by category and location
- Full CRUD on donations — create, edit, delete your own listings
- Request → Accept/Reject workflow with real email notifications (via SMTP)
- Forgot/reset password flow with secure, time-limited tokens
- Dashboard with live stats pulled from the database (not hardcoded)
- Responsive design with a custom Bootstrap-based theme

## Tech Stack

- **Backend:** PHP (procedural, mysqli with prepared statements)
- **Database:** MySQL
- **Frontend:** HTML, CSS, Bootstrap 5, vanilla JavaScript (fetch/AJAX)
- **Email:** PHPMailer + SMTP

## Screenshots

<img width="1880" height="1037" alt="image" src="https://github.com/user-attachments/assets/03d2d4ce-9999-49c5-867b-3ed956da8a94" />
<img width="1886" height="1017" alt="image" src="https://github.com/user-attachments/assets/185d25b4-ed5a-4feb-8284-d1707ea5fdf9" />


## Local Setup

1. Clone this repo into your `htdocs` folder (XAMPP/WAMP)
2. Import the database schema — see `schema_update.sql` and `schema_update_v2.sql`
3. Update `db.php` with your local MySQL credentials
4. Copy `mail_config.php` and fill in your own SMTP credentials (see comments inside the file)
5. Start Apache + MySQL, visit `http://localhost/food-rescue`

## Project Status

Actively built and improved as a learning project. Not production-hardened — built to practice real-world patterns like role-based access, request workflows, and notifications.

## Author

Built by Kashish Dubey — B.Sc. Computer Science student, aspiring frontend/full-stack developer.
