# 🤝 Contributing to Warehouse Management System

Thank you for considering contributing to the **Warehouse Management System**! Your help makes this project better. 📦✨

## 🧾 Table of Contents

- [How to Contribute](#-how-to-contribute)
- [Contribution Guidelines](#-contribution-guidelines)
- [Pull Request Process](#-pull-request-process)
- [Reporting Issues](#-reporting-issues)
- [License](#-license)
- [Copyright Notice](#️-copyright-notice)

---

## 🛠️ How to Contribute

1. **Fork the repository** 📚
2. **Clone your fork**
   ```bash
   git clone https://github.com/YOUR_USERNAME/Warehouse-Management-System.git
   cd Warehouse-Management-System
   ```
3. **Create a new branch** 🌿
   ```bash
   git checkout -b feature/your-feature-name
   ```
4. **Run locally with XAMPP**
   - Place the project under `C:\xampp\htdocs\warehouse`
   - Start **Apache** and **MySQL**
   - Open `http://localhost/warehouse/warehouse/db/install.php` once
   - Sign in at `http://localhost/warehouse/warehouse/public/login.php`
   - Demo accounts: `admin` / `admin123` and `user` / `user123`
5. **Make your changes** ✨
6. **Test carefully** 🧪
   - Login / logout
   - Add, edit, search, and delete items (admin)
   - Stock In / Stock Out and movement history
   - Reports filters
   - Dashboard low-stock list (admin)
   - In-app **Manual** page
7. **Commit your changes** 💾
   ```bash
   git commit -m "Add: a meaningful commit message"
   ```
8. **Push to your branch** 📤
   ```bash
   git push origin feature/your-feature-name
   ```
9. **Open a Pull Request** 🔀

---

## 🧭 Contribution Guidelines

- Stay on the **PHP + MySQL + HTML + CSS + JavaScript** stack
- Match existing naming, indentation, and the light gradient UI
- Use **prepared statements** for SQL and escape output with `e()` to prevent XSS
- Do not commit secrets or `warehouse/config.local.php`
- Update `USER_MANUAL.md` and `warehouse/routes/manual.php` if you change a user-facing flow
- Keep English UI labels consistent across pages

---

## ✅ Pull Request Process

- Base your PR on `main`
- Describe **what** changed and **why**
- Link related issues when applicable
- Wait for review before merging

---

## 🐛 Reporting Issues

Found a bug or have a feature idea? Open an **Issue** with:

- Steps to reproduce
- Expected vs actual behavior
- Screenshots if it is UI related
- PHP / MySQL / browser versions if relevant
- Whether you are running on XAMPP or cPanel

---

## ©️ Copyright Notice

**Copyright © 2026 Eng Choon Hao. All Rights Reserved.**

Unauthorized copying, redistribution, or resale of this project without permission is prohibited.

---

## 📄 License

By contributing, you agree that your contributions will be licensed under the [MIT Non-Commercial License](LICENSE).

Happy coding! 💻📦
