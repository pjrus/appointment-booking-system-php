# PHP Appointment Booking System

## Project Description
A full-stack web application designed for scheduling consultations. Built using PHP and a MySQL backend, it demonstrates CRUD operations, database integration, and server-side scripting.

## Tech Stack
- Frontend: HTML5, CSS3, JavaScript
- Backend: PHP
- Database: MySQL

## Purpose & Problem Solved
Developed for my VCE Software Development project, this system replaces manual booking methods (like diaries or spreadsheets) with a streamlined, digital interface. It minimises administrative overhead and prevents double-booking through robust server-side validation.

## Key Features & Design
- **Separation of Concerns:** Clean architecture separating frontend from PHP business logic.
- **Conflict Prevention:** Active database querying guarantees no overlapping appointments.
- **Dynamic Capabilities:** Includes automated `.ics` calendar generation for clients.

## Database Overview
The normalised MySQL database consists of:
- `doctor`: Practitioner profiles and contact info.
- `booked_appts`: Transactional appointments linking patients to doctors.
- `appt_duration_types`: Customisable time increments.
- `settings`: Global system configurations.

## Deployment Instructions

### Local Deployment (XAMPP/MAMP/LAMP)
1. Install a local server environment such as XAMPP, MAMP, or a standard LAMP stack.
2. Clone this repository into the server's root web directory (e.g., `htdocs` for XAMPP or `/var/www/html` for Linux).
3. Start the Apache and MySQL services.
4. Open your database management tool (e.g., phpMyAdmin) and create a new database named `appointmentbook`.
5. Import the provided `backup.sql` file into the new database to establish the schema and seed data.
6. Access the application via a web browser at `http://localhost/appointment-booking-system-php`.

### VPS Deployment (Linux + Apache + MySQL)
1. Provision a Linux Virtual Private Server (Ubuntu/Debian recommended).
2. Install Apache, MySQL, and PHP.
3. Secure the MySQL installation, create the `appointmentbook` database, and assign a dedicated user.
4. Clone the repository into `/var/www/html`.
5. Import `backup.sql` into the MySQL database via the command line.
6. Configure the Apache virtual host to point to the repository directory.
7. Restart Apache and access the application via the server's IP address or configured domain name.

### Shared Hosting Deployment
1. **Access Control Panel:** Log into your shared hosting control panel (e.g., cPanel, Plesk).
2. **Create the Database:** 
   - Locate the "MySQL Databases" wizard.
   - Create a new database named `appointmentbook` (or similar).
   - Create a new MySQL user with a strong password.
   - Assign the new user to the database, ensuring you grant "All Privileges". Keep note of the database name, username, and password.
3. **Import the Schema:** 
   - Open the "phpMyAdmin" application from your control panel.
   - Select your newly created database on the left sidebar.
   - Click the "Import" tab at the top.
   - Upload the `backup.sql` file provided in this repository and execute the import to set up your tables and sample data.
4. **Update Configuration Paths:** 
   - Open the PHP files that connect to the database (specifically `appointments/process-form.php` and `clients/process-form.php`).
   - Update the `$conn = new mysqli("localhost", "root", "", "appointmentbook");` line. Replace `"root"` with your new database username, the empty string `""` with your database password, and `"appointmentbook"` with the exact name of your created database.
5. **Upload the Application:** 
   - Open your control panel's "File Manager" or use an FTP client (like FileZilla).
   - Navigate to the `public_html` directory (or the root directory of your addon domain).
   - Upload all project files and folders directly into this directory. Ensure the structure mirrors the repository.
6. **Verify Online:** Navigate to your live domain in a web browser to ensure the application loads and connects to the database successfully.

## Future Improvements & Learning
- Future scope includes adopting MVC architecture, user authentication, and RESTful APIs.
- The project provided practical insights into full-stack development, raw SQL queries, PHP session state management, and algorithmic problem-solving applied to real-world business constraints.
