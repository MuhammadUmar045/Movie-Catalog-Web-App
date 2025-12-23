# 🎬 CineScope – Movie Catalog Web App

**CineScope** is a full-featured movie listing platform built with HTML, CSS, JavaScript, PHP, MySQL, and AJAX. It allows users to browse, search, and interact with movies, while admins manage content from a secure dashboard.

---

## 🚀 Features

### Public (User Interface)
- 🖼️ Movie Gallery with Posters & Descriptions
- 🔍 Search by Title, Genre, Year
- ⭐ Star Ratings and 💬 User Comments (AJAX)
- 📥 Download Movie Info as PDF
- 🌗 Dark Mode Toggle
- 👥 User Registration/Login System
- ❤️ Like System via AJAX
- 🔄 Live Filters with AJAX

### Admin Panel
- 🔐 Admin Login
- 📋 Manage Movies (Add/Edit/Delete)
- 👤 Manage Registered Users
- 🔗 Manually Update Download Links
- 📊 Dashboard with Stats

---

## 🛠️ Tech Stack

- **Frontend**: HTML, CSS (internal), JavaScript
- **Backend**: PHP (with MySQLi)
- **Database**: MySQL
- **AJAX**: Real-time filtering, liking, and commenting
- **PDF**: TCPDF or FPDF (based on integration)

---

## 📁 Project Structure

```bash
CineScope/
│
├── assets/
│   └── posters/         # Uploaded movie posters
│
├── includes/
│   └── db.php           # Database connection
│
├── server/
│   └── filter-movies.php
│
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   ├── add-movie.php
│   └── users.php
│
├── user/
│   ├── index.php
│   ├── login.php
│   ├── register.php
│   ├── download-movie.php
│
├── index.php            # Public home page
├── README.md
└── database.sql         # MySQL schema
