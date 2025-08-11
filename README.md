# PHP & MySQL Connection Test

This project demonstrates how to connect PHP with MySQL and create a database if it does not exist.

## Requirements
- PHP 7.x or later
- MySQL Server (e.g., XAMPP, WAMP, MAMP, or LAMP stack)
- Web server (Apache recommended)

## Files
- `index.php` — Main PHP script to:
  - Connect to MySQL server
  - Check connection status
  - Create a database (`test_db`) if it doesn’t exist

## Code Overview

```php
<?php

$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "test_db";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "<h2>PHP and MySQL are working!</h2>";

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "Database '$dbname' is ready.";
} else {
    echo "Error creating database: " . $conn->error;
}

$conn->close();
?>
```

## How to Run
1. Place the file in your server's root directory (`htdocs` for XAMPP, `www` for WAMP, etc.).
2. Start Apache and MySQL from your server control panel.
3. Open your browser and go to:
   ```
   http://localhost/index.php
   ```
4. You should see:
   ```
   PHP and MySQL are working!
   Database 'test_db' is ready.
   ```

## Notes
- Default MySQL username is `root` with no password (change if your setup is different).
- Make sure MySQL service is running before testing.
- The script uses `mysqli` extension.
