# Developer Notes for XKCD Email System

This folder contains the core source code for the XKCD email subscription/unsubscription system.

## ⚙️ Local Development Setup

### PHP Version
- Developed and tested with **PHP 8.4.7** on **Windows**

### Email Sending (msmtp)
- Used **msmtp** as a lightweight SMTP relay.
- Configured via `php.ini`: sendmail_path = "C:\path\to\msmtp.exe -t --file=C:\path\to\msmtprc"
- Emails are sent using PHP’s built-in `mail()` function, which is routed via msmtp.

### Logs
- Check email delivery logs at: C:\path\to\msmtp.log
---

## 📁 Code Structure Overview

| File                 | Purpose                                                              |
|----------------------|----------------------------------------------------------------------|
| `index.php`          | Subscription UI + backend logic with email verification              |
| `unsubscribe.php`    | Unsubscribe UI + backend logic with verification code flow           |
| `functions.php`      | Shared logic for sending emails, verifying codes, file handling      |
| `config.php`         | Base URL constant and shared configuration values                    |
| `index.css`          | Styling for subscription page                                         |
| `unsubscribe.css`    | Styling for unsubscribe page                                          |
| `cron.php`           | Script to fetch XKCD comic and send it to subscribers via email      |
| `setup_cron.sh`      | Linux shell script to automate the `cron.php` execution via CRON     |
| `verification_codes.json` | Stores subscription verification codes (temporary)             |
| `unsub_codes.json`   | Stores unsubscribe verification codes (temporary)                    |
| `registered_emails.txt` | List of active, verified subscriber emails                        |
| `cron_log.txt`      | Logs the date and time of every time your cron job runs               |

---

## ✅ Notes on Implementation

- Verification codes are 6-digit numeric strings.
- Emails are validated using `filter_var()`.
- JSON and text file formats were chosen for simplicity and clarity.
- Verification codes are removed after successful validation.
- Basic CSS added for visual clarity without dependency on frameworks.

---

## 🧼 Cleanup

All temporary verification codes are stored in `.json` files and are cleared upon successful verification to avoid clutter or reuse.

---
⏰ **Running `cron.php` (Automated Email Delivery)**

### Option 1: Linux/WSL CRON Setup

Use the provided `setup_cron.sh` to schedule daily comic emails:

```sh
chmod +x setup_cron.sh
./setup_cron.sh
```

- The script assumes `cron.php` is in the same directory and schedules it to run daily.
---

### Option 2: Manually Run via Terminal

You can test the comic delivery manually:

```sh
php cron.php
```

It will send an XKCD comic to all verified email addresses in `registered_emails.txt`.