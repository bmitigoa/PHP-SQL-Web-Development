# 🧾 PHP Payroll Lab

This is a simple **PHP + MySQL** project built for a lab activity demonstrating basic database operations — **Create, Read, Update, and Delete (CRUD)**.  
It manages employee records in a `payroll` database using a table named `Employee`.

---

## 📘 Project Overview

The project demonstrates how to:
- Connect PHP to a MySQL database using **MySQLi**.
- Insert records into a database using an HTML form.
- Display stored data in a web page.
- Delete records from the database.
- Edit and update existing records.

---

## ⚙️ Technologies Used
- **XAMPP** (Apache + MySQL + PHP)
- **PHP (MySQLi)**
- **HTML**
- **phpMyAdmin** (for database setup)
- **GitHub** (for version control)

---

## 🧩 Database Setup

1. Start **XAMPP Control Panel** and make sure both **Apache** and **MySQL** are running.
2. Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
3. Create a new database called `payroll`.
4. Run this SQL command in the SQL tab:

   ```sql
   CREATE TABLE Employee (
     employeeId INT AUTO_INCREMENT PRIMARY KEY,
     fname VARCHAR(255),
     surname VARCHAR(255),
     height INT
   );
