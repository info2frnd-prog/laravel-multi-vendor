#  Laravel Multi-Vendor Checkout System

A modular and scalable multi-vendor checkout system built with Laravel.  
This project demonstrates splitting a customer's cart into multiple vendor orders — simulating a real-world e-commerce backend.

---

## Features

###  Customer Side
- Register/Login (via Laravel Breeze)
- Add products from multiple vendors to the cart
- View cart grouped by vendor
- Checkout:
  - Validates product stock
  - Splits cart by vendor
  - Creates individual orders + payments
  - Deducts stock
  - Clears cart after checkout

### Admin Side
- View all orders
- Filter orders by:
  - Vendor
  - Customer
  - Status
- View full order details (items, totals, payment status)

### Architecture Highlights
- Service-based structure for Cart & Checkout logic
- Form Requests for validation
- Events & Listeners (`OrderPlaced` event)
- Role-based route restrictions
- Modular folder structure

---

Install Dependencies

composer install
npm install && npm run dev

Setup Environment

cp .env.example .env
php artisan key:generate


env file:

DB_DATABASE=multivendor
DB_USERNAME=root
DB_PASSWORD=

Migrate & Seed Data

php artisan migrate:fresh --seed


This will create:

1 Admin

2 Customers

2 Vendors

6 Products (3 per vendor)

Start Server

php artisan serve


Sample Credentials

| Role       | Email                                                 | Password |
| ---------- | ----------------------------------------------------- | -------- |
| Admin      | [admin@example.com](mailto:admin@example.com)         | password |
| Customer 1 | [customer1@example.com](mailto:customer1@example.com) | password |
| Customer 2 | [customer2@example.com](mailto:customer2@example.com) | password |


