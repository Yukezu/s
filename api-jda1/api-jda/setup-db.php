<?php
// Connect to MySQL without selecting DB
$host = "127.0.0.1";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Create database
$pdo->exec("CREATE DATABASE IF NOT EXISTS api_db_mlt CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
echo "Created/verified database api_db_mlt\n";

$pdo->exec("USE api_db_mlt");

// Drop existing tables (in reverse FK order)
$tables = ['tbltransaction', 'tblcustomer', 'products', 'categories', 'tbluser', 'tblusertype'];
foreach ($tables as $t) {
    $pdo->exec("DROP TABLE IF EXISTS $t");
    echo "Dropped $t\n";
}

// Create tables - schema matches what JDA PHP files expect
// (tbluser has id PK, tblusertype uses Name column)
$pdo->exec("CREATE TABLE tblusertype (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(50) NOT NULL,
    Description TEXT,
    Created_At DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
echo "Created tblusertype\n";

$pdo->exec("CREATE TABLE tbluser (
    id INT AUTO_INCREMENT PRIMARY KEY,
    User_Name VARCHAR(50) UNIQUE NOT NULL,
    Password VARCHAR(255) NOT NULL,
    First_Name VARCHAR(100),
    Last_Name VARCHAR(100),
    Middle_Name VARCHAR(100),
    Gender VARCHAR(10),
    User_Type_Id INT,
    Email_Address VARCHAR(150),
    Created_At DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (User_Type_Id) REFERENCES tblusertype(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
echo "Created tbluser\n";

$pdo->exec("CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
echo "Created categories\n";

$pdo->exec("CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category_id INT,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
echo "Created products\n";

$pdo->exec("CREATE TABLE tblcustomer (
    Customer_No VARCHAR(50) PRIMARY KEY,
    Last_Name VARCHAR(100) NOT NULL,
    First_Name VARCHAR(100) NOT NULL,
    Middle_Name VARCHAR(100),
    Contact_No VARCHAR(50),
    Email_Address VARCHAR(150),
    Address TEXT,
    Created_At DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
echo "Created tblcustomer\n";

$pdo->exec("CREATE TABLE tbltransaction (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Transaction_No VARCHAR(50) UNIQUE NOT NULL,
    Customer_No VARCHAR(50),
    Product_ID INT,
    Quantity INT NOT NULL DEFAULT 1,
    Total_Amount DECIMAL(10,2) NOT NULL,
    Transaction_Date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (Customer_No) REFERENCES tblcustomer(Customer_No) ON DELETE SET NULL,
    FOREIGN KEY (Product_ID) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
echo "Created tbltransaction\n";

// Insert sample data
$pdo->exec("INSERT INTO tblusertype (id, Name, Description) VALUES
    (1, 'Administrator', 'Full access'),
    (2, 'Staff', 'Standard access'),
    (3, 'Member', 'Limited access')");
echo "Inserted user types\n";

$pdo->exec("INSERT INTO tbluser (User_Name, Password, First_Name, Last_Name, Middle_Name, Gender, User_Type_Id, Email_Address) VALUES
    ('admin', 'admin123', 'Jerome', 'Dela Cruz', 'A', 'Male', 1, 'admin@jda.local'),
    ('staff', 'staff123', 'Juan', 'Dela Cruz', 'P', 'Male', 2, 'staff@jda.local')");
echo "Inserted users\n";

$pdo->exec("INSERT INTO categories (name, description) VALUES
    ('Electronics', 'Phones, laptops, gadgets'),
    ('Clothing', 'Apparel and fashion'),
    ('Food & Beverage', 'Snacks, drinks, groceries'),
    ('Sports', 'Sports equipment'),
    ('Books', 'Reading materials')");
echo "Inserted categories\n";

$pdo->exec("INSERT INTO products (name, description, price, category_id) VALUES
    ('iPhone 15', 'Apple iPhone 15 128GB', 54999.00, 1),
    ('Samsung Galaxy S24', 'Samsung Galaxy S24 256GB', 49999.00, 1),
    ('Nike Air Max', 'Comfortable running shoes', 7999.00, 4),
    ('Polo Shirt', 'Classic cotton polo', 1499.00, 2),
    ('Coffee Beans', 'Premium Arabica 1kg', 599.00, 3),
    ('Programming Book', 'Clean Code by Robert Martin', 1899.00, 5)");
echo "Inserted products\n";

$pdo->exec("INSERT INTO tblcustomer (Customer_No, Last_Name, First_Name, Middle_Name, Contact_No, Email_Address, Address) VALUES
    ('C001', 'Santos', 'Maria', 'C', '09171234567', 'maria@email.com', 'Manila, Philippines'),
    ('C002', 'Reyes', 'Pedro', 'B', '09181234567', 'pedro@email.com', 'Quezon City, Philippines'),
    ('C003', 'Garcia', 'Ana', 'D', '09191234567', 'ana@email.com', 'Makati, Philippines')");
echo "Inserted customers\n";

$pdo->exec("INSERT INTO tbltransaction (Transaction_No, Customer_No, Product_ID, Quantity, Total_Amount) VALUES
    ('TRS-2026-1234', 'C001', 1, 1, 54999.00),
    ('TRS-2026-5678', 'C002', 3, 2, 15998.00)");
echo "Inserted transactions\n";

echo "\nSetup complete!\n";
?>