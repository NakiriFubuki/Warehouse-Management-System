# Warehouse Management System — User Manual

**Copyright © 2026 Eng Choon Hao. All Rights Reserved.**

This guide explains how to set up and use the Warehouse Management System step by step.

---

## Table of Contents

1. [What This System Does](#1-what-this-system-does)
2. [Roles and Default Accounts](#2-roles-and-default-accounts)
3. [First-Time Setup](#3-first-time-setup)
4. [How to Log In](#4-how-to-log-in)
5. [Using Items](#5-using-items)
6. [Stock In / Stock Out](#6-stock-in--stock-out)
7. [Viewing Movement History](#7-viewing-movement-history)
8. [Reports](#8-reports)
9. [Dashboard (Admin Only)](#9-dashboard-admin-only)
10. [How to Log Out](#10-how-to-log-out)
11. [Troubleshooting](#11-troubleshooting)

---

## 1. What This System Does

The Warehouse Management System helps you:

- Keep a list of warehouse items (code, name, category, location, quantity)
- Record stock in and stock out movements
- Search and filter items
- View movement history and reports
- Monitor low-stock items (admin dashboard)

---

## 2. Roles and Default Accounts

| Role  | Username | Password  | What you can do                                      |
|-------|----------|-----------|------------------------------------------------------|
| Admin | `admin`  | `admin123`| Full access: add/edit/delete items, stock in/out, dashboard |
| User  | `user`   | `user123` | View items, history, and reports (read-only style)   |

> Change these passwords in production after first login if possible.

---

## 3. First-Time Setup

### Local (XAMPP)

1. Make sure **Apache** and **MySQL** are running in XAMPP.
2. Place the project under `C:\xampp\htdocs\warehouse`.
3. Open a browser and go to:  
   `http://localhost/warehouse/warehouse/db/install.php`
4. Wait until you see **Install finished**.
5. Open the login page:  
   `http://localhost/warehouse/`  
   or  
   `http://localhost/warehouse/warehouse/public/login.php`

### Online (cPanel / hosting)

1. Upload the full project folder to `public_html/warehouse/`.
2. Create a MySQL database and user in cPanel.
3. Copy `warehouse/config.local.php.example` to `warehouse/config.local.php`.
4. Fill in your database name, username, and password.
5. Open:  
   `https://your-domain.com/warehouse/warehouse/db/install.php`
6. After install succeeds, open:  
   `https://your-domain.com/warehouse/`

---

## 4. How to Log In

1. Open the login page.
2. Enter **Username** and **Password**  
   (defaults `admin` / `admin123` may already be filled in).
3. Click **Login**.
4. You will be taken to the **Item List** page.

If login fails:

- Confirm you ran the install script.
- Check username and password carefully.
- Confirm the database settings in `config.php` or `config.local.php`.

---

## 5. Using Items

### 5.1 Browse the item list

1. Click **Items** in the top navigation.
2. You will see a table with Code, Name, Category, Location, Quantity, Unit, and Reorder Level.
3. A red **Low** badge appears when quantity is below 10.

### 5.2 Search for an item

1. On the Item List page, use the search boxes:
   - **Name**
   - **Code**
   - **Category**
2. Click **Search**.
3. Matching items will appear in the table.

### 5.3 View item details

1. Click an item **Name**, or click **Details**.
2. You will see full item information and recent movements.
3. Click **Back to List** to return.

### 5.4 Add a new item (Admin only)

1. On the Item List page, click **Add Item**.
2. Fill in the form:
   - **Code\*** (required, unique)
   - **Name\*** (required)
   - **Category**
   - **Location**
   - **Quantity**
   - **Unit\*** (required, e.g. box, pc, roll)
   - **Reorder Level**
3. Click **Save**.
4. The new item appears in the Item List.

### 5.5 Edit an item (Admin only)

1. Find the item in the list.
2. Click **Edit**.
3. Update the fields you need.
4. Click **Save**.

### 5.6 Delete an item (Admin only)

1. Find the item in the list.
2. Click **Delete**.
3. Confirm the deletion.
4. Click **Confirm Delete**.

> Warning: deleting an item also removes its related stock movements.

---

## 6. Stock In / Stock Out

*(Admin only)*

### 6.1 Record a stock movement

1. Open the Item List.
2. Click **Stock In/Out** for the item you want.
3. Choose **Type**:
   - **Stock In** — increase quantity
   - **Stock Out** — decrease quantity
4. Enter **Quantity** (must be greater than 0).
5. Optionally add a **Note**.
6. Click **Save**.

### 6.2 Important rules

- Stock Out is blocked if it would make quantity negative.
- After saving, the item quantity updates automatically.
- A movement record is stored for history and reports.

---

## 7. Viewing Movement History

1. On the Item List, click **History** for an item.
2. You will see past Stock In / Stock Out records.
3. Optional filters:
   - **From** / **To** dates
   - **Type** (All / Stock In / Stock Out)
4. Click **Filter**.
5. Totals for In, Out, and Current Stock are shown above the table.

---

## 8. Reports

1. Click **Reports** in the navigation.
2. Set filters if needed:
   - Date range (**From** / **To**)
   - Movement type
   - Specific item or **All Items**
3. Click **Search**.
4. Review the movement list and the **Total In** / **Total Out** badges.

---

## 9. Dashboard (Admin Only)

1. Log in as **admin**.
2. Click **Dashboard**.
3. You will see:
   - **Total Items** count
   - **Low Stock** items (quantity less than 10)
4. From a low-stock row you can:
   - Click **Stock In** to replenish
   - Click **Edit** to update the item

---

## 10. How to Log Out

1. Click **Logout (your-username)** on the right side of the navigation bar.
2. You will return to the login page.

---

## 11. Troubleshooting

| Problem | What to try |
|---------|-------------|
| 404 Not Found | Confirm files were uploaded under `public_html/warehouse/` and `index.php` exists. |
| Database not initialized | Run `/warehouse/warehouse/db/install.php`. |
| Cannot log in | Check default accounts and that install/seed completed. |
| Stock Out rejected | Quantity is larger than current stock. Use a smaller number. |
| Blank page / PHP error | Check `config.local.php` database credentials. |
| Need help inside the app | After login, open **Manual** in the top navigation. |

---

## Quick Start Checklist

1. Start Apache + MySQL (or configure hosting DB).
2. Run the install script once.
3. Log in with `admin` / `admin123`.
4. Add items.
5. Record Stock In / Stock Out.
6. Check Reports and Dashboard.
7. Log out when finished.

---

For in-app help, open **Manual** from the navigation bar after logging in.
