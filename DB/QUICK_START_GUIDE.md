# 🚀 Quick Start Guide - Class Details Enhancement

## What's New?

### 🔒 Enhanced Security

- Class details page now uses **POST requests only**
- No class/section IDs visible in URL
- Prevents unauthorized access via URL manipulation

### 📱 Compact Design

- **40% less screen space** required
- **3 subjects per row** (was 2)
- Smaller, cleaner UI elements
- More content visible at once

### 📅 Timetable Modal

- Click "View Weekly Timetable" button
- Timetable opens in popup modal
- Main page focuses on notes and videos

### 📝 Class Notes

- Upload study materials (PDF, DOC, PPT, images)
- Max 10MB per file
- Download or view in browser
- Beautiful file cards with icons

### 🎥 Video Lectures

- Add YouTube videos
- Add external video links
- Upload video files (max 50MB)
- Play videos in modal popup

---

## How to Use

### 1️⃣ Navigate to Class Details

1. Go to **Academic Dashboard**
2. Click **"Today's Timetable"** or **"Teacher's Timetable"**
3. Click on any **class card** to view details
   - Page opens securely via POST request

### 2️⃣ View Weekly Timetable

1. On Class Details page
2. Click **"View Weekly Timetable"** button (green)
3. Timetable displays in modal popup
4. Click "Close" to return

### 3️⃣ Upload Class Notes

1. On Class Details page
2. In "Class Notes" section, click **"Upload Note"** button
3. Fill in:
   - **Title**: Note name (required)
   - **Description**: Optional details
   - **File**: Select file (PDF, DOC, DOCX, PPT, PPTX, images)
4. Click **"Upload"**
5. Note appears in list with:
   - 👁️ View button (opens in new tab)
   - ⬇️ Download button
   - 🗑️ Delete button (if you have permission)

### 4️⃣ Add Video Lectures

1. On Class Details page
2. In "Video Lectures" section, click **"Add Video"** button
3. Fill in:
   - **Title**: Video name (required)
   - **Description**: Optional details
   - **Video Type**: Choose one:
     - 📺 **YouTube Link**: Paste YouTube URL
     - 🔗 **External Link**: Paste video URL
     - 📹 **Upload Video**: Select video file
4. Click **"Add Video"**
5. Video appears with:
   - Thumbnail (for YouTube)
   - ▶️ Play button
   - 🗑️ Delete button (if you have permission)

### 5️⃣ Play Videos

1. Click on video thumbnail OR
2. Click **"Play"** button
3. Video plays in modal popup
4. Close modal to return

---

## File Limits

| File Type      | Maximum Size | Allowed Formats                          |
| -------------- | ------------ | ---------------------------------------- |
| Class Notes    | **10 MB**    | PDF, DOC, DOCX, PPT, PPTX, JPG, PNG, GIF |
| Video Lectures | **50 MB**    | All video formats (MP4, AVI, MOV, etc.)  |

---

## Permissions

### Required Permissions

- **View**: Access class details page
- **Add**: Upload notes or add videos
- **Delete**: Remove notes or videos

### Checking Your Permissions

Your buttons will automatically show/hide based on your permissions:

- Can't see "Upload Note"? → You don't have Add permission
- Can't see "Delete" buttons? → You don't have Delete permission

---

## Tips & Tricks

### 📝 Class Notes

- ✅ Use descriptive titles like "Chapter 1 - Introduction to Algebra"
- ✅ Add descriptions to help students understand the content
- ✅ Organize by subject or topic in the title
- ✅ Keep files under 10MB for faster downloads

### 🎥 Video Lectures

- ✅ **YouTube is recommended** - Best quality, no storage used
- ✅ Use descriptive titles with subject and topic
- ✅ For YouTube: Copy the full watch URL (https://www.youtube.com/watch?v=...)
- ✅ For uploads: Compress videos to stay under 50MB
- ✅ Test the video plays correctly after adding

### 🔍 Search Students

- Type in the search box to filter students by:
  - Name
  - Roll number
  - Admission number

---

## Troubleshooting

### ❌ "Permission denied" error

**Solution**: Contact your administrator to grant you the required permissions

### ❌ File upload fails

**Solutions**:

- Check file size (must be under 10MB for notes, 50MB for videos)
- Ensure file type is allowed
- Check your internet connection
- Contact administrator if issue persists

### ❌ Video won't play

**Solutions**:

- For YouTube: Ensure URL is correct watch URL
- For uploads: Verify video was uploaded successfully
- Try a different browser
- Check if video format is supported

### ❌ Can't access class details

**Solutions**:

- Use the timetable interface (don't type URL directly)
- Ensure you have View permission
- Contact administrator if issue persists

---

## Activity Logs

All your actions are logged including:

- ✅ Viewing class details
- ✅ Uploading notes
- ✅ Deleting notes
- ✅ Adding videos
- ✅ Deleting videos

**Logs include**:

- Your user ID and role
- Timestamp
- Action details (file names, sizes, types)
- Class and section information

---

## Best Practices

### For Teachers 👨‍🏫

1. Upload notes **before** the class
2. Use **YouTube** for videos when possible
3. Keep **file sizes small** for faster student access
4. Use **clear, descriptive titles**
5. Add **descriptions** to help students understand

### For Administrators 👔

1. **Monitor activity logs** regularly
2. Check **disk space** periodically
3. Set appropriate **permissions** for teachers
4. **Backup** the class_notes and video_lectures directories
5. Review uploaded content for appropriateness

---

## Quick Keyboard Shortcuts

- **Esc**: Close any modal
- **Ctrl+F / Cmd+F**: Search students (when focused on search box)
- **Ctrl+P / Cmd+P**: Print class details

---

## System Requirements

### Server

- PHP 7.0 or higher
- MySQL 5.7 or higher
- Sufficient disk space for uploads
- Upload directories must be writable (775 or 777 permissions)

### Browser (Recommended)

- Google Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

---

## Need Help?

1. **Check the documentation**: `DB/CLASS_NOTES_VIDEO_LECTURES_SETUP.md`
2. **View activity logs**: Check what actions were recorded
3. **Contact your administrator**: They can check permissions and server settings

---

**🎉 Enjoy the enhanced class management experience!**
