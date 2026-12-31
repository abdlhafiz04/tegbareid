# Abdlhafiz — Single-Page Portfolio (PHP + HTML + CSS)

A simple, one-page portfolio for customers to find and message **Abdlhafiz** for **Coding**, **Video Editing**, and **Graphic Design** — with **no JavaScript**.

## Files
- `index.php` — All-in-one page (PHP contact form + HTML + CSS)
- `index.html` & `style.css` — Static HTML/CSS version (no PHP needed)

## How to Run `index.php` Locally
Using PHP built-in server:
```
cd portfolio
php -S localhost:8000
```
Then open `http://localhost:8000` in your browser.
(Or copy `index.php` into XAMPP's `htdocs/` folder and open `http://localhost/index.php`.)

## Customer Messages
Messages sent through the contact form are saved to `messages.txt` in the same folder.
To also receive them by email on a live web host, uncomment the `mail()` block inside `index.php`.

## Edit Your Info
At the top of `index.php`, update:
- `$owner_name_en` / `$owner_name_am`
- `$email`
- `$telegram` / `$telegram_url`
- `$phone`
