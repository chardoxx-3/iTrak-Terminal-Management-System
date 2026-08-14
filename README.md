# 🚌 iTrak Terminal Management System

A web-based **Terminal Management System** designed to streamline transportation terminal operations by providing real-time driver tracking, RFID-based attendance, route management, and comprehensive reporting for terminal administrators, drivers, and passengers.

## 🚀 Project Overview

The application is built with **PHP**, **CodeIgniter 4**, and **MySQL/MariaDB**, following the MVC architecture. It provides separate experiences for **Administrators**, **Drivers**, and **Passengers**, with each role having access to features relevant to their responsibilities.

## 👥 User Roles

### 1. Administrator

Administrators can:

* View a real-time dashboard with fleet overview and route statistics.
* Manage drivers and vehicle units.
* Assign authorized drivers to vehicles with RFID tag registration.
* Monitor RFID attendance activity logs with advanced filtering.
* Record and manage driver violations.
* Track payments and view revenue reports.
* Generate compliance reports based on trip cycles.
* Import driver records from Excel spreadsheets.
* Manage terminal route configurations (R-1, R-2, R-3).

### 2. Driver

Drivers can:

* Log in using RFID tag and registered name.
* View live terminal queue status for their route.
* Check available units and on-road status.
* Monitor their service line (route) activity.

### 3. Passenger / Public Display

Passengers can:

* View real-time available units per route.
* Check live queue counts for R-2 Tupsan and R-3 Naasag.
* Access public terminal information.

## 🚀 Key Features

| Feature | Description |
| --- | --- |
| **RFID Attendance** | Tap-to-track IN/OUT attendance using RFID cards with 1-minute duplicate prevention. |
| **Route Management** | Manage service lines (R-1, R-2, R-3) with terminal and road status tracking. |
| **Driver Management** | Add, edit, and manage driver profiles, vehicle details, and authorized operators. |
| **Authorized Drivers** | Register multiple authorized drivers per vehicle with license and RFID tracking. |
| **Payment Tracking** | Automatic fare collection (₱20.00) on first exit of the day per driver. |
| **Violation Reporting** | Log and track driver violations with type filtering and reporting. |
| **Dashboard Analytics** | Real-time stats including active drivers, tap counts, compliance rates, and 7-day trends. |
| **Compliance Reports** | Track drivers meeting minimum trip cycles (>= 4 trips/day). |
| **Payment Reports** | Daily payment summaries filtered by date and service line. |
| **RFID Activity Log** | Detailed tap history with route, status, and driver information. |
| **Public Display** | Live passenger display showing available units per route. |
| **Excel Import** | Bulk import driver and vehicle records from Excel files. |
| **Queue Management** | Terminal exit and queue exit workflows with position tracking. |

## 🏗️ System Architecture

The project follows the **Model-View-Controller (MVC)** architecture provided by CodeIgniter 4.

* **Controllers** Handle application logic, RFID processing, attendance workflows, and report generation.
* **Models** Manage database operations for drivers, attendance, payments, violations, and authorized drivers.
* **Views** Provide the user interface for the admin dashboard, driver portal, RFID scanners, and public displays.
* **Routes** Define access points for terminal gates, main exits, and queue management.

## 🗄️ Database

The system uses **MySQL/MariaDB** to manage its core data, including:

* Drivers and vehicle units
* Attendance records (IN/OUT taps)
* Authorized drivers and RFID tags
* Payments and fare transactions
* Violation reports
* User accounts and roles

## 🔐 Demo Credentials

Use the following account to access the administrator features:

| Account | Credentials |
| --- | --- |
| **Username** | `admin` |
| **Password** | `password` |
| **Role** | Administrator |

> Note: These credentials are intended for local/demo use only. The admin account is seeded in the included SQL file.

## 🛠️ Technologies Used

* **PHP 8.2+**
* **CodeIgniter 4**
* **MySQL / MariaDB**
* **HTML / CSS / JavaScript**
* **PhpSpreadsheet** (Excel import)
* **Composer**

## 💻 How to Install & Run

### 1. Install the Requirements

Before running the project, install:

* **PHP 8.2 or higher**
* **Composer**
* **MySQL / MariaDB**
* **XAMPP** or another local PHP development environment

### 2. Download the Project

Clone the repository:

```bash
git clone https://github.com/chardoxx-3/iTrak-Terminal-Management-System.git
```

Then enter the project directory:

```bash
cd iTrak-Terminal-Management-System
```

You can also download the repository as a **ZIP** from GitHub and extract it to your local development folder.

### 3. Install CodeIgniter Dependencies

Inside the project folder, run:

```bash
composer install
```

This installs the PHP dependencies required by the CodeIgniter 4 application.

### 4. Configure the Environment

Copy the example environment file:

```bash
copy env .env
```

Then open `.env` and configure your database connection.

Example:

```env
database.default.hostname = localhost
database.default.database = smart_terminal
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Adjust the database name, username, and password according to your local MySQL configuration.

### 5. Create the Database

Open **phpMyAdmin** or MySQL and create a database for the project.

For example:

```text
smart_terminal
```

Import the SQL database file included in the project:

```text
smart_terminal.sql
```

This will create the required tables and sample data.

### 6. Start the CodeIgniter Development Server

From the project directory, run:

```bash
php spark serve
```

The application will normally be available at:

```text
http://localhost:8080
```

Open the address in your browser.

### 7. Login

Use the demo administrator account:

```text
Username: admin
Password: password
```

## 🔄 Terminal Workflow

**RFID Tap at Gate → IN Attendance Recorded → Live Queue Update → Main Exit → Fare Payment → OUT Attendance Recorded → Compliance Tracking**

## 🎯 Project Purpose

This project was developed to demonstrate practical skills in **web development, database management, MVC architecture, CRUD operations, RFID integration, real-time analytics, payment processing, violation management, and transportation terminal operations**.

## 📸 System Preview

### Login
![Login](screenshots/Login.png)
