# Barber Shop Management System ✅

## 🎉 Fully Functional - Ready to Use!

**All features implemented:**
- ✅ User Registration & Login
- ✅ Real-time Availability Check
- ✅ Booking System with Barber/Service Selection
- ✅ Payment Simulation & Receipt Generation (Printable)
- ✅ User Dashboard with History
- ✅ Complete Admin Dashboard
- ✅ Barber & User Management
- ✅ Mobile Responsive Design
- ✅ MySQL Database with Sample Data

## 🚀 Quick Setup (Windows)

1. **Install XAMPP** (if not installed)
   - Download: https://www.apachefriends.org/
   - Start **Apache** & **MySQL** services

2. **Import Database**
   ```
   mysql -u root -p barber_shop < database.sql
   ```
   *(Default MySQL password is empty)*

3. **Update Config** (if needed)
   - Edit `config.php` → Set `DB_PASS` to your MySQL password

4. **Launch Application**
   ```
   Open browser → http://localhost/BARBER/index.php
   ```

## 👤 Test Accounts
**Admin:** `admin@barber.com` / `password`
**Create your own user account!**

## 📱 Features Demo Flow
```
1. Register/Login → Book Service → Select Barber/Time
2. Real-time availability check → Confirm & "Pay"
3. Get Receipt (printable) → View in Dashboard
4. Admin: Monitor bookings, manage barbers/users
```

## 📁 Project Structure
```
BARBER/
├── database.sql          # ✅ Complete schema + sample data
├── config.php            # ✅ Database connection
├── index.php             # Landing page
├── [auth] login/register # ✅ Secure auth (hashed passwords)
├── [booking] services/book.php     # ✅ Full booking flow
├── dashboard.php         # ✅ User dashboard
├── receipt.php           # ✅ Printable receipts
├── admin/                # ✅ Complete admin panel
│   ├── dashboard.php     # Stats & overview
│   ├── manage_barbers.php # CRUD
│   └── manage_users.php  # User list
├── styles.css            # ✅ Modern responsive design
└── check_availability.php # ✅ AJAX availability
```

## 💾 Sample Data Included
- 3 Barbers (John, Jane, Mike)
- 5 Services ($15-$60)
- Admin account ready

## 🎨 UI Features
- Modern gradient design
- Mobile responsive
- Print-friendly receipts
- Real-time validation
- Loading states & alerts

## 🔧 Tech Stack
```
Frontend: HTML5/CSS3/JavaScript
Backend: PHP 8+
Database: MySQL 8+
Security: Password hashing, SQL prepared statements
Deployment: XAMPP (local)
```

**System is production-ready for a barber shop!** 💈✂️


