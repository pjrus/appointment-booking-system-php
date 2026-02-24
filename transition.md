# PHP/MySQL to JS/MongoDB Transition Plan

This document outlines the strategic plan to transition the Appointment Booking System from its current PHP and MySQL stack to a modern JavaScript-based stack using Node.js and MongoDB.

## 1. Architectural Changes

### Current Stack:
- **Backend:** PHP
- **Database:** MySQL (Relational)
- **Frontend:** HTML/CSS/JS written within PHP templates

### Proposed Stack:
- **Backend/API:** Node.js with Express (or Next.js API Routes)
- **Database:** MongoDB (NoSQL) using Mongoose ORM
- **Frontend:** React (Next.js or Vite) for a modern, responsive Single Page Application (SPA)

## 2. Database Schema Transition (MySQL to MongoDB)

MongoDB is a NoSQL document database. We will transition from flat relational tables to hierarchical JSON-like documents.

### A. Collections Plan
1. **`doctors` Collection** (Replaces `doctor` table)
   - Store doctor profile, specialization, and contact info.
2. **`appointments` Collection** (Replaces `booked_appts` table)
   - Store booking details.
   - Reference `doctor` via `doctorId` (MongoDB ObjectId).
3. **`settings` Collection** (Replaces `settings` table)
   - Maintain a single document for global app settings.
4. **`durationTypes` Collection** (Replaces `appt_duration_types` table)
   - Store allowed durations (can also be migrated to static configuration if rarely changed).

### B. Example Mongoose Schema Structure

**Appointment Schema (`appointments`):**
```javascript
const appointmentSchema = new mongoose.Schema({
  patient: {
    firstName: { type: String, required: true },
    lastName: { type: String, required: true },
    gender: { type: String, enum: ['Male', 'Female', 'Other'] },
    email: { type: String, required: true }
  },
  doctor: { type: mongoose.Schema.Types.ObjectId, ref: 'Doctor' },
  appointmentDetails: {
    date: { type: Date, required: true },
    startTime: { type: String, required: true },
    endTime: { type: String },
    type: { type: String, enum: ['online', 'offline'] },
    durationMinutes: { type: Number },
    message: { type: String }
  },
  billing: {
    cost: { type: Number, required: true },
    statementIssued: { type: Boolean, default: false }
  }
}, { timestamps: true });
```

## 3. Migration Phases

### Phase 1: Planning & Setup
- Initialize the new JavaScript project (e.g., `npx create-next-app` or a standard Express server).
- Setup MongoDB cluster (e.g., MongoDB Atlas) and connect via Mongoose.
- Define all Mongoose schemas mirroring the translated conceptual data model.

### Phase 2: Data Migration Script (ETL)
- Write a one-off Node.js script to extract data from the local MySQL database and insert it into MongoDB.
- Map relational constraints (like `doc_id` in appointments) to MongoDB ObjectIds.
  - *Step 1:* Migrate Doctors and store their new `_id` mappings.
  - *Step 2:* Migrate Appointments, replacing MySQL `doc_id` with the newly assigned Doctor `_id`.
  - *Step 3:* Migrate Settings and Duration Types.

### Phase 3: Backend API Development
- Develop RESTful API endpoints using Node.js/Express.
  - Endpoints include `GET /api/doctors`, `POST /api/appointments`, `GET /api/settings`, etc.
- Port booking validation logic (e.g., preventing double bookings or checking business hours) previously handled in PHP.

### Phase 4: Frontend Development
- Rebuild the user interface using React.
- Apply modern, dynamic styling best practices (clean UI, responsive layout, clear status messaging).
- Integrate the frontend components directly with the new Node.js APIs.

### Phase 5: Testing & Deployment
- Run local unit and E2E tests on the new stack to ensure parity with the PHP system.
- Perform a final delta data synchronization between MySQL and MongoDB.
- Deploy the frontend and backend (e.g., Vercel, Render, or a custom VPS) and update DNS records.
