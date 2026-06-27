# 🎓 Campus Mart - College E-Commerce Website

A complete e-commerce website built for college students to purchase campus-related products like hoodies, t-shirts, stationery, backpacks, and tech accessories.

## Tech Stack

- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **Backend:** PHP
- **Database:** MySQL
- **No frameworks used** — pure, beginner-friendly code

## Features

### Customer Features
- User Registration & Login
- Browse & Search Products
- Filter by Category & Sort by Price/Newest
- Product Detail View with Related Products
- Add to Cart (AJAX-based)
- Cart Management (Update Quantity, Remove)
- Checkout with Delivery Address
- Order History with Status Tracking
- Edit Profile

### Admin Features
- Dashboard with Statistics (Products, Orders, Users, Revenue)
- Product Management (Add, Edit, Delete, Image Upload)
- Order Management (View & Update Status)
- Customer Management (View all registered customers)

## Setup Instructions (XAMPP)

### 1. Install XAMPP
Download and install [XAMPP](https://www.apachefriends.org/) which includes Apache, MySQL, and PHP.

### 2. Copy Project
Copy the entire `campus-mart` folder to:
```
C:\xampp\htdocs\campus-mart
```

### 3. Create Database
1. Start Apache and MySQL from XAMPP Control Panel
2. Open phpMyAdmin: http://localhost/phpmyadmin
3. Click "Import" tab
4. Select the file: `campus-mart/database/campusmart.sql`
5. Click "Go" to run the script

### 4. Configure Database Connection
Open `includes/config.php` and update if needed:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');         // Default XAMPP has no password
define('DB_NAME', 'campusmart');
```

### 5. Access the Website
- **Store:** http://localhost/campus-mart/
- **Admin:** http://localhost/campus-mart/admin/dashboard.php

### Default Admin Login
- **Email:** admin@campusmart.com
- **Password:** admin123

## Project Structure

```
campus-mart/
├── index.php              # Landing page (Home)
├── login.php              # Login page
├── register.php           # Registration page
├── logout.php             # Logout handler
├── products.php           # Products listing with filters
├── product.php            # Single product detail
├── cart.php               # Shopping cart (+ AJAX handler)
├── checkout.php           # Checkout page
├── orders.php             # Order history
├── profile.php            # User profile
├── about.php              # About page
├── contact.php            # Contact page
├── css/
│   ├── style.css          # Global styles & variables
│   ├── navbar.css         # Navbar styles
│   ├── footer.css         # Footer styles
│   ├── forms.css          # Form & checkout styles
│   ├── cards.css          # Cart, orders, product detail
│   └── dashboard.css      # Admin dashboard styles
├── js/
│   ├── main.js            # Main JS (mobile menu, animations)
│   ├── cart.js            # Cart AJAX operations
│   ├── validation.js      # Form validation
│   └── search.js          # Search & filter functionality
├── includes/
│   ├── config.php         # Configuration constants
│   ├── db.php             # Database connection
│   ├── session.php        # Session management
│   ├── auth.php           # Authentication functions
│   ├── functions.php      # Utility functions
│   ├── header.php         # Reusable header component
│   └── footer.php         # Reusable footer component
├── admin/
│   ├── dashboard.php      # Admin dashboard
│   ├── products.php       # Product listing (admin)
│   ├── add-product.php    # Add new product
│   ├── edit-product.php   # Edit product
│   ├── delete-product.php # Delete product
│   ├── orders.php         # Order management
│   └── customers.php      # Customer listing
├── uploads/
│   └── products/          # Uploaded product images
├── images/                # Static images
├── database/
│   └── campusmart.sql     # Database schema + sample data
└── README.md              # This file
```

## Security Features

- ✅ Prepared statements for all SQL queries (prevents SQL injection)
- ✅ Passwords hashed with `password_hash()` and verified with `password_verify()`
- ✅ Input sanitization with `htmlspecialchars()` and `trim()`
- ✅ Session-based authentication
- ✅ Admin pages protected with role-based access control
- ✅ File upload validation (type, size)
- ✅ CSRF prevention through POST method forms

## Color Palette

| Color    | Hex       | Usage          |
|----------|-----------|----------------|
| Primary  | #1E3A8A   | Buttons, links |
| Secondary| #2563EB   | Accents        |
| Accent   | #F59E0B   | CTAs, badges   |
| Background| #F8FAFC  | Page background|
| Text     | #111827   | Body text      |
| Success  | #10B981   | Success states |
| Danger   | #EF4444   | Error states   |

## Credits

Built as a college semester project demonstrating full-stack web development with PHP and MySQL.

---
**Made with ❤️ for students**
