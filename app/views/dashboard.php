<?php

if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=login");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome, <?= htmlspecialchars($user['username']) ?></h2>

<p>Role: <?= htmlspecialchars($user['role']) ?></p>

<br>

<a href="index.php?page=logout">Logout</a>

<hr>

<h3>Loan Management System Dashboard</h3>

<ul>
    <li>Borrowers</li>
    <li>Loans</li>
    <li>Payments</li>
    <li>Reports</li>
</ul>

</body>
</html>