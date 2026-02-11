# HMS - Hive Management System

A comprehensive resource management platform built for **Hive Club**, designed to streamline workspace bookings, library inventory, and member management.

## About Hive Club

Hive is a collaborative workspace and community club that provides members with access to coworking spaces, meeting rooms, and a curated library of professional development resources. This system was custom-built to manage their day-to-day operations efficiently.

## Features

### 🪑 Workspace Management
- **Seat Booking**: Individual workstation reservations with real-time availability
- **Coworking Table Booking**: Reserve entire collaborative workspace clusters
- **Visual Floor Plan**: Interactive hexagonal grid showing live seat/table status
- **Duration-Based Booking**: Flexible booking periods from 5 minutes to 3 hours
- **Conflict Detection**: Prevents double-bookings with smart overlap validation

### 📚 Library Management
- **Book Catalog**: Comprehensive inventory with cover images and author details
- **Real-Time Stock Tracking**: Live availability updates based on active loans
- **Loan Workflow**: Request → Admin Approval → Physical Handover → Return
- **Multi-Copy Support**: Track multiple copies of the same title
- **User-Friendly Interface**: Browse, search, and filter books by title, author, or status

### 👥 Member Management
- **User Authentication**: Secure login system for members and administrators
- **Role-Based Access**: Separate dashboards for users and admins
- **Booking History**: Track all past and current reservations
- **Profile Management**: Member information and activity tracking

### 🔧 Admin Dashboard
- **Booking Approvals**: Review and manage all workspace and book requests
- **Inventory Control**: Add, edit, and remove books from the catalog
- **Status Management**: Multi-stage approval workflow (Pending → Approved → Out → Returned)
- **Export Functionality**: Download booking history as CSV for reporting
- **Search & Filters**: Advanced filtering by user, asset type, and status

## Getting Started

Follow these steps to set up the project on your local machine using our built-in Laravel scripts.

### Prerequisites

- **Docker Desktop** (Recommended for Laravel Sail)
- **OR** Local development environment:
  - PHP 8.2+
  - Composer
  - Node.js & npm
  - MySQL

### Installation

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd HMS
   ```

2. **Run the automated setup:**
   This command installs dependencies, sets up your `.env`, generates app keys, and runs migrations.
   ```bash
   composer setup
   ```

3. **Start the development environment:**
   We use a unified command to start the Laravel server, Vite, and the background queue listener simultaneously.
   ```bash
   composer dev
   ```
### If using Xampp

## XAMPP Control Panel Steps

Follow these steps when running the project using XAMPP.

### 1. Start Apache and MySQL

Open the XAMPP Control Panel.
Start:

* Apache
* MySQL

---

### 2. Open phpMyAdmin

Click **Admin** next to the MySQL service.

---

### 3. Select the Database

Inside phpMyAdmin:

1. Open the database **`hive`**
2. Click **`coworking_tables`**
3. Go to the **SQL** tab

---

### 4. Update User Role

To change your role:

1. Open the **users** table
2. Double-click the **role** column
3. Change it to the role you want (e.g., `admin`)

---
### 5. Add Seats and Tables Through the GUI

After updating your role:

1. Log in to the HMS system

2. Go to Admin Dashboard

3. Use the built-in GUI to:

4. Add seats

5. Add coworking tables

6. Add books

7. Manage inventory

---

### 6. Fix MySQL Port Issue

If MySQL fails to start, it is usually a port conflict.

Steps:

1. In XAMPP, click **Config** next to MySQL
2. Open **my.ini**
3. Change both port entries to a new port, for example:

```
port=3307
```

4. Save the file
5. Restart MySQL

---

### 7. Continue With Laravel Setup

After MySQL is running:

1. **Run migrations**
   ```bash
   php artisan migrate
   ```
2. **Run the development server**
   ```bash
   php artisan serve
   ```
3. **Frontend Asset Development (Vite)**

    This project uses Vite for compiling frontend assets such as Tailwind CSS and JavaScript.
    
    To start the Vite development server:
    ```bash
    npm install
    npm run dev
    ``` 
    Note: Keep this process running in a separate terminal while working on the frontend.

## Technology Stack

- **Framework**: Laravel 11.x
- **Frontend**: Blade Templates with Alpine.js
- **Styling**: Tailwind CSS (custom design system)
- **Database**: MySQL
- **Server**: PHP 8.2+

## Key Routes

### User Routes
- `/dashboard` - User dashboard with booking overview
- `/seats` - Browse and book individual seats
- `/coworking-tables` - Reserve collaborative workspaces
- `/library` - Browse and request books
- `/bookings` - View booking history

### Admin Routes
- `/admin/dashboard` - Admin overview and statistics
- `/admin/bookings` - Manage booking approvals
- `/admin/books` - Library inventory management
- `/admin/members` - User management

## Design Philosophy

The HMS platform features a bold, modern design with:
- **Charcoal & Amber** color scheme for professional aesthetics
- **Hexagonal grid** for intuitive workspace visualization
- **Glassmorphism effects** for depth and visual interest
- **Micro-animations** for enhanced user engagement
- **Responsive layout** optimized for desktop and tablet use

## Database Schema

### Core Tables
- `users` - Member accounts and authentication
- `seats` - Individual workstation inventory
- `coworking_tables` - Collaborative workspace clusters
- `books` - Library catalog with stock tracking
- `bookings` - Polymorphic booking records for all asset types

### Booking Statuses
- **Pending**: Awaiting admin approval
- **Approved**: Confirmed reservation (seats/tables) or ready for pickup (books)
- **Handover Pending**: Book approved, awaiting physical checkout
- **Out**: Book currently checked out to member
- **Rejected**: Request denied by admin

## Development Notes

- **Polymorphic Relationships**: Bookings use Laravel's polymorphic relations to handle multiple asset types (Seat, CoworkingTable, Book)
- **Real-Time Stock**: Book availability is calculated dynamically by subtracting active bookings from total stock
- **Time-Based Validation**: Prevents booking conflicts by checking overlapping time slots
- **Admin Workflow**: Multi-stage approval process for physical asset handovers

## Future Enhancements

- Email notifications for booking confirmations
- Calendar integration for workspace reservations
- Mobile app for on-the-go bookings
- Analytics dashboard for usage statistics
- Automated late return reminders

## License

This project was custom-built for Hive Club. All rights reserved.

## Support

For issues or feature requests, please contact the Hive Club administration team.

---
