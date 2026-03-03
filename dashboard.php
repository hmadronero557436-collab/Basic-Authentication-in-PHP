<?php
session_start();

// Access restriction
if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
    header("Location: form.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background-color:#f4f4f9; padding:20px;}
        .dashboard { max-width:500px; margin:auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1);}
        a { color:#007BFF; text-decoration:none;}
        a:hover { text-decoration:underline;}
    </style>
</head>
<body>

<div class="dashboard">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['name']); ?>!</h2>
    <p>Email: <?= htmlspecialchars($_SESSION['email']); ?></p>

    <?php if(isset($_COOKIE['name'])): ?>
        <p>Cookie Name: <?= htmlspecialchars($_COOKIE['name']); ?></p>
    <?php endif; ?>

    <br>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>