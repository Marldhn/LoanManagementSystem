<?php
if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=login");
    exit;
}

$user = $_SESSION['user'];
?>

<?php require_once __DIR__ . "/../layouts/header.php"; ?>
<?php require_once __DIR__ . "/../layouts/sidebar.php"; ?>
<?php require_once __DIR__ . "/../layouts/topbar.php"; ?>

<!-- MAIN CONTENT -->
<div class="content">

    <h1>Admin Dashboard</h1>
    <p>Welcome back, <?= htmlspecialchars($user['username']) ?>!</p>

    <div class="cards">

        <div class="card">
            <h3>Total Borrowers</h3>
            <p>0</p>
        </div>

        <div class="card">
            <h3>Active Loans</h3>
            <p>0</p>
        </div>

        <div class="card">
            <h3>Total Payments</h3>
            <p>₱0</p>
        </div>

        <div class="card">
            <h3>Capital</h3>
            <p>₱0</p>
        </div>

    </div>

</div>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>