<?php
// Shared code used by every page of the store
session_start();
date_default_timezone_set("Asia/Kolkata"); // show Indian time, not server UTC

// All registered users are saved in this file (created automatically)
// shortcut: users.json can be opened from the browser; move it to MySQL for a real site
define("USERS_FILE", __DIR__ . "/users.json");

function load_users() {
    if (!file_exists(USERS_FILE)) {
        return [];
    }
    $users = json_decode(file_get_contents(USERS_FILE), true);
    return is_array($users) ? $users : [];
}

function save_users($users) {
    return file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT), LOCK_EX) !== false;
}

// Escape text before printing it in HTML (stops script injection)
function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8");
}

// Top part of every page: head, navigation bar
function page_top($title) {
    $loggedIn = isset($_SESSION["email"]);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> | SoleStreet Sneakers</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>
<body>
    <nav>
        <div class="logo">SOLE<span>STREET</span></div>
        <div class="links">
            <?php if ($loggedIn): ?>
                <a href="account.php">My Account</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="index.php">Register</a>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </div>
    </nav>
    <main>
    <?php
}

function page_bottom() {
    ?>
    </main>
    <footer>&copy; 2026 SoleStreet Sneakers. Step into style.</footer>
</body>
</html>
    <?php
}

// Table of a user's details, used on the success page and the account page
function user_table($u) {
    ?>
    <table class="details">
        <tr><td>Full Name</td><td><?= e($u["name"]) ?></td></tr>
        <tr><td>Email</td><td><?= e($u["email"]) ?></td></tr>
        <tr><td>Phone</td><td><?= e($u["phone"]) ?></td></tr>
        <tr><td>Gender</td><td><?= e($u["gender"]) ?></td></tr>
        <tr><td>Shoe Size</td><td>UK <?= e($u["size"]) ?></td></tr>
        <tr><td>Favourite Brand</td><td><?= e($u["brand"]) ?></td></tr>
        <tr><td>Preferred Styles</td><td><?= e(implode(", ", $u["styles"]) ?: "None selected") ?></td></tr>
        <tr><td>Delivery Address</td><td><?= nl2br(e($u["address"])) ?></td></tr>
        <tr><td>Newsletter</td><td><?= $u["newsletter"] ? "Subscribed" : "Not subscribed" ?></td></tr>
        <tr><td>Member Since</td><td><?= e($u["joined"]) ?></td></tr>
    </table>
    <?php
}
