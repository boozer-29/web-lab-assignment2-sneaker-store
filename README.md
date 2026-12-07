# SoleStreet Sneakers - Online Registration

Web Development Lab (24CSL54) - Programming Assignment 2

An online registration and login system for a sneaker store, built with HTML, CSS, JavaScript, jQuery and PHP.

## Pages
- `index.php` - Registration form; shows the submitted details on success
- `login.php` - Login with the registered email and password
- `account.php` - Account page (only for logged-in users)
- `logout.php` - Ends the session

## Features
- Form validation in the browser (jQuery) and on the server (PHP)
- Duplicate email check
- Passwords stored encrypted with `password_hash()`
- Login sessions with PHP `$_SESSION`
- Accounts saved in `users.json` (created automatically)

## How to run
Requires PHP. In this folder run:

```
php -S localhost:8000
```

Then open http://localhost:8000 in a browser.
