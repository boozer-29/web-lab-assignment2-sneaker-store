<?php
require "common.php";

$sizes = ["5", "6", "7", "8", "9", "10", "11", "12"];
$brands = ["Nike", "Adidas", "Puma", "New Balance", "Jordan", "Converse"];
$styleOptions = ["Running", "Basketball", "Lifestyle", "Skateboarding"];
$genders = ["Male", "Female", "Other"];

$errors = [];
$newUser = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Read and clean the submitted values
    $name = trim($_POST["name"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $size = $_POST["size"] ?? "";
    $brand = $_POST["brand"] ?? "";
    $styles = array_values(array_intersect($_POST["styles"] ?? [], $styleOptions));
    $address = trim($_POST["address"] ?? "");

    // Server-side validation (never trust the browser alone)
    if ($name === "") $errors[] = "Please enter your full name.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Please enter a valid email address.";
    if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) $errors[] = "Phone number must be 10 digits starting with 6-9.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
    if ($password !== $confirm) $errors[] = "Passwords do not match.";
    if (!in_array($gender, $genders, true)) $errors[] = "Please select your gender.";
    if (!in_array($size, $sizes, true)) $errors[] = "Please select your shoe size.";
    if (!in_array($brand, $brands, true)) $errors[] = "Please select your favourite brand.";
    if ($address === "") $errors[] = "Please enter your delivery address.";
    if (!isset($_POST["terms"])) $errors[] = "You must accept the terms and conditions.";

    $users = load_users();
    if (isset($users[$email])) $errors[] = "An account with this email already exists. Please login.";

    if (!$errors) {
        $newUser = [
            "name" => $name,
            "email" => $email,
            "phone" => $phone,
            "password" => password_hash($password, PASSWORD_DEFAULT), // stored encrypted, never as plain text
            "gender" => $gender,
            "size" => $size,
            "brand" => $brand,
            "styles" => $styles,
            "address" => $address,
            "newsletter" => isset($_POST["newsletter"]),
            "joined" => date("d M Y, h:i A"),
        ];
        $users[$email] = $newUser;
        if (!save_users($users)) {
            $errors[] = "Could not save your account. Check that the folder is writable.";
            $newUser = null;
        }
    }
}

// Keeps what the user typed in the form after an error
function old($field) {
    return e($_POST[$field] ?? "");
}

page_top("Register");
?>

<?php if ($newUser): ?>
    <!-- Shown after a successful registration -->
    <div class="card success">
        <div class="tick">&#10003;</div>
        <h1>Registration Successful!</h1>
        <p class="sub">Welcome to the crew, <?= e($newUser["name"]) ?>. Here are your details:</p>
        <?php user_table($newUser); ?>
        <a class="btn" href="login.php">Login Now</a>
    </div>

<?php else: ?>
    <div class="card">
        <h1>Join SoleStreet</h1>
        <p class="sub">Create your account to shop the latest drops.</p>

        <?php if ($errors): ?>
            <div class="errors">
                <?php foreach ($errors as $err): ?><p><?= e($err) ?></p><?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div class="errors" id="jsErrors" style="display:none;"></div>

        <form method="post" id="registerForm" novalidate>
            <div class="row">
                <label>Full Name
                    <input type="text" name="name" value="<?= old("name") ?>" placeholder="Rahul Sharma">
                </label>
                <label>Email
                    <input type="email" name="email" value="<?= old("email") ?>" placeholder="rahul@example.com">
                </label>
            </div>

            <div class="row">
                <label>Phone
                    <input type="tel" name="phone" value="<?= old("phone") ?>" placeholder="9876543210" maxlength="10">
                </label>
                <label>Gender
                    <select name="gender">
                        <option value="">-- Select --</option>
                        <?php foreach ($genders as $g): ?>
                            <option <?= ($_POST["gender"] ?? "") === $g ? "selected" : "" ?>><?= $g ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>

            <div class="row">
                <label>Password
                    <input type="password" name="password" class="pw" placeholder="At least 6 characters">
                </label>
                <label>Confirm Password
                    <input type="password" name="confirm" class="pw" placeholder="Type it again">
                </label>
            </div>
            <label class="inline"><input type="checkbox" id="showPw"> Show password</label>

            <div class="row">
                <label>Shoe Size (UK)
                    <select name="size">
                        <option value="">-- Select --</option>
                        <?php foreach ($sizes as $s): ?>
                            <option value="<?= $s ?>" <?= ($_POST["size"] ?? "") === $s ? "selected" : "" ?>>UK <?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Favourite Brand
                    <select name="brand">
                        <option value="">-- Select --</option>
                        <?php foreach ($brands as $b): ?>
                            <option <?= ($_POST["brand"] ?? "") === $b ? "selected" : "" ?>><?= $b ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>

            <p class="label">Preferred Styles</p>
            <div class="chips">
                <?php foreach ($styleOptions as $st): ?>
                    <label class="chip">
                        <input type="checkbox" name="styles[]" value="<?= $st ?>"
                            <?= in_array($st, $_POST["styles"] ?? [], true) ? "checked" : "" ?>> <?= $st ?>
                    </label>
                <?php endforeach; ?>
            </div>

            <label>Delivery Address
                <textarea name="address" rows="3" placeholder="House no, street, city, PIN"><?= old("address") ?></textarea>
            </label>

            <label class="inline"><input type="checkbox" name="newsletter" <?= isset($_POST["newsletter"]) ? "checked" : "" ?>> Send me news about new drops</label>
            <label class="inline"><input type="checkbox" name="terms"> I accept the terms and conditions</label>

            <button type="submit" class="btn">Create Account</button>
            <p class="switch">Already registered? <a href="login.php">Login here</a></p>
        </form>
    </div>
<?php endif; ?>

<?php page_bottom(); ?>
