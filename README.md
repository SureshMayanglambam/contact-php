# contact-php

A plug-and-play PHP contact form powered by PHPMailer and SMTP.  
Install it on any PHP server in under a minute using the interactive CLI installer.

---

## Features

- **Interactive installer** — guided setup from the terminal, no manual file editing
- **SMTP email sending** via PHPMailer (Gmail, SendGrid, any SMTP provider)
- **Double opt-in flow** — input → confirm → send → thank you
- **Auto-reply** — sends a confirmation email to the visitor automatically
- **Admin notification** — sends a full submission email to you
- **CSRF protection** — built-in token validation on every form submission
- **Field builder** — define your form fields in one config file (`config/field-group.php`)
- **Email templates** — plain-text `.wd` template files, easy to customise
- **Security hardened** — `.htaccess` blocks direct access to `.env`, `config/`, `vendor/`
- **Zero dependencies** beyond PHP — PHPMailer is bundled, no Composer needed

---

## Quick Install

Run this single command on your server or local machine:

```bash
bash <(curl -s https://raw.githubusercontent.com/SureshMayanglambam/contact-php/main/install.sh)
```

The wizard will ask you three things:

| Prompt | Example |
|---|---|
| Install location | `/var/www/html` or `.` for current directory |
| SMTP Host | `smtp.gmail.com` |
| SMTP Port | `465` (SSL) or `587` (TLS) |
| SMTP Username | `you@gmail.com` |
| SMTP Password | `your-app-password` |

That's it. The installer copies all files and writes your `.env` automatically.

---

## Requirements

- PHP 7.4 or higher
- A web server with PHP support (Apache, Nginx, etc.)
- An SMTP account (Gmail, SendGrid, Mailgun, etc.)
- `git` and `curl` installed on your machine

---

## Folder Structure

After install, your `contact/` folder will look like this:

```
contact/
├── index.php                  ← form entry point
├── confirm.php                ← confirmation step
├── thanks.php                 ← success page
├── .env                       ← your SMTP credentials (auto-generated, never commit)
├── .env.example               ← template for reference
├── .htaccess                  ← blocks access to sensitive files
├── config/
│   ├── config.php             ← loads .env and defines SMTP constants
│   ├── form-builder.php       ← renders form fields from config
│   ├── field-group.php        ← ★ define your form fields here
│   ├── email-functions.php    ← PHPMailer send logic
│   └── form/
│       ├── index.php          ← form display + validation logic
│       ├── confirm.php        ← confirmation display logic
│       └── send.php           ← sends emails and clears session
├── templates/
│   ├── form-index.wd          ← HTML template for the form page
│   ├── form-confirm.wd        ← HTML template for the confirm page
│   ├── admin-email.wd         ← email sent to you (admin)
│   └── customer-email.wd      ← auto-reply sent to the visitor
├── assets/
│   ├── css/style.css          ← ★ customise your styles here
│   └── js/jquery-3.7.1.min.js
└── vendor/
    └── PHPMailer/             ← bundled, no install needed
```

---

## Customisation

### 1. Style the form

Edit `assets/css/style.css` — all form styles live there.

### 2. Change the form fields

Open `config/field-group.php` and add, remove, or edit fields.  
Each field is an array entry:

```php
'name' => [
    'name'        => 'name',
    'type'        => 'text',       // text, email, tel, textarea, select, radio, checkbox
    'label'       => 'Your Name',
    'required'    => true,
    'placeholder' => 'John Smith',
],
```

### 3. Edit the email templates

Open `templates/admin-email.wd` or `templates/customer-email.wd`.  
Use `[field_name]` placeholders — they are replaced with the submitted values automatically.

```
Subject: New enquiry from [name]

Name:    [name]
Email:   [email]
Message: [message]
Sent:    [datetime]
```

### 4. Set the recipient address

In `templates/admin-email.wd`, change the `送信先` (To) line:

```
送信先: you@yourdomain.com
```

---

## .env Reference

The `.env` file is created by the installer and lives at the root of your `contact/` folder.

```ini
SMTP_HOST = "smtp.gmail.com"
SMTP_USER = "you@gmail.com"
SMTP_PASS = "your-app-password"
SMTP_PORT = 465
```

> **Never commit `.env` to Git.** It is already listed in `.gitignore`.

---

## Common SMTP Settings

| Provider | Host | Port |
|---|---|---|
| Gmail | `smtp.gmail.com` | `465` (SSL) / `587` (TLS) |
| SendGrid | `smtp.sendgrid.net` | `465` / `587` |
| Mailgun | `smtp.mailgun.org` | `465` / `587` |
| Outlook / Office 365 | `smtp.office365.com` | `587` |
| Yahoo Mail | `smtp.mail.yahoo.com` | `465` |

> For Gmail, use an **App Password**, not your regular password.  
> [How to create a Gmail App Password →](https://support.google.com/accounts/answer/185833)

---

## Security Notes

- `.env` is blocked from browser access via `.htaccess`
- `config/` and `vendor/` directories are also blocked
- CSRF tokens are generated per session and validated on every POST
- File permissions on `.env` are set to `600` by the installer

---

## Manual Install (without the installer)

If you prefer to set up manually:

```bash
git clone https://github.com/SureshMayanglambam/contact-php.git
cd contact-php
cp .env.example .env
```

Then edit `.env` with your SMTP credentials and upload the folder to your server.

---

## License

MIT — free to use, modify, and distribute.
