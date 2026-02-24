# Database Schema Document

This document outlines the database schema used in the current PHP-based Appointment Booking System. The system uses a MySQL relational database consisting of four primary tables.

## 1. `appt_duration_types`
Defines the available durations for appointments.

- `id` (INT, Primary Key, Auto Increment): Unique identifier.
- `duration_minutes` (INT): Duration in minutes (e.g., 30, 60, 90).
- `duration_label` (VARCHAR 50, Unique): Human-readable label (e.g., 'Short', 'Long').
- `is_active` (TINYINT 1): Boolean indicating if the duration type is active.

## 2. `booked_appts`
Stores information about the booked appointments.

- `id` (INT, Primary Key, Auto Increment): Unique identifier for the booking.
- `firstName` (VARCHAR 100): Patient's first name.
- `lastName` (VARCHAR 100): Patient's last name.
- `gender` (ENUM: 'Male', 'Female', 'Other'): Patient's gender.
- `email` (VARCHAR 255): Patient's email address.
- `date` (DATE): Date of the appointment.
- `doc_id` (INT, Foreign Key): Reference to the assigned doctor in the `doctor` table.
- `start_time` (TIME): Start time of the appointment.
- `end_time` (TIME): End time of the appointment.
- `appointmentType` (VARCHAR 255): Type of appointment (e.g., 'online', 'offline').
- `message` (TEXT): Optional message or notes from the patient.
- `duration` (INT): Duration of the appointment in minutes.
- `cost` (DECIMAL 10,2): Cost of the appointment.
- `statement` (TINYINT 1): Boolean flag indicating if a statement has been issued.

## 3. `doctor`
Stores the profiles of the doctors available for booking.

- `doc_id` (INT, Primary Key, Auto Increment): Unique identifier for the doctor.
- `doc_title` (VARCHAR 10): Title (e.g., 'Dr').
- `doc_fname` (VARCHAR 50): Doctor's first name.
- `doc_sname` (VARCHAR 50): Doctor's surname.
- `doc_email` (VARCHAR 300): Doctor's email address.
- `doc_address` (VARCHAR 300): Doctor's clinic or residential address.
- `doc_specialisation` (VARCHAR 100): Doctor's medical specialization.
- `doc_phoneno` (VARCHAR 15, Unique): Doctor's contact number.

## 4. `settings`
Contains global application settings for appointments and availability.

- `id` (INT, Primary Key, Auto Increment): Unique identifier.
- `cost` (INT): Default cost for an appointment.
- `email` (VARCHAR 255, Unique): Primary contact email for the clinic/system.
- `online_location` (VARCHAR 500): Default link or location for online meetings (e.g., Zoom link).
- `offline_location` (VARCHAR 500): Physical address for offline appointments.
- `appt_slot_interval` (INT): Default interval between appointment slots in minutes.
- `days_of_week_allowed` (VARCHAR 250): Comma-separated list of allowed days (e.g., '2,3,4,5' for Mon-Thu).
- `created_at` (TIMESTAMP): Record creation time.
- `updated_at` (TIMESTAMP): Record last update time.
