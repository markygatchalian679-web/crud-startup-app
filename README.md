# CRUD Startup App
A simple Product / Inventory management system built with **PHP, MySQL, and Bootstrap 5**, meant to run on **XAMPP** and edited in **VS Code**.

Features: product CRUD, **Sell** (reduces stock) and **Buy/Restock** (adds stock), a dashboard with live stats, and a **Report** page with charts — all amounts shown in **Philippine Peso (₱)**.

---

## 1. Folder structure

```
crud-startup-app/
├── actions/                → form-processing scripts (INSERT/UPDATE/DELETE logic)
│   ├── add_action.php
│   ├── edit_action.php
│   ├── delete_action.php
│   ├── sell_action.php
│   └── buy_action.php
├── assets/
│   ├── css/style.css       → ALL styling lives here (nothing inline)
│   ├── js/script.js        → ALL JavaScript lives here (search, totals, confirm dialogs)
│   └── img/                → put any images/logo here
├── config/
│   └── database.php        → DB connection (PDO) + helper functions (peso(), h())
├── database/
│   └── crud_startup_db.sql → run this once to create the database + sample data
├── includes/
│   ├── header.php          → <head>, navbar include
│   ├── navbar.php           → top navigation bar
│   └── footer.php          → scripts + closing tags
├── index.php                → Dashboard (stat cards + product list)
├── add_product.php          → Add product form
├── edit_product.php         → Edit product form
├── sell_product.php         → Sell product form
├── buy_product.php          → Buy / Restock product form
└── report.php                → Sales & inventory report with charts
```

Every page follows the same pattern: `require config/database.php` → `include includes/header.php` → page content → `include includes/footer.php`. HTML, CSS and JS never mix in one file.

---

## 2. Install XAMPP (if you haven't already)

1. Download XAMPP from https://www.apachefriends.org and install it.
2. Open the **XAMPP Control Panel** and click **Start** next to both:
   - **Apache**
   - **MySQL**

---

## 3. Copy the project into `htdocs`

1. Find your XAMPP install folder (Windows: `C:\xampp`, Mac: `/Applications/XAMPP`).
2. Copy the whole `crud-startup-app` folder into:
   - Windows: `C:\xampp\htdocs\crud-startup-app`
   - Mac: `/Applications/XAMPP/xamppfiles/htdocs/crud-startup-app`
   - Linux: `/opt/lampp/htdocs/crud-startup-app`

---

## 4. Create the database

1. Open **phpMyAdmin**: go to `http://localhost/phpmyadmin` in your browser.
2. Click **Import** in the top menu.
3. Click **Choose File** and select `database/crud_startup_db.sql` from the project.
4. Click **Go** at the bottom. This creates the `crud_startup_db` database with the `products`, `sales`, and `restocks` tables, plus sample data.

*(Alternative: open the SQL tab in phpMyAdmin and paste the contents of the `.sql` file, then run it.)*

---

## 5. Open the project in VS Code

1. Open VS Code → **File → Open Folder** → select `crud-startup-app`.
2. Recommended extension: **PHP Intelephense** for autocompletion.
3. If you use a different MySQL username/password than the XAMPP default (`root` / no password), edit it in `config/database.php`.

---

## 6. Run the app

Open your browser and go to:

```
http://localhost/crud-startup-app/
```

You should see the Dashboard with stat cards and the sample product list.

---

## 7. How the CRUD flow works

| Action | Page (form) | Handler (logic) |
|---|---|---|
| Create | `add_product.php` | `actions/add_action.php` |
| Read | `index.php` (list), also used inside Edit/Sell/Buy pages | — |
| Update | `edit_product.php?id=` | `actions/edit_action.php` |
| Delete | (button inside `index.php`) | `actions/delete_action.php` |
| Sell (decrease stock) | `sell_product.php` | `actions/sell_action.php` |
| Buy/Restock (increase stock) | `buy_product.php` | `actions/buy_action.php` |
| Report | `report.php` | reads from `sales` + `restocks` tables |

Every sale and restock is logged in its own table, so `report.php` can show total revenue, restock cost, net profit, top-selling products, and category breakdown — all in ₱.

---

## 8. Customizing

- **Colors / fonts** → edit `assets/css/style.css` (all custom CSS lives at the top in `:root` variables).
- **Search / totals / confirm dialogs** → edit `assets/js/script.js`.
- **Currency** → the `peso()` helper function in `config/database.php` formats all money values; change the `₱` symbol there if needed.
- **Low stock threshold** → set per-product in the Add/Edit forms (default 5).

---

## 9. Troubleshooting

- **"Database connection failed"** → make sure MySQL is running in XAMPP and that you imported the `.sql` file.
- **Blank white page** → check the Apache error log (XAMPP Control Panel → Apache → Logs) for the PHP error.
- **Changes to CSS/JS not showing** → hard refresh your browser (Ctrl/Cmd + Shift + R) since browsers cache static files.
