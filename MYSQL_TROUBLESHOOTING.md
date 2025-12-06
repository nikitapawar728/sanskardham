# MySQL Not Starting in XAMPP - Troubleshooting Guide

## Quick Fixes (Try these first)

### 1. Check if Port 3306 is Already in Use
MySQL uses port 3306 by default. If another program is using it, MySQL won't start.

**Solution:**
1. Open Command Prompt as Administrator
2. Run: `netstat -ano | findstr :3306`
3. If you see a PID (Process ID), note it down
4. Open Task Manager → Details tab → Find the process with that PID → End it
5. Try starting MySQL again in XAMPP

### 2. Change MySQL Port in XAMPP
If port 3306 is blocked, change MySQL to use a different port:

1. Click **"Config"** button next to MySQL in XAMPP
2. Select **"my.ini"** (or **"my.cnf"** on Linux/Mac)
3. Find the line: `port=3306`
4. Change it to: `port=3307` (or any free port)
5. Save the file
6. Restart MySQL in XAMPP

**Important:** Update `config.php` to use the new port:
```php
$dbHost = 'localhost:3307';  // Add :3307 if you changed the port
```

### 3. Check MySQL Error Logs
1. Click **"Logs"** button next to MySQL in XAMPP
2. Look for error messages
3. Common errors:
   - **"Access denied"** → Check database credentials in `config.php`
   - **"Port already in use"** → Change port (see #2)
   - **"Table already exists"** → Database might be corrupted

### 4. Stop Conflicting Services
If you have other MySQL/MariaDB services running:
1. Open **Services** (Win + R → `services.msc`)
2. Look for:
   - MySQL
   - MySQL80
   - MariaDB
   - MySQL57
3. Right-click → **Stop** any running MySQL services
4. Set them to **Manual** or **Disabled** to prevent auto-start
5. Try starting MySQL in XAMPP again

### 5. Check XAMPP MySQL Data Folder
If MySQL data folder is corrupted:
1. Navigate to: `C:\xampp\mysql\data\`
2. Check if the `sanskardham` folder exists
3. If files are corrupted, you may need to:
   - Backup your database (if possible)
   - Delete the `sanskardham` folder
   - Re-import `schema.sql` via phpMyAdmin

### 6. Reinstall MySQL in XAMPP (Last Resort)
1. Backup your databases (export via phpMyAdmin)
2. Stop MySQL in XAMPP
3. Navigate to: `C:\xampp\mysql\`
4. Rename the `data` folder to `data_backup`
5. Create a new `data` folder
6. Copy the `mysql` folder from `data_backup` to new `data`
7. Start MySQL
8. Re-import your databases

## Common Error Messages & Solutions

### "Error: MySQL shutdown unexpectedly"
- **Cause:** Port conflict, corrupted data, or missing dependencies
- **Fix:** Try solutions #1, #2, or #4 above

### "Access denied for user 'root'@'localhost'"
- **Cause:** Wrong password in `config.php`
- **Fix:** Check `config.php` - password should be empty `''` for default XAMPP setup

### "Can't connect to MySQL server"
- **Cause:** MySQL service not running
- **Fix:** Start MySQL in XAMPP Control Panel

## After Fixing MySQL

Once MySQL starts successfully:
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Check if `sanskardham` database exists
3. If not, create it and import `schema.sql`
4. Verify your website works: `http://localhost/sanskardham`

## Need More Help?

If none of these work:
1. Check Windows Event Viewer for detailed MySQL errors
2. Post the full error log from XAMPP MySQL Logs
3. Check XAMPP forums: https://community.apachefriends.org/

