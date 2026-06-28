# Deployment Guide - api-JDA to SmarterASP.net

## Step 1: Register at SmarterASP.net

1. Go to: https://www.smarterasp.net
2. Click **Sign Up**
3. Register with:
   - Username: `apiJDA` (use your initials)
   - Password: (your chosen password)
   - Email: (your email)

## Step 2: Create Website

1. Login to SmarterASP
2. Click **Websites** in menu
3. Set website root folder name: `api-JDA`
4. Tick **I Understand** checkbox
5. Click **Next** → **Submit**

## Step 3: Create Database

1. Click **Databases** → **MySQL Database** → **+ Add Database**
2. Note these credentials (save in Notepad):
   ```
   Username: aXXXXX_apiJDA
   Database: db_aXXXXX_apiJDA
   Server: mysql50XX.site4now.net
   Password: (your password)
   ```

## Step 4: Backup Local Database

### Using phpMyAdmin:

1. Open: `http://localhost/phpmyadmin`
2. Select database `api_db_JDA`
3. Click **Export** tab
4. Select **Custom** → Select all tables
5. Click **Go** → saves `api_db_JDA.sql`

### Edit SQL File:

1. Open `api_db_JDA.sql` in text editor
2. Find & Replace `api_db_JDA` → `db_aXXXXX_apiJDA` (3 occurrences)
3. Save the file

## Step 5: Import Database to Cloud

1. Login to SmarterASP → Click **PHPMyAdmin**
2. Login with cloud credentials
3. Click **Import** tab
4. Choose the edited SQL file
5. Click **Go**

## Step 6: Update Files for Deployment

### Update `config/database.php`:

```php
private $host = "mysql50XX.site4now.net";  // your server
private $db_name = "db_aXXXXX_apiJDA";      // your DB name
private $username = "aXXXXX_apiJDA";        // your username
private $password = "your_password";        // your password
```

### Update `config/core.php`:

```php
$home_url = "http://apiJDA-001-site1.btempurl.com/";
```

### Update `app/app.js`:

```javascript
function getUrl(){
    return "http://apiJDA-001-site1.btempurl.com/";
}
```

## Step 7: Compress Project

1. Go to: `C:\xampp\htdocs\module5-files\api-JDA`
2. Select all files (Ctrl+A)
3. Right-click → **Add to archive** (WinRAR)
4. Name: `api-JDA.rar`

## Step 8: Upload to SmarterASP

1. Login to SmarterASP
2. Click **Files** → Click `api-JDA` folder
3. Delete `default.asp`
4. Click **Upload** icon
5. Choose `api-JDA.rar` → Click **Upload**
6. Tick the uploaded zip → Click **Unzip**
7. Select `api-JDA` directory → Tick **Overwrite** → Submit

## Step 9: Test Live Website

Open browser and visit your SmarterASP domain:
```
http://apiJDA-001-site1.btempurl.com/
```

---

## JDA-Specific Settings

When registering and configuring:

| Setting | JDA Value |
|---------|-----------|
| Username | `apiJDA` |
| Website folder | `api-JDA` |
| Database name | `db_aXXXXX_apiJDA` |
| Domain | `http://apiJDA-001-site1.btempurl.com/` |

Replace `aXXXXX` with your actual SmarterASP ID.

---

## Troubleshooting

### Error: "Connection error"
- Check `database.php` credentials are correct
- Make sure you replaced `api_db_JDA` in SQL file before importing

### Error: "404 Not Found"
- Check all files uploaded correctly
- Verify folder structure matches

### Error: "CORS policy"
- Make sure your PHP files have:
  ```php
  header("Access-Control-Allow-Origin: *");
  ```

### Login doesn't work
- Make sure `tbluser` table is in cloud database
- Re-export SQL with correct replacements

---

## Notes

- All variable names use `JDA` suffix
- Database name: `api_db_JDA`
- Default login: `001` / `JDA123`
- Files are already configured for deployment