<?php
require "common.php";

// Only logged-in users can see this page
$users = load_users();
$email = $_SESSION["email"] ?? "";
if (!isset($users[$email])) {
    header("Location: login.php");
    exit;
}
$user = $users[$email];

page_top("My Account");
?>

<div class="card">
    <h1>Hey <?= e(explode(" ", $user["name"])[0]) ?>, you're logged in!</h1>
    <p class="sub">Here is your SoleStreet profile.</p>
    <?php user_table($user); ?>
    <a class="btn" href="logout.php">Logout</a>
</div>

<?php page_bottom(); ?>
