# 🛒 MODSTOP

> A web-based e-commerce system developed using **CakePHP 5.3** and **MySQL** that allows users to browse products, manage shopping carts, place orders, and manage product information through a clean and user-friendly interface.

---

## 📌 Project Overview

MODSTOP is an e-commerce website developed as part of an academic project. The system follows the **Model-View-Controller (MVC)** architecture using the CakePHP framework to provide a structured, scalable, and maintainable web application.

The website enables users to register, browse products, manage shopping carts, complete purchases, and manage their accounts. It also includes management modules for products, categories, payments, and orders.

---

## 🚀 Features

### 👤 User Features

- User Registration
- User Login & Logout
- Manage User Profile
- Browse Products
- View Product Details
- Browse Categories
- Shopping Cart
- Update Cart Quantity
- Remove Cart Items
- Checkout
- Place Orders
- View Order History

---

### 🛠 Management Features

- Product Management (CRUD)
- Category Management (CRUD)
- Payment Management
- Order Management
- User Management

---

## 🖥 Technologies Used

| Technology | Description |
|------------|-------------|
| PHP 8.2+ | Backend Programming Language |
| CakePHP 5.3 | MVC Web Framework |
| MySQL | Relational Database |
| HTML5 | Website Structure |
| CSS3 | Styling |
| JavaScript | Client-side Interaction |
| Composer | Dependency Management |

---

# 📂 Project Structure

```
modstop_db/
│
├── bin/
├── config/
├── logs/
├── plugins/
├── src/
│   ├── Controller/
│   ├── Model/
│   ├── View/
│   └── Application.php
│
├── templates/
├── tests/
├── vendor/
├── webroot/
├── composer.json
└── README.md
```

---

# ⚙️ System Requirements

Before running the project, install the following:

- PHP 8.2 or above
- Composer
- MySQL / MariaDB
- Apache Server (XAMPP / Laragon / WAMP)

---

# 📥 Installation Guide

## 1. Clone or Extract the Project

Place the project inside your web server directory.

### Laragon

```
C:\laragon\www\modstop_db
```

### XAMPP

```
C:\xampp\htdocs\modstop_db
```

---

## 2. Install Dependencies

Open Terminal inside the project folder.

```bash
composer install
```

---

## 3. Create Database

Open **phpMyAdmin**.

Create a new database named:

```
modstop_db
```

---

## 4. Import Database

Import the provided SQL file:

```
modstop_db table.sql
```

---

## 5. Configure Database

Open

```
config/app_local.php
```

Update the database configuration.

```php
'Datasources' => [
    'default' => [
        'host' => 'localhost',
        'username' => 'root',
        'password' => '',
        'database' => 'modstop_db',
    ],
];
```

---

## 6. Start Apache & MySQL

Launch Apache and MySQL using XAMPP or Laragon.

---

## 7. Run the Application

Open your browser.

```
http://localhost/modstop_db/
```

---

# 📖 User Guide

## 🏠 Home Page

The landing page introduces MODSTOP and provides navigation to all available features.

Users can:

- Browse products
- Register
- Login
- Access categories

---

## 👤 Register

1. Click **Register**
2. Fill in all required information
3. Submit the registration form
4. Login using your newly created account

---

## 🔐 Login

1. Click **Login**
2. Enter your credentials
3. Click **Login**

Successful login redirects the user to the main page.

---

## 🛍 Browse Products

Users can:

- View available products
- Browse categories
- Open product details
- View prices and descriptions

---

## 📦 Product Details

Each product page displays:

- Product Name
- Description
- Price
- Category
- Product Image

Users can add the product to their shopping cart.

---

## 🛒 Shopping Cart

Users can:

- View selected products
- Change quantity
- Remove products
- Empty the cart

---

## 💳 Checkout

1. Review shopping cart
2. Proceed to checkout
3. Confirm purchase

The system records the order and payment.

---

## 📜 Orders

Users can:

- View order history
- View order details
- Check previous purchases

---

## 👤 User Profile

Users may:

- Update profile information
- Edit account details
- Manage personal information

---

# 🛠 Administrator Functions

The administrator can manage:

### Products

- Add Products
- Edit Products
- Delete Products
- View Product List

### Categories

- Add Categories
- Edit Categories
- Delete Categories

### Orders

- View Orders
- Manage Order Records

### Payments

- View Payments
- Update Payment Information

---

# 🗄 Database

The database consists of several related tables, including:

- Users
- Products
- Categories
- Cart
- Orders
- Payments

These tables work together to support the complete online shopping workflow.

---

# 📁 Main Controllers

The project follows CakePHP MVC architecture.

Main controllers include:

- UsersController
- ProductsController
- CategoriesController
- CartController
- CheckoutController
- OrdersController
- PaymentsController
- PagesController

---

# ❗ Troubleshooting

## Database Connection Failed

- Check MySQL is running
- Verify database name
- Verify username/password
- Ensure SQL file has been imported

---

## Missing Dependencies

Run:

```bash
composer install
```

or

```bash
composer update
```

---

## Page Not Found

- Ensure Apache is running
- Verify project location
- Enable CakePHP URL rewriting

---

## CSS or Images Missing

- Ensure all assets are inside the **webroot** folder
- Clear browser cache

---

# 🔮 Future Enhancements

Possible future improvements include:

- Product Search
- Product Filtering
- Wishlist
- Product Reviews & Ratings
- Discount Coupons
- Online Payment Gateway
- Email Notifications
- Inventory Management
- Sales Dashboard
- Responsive Mobile Design
- Multi-role Administration

---

# 👨‍💻 Author

**Project:** MODSTOP

**Framework:** CakePHP 5.3

**Language:** PHP

**Database:** MySQL

**Architecture:** MVC (Model-View-Controller)

---

## 📄 License

This project was developed for educational purposes as part of a university coursework project.
