<?php
function dbConnect() {

    $server = "mysql:host=localhost;dbname=gym_db;charset=utf8mb4";
    $username = "root";
    $password = "";

    try {
        $con = new PDO($server, $username, $password);
        $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $con->exec("
            CREATE TABLE IF NOT EXISTS members (
                id INT AUTO_INCREMENT PRIMARY KEY,
                member_name VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                plan_type VARCHAR(50) NOT NULL,
                duration_months INT NOT NULL,
                joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");

        return $con;

    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}
?>
