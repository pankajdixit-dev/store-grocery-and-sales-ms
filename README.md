# 🛒 Cure Grocery & Sales Inventory Management System

A production-ready, cloud-optimized Web Application for Grocery and Sales Inventory Management, configured for **PHP 8.2**, **Render Docker Web Services**, and **Cloudflare D1 (SQLite over HTTPS REST API)**.

---

## 🚀 Quick Reference & Default Credentials

| Role | Username | Password | Access URL |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` | `admin123` | `/pages/index.php` (Admin Tab) |
| **Cashier** | `cashier` | `12345` | `/pages/index.php` (Cashier Tab) |
| **Database Installer** | N/A | N/A | `/db_setup.php` |
| **Health Check (JSON)**| N/A | N/A | `/db_setup.php?json=1` |

---

## 🌐 Live Cloud Deployment Architecture

- **Deployment Platform:** Render Docker Web Service (`php:8.2-apache`)
- **Database Engine:** Cloudflare D1 (`store-grocery-and-sales-ms`) accessed over HTTPS REST API v4 with Bearer token authentication
- **Reverse Proxy Protection:** Configured with `UseCanonicalName Off`, `UseCanonicalPhysicalPort Off`, dynamic `$PORT` binding, and `.htaccess` internal port stripping to prevent port `:10000` redirect loops.

---

## ⚙️ Environment Variables (Render & Cloudflare D1)

Configure the following environment variables in your Render Dashboard (`Environment` tab):

| Variable Name | Description | Example / Value |
| :--- | :--- | :--- |
| `CF_API_TOKEN` | Cloudflare API Token with D1 Edit permission | *(Your Cloudflare API Token)* |
| `CF_ACCOUNT_ID` | Cloudflare Account ID | *(Your Cloudflare Account ID)* |
| `CF_D1_DATABASE_ID` | Cloudflare D1 Database UUID | *(Your D1 Database ID)* |
| `CF_D1_DATABASE_NAME` | Cloudflare D1 Database Name (optional display) | `store-grocery-and-sales-ms` |
| `BASE_URL` | Application root URL (optional) | `https://your-app.onrender.com` |

---

## 🛠️ 1-Click Database Setup (`db_setup.php`)

This repository includes a visual web installer and health checker at `/db_setup.php`:
1. **Live Diagnostics:** Tests Cloudflare D1 API connectivity and lists all SQLite tables.
2. **1-Click SQL Importer:** Loads `db/inventory_d1.sql` and ensures all 11 tables and default records exist.
3. **Account Verification:** Confirms that `admin` and `cashier` users are active and ready.
4. **Direct Login:** One-click transition to the login dashboard.
