<?php
require "db.php";
$con = dbConnect();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
        empty($_POST['name']) ||
        empty($_POST['email']) ||
        empty($_POST['plans']) ||
        empty($_POST['duration_months'])
    ) {
        die("All fields are required.");
    }

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $plan_type = trim($_POST['plans']);
    $duration_months = (int) $_POST['duration_months'];

    if ($duration_months <= 0) {
        die("Duration must be greater than zero.");
    }

    try {
        $stmt = $con->prepare(
            "INSERT INTO members (member_name, email, plan_type, duration_months)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([$name, $email, $plan_type, $duration_months]);

        header("Location: enroll.php");
        exit;

    } catch (PDOException $e) {
        die("An error occurred.");
    }
}
?>
