<?php
require_once 'functions.php';

$message = "";
$emailPrefill = '';

//handle email submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //step 1: Email submission
    if (isset($_POST['submit_email']) && isset($_POST['email'])) {
        $email = trim($_POST['email']);
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $code = generateVerificationCode();
            if (sendVerificationEmail($email, $code)) {
                $message = "Verification code sent to your email.";
                $emailPrefill = $email;
            } else {
                $message = "Failed to send verification email.";
            }
        } else {
            $message = "Invalid email address.";
        }
    }

    //step 2: Code verification
    if (isset($_POST['submit_verification'], $_POST['email'], $_POST['verification_code'])) {
        $email = trim($_POST['email']);
        $code = trim($_POST['verification_code']);
        $emailPrefill = $email;

        if (strlen($code) === 6 && ctype_digit($code)) {
            if (verifyCode($email, $code)) {
                if (registerEmail($email)) {
                    $message = "✅ Email verified and registered successfully!";
                } else {
                    $message = "⚠️ Email already registered or failed to register.";
                }
            } else {
                $message = "❌ Invalid verification code.";
            }
        } else {
            $message = "⚠️ Verification code must be a 6-digit number.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>XKCD Email Subscription</title>
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:wght@400;700&display=swap" rel="stylesheet">
    <link rel = "stylesheet" href ="index.css">
</head>
<body>
    <div class="container">
        <h1>XKCD Comic Subscription</h1>

        <?php if (isset($message) && $message): ?>
            <p><strong><?= htmlspecialchars($message) ?></strong></p>
        <?php endif; ?>

        <h2>Step 1: Enter Your Email</h2>
        <form method="POST">
            <input type="email" name="email" value="<?= htmlspecialchars($emailPrefill) ?>" placeholder="your@email.com" required>
            <button type="submit" name="submit_email" id="submit-email">Submit</button>
        </form>

        <h2>Step 2: Enter Verification Code</h2>
        <form method="POST">
            <input type="hidden" name="email" value="<?= htmlspecialchars($emailPrefill) ?>">
            <input type="text" name="verification_code" maxlength="6" placeholder="6-digit code" required>
            <button type="submit" name="submit_verification" id="submit-verification">Verify</button>
        </form>
    </div>
</body>
</html>

