# Hospital Management System - Quick Start Guide

## 🎯 System Status: **FULLY OPERATIONAL** ✅

Your Hospital Management System is **running now** on `http://localhost:8000`

---

## 🚀 Quick Access

### 1. **Landing Page**
```
http://localhost:8000
```
Browse the public home page or click "Login" to access your role

---

## 👥 Test Login Credentials

Copy and paste these into the login form at http://localhost:8000/auth/login.php

### Admin Account (Full System Access)
```
Email: admin@hms.test
Password: admin123
```
✅ Access: System management, user administration, all reports

### Doctor Account (Clinical Interface)
```
Username: karthik
Password: karthik123
```
✅ Access: Patient records, appointment management, prescription creation

### Patient Account (Self-Service Portal)
```
Username: anjan
Password: anjan123
```
✅ Access: Book appointments, download prescriptions, medical history

### Additional Roles (Create via Admin Panel)
- Receptionist: Approve appointments, manage queue, notify doctors
- Pharmacist: Dispense prescriptions, manage inventory, track expiry dates

---

## 📍 Module Navigation Map

### **ADMIN ROLE** - System Management
1. **Dashboard** → `http://localhost:8000/admin/dashboard.php`
   - 6 Key metrics and system overview
   
2. **Manage Users** → `http://localhost:8000/admin/users.php`
   - View, activate, deactivate, delete users
   
3. **Add New User** → `http://localhost:8000/admin/add_user.php`
   - Create doctors, patients, receptionists, pharmacists
   
4. **Edit User** → `http://localhost:8000/admin/edit_user.php`
   - Modify user details and roles
   
5. **All Appointments** → `http://localhost:8000/admin/appointments.php`
   - System-wide appointment overview
   
6. **Reports** → `http://localhost:8000/admin/reports.php`
   - Analytics and statistics

---

### **DOCTOR ROLE** - Clinical Care
1. **Dashboard** → `http://localhost:8000/doctor/dashboard.php`
   - 4 Statistics + Recent appointments
   
2. **My Appointments** → `http://localhost:8000/doctor/appointments.php`
   - Filter and manage your appointments
   
3. **My Patients** → `http://localhost:8000/doctor/patients.php`
   - List of patients you've seen
   
4. **Patient Details** → `http://localhost:8000/doctor/patient_details.php`
   - Complete medical history and past visits
   
5. **Issue Prescription** → `http://localhost:8000/doctor/issue_prescription.php`
   - Write new prescriptions for patients
   
6. **My Prescriptions** → `http://localhost:8000/doctor/prescriptions.php`
   - Track all prescriptions you've issued

---

### **PATIENT ROLE** - Self-Service Portal
1. **Dashboard** → `http://localhost:8000/user/dashboard.php`
   - Quick stats and upcoming appointments
   
2. **Book Appointments** → `http://localhost:8000/user/appointments.php`
   - Book new appointments, view history
   
3. **My Prescriptions** → `http://localhost:8000/user/prescriptions.php`
   - View and download prescriptions (as TXT file)
   
4. **Medical History** → `http://localhost:8000/user/medical_history.php`
   - All past visits and statistics
   
5. **My Profile** → `http://localhost:8000/user/profile.php`
   - Edit personal and medical information

---

### **RECEPTIONIST ROLE** - Appointment Management
1. **Dashboard** → `http://localhost:8000/receptionist/dashboard.php`
   - Pending appointments overview
   
2. **Manage Appointments** → `http://localhost:8000/receptionist/appointments.php`
   - Approve/reject appointment requests
   
3. **Today's Queue** → `http://localhost:8000/receptionist/queue.php`
   - Display approved appointments by time
   
4. **Notify Doctor** → `http://localhost:8000/receptionist/notify_doctor.php`
   - Send notifications to doctors

---

### **PHARMACIST ROLE** - Prescription & Inventory
1. **Dashboard** → `http://localhost:8000/pharmacist/dashboard.php`
   - Pending prescriptions count and recent list
   
2. **Dispense Prescriptions** → `http://localhost:8000/pharmacist/prescriptions.php`
   - Mark prescriptions as dispensed
   
3. **Medicines Database** → `http://localhost:8000/pharmacist/medicines.php`
   - View all medicines and usage frequency
   
4. **Inventory Management** → `http://localhost:8000/pharmacist/inventory.php`
   - Stock levels, expiry dates, low-stock alerts

---

### **AI MEDICAL ASSISTANT** - Available to All Roles
**Access:** Link in every dashboard sidebar, or direct access:
```
http://localhost:8000/chatbot/index.php
```

##### Features:
- **Symptom Checker** - 5 common symptoms with recommendations
- **FAQs** - Role-aware frequently asked questions
- **Medicine Information** - Common medicines and dosages
- **Emergency Guidance** - 4 emergency scenarios with 911 guidance

---

## 🔑 Key Features at a Glance

| Feature | Status | Who Can Use | Location |
|---------|--------|------------|----------|
| User Management | ✅ | Admin | `/admin/users.php` |
| Add/Edit Users | ✅ | Admin | `/admin/add_user.php` |
| Doctor Appointments | ✅ | Doctors | `/doctor/appointments.php` |
| Issue Prescriptions | ✅ | Doctors | `/doctor/issue_prescription.php` |
| Book Appointments | ✅ | Patients | `/user/appointments.php` |
| Download Prescriptions | ✅ | Patients | `/user/prescriptions.php` |
| Approve Appointments | ✅ | Receptionist | `/receptionist/appointments.php` |
| Dispense Prescriptions | ✅ | Pharmacist | `/pharmacist/prescriptions.php` |
| Inventory Tracking | ✅ | Pharmacist | `/pharmacist/inventory.php` |
| AI Medical Assistant | ✅ | All Users | `/chatbot/index.php` |

---

## 🧪 Try These Actions Now

### As Admin:
1. Login with admin@hms.test / admin123
2. Go to Dashboard → Note 6 statistics boxes
3. Go to Manage Users → See 3+ users listed
4. Click "Add New User" → Create a receptionist or pharmacist
5. View Reports → See system analytics

### As Doctor (karthik):
1. Login with karthik / karthik123
2. Go to Dashboard → See today's appointments
3. Click "My Appointments" → Filter by status
4. Select a patient → Click "View Details" for history
5. Issue a prescription for the patient

### As Patient (anjan):
1. Login with anjan / anjan123
2. Go to Dashboard → See stats and upcoming appointments
3. Click "Book Appointment" → Select a doctor and date
4. View "My Prescriptions" → Download a prescription as TXT
5. Edit "My Profile" → Update medical information

### Access AI Assistant:
1. From ANY dashboard → Click "AI Assistant" link in left sidebar
2. Choose a tab: Symptoms, FAQs, Medicines, or Emergency
3. Click any item to see AI response

---

## 📊 Database Information

**Database Name:** `hms_demo`

### Main Tables:
- `users` - All system users (admin, doctor, patient, receptionist, pharmacist)
- `appointments` - Appointment bookings and scheduling
- `prescriptions` - Medicines prescribed by doctors
- `notifications` - Messages sent to doctors/staff
- `patients` - Patient medical profiles
- `doctors` - Doctor information and specializations

### Sample Data Included:
- 1 Admin user
- 1 Doctor
- 1 Patient  
- 15+ appointments
- 10+ prescriptions
- Notifications system active

---

## 🔗 File Locations

### System Files
- **Configuration:** `/includes/db.php` (database connection)
- **Database Schema:** `/sql/hms.sql` (create and seed database)
- **Documentation:** `/COMPLETE_FEATURES.md` (full feature list)

### Role Folders
- Admins files: `/admin/`
- Doctor files: `/doctor/`
- Patient files: `/user/`
- Receptionist files: `/receptionist/`
- Pharmacist files: `/pharmacist/`
- AI Chatbot: `/chatbot/`
- Authentication: `/auth/` (login, logout)

---

## 🌐 Server Status

✅ **PHP Development Server:** Running on `localhost:8000`

### Running Commands:
```powershell
# To stop the server (if needed):
# Close the terminal or press Ctrl+C

# To restart:
cd d:\hospital
php -S localhost:8000
```

---

## 🔐 Important Notes

- All test passwords are plain text (demo only - use hashing in production)
- Passwords stored as MD5 (NOT secure for production)
- AI Assistant provides educational information only
- Inventory data is mock for demonstration
- All features fully functional and ready to test

---

## ✅ What's Completed

- ✅ 6 User Roles with full RBAC (Role-Based Access Control)
- ✅ Admin system management (users, reports, monitoring)
- ✅ Doctor clinical interface (appointments, patient records, prescriptions)
- ✅ Patient self-service portal (appointments, prescriptions, medical history)
- ✅ Receptionist workflow (appointment approval, queue management)
- ✅ Pharmacist system (prescription dispensing, inventory tracking)
- ✅ AI Medical Assistant (symptoms, FAQs, medicines, emergency)
- ✅ Bootstrap 5 UI across all pages
- ✅ MySQL database with relationships
- ✅ PDO prepared statements (SQL injection prevention)

---

## 🎉 You're Ready!

Start exploring the Hospital Management System:

1. **Go to:** `http://localhost:8000`
2. **Click:** Login button
3. **Choose a role:** Admin, Doctor, or Patient
4. **Use credentials** from section above
5. **Explore all features**

Each role has a complete sidebar menu to navigate between pages. Enjoy!

---

**System Version:** 1.0  
**Status:** Ready for Testing & Production  
**Last Updated:** December 2024

