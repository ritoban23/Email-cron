<?php
require_once __DIR__ . '/config.php';

/**
 * Generate a 6-digit numeric verification code.
 */
function generateVerificationCode(): string {
  return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    // TODO: Implement this function
}

/**
 * Send a verification code to an email.
 */
function sendVerificationEmail(string $email, string $code): bool {
  $subject = "Your Verification Code";
  $message = "
        <html>
        <head>
            <title>Your Verification Code</title>
        </head>
        <body>
            <p>Your verification code is: <strong>$code</strong></p>
        </body>
        </html>
    ";

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: no-reply@example.com\r\n";
  

  $mailSent = mail($email, $subject, $message, $headers);

  if ($mailSent) {
      $file = __DIR__ . '/verification_codes.json';

        //load existing codes or start fresh
      $codes = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

        //add or update the code for the email
      $codes[$email] = $code;

        //save back to file
      file_put_contents($file, json_encode($codes, JSON_PRETTY_PRINT));
  }
  
  return $mailSent;

    // TODO: Implement this function
}

/**
 * Register an email by storing it in a file.
 */
function registerEmail(string $email): bool {
  $file = __DIR__ . '/registered_emails.txt';

  $emails = file_exists($file) ? file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
  if(in_array($email, $emails)){
    return false;
  }

  return file_put_contents($file, $email . PHP_EOL, FILE_APPEND | LOCK_EX) !== false;
    // TODO: Implement this function
}

/**
 * Unsubscribe an email by removing it from the list.
 */
function unsubscribeEmail(string $email): bool {
  $file = __DIR__ . '/registered_emails.txt';

  if (!file_exists($file)) {
        return false;
    }

  $emails = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  if(!in_array($email, $emails)){
    return false;
  }
  $updatedEmails = array_filter($emails, fn($e) => trim($e) !== $email);
  
  return file_put_contents($file, implode(PHP_EOL, $updatedEmails) . PHP_EOL, LOCK_EX) !== false;
    // TODO: Implement this function
}

/**
 * Fetch random XKCD comic and format data as HTML.
 */
function fetchAndFormatXKCDData(): string {
    $maxComicId = 2900;
    $randomId = rand(1, $maxComicId);
    $url = "https://xkcd.com/{$randomId}/info.0.json";

    $json = @file_get_contents($url); // @ suppresses errors (e.g., for invalid IDs)
    if ($json === false) {
        return "<p>Failed to fetch XKCD comic.</p>";
    }

    $data = json_decode($json, true);

    //$title = htmlspecialchars($data['title']);
    $imgUrl = htmlspecialchars($data['img']);
    //$alt = htmlspecialchars($data['alt']);
    //$comicLink = "https://xkcd.com/{$randomId}";
   
    $html = "
        <h2>XKCD Comic</h2>
        <img src=\"{$imgUrl}\" alt=\"XKCD Comic\">
        <p><a href=\"#\" id=\"unsubscribe-button\">Unsubscribe</a></p>
    ";

    return $html;

    // TODO: Implement this function
}

/**
 * Send the formatted XKCD updates to registered emails.
 */
function sendXKCDUpdatesToSubscribers(): void {
  $file = __DIR__ . '/registered_emails.txt';

  if (!file_exists($file)) {
      return; 
  }

  $emails = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  if (empty($emails)) {
      return; 
  }

  $comicHtml = fetchAndFormatXKCDData();

  foreach($emails as $email){
    $subject = "Your XKCD Comic";
    // For production or testing unsusbscribe button feature: use this in place of the '#' in the unsusbscribe button
    // $unsubscribeLink = BASE_URL . "unsubscribe.php?email=" . urlencode($email);
    //and remove the unsubscribe button from fetchAndFormatXKCDData() and add it here as the $email variable is not defined there


    $body = "
            <html>
            <body>
                {$comicHtml}
            </body>
            </html>
        ";
    
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: no-reply@example.com\r\n";

    mail($email, $subject, $body, $headers);
  }

    // TODO: Implement this function
}

function verifyCode($email, $code): bool {
    $codeFile = __DIR__ . '/verification_codes.json';

    if (!file_exists($codeFile)) {
        return false;
    }

    $codeData = json_decode(file_get_contents($codeFile), true);

    
    if (isset($codeData[$email]) && $codeData[$email] === $code) {
        
        unset($codeData[$email]);
        file_put_contents($codeFile, json_encode($codeData, JSON_PRETTY_PRINT));

        return true;
    }

    return false;
}

function verifyUnsubCode($email, $code): bool {
    $codeFile = __DIR__ . '/unsub_codes.json';

    if (!file_exists($codeFile)) {
        return false;
    }

    $codeData = json_decode(file_get_contents($codeFile), true);

    
    if (isset($codeData[$email]) && $codeData[$email] === $code) {
        
        unset($codeData[$email]);
        file_put_contents($codeFile, json_encode($codeData, JSON_PRETTY_PRINT));

        return true;
    }

    return false;
}

function sendUnsubscribeVerificationCode(string $email, string $code): bool {
    $subject = "Confirm Un-subscription";
    $message = "
        <html>
        <head>
            <title>Unsubscribe Verification</title>
        </head>
        <body>
            <p>To confirm un-subscription, use this code: <strong>$code</strong></p>
        </body>
        </html>
    ";

    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: no-reply@example.com\r\n";

    $mailSent = mail($email, $subject, $message, $headers);

    if ($mailSent) {
        $file = __DIR__ . '/unsub_codes.json';

        //load existing codes or start fresh
        $codes = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

        //store the code
        $codes[$email] = $code;

        //save back to file
        file_put_contents($file, json_encode($codes, JSON_PRETTY_PRINT));
    }

    return $mailSent;
}
