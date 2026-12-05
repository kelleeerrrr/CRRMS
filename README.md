# Campus Resource Reservation and Management System (CRRMS)

A web-based **Campus Resource Reservation and Management System (CRRMS)** developed for Batangas State University – The National Engineering University, Alangilan Campus.

CRRMS aims to streamline campus resource management by providing a centralized platform for facility reservations, equipment borrowing, resource management, announcements, notifications, and communication.

The system provides role-based access control to ensure that users can access functionalities according to their assigned responsibilities.

---

## Project Information

| Information          | Details                                                  |
|---------------------|----------------------------------------------------------|
| Project Name        | Campus Resource Reservation and Management System (CRRMS)         |
| Institution         | Batangas State University – The National Engineering University |
| Campus              | Alangilan Campus                                         |
| Course              | CS 413 – Advanced Software Engineering                    |
| Academic Year       | 2026–2027                                                |
| Project Type        | Web-Based Information System                              |

## Features

### 1. Facility Reservation Management
- Browse available campus facilities.
- Submit facility reservation requests.
- Manage personal reservation requests.
- Review and process reservation requests.
- Monitor reservation schedules and statuses.

### 2. Equipment Borrowing Management
- Browse available equipment.
- Submit equipment borrowing requests.
- Manage personal borrowing transactions.
- Approve or reject borrowing requests.
- Record equipment check-out and returns.

### 3. Resource Management
- Create and manage personal resource listings.
- Manage school-owned resources.
- Handle applicable resource requests.
- Monitor resource availability.

### 4. Communication and Notifications
- In-system messaging and chat.
- Database-backed notifications.
- Notification updates for relevant system activities.
- Announcements for campus users.

### 5. Dashboard and Reporting
- Role-specific dashboards.
- Reservation and borrowing summaries.
- Resource utilization monitoring.
- Reports and data export functionality.

### 6. Role and Permission Management
- Manage system roles and permissions.
- Assign permissions based on user responsibilities.
- Enforce role-based access control.

### 7. System Monitoring
- System configuration.
- Activity logs.
- Audit trails.

---

## User Roles

CRRMS implements four primary roles:

| Role                 | Responsibilities                                                                 |
|---------------------|---------------------------------------------------------------------------------|
| User (Student/Faculty) | Browses facilities, equipment, resources; submits reservations and borrowing requests; manages personal transactions and resource listings. |
| School Officer       | Manages school-owned facilities, equipment, and resources; handles reservation and borrowing approvals and other operational activities. |
| Admin                | Handles system reports, analytics, and operational monitoring.                   |
| Super Admin          | Manages users, roles, permissions, system configuration, logs, and system-level oversight. |

Each role has specific permissions that restrict access to authorized functionalities.

---

## Technology Stack

| Technology          | Purpose                                                 |
|---------------------|---------------------------------------------------------|
| PHP                 | Backend programming language                             |
| Laravel             | Backend web application framework                        |
| PostgreSQL          | Relational database management system                  |
| Blade               | Server-side templating                                  |
| Livewire            | Interactive user interface components                    |
| Tailwind CSS        | Frontend styling                                        |
| JavaScript          | Client-side functionality                               |
| Laravel Reverb      | Real-time event broadcasting                            |
| Laravel Echo        | Client-side event listening                            |
| Git and GitHub      | Version control and collaboration                       |
| PHPUnit             | Automated testing                                       |

---

## System Architecture

CRRMS follows the **Model-View-Controller (MVC) architecture** with an additional Service Layer for organizing application logic.

- **Model:** Handles database interactions and relationships using Eloquent ORM.
- **View:** Provides the user interface using Blade and Livewire.
- **Controller:** Handles incoming requests and coordinates application operations.
- **Service Layer:** Organizes business logic and application processes.
- **Authorization:** Uses role-based permissions and Laravel Policies to control access.
- **Database:** Uses PostgreSQL for persistent data storage.

---

## Software Engineering Practices

The project applies the following software engineering concepts:

- **Software Reuse:** Existing Chat and Notification modules were reused and modified to meet CRRMS requirements.
- **Modular Development:** System functionalities are organized into separate modules.
- **Role-Based Access Control:** Access is restricted according to assigned roles and permissions.
- **Automated Testing:** PHPUnit is used to verify selected system functionalities.
- **Version Control:** Git and GitHub are used for source code management and collaboration.
- **MVC Architecture:** Separates application responsibilities for better organization and maintainability.

---

## Installation and Setup

### Prerequisites

Make sure the following are installed:

- PHP 8.4 or a compatible version
- Composer
- Node.js and npm
- PostgreSQL
- Git

### 1. Clone the Repository

```bash
git clone <repository-url>
cd CRRMS
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Configure Environment

Copy the environment example file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Update your `.env` file with your PostgreSQL database credentials:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=crrms
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Create the Database

Create a PostgreSQL database named `crrms` or use another database name configured in your `.env` file.

### 5. Run Migrations

```bash
php artisan migrate
```

If the project includes database seeders, run them using:

```bash
php artisan db:seed
```

### 6. Build Frontend Assets

```bash
npm run build
```

### 7. Start the Development Server

To run the application locally, you need to start three services:

1. **Laravel Application Server** (Terminal 1):
```bash
php artisan serve
```
The application will be available at http://127.0.0.1:8000

2. **Vite Development Server** (Terminal 2):
```bash
npm run dev
```
Vite will run at http://localhost:5173

3. **Reverb WebSocket Server** (Terminal 3):
```bash
php artisan reverb:start
```
Reverb will run on port 8081

**Note:** Follow the project's actual environment configuration and seeder requirements. Do not run migrations or seeders against an existing database without checking their effects first.

---

## Running Automated Tests

Run the project's automated tests using:

```bash
php artisan test
```

To run a specific test file:

```bash
php artisan test tests/Feature
```

---

## Project Structure

The application follows Laravel's standard directory organization.

```text
CRRMS/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   ├── Policies/
│   └── Services/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── .env.example
├── composer.json
└── package.json
```

---

## Project Team

Developed by BS Computer Science students of Batangas State University – The National Engineering University, Alangilan Campus.

| Name                | Role                                  |
|---------------------|-----------------|
| Irish D. Rivera     | Project Leader                        |
| Marielle J. Rectin  | Developer                             |
| Soriano             | Developer                             |

**Course:** CS 413 – Advanced Software Engineering

---

## Project Scope

CRRMS is developed specifically for the campus resource reservation and management processes of Batangas State University – The National Engineering University, Alangilan Campus.

The system is an academic software engineering project intended to demonstrate the application of software architecture, software reuse, modular development, access control, database management, and software testing.

---

## License

This project was developed for academic purposes. All rights and usage are subject to the policies of the project contributors and institution.
