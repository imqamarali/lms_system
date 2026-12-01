# Print Designs Quick Reference

## ✅ System Status: FULLY OPERATIONAL

### Current Print Designs in Database

| ID  | Title                       | Type         | Use Case                            |
| --- | --------------------------- | ------------ | ----------------------------------- |
| 1   | Testing                     | Custom       | Your existing design                |
| 2   | Official Letter Template    | Professional | Formal correspondence, certificates |
| 3   | Technical Proposal Template | Gradient     | Project proposals, bids             |
| 4   | MOU Template                | Formal       | Agreements, partnerships, MOUs      |
| 5   | Simple Document Template    | Minimal      | General documents, reports          |

---

## 🎯 Quick Start: Use a Template

### Step 1: Upload a Document

```
1. Go to: index.php?r=documentation/index
2. Click "New Document" (green button)
3. Fill in:
   - Title: "Partnership Agreement 2025"
   - Type: MOU
   - Description: "Partnership with XYZ Organization"
4. Upload your file
5. Submit
```

### Step 2: Assign Print Design

```
1. Find your document in the list
2. Click "Change" under Print Design column
3. Select: "MOU Template" (for example)
4. Click "Save Changes"
```

### Step 3: Print

```
1. Click the purple print icon (🖨️)
2. New window opens with formatted document
3. All fields automatically replaced:
   - {{TITLE}} → "Partnership Agreement 2025"
   - {{DOC_TYPE}} → "MOU"
   - {{DESCRIPTION}} → Your description
   - {{DATE}} → Today's date
4. Click "Print" or Ctrl+P / Cmd+P
```

---

## 📋 Dynamic Fields Reference

### Available Placeholders

Copy these into your custom designs:

```html
<!-- Document Info -->
{{TITLE}} → Document title {{DOC_TYPE}} → Document type (MOU, Letter, etc.)
{{APPLIED_FROM}} → Source/origin {{DESCRIPTION}} → Full description

<!-- Dates -->
{{DATE}} → Document creation date {{CURRENT_DATE}} → Today's date {{YEAR}} →
Current year (2025) {{MONTH}} → Current month (October) {{DAY}} → Current day
(15)
```

### Example Usage

```html
<h1>{{TITLE}}</h1>
<p>Type: {{DOC_TYPE}} | Date: {{DATE}}</p>
<p>From: {{APPLIED_FROM}}</p>
<hr />
<div>{{DESCRIPTION}}</div>
<footer>Generated: {{CURRENT_DATE}}</footer>
```

**Output:**

```
Partnership Agreement 2025
Type: MOU | Date: October 15, 2025
From: XYZ Organization
───────────────────────────
Complete agreement details here...
Generated: October 15, 2025
```

---

## 🎨 Customize a Template

### Option 1: Edit Existing Template

1. Go to: `index.php?r=documentation/designs`
2. Click on a template to edit
3. Modify the HTML
4. Use dynamic fields: `{{FIELD}}`
5. Save

### Option 2: Create New Template

1. Go to: `index.php?r=documentation/designs`
2. Click "New Design"
3. Build your layout using the editor
4. Insert dynamic fields
5. Save with a descriptive name

### Option 3: Direct SQL Insert

```sql
INSERT INTO `print_designs` (`title`, `description`, `design_data`, `school_id`, `session_id`)
VALUES (
  'My Custom Template',
  'Custom template for special documents',
  '<h1>{{TITLE}}</h1><p>{{DESCRIPTION}}</p>',
  1, -- your school_id
  1  -- your session_id
);
```

---

## 📊 Template Comparison

### Official Letter Template

**Style:** Professional, corporate  
**Features:**

- School header with branding
- Metadata table
- Formal footer
- Perfect for: Letters, certificates, official docs

**Preview:**

```
┌─────────────────────────────┐
│      SCHOOL NAME            │
│    Official Document        │
├─────────────────────────────┤
│ Document Title              │
│                             │
│ Type: Letter | Date: ...    │
│ Description here...         │
│                             │
│ Generated: [date]           │
└─────────────────────────────┘
```

### Technical Proposal Template

**Style:** Modern, gradient design  
**Features:**

- Colorful gradient header
- Executive summary section
- Status badges
- Perfect for: Proposals, bids, projects

**Preview:**

```
┌─────────────────────────────┐
│   [GRADIENT HEADER]         │
│ TECHNICAL PROPOSAL          │
│  Your Title Here            │
├─────────────────────────────┤
│ EXECUTIVE SUMMARY           │
│ ┌─────────────────────────┐ │
│ │ Submitted To: XXX       │ │
│ │ Date: ...               │ │
│ │ Status: [ACTIVE]        │ │
│ └─────────────────────────┘ │
│                             │
│ PROPOSAL DETAILS            │
│ Description...              │
└─────────────────────────────┘
```

### MOU Template

**Style:** Traditional, serif font  
**Features:**

- Formal heading
- Two-party structure
- Signature blocks
- Perfect for: MOUs, agreements

**Preview:**

```
┌─────────────────────────────┐
│  MEMORANDUM OF              │
│     UNDERSTANDING           │
│  ═══════════════════        │
│                             │
│  Agreement Title            │
│                             │
│  PARTY A: School            │
│  PARTY B: Partner           │
│                             │
│  BACKGROUND                 │
│  Description...             │
│                             │
│  TERMS AND CONDITIONS       │
│  1. ...                     │
│  2. ...                     │
│                             │
│  ___________  ___________   │
│   PARTY A      PARTY B      │
└─────────────────────────────┘
```

### Simple Document Template

**Style:** Clean, minimal  
**Features:**

- Simple header
- Info panel with light background
- Easy to read
- Perfect for: General docs, reports

**Preview:**

```
┌─────────────────────────────┐
│  Document Title             │
│  ═══════════════════        │
│  Type | Date                │
│                             │
│  ┌─────────────────────┐   │
│  │ Applied From: XXX   │   │
│  │ Date: ...           │   │
│  │ Status: Active      │   │
│  └─────────────────────┘   │
│                             │
│  Description                │
│  Details here...            │
│                             │
│  Generated: [date]          │
└─────────────────────────────┘
```

---

## 🔧 Maintenance

### Add More Templates

```sql
-- Use the sample_print_designs.sql as reference
-- Customize HTML, change school_id/session_id as needed
SOURCE /path/to/DB/sample_print_designs.sql;
```

### Update School/Session IDs

```sql
-- If you need to change the school_id or session_id
UPDATE print_designs
SET school_id = YOUR_SCHOOL_ID,
    session_id = YOUR_SESSION_ID
WHERE id IN (2,3,4,5);
```

### Backup Templates

```bash
# Export all print designs
/Applications/XAMPP/xamppfiles/bin/mysqldump -u root online_quran_academy print_designs > print_designs_backup.sql
```

---

## 💡 Pro Tips

1. **Test First:** Always test print preview before important documents
2. **Reuse Designs:** One template can be used for unlimited documents
3. **Naming:** Use clear template names (e.g., "Official Letter - Blue Header")
4. **Spacing:** Add `<br>` or margin CSS for spacing in HTML
5. **Fonts:** Stick to web-safe fonts (Arial, Times, Georgia) for best compatibility
6. **Print CSS:** Use `@media print` in your designs for print-specific styles

---

## 📱 Browser Compatibility

### Tested & Working

- ✅ Chrome/Edge (Chromium)
- ✅ Firefox
- ✅ Safari
- ✅ Mobile browsers (view only, print may vary)

### Print Best Practices

- Use A4 size considerations
- Avoid very large images
- Test margins and page breaks
- Use `page-break-after: always;` for multi-page docs

---

## 🎉 You're All Set!

Your documentation system now has:

- ✅ 5 print design templates ready to use
- ✅ No database constraint errors
- ✅ Dynamic field support
- ✅ Beautiful, professional layouts

**Start using:** `index.php?r=documentation/index`

---

**Last Updated:** October 15, 2025  
**System Version:** 1.0  
**Status:** Production Ready ✅
