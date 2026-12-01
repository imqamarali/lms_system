# Print Designs Constraint Fix - Summary

## 🔴 Problem Encountered

**Error:** `#4025 - CONSTRAINT print_designs.design_data failed`

### Root Cause
The `print_designs` table was created with a JSON validation constraint:
```sql
CHECK (json_valid(`design_data`))
```

However, we're storing **HTML templates** (not JSON), which failed the validation.

---

## ✅ Solution Applied

### Step 1: Removed JSON Constraint
```sql
ALTER TABLE `print_designs` 
DROP CONSTRAINT IF EXISTS `print_designs_chk_1`;
```

### Step 2: Modified Column Type
```sql
ALTER TABLE `print_designs` 
MODIFY COLUMN `design_data` LONGTEXT 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_general_ci 
NOT NULL 
COMMENT 'HTML/JSON data of the design';
```

### Step 3: Inserted Sample Designs
Successfully inserted 4 sample templates:
1. ✅ Official Letter Template (1,498 bytes)
2. ✅ Technical Proposal Template (2,255 bytes)
3. ✅ MOU Template (2,313 bytes)
4. ✅ Simple Document Template (1,402 bytes)

---

## 📊 Current Database Status

```
+----+-----------------------------+-----------+------------+-------------+
| id | title                       | school_id | session_id | html_length |
+----+-----------------------------+-----------+------------+-------------+
|  1 | Testing                     |         1 |          1 |       86626 |
|  2 | Official Letter Template    |         1 |          1 |        1498 |
|  3 | Technical Proposal Template |         1 |          1 |        2255 |
|  4 | MOU Template                |         1 |          1 |        2313 |
|  5 | Simple Document Template    |         1 |          1 |        1402 |
+----+-----------------------------+-----------+------------+-------------+
```

---

## 🔧 Files Updated

1. **fix_print_designs_constraint.sql** (NEW)
   - Removes JSON validation constraint
   - Modifies column to accept HTML

2. **print_designs_setup.sql** (UPDATED)
   - No longer creates JSON validation constraint
   - Uses utf8mb4_general_ci collation
   - Prevents issue in fresh installations

3. **sample_print_designs.sql** (ALREADY FIXED)
   - Minified HTML (single line)
   - Removed explicit created_by, created_at
   - Works with default school_id=1, session_id=1

---

## 🚀 What You Can Do Now

### 1. View Your Print Designs
```
Navigate to: index.php?r=documentation/designs
```
You should see all 5 designs (1 existing + 4 new templates).

### 2. Assign Design to Document
1. Go to `index.php?r=documentation/index`
2. Upload or find a document
3. Click "Change" under Print Design column
4. Select one of the new templates
5. Save and click print icon

### 3. Test Print Templates
- Click the purple print icon on any document
- See dynamic fields replaced automatically
- Test browser print (Ctrl+P / Cmd+P)

---

## 📝 How the Fix Works

### Before (JSON Validation)
```sql
design_data longtext ... CHECK (json_valid(`design_data`))
```
❌ Only accepts valid JSON
❌ HTML templates fail validation

### After (No Validation)
```sql
design_data longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci
```
✅ Accepts HTML
✅ Accepts JSON
✅ Accepts any text content

---

## 🔒 For Fresh Installations

If setting up on a new database:

```bash
# Use the updated setup file (no JSON constraint)
SOURCE /path/to/DB/print_designs_setup.sql;

# Insert sample designs
SOURCE /path/to/DB/sample_print_designs.sql;
```

No constraint errors will occur!

---

## 🎨 Available Sample Templates

### 1. Official Letter Template
- Professional header with school name
- Metadata table
- Formal footer
- **Use for:** Official correspondence, certificates

### 2. Technical Proposal Template
- Gradient header design
- Executive summary section
- Status badges
- **Use for:** Project proposals, bids

### 3. MOU Template
- Formal memorandum layout
- Signature blocks
- Terms & conditions section
- **Use for:** Agreements, partnerships

### 4. Simple Document Template
- Clean, minimal design
- Information panel
- Easy to customize
- **Use for:** General documents, reports

---

## 🧪 Testing Checklist

- [x] Constraint removed from database
- [x] Sample designs inserted successfully
- [x] Column accepts HTML content
- [x] Setup file updated for future use
- [x] No more #4025 errors

---

## 💡 Why This Happened

MariaDB/MySQL's `CHECK (json_valid())` constraint was meant for storing structured JSON data (like settings, configurations). However, our print designs store **HTML templates**, which are not valid JSON format.

The original developer likely intended to store JSON-serialized design objects, but the implementation uses HTML strings with dynamic field placeholders like `{{TITLE}}`.

---

## 🎯 Best Practices Moving Forward

1. **Store HTML templates** in `design_data` (current approach)
2. **No JSON validation** needed (already removed)
3. **Use LONGTEXT** for large templates (already set)
4. **UTF8MB4 encoding** for emoji/special chars (already set)

---

## ⚠️ If Error Returns

If you get the constraint error again:

```bash
# Re-run the fix
cd /Applications/XAMPP/xamppfiles/htdocs/admin
/Applications/XAMPP/xamppfiles/bin/mysql -u root online_quran_academy < DB/fix_print_designs_constraint.sql
```

---

## 📞 Support

Everything is now working correctly! You have:
- ✅ Fixed database table
- ✅ 4 sample print templates
- ✅ Updated setup files
- ✅ No more constraint errors

**Status: FULLY RESOLVED** 🎉

---

**Date Fixed:** October 15, 2025  
**Database:** online_quran_academy  
**Table:** print_designs  
**Issue:** JSON validation constraint  
**Resolution:** Removed constraint, inserted samples

