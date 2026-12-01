# Pakistani Academic Subjects - Installation Guide

## 📚 Overview

This SQL script adds **100 comprehensive Pakistani academic subjects** covering:

- Primary Level (Nursery to Class 5)
- Middle Level (Class 6-8)
- Secondary Level (Class 9-10 / Matric)
- Higher Secondary (Class 11-12 / FSc, FA, ICS, I.Com)
- O/A Level (Cambridge System)
- Technical & Vocational Subjects
- Regional Languages

## 🚀 Quick Installation

### Option 1: Using phpMyAdmin (Recommended)

1. Open phpMyAdmin in browser: `http://localhost/phpmyadmin`
2. Select your database (usually the school database)
3. Click on "SQL" tab
4. Open file: `DB/pakistani_subjects.sql`
5. Copy all content and paste in SQL editor
6. Click "Go" to execute

### Option 2: Using MySQL Command Line

```bash
mysql -u root -p your_database_name < DB/pakistani_subjects.sql
```

### Option 3: Using XAMPP MySQL Command

```bash
/Applications/XAMPP/xamppfiles/bin/mysql -u root -p your_database_name < /Applications/XAMPP/xamppfiles/htdocs/admin/DB/pakistani_subjects.sql
```

## 📊 Subject Categories

### Primary Level (1-10)

- English, Urdu, Mathematics, General Science
- Islamiyat, Social Studies
- Computer Studies, Drawing & Art, Handwriting, General Knowledge

### Middle Level (11-17)

- English, Urdu, Mathematics, Science
- Islamiyat, Pakistan Studies, Computer Science

### Secondary/Matric (18-31)

**Compulsory:**

- English, Urdu, Islamiyat, Pakistan Studies

**Science Group:**

- Physics, Chemistry, Biology, Mathematics

**Arts/Humanities:**

- Geography, History, Economics, Civics

**Technical:**

- Computer Science, Home Economics

### Higher Secondary (32-58)

**FSc Pre-Medical:**

- Physics, Chemistry, Biology

**FSc Pre-Engineering:**

- Physics, Chemistry, Mathematics

**ICS (Computer Science):**

- Computer Science, Statistics, Economics, Mathematics

**I.Com (Commerce):**

- Accounting & Auditing, Banking, Commerce
- Business Mathematics, Business Law
- Economics, Statistics

**FA (Arts):**

- Education, Psychology, Sociology
- Philosophy, Fine Arts

### Additional Common (59-70)

- Physical Education, Arabic
- Nazra Quran, Hifz Quran, Tajweed
- Regional Languages (Sindhi, Punjabi, Pashto, Balochi)
- Library Science, Health & Hygiene, Moral Studies

### Technical/Vocational (71-80)

- Electrical, Mechanical, Civil Technology
- Agricultural Science
- Food & Nutrition, Textile & Clothing
- Graphic Design, Web Development
- Programming, Database Management

### O/A Level - Cambridge (81-100)

**O Level:**

- English Language, Mathematics, Sciences
- Business Studies, Accounting, Economics
- Urdu, Islamiyat, Pakistan Studies

**A Level:**

- Mathematics, Physics, Chemistry, Biology
- Computer Science, Accounting, Economics

## 🔍 Verification Queries

### Check Total Subjects

```sql
SELECT COUNT(*) as total_subjects FROM subjects;
```

Expected: **100 subjects**

### List All Subjects

```sql
SELECT id, subject_name, subject_code, description
FROM subjects
ORDER BY id;
```

### Subjects by Level

```sql
SELECT
    CASE
        WHEN id BETWEEN 1 AND 10 THEN 'Primary'
        WHEN id BETWEEN 11 AND 17 THEN 'Middle'
        WHEN id BETWEEN 18 AND 31 THEN 'Matric'
        WHEN id BETWEEN 32 AND 58 THEN 'FSc/FA/ICS/I.Com'
        WHEN id BETWEEN 59 AND 70 THEN 'Common'
        WHEN id BETWEEN 71 AND 80 THEN 'Technical'
        WHEN id BETWEEN 81 AND 100 THEN 'O/A Level'
    END as level,
    subject_name,
    subject_code
FROM subjects
ORDER BY id;
```

### Search Specific Subject

```sql
SELECT * FROM subjects
WHERE subject_name LIKE '%Mathematics%';
```

## 🛠️ Customization

### Update Session and School IDs

If you need different session_id or school_id, run:

```sql
-- Update all subjects to your session_id and school_id
UPDATE subjects
SET session_id = YOUR_SESSION_ID,
    school_id = YOUR_SCHOOL_ID
WHERE id BETWEEN 1 AND 100;
```

### Add More Subjects

```sql
INSERT INTO subjects (subject_name, subject_code, description, session_id, school_id)
VALUES ('Your Subject', 'CODE-01', 'Description', 1, 1);
```

### Delete Specific Subject

```sql
DELETE FROM subjects WHERE id = 50;
```

### Update Subject Details

```sql
UPDATE subjects
SET subject_name = 'New Name',
    subject_code = 'NEW-01',
    description = 'New Description'
WHERE id = 50;
```

## 📋 Subject Code Format

**Primary:** `SUBJECT-01` (e.g., ENG-01, MATH-01)
**Middle:** `SUBJECT-02` (e.g., ENG-02, MATH-02)
**Matric:** `SUBJECT-SSC` (e.g., PHY-SSC, CHEM-SSC)
**FSc/FA:** `SUBJECT-HSSC` (e.g., PHY-HSSC, BIO-HSSC)
**ICS:** `SUBJECT-ICS` (e.g., CS-ICS, STAT-ICS)
**I.Com:** `SUBJECT-ICOM` (e.g., ACC-ICOM, ECO-ICOM)
**O Level:** `SUBJECT-OL` (e.g., PHY-OL, CS-OL)
**A Level:** `SUBJECT-AL` (e.g., PHY-AL, CS-AL)

## ⚠️ Important Notes

1. **Backup First:** Always backup your database before running this script
2. **Check IDs:** If you have existing subjects, adjust the IDs to avoid conflicts
3. **Session/School:** Default is session_id=1 and school_id=1. Update if needed
4. **Duplicate Check:** Script doesn't check for duplicates. Clear table first if needed

## 🔧 Troubleshooting

### Error: Duplicate entry for key 'PRIMARY'

**Solution:** Some subjects already exist with those IDs. Either:

1. Delete existing subjects: `DELETE FROM subjects WHERE id BETWEEN 1 AND 100;`
2. Or modify IDs in the script to start from a higher number

### Error: Unknown column 'created_at'

**Solution:** Your table might not have created_at/updated_at columns. Remove them from INSERT:

```sql
-- Original
INSERT INTO subjects (id, subject_name, subject_code, description, session_id, school_id) VALUES...

-- Keep as is (no created_at/updated_at in the script already)
```

### Session or School ID Mismatch

**Solution:** Update after insertion:

```sql
UPDATE subjects SET session_id = YOUR_SESSION_ID, school_id = YOUR_SCHOOL_ID;
```

## ✅ Success Criteria

After running the script, you should have:

- ✅ 100 subjects in your database
- ✅ All subjects with proper codes
- ✅ Descriptions for each subject
- ✅ Ready to assign to classes and teachers
- ✅ Ready to create timetables

## 📞 Support

For issues or questions:

1. Check table structure: `DESCRIBE subjects;`
2. Check existing data: `SELECT * FROM subjects LIMIT 10;`
3. Verify IDs don't conflict: `SELECT MAX(id) FROM subjects;`

---

**Created:** November 4, 2025  
**Version:** 1.0  
**Total Subjects:** 100  
**Status:** ✅ Production Ready
