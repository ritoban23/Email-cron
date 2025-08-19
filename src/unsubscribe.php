<?php
require_once 'functions.php';

$message = isset($_GET['msg']) ? $_GET['msg'] : '';
$email = isset($_GET['email']) ? trim($_GET['email']) : '';

//handle email submission (Step 1)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['unsubscribe_email'])) {
    $email = trim($_POST['unsubscribe_email']);
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $code = generateVerificationCode();
        if (sendUnsubscribeVerificationCode($email, $code)) {
            //redirect to same page with email in query param for Step 2
            header("Location: unsubscribe.php?email=" . urlencode($email) . "&msg=" . urlencode("Verification code sent to your email."));
            exit();
        } else {
            $message = "Failed to send verification email. Please try again.";
        }
    } else {
        $message = "Invalid email address.";
    }
}

//handle code verification (Step 2)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verification_code'])) {
    $code = trim($_POST['verification_code']);
    if (isset($_POST['code_email'])) {
        $email = trim($_POST['code_email']);
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($code) === 6 && ctype_digit($code)) {
        if (verifyUnsubCode($email, $code)) {
            if (unsubscribeEmail($email)) {
                $message = "✅You have successfully unsubscribed.";
            } else {
                $message = "⚠️Email already unsubscribed or failed to unsubscribe.";
            }
        } else {
            $message = "❌Invalid verification code.";
        }
    } else {
        $message = "⚠️Please enter a valid email and 6-digit numeric code.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Unsubscribe from XKCD Comics</title>
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="unsubscribe.css">
</head>
<body>
    <div class="container">
        <h1>Unsubscribe from XKCD Comics</h1>

        <?php if (isset($message) && $message): ?>
            <p><strong><?php echo htmlspecialchars($message); ?></strong></p>
        <?php endif; ?>

        <h2>Step 1: Enter Your Email</h2>
        <form method="post" action="">
            <input type="email" name="unsubscribe_email" value="<?= htmlspecialchars($email) ?>" placeholder="your@email.com" required>
            <button id="submit-unsubscribe" type="submit">Send Code</button>
        </form>

        <h2>Step 2: Enter Verification Code</h2>
        <form method="post" action="">
            <input type="hidden" name="code_email" value="<?= htmlspecialchars($email) ?>">
            <input type="text" name="verification_code" maxlength="6" placeholder="6-digit code" required>
            <button id="submit-verification" type="submit">Verify and Unsubscribe</button>
        </form>
    </div>
</body>
</html>

