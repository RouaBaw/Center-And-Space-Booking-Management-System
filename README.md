# SpaceFlow — Center & Space Booking Management System

SpaceFlow is a web-based center and space booking management system built with Laravel.

The system allows a company to manage multiple centers, the spaces available inside each center, employees, customers, and bookings. Customers can browse centers and spaces through the API, search for available spaces, create bookings, follow their booking status, and cancel eligible bookings.

The project includes:

- A **Web Dashboard** for Super Admins and Employees.
- A **REST API** for Customers.
- Authentication and authorization.
- Booking management with business rules.
- Center and space management.
- Employee management.
- Customer booking workflow.
- Postman API testing.

---

## Project Idea

A company owns multiple centers in different locations.

Each center can contain multiple spaces such as:

- Meeting Rooms
- Offices
- Halls
- Desks

The system is divided into two main parts:

### 1. Web Dashboard

Used by company staff to manage:

- Centers
- Spaces
- Employees
- Customer bookings
- Booking approval and rejection
- Dashboard statistics
- User profiles

### 2. Customer REST API

Used by customers to:

- Register and log in
- View their profile
- View centers
- View spaces inside a center
- Search for available spaces
- Create bookings
- View their bookings
- Cancel eligible bookings

---

## User Roles

### Super Admin

The Super Admin can:

- Access the dashboard
- Manage centers
- Manage spaces
- Manage employees
- Review bookings
- Accept or reject bookings
- View dashboard statistics
- Update profile information
- Update their email

### Employee

Employees can:

- Access the dashboard
- Manage centers
- Manage spaces
- Review bookings
- Accept or reject bookings
- View dashboard statistics
- Update their personal profile

Employees cannot manage other employees or change their own email from the profile page.

### Customer

Customers use the REST API.

They can:

- Register
- Log in
- View profile information
- View centers
- View spaces
- Search for available spaces
- Create bookings
- View their own bookings
- Cancel pending or confirmed bookings

---

## Main Features

### Center Management

Each center contains information such as:

- Name
- Description
- Image
- Address
- City
- Country
- Contact number
- Latitude
- Longitude
- Status

Center status can be:

- `active`
- `inactive`

A customer cannot book a space that belongs to an inactive center.

### Space Management

Each space belongs to one center.

A space contains:

- Name
- Description
- Type
- Maximum capacity
- Hourly price
- Status

Space types may include:

- `meeting_room`
- `office`
- `hall`
- `desk`

Space status can be:

- `available`
- `maintenance`

A space under maintenance cannot be booked.

---

## Booking Workflow

When a customer creates a booking, they send:

- Booking date
- Start time
- End time
- Number of people

The customer does **not** send:

- Total price
- Booking status

The backend calculates the total price automatically based on:

```text
Booking Duration × Space Hourly Price
```

A new booking is created with:

```text
status = pending
```

Staff can later:

- Accept the booking → `confirmed`
- Reject the booking → `rejected`

The customer can cancel a booking when its status is:

- `pending`
- `confirmed`

After cancellation:

```text
status = cancelled
```

---

## Booking Business Rules

The system applies the following rules:

1. A space cannot be booked if its center is inactive.
2. A space cannot be booked while its status is `maintenance`.
3. The number of people cannot exceed the space maximum capacity.
4. A booking cannot be created for a past date.
5. The end time must be after the start time.
6. A booking cannot overlap with another booking for the same space and date.
7. A rejected or cancelled booking cannot be confirmed.
8. Customers may cancel only pending or confirmed bookings.
9. Cancelling a booking changes its status to `cancelled`; the booking is not deleted.
10. The total price is calculated automatically from booking duration and hourly price.

---

## Search Available Spaces

Customers can search for available spaces using:

- Booking date
- Start time
- End time
- Number of people

The search returns only spaces that satisfy all of the following:

- The center is active.
- The space is available.
- The space is not under maintenance.
- The maximum capacity is enough for the requested number of people.
- There is no confirmed booking that overlaps with the requested time period.

---

## Dashboard

The dashboard displays statistics such as:

- Total centers
- Total spaces
- Total employees
- Total customers
- Total bookings
- Pending bookings
- Confirmed bookings
- Rejected bookings
- Cancelled bookings
- Number of spaces in each center

---

## Technologies Used

- PHP
- Laravel 13
- Laravel Blade
- Laravel Sanctum
- MySQL
- Eloquent ORM
- REST API
- Tailwind CSS
- JavaScript
- Vite
- Postman
- Git
- GitHub

---

## Requirements

Before running the project, make sure the following are installed:

- PHP 8.4 or compatible version
- Composer
- MySQL Server
- Node.js
- npm
- Git

---

# Installation and Running the Project

## 1. Clone the Repository

```bash
git clone YOUR_REPOSITORY_URL
```

Move into the project directory:

```bash
cd CenterAndSpace_Booking_Management_System
```

## 2. Install PHP Dependencies

```bash
composer install
```

## 3. Install Frontend Dependencies

```bash
npm install
```

## 4. Create the Environment File

Copy `.env.example` to `.env`.

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

## 5. Generate the Application Key

```bash
php artisan key:generate
```

## 6. Create the MySQL Database

```sql
CREATE DATABASE SpaceFlow;
```

Optional dedicated database user:

```sql
CREATE USER 'spaceflow_user'@'localhost'
IDENTIFIED BY 'your_password';

GRANT ALL PRIVILEGES ON SpaceFlow.*
TO 'spaceflow_user'@'localhost';

FLUSH PRIVILEGES;
```

## 7. Configure the Database

In `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=SpaceFlow
DB_USERNAME=spaceflow_user
DB_PASSWORD=your_password
```

Or use your MySQL root account:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=SpaceFlow
DB_USERNAME=root
DB_PASSWORD=your_root_password
```

## 8. Clear Laravel Configuration Cache

```bash
php artisan config:clear
```

## 9. Run Database Migrations

```bash
php artisan migrate
```

## 10. Create the Storage Link

```bash
php artisan storage:link
```

## 11. Build Frontend Assets

For development:

```bash
npm run dev
```

Or build assets:

```bash
npm run build
```

## 12. Start the Laravel Server

```bash
php artisan serve
```

The application will normally be available at:

```text
http://127.0.0.1:8000
```

---

## Web Application

Login page:

```text
http://127.0.0.1:8000/login
```

Dashboard:

```text
http://127.0.0.1:8000/dashboard
```

---

# REST API

The API base URL during local development is:

```text
http://127.0.0.1:8000/api
```

Laravel Sanctum is used for API authentication.

Protected requests require:

```text
Authorization: Bearer YOUR_TOKEN
```

## Main API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/register` | Register a new customer |
| POST | `/api/login` | Customer login |
| POST | `/api/logout` | Logout current customer |
| GET | `/api/profile` | Get customer profile |
| GET | `/api/centers` | Get centers |
| GET | `/api/center/{id}/spaces` | Get spaces by center |
| POST | `/api/spaces/search` | Search available spaces |
| POST | `/api/space/{id}/bookings` | Create a booking |
| GET | `/api/bookings` | Get authenticated customer's bookings |
| DELETE | `/api/bookings/{id}` | Cancel a booking |

---

## Register Example

```http
POST /api/register
```

```json
{
    "name": "Test Customer",
    "email": "customer@example.com",
    "password": "123456789",
    "phone_number": "0999999999",
    "address": "Damascus",
    "date_of_birth": "1995-05-15",
    "gender": "female"
}
```

## Login Example

```http
POST /api/login
```

```json
{
    "email": "customer@example.com",
    "password": "123456789"
}
```

## Search Available Spaces Example

```http
POST /api/spaces/search
```

```json
{
    "booking_date": "2026-12-30",
    "start_time": "10:00",
    "end_time": "13:00",
    "number_of_people": 15
}
```

## Create Booking Example

```http
POST /api/space/1/bookings
```

```json
{
    "booking_date": "2026-12-30",
    "start_time": "10:00",
    "end_time": "12:30",
    "number_of_people": 10
}
```

The server automatically calculates:

```text
total_price
```

and sets:

```text
status = pending
```

## Cancel Booking Example

```http
DELETE /api/bookings/1
```

Only bookings with `pending` or `confirmed` status can be cancelled.

---

# Postman Collection

The project includes API requests that can be tested using Postman.

Recommended groups:

```text
Authentication
- Register
- Login
- Logout

Profile
- Get Profile

Centers & Spaces
- Get Centers
- Get Spaces By Center
- Search Available Spaces

Bookings
- Create Booking
- Get My Bookings
- Cancel Booking
```

Do not commit real API tokens or real passwords to the repository.

---

## Project Structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/
│   │   └── Web/
│   ├── Middleware/
│   └── Requests/
├── Models/

database/
└── migrations/

resources/
└── views/

routes/
├── api.php
└── web.php

public/
storage/
```

The project separates API controllers from Web controllers to keep the application structure organized.

---

## Security

The project uses:

- Laravel Authentication
- Laravel Sanctum for API tokens
- Middleware for role-based access
- Form Request validation
- Password hashing
- CSRF protection for web forms
- User-specific booking access

Customers can only view and cancel their own bookings.

---

## Author

Developed as a Laravel Backend project for practicing:

- Backend Development
- REST API Design
- Database Relationships
- Authentication and Authorization
- Laravel Blade
- Business Rules
- Postman API Testing
