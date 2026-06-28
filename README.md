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

## Setup Instructions (Command Line / XAMPP)

Follow these steps to run the project using the command line:

### 1. Configure the Database Port
Open `includes/config.php` and make sure your MySQL port is correct (default is `3306`):
```php
define('DB_PORT', 3306);
define('DB_PASS', ''); // Set your database password if any
```

### 2. Import the Database Schema
To import the database schema and sample data, open **Command Prompt (cmd)** and run:
```cmd
"C:\xampp\mysql\bin\mysql.exe" -u root -h 127.0.0.1 -P 3306 < "database\campusmart.sql"
```
*(If you have a password set, add `-p` to the command above so it prompts you for your password)*

### 3. Start the PHP Server
Start the built-in PHP server from the project root directory:
```cmd
C:\xampp\php\php.exe -S localhost:8000
```

### 4. Access the Website
Once the server is running, open your browser and navigate to:
- **Storefront:** [http://localhost:8000](http://localhost:8000)
- **Admin Dashboard:** [http://localhost:8000/admin/dashboard.php](http://localhost:8000/admin/dashboard.php)

### Default Admin Login
- **Email:** admin@campusmart.com
- **Password:** admin123

## Setup Instructions (macOS - XAMPP)

### Prerequisites

* Install **XAMPP for macOS**
* Start **Apache** and **MySQL** from the XAMPP Control Panel.

---

### 1. Copy the Project

Copy the project folder into the XAMPP `htdocs` directory:

```bash
/Applications/XAMPP/xamppfiles/htdocs/
```

Example:

```text
/Applications/XAMPP/xamppfiles/htdocs/campus-mart
```

---

### 2. Configure the Database

Open `includes/config.php` and verify the database configuration:

```php
define('DB_HOST', '127.0.0.1');
define('DB_PORT', 3306);
define('DB_NAME', 'campusmart');
define('DB_USER', 'root');
define('DB_PASS', ''); // Enter your MySQL password if you've set one
```

---

### 3. Create the Database

Open Terminal and run:

```bash
/Applications/XAMPP/xamppfiles/bin/mysql -u root -p
```

Create the database:

```sql
CREATE DATABASE campusmart;
EXIT;
```

---

### 4. Import the Database

From the project directory, run:

```bash
/Applications/XAMPP/xamppfiles/bin/mysql -u root -p campusmart < database/campusmart.sql
```

If no password is set for MySQL, omit the `-p` flag.

---

### 5. Access the Website

Open your browser:

**Storefront**

```
http://localhost/campus-mart
```

**Admin Dashboard**

```
http://localhost/campus-mart/admin/dashboard.php
```

---

### Default Admin Login

**Email:** `admin@campusmart.com`

**Password:** `admin123`

---

### Troubleshooting

* Ensure **Apache** and **MySQL** are running in XAMPP.
* If MySQL uses a different port, update `DB_PORT` in `includes/config.php`.
* Verify the project is inside:

```
/Applications/XAMPP/xamppfiles/htdocs/campus-mart
```

* Check PHP version:

```bash
/Applications/XAMPP/xamppfiles/bin/php -v
```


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
