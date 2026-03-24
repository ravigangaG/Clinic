=====================================================
HOW TO DEPLOY ON INFINITYFREE — STEP BY STEP
Primary Health Care Centre — Full PHP Deployment
=====================================================

STEP 1 — CREATE FREE ACCOUNT
1. Go to https://infinityfree.com
2. Click Sign Up — use your email
3. After login, click "Create Account"
4. Choose subdomain: primaryhealth.rf.gd (or any name)
5. Click Create — wait 5 minutes for activation

STEP 2 — CREATE MYSQL DATABASE
1. In InfinityFree dashboard, click "MySQL Databases"
2. Click "Create Database"
3. Enter database name: clinic_db
4. Set a password — SAVE IT SOMEWHERE
5. Note down these 4 things:
   - Database Host (like sql200.infinityfree.com)
   - Database Name (like if0_12345678_clinic_db)
   - Database Username (like if0_12345678)
   - Database Password (what you set)

STEP 3 — UPDATE config.php
1. Open api/config.php on your computer
2. Replace these 4 lines with YOUR details from Step 2:
   define('DB_HOST', 'YOUR_INFINITYFREE_DB_HOST');
   define('DB_NAME', 'YOUR_DATABASE_NAME');
   define('DB_USER', 'YOUR_DATABASE_USERNAME');
   define('DB_PASS', 'YOUR_DATABASE_PASSWORD');
3. Save the file

STEP 4 — IMPORT DATABASE
1. In InfinityFree dashboard click "phpMyAdmin"
2. Login with your database username and password
3. Click on your database name on the left
4. Click "Import" tab at top
5. Click "Choose File" → select database.sql
6. Click "Go"
7. You should see: Import successful ✅

STEP 5 — UPLOAD ALL FILES
1. In InfinityFree dashboard click "File Manager"
2. Open "htdocs" folder
3. Upload ALL files keeping EXACT folder structure:

   htdocs/
   ├── index.html
   ├── styles.css
   ├── script.js
   ├── admin.html
   ├── database.sql
   ├── queries.sql
   ├── api/
   │   ├── config.php  ← with your DB details updated
   │   ├── book.php
   │   └── AppointmentManager.php
   └── admin/
       ├── login.php
       ├── index.php
       ├── logout.php
       └── export.php

STEP 6 — TEST YOUR WEBSITE
Open these links in browser:

Main website:
https://primaryhealth.rf.gd/index.html

Book an appointment (test it):
https://primaryhealth.rf.gd/index.html#appointment

Admin panel:
https://primaryhealth.rf.gd/admin/login.php

Admin login details:
Username: admin
Password: admin123

=====================================================
WHAT DOCTOR/OWNER NEEDS TO DO:
=====================================================
- Nothing to install
- Just open the link on any phone or laptop
- To see bookings: open /admin/login.php
- Username: admin | Password: admin123

=====================================================
SHARE THESE LINKS WITH DOCTOR:
=====================================================
Website: https://primaryhealth.rf.gd
Admin:   https://primaryhealth.rf.gd/admin/login.php
=====================================================
