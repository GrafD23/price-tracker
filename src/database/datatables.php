<?php
require_once __DIR__ . '/../classes/dbconf.php';

$db = DB::getConnection();

$db->query("
    CREATE TABLE IF NOT EXISTS advert_list (
        id INT AUTO_INCREMENT PRIMARY KEY,
        url VARCHAR(500) NOT NULL UNIQUE,
        current_price FLOAT DEFAULT NULL,
        last_checked_at DATETIME DEFAULT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )
");

$db->query("
     CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        hash_verify VARCHAR(255) DEFAULT NULL,
        verified TINYINT(1) NOT NULL DEFAULT 0,
        verified_at DATETIME DEFAULT NULL
    )
");

$db->query("
    CREATE TABLE IF NOT EXISTS users_adverts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        userID INT NOT NULL,
        advertID INT NOT NULL,
        FOREIGN KEY (userID) REFERENCES users(id),
        FOREIGN KEY (advertID) REFERENCES advert_list(id)
    )
");

$db->query("
    CREATE TABLE IF NOT EXISTS advert_pars_log (
        id INT AUTO_INCREMENT PRIMARY KEY,
        advertID INT NOT NULL,
        price FLOAT DEFAULT NULL,
        checked_at DATETIME DEFAULT NULL,
        FOREIGN KEY (advertID) REFERENCES advert_list(id)
    )
");

$db->query("
    CREATE TABLE IF NOT EXISTS email_lists (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) DEFAULT NULL,
        tekst TEXT DEFAULT NULL,
        email VARCHAR(255) NOT NULL,
        userID INT DEFAULT NULL,
        advertID INT DEFAULT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        sended_at DATETIME DEFAULT NULL
    )
");
?>