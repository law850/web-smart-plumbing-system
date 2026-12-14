# 🔧 Smart Plumbing System

An AI-powered plumbing marketplace connecting customers with verified plumbers, with secure **M-Pesa STK Push** payments. Customers describe their issue, the AI matches them with the best plumber, and payment is only released after the job is accepted and completed.

🔗 **Live App:** [https://web-smart-plumbing-system-production.up.railway.app](https://web-smart-plumbing-system-production.up.railway.app)

*Developed by Lawrence & Simiyu's Tech Developers*

---

## ✨ Features

- 🤖 **AI-powered plumber matching** — classifies plumbing issues and scores plumbers by specialty, level, and rating
- 👥 **Three user roles** — Customer, Plumber, Admin
- 🛡️ **Admin-only plumber registration** — only the admin can add new plumbers to the platform
- 💳 **M-Pesa STK Push integration** — customers pay directly from their phone via Safaricom Daraja API
- 📊 **Role-based dashboards** — tailored interfaces for each role
- ⭐ **Ratings & reviews** — customers rate plumbers after each completed job
- 💰 **Automated revenue split** — 35% plumber, 65% platform
- 🧾 **Payment receipts** — printable receipt with M-Pesa code, rating, and job details
- ☁️ **Cloud-ready sessions** — database-backed PHP sessions so logins persist on Railway

---

## 🚀 How It Works

### 1. Customer Flow
1. Customer signs up and logs in.
2. Describes the plumbing issue (e.g., "My kitchen sink is blocked").
3. The AI classifies the issue and matches the best available plumber.
4. Once the plumber accepts, the customer receives an M-Pesa STK Push prompt on their phone.
5. Customer enters their M-Pesa PIN.
6. Payment is split automatically: **35% to the plumber, 65% to the platform**.
7. After the job is completed, the customer leaves a rating and review and can print/download a receipt.

### 2. Plumber Flow
1. The **Admin** registers the plumber (name, email, phone, level, specialization).
2. The plumber receives a default password: **`plumber123`**.
3. Plumber logs in and can change their password if they wish.
4. Plumber views assigned jobs, accepts or declines them, and tracks their wallet balance.
5. Plumber can request withdrawals from their wallet.

### 3. Admin Flow
1. Admin logs in to the admin dashboard.
2. Admin can view all users, plumbers, jobs, payments, reviews, and withdrawals.
3. Admin adds new plumbers (only the admin can do this).
4. Admin monitors the platform wallet and approves withdrawal requests.

---

## 🔐 Access Details

### Admin Login
- **Email:** `simiyulawrence176@gmail.com`
- **Password:** `1234567`

> ⚠️ Change this password after first login for production use.

### Plumber Login
- Plumbers are created **only by the Admin**.
- **Default password:** `plumber123`
- Plumbers can change their password after logging in.

---

## 🛠️ Tech Stack

- **Backend:** PHP (PDO + MySQL)
- **Frontend:** HTML, CSS, vanilla JavaScript
- **Payments:** Safaricom Daraja API (M-Pesa STK Push — Sandbox)
- **Database:** MySQL (Railway)
- **Hosting:** Railway (Docker + PHP 8.2)
- **Sessions:** Database-backed sessions for cloud persistence

---

## 🗄️ Database Structure

| Table | Purpose |
|-------|---------|
| `users` | All accounts (customers, plumbers, admins) |
| `plumbers` | Plumber profiles, level, wallet balance, rating |
| `jobs` | Customer requests, AI category, status |
| `payments` | M-Pesa receipts, revenue split |
| `reviews` | Customer ratings and comments |
| `withdrawals` | Plumber withdrawal requests |
| `admin_wallet` | Platform earnings |
| `sessions` | Persistent login sessions |

---

## 🚀 Local Setup

1. Clone the repo:
   ```bash
   git clone https://github.com/law850/web-smart-plumbing-system.git


## ☁️ Deployment (Railway)

This project runs live on Railway with a MySQL database.

- **Build:** Docker (`php:8.2-cli` with `pdo_mysql`)
- **Start command:** `php -S 0.0.0.0:8080`
- **Environment variables:** `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, and M-Pesa credentials
- **Sessions:** Stored in the `sessions` table so logins survive container restarts

---

## 🔒 Security Notes

- `.env` is excluded from GitHub — never commit your Daraja keys.
- Admin is the only role allowed to register plumbers.
- Passwords are hashed using PHP's `password_hash()` (bcrypt).
- Temporary import scripts are removed from the repo after use.

---

## 👨‍💻 Author

**Lawrence Makhanu** — [GitHub](https://github.com/law850)

*Built with ❤️ by Lawrence & Simiyu's Tech Developers*
