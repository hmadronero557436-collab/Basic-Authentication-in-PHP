<?php
session_start();

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    // Validate fields
    if (empty($name) || empty($email)) {
        $error = "Name and Email cannot be empty.";
    } else {
        // Save in session
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;

        // Save name in cookie for 1 day
        setcookie("name", $name, time() + 86400, "/");

        // Redirect to dashboard
        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Form</title>
    <style>
        body { font-family: Arial, sans-serif; background-color:#f4f4f9; padding:20px;}
        .form-container { max-width:400px; margin:auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1);}
        input { width:100%; padding:10px; margin:5px 0; border-radius:4px; border:1px solid #ccc;}
        button { background:#007BFF; color:#fff; padding:10px 15px; border:none; border-radius:5px; cursor:pointer;}
        button:hover { background:#0056b3;}
        .error { color:red; margin-bottom:10px;}
    </style>
</head>
<body>

<div class="form-container">
    <h2>Login Form</h2>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="post" action="form.php">
        Name: <input type="text" name="name" value="<?php if(isset($name)) echo htmlspecialchars($name); ?>"><br>
        Email: <input type="email" name="email" value="<?php if(isset($email)) echo htmlspecialchars($email); ?>"><br>
        <button type="submit">Submit</button>
    </form>
</div>

</body>
</html>