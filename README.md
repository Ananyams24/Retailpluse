# Retailpluse
# RetailPulse

## Overview

RetailPulse is a web-based retail management system developed as an MCA project. The system helps administrators and shop owners manage products, categories, inventory, orders, offers, blogs, testimonials, and sales reports through a centralized platform.

## Features

### Admin Module

* Dashboard Management
* Shop Owner Approval and Management
* Category Management
* Product Management
* Inventory Tracking
* Offer Product Management
* Blog Management
* Testimonial Management
* Order Management
* Sales Report Generation

### Shop Owner Module

* Product Listing
* Inventory Management
* Order Processing
* Profile Management
* View Sales Information

### Order Management

* Pending Orders
* Dispatched Orders
* Delivered Orders
* Cancelled Orders
* Order Status Tracking

### Product Management

* Add Products
* Update Products
* Delete Products
* Restock Products
* Product Image Upload
* Product Gallery Management

### Reports

* Sales Reports
* Product Reports
* Order Tracking Reports

## Technologies Used

* PHP
* MySQL
* HTML5
* CSS3
* JavaScript
* Bootstrap
* XAMPP

## Database

The project uses MySQL as the backend database.

Database file:

```sql
sdms2.sql
```

Import the database into MySQL before running the project.

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/Ananyams24/Retailpluse.git
```

### 2. Move Project to XAMPP

Copy the project folder to:

```text
C:\xampp\htdocs\
```

### 3. Import Database

1. Open phpMyAdmin
2. Create a new database
3. Import `sdms2.sql`

### 4. Configure Database Connection

Update database credentials in:

```php
conn.php
```

Example:

```php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "retailpulse";
```

### 5. Run the Project

Start:

* Apache
* MySQL

Open browser:

```text
http://localhost/RetailPluse
```

## Project Structure

```text
RetailPluse/
│
├── Admin/
├── ShopOwner/
├── uploads/
├── includes/
├── conn.php
├── sdms2.sql
└── README.md
```

## Key Functionalities

* Shop Owner Registration and Approval
* Product and Category Management
* Inventory Monitoring
* Order Tracking
* Offer Product Management
* Blog and Testimonial Management
* Sales Analytics and Reporting

## Future Enhancements

* Online Payment Integration
* Email Notifications
* Mobile Application Support
* AI-based Sales Prediction
* Advanced Analytics Dashboard

## Author

**Ananya M S**

Master of Computer Applications (MCA)

## GitHub Repository

Repository: https://github.com/Ananyams24/Retailpluse

## License

This project is developed for educational and academic purposes.
