# 🎯 TIMETABLE SYSTEM - START HERE

## ⚡ QUICK START (3 Steps)

### STEP 1: Run SQL File (ONE TIME ONLY)

**In phpMyAdmin:**

1. Open **phpMyAdmin** (`http://localhost/phpmyadmin`)
2. Select your **school database** (left sidebar)
3. Click **SQL** tab (top menu)
4. Open file: `/DB/RUN_THIS_FIRST_timetable.sql`
5. **Copy ALL contents** of the file
6. **Paste** into the SQL window
7. Click **Go** button at bottom
8. ✅ Look for "Tables created/updated successfully!" message

---

### STEP 2: Access Timetable Page

Navigate to: **Academic Dashboard** → Click **"Class Timetable"** button

Or direct URL: `http://localhost/admin/web/index.php?r=academic/timetable`

---

### STEP 3: Set Up Time Periods

1. Click **"Manage Periods"** button (green button)
2. Click **"Quick Setup (Default Periods)"** button
3. Review the 11 default periods shown in preview
4. Click **"Create These Periods"** button
5. Wait for "Success!" message
6. ✅ You should see 11 periods in the table

**Default Periods Created:**

- Assembly (7:45 AM - 8:00 AM)
- Period 1-8 (class periods)
- Short Break (10:15 AM - 10:30 AM)
- Lunch Break (12:00 PM - 12:45 PM)

---

## 🧪 TEST THE DROPDOWNS

### Test 1: Class Selector

**Press F12** to open console, then:

1. Click **Class dropdown**
2. Select **"Class 10"** (or any class)
3. **Watch the console** - you should see:

```
✅ Class SELECTED (select2:select): 1
🔄 Loading sections for class ID: 1
📦 Sections API response: {success: true, data: [...]}
✅ Found 1 section(s) for class 1
  - Section: Beginners (ID: 1)
✅ Section dropdown populated with 1 section(s)
```

4. **Watch the Section dropdown** - it should:
   - Show "⏳ Loading..." (briefly)
   - Then show "All Sections" + "Beginners"
   - Be clickable and enabled

✅ **SUCCESS**: Sections auto-populated!

### Test 2: Section Selector

1. After class is selected, click **Section dropdown**
2. Select **"Beginners"** (or any section)
3. Console shows:

```
📝 Section changed to: 1
```

✅ **SUCCESS**: Section selection working!

### Test 3: Using Test Button

1. Click **"Test"** button (bug icon) in control panel
2. Check console output:

```
=== TESTING DROPDOWNS ===
Class selector exists: true
Section selector exists: true
Select2 initialized on class: true
Select2 initialized on section: true
Current class ID: 1
Current section ID: 1
```

✅ **SUCCESS**: All components initialized!

---

## 📅 CREATE YOUR FIRST TIMETABLE

### Complete Example:

1. **Select Class**: "Class 10" → Sections auto-load ✅
2. **Select Section**: "Beginners" (or "All Sections")
3. Click **"Load Timetable"** → Grid appears
4. **Click Monday, Period 1** (top-left cell)
5. Fill form:
   - Subject: "Mathematics"
   - Teacher: "Mr. Smith"
   - Room: "101"
6. Click **"Add"** → Entry appears!
7. **Click the entry** to edit or delete

---

## 🎨 VISUAL GUIDE

```
┌─────────────────────────────────────────────────────────┐
│  Class: [Class 10 ▼]  Section: [Beginners ▼]          │
│         └─Select     └─Auto-loads! ✅                   │
│                                                          │
│  [Load] [Manage Periods] [Copy] [Print] [Test]         │
└─────────────────────────────────────────────────────────┘
                    ↓
┌──────────┬─────────┬─────────┬─────────┬─────────┬─────────┐
│Time/Day  │ Monday  │ Tuesday │Wednesday│Thursday │ Friday  │
├──────────┼─────────┼─────────┼─────────┼─────────┼─────────┤
│Period 1  │  Math   │ [Click] │ [Click] │ [Click] │ [Click] │
│8:00-8:45 │Mr. Smith│ to add  │ to add  │ to add  │ to add  │
│          │ Room 101│         │         │         │         │
├──────────┼─────────┼─────────┼─────────┼─────────┼─────────┤
│Period 2  │ [Click] │ [Click] │ [Click] │ [Click] │ [Click] │
│8:45-9:30 │ to add  │ to add  │ to add  │ to add  │ to add  │
└──────────┴─────────┴─────────┴─────────┴─────────┴─────────┘
```

---

## ✅ VERIFICATION CHECKLIST

Before reporting issues, verify:

- [ ] SQL file executed successfully in phpMyAdmin
- [ ] Tables exist: `time_periods`, `timetables` (run `SHOW TABLES;`)
- [ ] Page loads without PHP errors
- [ ] Browser console shows "INITIALIZED" message
- [ ] Class dropdown has options
- [ ] Clicking class triggers section loading (check console)
- [ ] Section dropdown updates with sections
- [ ] Time periods created (click "Manage Periods" to check)
- [ ] Can load timetable grid
- [ ] Can add/edit/delete entries

---

## 🆘 COMMON ISSUES & FIXES

| Issue                                  | Solution                                            |
| -------------------------------------- | --------------------------------------------------- |
| **"Column not found: time_period_id"** | Run `DB/RUN_THIS_FIRST_timetable.sql` in phpMyAdmin |
| **Sections not loading**               | Open console (F12), check for JavaScript errors     |
| **"No Time Periods"**                  | Click "Manage Periods" → "Quick Setup"              |
| **Blank dropdowns**                    | Make sure you have Classes and Sections created     |
| **Select2 not working**                | Check internet connection (CDN library)             |
| **Red errors in console**              | Share screenshot for specific help                  |

---

## 📱 SUPPORT FILES

- **`RUN_THIS_FIRST_timetable.sql`** - Main installation script
- **`TIMETABLE_TESTING_GUIDE.md`** - Detailed testing scenarios
- **`TIMETABLE_SETUP_GUIDE.md`** - Complete feature documentation

---

## 🎉 SUCCESS!

When everything works, you should be able to:

✅ Select a class → Sections auto-populate  
✅ Load timetable → See weekly grid  
✅ Click cells → Add/edit entries  
✅ Manage periods → Create/edit time slots  
✅ Copy timetables → Duplicate to other classes  
✅ Print → Generate PDF schedules

**Happy Scheduling! 📅**
