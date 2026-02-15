This README explains how to recreate and import the MySQL database for the project.

Files added:
- `create_database.sql` - SQL script that creates the `credit` database and the required tables (`users`, `client`, `cridit`, `paiement`) and inserts an example admin user.

How to import (phpMyAdmin):
1. Open phpMyAdmin (usually at http://localhost/phpmyadmin).
2. Click "Import" at the top.
3. Choose the `create_database.sql` file from this project root and click "Go".

How to import (MySQL CLI):
1. Open a terminal (PowerShell) and run:

```powershell
mysql -u root -p < "C:\xampp\htdocs\credit\create_database.sql"
```

Enter the MySQL root password when prompted (default on XAMPP is empty — just press Enter).

Notes and assumptions made while reconstructing the schema:
- The project code (in `pages/`) connects to MySQL using host `localhost`, user `root`, empty password, and database `credit`. The connection is in `pages/db.php`.
- Table names and column names were inferred from SELECT/INSERT/UPDATE/DELETE statements across the PHP files.
- `cridit` is spelled that way in the code; the SQL uses the same name so PHP queries continue to work.
- Amounts are stored as DECIMAL(10,2) to handle monetary values.
- Dates are stored as DATE (PHP code sets `date` using `date("Y-m-d")`).
- Passwords in the project are stored in plaintext (the PHP register/login use the raw value). The script inserts an example admin user with a plaintext password (`admin123`). You should update this in production and implement password hashing (password_hash/password_verify).

After import, verify in `pages/db.php` that the connection credentials match your MySQL setup. By default `pages/db.php` contains:

```php
$conn=mysqli_connect("localhost","root","","credit");
```

If your MySQL root user has a password, either set the password in `db.php` or create a dedicated MySQL user for this application and grant appropriate privileges.

Next steps / recommended improvements:
- Hash passwords using `password_hash()` and use `password_verify()` on login.
- Add a backup/export procedure for the DB (automate via `mysqldump`).
- Add some sample data for testing (clients, credits, payments).
- Consider renaming `cridit` to `credit` (requires updating all PHP references).

If you want, I can also:
- Add a small PHP script to check the DB connection and show table counts.
- Seed the DB with sample data for immediate testing.
