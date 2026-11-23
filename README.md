
# Student Information Management System (SIMS)

A web-based Student Information Management System developed using PHP, MySQL, HTML, CSS, and Bootstrap.

This project allows users to manage student records through CRUD operations (Create, Read, Update, and Delete).

## Features

- Add new student records
- View all registered students
- Edit existing student information
- Delete student records with confirmation
- Search students by student number, name, email, or course
- Validate student information
- Prevent duplicate student numbers and email addresses
- Responsive interface using Bootstrap and custom CSS

## Technologies Used

- PHP
- MySQL / MariaDB
- HTML5
- CSS3
- Bootstrap 5
- PDO (PHP Data Objects)
- XAMPP
- Visual Studio Code

## Database Structure

Database Name: `student_management`

Table Name: `students`

| Column | Data Type | Description |
|--------|-----------|-------------|
| student_id | INT | Primary key, auto-increment |
| student_number | VARCHAR(30) | Unique student number |
| first_name | VARCHAR(100) | Student's first name |
| last_name | VARCHAR(100) | Student's last name |
| email | VARCHAR(150) | Unique email address |
| course | VARCHAR(100) | Student's course |
| year_level | INT | Student's year level |
| created_at | TIMESTAMP | Date and time record was created |

## Installation Instructions

1. Install XAMPP and Visual Studio Code.
2. Download or clone this repository.
3. Place the project folder inside `C:\xampp\htdocs\`.
4. Open the XAMPP Control Panel.
5. Start Apache and MySQL.
6. Open `http://localhost/phpmyadmin/`.
7. Import the `database.sql` file using the Import tab.
8. Verify the database settings in `db.php`.
9. Open the application in your browser:

   `http://localhost/php-crud/index.php`

## Default Database Configuration

Host: localhost

Database: student_management

Username: root

Password: (empty for the default local XAMPP installation)

These settings are intended for local development only.

## Project File Structure

    php-crud/
    ├── assets/
    │   └── css/
    │       └── style.css
    ├── add.php
    ├── create.php
    ├── database.sql
    ├── db.php
    ├── delete.php
    ├── edit.php
    ├── index.php
    ├── README.md
    ├── test_connection.php
    └── update.php

## CRUD Operations

### Create
Users can add student information using the Add Student form.

### Read
Users can view student records on the main dashboard and search for specific students.

### Update
Users can modify existing student information using the Edit Student form.

### Delete
Users can remove student records after confirming the deletion.

## Security Features

- PDO prepared statements for database queries
- Server-side input validation
- HTML output escaping
- Database uniqueness constraints
- POST requests for update and delete operations

## Project Status

Core CRUD operations and student search functionality are implemented.

## Developers

Banwa, Jeyvezer 
Bumilac, Armel
Dimacaling, Alihakim

University of the Cordilleras
