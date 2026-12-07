<?php
require "common.php";

// Already logged in? Go straight to the account page
if (isset($_SESSION["email"])) {
    header("Location: account.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";
    $users = load_users();

    // Check the email exists and the password matches the stored hash
    if (isset($users[$email]) && password_verify($password, $users[$email]["password"])) {
        session_regenerate_id(true);
        $_SESSION["email"] = $email;
        header("Location: account.php");
        exit;
    }
    $error = "Wrong email or password. Please try again.";
}

page_top("Login");
?>

<div class="card small">
    <h1>Welcome Back</h1>
    <p class="sub">Login to your SoleStreet account.</p>

    <?php if ($error): ?>
        <div class="errors"><p><?= e($error) ?></p></div>
    <?php endif; ?>
    <div class="errors" id="jsErrors" style="display:none;"></div>

    <form method="post" id="loginForm" novalidate>
        <label>Email
            <input type="email" name="email" value="<?= e($_POST["email"] ?? "") ?>" placeholder="rahul@example.com">
        </label>
        <label>Password
            <input type="password" name="password" class="pw" placeholder="Your password">
        </label>
        <label class="inline"><input type="checkbox" id="showPw"> Show password</label>
        <button type="submit" class="btn">Login</button>
        <p class="switch">New here? <a href="index.php">Create an account</a></p>
    </form>
</div>

<?php page_bottom(); ?>
