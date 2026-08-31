# 🛍️ Product Management CRUD System

A clean and simple **Product Management CRUD application** built with **Laravel**, following the **MVC (Model-View-Controller)** architecture.

This application allows administrators to perform complete **CRUD (Create, Read, Update, Delete)** operations on product records with server-side validation, database integration, responsive Bootstrap UI, and automated feature testing.

---

## 🚀 Features

* **Product Listing** (`/products`)

  * Displays all products in a responsive table.
  * Shows product name, description, price, and quantity.
  * Provides Edit and Delete actions.

* **Add Product** (`/products/create`)

  * Add new products through a user-friendly form.
  * Server-side validation using Laravel validation rules.

* **Edit Product** (`/products/{product}/edit`)

  * Edit existing product details.
  * Form is automatically populated with current product information.

* **Delete Product** (`DELETE /products/{product}`)

  * Delete products from the database.
  * Includes a confirmation dialog before deletion.

* **Flash Alerts**

  * Displays success messages after creating, updating, or deleting products.

* **Responsive UI**

  * Built using Bootstrap 5.
  * Works across desktop and mobile screen sizes.

* **Automated Testing**

  * Feature tests are included for CRUD operations and validation.

---

## 🛠️ Technology Stack

| Technology         | Usage                     |
| ------------------ | ------------------------- |
| **Laravel 11.x**   | Backend Framework         |
| **PHP 8.2+**       | Programming Language      |
| **SQLite / MySQL** | Database                  |
| **Blade**          | Frontend Templating       |
| **Bootstrap 5**    | UI Design                 |
| **Eloquent ORM**   | Database Operations       |
| **PHPUnit**        | Automated Testing         |
| **Composer**       | PHP Dependency Management |
| **Git & GitHub**   | Version Control           |

---

## 📋 Database Schema

The application uses a `products` table with the following structure:

| Column        | Type          | Constraints / Description   |
| ------------- | ------------- | --------------------------- |
| `id`          | BigInteger    | Primary Key, Auto-increment |
| `name`        | String        | Required                    |
| `description` | Text          | Nullable / Optional         |
| `price`       | Decimal(10,2) | Required, Numeric           |
| `quantity`    | Integer       | Required                    |
| `created_at`  | Timestamp     | Automatically managed       |
| `updated_at`  | Timestamp     | Automatically managed       |

---

## ⚙️ Installation & Setup

### 1. Prerequisites

Make sure the following are installed on your system:

* **PHP >= 8.2**
* **Composer**
* **SQLite or MySQL**
* **Git**
* A web browser

You can verify PHP and Composer using:

```bash
php -v
composer -V
```

---

### 2. Clone the Repository

Clone the project from GitHub:

```bash
git clone https://github.com/swethasaetha-glitch/Crud_operation.git
```

Navigate into the project:

```bash
cd Crud_operation
```

---

### 3. Install Composer Dependencies

Run:

```bash
composer install
```

---

### 4. Configure Environment

Copy the `.env.example` file to `.env`.

#### Windows PowerShell

```powershell
Copy-Item .env.example .env
```

#### Linux / macOS

```bash
cp .env.example .env
```

Generate the Laravel application key:

```bash
php artisan key:generate
```

---

## 🗄️ Database Configuration

### Option 1: SQLite

The project can use SQLite as the default database.

Create the SQLite database file if it does not already exist.

#### Windows PowerShell

```powershell
if (-not (Test-Path database/database.sqlite)) {
    New-Item -ItemType File database/database.sqlite
}
```

#### Linux / macOS

```bash
touch database/database.sqlite
```

Make sure your `.env` contains:

```env
DB_CONNECTION=sqlite
```

---

### Option 2: MySQL

If you prefer MySQL, create a database and update your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_crud
DB_USERNAME=root
DB_PASSWORD=
```

Update the values according to your MySQL configuration.

---

## 🌱 Run Migrations and Seed Database

Run:

```bash
php artisan migrate --seed
```

This creates the required database tables and inserts sample product data.

The seeder includes a sample product such as:

```text
iPhone 15
```

---

## ▶️ Run the Application

Start the Laravel development server:

```bash
php artisan serve
```

The application will normally be available at:

```text
http://127.0.0.1:8000
```

Open the Product Management page:

```text
http://127.0.0.1:8000/products
```

---

## 🔗 Application Routes

| Method   | URI                        | Action                      | Description              |
| -------- | -------------------------- | --------------------------- | ------------------------ |
| `GET`    | `/`                        | Redirect                    | Redirects to `/products` |
| `GET`    | `/products`                | `ProductController@index`   | Display product listing  |
| `GET`    | `/products/create`         | `ProductController@create`  | Show Add Product form    |
| `POST`   | `/products`                | `ProductController@store`   | Store new product        |
| `GET`    | `/products/{product}/edit` | `ProductController@edit`    | Show Edit Product form   |
| `PUT`    | `/products/{product}`      | `ProductController@update`  | Update product           |
| `DELETE` | `/products/{product}`      | `ProductController@destroy` | Delete product           |

---

## 🧪 Running Automated Tests

The project includes feature tests for the Product Management module.

Run all tests using:

```bash
php artisan test
```

The tests cover areas such as:

* Product listing
* Product creation
* Product validation
* Product updating
* Product deletion
* Edit page
* Required fields
* Invalid input handling

---

## 📁 Project Structure

```text
Crud_operation/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── ProductController.php
│   │
│   └── Models/
│       └── Product.php
│
├── bootstrap/
│
├── config/
│
├── database/
│   ├── migrations/
│   │   └── create_products_table.php
│   │
│   └── seeders/
│       └── DatabaseSeeder.php
│
├── public/
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       │
│       └── products/
│           ├── index.blade.php
│           ├── create.blade.php
│           └── edit.blade.php
│
├── routes/
│   └── web.php
│
├── tests/
│   └── Feature/
│       └── ProductTest.php
│
├── .env.example
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── phpunit.xml
├── vite.config.js
└── README.md
```

---

## 🔄 CRUD Workflow

```text
                Product Management
                        │
        ┌───────────────┼───────────────┐
        │               │               │
      Create           Read           Update
        │               │               │
        ▼               ▼               ▼
   Add Product     View Products    Edit Product
        │               │               │
        └───────────────┼───────────────┘
                        │
                        ▼
                      Delete
                        │
                        ▼
                  Remove Product
```

---

## 🔐 Validation

The application uses Laravel's server-side validation to ensure valid product information.

Example validation requirements include:

* Product name is required.
* Description is optional.
* Price must be numeric.
* Quantity must be an integer.
* Required fields cannot be empty.

---

## 🎨 User Interface

The frontend uses:

* Laravel Blade
* Bootstrap 5
* Responsive tables
* Bootstrap forms
* Alert messages
* Confirmation dialogs

The interface is designed to provide a simple and user-friendly Product Management experience.

---

## 📌 Future Improvements

Possible enhancements for the project include:

* User authentication and authorization
* Product search
* Product filtering
* Pagination
* Product categories
* Product image upload
* REST API integration
* Admin dashboard
* Role-based access control
* Laravel API authentication

---

## 👩‍💻 Author

**Swetha M**

B.Tech – Computer Science and Business Systems

---

## ⭐ Project

If you find this project useful, feel free to explore the repository and give it a ⭐ on GitHub.

**GitHub Repository:**

https://github.com/swethasaetha-glitch/Crud_operation

---

## 📄 License

This project is developed for learning and demonstration purposes.
