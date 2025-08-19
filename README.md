# XKCD Email Subscription Service

This is an improved PHP-based email verification and subscription system where users can register with their email, receive verification codes, and subscribe to get random XKCD comics delivered daily. The system includes automated CRON jobs for comic delivery and comprehensive unsubscribe functionality.

## ✨ Features

- **Email Verification System**: Secure registration with 6-digit verification codes
- **Daily XKCD Comics**: Automated delivery of random XKCD comics via CRON jobs
- **Unsubscribe Feature**: Easy opt-out with email verification
- **File-based Storage**: Uses text files and JSON for data persistence
- **Responsive Design**: Clean, modern UI with CSS styling
- **Error Handling**: Comprehensive validation and error messaging

## 🛠️ Technology Stack

- **Backend**: PHP 8.3+
- **Frontend**: HTML5, CSS3
- **Data Storage**: File-based (TXT, JSON)
- **Email**: PHP mail() function
- **Automation**: CRON jobs for scheduled tasks

## 📂 Project Structure

```
src/
├── config.php          # Configuration settings
├── functions.php       # Core functionality
├── index.php          # Main registration page
├── index.css          # Styling for main page
├── unsubscribe.php    # Unsubscribe handling
├── unsubscribe.css    # Styling for unsubscribe page
├── cron.php           # CRON job for sending comics
├── test_send.php      # Testing email functionality
├── setup_cron.sh      # CRON setup script
├── registered_emails.txt     # Registered user emails
├── verification_codes.json  # Temporary verification codes
├── unsub_codes.json         # Unsubscribe verification codes
└── cron_log.txt            # CRON job logs
```

## 🚀 Installation & Setup

1. **Clone the repository**:
   ```bash
   git clone [your-repo-url]
   cd xkcd-email-subscription
   ```

2. **Configure your web server** (Apache/Nginx) to serve the `src/` directory

3. **Set up email configuration** in `config.php`

4. **Set up CRON job** for daily comic delivery:
   ```bash
   chmod +x src/setup_cron.sh
   ./src/setup_cron.sh
   ```

## 🎯 How It Works

1. **Registration**: Users enter their email and receive a 6-digit verification code
2. **Verification**: Users enter the code to complete registration
3. **Daily Comics**: CRON job sends random XKCD comics to all registered users
4. **Unsubscribe**: Users can unsubscribe via email verification process

## 🧪 Testing

Use `test_send.php` to test email functionality before deployment.

---

## 📌 Features to Implement

### 1️⃣ **Email Verification**
- Users enter their email in a form.
- A **6-digit numeric code** is generated and emailed to them.
- Users enter the code in the form to verify and register.
- Store the verified email in `registered_emails.txt`.

### 2️⃣ **Unsubscribe Mechanism**
- Emails should include an **unsubscribe link**.
- Clicking it will take user to the unsubscribe page.
- Users enter their email in a form.
- A **6-digit numeric code** is generated and emailed to them.
- Users enter the code to confirm unsubscription.

### 3️⃣ **XKCD Comic Subscription**
- Every 24 hours, cron job should:
  - Fetch data from `https://xkcd.com/[randomComicID]/info.0.json`.
  - Format it as **HTML (not JSON)**.
  - Send it via email to all registered users.

---

## 📜 File Details & Function Stubs

You **must** implement the following functions inside `functions.php`:

```php
function generateVerificationCode() {
    // Generate and return a 6-digit numeric code
}

function registerEmail($email) {
    $file = __DIR__ . '/registered_emails.txt';
    // Save verified email to registered_emails.txt
}

function unsubscribeEmail($email) {
    $file = __DIR__ . '/registered_emails.txt';
    // Remove email from registered_emails.txt
}

function sendVerificationEmail($email, $code) {
    // Send an email containing the verification code
}

function verifyCode($email, $code) {
    // Check if the provided code matches the sent one
}

function fetchAndFormatXKCDData() {
    // Fetch latest data from XKCD API and format as HTML
}

function sendXKCDUpdatesToSubscribers() {
    $file = __DIR__ . '/registered_emails.txt';
    // Send formatted XKCD data to all registered emails
}
```
## 🔄 CRON Job Implementation

📌 You must implement a **CRON job** that runs `cron.php` every 24 hours.

📌 **Do not just write instructions**—provide an actual **setup_cron.sh** script inside `src/`.

📌 **Your script should automatically configure the CRON job on execution.**

---

### 🛠 Required Files

- **`setup_cron.sh`** (Must configure the CRON job)
- **`cron.php`** (Must handle sending XKCD comics)

---

### 🚀 How It Should Work

- The `setup_cron.sh` script should register a **CRON job** that executes `cron.php` every 24 hours.
- The CRON job **must be automatically added** when the script runs.
- The `cron.php` file should actually **fetch random XKCD comic** and **send emails** to registered users.

---

## 📩 Email Handling

✅ The email content must be in **HTML format** (not JSON).

✅ Use **PHP's `mail()` function** for sending emails.

✅ Each email should include an **unsubscribe link**.

✅ Unsubscribing should trigger a **confirmation code** before removal.

✅ Store emails in `registered_emails.txt` (**Do not use a database**).

---

## ❌ Disqualification Criteria

🚫 **Hardcoding** verification codes.

🚫 **Using a database** (use `registered_emails.txt`).

🚫 **Modifying anything outside** the `src/` directory.

🚫 **Changing function names**.

🚫 **Not implementing a working CRON job**.

🚫 **Not formatting emails as HTML**.

---
## 📌 Input & Button Formatting Guidelines

### 📧 Email Input & Submission Button:
- The email input field must have `name="email"`.
- The submit button must have `id="submit-email"`.

#### ✅ Example:
```html
<input type="email" name="email" required>
<button id="submit-email">Submit</button>
```
---
### 🔢 Verification Code Input & Submission Button:

- The verification input field must have `name="verification_code"`.
- The submit button must have `id="submit-verification"`.

#### ✅ Example:
```html
<input type="text" name="verification_code" maxlength="6" required>
<button id="submit-verification">Verify</button>
```
---
### 🚫 Unsubscribe Email & Submission Button
- The unsubscribe input field must have `name="unsubscribe_email"`.
- The submit button must have `id="submit-unsubscribe"`.
#### ✅ Example:
```html
<input type="email" name="unsubscribe_email" required>
<button id="submit-unsubscribe">Unsubscribe</button>
```
---
### 🚫 Unsubscribe Code Input & Submission Button
- The unsubscribe code input field must have `name="verification_code"`.
- The submit button must have `id="submit-verification"`.
#### ✅ Example:
```html
<input type="text" name="verification_code" maxlength="6" required>
<button id="submit-verification">Verify</button>
```
---

## 📩 Email Content Guidelines

#### ✅ Verification Email:
- **Subject:** `Your Verification Code`
- **Body Format:**
```html
<p>Your verification code is: <strong>123456</strong></p>
```
- Sender: no-reply@example.com
---

### 📩 Email Content Guidelines

⚠️ Note: The Subject and Body of the email must strictly follow the formats below, including the exact HTML structure.

#### ✅ XKCD Comic Email:
- **Subject:** `Your XKCD Comic`
- **Body Format:**
```html
<h2>XKCD Comic</h2>
<img src="image_url_here" alt="XKCD Comic">
<p><a href="#" id="unsubscribe-button">Unsubscribe</a></p>
```
---
### ✅ Unsubscribe Confirmation Email:
- **Subject:** `Confirm Un-subscription`
- **Body Format:**
```html
<p>To confirm un-subscription, use this code: <strong>654321</strong></p>
```
---
