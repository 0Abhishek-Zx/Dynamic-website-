<?php

function db_connect() {
  try {
    $connectionString = 'mysql:host=' . DBHOST . ';dbname=' . DBNAME;
    $pdo = new PDO($connectionString, DBUSER, DBPASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
  } catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
  }
}

// Database configuration
define('DBHOST', 'localhost');      
define('DBNAME', 'gaming vault');   // Database name in phpMyAdmin
define('DBUSER', 'root');           
define('DBPASS', '');             

// File upload settings
define('MAX_FILE_SIZE', 2 * 1024 * 1024); // 2MB max file size
define('ALLOWED_TYPES', ['jpg', 'jpeg', 'png', 'gif']);
define('UPLOAD_DIR', 'uploads/');


error_reporting(E_ALL);
ini_set('display_errors', 1);
?>