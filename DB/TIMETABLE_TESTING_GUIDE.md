# 🧪 Timetable System - Complete Testing & Usage Guide

## 📌 BEFORE YOU START

### 1️⃣ Run Database Setup (ONE TIME ONLY)

**Option A: Using phpMyAdmin (Recommended)**

1. Open **phpMyAdmin** → Select your database
2. Click **SQL** tab
3. Open file: `/DB/RUN_THIS_FIRST_timetable.sql`
4. Copy **ALL** contents
5. Paste into SQL window
6. Click **Go** button
7. Wait for green success message

**Option B: Using MySQL Command Line**

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/admin
mysql -u root -p your_database_name < DB/RUN_THIS_FIRST_timetable.sql
```

---

## ✅ TESTING THE CLASS & SECTION DROPDOWNS

### Step 1: Open Timetable Page

Navigate to: `http://localhost/admin/web/index.php?r=academic/timetable`

### Step 2: Open Browser Console

Press `F12` or `Cmd+Option+I` (Mac) to open Developer Tools

Go to **Console** tab - you should see:

```
=== TIMETABLE PAGE INITIALIZED ===
✅ Event listeners registered successfully
Load periods response: {...}
```

### Step 3: Test Class Dropdown

**A. Click the Class Dropdown**

- You should see your classes listed

**B. Select a Class (e.g., "Class 10")**

Watch the console output:

```
✅ Class SELECTED (select2:select): 1
🔄 Loading sections for class ID: 1
📦 Sections API response: {success: true, data: [...]}
✅ Found X section(s) for class 1
  - Section: Section A (ID: 1)
  - Section: Beginners (ID: 2)
✅ Section dropdown populated with 2 section(s)
```

**Visual feedback:**

- Section dropdown should show "⏳ Loading sections..." (briefly)
- Then populate with "All Sections" + actual sections
- Section dropdown becomes enabled and clickable

**C. Test the Clear Button (X)**

Click the small **X** on the class dropdown:

```
✅ Class CLEARED (select2:clear)
```

- Section dropdown resets to "All Sections"
- Timetable area shows "Select a Class" message

### Step 4: Test Section Dropdown

After selecting a class:

**A. Click Section Dropdown**

- Should show "All Sections" + individual sections
- Should be clickable and responsive

**B. Select a Section**

```
📝 Section changed to: 1
```

**C. Select "All Sections"**

```
📝 Section changed to: All Sections
```

### Step 5: Use Test Button

Click the **Test** button (bug icon) in the control panel

Check console for diagnostic output:

```
=== TESTING DROPDOWNS ===
Class selector exists: true
Section selector exists: true
Select2 initialized on class: true
Select2 initialized on section: true
Current class ID: 1
Current section ID: ""
Change handlers bound: {select2:select: [...], change: [...]}
```

---

## 🎯 COMPLETE WORKFLOW TEST

### Test Scenario 1: Setup Time Periods

1. Click **"Manage Periods"** button
2. If empty, click **"Quick Setup (Default Periods)"** button
3. Review the 11 periods shown
4. Click **"Create These Periods"**
5. Wait for success message
6. Verify periods appear in the table

**Expected Result:**

- ✅ 11 periods created (Assembly, Period 1-8, 2 breaks)
- ✅ Table shows all periods with times
- ✅ Success notification appears

### Test Scenario 2: Load Timetable

1. Select **Class**: "Class 10" from dropdown
2. **Watch sections populate automatically** ⬅️ KEY TEST
3. Select **Section**: "Section A" (or leave as "All Sections")
4. Click **"Load Timetable"** button
5. View the weekly grid

**Expected Result:**

- ✅ Sections dropdown updates when class selected
- ✅ Loading spinner appears briefly
- ✅ Weekly grid displays with Monday-Friday columns
- ✅ Time periods shown in rows
- ✅ Empty cells show "Click to add"

### Test Scenario 3: Add Timetable Entry

1. Make sure timetable is loaded (Step 2)
2. Click any **empty cell** (e.g., Monday, Period 1)
3. Modal opens with form
4. Fill in:
   - **Subject**: "Mathematics"
   - **Teacher**: Select any teacher
   - **Room**: "101" (optional)
   - **Notes**: "Bring calculators" (optional)
5. Click **"Add"**

**Expected Result:**

- ✅ Modal closes
- ✅ Success message appears
- ✅ Timetable reloads automatically
- ✅ Entry appears in the grid with colored background
- ✅ Shows subject name and teacher

### Test Scenario 4: Edit Entry

1. Click on a **filled cell** (the colored entry)
2. Modal opens with current data pre-filled
3. Change something (e.g., change teacher)
4. Click **"Update"**

**Expected Result:**

- ✅ Changes saved
- ✅ Timetable refreshes
- ✅ Updated information displayed

### Test Scenario 5: Delete Entry

1. Click on a **filled cell**
2. Click **"Delete"** button in modal
3. Confirm deletion

**Expected Result:**

- ✅ Entry removed
- ✅ Cell becomes empty
- ✅ Shows "Click to add" again

### Test Scenario 6: Switch Classes/Sections

**Test 6A: Switch to Different Class**

1. Select "Class 10" → Sections populate
2. Load timetable
3. Switch to "Class 9" → **Sections should update**
4. Load timetable again

**Expected Result:**

- ✅ Section dropdown updates each time class changes
- ✅ Each class shows its own sections
- ✅ Timetables are different for each class

**Test 6B: Switch Between Sections**

1. Select "Class 10"
2. Select "Section A" → Load timetable
3. Select "Section B" → Load timetable
4. Select "All Sections" → Load timetable

**Expected Result:**

- ✅ Different timetable data for each section
- ✅ "All Sections" shows general/common timetable

---

## 🐛 DEBUGGING TOOLS

### Built-in Test Function

In browser console, run:

```javascript
testTimetableDropdowns();
```

This shows:

- ✅ Whether selectors exist
- ✅ Whether Select2 is initialized
- ✅ Current selected values
- ✅ Event handlers attached

### Manual Tests in Console

```javascript
// Test 1: Check if class selector works
$("#class_selector").val("1").trigger("change");

// Test 2: Check sections are loaded
setTimeout(() => {
  console.log("Sections:", $("#section_selector option").length);
}, 1000);

// Test 3: Check current state
console.log("Current Class:", currentClassId);
console.log("Current Section:", currentSectionId);
console.log("Time Periods:", timePeriods.length);
console.log("Timetable Data:", timetableData.length);

// Test 4: Manually trigger section load
loadSectionsForClass(1);
```

---

## 📊 VISUAL INDICATORS

### What You Should See:

**1. When Page Loads:**

- ✅ Two dropdowns visible and responsive
- ✅ "Select a Class" message in main area
- ✅ All buttons visible and styled

**2. When Class Selected:**

- ✅ Section dropdown shows "⏳ Loading..." (briefly)
- ✅ Section dropdown becomes disabled (briefly)
- ✅ Section dropdown populates with sections
- ✅ Section dropdown becomes enabled again
- ✅ Console logs show section loading process

**3. When Timetable Loads:**

- ✅ Loading spinner appears
- ✅ Grid appears with days and periods
- ✅ Break periods shown in orange
- ✅ Empty cells are clickable
- ✅ Title updates with class/section name
- ✅ Entry count badge updates

---

## ❌ TROUBLESHOOTING

### Issue: "Sections not populating when class selected"

**Solution 1: Check Console**

```javascript
// Press F12, then run:
$("#class_selector").trigger("change");
// Do you see logs? If not, event not bound properly - refresh page
```

**Solution 2: Verify Data**

```javascript
// Check if sections exist
fetch("index.php?r=academic/sections&json=1&class_id=1")
  .then((r) => r.json())
  .then((d) => console.log("Sections for class 1:", d));
```

**Solution 3: Check jQuery/Select2**

```javascript
// Verify libraries loaded
console.log("jQuery:", typeof $);
console.log("Select2:", typeof $.fn.select2);
```

### Issue: "Dropdown looks wrong or not styled"

**Solution**: Select2 CSS not loaded. Check network tab for 404 errors.

### Issue: "Failed to load timetable"

**Solution**: Run the SQL migration first!

1. Open `DB/RUN_THIS_FIRST_timetable.sql` in phpMyAdmin
2. Execute it
3. Refresh browser

### Issue: "No Time Periods"

**Solution**:

1. Click "Manage Periods" button
2. Click "Quick Setup (Default Periods)"
3. Click "Create These Periods"
4. Wait for success
5. Try loading timetable again

---

## ✨ EXPECTED BEHAVIOR SUMMARY

| Action                 | Expected Behavior                  |
| ---------------------- | ---------------------------------- |
| Select Class           | → Sections load automatically      |
| Clear Class            | → Sections reset to "All Sections" |
| Select Section         | → Section ID updates in console    |
| Click "Load Timetable" | → Grid displays with data          |
| Click empty cell       | → Add entry modal opens            |
| Click filled cell      | → Edit/Delete modal opens          |
| Click "Manage Periods" | → Shows period management UI       |
| Click "Quick Setup"    | → Creates 11 default periods       |

---

## 📹 VIDEO TEST CHECKLIST

Record your screen while testing:

- [ ] Open timetable page - console shows initialization
- [ ] Click class dropdown - opens properly
- [ ] Select a class - console shows "Class SELECTED"
- [ ] Section dropdown updates - shows loading then sections
- [ ] Select section - console shows "Section changed"
- [ ] Click "Test" button - console shows diagnostics
- [ ] Click "Load Timetable" - grid appears
- [ ] Click empty cell - add modal opens
- [ ] Add an entry - saves and appears in grid
- [ ] Click filled cell - edit modal opens with data
- [ ] Print preview works - shows clean layout

---

## 🎓 SUCCESS CRITERIA

✅ **Dropdowns Work:**

- Class dropdown opens and closes smoothly
- Selecting class triggers section loading
- Section dropdown populates with correct data
- Both dropdowns have Select2 styling

✅ **Console Logs Show:**

- Initialization message
- Event listener registration
- Class/section change events
- API responses with data

✅ **Visual Feedback:**

- Loading indicators appear when fetching data
- Dropdowns disable/enable appropriately
- Error messages appear if something fails
- Success messages appear when operations complete

---

## 📞 STILL NOT WORKING?

### Share This Information:

1. **Console Output** (copy all red errors)
2. **Network Tab** (check failed requests)
3. **Screenshots** of dropdowns and console
4. **Database Tables** - Run this SQL:

```sql
SHOW TABLES LIKE '%time%';
SHOW TABLES LIKE '%timetable%';
DESCRIBE timetables;
DESCRIBE time_periods;
```

---

**🚀 The dropdowns should now be fully working with comprehensive logging and visual feedback!**
