# 📦 TrackTech Solution - Product & Category Management System

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![MySQL / SQLite](https://img.shields.io/badge/Database-MySQL%20%7C%20SQLite-003B57?style=for-the-badge&logo=mysql&logoColor=white)
![Tests Status](https://img.shields.io/badge/Tests-24%20Passed-brightgreen?style=for-the-badge&logo=phpunit&logoColor=white)

An enterprise-grade **Product & Category Management System** with **Inventory Analytics** developed for **TrackTech Solution**. Built using modern **Laravel MVC Architecture**, Eloquent ORM relationships, database foreign keys, and server-side request validation.

---

## 🌟 Key Features

### 📁 1. Category Management Module (CRUD)
- **Category Listing (`/categories`)**: Displays categories in a table with status badges (`🟢 Active`, `⚪ Inactive`) and total assigned product count.
- **Add Category (`/categories/create`)**: Create categories with unique name validation and status select (`Active` / `Inactive`).
- **Edit Category (`/categories/{category}/edit`)**: Update category name and status with smart unique constraint validation handling current ID.
- **Safe Delete Protection (`DELETE /categories/{category}`)**:
  - **Deletion Guard**: Prevents deleting a category if one or more products are assigned to it.
  - **Error Notification**: Displays a warning alert: *"Cannot delete category because it is assigned to N product(s)."*

### 🛍️ 2. Product Management & Category Relationship
- **Eloquent Relationship**:
  - `Product belongsTo Category` (`$product->category`)
  - `Category hasMany Products` (`$category->products`)
- **Foreign Key Constraint**: `category_id` on `products` table referencing `categories(id)`.
- **Dynamic Category Selection**: Product Create/Edit forms feature a Category dropdown displaying **only Active categories** (`Mobiles`, `Accessories`, `Chargers`, `Cases`).
- **Product Listing (`/products`)**: Displays assigned Category column alongside Product Name, Price (₹), Quantity, and Stock Badges (`In Stock`, `Low Stock`, `Out of Stock`).

### 🔒 3. User Authentication & Authorization
- Sign Up (`/register`), Sign In (`/login`), Logout (`/logout`), and Route Protection middleware.

### 📊 4. Inventory Analytics Dashboard (`/dashboard`)
- Real-time Total Products, Total Inventory Valuation ($\sum \text{price} \times \text{quantity}$ in ₹), Low Stock Alerts ($\le 5$), and Out of Stock Alerts ($0$).

---

## 🛠️ Database Schema & Relationships

### `categories` Table
- `id` (Primary Key)
- `name` (String, Unique)
- `status` (Enum: `Active`, `Inactive`)
- `created_at`, `updated_at`

### `products` Table
- `id` (Primary Key)
- `category_id` (Foreign Key -> `categories.id`)
- `name` (String)
- `description` (Text, Nullable)
- `price` (Decimal 10,2)
- `quantity` (Integer)
- `created_at`, `updated_at`

```mermaid
erDiagram
    CATEGORIES ||--o{ PRODUCTS : "hasMany"
    CATEGORIES {
        bigint id PK
        string name UK
        enum status "Active, Inactive"
    }
    PRODUCTS {
        bigint id PK
        bigint category_id FK
        string name
        decimal price
        int quantity
    }
```

---

## 📁 Repository Structure

```text
CRUD_OPERATIONS/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php          # Login, Register, Logout Logic
│   │       ├── CategoryController.php      # Category CRUD & Safe Delete Guard
│   │       ├── DashboardController.php     # Inventory Analytics Metrics
│   │       └── ProductController.php       # Product CRUD with Active Category Filter
│   └── Models/
│       ├── Category.php                    # Category Model (hasMany Products)
│       ├── Product.php                     # Product Model (belongsTo Category)
│       └── User.php                        # User Model
├── database/
│   ├── migrations/
│   │   ├── 2026_08_31_000000_create_products_table.php
│   │   ├── 2026_08_31_000001_create_categories_table.php
│   │   └── 2026_08_31_000002_add_category_id_to_products_table.php
│   └── seeders/
│       └── DatabaseSeeder.php              # Category & Product Seeders
├── resources/
│   └── views/
│       ├── categories/
│       │   ├── index.blade.php             # Category List View
│       │   ├── create.blade.php            # Add Category Form View
│       │   └── edit.blade.php              # Edit Category Form View
│       ├── products/
│       │   ├── index.blade.php             # Product List with Category Column
│       │   ├── create.blade.php            # Add Product Form with Category Dropdown
│       │   └── edit.blade.php              # Edit Product Form with Category Dropdown
│       └── dashboard.blade.php             # Analytics Dashboard
├── routes/
│   └── web.php                             # Resource Routes for Categories & Products
└── tests/
    └── Feature/
        ├── AuthTest.php                    # Authentication Tests
        ├── CategoryTest.php                # Category CRUD & Relationship Tests
        └── ProductTest.php                 # Product CRUD & Category Filter Tests
```

---

## 🚀 Quick Setup & Installation Guide

### 1. Prerequisites
- **PHP**: `^8.2`
- **Composer**: `^2.x`

### 2. Install & Configure Environment
```bash
cd CRUD_OPERATIONS
composer install
cp .env.example .env
php artisan key:generate
```

### 3. Run Migrations & Seed Default Data
```bash
php artisan migrate:fresh --seed
```
*Note: This creates `categories` and `products` tables and seeds default categories (`Mobiles`, `Accessories`, `Chargers`, `Cases`) and sample products (`iPhone 15`, `USB Cable`).*

### 4. Launch Application Server
```bash
php artisan serve
```
Open browser at: 👉 **[http://127.0.0.1:8000/register](http://127.0.0.1:8000/register)**

---

## 🛣️ Web Route Specifications

| Method | URI Path | Controller Action | Guard | Description |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/categories` | `CategoryController@index` | Auth | Category Listing Table |
| `GET` | `/categories/create` | `CategoryController@create` | Auth | Add Category Form |
| `POST` | `/categories` | `CategoryController@store` | Auth | Validate & Store Category |
| `GET` | `/categories/{category}/edit` | `CategoryController@edit` | Auth | Edit Category Form |
| `PUT` | `/categories/{category}` | `CategoryController@update` | Auth | Validate & Update Category |
| `DELETE` | `/categories/{category}` | `CategoryController@destroy` | Auth | Delete Category (With Safe Check) |
| `GET` | `/products` | `ProductController@index` | Auth | Product Listing Table |
| `GET` | `/products/create` | `ProductController@create` | Auth | Add Product (Active Categories Dropdown) |
| `POST` | `/products` | `ProductController@store` | Auth | Store Product |
| `GET` | `/products/{product}/edit` | `ProductController@edit` | Auth | Edit Product |
| `PUT` | `/products/{product}` | `ProductController@update` | Auth | Update Product |
| `DELETE` | `/products/{product}` | `ProductController@destroy` | Auth | Delete Product |

---

## 🧪 Automated Test Suite Results

Run tests using Artisan:
```bash
php artisan test
```

```text
   PASS  Tests\Unit\ExampleTest
  ✓ that true is true

   PASS  Tests\Feature\AuthTest
  ✓ can view register page
  ✓ can register new user
  ✓ can view login page
  ✓ user can login with valid credentials
  ✓ user cannot login with invalid password
  ✓ user can logout
  ✓ unauthenticated user redirected from dashboard

   PASS  Tests\Feature\CategoryTest
  ✓ can view category listing page
  ✓ can create category successfully
  ✓ validates unique category name
  ✓ can update category successfully
  ✓ can delete unassigned category
  ✓ cannot delete category assigned to products
  ✓ eloquent has many products relationship

   PASS  Tests\Feature\ExampleTest
  ✓ root redirects to dashboard

   PASS  Tests\Feature\ProductTest
  ✓ can view product listing page with category
  ✓ create product page shows only active categories
  ✓ can create product with category successfully
  ✓ validates product creation fields
  ✓ can view edit product page
  ✓ can update product and change category
  ✓ can delete product successfully
  ✓ eloquent belongs to category relationship

  Tests:    24 passed (76 assertions)
  Duration: 47.04s
```

---

## 📝 TrackTech Solution Task Evaluation Checklist

- [x] **Category Database & Migrations**: `categories` table with `id`, `name` (unique), `status` (`Active`/`Inactive`), timestamps.
- [x] **Foreign Key Relationship**: `category_id` added to `products` referencing `categories.id`.
- [x] **Eloquent Relationships**: `Product belongsTo Category` and `Category hasMany Products`.
- [x] **Category CRUD Operations**: Add, list, edit, and delete categories.
- [x] **Unique Validation**: Category name uniqueness checked on create and edit.
- [x] **Safe Category Deletion**: Prevents deleting a category assigned to products and displays error alert.
- [x] **Active Category Filter**: Product forms display only `Active` categories in dropdown.
- [x] **Product Table Category Display**: Product list includes Category column.
- [x] **Automated Testing**: 24 tests passing with 76 assertions.

---

### 👤 Author
Developed for **TrackTech Solution** Assessment Task.
