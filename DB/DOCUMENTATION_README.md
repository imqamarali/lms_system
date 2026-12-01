# Documentation Management System

## Overview
The Documentation Management System allows you to upload, manage, and print documents with custom print designs and dynamic fields.

## Database Setup

Run the following SQL files in order:

1. **print_designs_setup.sql** - Creates the print_designs table
2. **documentations_setup.sql** - Creates the documentations table with print design integration

### SQL Command
```sql
SOURCE /path/to/your/DB/print_designs_setup.sql;
SOURCE /path/to/your/DB/documentations_setup.sql;
```

## Features

### 1. Document Upload
- Upload various document types (PDF, DOC, XLS, images, ZIP, etc.)
- Categorize documents by type (Technical Proposal, Financial Proposal, MOU, Letter, Email, Offer Letter, EOI)
- Add descriptions and metadata
- Optional: Assign a print design template during upload

### 2. Document Management
- View all documents in a beautiful, modern table interface
- Color-coded badges for different document types
- Filter and search capabilities
- Download original files
- Delete documents (with permissions)

### 3. Print Design System
The system supports dynamic print templates with replaceable fields:

#### Available Dynamic Fields
| Placeholder | Description | Example |
|------------|-------------|---------|
| `{{TITLE}}` | Document title | "Annual Report 2024" |
| `{{DOC_TYPE}}` | Document type | "Technical Proposal" |
| `{{APPLIED_FROM}}` | Source/Origin | "Ministry of Education" |
| `{{DESCRIPTION}}` | Document description | Full description text |
| `{{DATE}}` | Document creation date | "October 15, 2025" |
| `{{CURRENT_DATE}}` | Today's date | "October 15, 2025" |
| `{{YEAR}}` | Current year | "2025" |
| `{{MONTH}}` | Current month | "October" |
| `{{DAY}}` | Current day | "15" |

### 4. Creating Print Designs

1. Go to **Documentation > Print Designs**
2. Create a new design using the visual editor
3. Add text elements, headings, tables, etc.
4. Use dynamic fields by typing the placeholders (e.g., `{{TITLE}}`, `{{DATE}}`)
5. Save your design with a descriptive title

### 5. Assigning Print Designs to Documents

**Method 1: During Upload**
- When uploading a new document, select a print design from the dropdown

**Method 2: After Upload**
- Click the "Change" link under the Print Design column
- Select a design from the modal
- Click "Save Changes"

### 6. Printing Documents

1. Click the print icon (purple) in the Actions column
2. The document will open in a new window with the applied design
3. Dynamic fields will be automatically replaced with actual data
4. Click the "Print" button or use Ctrl+P (Cmd+P on Mac)

## Usage Examples

### Example 1: Technical Proposal
```
Title: School Infrastructure Proposal
Type: Technical Proposal
Applied From: Ministry of Education
Print Design: Official Proposal Template

Template Content:
---
{{TITLE}}
Date: {{DATE}}

Submitted to: {{APPLIED_FROM}}

DESCRIPTION:
{{DESCRIPTION}}

...
```

### Example 2: MOU Document
```
Title: Partnership Agreement
Type: MOU
Print Design: MOU Template

Template Content:
---
MEMORANDUM OF UNDERSTANDING

Between: School Name
And: {{APPLIED_FROM}}

Date: {{CURRENT_DATE}}

WHEREAS {{DESCRIPTION}}
...
```

## Print Design Best Practices

1. **Use Headers and Footers**: Include school logo, page numbers, and dates
2. **Consistent Formatting**: Use the same fonts and colors across templates
3. **Dynamic Fields**: Place dynamic fields where content varies between documents
4. **White Space**: Ensure adequate spacing for readability
5. **Print Testing**: Always test print preview before finalizing designs

## Permissions

The system respects the following permissions (Module ID: 115):
- **View**: See documents list
- **Add**: Upload new documents and create designs
- **Delete**: Remove documents

## File Structure

```
/controllers/DocumentationController.php - Main controller
/views/documentation/
  ├── index.php - Main document listing
  ├── designs.php - Print design editor
  ├── preview.php - Design preview
  └── print.php - Print document view
/web/school_documentation/ - Document storage directory
```

## API Endpoints

### GET Endpoints
- `documentation/index` - Main documents page
- `documentation/designs` - Print designs management
- `documentation/print-document?id={id}` - Print specific document
- `documentation/load-design?id={id}` - Load design data (JSON)

### POST Endpoints
- `documentation/index` - Upload/delete documents
- `documentation/save-design` - Save/update print design
- `documentation/delete-design` - Delete print design
- `documentation/update-print-design` - Assign design to document

## Troubleshooting

### Print Design Not Showing
1. Ensure the document has a print design assigned
2. Check that the print_design_id column exists in the documentations table
3. Verify the design_data in print_designs table is not empty

### Dynamic Fields Not Replacing
1. Ensure placeholders are exactly as shown (case-sensitive)
2. Check that curly braces are doubled: `{{FIELD}}` not `{FIELD}`
3. Verify the field has data in the database

### Upload Errors
1. Check file permissions on `/web/school_documentation/` directory
2. Verify PHP upload_max_filesize and post_max_size settings
3. Ensure the directory exists and is writable

## Migration from Old System

If you have existing documents without print_design_id:

```sql
-- Add the column if it doesn't exist
ALTER TABLE documentations 
ADD COLUMN print_design_id int(11) DEFAULT NULL AFTER file;

-- Add created_by and timestamps if they don't exist
ALTER TABLE documentations 
ADD COLUMN created_by int(11) DEFAULT NULL AFTER session_id,
ADD COLUMN created_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER created_by,
ADD COLUMN updated_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at;
```

## Advanced Features

### Custom Print Designs with HTML
You can create custom HTML print designs in the editor:

```html
<div style="text-align: center;">
  <h1>{{TITLE}}</h1>
  <p>Document Type: {{DOC_TYPE}}</p>
  <p>Date: {{DATE}}</p>
</div>

<div style="margin-top: 40px;">
  <h2>Details</h2>
  <p>{{DESCRIPTION}}</p>
</div>

<div style="margin-top: 40px; text-align: right;">
  <p>Applied From: {{APPLIED_FROM}}</p>
  <p>Generated on: {{CURRENT_DATE}}</p>
</div>
```

### Extending Dynamic Fields
To add new dynamic fields, edit `/controllers/DocumentationController.php`:

```php
// In actionPrintDocument method, add new fields:
$fields = [
    '{{TITLE}}' => $document['title'] ?? '',
    '{{DOC_TYPE}}' => $document['doc_type'] ?? '',
    // Add your custom fields here
    '{{CUSTOM_FIELD}}' => 'Your Value',
];
```

## Support

For issues or feature requests, contact the development team or submit a ticket through the support system.

## Version History

- **v1.0** (October 2025)
  - Initial release
  - Document upload and management
  - Print design system with dynamic fields
  - Beautiful modern UI with gradient buttons
  - Permission-based access control

