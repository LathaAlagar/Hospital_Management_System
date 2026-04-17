# Hospital Management System (HMS) - Complete Feature Documentation

## System Overview
A comprehensive PHP + MySQL web-based Hospital Management System with 6 user roles and advanced features for appointment management, prescription handling, inventory tracking, and AI-powered health assistance.

---

## 🔐 User Authentication Credentials

### Test Accounts (Demo Database)
- **Admin Account:**
  - Email: `admin@hms.test`
  - Password: `admin123`

- **Doctor Account:**
  - Username: `karthik`
  - Password: `karthik123`

- **Patient Account:**
  - Username: `anjan`
  - Password: `anjan123`

- **Other Roles:** Create via Admin Panel > Add User

---

## 👥 Implemented User Roles & Features

### 1. **ADMIN DASHBOARD** (`/admin/`)
**Purpose:** System-wide management and oversight

#### Features:
- ✅ **Dashboard Overview**
  - 6 Key Statistics Cards (Total Patients, Doctors, Today's Appointments, Active Users, Issued Prescriptions, Unread Notifications)
  - Real-time data queries

- ✅ **User Management** (`users.php`)
  - View all users with role and status
  - Deactivate inactive users
  - Delete users from system
  - Search and filter by role

- ✅ **Add New User** (`add_user.php`)
  - Create users with role selection (doctor, patient, receptionist, pharmacist)
  - Set initial password
  - Automatic account activation

- ✅ **User Editing** (`edit_user.php`)
  - Update user details (name, email)
  - Modify user role
  - Change password
  - Update user status

- ✅ **Appointment Management** (`appointments.php`)
  - View all system appointments
  - Filter by status (all, pending, approved, rejected)
  - See doctor and patient information
  - Track appointment dates and times

- ✅ **System Reports** (`reports.php`)
  - Monthly appointment statistics
  - User distribution by role
  - Prescription issuance trends
  - System performance metrics

- ✅ **AI Assistant Access** (link in sidebar)

---

### 2. **DOCTOR DASHBOARD** (`/doctor/`)
**Purpose:** Clinical interface for patient care and prescription management

#### Features:
- ✅ **Dashboard Overview**
  - 4 Statistics: Today's Appointments, Total Appointments, Issued Prescriptions, Active Patients
  - 10 Most Recent Appointments list with patient names and status

- ✅ **Appointments Management** (`appointments.php`)
  - View all appointments assigned to doctor
  - Filter by status (all, today, pending, approved)
  - See patient and time details
  - Track appointment status

- ✅ **Patient Management** (`patients.php`)
  - View all patients doctor has treated
  - Track number of visits per patient
  - Access patient history

- ✅ **Patient Medical Details** (`patient_details.php`)
  - Complete patient medical history
  - All previous appointments with doctors
  - Prescription history issued to patient
  - Medical information and conditions documented

- ✅ **Issue Prescription** (`issue_prescription.php`)
  - Create new prescriptions for patients (auto-select or search)
  - Fields: Medicine name, dosage, duration, diagnosis, notes
  - Submit for pharmacist dispensing
  - Track all issued prescriptions

- ✅ **Prescriptions List** (`prescriptions.php`)
  - View all prescriptions issued by doctor
  - Status: Pending or Issued (dispensed by pharmacist)
  - Modal view for prescription details
  - Timestamps for tracking

- ✅ **AI Assistant Access** (link in sidebar)

---

### 3. **PATIENT PORTAL** (`/user/`)
**Purpose:** Patient self-service for appointments, medical records, and prescriptions

#### Features:
- ✅ **Dashboard Overview**
  - 3 Statistics: Total Appointments, Approved Appointments, Issued Prescriptions
  - Next 3 upcoming appointments
  - Quick action buttons

- ✅ **Appointment Booking** (`appointments.php`)
  - Browse available doctors
  - Select appointment date and time
  - View appointment history
  - Track appointment status (pending → approved → completed)

- ✅ **Prescription Viewing & Download** (`prescriptions.php`)
  - View all prescriptions issued to patient
  - Download prescriptions as TXT files
  - See medicine, dosage, duration, diagnosis
  - Track prescription status (pending or issued/dispensed)

- ✅ **Medical History** (`medical_history.php`)
  - View all past appointments and visits
  - See doctor names and dates
  - Statistics: Total visits, prescriptions, issued count
  - Chronological visit tracking

- ✅ **Profile Management** (`profile.php`)
  - View and edit personal information (name, email)
  - Update medical information (blood type, allergies, conditions)
  - Change password
  - Save medical history

- ✅ **AI Assistant Access** (link in sidebar)

---

### 4. **RECEPTIONIST MODULE** (`/receptionist/`)
**Purpose:** Appointment workflow management and doctor coordination

#### Features:
- ✅ **Dashboard Overview**
  - Pending Appointments count and quick actions
  - Statistics: Today's appointments, active appointments, approved appointments
  - Recent pending appointments list

- ✅ **Appointment Management** (`appointments.php`)
  - View pending appointment requests
  - Filter by status (all, pending, approved, rejected)
  - **Approve** appointments (auto-notify doctor)
  - **Reject** appointments with optional reason
  - **Edit** appointment details

- ✅ **Daily Queue Management** (`queue.php`)
  - Display today's approved appointments sorted by time
  - Patient-Doctor mapping for queue
  - Upcoming days forecast (next week appointments)
  - Printable queue for management

- ✅ **Doctor Notification System** (`notify_doctor.php`)
  - Send notifications to specific doctors
  - Compose notification title and message
  - Track notification sending
  - Notifications visible to doctors in their dashboards

- ✅ **AI Assistant Access** (link in sidebar)

---

### 5. **PHARMACIST DASHBOARD** (`/pharmacist/`)
**Purpose:** Prescription dispensing and medication inventory management

#### Features:
- ✅ **Dashboard Overview**
  - Pending Prescriptions count
  - Statistics cards: Pending count, Issued count, Total medicines
  - List of 10 pending prescriptions to dispense
  - Patient and Medicine details for each

- ✅ **Prescription Dispensing** (`prescriptions.php`)
  - View pending prescriptions requiring dispensing
  - See prescription details: Patient, Doctor, Medicine, Dosage, Diagnosis
  - **Dispense** button marks prescription as issued
  - Filter view: Pending or Issued
  - Track dispensing history

- ✅ **Medicines Database** (`medicines.php`)
  - View all medicines in system (from prescriptions)
  - Track medicine usage frequency
  - Last used date for each medicine
  - Reference database for pharmacy staff

- ✅ **Inventory Management** (`inventory.php`)
  - Stock level tracking for all medicines
  - Mock inventory data with quantities
  - **Expiry date tracking** for each medicine
  - **Low stock alerts** (< 50 units)
  - **Expiring soon warnings** (< 60 days to expiry)
  - Status indicators: OK, Low Stock, Expiring Soon
  - Color-coded rows for quick identification

- ✅ **AI Assistant Access** (link in sidebar)

---

### 6. **AI MEDICAL ASSISTANT** (`/chatbot/`)
**Purpose:** Accessible across all roles for health guidance

#### Features:
- ✅ **Symptom Checker Module**
  - 5 Common symptoms with possible conditions
  - Personalized recommendations (fever, cough, headache, body ache, sore throat)
  - Doctor consultation suggestions
  - Click-to-learn interface

- ✅ **FAQ Section** (Role-aware)
  - Context-sensitive FAQs for different user roles
  - Doctor-specific: How to issue prescriptions
  - Patient-specific: Booking appointments, downloading prescriptions, rescheduling
  - Pharmacist-specific: Prescription dispensing
  - General: Office hours, scheduling policies

- ✅ **Medicine Information Module**
  - Educational information on common medicines
  - Dosage guidelines
  - Cautions and interactions
  - Paracetamol, Ibuprofen, Amoxicillin, Cetirizine examples

- ✅ **Emergency Guidance**
  - 4 Emergency scenarios with immediate guidance
  - Chest pain, Severe bleeding, Difficulty breathing, Poisoning
  - Clear instructions to call 911 or emergency services
  - Poison Control number (1-800-222-1222)

- ✅ **Interactive Chat Interface**
  - Real-time message display (user & bot)
  - Smooth scrolling chat history
  - Tab-based navigation
  - Professional UI with gradients

---

## 🗄️ Database Schema

### Core Tables:

**users**
```sql
- id (PRIMARY KEY)
- name, email, password (MD5 hashed - demo only)
- role ENUM('admin', 'doctor', 'user', 'receptionist', 'pharmacist')
- status ENUM('active', 'inactive')
- created_at, updated_at TIMESTAMP
```

**appointments**
```sql
- id (PRIMARY KEY)
- patient_id, doctor_id
- appointment_date, appointment_time
- status ENUM('pending', 'approved', 'rejected', 'completed')
- created_at
```

**prescriptions**
```sql
- id (PRIMARY KEY)
- patient_id, doctor_id
- medicine, dosage, duration
- diagnosis, notes (TEXT)
- issued_status ENUM('pending', 'issued')
- created_at
```

**notifications**
```sql
- id (PRIMARY KEY)
- doctor_id
- title, message (TEXT)
- type, is_read (BOOLEAN)
- created_at
```

**patients** (Patient medical information)
```sql
- id (PRIMARY KEY)
- user_id, blood_type, allergies, medical_conditions (TEXT)
- created_at, updated_at
```

**doctors**
```sql
- id (PRIMARY KEY)
- user_id, specialization, experience_years, qualifications
- created_at, updated_at
```

---

## 🛠️ Technology Stack

- **Backend:** PHP 8.2.25
- **Database:** MySQL 8.0
- **Frontend:** Bootstrap 5.3.2 + Bootstrap Icons 1.11.0
- **Server:** PHP Built-in Development Server (localhost:8000)
- **Authentication:** Session-based with MD5 hashing (demo, not production recommended)
- **Data Access:** PDO (PHP Data Objects) with prepared statements

---

## 🔒 Security Features

- ✅ **Session-based Authentication:** User login/logout system
- ✅ **Role-Based Access Control (RBAC):** Each page checks user role before loading
- ✅ **SQL Injection Prevention:** PDO prepared statements
- ✅ **Cross-Site Scripting (XSS) Prevention:** htmlspecialchars() for output
- ✅ **Password Hashing:** MD5 (demo only - use bcrypt/Argon2 in production)

---

## 📂 File Structure

```
hospital/
├── index.php                          (Main landing page)
├── docker-compose.yml                 (Optional Docker configuration)
├── Dockerfile                         (Optional containerization)
├── admin/
│   ├── dashboard.php                  (Admin overview)
│   ├── users.php                      (User management)
│   ├── add_user.php                   (Add new user)
│   ├── edit_user.php                  (Edit user details)
│   ├── appointments.php               (All appointments)
│   └── reports.php                    (System reports)
├── doctor/
│   ├── dashboard.php                  (Doctor overview)
│   ├── appointments.php               (Doctor appointments)
│   ├── patients.php                   (Patient list)
│   ├── patient_details.php            (Medical history)
│   ├── issue_prescription.php         (Create prescription)
│   └── prescriptions.php              (View prescriptions)
├── user/
│   ├── dashboard.php                  (Patient overview)
│   ├── appointments.php               (Book/view appointments)
│   ├── prescriptions.php              (Download prescriptions)
│   ├── medical_history.php            (Visit history)
│   └── profile.php                    (Edit profile)
├── receptionist/
│   ├── dashboard.php                  (Receptionist overview)
│   ├── appointments.php               (Approve/reject appointments)
│   ├── queue.php                      (Daily queue)
│   └── notify_doctor.php              (Send notifications)
├── pharmacist/
│   ├── dashboard.php                  (Prescriptions & stats)
│   ├── prescriptions.php              (Dispense prescriptions)
│   ├── medicines.php                  (Medicine reference)
│   └── inventory.php                  (Stock & expiry tracking)
├── chatbot/
│   └── index.php                      (AI medical assistant)
├── auth/
│   ├── login.php                      (User authentication)
│   └── logout.php                     (Session termination)
├── includes/
│   ├── config.php                     (Database config)
│   └── db.php                         (PDO connection)
├── assets/
│   └── css/
│       └── style.css                  (Global styles - optional)
└── sql/
    └── hms.sql                        (Database schema & sample data)
```

---

## 🚀 Running the Application

### Prerequisites:
- PHP 7.4+ (tested with 8.2.25)
- MySQL 8.0+
- Web browser (Chrome, Firefox, Edge, Safari)

### Setup Steps:

1. **Database Setup:**
   ```batch
   # Windows PowerShell
   Get-Content sql/hms.sql | & "C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe" -u root
   ```

2. **Start PHP Development Server:**
   ```bash
   php -S localhost:8000
   ```

3. **Access Application:**
   - Open browser: `http://localhost:8000`
   - Guest can browse, click "Login" to use test credentials

4. **Navigate:**
   - Admin: Admin Dashboard
   - Doctor: Doctor Dashboard
   - Patient: Patient Portal
   - Receptionist: Appointment Management
   - Pharmacist: Prescription Dispensing

---

## ✅ Feature Completion Status

| Feature | Status | Location |
|---------|--------|----------|
| Admin Dashboard | ✅ Complete | `/admin/dashboard.php` |
| User Management | ✅ Complete | `/admin/users.php` etc |
| Doctor Appointments | ✅ Complete | `/doctor/appointments.php` |
| Patient Portal | ✅ Complete | `/user/*` |
| Receptionist Workflow | ✅ Complete | `/receptionist/*` |
| Pharmacist Dispensing | ✅ Complete | `/pharmacist/prescriptions.php` |
| Inventory Management | ✅ Complete | `/pharmacist/inventory.php` |
| AI Medical Assistant | ✅ Complete | `/chatbot/index.php` |

---

## 📈 Future Enhancements

- 🔲 Appointment rescheduling system
- 🔲 Patient-Doctor messaging system
- 🔲 SMS notifications integration
- 🔲 Advanced prescription refill system
- 🔲 Machine learning-based appointment optimization
- 🔲 Email notifications
- 🔲 Telemedicine video call integration
- 🔲 Advanced reporting with charts
- 🔲 Two-factor authentication (2FA)
- 🔲 Production-grade password hashing (bcrypt/Argon2)

---

## 📝 Notes

- Current demo uses MD5 password hashing (NOT secure for production)
- Sample data includes 3 test users (admin, doctor, patient)
- AI Assistant provides educational guidance only (not medical diagnosis)
- Inventory data is mock for demo purposes
- Date/time validation can be enhanced based on requirements

---

**Version:** 1.0  
**Last Updated:** 2024  
**Status:** Development Complete - Ready for Testing

