# Haus of Beauty

## Salon Management and Appointment Booking System

Haus of Beauty is a web-based salon management and appointment booking system developed to make salon services and appointment management easier for both customers and salon administrators.

The system allows customers to browse available salon services, register and log in, select a service and stylist, and make appointments. The administrative side allows salon staff to manage customers, services, branches, stylists, appointments, and other salon information.

## Project Objectives

* Allow customers to view available salon services.
* Allow customers to register and log into the system.
* Allow customers to book salon appointments online.
* Allow customers to select their preferred stylist.
* Organize salon services into categories.
* Manage salon branches and staff.
* Store customer and appointment information securely in a database.
* Provide administrators with tools for managing salon operations.

## Main Features

### Customer Side

* Customer registration
* Customer login
* View salon services
* View service categories
* Select a salon branch
* Select a preferred stylist
* Book appointments
* View appointments
* Manage customer accounts

### Staff and Administration

* Administrator login
* Administrator dashboard
* Customer management
* Staff management
* Service management
* Service category management
* Branch management
* Appointment management
* Stylist service management
* Payment management

## Technologies Used

### Frontend

* HTML5
* CSS3
* JavaScript

### Backend

* PHP

### Database

* MySQL

### Development Tools

* Visual Studio Code
* XAMPP
* phpMyAdmin
* Git
* GitHub

## System Architecture

The system follows a basic web application architecture:

**Frontend → Backend → Database**

### Frontend

HTML, CSS, and JavaScript are used to create the user interface and provide interaction with the system.

### Backend

PHP handles the application logic, form processing, user authentication, sessions, appointment processing, and communication with the database.

### Database

MySQL stores and manages information such as customers, staff, services, branches, appointments, and other salon records.

## Database

The system uses MySQL to store and manage salon information.

The main database entities include:

* Customers
* Staff
* Services
* Service Categories
* Appointments
* Branches
* Service History
* Audit Logs

## Project Structure

```text
Haus-of-Beauty/
│
├── admin/
│   ├── admin_login.php
│   ├── dashboard.php
│   ├── customers.php
│   ├── staff.php
│   ├── services.php
│   ├── branches.php
│   ├── appointments.php
│   └── ...
│
├── images/
│   ├── barber.jpg
│   ├── braids.jpg
│   ├── colour.jpg
│   ├── locs.jpg
│   └── ...
│
├── index.php
├── about.php
├── services.php
├── book.php
├── login.php
├── register.php
├── staff.php
├── staff_login.php
├── staff_dashboard.php
├── myappointments.php
├── db.php
├── header.php
├── footer.php
├── navbar.php
├── style.css
├── script.js
└── README.md
```

## How to Run the Project

### Requirements

The following software is required:

* XAMPP
* PHP
* MySQL
* phpMyAdmin
* Visual Studio Code
* A modern web browser

### Setup

1. Clone or download the repository.

2. Place the project folder inside the XAMPP `htdocs` directory.

3. Start **Apache** and **MySQL** using XAMPP.

4. Open **phpMyAdmin**.

5. Create the required project database.

6. Import the project's SQL database file.

7. Check the database connection settings in `db.php`.

8. Open the project in a browser:

```text
http://localhost/salon_project/
```

## Database Connection

The application uses PHP and MySQL to communicate with the database.

The database connection is handled through:

```text
db.php
```

The PHP pages use this connection to retrieve, insert, update, and manage information stored in MySQL.

## Future Improvements

Future versions of the system could include:

* Online payment integration
* SMS appointment notifications
* Email appointment notifications
* Improved stylist availability scheduling
* Customer reviews and ratings
* Advanced sales and revenue reports
* Improved mobile responsiveness
* More advanced administrator controls

## Academic Purpose

Haus of Beauty was developed as an academic Internet Programming project to demonstrate the development of a database-driven web application.

The project demonstrates the integration of:

* Frontend development
* Backend programming
* Database management
* User authentication
* Session management
* CRUD operations
* Appointment management

## Author

**Tiffany Akinyi**

Internet Programming Project

Haus of Beauty Salon Management and Appointment Booking System
