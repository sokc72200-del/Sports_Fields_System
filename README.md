# Sport Field Management System (SFMS)

A web-based **Sport Field Management System** designed to manage multiple sports centers, facilities, bookings, pricing, and payments in one centralized platform.

## About the Project

The Sport Field Management System (SFMS) helps sports center owners and staff manage their daily operations efficiently. Customers can browse sports facilities, check availability, and book facilities online. Staff can also create and manage bookings received by phone.

The system supports multiple sports centers and different types of sports facilities, including football fields, volleyball courts, snooker tables, and more.

## Project Objectives

- Centralize the management of multiple sports centers.
- Simplify facility and booking management.
- Allow customers to book sports facilities online.
- Allow staff to create bookings for phone customers.
- Prevent double bookings.
- Support time-based pricing.
- Manage cash and online payments.
- Provide dashboards and business reports.

## Main Features

### 1. Authentication & Authorization
- Customer registration and login.
- Staff, manager, and super admin accounts.
- Role-based access control.
- Location-based staff permissions.

### 2. Sports Center Management
- Create and manage sports centers.
- Manage center information and operating hours.
- Assign staff to specific sports centers.

### 3. Sport Type Management
- Manage different sports categories.
- Support football, volleyball, snooker, and other sports.

### 4. Facility Management
- Create and manage sports facilities.
- Assign facilities to sports centers.
- Update facility status and information.

### 5. Pricing Management
- Configure prices based on time periods.
- Support morning, afternoon, and evening pricing.
- Manage pricing rules for different facilities.

### 6. Booking Management
- Online customer bookings.
- Phone bookings created by staff.
- Registered and guest customer bookings.
- Automatic availability checking.
- Booking confirmation and cancellation.
- Booking calendar.
- Double-booking prevention.

### 7. Payment Management
- Cash payments.
- Online payments.
- Deposit and remaining balance tracking.
- Payment transaction records.

### 8. Dashboard & Reports
- Total bookings.
- Revenue statistics.
- Facility usage.
- Booking status reports.
- Sports center performance.

## User Roles

| Role | Responsibilities |
|---|---|
| Guest Customer | Browse facilities and make guest bookings |
| Registered Customer | Manage profile and bookings |
| Staff | Handle phone bookings and payments |
| Manager | Manage an assigned sports center |
| Super Admin | Manage the entire system |

## Technology Stack

| Technology | Purpose |
|---|---|
| Laravel | Backend REST API |
| Vue.js 3 | Frontend |
| MySQL | Database |
| Laravel Sanctum | API Authentication |
| Bootstrap 5 | UI Framework |
| Axios | HTTP Requests |
| Postman | API Testing |
| Git & GitHub | Version Control |

## Project Structure

```text
sport-field-management/
│
├── laravel-app/
│   ├── app/
│   ├── database/
│   ├── routes/
│   ├── resources/
│   ├── tests/
│   └── ...
│
├── vuejs-app/
│   ├── public/
│   ├── src/
│   │   ├── assets/
│   │   ├── components/
│   │   ├── layouts/
│   │   ├── pages/
│   │   ├── router/
│   │   ├── services/
│   │   └── stores/
│   └── ...
│
└── README.md
```

## Installation & Setup

### Prerequisites

Make sure you have installed:

- Docker
- Docker Compose
- Git

### 1. Clone the Repository

```bash
git clone YOUR_REPOSITORY_URL
cd SportFieldManegement
```

### 2. Start the Docker Environment

The Compose setup starts the Laravel API, Vue.js frontend, MySQL, and phpMyAdmin:

```bash
docker compose up --build
```

Application URLs:

```text
Laravel API: http://localhost:8000
Vue.js:      http://localhost:5173
phpMyAdmin:  http://localhost:9000
```

MySQL credentials:

```text
Database: sport_field_system
User:     sport_field_user
Password: sport_field_password
Root:     root
```

The Laravel entrypoint installs Composer dependencies, creates `.env` from `.env.example` when needed, generates the application key, waits for MySQL, runs migrations, and creates the storage link.

## Development Roadmap

- [ ] Step 1: Project foundation and environment setup
- [ ] Step 2: Authentication and authorization
- [ ] Step 3: Sports center management
- [ ] Step 4: Sport type and facility management
- [ ] Step 5: Operating hours and pricing management
- [ ] Step 6: Booking management
- [ ] Step 7: Payment management
- [ ] Step 8: Dashboard and reports
- [ ] Step 9: Testing and deployment

## Booking Workflow

1. Customer selects a sports center.
2. Customer selects a sports facility.
3. Customer chooses a booking date and time.
4. System checks facility availability.
5. System calculates the booking price.
6. Customer submits the booking.
7. System confirms the booking automatically when applicable conditions are satisfied.
8. Customer completes the required payment.
9. System stores the booking and payment records.

For phone bookings, staff enter the customer's booking information and confirm the reservation through the staff interface.

## Important Business Rules

- A facility cannot have overlapping confirmed reservations.
- Booking availability must be validated on the backend.
- Booking creation must use database transactions and concurrency protection.
- Historical booking prices must remain unchanged when pricing rules are updated.
- Staff can only manage their assigned sports centers.
- Guest customers can book without registering an account.
- Booking status and payment status are managed separately.

## Project Goals

Build a reliable, secure, user-friendly, and scalable sports facility management platform that improves the management of sports centers and the booking experience for customers.

## License

This project is developed for educational and academic purposes. 