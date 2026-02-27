#  Martial Arts - Gym Management System

A comprehensive web-based management system for  Martial Arts gym, built with PHP and MySQL. The platform enables students to browse courses, book classes, and manage memberships, while providing administrators with full CRUD capabilities.

## Features
- **User Authentication**: Secure login/registration with role-based access (admin/user)
- **Course Management**: Browse and book specialty courses with pricing
- **Class Scheduling**: Weekly timetable with real-time class booking
- **Membership Plans**: Multiple membership tiers with monthly pricing
- **Admin Dashboard**: Complete control over instructors, courses, and memberships
- **Personal Dashboard**: Users can view and manage their bookings
- **Responsive Design**: Mobile-friendly interface

## Technologies Used
- **Backend**: PHP (Native)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Libraries**: Font Awesome 6.4.0, Google Fonts

## Installation
1. Clone the repository to your web server directory
2. Configure database connection in `index/conn.php`
3. Import the database schema
4. Start Apache and MySQL services
5. Access via `http://localhost/htu-marital-arts/index/index.php`

## Database Tables
- users
- instructors
- courses
- memberships
- timetable
- bookings

## User Roles

### Regular Users
- Browse courses and memberships
- View weekly class schedule
- Book courses, classes, and memberships
- Manage their bookings

### Administrators
- All user permissions
- Add/edit/delete instructors with photo upload
- Add/edit/delete courses and memberships
- View all system data

## Folder Structure
```
├── index/           # Main application files
├── sign_log/        # Authentication
├── nav/             # Navigation components
├── footer/          # Footer components
├── CSS/             # Stylesheets
├── JavaScript/      # Client-side scripts
└── Asset/           # Images and uploads
```
