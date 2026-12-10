# Campus Resource Reservation and Management System (CRRMS)

A web-based **Campus Resource Reservation and Management System (CRRMS)** developed for Batangas State University – The National Engineering University, Alangilan Campus.

CRRMS aims to streamline campus resource management by providing a centralized platform for facility reservations, equipment borrowing, resource management, announcements, notifications, and communication.

The system provides role-based access control to ensure that users can access functionalities according to their assigned responsibilities.

---

## Project Information

| Information          | Details                                                  |
|---------------------|----------------------------------------------------------|
| Project Name        | Campus Resource Reservation and Management System         |
| Abbreviation        | CRRMS                                                    |
| Institution         | Batangas State University – The National Engineering Univ |
| Campus              | Alangilan Campus                                         |
| Course              | CS 413 – Advanced Software Engineering                    |
| Academic Year       | 2026–2027                                                |
| Project Type        | Web-Based Information System                              |

## Features

### 1. Facility Reservation Management
- Browse available campus facilities
- Submit facility reservation requests
- Manage personal reservation requests
- Review and process reservation requests
- Monitor reservation schedules and statuses
- QR code generation for reservations
- Check-in and check-out processes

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
- In-system messaging and chat
- Database-backed notifications persisted in PostgreSQL
- Notification updates for relevant system activities
- Announcements for campus users
- Optional real-time event broadcasting via Laravel Reverb and Laravel Echo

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

**Important Access Control Notes:**
- Admin and Super Admin do NOT have listing-view permissions for Facilities, Equipment, or Resources
- Only User and School Officer roles can view the Facilities, Equipment, and Resources listings
- Admin and Super Admin focus on reports, analytics, and system administration

Each role has specific permissions that restrict access to authorized functionalities.

---

## Technology Stack

| Technology          | Version        | Purpose                                                 |
|---------------------|---------------|---------------------------------------------------------|
| PHP                 | ^8.3          | Backend programming language                             |
| Laravel             | ^13.8         | Backend web application framework                        |
| PostgreSQL          | -             | Relational database management system                  |
| Blade               | -             | Server-side templating                                  |
| Livewire            | ^4.3          | Interactive user interface components                    |
| Tailwind CSS        | ^3.1.0        | Frontend styling                                        |
| Alpine.js           | ^3.4.2        | Lightweight JavaScript framework                         |
| Vite                | ^8.0.0        | Frontend build tool                                     |
| JavaScript          | -             | Client-side functionality                               |
| Laravel Reverb      | ^1.11         | Real-time event broadcasting                            |
| Laravel Echo        | ^2.5.0        | Client-side event listening                            |
| ApexCharts          | ^7.8.0        | Charting library for dashboards                          |
| Maatwebsite Excel   | ^3.1          | Excel export functionality                               |
| SimpleSoftwareIO QR Code | ^4.2    | QR code generation                                      |
| Intervention Image  | ^3.0          | Image processing                                        |
| PHPUnit             | ^12.5.12      | Automated testing                                       |
| Git and GitHub      | -             | Version control and collaboration                       |

---

## System Architecture

CRRMS follows the **Model-View-Controller (MVC) architecture** with an additional Service Layer for organizing application logic.

- **Model:** Handles database interactions and relationships using Eloquent ORM. All models use UUID primary keys.
- **View:** Provides the user interface using Blade and Livewire for reactive components.
- **Controller:** Handles incoming requests and coordinates application operations.
- **Service Layer:** Organizes business logic and application processes (e.g., FacilityReservationService, ReportService).
- **Authorization:** Uses role-based permissions and Laravel Policies to control access.
- **Database:** Uses PostgreSQL for persistent data storage with UUID primary keys.
- **Real-time:** Laravel Reverb for WebSocket broadcasting, Laravel Echo for client-side listening.

---

## Software Engineering Practices

The project applies the following software engineering concepts:

- **Software Reuse:**
  - Laravel Framework (Architectural Reuse)
  - Laravel Breeze (Component Reuse for authentication)
  - Eloquent ORM (Black-box Reuse for database operations)
  - Livewire (Component Reuse for reactive UI)
  - Laravel Echo and Reverb (Component Reuse for real-time features)
  - Maatwebsite Excel (Black-box Reuse for exports)
  - Existing Chat Module (White-box Reuse - modified for CRRMS)
  - Existing Notification Module (White-box Reuse - modified for CRRMS)

- **Modular Development:** System functionalities are organized into separate modules (Facilities, Equipment, Resources, Reports, etc.)

- **Role-Based Access Control:** Access is restricted according to assigned roles and permissions using Laravel Gates and Policies

- **Automated Testing:** PHPUnit is used to verify selected system functionalities with 6 test suites

- **Version Control:** Git and GitHub are used for source code management and collaboration

- **MVC Architecture:** Separates application responsibilities for better organization and maintainability

- **Service Layer Pattern:** Business logic is separated from controllers into service classes

---

## Installation and Setup

### Prerequisites

Make sure the following are installed:

- PHP 8.3 or higher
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

The project includes 6 PHPUnit test suites covering role access control, polymorphic resources, facility reservations, equipment borrowing, notifications, and reports.

**Test Results (from final presentation):**
- 6/6 PHPUnit test suites passed
- 36/36 test methods passed
- 43 assertions
- 10.50 seconds execution time
- PostgreSQL test database

| Test Suite | Test File | Status |
|------------|-----------|--------|
| TC01: Role Access Control | TC01_RoleAccessControlTest.php | Passed |
| TC02: Polymorphic Resources | TC02_PolymorphicResourcesTest.php | Passed |
| TC03: Facility Reservation | TC03_FacilityReservationTest.php | Passed |
| TC04: Equipment Borrowing | TC04_EquipmentBorrowingTest.php | Passed |
| TC05: Database Notifications | TC05_DBNotificationsTest.php | Passed |
| TC06: Reports and Audit Logs | TC06_ReportsAndAuditLogsTest.php | Passed |

Run the project's automated tests using:

```bash
php artisan test
```

To run a specific test file:

```bash
php artisan test tests/Feature/TC01_RoleAccessControlTest.php
```

To run all feature tests:

```bash
php artisan test tests/Feature
```

---

## Project Structure

The application follows Laravel's standard directory organization.

```text
CRRMS/
├── app/
│   ├── Exports/              # Excel export classes
│   ├── Http/
│   │   ├── Controllers/     # Request handlers
│   ├── Models/              # Eloquent models with UUID keys
│   ├── Policies/            # Authorization policies
│   └── Services/            # Business logic layer
├── bootstrap/
├── config/
├── database/
│   ├── migrations/          # Database schema definitions
│   ├── factories/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/              # Blade templates
├── routes/
├── storage/
├── tests/
│   ├── Feature/             # Feature tests (TC01-TC06)
│   └── Unit/
├── .env.example
├── composer.json
└── package.json
```

---

## Database Overview

The system uses PostgreSQL with UUID primary keys for all main tables. Key tables include:

- **Users & Authentication:** users, user_profiles, roles, permissions, role_user, permission_role
- **Location Hierarchy:** buildings, floors, rooms
- **Facilities:** facilities, facility_reservations, facility_reservation_conflicts, facility_schedules
- **Equipment:** equipment_categories, equipment, equipment_borrow_requests, equipment_borrow_items, equipment_history, inventory_transfers
- **Resources:** resources, resource_borrow_requests (polymorphic ownership: user or school)
- **Maintenance:** maintenance_requests, maintenance_logs
- **Services:** service_requests, service_request_assignments
- **Communication:** conversations, conversation_participants, messages, message_attachments, message_reactions
- **Notifications:** notifications, notification_settings, announcements
- **Monitoring:** activity_logs, audit_trails
- **Other:** calendar_events, borrower_issue_reports, departments, organizations

---

## Security Implementation

CRRMS implements multiple security measures:

- **Authentication:** Laravel Breeze for user authentication
- **Password Hashing:** Laravel's built-in password hashing (bcrypt)
- **Session Management:** Laravel session middleware
- **CSRF Protection:** CSRF tokens on all forms
- **Authorization:** Laravel Gates and Policies for role-based access control
- **Resource Ownership Validation:** Policies ensure users can only access their own resources
- **Input Validation:** Form request validation and model validation
- **SQL Injection Prevention:** Eloquent ORM parameterized queries

---

## Known Limitations and Future Improvements

### Known Limitations
- Some test cases use placeholder assertions (e.g., `assertNotNull`) to verify request attempts rather than specific outcomes, indicating test coverage limitations for certain workflows
- QR code generation may fail silently if dependencies are missing
- Notification sending may fail silently if errors occur
- Real-time broadcasting requires Reverb server to be running

### Future Improvements
- Complete implementation of all approval/check-in/check-out routes
- Enhanced error handling for QR code and notification failures
- Additional test coverage for edge cases
- Mobile-responsive design improvements
- Advanced reporting features
- Integration with external calendar systems

---

## Project Team

Developed by BS Computer Science students of Batangas State University – The National Engineering University, Alangilan Campus.

| Name                | Role            |
|---------------------|-----------------|
| Irish D. Rivera     | Developer       |
| Marielle J. Rectin  | Developer       |
| Albert Jr. Soriano  | Developer       |

**Course:** CS 413 – Advanced Software Engineering

---

## Project Scope

CRRMS is developed specifically for the campus resource reservation and management processes of Batangas State University – The National Engineering University, Alangilan Campus.

The system is an academic software engineering project intended to demonstrate the application of software architecture, software reuse, modular development, access control, database management, and software testing.

---

## License

This project was developed for academic purposes. All rights and usage are subject to the policies of the project contributors and institution.
