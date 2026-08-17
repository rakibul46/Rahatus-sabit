CRAZY CART — LOCAL SETUP GUIDE
================================

What was added to make this runnable
-------------------------------------
Your upload only had the root .php files + crazy_cart.sql. These were missing
and have been created for you:

  includes/db/db.php          - PDO database connection ($connect)
  includes/temp/header.php    - opens the HTML page (<head>, CSS links, <body>)
  includes/temp/footer.php    - closes the page, loads JS (jQuery/Bootstrap)
  includes/temp/navbar.php    - top navigation bar (login/logout aware)
  includes/assets/css/style.css - minimal fallback styling
  includes/assets/images/*    - placeholder product images (colored boxes with
                                 labels) so pages don't show broken image icons.
                                 Swap these out with your real product photos
                                 whenever you have them — same filenames.

These are functional but plain — no animations/fonts from the original theme
(that CSS/JS was never uploaded). The site will work end-to-end; it just
won't look exactly like the final design until you drop in the real theme
assets under includes/assets/.

How to run it (XAMPP)
----------------------
1. Install XAMPP: https://www.apachefriends.org
2. Copy this whole "Crazy_Ca" folder into your XAMPP htdocs folder
   (usually C:\xampp\htdocs on Windows).
3. Open the XAMPP Control Panel and start Apache and MySQL.
4. Go to http://localhost/phpmyadmin, create a new database named
   "crazy_cart", then use the Import tab to import crazy_cart.sql.
5. Open includes/db/db.php and confirm host/db name/username/password match
   your MySQL setup (defaults: localhost / crazy_cart / root / no password,
   which matches XAMPP's default MySQL setup).
6. Visit http://localhost/Crazy_Ca/index.php in your browser.

Notes
-----
- register.php lets you create a normal user account (role defaults to
  'user'). To test the admin flow you'd need to manually set a user's
  `role` to 'admin' in phpMyAdmin, and create the missing Admin/ folder
  (login.php redirects there for admins, but it wasn't part of your
  upload either).
- cart.php uses PHP sessions, no DB table for cart — items are stored in
  $_SESSION only, so the cart empties when the session ends.
- orders.php, wishlist.php, change_password.php, and addresses.php are
  linked from dashboard.php but weren't in your upload, so those links
  will 404 until you build those pages.
