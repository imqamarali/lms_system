# 📅 Timetable Management System - Setup Guide

## ⚠️ Important: Database Setup Required

Before using the Timetable Management feature, you MUST run the database migrations in the correct order.

---

## 🔧 Setup Instructions

### Step 1: Run Timetable System Schema

This creates the `time_periods` table and related tables:

```bash
mysql -u your_username -p your_database_name < DB/timetable_system.sql
```

**Or** manually execute the SQL in phpMyAdmin/MySQL Workbench:
1. Open `DB/timetable_system.sql`
2. Copy all the SQL
3. Paste and execute in your database

**What this does:**
- ✅ Creates `time_periods` table (stores Period 1, Period 2, Break times, etc.)
- ✅ Creates enhanced `timetables` table structure
- ✅ Creates `timetable_templates` table (for saving reusable schedules)
- ✅ Creates `teacher_availability` table (optional)
- ✅ Inserts default time periods (8:00 AM - 3:00 PM schedule)

---

### Step 2: Update Existing Timetables Table

If you already have a `timetables` table, run this migration to add missing columns:

```bash
mysql -u your_username -p your_database_name < migrations/update_timetables_structure.sql
```

**What this does:**
- ✅ Adds `time_period_id` column
- ✅ Adds `day_of_week` column  
- ✅ Adds `room_number` column
- ✅ Adds `notes` column
- ✅ Adds proper indexes for performance

---

## 📋 Verification Steps

After running the migrations, verify everything is set up correctly:

### 1. Check Tables Exist

```sql
SHOW TABLES LIKE '%timetable%';
SHOW TABLES LIKE '%time_period%';
```

You should see:
- ✅ `timetables`
- ✅ `time_periods`
- ✅ `timetable_templates`
- ✅ `teacher_availability`

### 2. Check Table Structure

```sql
DESCRIBE timetables;
```

Required columns:
- ✅ `id`
- ✅ `class_id`
- ✅ `section_id`
- ✅ `subject_id`
- ✅ `teacher_id`
- ✅ `time_period_id` ⬅️ **MUST HAVE**
- ✅ `day_of_week` ⬅️ **MUST HAVE**
- ✅ `room_number`
- ✅ `notes`
- ✅ `school_id`
- ✅ `session_id`

### 3. Check Time Periods

```sql
SELECT * FROM time_periods;
```

You should see default periods:
- Period 1 (08:00 - 08:45)
- Period 2 (08:45 - 09:30)
- Period 3 (09:30 - 10:15)
- Break (10:15 - 10:30)
- ... and more

---

## 🎯 Using the Timetable System

### Access the Timetable Page

1. Go to **Academic Dashboard**
2. Click **"Class Timetable"** in Quick Actions
3. Or navigate to: `index.php?r=academic/timetable`

### Setup Time Periods First

**Before creating timetables, set up your school's time periods:**

1. Click **"Manage Periods"** button
2. Review the default periods
3. Edit, add, or delete periods as needed
4. Set which periods are "Breaks" vs "Class Periods"

**Example Time Structure:**
```
Period 1:    08:00 AM - 08:45 AM  (Class)
Period 2:    08:45 AM - 09:30 AM  (Class)
Period 3:    09:30 AM - 10:15 AM  (Class)
Break:       10:15 AM - 10:30 AM  (Break) ☕
Period 4:    10:30 AM - 11:15 AM  (Class)
Lunch:       12:00 PM - 12:45 PM  (Break) 🍽️
Period 5:    12:45 PM - 01:30 PM  (Class)
```

### Create a Timetable

**Step-by-Step:**

1. **Select Class**: Choose from dropdown (e.g., "Class 10")
2. **Select Section**: Choose specific section or "All Sections"
3. **Click "Load Timetable"**: Displays the weekly grid
4. **Click Any Empty Cell**: Add a new timetable entry
5. **Fill in Details**:
   - Subject (e.g., Mathematics)
   - Teacher (system checks for conflicts)
   - Room Number (optional)
   - Notes (optional)
6. **Save**: Entry appears in the grid

### Edit/Delete Entries

- **Click on any filled cell** to edit or delete
- **Color-coded by day** for easy visualization
- **Teacher conflict detection** prevents double-booking

### Copy Timetable

**Save time by copying schedules:**

1. Load a completed timetable
2. Click **"Copy Timetable"** button
3. Select target class/section
4. Choose to overwrite or merge
5. All entries are copied automatically!

---

## 🎨 Features

### ✅ Visual Schedule Grid
- **Weekly view** with Monday - Friday
- **Color-coded** by days and subjects
- **Interactive cells** - click to add/edit
- **Break periods** shown in orange

### ✅ Smart Teacher Management
- **Conflict detection** - prevents teacher double-booking
- **Available teacher filtering** - only shows free teachers
- **Teacher workload tracking** - see who teaches when

### ✅ Class & Section Support
- Create timetables for specific sections
- Or create general timetables for whole class
- Filter view by section

### ✅ Print & Export
- **Print button** generates printable schedules
- **Clean layout** for distribution
- **Professional formatting**

### ✅ Copy & Template Support
- Copy entire timetables between classes
- Reuse schedules year-to-year
- Bulk operations for efficiency

---

## 🔍 Troubleshooting

### Issue: "Failed to load timetable"

**Solution:** Make sure you ran both SQL files:
1. `DB/timetable_system.sql`
2. `migrations/update_timetables_structure.sql`

### Issue: "No Time Periods Defined"

**Solution:** 
1. Click "Manage Periods" button
2. Add your school's time schedule
3. Or run `DB/timetable_system.sql` again for default periods

### Issue: "Column not found: time_period_id"

**Solution:** Run the migration:
```bash
mysql -u root -p your_db < migrations/update_timetables_structure.sql
```

### Issue: Empty timetable grid

**Solution:** This is normal for new setups! 
- The grid will be empty until you add entries
- Click any cell to start adding classes

---

## 🗄️ Database Schema Reference

### `time_periods` Table
Stores the daily schedule structure (Period 1, Break, Lunch, etc.)

### `timetables` Table
Stores individual timetable entries (Subject X at Period Y on Day Z)

### `timetable_templates` Table
Saves complete timetables for reuse (future feature)

### `teacher_availability` Table
Tracks when teachers are available (future feature)

---

## 📞 Support

If you encounter any issues:
1. Check the error logs: `runtime/logs/app.log`
2. Verify database tables exist
3. Ensure proper permissions in Academic module
4. Make sure you have Classes, Subjects, and Teachers set up first

---

## ✨ Quick Start Checklist

- [ ] Run `DB/timetable_system.sql`
- [ ] Run `migrations/update_timetables_structure.sql`
- [ ] Verify tables exist in database
- [ ] Set up Classes (if not done)
- [ ] Set up Subjects (if not done)
- [ ] Add Teachers (if not done)
- [ ] Configure Time Periods in the UI
- [ ] Create your first timetable!

---

**🎓 Happy Scheduling!**

