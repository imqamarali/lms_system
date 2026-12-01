# Academic Module Setup - Complete Guide

## Overview
This guide helps you set up the Academic Module (module_id=7) following the same pattern as the CRM System (module_id=123), including module_features, permissions, and database tables.

---

## 📋 Prerequisites
- MySQL database access
- Active XAMPP installation
- Database: `online_quran_academy`
- Admin access to the system

---

## 🚀 Installation Steps

### Step 1: Setup Module Features
Run this SQL file to create all module features for the Academic module:

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/admin/DB
mysql -u root online_quran_academy < academic_module_features.sql
```

**What this does:**
- Inserts 10 module features for Academic module (IDs: 1181-1190)
- Creates permissions for all roles
- Admin role gets full access (add, view, edit, delete)
- Other roles get no access initially (can be configured via admin panel)

### Step 2: Setup Database Tables
Run this SQL file to create/update all required tables:

```bash
mysql -u root online_quran_academy < academic_tables_setup.sql
```

**What this does:**
- Updates `classes` table (adds class_code, created_at, updated_at)
- Updates `sections` table (adds class_id, timestamps)
- Updates `subjects` table (adds timestamps)
- Creates `timetables` table (if not exists)
- Creates `student_promotions` table (if not exists)
- Creates `activity_logs` table (if not exists)
- Adds necessary indexes for performance

---

## 📊 Module Features Created

| ID | Feature Name | Description | Link | Order |
|----|--------------|-------------|------|-------|
| 1181 | Academic Dashboard | View academic overview and statistics | academic/dashboard | 1 |
| 1182 | Subjects | Manage subjects and curriculum | academic/subjects | 2 |
| 1183 | Classes | Manage classes and grades | academic/classes | 3 |
| 1184 | Sections | Manage class sections | academic/sections | 4 |
| 1185 | Timetable | Manage class timetables | academic/timetable | 5 |
| 1186 | Assign Class Teacher | Assign teachers to classes | academic/assignclassteacher | 6 |
| 1187 | Teacher Timetable | View and manage teacher schedules | academic/teachertimetable | 7 |
| 1188 | Subject Groups | Manage subject groupings | academic/subjectgroup | 8 |
| 1189 | Promote Students | Promote students to next class | academic/promotestudents | 9 |
| 1190 | Academic Reports | View academic performance reports | academic/reports | 10 |

---

## 🗄️ Database Tables

### 1. classes
```sql
- id (Primary Key)
- class_name
- class_code (NEW)
- total_seats
- assets
- description
- school_id
- created_at (NEW)
- updated_at (NEW)
```

### 2. sections
```sql
- id (Primary Key)
- section_name
- class_id (NEW - Foreign Key to classes)
- description
- school_id
- created_at (NEW)
- updated_at (NEW)
```

### 3. subjects
```sql
- id (Primary Key)
- subject_name
- subject_code
- description
- session_id (Now nullable)
- school_id
- created_at (NEW)
- updated_at (NEW)
```

### 4. timetables (NEW)
```sql
- id (Primary Key)
- class_id (Foreign Key)
- section_id (Foreign Key)
- subject_id (Foreign Key)
- teacher_id (Foreign Key)
- day_of_week (ENUM)
- start_time
- end_time
- room_number
- session_id
- school_id
- created_at
- updated_at
```

### 5. student_promotions (NEW)
```sql
- id (Primary Key)
- student_id
- from_class_id
- from_section_id
- to_class_id
- to_section_id
- from_session_id
- to_session_id
- promotion_status (ENUM: promoted, demoted, retained)
- remarks
- promoted_by
- promoted_at
- school_id
```

### 6. activity_logs (NEW)
```sql
- id (Primary Key)
- user_id
- module
- action_type
- description
- ref_id
- additional_data (JSON)
- ip_address
- user_agent
- created_at
- school_id
```

### 7. class_teachers (UPDATED)
- teacher_ids column updated to support TEXT/JSON

### 8. subject_groups (UPDATED)
- Added indexes for better performance

---

## 🎯 Feature ID Constants in AcademicController.php

The controller uses these constants (already updated):

```php
const FEATURE_DASHBOARD = 1181;           // Academic Dashboard
const FEATURE_TIMETABLE = 1185;           // Class Timetable
const FEATURE_SUBJECTS = 1182;            // Subjects Management
const FEATURE_CLASSES = 1183;             // Classes Management
const FEATURE_SECTIONS = 1184;            // Sections Management
const FEATURE_PROMOTE_STUDENTS = 1189;    // Promote Students
const FEATURE_CLASS_TEACHERS = 1186;      // Assign Class Teacher
const FEATURE_TEACHERS_TIMETABLE = 1187;  // Teachers Timetable
const FEATURE_SUBJECT_GROUP = 1188;       // Subject Groups
const MODULE_ACADEMIC = 7;                // Academic Module ID
```

---

## 🔐 Permissions Setup

### Default Permissions Created:
- **Admin Role (id=1)**: Full access to all features
- **Other Roles**: No access initially

### To Configure Permissions:
1. Login as Admin
2. Go to: `System Settings` → `Modules` → `Permissions`
3. Select the role you want to configure
4. Find "Academics" module
5. Enable desired permissions for each feature

---

## ✅ Verification

### Check Module Features:
```sql
SELECT 
    mf.id, 
    mf.name, 
    mf.description, 
    mf.link,
    mf.order_by,
    mf.is_active
FROM modules_features mf
WHERE mf.module_id = 7
ORDER BY mf.order_by;
```

### Check Permissions:
```sql
SELECT 
    r.name as role_name,
    mf.name as feature_name,
    p.can_add,
    p.can_view,
    p.can_edit,
    p.can_delete
FROM permissions p
JOIN roles r ON r.id = p.role_id
JOIN modules_features mf ON mf.id = p.feature_id
WHERE p.module_id = 7
ORDER BY r.id, mf.order_by;
```

### Check Tables:
```sql
SHOW TABLES LIKE 'classes';
SHOW TABLES LIKE 'sections';
SHOW TABLES LIKE 'subjects';
SHOW TABLES LIKE 'timetables';
SHOW TABLES LIKE 'student_promotions';
SHOW TABLES LIKE 'activity_logs';
```

---

## 🎨 Dashboard Features

The Academic Dashboard includes:
- **Quick Action Buttons**: Color-coded access to all features
- **Statistics Cards**: Total classes, sections, subjects, teachers, students
- **Recent Activities**: Latest academic module actions
- **Class Distribution**: Student count per class
- **Teacher Workload**: Teaching periods and classes per teacher

### Dashboard Access:
```
URL: index.php?r=academic/dashboard
```

---

## 🔧 Troubleshooting

### Issue: "No permission to access Academic Dashboard"
**Solution**: 
1. Check if module_id=7 is active in `modules` table
2. Verify user has permissions in `permissions` table
3. Run: `SELECT * FROM modules WHERE id=7;`

### Issue: "Table doesn't exist"
**Solution**: Run `academic_tables_setup.sql` again

### Issue: "No features showing in Quick Actions"
**Solution**: 
1. Check `modules_features` table: `SELECT * FROM modules_features WHERE module_id=7`
2. Check user permissions
3. Clear cache and refresh

### Issue: Activity logs not showing
**Solution**: The system checks for both `activity_logs` and `activitylogs` tables automatically

---

## 📝 Code Changes Made

### Files Modified:
1. **controllers/AcademicController.php**
   - Updated feature ID constants (1181-1190)
   - Added dashboard action
   - Added subjects, classes, sections management
   - Implemented permission checking

2. **views/academic/dashboard.php**
   - Added Quick Actions section
   - Color-coded feature buttons
   - Statistics cards display
   - Matches CRM dashboard style

3. **components/Permissions.php**
   - Added all academic/* actions to checkMethod()

### Files Created:
1. **DB/academic_module_features.sql** - Module features and permissions
2. **DB/academic_tables_setup.sql** - Database tables setup
3. **DB/ACADEMIC_MODULE_SETUP_README.md** - This file

---

## 🎯 Pattern Followed

This implementation follows the **exact same pattern** as CRM System (module_id=123):

✅ Module features in `modules_features` table
✅ Feature ID constants in controller
✅ Permissions for all roles
✅ Dashboard with Quick Actions
✅ Color-coded feature buttons
✅ Statistics and analytics
✅ Activity logging
✅ Complete CRUD operations

---

## 🆘 Support

If you encounter any issues:
1. Check the verification queries above
2. Review error logs: `runtime/logs/app.log`
3. Verify database connection
4. Ensure all SQL files ran successfully
5. Check PHP error logs in XAMPP

---

## 📚 Next Steps

After setup:
1. ✅ Run both SQL files in order
2. ✅ Login as Admin
3. ✅ Configure permissions for other roles
4. ✅ Test dashboard access
5. ✅ Test creating subjects, classes, sections
6. ✅ Setup timetables
7. ✅ Configure class teachers

---

**Setup Complete!** 🎉

The Academic Module is now ready to use with the same functionality and structure as the CRM System.

