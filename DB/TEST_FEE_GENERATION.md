# Fee Generation Testing Guide

## Prerequisites

### 1. Run SQL Migrations (REQUIRED)
```sql
-- Step 1: Add fee_month column to fee_structure
SOURCE DB/fee_month_tracking_migration.sql;

-- Step 2: Create fee_generation_log table
SOURCE DB/fee_generation_log.sql;

-- Verify columns exist:
DESCRIBE fee_structure;
-- Should show: fee_month column (DATE type)

DESCRIBE fee_generation_log;
-- Should show: generated_months column (TEXT type)
```

## Test Scenario

### Setup: 20 Students in Class 1

**Step 1: Configure Fee Types**
1. Navigate to: `index.php?r=fee/configure-class-fees`
2. Click on "Class 1" tab
3. Configure fee types:
   - ✓ Tuition Fee: Rs. 2,000, Due: 5th
   - ✓ Transport: Rs. 1,000, Due: 10th
   - ✓ Books: Rs. 500, Due: 15th
   - **Total per student per month: Rs. 3,500**

**Step 2: Save Configuration**
- Click "Save & Generate Fees"
- Wait for success message

**Step 3: Generate Fees for 4 Months**
- Modal appears: "Generate Fees"
- **Start:** October 2025
- **End:** January 2026
- Click "Preview Generation"
- **Expected Preview:**
  - Months: 4
  - Students: 20
  - **Total Entries: 80** (4 months × 20 students)
  - Monthly Amount per student: Rs. 3,500
- Click "Proceed with Generation"

## Expected Results

### Database Verification

**Query 1: Count Total Entries**
```sql
SELECT COUNT(*) as total_entries
FROM fee_structure
WHERE session_id = 1; -- Replace with your session_id

-- Expected: 80 entries
```

**Query 2: Count by Month**
```sql
SELECT 
    fee_month,
    COUNT(*) as entries,
    COUNT(DISTINCT student_id) as students,
    SUM(gross_amount) as total_amount
FROM fee_structure
WHERE session_id = 1
GROUP BY fee_month
ORDER BY fee_month;

-- Expected Results:
-- fee_month   | entries | students | total_amount
-- 2025-10-01  | 20      | 20       | 70,000
-- 2025-11-01  | 20      | 20       | 70,000
-- 2025-12-01  | 20      | 20       | 70,000
-- 2026-01-01  | 20      | 20       | 70,000
```

**Query 3: Verify Individual Student Entries**
```sql
SELECT 
    student_id,
    fee_month,
    gross_amount,
    balance_amount,
    payment_status,
    due_date
FROM fee_structure
WHERE student_id = 1 -- Check first student
AND session_id = 1
ORDER BY fee_month;

-- Expected: 4 entries (one per month)
```

**Query 4: Check Generation Log**
```sql
SELECT 
    generation_id,
    start_month,
    start_year,
    end_month,
    end_year,
    generated_count,
    skipped_count as updated_count,
    months_processed,
    generated_months,
    created_at
FROM fee_generation_log
WHERE session_id = 1
ORDER BY created_at DESC
LIMIT 1;

-- Expected:
-- start_month: 10
-- start_year: 2025
-- end_month: 1
-- end_year: 2026
-- generated_count: 80 (first run) or 0 (subsequent runs)
-- updated_count: 0 (first run) or 80 (subsequent runs)
-- months_processed: 4
-- generated_months: "2025-10,2025-11,2025-12,2026-01"
```

### Dashboard Verification

**Navigate to:** `index.php?r=fee/index`

**Should Display:**
```
✅ Last Fee Generation for Active Session
   📅 October 2025 to January 2026
   👥 80 total entries (all new)
   🎓 Classes: Class 1
   🕐 Generated on: [timestamp]

Fee Generated for These Months (Click to Collect):
┌──────────┬──────────┬──────────┬──────────┐
│ OCT 2025 │ NOV 2025 │ DEC 2025 │ JAN 2026 │
│ 20 stds  │ 20 stds  │ 20 stds  │ 20 stds  │
│ Rs. 70k  │ Rs. 70k  │ Rs. 70k  │ Rs. 70k  │
│ 👆 Click │ 👆 Click │ 👆 Click │ 👆 Click │
└──────────┴──────────┴──────────┴──────────┘
```

**Debug Info (if YII_DEBUG = true):**
```
Configured Months from DB:
- Count: 4
  1. October 2025 - 20 students, 20 entries, Rs. 70,000 due
  2. November 2025 - 20 students, 20 entries, Rs. 70,000 due
  3. December 2025 - 20 students, 20 entries, Rs. 70,000 due
  4. January 2026 - 20 students, 20 entries, Rs. 70,000 due

Last Generation Log:
- Status: Found ✓
- Generated Months: 2025-10,2025-11,2025-12,2026-01
- New Entries: 80
- Updated: 0

Clickable Months:
- Count: 4
- List: 2025-10, 2025-11, 2025-12, 2026-01
```

### Test Re-generation (Update Test)

**Step 1: Change Fee Configuration**
1. Go to: `index.php?r=fee/configure-class-fees`
2. Click "Class 1" tab
3. Change Tuition Fee: Rs. 2,500 (was Rs. 2,000)
4. **New total per student: Rs. 4,000**
5. Click "Save & Generate Fees"

**Step 2: Re-generate Same Months**
- Start: October 2025
- End: January 2026
- Click "Preview" → "Proceed"

**Expected Message:**
```
Successfully processed fee generation for 4 month(s): 
80 total entries (all updated). 
Classes: Class 1.
```

**Database Verification:**
```sql
SELECT 
    fee_month,
    COUNT(*) as entries,
    SUM(gross_amount) as total_amount
FROM fee_structure
WHERE session_id = 1
GROUP BY fee_month;

-- Expected: Each month now shows Rs. 80,000 total
-- (20 students × Rs. 4,000 = Rs. 80,000)
```

## Common Issues & Solutions

### Issue 1: No months showing on dashboard
**Solution:** Run both SQL migrations:
```sql
SOURCE DB/fee_month_tracking_migration.sql;
SOURCE DB/fee_generation_log.sql;
```

### Issue 2: Wrong number of entries
**Verify:**
```sql
-- Check if fee_month column exists
SHOW COLUMNS FROM fee_structure LIKE 'fee_month';

-- Check entries per student
SELECT student_id, COUNT(*) as entry_count
FROM fee_structure
WHERE session_id = 1
GROUP BY student_id;

-- Expected: Each student should have 4 entries (for 4 months)
```

### Issue 3: Months not clickable
**Check:**
- fee_generation_log table exists
- generated_months column has data
- Dashboard shows clickable cards (not just summary)

## Expected Behavior Summary

**Formula:** 
```
Total Entries = Number of Months × Number of Students
80 entries = 4 months × 20 students
```

**Per Student:**
- 4 separate entries in fee_structure
- Each with different fee_month (2025-10-01, 2025-11-01, etc.)
- Each with unique fee_structure_id

**Per Month:**
- 20 entries (one per student)
- All with same fee_month
- Grouped together in dashboard

**Dashboard:**
- Shows 4 clickable month cards
- Each card shows 20 students
- Clicking opens Collect Fee filtered to that month

