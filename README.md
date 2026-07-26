# 🛒 Sales, Inventory & CRM ERP System

A robust, enterprise-grade Sales, Inventory Management, and Customer Relationship Management (CRM) platform built with **Laravel 13**, **MySQL**, and **Mailtrap SMTP**. Designed for multi-branch retail businesses to automate inventory control, track employee sales performance/KPIs, detect lost customers, and enable re-engagement workflows.

---

## 📋 Table of Contents
- [Features Checklist](#-features-checklist)
- [System Architecture & Database Schema](#-system-architecture--database-schema)
- [Technology Stack](#-technology-stack)
- [Prerequisites](#-prerequisites)
- [Installation & Setup Guide](#-installation--setup-guide)
- [Database Seeding](#-database-seeding)
- [Running the Application](#-running-the-application)
- [E-Commerce Integration REST API](#-e-commerce-integration-rest-api)
- [Business Logic & Architectural Decisions](#-business-logic--architectural-decisions)
- [License](#-license)

---

## ✅ Features Checklist

### 1. Sales & Inventory Management
- [x] **Product Management:** Complete catalog management (Name, SKU, Price).
- [x] **Multi-Branch Inventory Control:** Track branch-specific stock quantities.
- [x] **Race-Condition-Safe Sales Processing:** Utilizes database pessimistic locking (`lockForUpdate()`) and atomic DB transactions to prevent stock overselling under high concurrency.
- [x] **Automated Stock Deduction:** Automatically deducts sold item quantities from the specific branch inventory upon completed sales.

### 2. Customer Relationship Management (CRM)
- [x] **Customer Purchase History:** Maintains purchase records and tracks `last_purchase_at` dates.
- [x] **Lost Customer Detection:** Identifies inactive customers who have not made a purchase within a configurable window (default: 90 days).
- [x] **Employee Assignment Workflow:** Allows administrators to assign inactive ("lost") customers to specific sales staff/employees for follow-up.
- [x] **Employee KPI Tracking:** When an assigned lost customer is re-engaged and completes a new purchase, the assigned employee's KPI score is automatically incremented (+10 points).

### 3. Bonus Features
- [x] **Multi-Branch Support:** Store locations and branch-isolated inventories.
- [x] **Email Notifications & Invoices:** Queued email dispatching integration for transaction receipts.
- [x] **E-Commerce REST API:** Standardized JSON endpoint exposing product details and aggregate available stock across all branches for third-party platforms.

---

## 🏗 System Architecture & Database Schema

```
+------------------+       +-------------------+       +------------------+
|      users       |       |     branches      |       |    customers     |
+------------------+       +-------------------+       +------------------+
| id               |       | id                |       | id               |
| name             |       | name              |       | name             |
| email            |       | address           |       | email            |
| role (admin/emp) |       +-------------------+       | phone            |
| kpi_score        |                 |                 | last_purchase_at |
+------------------+                 |                 | assigned_to_user |
         |                           |                 +------------------+
         |                           |                          |
         +-------------+   +---------+                          |
                       |   |                                    |
                       v   v                                    v
              +------------------+                     +------------------+
              |    inventories   |                     |      sales       |
              +------------------+                     +------------------+
              | id               |                     | id               |
              | branch_id        |                     | customer_id      |
              | product_id       |                     | user_id (seller) |
              | stock_quantity   |                     | branch_id        |
              +------------------+                     | total_amount     |
                       ^                               | status           |
                       |                               +------------------+
              +------------------+                              |
              |     products     |                              v
              +------------------+                     +------------------+
              | id               |                     |    sale_items    |
              | sku (UNIQUE)     |                     +------------------+
              | name             |                     | id               |
              | price            |                     | sale_id          |
              +------------------+                     | product_id       |
                                                       | quantity         |
                                                       | unit_price       |
                                                       +------------------+
```

---

## 🛠 Technology Stack

- **Backend:** Laravel 13 (PHP 8.3+)
- **Database:** MySQL 8.0+
- **Frontend:** Blade Templates styled with Tailwind CSS
- **Email Service:** Mailtrap SMTP
- **API Architecture:** RESTful JSON Endpoints

---

## ⚙️ Prerequisites

Before installing the project, make sure you have the following installed on your machine:
- [PHP >= 8.2](https://www.php.net/) (with `pdo`, `mbstring`, `openssl` extensions)
- [Composer](https://getcomposer.org/)
- [MySQL Server](https://www.mysql.com/) or XAMPP / Laragon
- [Node.js & NPM](https://nodejs.org/)

---

## 🚀 Installation & Setup Guide

Follow these step-by-step instructions to set up the project locally:

### Step 1: Clone the Repository
```bash
git clone https://github.com/your-username/crm-inventory.git
cd crm-inventory
```

### Step 2: Install PHP Dependencies
```bash
composer install
```

### Step 3: Configure Environment File
Create a copy of the `.env.example` file and name it `.env`:
```bash
cp .env.example .env
php artisan key:generate
```

### Step 4: Configure Database & Mailtrap in `.env`
Open your `.env` file and update your MySQL database connection parameters and Mailtrap credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crm_inventory_db
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
```
*(Note: Create an empty database named `crm_inventory_db` in MySQL/phpMyAdmin before migrating).*

---

## 🗄 Database Seeding

Run database migrations along with the pre-configured seeders to populate realistic initial data (products, branches, employees, active & lost customers, and branch inventories):

```bash
php artisan migrate:fresh --seed
```

### Seeded Data Summary:
- **Branches:** Main Branch (Dhaka), Westside Branch (Chittagong)
- **Employees:** John Doe (`john@example.com`), Sarah Smith (`sarah@example.com`)
- **Products:** Pro Laptop (`LAP-001`), Wireless Mouse (`MOU-002`)
- **Customers:**
  - *Active Alice:* Recent purchase (10 days ago)
  - *Lost Bob:* Inactive (> 120 days ago), assigned to employee **John Doe** for re-engagement testing.

---

## 💻 Running the Application

### 1. Start Local Development Server
```bash
php artisan serve
```
Access the application web interface at: **`http://127.0.0.1:8000`**

### 2. Enable API Routes (Laravel 13 Setup)
If setting up API routes in Laravel 13 for the first time:
```bash
php artisan install:api
```

---

## 🔌 E-Commerce Integration REST API

The system provides a RESTful API for third-party e-commerce platforms to fetch available inventory and pricing.

### Get Product Catalog & Stock
- **Endpoint:** `GET /api/v1/products`
- **Method:** `GET`
- **Header:** `Accept: application/json`

#### Example Response:
```json
{
  "status": "success",
  "data": [
    {
      "sku": "LAP-001",
      "product_name": "Pro Laptop",
      "price": 1200,
      "available_stock": 15
    },
    {
      "sku": "MOU-002",
      "product_name": "Wireless Mouse",
      "price": 25.5,
      "available_stock": 50
    }
  ]
}
```

---

## 🧠 Business Logic & Architectural Decisions

1. **Race-Condition & Concurrency Safety:**
   During sales transactions, inventory records are locked using `lockForUpdate()` within an atomic `DB::transaction()`. This guarantees that simultaneous checkout attempts for limited stock items will never produce negative inventory values.
2. **Automated KPI Escalation:**
   When a sale is recorded, the system checks whether the customer was classified as inactive (`last_purchase_at` > 90 days ago or `NULL`). If an inactive customer was assigned to an employee and makes a new purchase, the assigned staff member receives **+10 KPI score points** instantly.
3. **Flexible Date Casting:**
   The `Customer` model explicitly casts `last_purchase_at` to `datetime`, enabling seamless Carbon date formatting and `diffForHumans()` human-readable time elapsed calculations.

---

## 📄 License

This project is open-source software licensed under the [MIT license](HTTPS://opensource.org/licenses/MIT).
