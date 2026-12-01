# Student Modules Setup Instructions

## Overview

This directory contains SQL scripts to set up and activate student modules for the navbar display.

## Files

- `modules.sql` - Main modules table structure and data
- `modules_features.sql` - Module features/sub-modules table
- `update_student_modules.sql` - Script to activate student modules

## Setup Steps

### 1. Run the Update Script

Execute the `update_student_modules.sql` script in your database to activate student modules:

```sql
-- Run this in phpMyAdmin or MySQL command line
SOURCE /path/to/update_student_modules.sql;
```

Or manually execute:

```sql
UPDATE `modules` SET `active` = 1 WHERE `type` = 2 AND `id` IN (97, 98, 99, 100, 101, 102, 103, 104, 106, 110, 111, 112, 113, 114);
```

### 2. Verify Student Modules

Check that student modules are active:

```sql
SELECT id, name, icon, link, active, order_by
FROM modules
WHERE type = 2
ORDER BY order_by ASC;
```

### 3. Student Modules Included

The following modules will be displayed in the navbar for students:

- Dashboard (order: 1)
- My Profile (order: 2)
- Notice Board (order: 3)
- Class Timetable (order: 4)
- My Attendance (order: 5)
- Exams (order: 6)
- Online Exam (order: 7)
- Fees (order: 8)
- Online Course (order: 9)
- Zoom Classes (order: 10)
- Gmeet Classes (order: 11)
- Syllabus (order: 12)
- Teachers Reviews (order: 13)
- Library Visit (order: 14)

## Notes

- Student modules have `type = 2` (Navbar type)
- Only modules with `active = 1` will be displayed
- Modules are ordered by `order_by` field
- The navbar will automatically show these modules when a student (role_id = 4) logs in

## Troubleshooting

If modules don't appear:

1. Check user role_id is 4 (Student)
2. Verify modules have `active = 1` and `type = 2`
3. Check school_id matches in modules table
4. Clear browser cache and refresh
