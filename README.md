# PHP + MySQL Login & Signup System

Quick setup instructions:

1. Import database

   - Using MySQL CLI or phpMyAdmin, run `init_db.sql` to create the `user_auth` database and `users` table.

   ```sql
   -- from project folder
   mysql -u root -p < init_db.sql
   ```

2. Configure DB credentials

   - Edit `config.php` and set `$db_user` and `$db_pass` to match your environment.

3. Run the app

   - Place the `task2` folder under your webserver root (e.g., XAMPP `htdocs`).
   - Open `http://localhost/task2/signup.php` to create a new account, then log in at `login.php`.

Security notes:

- Passwords are hashed with `password_hash()` and verified with `password_verify()`.
- All DB interactions use prepared statements (PDO) to prevent SQL injection.

Files:

- `config.php` – DB connection and helpers
- `signup.php` – Signup form & handler
- `login.php` – Login form & handler
- `dashboard.php` – Protected page
- `logout.php` – Logs out user
- `styles.css` – Basic styling
- `init_db.sql` – DB schema
