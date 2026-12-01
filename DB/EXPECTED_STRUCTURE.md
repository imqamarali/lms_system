# Expected Fee Structure After Generation

## Scenario: Generate Oct 2025 to Jan 2026 (4 months) for Class 1 (20 students)

### Expected Database Structure

#### fee_structure Table

**Total Records:** 80 (4 months × 20 students)

```
Example for Student ID 1:

┌────────────────┬────────────┬──────────────┬────────────┬──────────────┬───────────────┬─────────────────┬─────────────┬──────────────┐
│ fee_struct_id  │ student_id │ fee_master_id│ session_id │ fee_month    │ gross_amount  │ balance_amount  │ due_date    │ status       │
├────────────────┼────────────┼──────────────┼────────────┼──────────────┼───────────────┼─────────────────┼─────────────┼──────────────┤
│ 1001           │ 1          │ 5            │ 1          │ 2025-10-01   │ 3500.00       │ 3500.00         │ 2025-10-05  │ pending      │
│ 1002           │ 1          │ 5            │ 1          │ 2025-11-01   │ 3500.00       │ 3500.00         │ 2025-11-05  │ pending      │
│ 1003           │ 1          │ 5            │ 1          │ 2025-12-01   │ 3500.00       │ 3500.00         │ 2025-12-05  │ pending      │
│ 1004           │ 1          │ 5            │ 1          │ 2026-01-01   │ 3500.00       │ 3500.00         │ 2026-01-05  │ pending      │
└────────────────┴────────────┴──────────────┴────────────┴──────────────┴───────────────┴─────────────────┴─────────────┴──────────────┘

Example for Student ID 2:

┌────────────────┬────────────┬──────────────┬────────────┬──────────────┬───────────────┬─────────────────┬─────────────┬──────────────┐
│ fee_struct_id  │ student_id │ fee_master_id│ session_id │ fee_month    │ gross_amount  │ balance_amount  │ due_date    │ status       │
├────────────────┼────────────┼──────────────┼────────────┼──────────────┼───────────────┼─────────────────┼─────────────┼──────────────┤
│ 1005           │ 2          │ 5            │ 1          │ 2025-10-01   │ 3500.00       │ 3500.00         │ 2025-10-05  │ pending      │
│ 1006           │ 2          │ 5            │ 1          │ 2025-11-01   │ 3500.00       │ 3500.00         │ 2025-11-05  │ pending      │
│ 1007           │ 2          │ 5            │ 1          │ 2025-12-01   │ 3500.00       │ 3500.00         │ 2025-12-05  │ pending      │
│ 1008           │ 2          │ 5            │ 1          │ 2026-01-01   │ 3500.00       │ 3500.00         │ 2026-01-05  │ pending      │
└────────────────┴────────────┴──────────────┴────────────┴──────────────┴───────────────┴─────────────────┴─────────────┴──────────────┘

... (continues for all 20 students)
```

### Full Column Details (Single Record Example)

```sql
fee_structure_id:    1001
student_id:          1
fee_master_id:       5
session_id:          1
school_id:           1
gross_amount:        3500.00
discount_id:         NULL
discount_amount:     0.00
waiver_amount:       0.00
net_amount:          3500.00
paid_amount:         0.00
fine_amount:         0.00
balance_amount:      3500.00
installment_enabled: 0
installment_count:   0
payment_status:      'pending'
due_date:            '2025-10-05'
fee_month:           '2025-10-01'  ← CRITICAL!
last_payment_date:   NULL
is_active:           1
is_deleted:          0
created_by:          1
updated_by:          NULL
created_at:          '2025-10-01 00:00:00'
updated_at:          NULL
```

## Month-wise Grouping

### October 2025 (fee_month = 2025-10-01)

- 20 records (one per student)
- Each with gross_amount = 3500
- Each with due_date = 2025-10-05 (if due_day configured as 5)

### November 2025 (fee_month = 2025-11-01)

- 20 records (one per student)
- Each with gross_amount = 3500
- Each with due_date = 2025-11-05

### December 2025 (fee_month = 2025-12-01)

- 20 records (one per student)
- Each with gross_amount = 3500
- Each with due_date = 2025-12-05

### January 2026 (fee_month = 2026-01-01)

- 20 records (one per student)
- Each with gross_amount = 3500
- Each with due_date = 2026-01-05

## Dashboard Display

### Configured Fee Months Section:

```
Fee Generated for These Months (Click to Collect):

┌─────────────────────────────────────────────────────┐
│  [OCT 2025]   [NOV 2025]   [DEC 2025]   [JAN 2026]  │
│   20 stds      20 stds      20 stds      20 stds    │
│  Rs. 70k       Rs. 70k      Rs. 70k      Rs. 70k    │
│  👆 Click      👆 Click      👆 Click      👆 Click  │
└─────────────────────────────────────────────────────┘
```

## Collect Fee Page

When you click "OCT 2025" on dashboard:

**URL:** `index.php?r=fee/collectfee&fee_month=10&fee_year=2025`

**Filter Shows:** "Showing fees for: October 2025"

**Student List (Each Row):**

```
Student Name: John Doe
Due Months: [⚠️ OCT: Rs. 3,500 (Pending)]
Outstanding: Rs. 3,500
```

## Generation Log

**fee_generation_log Table:**

```
generation_id:      1
session_id:         1
start_month:        10
start_year:         2025
end_month:          1
end_year:           2026
generated_count:    80 (first run) or 0 (re-run)
skipped_count:      0 (first run) or 80 (re-run)
months_processed:   4
classes_processed:  "Class 1"
generated_months:   "2025-10,2025-11,2025-12,2026-01"
created_at:         [timestamp]
```

## Application Logs (if YII_DEBUG enabled)

Check: `runtime/logs/app.log` for:

```
[fee_generation] === FEE GENERATION STARTED ===
[fee_generation] Period: 10/2025 to 1/2026
[fee_generation] Processing Month: 2025-10 (fee_month: 2025-10-01)
[fee_generation] Found 1 fee masters for this month
[fee_generation] Processing Fee Master: Class 1 Fee Group (ID: 5)
[fee_generation] Found 3 fee codes
[fee_generation] Found 20 students for Class 1
[fee_generation] Gross Amount per student: Rs. 3500
[fee_generation] Inserted: Student 1, Month 2025-10-01, Master 5, Amount 3500
[fee_generation] Inserted: Student 2, Month 2025-10-01, Master 5, Amount 3500
... (18 more inserts)
[fee_generation] COMPLETED Month 2025-10: Total so far - Generated: 20, Updated: 0
[fee_generation] ---
[fee_generation] Processing Month: 2025-11 (fee_month: 2025-11-01)
... (similar for Nov)
[fee_generation] COMPLETED Month 2025-11: Total so far - Generated: 40, Updated: 0
... (continues for Dec and Jan)
[fee_generation] === FEE GENERATION COMPLETED ===
[fee_generation] Total Records Created: 80
[fee_generation] Total Records Updated: 0
[fee_generation] Months Processed: 4
[fee_generation] Classes: Class 1
```

## Common Issues

### Issue: Only 20 records instead of 80

**Cause:** Loop might not be iterating through months correctly
**Check:** Ensure end date >= start date
**Fix:** Verify month range in modal

### Issue: fee_month is NULL

**Cause:** Column doesn't exist
**Fix:** Run `DB/fee_month_tracking_migration.sql`

### Issue: due_date all same

**Cause:** due_day not configured
**Fix:** Set due_day in Configure Class Fees (use dropdown)

### Issue: No records generated

**Cause:** No students in class OR fee types not configured
**Fix:**

1. Check students table: `SELECT COUNT(*) FROM students WHERE class_id = 1 AND disable_id IS NULL`
2. Check fee codes: `SELECT * FROM fee_master_codes WHERE fee_master_id = X`
