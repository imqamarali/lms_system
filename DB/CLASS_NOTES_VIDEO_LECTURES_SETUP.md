# Class Notes and Video Lectures Module

## Overview

This module allows teachers and administrators to upload class notes and video lectures for specific classes and sections.

## Features

### 📝 Class Notes

- Upload PDF, DOC, DOCX, PPT, PPTX, and image files
- Maximum file size: 10MB per file
- Files stored in `/web/class_notes/` directory
- Supports both class-wide and section-specific notes
- Automatic file type detection with appropriate icons
- Download and view functionality
- Permission-based delete capability

### 🎥 Video Lectures

- **Three video types supported:**
  1. **YouTube Links** - Embed YouTube videos
  2. **External Links** - Link to videos hosted elsewhere
  3. **Upload Videos** - Upload video files directly (Max 50MB)
- Video player modal with autoplay
- YouTube thumbnail extraction
- Supports both class-wide and section-specific videos
- Permission-based management

## Database Tables

### `class_notes` Table

```sql
CREATE TABLE `class_notes` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `class_id` INT(11) NOT NULL,
    `section_id` INT(11) DEFAULT NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `file_name` VARCHAR(255) NOT NULL,
    `file_path` VARCHAR(500) NOT NULL,
    `file_size` INT(11) DEFAULT NULL,
    `file_type` VARCHAR(50) DEFAULT NULL,
    `uploaded_by_id` INT(11) DEFAULT NULL,
    `school_id` INT(11) NOT NULL,
    `session_id` INT(11) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_class` (`class_id`),
    KEY `idx_section` (`section_id`),
    KEY `idx_school_session` (`school_id`, `session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### `video_lectures` Table

```sql
CREATE TABLE `video_lectures` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `class_id` INT(11) NOT NULL,
    `section_id` INT(11) DEFAULT NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `video_type` ENUM('youtube', 'external', 'upload') DEFAULT 'youtube',
    `video_url` VARCHAR(500) NOT NULL,
    `thumbnail_url` VARCHAR(500) DEFAULT NULL,
    `uploaded_by_id` INT(11) DEFAULT NULL,
    `school_id` INT(11) NOT NULL,
    `session_id` INT(11) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_class` (`class_id`),
    KEY `idx_section` (`section_id`),
    KEY `idx_school_session` (`school_id`, `session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

## Installation

### Option 1: Automatic (Recommended)

The tables are automatically created when you access the Class Details page. No manual setup required.

### Option 2: Manual

Run the migration file:

```bash
mysql -u your_username -p your_database < migrations/class_notes_and_video_lectures.sql
```

## Usage

### Accessing Class Details

1. Navigate to Academic Dashboard
2. Click on any class from "Today's Timetable" or "Teacher's Timetable"
3. Class details page opens via secure POST request

### Uploading Class Notes

1. On Class Details page, click "Upload Note" button
2. Enter title and optional description
3. Select file (PDF, DOC, DOCX, PPT, PPTX, or images)
4. Click "Upload"
5. Note appears in the list with view/download options

### Adding Video Lectures

1. On Class Details page, click "Add Video" button
2. Enter video title and optional description
3. Choose video type:
   - **YouTube Link**: Paste YouTube URL
   - **External Link**: Paste video URL from other sources
   - **Upload Video**: Select video file from computer
4. Click "Add Video"
5. Video appears with thumbnail and play button

### Viewing Weekly Timetable

- Click "View Weekly Timetable" button in top navigation
- Timetable displays in a modal popup
- Shows complete week schedule with all periods

## Security Features

1. **POST-Only Access**: Class details page accepts POST requests only
2. **School Validation**: Ensures users can only access their school's data
3. **Section Validation**: Validates section_id if provided
4. **Permission Checks**:
   - `can_view`: Required to view class details
   - `can_add`: Required to upload notes/videos
   - `can_delete`: Required to delete notes/videos
5. **File Type Validation**: Only allowed file types are accepted
6. **File Size Limits**: 10MB for notes, 50MB for videos
7. **Unique Filenames**: Prevents filename conflicts

## Activity Logging

All actions are logged with enhanced details:

### Class Notes Logs

- **Upload**: Records title, filename, file size, file type, class, section
- **Delete**: Records title, filename, class, section

### Video Lectures Logs

- **Add**: Records title, video type, URL/path, class, section
- **Delete**: Records title, video type, class, section

### View Actions

- **View Class Details**: Records class name, section, student count, timetable count

## File Storage

### Directory Structure

```
/web/
  ├── class_notes/          # Class notes files
  │   └── note_[class_id]_[timestamp]_[uniqid].[ext]
  └── video_lectures/       # Uploaded video files
      └── video_[class_id]_[timestamp]_[uniqid].[ext]
```

### Filename Pattern

- **Class Notes**: `note_{class_id}_{timestamp}_{unique_id}.{extension}`
- **Video Lectures**: `video_{class_id}_{timestamp}_{unique_id}.{extension}`

## UI Components

### Class Details Page Sections

1. **Class Header**: Class name, section badge, session info
2. **Quick Stats**: Students, Subjects, Teachers, Periods counts
3. **Subjects**: Compact grid showing all subjects (3 per row)
4. **Class Notes**: File cards with icons, metadata, and actions
5. **Video Lectures**: Video cards with thumbnails and play buttons
6. **Students List**: Searchable student roster (right sidebar)

### Modal Features

- **Weekly Timetable Modal**: Full week view in SweetAlert popup
- **Video Player Modal**: Play videos inline with controls
- **Upload Modals**: User-friendly forms for file/video upload

## Permissions Required

Based on `FEATURE_TEACHERS_TIMETABLE` (Feature ID: 1187):

- **View Access**: Required to view class details page
- **Add Permission**: Required to upload notes or add videos
- **Delete Permission**: Required to remove notes or videos

## Notes

1. Tables auto-create on first access if they don't exist
2. Directories auto-create on first upload if they don't exist
3. Files are deleted from server when database record is removed
4. Section ID can be NULL for class-wide resources
5. All operations are scoped by school_id and session_id
6. AJAX-based for smooth user experience
7. SweetAlert2 used for all modals and notifications

## Troubleshooting

### Files not uploading

- Check directory permissions (775 or 777)
- Verify PHP `upload_max_filesize` and `post_max_size` settings
- Check disk space availability

### Videos not playing

- Ensure correct video URL format
- For YouTube: Use standard watch URL
- For uploads: Verify file was uploaded successfully

### Access denied errors

- Verify user has correct permissions
- Check role_id in system_users table
- Ensure modules_features table has correct entries
