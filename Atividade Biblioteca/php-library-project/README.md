# PHP Library Project

## Description
This project is a simple library management system built with PHP. It allows users to manage authors, books, readers, and loans. The system supports CRUD operations and includes filtering options for books and loans.

## Requirements
- PHP 7.4 or higher
- MySQL
- XAMPP or similar local server environment

## Installation

1. **Clone the repository:**
   ```
   git clone <repository-url>
   ```

2. **Set up XAMPP:**
   - Start the Apache and MySQL modules in XAMPP.

3. **Create the database:**
   - Open phpMyAdmin (usually at `http://localhost/phpmyadmin`).
   - Import the `db/db.sql` file to create the necessary tables and populate them with initial data.

4. **Configure the database connection:**
   - Open the `src/config/database.php` file.
   - Update the database connection settings:
     ```php
     $host = 'localhost'; // Database host
     $db_name = 'your_database_name'; // Database name
     $username = 'your_username'; // Database username
     $password = 'your_password'; // Database password
     ```

## Running the Application

1. Place the project folder in the `htdocs` directory of your XAMPP installation.
2. Access the application by navigating to `http://localhost/php-library-project/public/index.php` in your web browser.

## Testing CRUD Operations

- **Authors:**
  - Navigate to `http://localhost/php-library-project/public/index.php?controller=autor` to create, list, update, and delete authors.

- **Books:**
  - Navigate to `http://localhost/php-library-project/public/index.php?controller=livro` to create, list, update, and delete books.

- **Readers:**
  - Navigate to `http://localhost/php-library-project/public/index.php?controller=leitor` to create, list, update, and delete readers.

- **Loans:**
  - Navigate to `http://localhost/php-library-project/public/index.php?controller=emprestimo` to create, list, update, and delete loans, as well as filter active and completed loans.

## Features
- Manage authors, books, readers, and loans.
- Filter books by genre, author, or year.
- List active and completed loans separately.
- View all books borrowed by a specific reader.

## License
This project is licensed under the MIT License.