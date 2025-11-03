🛫 Flight Ticket Management System

A simple PHP–MySQL based web project that manages flight bookings, including user and admin panels, seat booking, and fare calculation.

📁 Project Structure
FlightManagementSystem_Full/
│
├── FlightManagementSystem.sql      # Database schema + sample data
├── flight_config.php                # Database connection file
├── flight_search.php                # Flight search and listing page
├── book_flight.php                  # Booking page (confirms bookings)
├── flight_my_bookings.php           # User’s personal bookings view
├── flight_admin_bookings.php        # Admin view of all bookings
└── README.md                        # Documentation (this file)

⚙️ Prerequisites

Before running the project, make sure you have:

XAMPP / WAMP / MAMP installed

PHP 7.4+ or later

MySQL / MariaDB enabled

A web browser (Chrome, Edge, Firefox)

🧩 Setup Instructions
1. Import the Database

Open phpMyAdmin (http://localhost/phpmyadmin)

Click Import

Choose FlightManagementSystem.sql from this folder

Click Go

✅ This creates a database named FlightManagementSystem with sample data:

Admin account:

Username: admin

Password: password (hash for demo only)

User account:

Username: keerthan

Password: password

2. Place Files in Your Server Folder

Copy all files into:

C:\xampp\htdocs\FlightManagementSystem\


Or your server’s root directory (e.g., /var/www/html/FlightManagementSystem on Linux)

3. Update Database Config

Open flight_config.php and update credentials if needed:

$host = 'localhost';
$user = 'root';
$pass = '';       // change if you set a MySQL password
$db   = 'FlightManagementSystem';

4. Run the Application

Start Apache and MySQL in XAMPP, then open in your browser:

🏠 Flight Search Page:
http://localhost/FlightManagementSystem/flight_search.php

✈️ Book a Flight:
From the search results, click Book

📄 My Bookings:
http://localhost/FlightManagementSystem/flight_my_bookings.php

🧑‍💼 Admin Bookings View:
http://localhost/FlightManagementSystem/flight_admin_bookings.php

🧠 Features

✅ Flight Search (by source & destination)
✅ Seat Class selection (Economy, Premium, Business, First)
✅ Dynamic fare calculation
✅ Simple booking confirmation
✅ My Bookings page (for users)
✅ Admin dashboard with all bookings
✅ Preloaded sample data

🔐 Security Notes

This demo version is designed for learning and testing only.
For real deployment:

Use password_hash() and password_verify() properly

Add login authentication checks for all pages

Implement CSRF protection for forms

Use HTTPS and input sanitization

🧰 Future Enhancements

Payment gateway integration (Razorpay / Stripe)

Cancel / Modify booking

Live seat availability (seat map UI)

Email ticket generation using PHPMailer

REST API endpoints for flight data
