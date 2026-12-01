# Print Design System - Documentation

## Overview

The Print Design System is a comprehensive visual editor that allows you to create, edit, and save custom print designs for later use. It provides a full-featured canvas-based editor with drag & drop functionality, text styling, image handling, and various design elements.

## Database Setup

Before using the Print Design System, you need to run the SQL setup file:

```sql
-- Run this SQL file in your database
DB/print_designs_setup.sql
```

This will create the `print_designs` table with the following structure:

- `id` - Primary key
- `title` - Design title
- `description` - Optional design description
- `design_data` - JSON data containing the design (longtext)
- `thumbnail` - Base64 thumbnail image for preview
- `school_id` - School identifier
- `session_id` - Session identifier
- `created_by` - User who created the design
- `created_at` - Creation timestamp
- `updated_at` - Last update timestamp

## Features

### 1. **Design Editor (preview.php)**

A full-featured canvas editor with:

#### Text Features:

- Add regular text and headings
- Font family selection (Arial, Times New Roman, Courier New, Georgia, Verdana, Comic Sans MS, Impact)
- Font size adjustment (8-200px)
- Font weight (Normal, Bold)
- Font style (Normal, Italic)
- Text color with color picker and hex input
- Text alignment (Left, Center, Right)
- Double-click to edit text directly

#### Image Features:

- Upload images from file
- Copy & paste images from clipboard
- Drag to reposition
- Resize and scale images
- Image rotation

#### Shape & Drawing Features:

- Add lines
- Add rectangles (with or without fill)
- Add circles (with or without fill)
- Customizable fill color
- Customizable stroke color and width
- Border creation using shapes

#### Object Manipulation:

- Drag & drop positioning
- Precise position control (X, Y coordinates)
- Size adjustment (width, height)
- Rotation control (-360 to 360 degrees)
- Opacity adjustment (0-1)
- Bring to front / Send to back
- Delete selected objects
- Clear all objects

#### Save & Export:

- Save designs to database
- Load existing designs
- Export to print
- Auto-save design state

### 2. **Design Library (designs.php)**

View and manage all saved designs:

- Grid view of all designs with thumbnails
- Preview designs without editing
- Edit existing designs
- Print designs directly from list
- Delete designs
- View creation and update timestamps
- Empty state for first-time users

### 3. **Navigation**

- Access from Documentation → Print Designs button
- Breadcrumb navigation
- Easy return to document list

## How to Use

### Creating a New Design:

1. Navigate to Documentation → Print Designs
2. Click "Create New Design"
3. Use the toolbar to add elements:
   - **Add Text**: Click to add editable text
   - **Add Heading**: Click to add a heading
   - **Add Image**: Upload or paste images
   - **Add Line**: Create horizontal/vertical lines
   - **Add Rectangle**: Create borders or boxes
   - **Add Circle**: Create circular elements
4. Select objects to edit their properties in the right panel
5. Drag objects to position them
6. Click "Save Design" and provide a title
7. Click "Print" to print your design

### Editing an Existing Design:

1. Navigate to Documentation → Print Designs
2. Find your design in the list
3. Click "Edit Design"
4. Make your changes
5. Click "Save Design" to update

### Printing a Design:

1. From the editor: Click "Print" button
2. From the design list: Click "Print" on any design
3. A print preview window will open
4. Use browser print dialog to print

### Deleting a Design:

1. Navigate to Documentation → Print Designs
2. Find the design you want to delete
3. Click "Delete" button
4. Confirm deletion

## Technical Details

### Technologies Used:

- **Fabric.js 5.3.0**: Canvas manipulation library
- **Yii Framework**: Backend PHP framework
- **JavaScript**: Frontend interactivity
- **HTML5 Canvas**: Drawing surface
- **CSS3**: Styling and layout

### File Structure:

```
controllers/
  DocumentationController.php  # Contains all actions
    - actionPreview()          # Design editor page
    - actionDesigns()          # Design library page
    - actionSaveDesign()       # Save/update design
    - actionLoadDesign()       # Load design by ID
    - actionDeleteDesign()     # Delete design

views/documentation/
  preview.php                  # Design editor UI
  designs.php                  # Design library UI
  index.php                    # Documentation main page (with link to designs)

DB/
  print_designs_setup.sql      # Database schema
```

### API Endpoints:

**Save Design**

- URL: `/documentation/save-design`
- Method: POST
- Parameters:
  - `title` (required)
  - `description` (optional)
  - `design_data` (JSON string)
  - `thumbnail` (base64 image)
  - `id` (optional, for updates)

**Load Design**

- URL: `/documentation/load-design?id={id}`
- Method: GET
- Returns: JSON with design data

**Delete Design**

- URL: `/documentation/delete-design`
- Method: POST
- Parameters:
  - `id` (required)

### Design Data Format:

Designs are stored as JSON using Fabric.js's `toJSON()` method, which includes:

- All objects (text, images, shapes)
- Object properties (position, size, colors, etc.)
- Canvas background
- Object stacking order

### Permissions:

The system respects the following permissions (ID: 115):

- `can_view`: View designs
- `can_create`: Create new designs
- `can_update`: Edit existing designs
- `can_delete`: Delete designs

## Keyboard Shortcuts

- **Delete**: Remove selected object
- **Ctrl+C / Cmd+C**: Copy image from clipboard (then paste)
- **Ctrl+V / Cmd+V**: Paste image from clipboard
- **Double-click**: Edit text

## Browser Compatibility

- Chrome (recommended)
- Firefox
- Safari
- Edge

## Tips & Best Practices

1. **Organizing Elements**: Use "Bring to Front" and "Send to Back" to layer elements properly
2. **Precise Positioning**: Use the position controls in the properties panel for exact placement
3. **Image Quality**: Use high-resolution images for better print quality
4. **Saving Often**: Save your work frequently to prevent data loss
5. **Naming Designs**: Use descriptive titles for easy identification
6. **Print Preview**: Always preview before printing to ensure layout is correct

## Troubleshooting

### Images not appearing:

- Ensure images are in supported formats (JPG, PNG, GIF, WebP)
- Check file size isn't too large
- Try pasting instead of uploading

### Design not saving:

- Check internet connection
- Ensure you have permission to create/update
- Try again with a different title

### Print quality issues:

- Use higher resolution images
- Ensure canvas is properly sized
- Check printer settings

## Future Enhancements (Potential)

- Template library
- Gradient fills
- More shape options
- Group/ungroup objects
- Undo/redo functionality
- Keyboard shortcuts for common actions
- Export to PDF
- Grid/snap to guide
- Multiple pages
- Collaboration features

## Support

For issues or questions, contact the support team through the support ticketing system.
