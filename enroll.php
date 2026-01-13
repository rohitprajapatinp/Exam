<?php
require "db.php";
$con = dbConnect();

$stmt = $con->query("SELECT * FROM members");
$members = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gym Membership Enrollment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Members List</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Plan</th>
        <th>Duration (Months)</th>
        <th>Joined At</th>
    </tr>

    <?php if (!empty($members)) { ?>
        <?php foreach ($members as $member) { ?>
            <tr>
                <td><?php echo $member['id']; ?></td>
                <td><?php echo $member['member_name']; ?></td>
                <td><?php echo $member['email']; ?></td>
                <td><?php echo $member['plan_type']; ?></td>
                <td><?php echo $member['duration_months']; ?></td>
                <td><?php echo $member['joined_at']; ?></td>
            </tr>
        <?php } ?>
    <?php } else { ?>
        <tr>
            <td colspan="6">No members found.</td>
        </tr>
    <?php } ?>
</table>

<hr>

<h2>Gym Membership Enrollment</h2>

<form method="POST" action="insert.php" onsubmit="return validateForm()">

    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Duration (Months):</label><br>
    <input type="number" name="duration_months" required><br><br>

    <label>Membership Plan:</label><br>
    <select name="plans">
        <option value="Basic">Basic</option>
        <option value="Premium">Premium</option>
        <option value="VIP">VIP</option>
    </select><br><br>

    <button type="submit">Complete Enrollment</button>
</form>

<footer>
    <p>© 2026 Rohit Prajapati. All rights reserved.</p>
</footer>

<script>
function validateForm() {
    let duration = document.querySelector("input[name='duration_months']").value;
    let email = document.querySelector("input[name='email']").value;

    if (duration <= 0) {
        alert("Duration must be greater than 0");
        return false;
    }

    if (!email.includes("@")) {
        alert("Invalid email address");
        return false;
    }

    return true;
}
</script>

</body>
</html>
