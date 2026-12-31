# SaeedStore | PHP & MySQL E-Commerce Platform

<p align="center">
  <img src="https://img.shields.io/badge/SaeedStore-E--Commerce_Platform-0F766E?style=for-the-badge&logo=php&logoColor=white" alt="SaeedStore"/>
  <img src="https://img.shields.io/badge/Status-Active_Development-blue?style=for-the-badge" alt="Project Status"/>
</p>

<p align="center">
  A practical e-commerce storefront built with PHP and MySQL, featuring a customer account area and an administrator dashboard for managing the application.
</p>

<p align="center">
  <a href="https://github.com/saee097/SaeedStore">
    <img src="https://img.shields.io/badge/GitHub-Repository-181717?style=flat-square&logo=github" alt="GitHub Repository"/>
  </a>
  <img src="https://img.shields.io/badge/PHP-8.1+-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP"/>
  <img src="https://img.shields.io/badge/MySQL-8.0+-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL"/>
  <img src="https://img.shields.io/badge/MariaDB-10.4+-003545?style=flat-square&logo=mariadb&logoColor=white" alt="MariaDB"/>
  <img src="https://img.shields.io/badge/License-MIT-0F766E?style=flat-square" alt="License"/>
</p>

---

## Overview

**SaeedStore** is a PHP and MySQL-based e-commerce application developed to provide a straightforward online shopping experience alongside customer account functionality and administrative management.

The application brings the storefront and administration area together in one PHP-powered platform. MySQL handles persistent application data, while PHP manages server-side processing and communication with the database.

The project is structured for local development and can be deployed to hosting environments that support PHP and MySQL.

### What the project offers

- A customer-facing e-commerce storefront.
- A dedicated customer account area.
- An administrator dashboard.
- MySQL database integration.
- Database-driven application functionality.
- Product image storage and management considerations.
- Environment-based database configuration.
- Separate development and production settings.
- Support for local PHP development environments.
- Deployment compatibility with PHP hosting and VPS environments.

---

## Table of Contents

- [Overview](#overview)
- [Technology Stack](#technology-stack)
- [Core Features](#core-features)
- [Application Architecture](#application-architecture)
- [Database Architecture](#database-architecture)
- [Customer Account Area](#customer-account-area)
- [Admin Dashboard](#admin-dashboard)
- [Environment Configuration](#environment-configuration)
- [Getting Started](#getting-started)
- [Local Development](#local-development)
- [Security](#security)
- [Production Deployment](#production-deployment)
- [Development Workflow](#development-workflow)
- [Future Improvements](#future-improvements)
- [Contributing](#contributing)
- [License](#license)
- [Author](#author)

---

## Technology Stack

The project uses a traditional PHP and MySQL stack, keeping server-side processing and database management straightforward.

### Backend and Database

<p>
  <img src="https://img.shields.io/badge/PHP-8.1+-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP"/>
  <img src="https://img.shields.io/badge/MySQL-8.0+-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL"/>
  <img src="https://img.shields.io/badge/MariaDB-10.4+-003545?style=flat-square&logo=mariadb&logoColor=white" alt="MariaDB"/>
  <img src="https://img.shields.io/badge/MySQLi-Database_Connectivity-4479A1?style=flat-square" alt="MySQLi"/>
</p>

- PHP for backend development.
- MySQL for relational data storage.
- MySQLi for database connectivity.
- Server-side request processing.
- PHP session-based application functionality.

### Development Environment

<p>
  <img src="https://img.shields.io/badge/Apache-Web_Server-D22128?style=flat-square&logo=apache&logoColor=white" alt="Apache"/>
  <img src="https://img.shields.io/badge/XAMPP-Local_Development-FB7A24?style=flat-square&logo=xampp&logoColor=white" alt="XAMPP"/>
  <img src="https://img.shields.io/badge/Git-Version_Control-F05032?style=flat-square&logo=git&logoColor=white" alt="Git"/>
  <img src="https://img.shields.io/badge/GitHub-Source_Code-181717?style=flat-square&logo=github&logoColor=white" alt="GitHub"/>
</p>

---

## Core Features

### 1. E-Commerce Storefront

The storefront provides the customer-facing entry point to SaeedStore.

It is backed by PHP and MySQL, allowing the application to process requests and work with stored application data.

### 2. Customer Account Area

SaeedStore includes a dedicated area for customer accounts.

Account-related functionality is handled within the PHP application, with server-side session handling playing an important role in protecting authenticated areas.

### 3. Administrator Dashboard

The project includes a separate administrator dashboard for managing the application.

Administrative access is an important part of the application structure and should remain protected through server-side authentication and authorization checks.

### 4. Database Integration

MySQL provides persistent storage for the application.

The repository includes an SQL database export, making it possible to initialize the database without manually recreating the database structure.

### 5. Development and Recovery Configuration

The application supports separate development and production environments.

A local administrator password recovery utility is available only in development mode and is restricted to localhost.

---

## Application Architecture

SaeedStore uses a PHP-based server-side architecture with MySQL as its database.

The following diagram illustrates the application's main components:

```text
                  CUSTOMER / ADMIN
                         |
                         v
                    WEB BROWSER
                         |
                         v
                   PHP APPLICATION
                         |
              +----------+----------+
              |                     |
              v                     v
         STORE FRONTEND        ADMIN DASHBOARD
              |                     |
              +----------+----------+
                         |
                         v
                  SERVER-SIDE LOGIC
                         |
                         v
                   DATABASE ACCESS
                         |
                         v
                    MYSQL / MARIADB
                         |
                         v
                   STORED APP DATA
```

### Design Considerations

- PHP handles server-side application requests.
- MySQL stores application data.
- Customer and administrator areas have separate responsibilities.
- Database credentials are supplied through environment configuration.
- Development-only functionality is restricted from production use.

---

## Database Architecture

SaeedStore uses **MySQL** as its primary database, with MariaDB supported as an alternative.

The database export is maintained in:

```text
database/
└── khanstore.sql
```

### Database Requirements

| Component | Requirement |
|---|---|
| Primary database | MySQL 8.0+ |
| Alternative database | MariaDB 10.4+ |
| PHP extension | MySQLi |
| Database name | `khanstore` |
| Database host | Configurable |

### Importing the Database

The supplied SQL file provides the database structure and initial data needed to initialize the application.

You can import it using the MySQL command-line client or phpMyAdmin.

See [Database Setup](#database-setup) for instructions.

---

## Customer Account Area

The customer account area provides a dedicated section for account-related interactions.

Because account functionality involves customer information, authentication and session validation should be handled on the server.

Any operation involving customer data should verify that the current user is authorized to access the requested information.

---

## Admin Dashboard

The administrator dashboard provides a separate interface for application management.

Access to administrative functionality should be restricted to authorized administrators.

Server-side permission checks are essential: hiding administrative links or pages in the browser alone is not sufficient protection.

---

## Environment Configuration

SaeedStore uses environment variables to keep application configuration separate from source code.

The application expects the following variables:

| Variable | Purpose | Local Value |
|---|---|---|
| `DB_HOST` | MySQL server hostname | `localhost` |
| `DB_NAME` | Database name | `khanstore` |
| `DB_USER` | Database username | `root` |
| `DB_PASSWORD` | Database password | Empty |
| `APP_ENV` | Application environment | `development` |

### Development Configuration

```env
APP_ENV=development

DB_HOST=localhost
DB_NAME=khanstore
DB_USER=root
DB_PASSWORD=
```

### Production Configuration

```env
APP_ENV=production

DB_HOST=your_database_host
DB_NAME=your_production_database
DB_USER=your_database_user
DB_PASSWORD=your_secure_database_password
```

**Keep credentials private.** Never commit production database passwords or other sensitive configuration to GitHub.

The environment variables must be available to PHP through the web server or hosting environment.

---

## Getting Started

Follow these steps to run SaeedStore on your local machine.

### Prerequisites

Before getting started, install:

- PHP 8.1 or newer.
- MySQL 8.0 or newer, or MariaDB 10.4 or newer.
- PHP MySQLi extension.
- Apache or another PHP-compatible web server.
- Git.
- XAMPP, WAMP, or Laragon (optional).

### 1. Clone the Repository

```bash
git clone https://github.com/saee097/SaeedStore.git
```

### 2. Open the Project Directory

```bash
cd SaeedStore
```

### 3. Create the Database

Open your MySQL client and execute:

```sql
CREATE DATABASE khanstore;
```

### 4. Import the Database

Using the MySQL command-line client:

```bash
mysql -u root -p khanstore < database/khanstore.sql
```

Alternatively, use phpMyAdmin:

1. Open phpMyAdmin.
2. Select the `khanstore` database.
3. Choose the Import option.
4. Select `database/khanstore.sql`.
5. Start the import.
6. Verify that the database tables have been created.

### 5. Configure Database Credentials

Set the required environment variables:

```env
DB_HOST=localhost
DB_NAME=khanstore
DB_USER=root
DB_PASSWORD=
APP_ENV=development
```

For local XAMPP installations, the default MySQL root password may be empty, depending on your configuration.

### 6. Start Apache and MySQL

If you're using XAMPP:

1. Open the XAMPP Control Panel.
2. Start Apache.
3. Start MySQL.
4. Confirm that both services are running.

### 7. Open SaeedStore

Place the project inside the Apache `htdocs` directory.

For example:

```text
C:\xampp\htdocs\SaeedStore
```

Open the application:

```text
http://localhost/SaeedStore/
```

You can now test the application in your local browser.

---

## Local Development

SaeedStore can be developed using several PHP-compatible local environments:

- XAMPP
- WAMP
- Laragon
- Apache with a separately configured MySQL server

### Development Workflow

1. Start the web server and database service.
2. Confirm that the database is accessible.
3. Configure the required environment variables.
4. Set `APP_ENV=development`.
5. Open the application in your browser.
6. Test customer and administrator workflows.
7. Review PHP errors and database responses during development.

### Local Administrator Recovery

The project's administrator password recovery utility is intended exclusively for local development.

It is available only when:

```env
APP_ENV=development
```

It must also be accessed from localhost.

Do not attempt to enable this utility in production.

---

## Security

Security matters particularly in an e-commerce application because the system may handle customer accounts, uploaded files, and database records.

The following practices should be followed when developing and deploying SaeedStore.

### Security Recommendations

| Area | Recommended Practice |
|---|---|
| Database access | Use a dedicated database account |
| Credentials | Store outside source control |
| SQL queries | Use prepared statements |
| Passwords | Use PHP password hashing functions |
| Authentication | Validate sessions server-side |
| Authorization | Check permissions on protected operations |
| File uploads | Validate file types, sizes, and content |
| Sessions | Configure secure session cookies |
| HTTPS | Enforce encrypted connections |
| Error handling | Avoid exposing internal errors in production |
| Backups | Protect database and uploaded files |

### Security Checklist

- [ ] Do not expose database credentials.
- [ ] Avoid using the MySQL root account in production.
- [ ] Use prepared statements for database operations.
- [ ] Validate incoming user data on the server.
- [ ] Use secure password hashing.
- [ ] Restrict administrator functionality.
- [ ] Configure secure session cookies.
- [ ] Validate product image uploads.
- [ ] Disable detailed error output in production.
- [ ] Use HTTPS.
- [ ] Back up important application data.

These are production security requirements and recommendations; they should not be interpreted as confirmation that every control is already implemented.

---

## Production Deployment

SaeedStore can be deployed to a PHP-compatible hosting provider or VPS.

### Hosting Requirements

| Requirement | Minimum |
|---|---|
| PHP | 8.1+ |
| MySQL | 8.0+ |
| MariaDB | 10.4+ |
| PHP extension | MySQLi |
| Web server | Apache or compatible PHP server |
| Security | HTTPS |

### Deployment Process

1. Prepare your production hosting environment.
2. Upload the project files.
3. Create a production database.
4. Create a dedicated database user.
5. Import `database/khanstore.sql`.
6. Configure production database credentials.
7. Set `APP_ENV=production`.
8. Configure HTTPS.
9. Configure secure session cookies.
10. Verify database connectivity.
11. Test the storefront and administrator dashboard.
12. Configure regular database and uploaded-file backups.

### Production Configuration

```env
APP_ENV=production

DB_HOST=your_database_host
DB_NAME=your_production_database
DB_USER=your_database_user
DB_PASSWORD=your_secure_database_password
```

Use your hosting provider's environment configuration rather than committing credentials to the repository.

### Important Production Considerations

The repository does not currently provide an external payment gateway, transactional email provider, or automated password recovery service.

Before accepting real customer orders or payments, review and test the complete order-processing workflow, payment integration, customer data handling, and recovery mechanisms.

Uploaded product images and database backups should also be included in your production backup strategy.

---

## Development Workflow

The project can be maintained through a straightforward Git workflow.

### Create a Feature Branch

```bash
git checkout -b feature/your-feature-name
```

### Stage Changes

```bash
git add .
```

### Commit Changes

```bash
git commit -m "feat: describe your changes"
```

### Push to GitHub

```bash
git push origin feature/your-feature-name
```

Before submitting changes, test the affected functionality and review any security implications.

---

## Future Improvements

The following are potential improvements for future versions of SaeedStore:

- [ ] Payment gateway integration.
- [ ] Transactional email notifications.
- [ ] Automated password recovery.
- [ ] Advanced product search and filtering.
- [ ] Customer order tracking.
- [ ] Inventory management.
- [ ] Product reviews and ratings.
- [ ] Coupon and discount management.
- [ ] Sales and order analytics.
- [ ] Automated application testing.
- [ ] Improved administrative workflows.
- [ ] Enhanced customer account functionality.

---

## Contributing

Contributions and suggestions are welcome.

If you would like to improve the project:

1. Fork the repository.
2. Create a separate feature branch.
3. Make your changes.
4. Test the updated functionality.
5. Commit your changes.
6. Open a pull request with a clear explanation.

Please keep contributions consistent with the existing project structure and coding standards.

---

## License

This project is distributed under the **MIT License**, provided that the repository contains the corresponding `LICENSE` file.

See [LICENSE](LICENSE) for the full license terms.

---

## Author

<p align="center">
  <strong>Saeed Ur Rahman</strong>
  <br/>
  Full-Stack Web Developer
  <br/>
  PHP | MySQL | React.js | Next.js | Node.js
  <br/>
  Building practical, responsive, and scalable web applications.
</p>

<p align="center">
  <a href="https://github.com/saee097">
    <img src="https://img.shields.io/badge/GitHub-Follow-181717?style=for-the-badge&logo=github" alt="GitHub"/>
  </a>
  <a href="https://linkedin.com/in/saeed-ur-rahman-dev">
    <img src="https://img.shields.io/badge/LinkedIn-Connect-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white" alt="LinkedIn"/>
  </a>
</p>

---

## Support the Project

If you find SaeedStore useful, consider giving the repository a star, sharing feedback, or contributing improvements.

<p align="center">
  <strong>Built with PHP and MySQL. Focused on practical development and maintainable code.</strong>
</p>

<p align="center">
  <sub>© 2026 Saeed Ur Rahman. See the repository license for usage terms.</sub>
</p>
