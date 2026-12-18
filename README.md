# LibraryHub — Library Management System

A web-based Library Management System developed using Laravel 13. LibraryHub provides an organized way to manage library books, categories, borrowing transactions, and returns through a modern, responsive, and user-friendly interface.

## 1. System Overview

LibraryHub is designed to simplify everyday library operations by providing a centralized platform for managing book records, monitoring available copies, organizing categories, and processing book borrowing and returns.

The system has two user roles: Administrator and Staff, each with different access permissions.

## 2. Main Features

### Dashboard
- Displays library collection statistics.
- Shows recent borrowing activities.
- Highlights popular titles and overdue books.
- Uses animated statistics and a responsive layout.

### Book Management
- Add, view, edit, and delete book records.
- Store book information, including title, author, publisher, publication year, category, and available copies.
- Display individual book cover artwork.
- Prevent deletion of books with existing loan history.

### Book Catalog
- Browse the available library collection.
- Search books by title and other supported details.
- Filter books by category and availability.
- Sort the displayed book records.

### Category Management
- Create, rename, and delete book categories.
- View the books belonging to a selected category.
- Display the number of books associated with categories.

### Borrowing and Returns
- Process book borrowing transactions.
- Track borrowed books and their due dates.
- Mark borrowed books as returned.
- Automatically update available book copies when borrowing and return transactions are processed.
- Monitor overdue borrowing records.

### Authentication and Security
- Administrator and Staff login accounts.
- Role-aware navigation and access permissions.
- Password hashing for account security.
- Show/hide password functionality on login and registration forms.
- Input validation and confirmation prompts.

### User Interface Improvements
- Responsive layout for desktop and mobile devices.
- Improved button designs and interactive elements.
- Subtle animations and transitions.
- Improved text contrast and keyboard focus indicators.
- Support for reduced-motion preferences.

## 3. Additional Improvements

The following improvements were added to enhance the system's usability and functionality:

1. **Show/Hide Password** — Users can reveal or hide their passwords when signing in or creating an account.
2. **Category-Based Book Viewing** — Selecting a category displays the books assigned to that category.
3. **Improved Book Return Processing** — The Mark Returned function properly updates the borrowing status and restores the book's available copy count.

## 4. Book Collection

The system includes 50 English-language sample book records containing:
- Book title and author
- Publication year and publisher
- Assigned category
- Total and available copies
- Individual cover artwork

The book covers are original, locally generated SVG illustrations created for the sample catalog. They are not official publisher cover scans.

## 5. User Roles

| Role | Permissions |
|---|---|
| **Administrator** | Manage books, delete books, and create, rename, or delete categories. |
| **Staff** | View and edit the book catalog, process borrowing transactions, and handle book returns. |

## 6. Technologies Used

- **PHP 8.3+** — Backend programming language
- **Laravel 13** — PHP web application framework
- **MySQL / MariaDB** — Relational database management system
- **HTML and CSS** — Structure and interface styling
- **JavaScript** — Interactive interface functionality
- **Composer** — PHP dependency management
- **Node.js / npm** — Used when rebuilding Vite assets

## 7. System Requirements

- PHP 8.3 or newer
- Composer
- MySQL or MariaDB
- Node.js and npm (only if rebuilding Vite assets)

## 8. Installation and Setup

### Step 1: Prepare the Project
Open a terminal inside the project directory.

Install the required PHP dependencies:

```bash
composer install
```

### Step 2: Configure the Environment

Copy `.env.example` to `.env` if an environment file does not already exist.

Update the database configuration in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=library_management_system
DB_USERNAME=root
DB_PASSWORD=
```

**Note:** The example above uses the local MariaDB configuration. Change the port and credentials if your database server uses different settings.

### Step 3: Generate the Application Key

For a fresh installation, run:

```bash
php artisan key:generate
```

### Step 4: Create the Database

Create a database named:

`library_management_system`

You can create it using MySQL Workbench or phpMyAdmin.

### Step 5: Run Migrations and Seeders

For a brand-new database, execute:

```bash
php artisan migrate --seed
```

This creates the required database tables and inserts the sample catalog records and starter accounts.

### Step 6: Link Storage

Run:

```bash
php artisan storage:link
```

This allows the locally stored book cover artwork to be displayed by the application.

### Step 7: Start the Application

Run:

```bash
php artisan serve
```

Open the application in your browser:

`http://127.0.0.1:8000`

## 9. Updating an Existing Installation

If you are updating an existing LibraryHub installation:

1. Keep your existing `.env` file and database.
2. Copy the updated project files into your existing project directory.
3. Run the following commands:

```bash
php artisan config:clear
php artisan db:seed
php artisan storage:link
```

The updated seeder is designed to be safe to run repeatedly. It creates or updates the curated catalog records and starter accounts without resetting database migrations.

It also removes old Faker-generated sample titles only when they have no loan history. Existing loan records are preserved.

**Important:** Do not run `php artisan migrate:fresh` if you want to preserve existing database records.

## 10. Development Login Accounts

Both starter accounts use the default development password:

| Account Type | Email | Password |
|---|---|---|
| Administrator | admin@example.com | password |
| Staff | staff@example.com | password |

These credentials are intended for development and demonstration purposes only. Change them before using the system with actual library records.

## 11. Cover Artwork

The system includes 50 original SVG book cover illustrations stored locally in:

`storage/app/public/covers/catalog`

Each illustration is assigned to its corresponding book record through the database seeder. The system does not require an external image service to display the bundled covers.

---

**LibraryHub — Library Management System**

Developed as an academic project to demonstrate web application development, database management, authentication, and library transaction processing.