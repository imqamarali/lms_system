# 📍 Timetable Context Display Feature

## Overview
When navigating to Class Details from a timetable entry, the page now displays **exactly which period, subject, teacher, and time** the user clicked on.

---

## 🎯 Visual Display

### Context Alert Bar (Top of Page)
```
┌────────────────────────────────────────────────────────────────┐
│ ℹ️ Viewing from Timetable:                                [X] │
│                                                                 │
│ [📘 Mathematics] [👨‍🏫 Mr. Smith] [🕐 Period 3 (10:30-11:15)]  │
│ [📅 Monday]                                                    │
└────────────────────────────────────────────────────────────────┘
```

### Design Features:
- **Green alert box** with left border accent
- **4 colored badges** showing context:
  1. **Blue** - Subject name
  2. **Green** - Teacher name  
  3. **Orange** - Period name and time
  4. **Red** - Day of week
- **Dismissible** - Click X to hide
- **Responsive** - Wraps on smaller screens

---

## 📊 Data Flow

### 1. User Clicks Timetable Entry
**From Today's Timetable:**
```javascript
onclick="viewClassDetails(
    classId,           // 10
    sectionId,         // 5
    entryId,          // 123
    subjectName,      // 'Mathematics'
    teacherName,      // 'Mr. Smith'
    periodName,       // 'Period 3'
    startTime,        // '10:30:00'
    endTime,          // '11:15:00'
    dayOfWeek         // 1 (Monday)
)"
```

**From Teacher's Timetable:**
```javascript
// Same parameters as above
```

### 2. POST Request Sent
```
POST: index.php?r=academic/class-details
Data: {
    class_id: 10,
    section_id: 5,
    entry_id: 123,
    context_subject: 'Mathematics',
    context_teacher: 'Mr. Smith',
    context_period: 'Period 3',
    context_start_time: '10:30:00',
    context_end_time: '11:15:00',
    context_day: 1
}
```

### 3. Controller Captures Context
```php
$timetableContext = [
    'entry_id' => POST['entry_id'],
    'subject' => POST['context_subject'],
    'teacher' => POST['context_teacher'],
    'period' => POST['context_period'],
    'start_time' => POST['context_start_time'],
    'end_time' => POST['context_end_time'],
    'day' => POST['context_day']
];
```

### 4. View Displays Context
```php
<?php if (!empty($timetableContext['subject'])): ?>
    <!-- Show context alert -->
<?php endif; ?>
```

---

## 🎨 Badge Colors

| Badge | Color | Purpose |
|-------|-------|---------|
| Subject | Blue (#478FCA) | Primary focus - what subject |
| Teacher | Green (#87B87F) | Who is teaching |
| Period/Time | Orange (#f39c12) | When it happens |
| Day | Red (#e74c3c) | Which day |

---

## 📝 Enhanced Activity Logging

### Without Context:
```
Viewed class details for "Class 10" - Section A
```

### With Context:
```
Viewed class details for "Class 10" - Section A | From timetable: Mathematics (Period 3 - 10:30-11:15)
```

### Log Data Includes:
```json
{
    "class_id": 10,
    "section_id": 5,
    "student_count": 45,
    "timetable_count": 40,
    "timetable_context": {
        "entry_id": 123,
        "subject": "Mathematics",
        "teacher": "Mr. Smith",
        "period": "Period 3",
        "time": "10:30-11:15",
        "day": 1
    }
}
```

---

## 🔄 User Experience

### Before:
```
User clicks timetable entry → Class details page opens
❌ No indication of which period they clicked
❌ User might forget the context
❌ Logs don't show timetable context
```

### After:
```
User clicks timetable entry → Class details page opens
✅ Alert shows: "Mathematics | Mr. Smith | Period 3 (10:30-11:15) | Monday"
✅ User knows exactly which period they're viewing
✅ Can dismiss alert if not needed
✅ Logs include full timetable context
```

---

## 💡 Use Cases

### 1. **Quick Reference**
Teacher clicks on Period 3 Mathematics → Sees class details with clear context that they're looking at the Math period

### 2. **Upload Relevant Materials**
Teacher viewing Period 3 Math → Can upload notes specific to that period → Context reminds them which subject/period

### 3. **Audit Trail**
Admin reviews logs → Sees exactly which timetable entries were viewed → Better understanding of user navigation

### 4. **Context Awareness**
Student/Parent views timetable → Clicks on period → Knows they're looking at that specific class/period context

---

## 🎯 Context Display Rules

### Context is Shown When:
✅ User navigates from Today's Timetable  
✅ User navigates from Teacher's Timetable  
✅ All context parameters are provided  

### Context is Hidden When:
❌ User navigates directly (no timetable context)  
❌ Context subject is empty  
❌ User dismisses the alert  

---

## 📱 Responsive Behavior

### Desktop (>768px):
```
[ℹ️ Viewing from Timetable:] [Subject] [Teacher] [Period] [Day]
```

### Tablet/Mobile (<768px):
```
[ℹ️ Viewing from Timetable:]
[Subject] [Teacher]
[Period] [Day]
```
Badges wrap to multiple lines for better readability

---

## 🔧 Technical Implementation

### Files Modified:

1. **`views/academic/todays-timetable.php`**
   - Updated onclick handler to pass 9 parameters
   - Updated viewClassDetails() to submit context via POST

2. **`views/academic/teacherstimetable.php`**
   - Updated onclick handler to pass 9 parameters
   - Updated viewClassDetails() to submit context via POST

3. **`controllers/AcademicController.php`**
   - Captures timetable context from POST
   - Passes context to view
   - Enhanced logging with context details

4. **`views/academic/class-details.php`**
   - Displays context alert at top of page
   - Shows 4 colored badges with context info
   - Dismissible alert box

---

## ✨ Additional Benefits

### Better Navigation Understanding
Users always know:
- **Where they came from** (which timetable)
- **What they clicked** (which subject/period)
- **When it happens** (day and time)
- **Who teaches it** (teacher name)

### Improved Workflow
- Upload notes for specific periods
- Add videos relevant to specific subjects
- Maintain context throughout the session
- Better user orientation

### Enhanced Reporting
- Activity logs show timetable context
- Better analytics on which periods are viewed most
- Track user navigation patterns
- Audit trail includes full context

---

## 🎨 Visual Example

### Full Context Display:
```
┌─────────────────────────────────────────────────────────────────┐
│ ℹ️ Viewing from Timetable:                                  [X] │
│                                                                  │
│ [📘 Mathematics] [👨‍🏫 Mr. John Smith]                           │
│ [🕐 Period 3 (10:30-11:15)] [📅 Monday]                         │
└──────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ 🏢 Class 10 [Section A]                     [Current Session]  │
│                                                                  │
│ [👥 45] [👨‍🏫 8] [📅 40]                                          │
│                                                                  │
│ 📚 Subjects: [Math (8)] [Physics (6)] [Chemistry (5)] ...      │
└──────────────────────────────────────────────────────────────────┘
```

---

## 🚀 Summary

**What it does:**
- Shows timetable entry context when navigating from timetable
- Displays subject, teacher, period time, and day
- Enhances user awareness and workflow
- Improves activity logging

**Why it's useful:**
- ✅ Users maintain context awareness
- ✅ Better orientation on the page
- ✅ Easier to upload relevant materials
- ✅ Improved audit trail
- ✅ Professional user experience

**When it appears:**
- Only when navigating from timetable views
- Automatically hidden when not applicable
- User can dismiss if not needed

---

**Status**: ✅ Fully Implemented  
**Last Updated**: November 5, 2025

