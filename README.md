# Product Management System

A CRUD application built with PHP and MySQL. 

### Home Page
![Home Page](screenshots/home.png)

### Create/Edit Product
![Create Page](screenshots/create.png)
![Edit Page](screenshots/edit.png)

### Mobile Version 
![Mobile Version](screenshots/mobile.png)

---
### Key Features:
- **Full CRUD:** Create, Read, Update, and Delete products.
- **Image Upload:** Support for product images with automatic file cleanup on delete/update.
- **Advanced UI:** Responsive design using CSS Grid and Flexbox (no frameworks).
- **Bonus AJAX Features:** - Live Search (search as you type).
  - AJAX Pagination (change pages without refresh).
  - AJAX Delete (smooth row removal).
  - History API (URLs update dynamically).

### Setup:
1. Import `pms_db.sql` into your MySQL server.
2. Update `db.php` with your database credentials.
3. Ensure the `uploads` folder has write permissions.
