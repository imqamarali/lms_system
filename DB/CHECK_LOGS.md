# How to Check Application Logs

## Where to Find Logs

**File Location:**

```
/Applications/XAMPP/xamppfiles/htdocs/admin/runtime/logs/app.log
```

## What to Look For

After generating fees, search for these lines in the log file:

### 1. Generation Started

```
[fee_generation] === FEE GENERATION STARTED ===
[fee_generation] Received: Start 10/2025, End 1/2026
[fee_generation] DateTime Objects Created:
[fee_generation]   Start: 2025-10-01
[fee_generation]   End: 2026-01-01
[fee_generation]   Comparison (start <= end): TRUE
```

**✅ If you see TRUE:** Loop should work  
**❌ If you see FALSE:** Dates are wrong!

### 2. Loop Iterations

```
[fee_generation] === LOOP ITERATION #1 ===
[fee_generation] Processing Month: 2025-10 (fee_month: 2025-10-01)
[fee_generation] Found 1 fee masters
...
[fee_generation] COMPLETED Month 2025-10: Generated: 20, Updated: 0
[fee_generation] Moving to next month. New: 2025-11-01, End: 2026-01-01
[fee_generation] Loop will continue: YES

[fee_generation] === LOOP ITERATION #2 ===
[fee_generation] Processing Month: 2025-11 (fee_month: 2025-11-01)
...
[fee_generation] COMPLETED Month 2025-11: Generated: 40, Updated: 0
[fee_generation] Moving to next month. New: 2025-12-01, End: 2026-01-01
[fee_generation] Loop will continue: YES

[fee_generation] === LOOP ITERATION #3 ===
[fee_generation] Processing Month: 2025-12 (fee_month: 2025-12-01)
...
[fee_generation] COMPLETED Month 2025-12: Generated: 60, Updated: 0
[fee_generation] Moving to next month. New: 2026-01-01, End: 2026-01-01
[fee_generation] Loop will continue: YES

[fee_generation] === LOOP ITERATION #4 ===
[fee_generation] Processing Month: 2026-01 (fee_month: 2026-01-01)
...
[fee_generation] COMPLETED Month 2026-01: Generated: 80, Updated: 0
[fee_generation] Moving to next month. New: 2026-02-01, End: 2026-01-01
[fee_generation] Loop will continue: NO

[fee_generation] Loop exited. Total iterations: 4
```

**Expected:** 4 iterations for Oct-Jan  
**If you see only 1:** Something is breaking the loop early

### 3. Final Summary

```
[fee_generation] === FEE GENERATION COMPLETED ===
[fee_generation] Total Records Created: 80
[fee_generation] Total Records Updated: 0
[fee_generation] Months Processed: 4
[fee_generation] Classes: Class 1
```

### 4. Months List Generation

```
[fee_generation] Generating months list: Start 2025-10-01 to End 2026-01-01
[fee_generation] Added month to list: 2025-10
[fee_generation] Added month to list: 2025-11
[fee_generation] Added month to list: 2025-12
[fee_generation] Added month to list: 2026-01
[fee_generation] Final generated_months string: 2025-10,2025-11,2025-12,2026-01
```

**Expected:** 4 months in the string  
**If you see only 1:** The second loop is also failing

## Common Issues in Logs

### Issue: "Loop will continue: NO" after first month

**Cause:** Date comparison is failing  
**Check:** Verify start < end in the log

### Issue: "No fee codes found for this master"

**Cause:** Fee types not configured  
**Fix:** Configure fee types in Configure Class Fees page

### Issue: "No fee masters found for this month"

**Cause:** No fee groups configured  
**Fix:** Save class configuration first

### Issue: "Error processing fee master"

**Cause:** Database error (check exception message)  
**Fix:** Check database structure and constraints

## How to View Logs

### Option 1: Terminal/Command Line

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/admin
tail -f runtime/logs/app.log | grep fee_generation
```

### Option 2: Text Editor

1. Open: `/Applications/XAMPP/xamppfiles/htdocs/admin/runtime/logs/app.log`
2. Search for: `[fee_generation]`
3. Look at the most recent entries (at bottom of file)

### Option 3: PHP Script

Create a file `view_logs.php` in admin folder:

```php
<?php
$logFile = __DIR__ . '/runtime/logs/app.log';
$lines = file($logFile);
$feeGenLines = array_filter($lines, function($line) {
    return strpos($line, '[fee_generation]') !== false;
});

echo "<pre>";
echo implode("", array_slice($feeGenLines, -50)); // Last 50 lines
echo "</pre>";
```

Then visit: `http://localhost/admin/view_logs.php`

## What the Logs Will Tell You

1. **Did the loop start?**

   - Look for "=== FEE GENERATION STARTED ==="

2. **How many times did it iterate?**

   - Count "=== LOOP ITERATION #X ===" lines

3. **Where did it stop?**

   - Last "Processing Month:" line shows where it stopped

4. **Were records inserted?**

   - Look for "Inserted: Student X, Month Y" lines

5. **Why did it stop?**
   - Look for "Loop will continue: NO" to see why

## Action Plan Based on Logs

**If logs show:**

- Only 1 iteration → Loop condition is wrong (date issue)
- 4 iterations but 20 records → Not inserting in later months (check for errors)
- No iterations → Loop never started (check dates)
- Errors in loop → Fix the specific error shown

After checking logs, you'll know exactly what's wrong!
