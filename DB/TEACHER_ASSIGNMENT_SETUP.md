# Teacher Assignment to Subjects - Setup Guide

## Overview
This feature allows administrators to assign multiple teachers to subjects. Teachers are displayed in a beautiful grid view with visual selection highlighting.

## Installation Steps

### 1. Create Database Table
Run the SQL file to create the `subject_teachers` table:

```bash
# Execute in phpMyAdmin or MySQL client:
DB/subject_teachers_table.sql
```

### 2. Files Updated

#### Controller: `controllers/AcademicController.php`
- ✅ Added `getAvailableTeachersForSubjects()` - Fetches all teachers
- ✅ Added `getSubjectTeachers()` - Gets teachers assigned to a subject
- ✅ Added `assignTeachersToSubject()` - Saves teacher assignments
- ✅ Updated `getSubjectsWithDetails()` - Includes assigned teachers
- ✅ Updated `actionSubjects()` - Handles AJAX requests for teacher data

#### View: `views/academic/subjects.php`
- ✅ Added "Assign Teachers" button (orange with user-plus icon)
- ✅ Added grid view display for teachers with avatars
- ✅ Added visual selection highlighting with checkmark
- ✅ Added teacher count display
- ✅ Shows assigned teachers as badges on subject cards

## Features

### 1. Grid View Display
- Teachers displayed in a responsive grid layout
- Each card shows:
  - Avatar with initials
  - Teacher name
  - Email address (on hover)

### 2. Visual Selection
- Click cards to select/deselect
- Selected cards have:
  - Blue gradient background
  - Checkmark icon in top-right
  - Blue border and shadow
  - Smooth animations

### 3. Real-time Count
- Shows number of selected teachers
- Updates as you select/deselect

### 4. Subject Display
- Assigned teachers shown as badges below subject description
- Blue badges with teacher names
- Clean, organized layout

## Usage

### Assign Teachers to Subject
1. Go to Academic → Subjects
2. Click the orange "Assign Teachers" button on any subject
3. Click teacher cards to select/deselect
4. Click "Save Assignment" to save

### View Assigned Teachers
- Assigned teachers appear as blue badges on the subject card
- Shows on the subjects list page

## Database Schema

```sql
subject_teachers
├── id (PK)
├── subject_id (FK → subjects)
├── teacher_id (FK → system_users)
├── school_id (FK → schools)
├── assigned_at (timestamp)
└── created_at, updated_at
```

## UI Preview

### Grid View Modal
```
┌─────────────────────────────────────────┐
│   📚 Assign Teachers                     │
├─────────────────────────────────────────┤
│  Subject: Mathematics (MATH101)          │
│  ℹ Click on teacher cards to select     │
│                                          │
│  ┌────┐  ┌────┐  ┌────┐  ┌────┐       │
│  │ JD │  │ SA ✓│  │ MK │  │ RK │       │
│  │John│  │Sara│  │Mike│  │Rita│       │
│  └────┘  └────┘  └────┘  └────┘       │
│                                          │
│  👥 2 teacher(s) selected                │
│                                          │
│  [💾 Save Assignment]  [❌ Cancel]       │
└─────────────────────────────────────────┘
```

### Subject Card with Assigned Teachers
```
┌────────────────────────────────────┐
│ Mathematics              [🎓][✏️][🗑️]│
│ MATH101                             │
│                                     │
│ Assigned Teachers:                  │
│ [👤 John Doe] [👤 Sara Ahmed]      │
│                                     │
│ 📅 15 Timetable  👥 2 Teachers     │
└────────────────────────────────────┘
```

## API Endpoints

### Get Teachers List
```
GET index.php?r=academic/subjects&action=get_teachers&json=1
Response: { success: true, data: [...teachers] }
```

### Get Subject's Teachers
```
GET index.php?r=academic/subjects&action=get_subject_teachers&subject_id=1&json=1
Response: { success: true, data: [...assigned_teachers] }
```

### Assign Teachers
```
POST index.php?r=academic/subjects
Data: { 
  action: 'assign_teachers',
  subject_id: 1,
  teacher_ids: [1, 2, 3]
}
Response: { success: true, message: 'Teachers assigned successfully' }
```

## CSS Classes

- `.teacher-grid` - Grid container
- `.teacher-card` - Individual teacher card
- `.teacher-card.selected` - Selected state
- `.teacher-avatar` - Avatar circle
- `.teacher-name` - Name display
- `.teacher-email` - Email display
- `.teachers-count` - Selection counter

## Benefits

1. ✅ **Visual Clarity** - Easy to see which teachers are assigned
2. ✅ **User-Friendly** - Click to select, no checkboxes needed
3. ✅ **Responsive** - Works on all screen sizes
4. ✅ **Professional** - Modern, clean design
5. ✅ **Fast** - Real-time updates without page reload
6. ✅ **Flexible** - Assign multiple teachers to one subject

## Troubleshooting

### Teachers not showing?
- Check if teachers exist in system_users with role_id = 3
- Verify school_id matches

### Can't save assignments?
- Check permissions: can_edit = 1 required
- Check database table exists
- Check browser console for errors

### Assigned teachers not displaying?
- Clear browser cache
- Check if subject_teachers table has data
- Verify JOIN queries in getSubjectsWithDetails()

## Future Enhancements

- 🔄 Filter teachers by department
- 🔍 Search teachers by name
- 📊 Show teacher workload
- 📧 Email notification on assignment
- 📝 Add assignment notes/roles

---

**Version:** 1.0  
**Date:** November 2025  
**Status:** ✅ Production Ready

