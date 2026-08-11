# 📦 **Warehouse Management System**

A full-featured **Warehouse Management System** built with **PHP, MySQL, HTML, CSS & JavaScript**.
Track items, record stock in / stock out, review movement history, and monitor low stock from one clean dashboard.

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/XAMPP-Ready-FB7A24?style=for-the-badge&logo=xampp&logoColor=white" alt="XAMPP" />
  <img src="https://img.shields.io/badge/cPanel-Friendly-FF6C2C?style=for-the-badge&logo=cpanel&logoColor=white" alt="cPanel" />
  <img src="https://img.shields.io/badge/License-MIT%20NC-2ea44f?style=for-the-badge" alt="License" />
</p>

✨ Feel free to explore, contribute, and enhance the project! 🚀

---

## 🎬 **Project Demo Video**

📺 Watch the full Warehouse Management System walkthrough on Google Drive (login, items, stock movements, reports & dashboard):

<p align="center">
  <a href="https://drive.google.com/file/d/1J8ewS_Bk7uMQPgOnuObiIxqD8yjxLRaz/view?usp=sharing" target="_blank" rel="noopener noreferrer">
    <img src="https://img.shields.io/badge/▶_Watch-Demo_Video-4285F4?style=for-the-badge&logo=googledrive&logoColor=white" alt="Watch Demo Video on Google Drive" />
  </a>
</p>

<p align="center">
  🔗 <a href="https://drive.google.com/file/d/1J8ewS_Bk7uMQPgOnuObiIxqD8yjxLRaz/view?usp=sharing"><b>Open demo video on Google Drive</b></a>
</p>

---

## ✨ **Features**

- 🔐 **Role-based login** — Admin and User accounts with hashed passwords
- 📦 **Item catalog** — code, name, category, location, quantity, unit, reorder level
- 🔎 **Quick search** — filter items by name, code, or category
- 📥 **Stock In / Stock Out** — record movements with notes and prevent negative stock
- 📜 **Movement history** — date range and type filters for each item
- 📊 **Reports** — warehouse-wide stock movement report with totals
- 🚨 **Low-stock dashboard** — admin view of items below quantity 10
- 📖 **In-app User Manual** — step-by-step English guide in the navigation bar
- 🛠️ **One-click Setup** — create tables and repair default accounts on a new server
- 🎨 **Modern UI** — light purple gradient theme, responsive cards and tables

---

## 🏗️ **Tech Stack**

| **Category** | **Technology** |
| --- | --- |
| 🖥️ **Frontend** | HTML5, CSS3, JavaScript |
| 🔙 **Backend** | PHP 8 (PDO, sessions) |
| 🗄️ **Database** | MySQL / MariaDB |
| 🖥️ **Environment** | XAMPP (Apache + MySQL) / cPanel |
| 🔐 **Security** | Prepared statements, XSS escaping, `password_hash` |
| 📘 **Docs** | README, CONTRIBUTING, LICENSE, User Manual |

---

## 🚀 **Getting Started**

### 1️⃣ Prerequisites
- XAMPP (Apache + MySQL) or PHP hosting with MySQL
- PHP 8+
- A modern browser (Chrome / Edge / Firefox)

### 2️⃣ Local setup (XAMPP)
1. Place the project in `C:\xampp\htdocs\warehouse`
2. Start **Apache** and **MySQL** in the XAMPP Control Panel
3. Open the installer once:
   ```text
   http://localhost/warehouse/warehouse/db/install.php
   ```
4. Open the login page:
   ```text
   http://localhost/warehouse/warehouse/public/login.php
   ```

### 3️⃣ Demo login

| Role | Username | Password |
| --- | --- | --- |
| 👨‍💼 Admin | `admin` | `admin123` |
| 👤 User | `user` | `user123` |

> 💡 If login fails on a new server, open **First-time Setup / Repair accounts** on the login page.

### 4️⃣ Deploy to cPanel / hosting
1. Create a MySQL database and user in cPanel
2. Copy `warehouse/config.local.php.example` to `warehouse/config.local.php`
3. Fill in the cPanel database name, username, and password
4. Upload the project, then open `.../warehouse/public/setup.php`
5. Click **Create / Repair Default Accounts**, then log in

---

## 🧭 **How to Use**

1. 🔐 Sign in as **admin** or **user**
2. 📦 Open **Items** to search, view, add, edit, or delete stock
3. 📥 Use **Stock In/Out** to change quantity (admin)
4. 📜 Open **History** to review movements for one item
5. 📊 Check **Reports** for warehouse-wide movement totals
6. 🚨 Open **Dashboard** to see low-stock items (admin)
7. 📖 Open **Manual** anytime from the top navigation

---

## 📁 **Project Structure**

```text
warehouse/
├── docs/screenshots/          # README project screenshots
├── warehouse/
│   ├── public/                # Login, app entry, CSS, setup
│   ├── routes/                # Items, movements, reports, dashboard, manual
│   ├── templates/             # Header, nav, footer
│   ├── lib/                   # Auth, helpers, schema bootstrap
│   ├── db/                    # Connection, install, seed
│   └── config.php             # Default DB settings
├── USER_MANUAL.md             # Full English user guide
├── README.md
├── CONTRIBUTING.md
└── LICENSE
```

---

## 🖼️ **Project Screenshots**

<table>
  <tr>
    <td align="center" width="50%">
      <img src="docs/screenshots/01-login.png" alt="Login page" width="400"/><br/>
      <b>🔐 Login</b>
    </td>
    <td align="center" width="50%">
      <img src="docs/screenshots/02-items.png" alt="Item list" width="400"/><br/>
      <b>📦 Item List</b>
    </td>
  </tr>
  <tr>
    <td align="center" width="50%">
      <img src="docs/screenshots/03-item-details.png" alt="Item details" width="400"/><br/>
      <b>🔎 Item Details</b>
    </td>
    <td align="center" width="50%">
      <img src="docs/screenshots/04-stock-movement.png" alt="Stock in and stock out" width="400"/><br/>
      <b>📥 Stock In / Out</b>
    </td>
  </tr>
  <tr>
    <td align="center" width="50%">
      <img src="docs/screenshots/05-reports.png" alt="Stock movement report" width="400"/><br/>
      <b>📊 Reports</b>
    </td>
    <td align="center" width="50%">
      <img src="docs/screenshots/06-dashboard.png" alt="Admin dashboard" width="400"/><br/>
      <b>🚨 Dashboard</b>
    </td>
  </tr>
  <tr>
    <td align="center" colspan="2">
      <img src="docs/screenshots/07-manual.png" alt="In-app user manual" width="700"/><br/>
      <b>📖 User Manual</b>
    </td>
  </tr>
</table>

---

## 🧪 **How to Test**

1. Sign in with `admin` / `admin123`
2. Add an item, then use **Stock In/Out**
3. Confirm **History** and **Reports** show the movement
4. Drop quantity below 10 and check the **Dashboard** Low badge
5. Open **Manual** from the top navigation
6. Log out, then sign in as `user` / `user123` and confirm add/edit is hidden

---

## 🤝 **Contributing**

Contributions are welcome! Please read **[CONTRIBUTING.md](CONTRIBUTING.md)** for guidelines.

💡 To contribute, fork the repo, create a feature branch, and open a pull request.

---

## 📝 **License**

This project is licensed under a **MIT Non-Commercial License** — see [LICENSE](LICENSE).

---

## ©️ **Copyright**

**Copyright © 2026 Eng Choon Hao. All Rights Reserved.**

Unauthorized copying or redistribution of this project without permission is prohibited.

---

⭐ If you find this project helpful, don't forget to **star** the repository! 🌟

Happy coding! 💻🎉
