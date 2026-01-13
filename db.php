<?php
function dbConnect() {

    $server = "mysql:host=localhost;dbname=np03cs4a240166;";
    $username = "np03cs4a240166";
    $password = "J4w8W04Lcu";

    try {
        $con = new PDO($server, $username, $password);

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
