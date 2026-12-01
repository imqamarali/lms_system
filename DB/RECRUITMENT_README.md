# Recruitment Management System - Documentation

## Overview
The Recruitment Management System is a comprehensive module for managing the entire recruitment process from vacancy advertisement to candidate selection. This system is built for school management and includes complete tracking of applicants, shortlisting, interviews, and final selection.

## Features

### 1. Vacancy Advertisement
- Create and manage job vacancies
- Specify designation, subjects, number of posts
- Set vacancy status (Active/Closed)
- Add detailed job descriptions

### 2. Applicants Management
- Complete applicant profile management
- Personal information (Name, Email, Phone, Gender, DOB, Address)
- Academic details (Qualification, Institution, Passing Year, Grade)
- Experience details (Years, Organization, Designation)
- Certifications tracking
- Document uploads (Resume/CV, Certificates)
- Application status tracking (Pending, Shortlisted, Selected, Rejected)

### 3. Shortlisted Candidates
- View all shortlisted candidates
- Shortlist candidates from pending applications
- Add remarks for shortlisting decisions
- Track who shortlisted and when
- Remove candidates from shortlist

### 4. Interview & Selection
- Schedule interviews for shortlisted candidates
- Support multiple interview modes (In-Person, Online, Phone)
- Track interview location/link
- Record panel members
- Score candidates on multiple parameters:
  - Technical Score (0-100)
  - Communication Score (0-100)
  - Overall Score (auto-calculated)
- Add detailed feedback
- Record final result (Pending, Selected, Rejected)

## Installation

### Step 1: Database Setup
Run the SQL setup file to create all required tables:

```sql
-- Execute the following file in your MySQL database
source /path/to/admin/DB/recruitment_setup.sql
```

Or import it via phpMyAdmin or your preferred MySQL client.

### Step 2: Create Upload Directory
Create a directory for storing uploaded documents:

```bash
mkdir -p /Applications/XAMPP/xamppfiles/htdocs/admin/web/uploads/recruitment
chmod 777 /Applications/XAMPP/xamppfiles/htdocs/admin/web/uploads/recruitment
```

### Step 3: Controller Setup
The RecruitmentController is already created at:
```
/Applications/XAMPP/xamppfiles/htdocs/admin/controllers/RecruitmentController.php
```

### Step 4: Views Setup
All view files are created in:
```
/Applications/XAMPP/xamppfiles/htdocs/admin/views/recruitment/
```

## Database Tables

### recruitment_vacancies
Stores vacancy advertisements with the following fields:
- `vacancy_id` (PK)
- `designation` - Job title
- `subjects` - Subjects to teach
- `no_of_posts` - Number of positions
- `status` - Active/Closed
- `description` - Job description
- `school_id` - School identifier
- `created_by`, `created_at`, `updated_at` - Audit fields

### recruitment_applicants
Stores complete applicant information:
- `applicant_id` (PK)
- `vacancy_id` (FK) - Applied vacancy
- Personal details: `first_name`, `last_name`, `email`, `phone`, `gender`, `dob`, `address`
- Academic: `qualification`, `institution`, `passing_year`, `grade`
- Experience: `experience_years`, `last_organization`, `last_designation`
- `certifications` - List of certifications
- `application_status` - Current status
- Audit fields

### recruitment_documents
Stores uploaded documents:
- `document_id` (PK)
- `applicant_id` (FK)
- `document_type` - Resume/Certificate/Other
- `file_name`, `file_path`
- Audit fields

### recruitment_shortlisted
Tracks shortlisted candidates:
- `shortlist_id` (PK)
- `applicant_id` (FK)
- `remarks` - Shortlisting reason
- `shortlisted_by`, `shortlisted_at`

### recruitment_interviews
Manages interview scheduling and results:
- `interview_id` (PK)
- `applicant_id` (FK)
- Interview details: `interview_date`, `interview_time`, `interview_mode`, `location`
- `panel_members` - Interview panel
- Scores: `technical_score`, `communication_score`, `overall_score`
- `feedback`, `result`
- Audit fields

## URL Routes

Access the recruitment module through the following URLs:

1. **Vacancy Advertisement**
   - List: `index.php?r=recruitment/vacancies`
   - Add/Edit: Modal-based (same page)
   - Delete: `index.php?r=recruitment/deletevacancy`

2. **Applicants**
   - List: `index.php?r=recruitment/applicants`
   - Add: `index.php?r=recruitment/addapplicant`
   - Edit: `index.php?r=recruitment/addapplicant&id=<applicant_id>`
   - Delete: `index.php?r=recruitment/deleteapplicant`

3. **Shortlisted Candidates**
   - List: `index.php?r=recruitment/shortlisted`
   - Shortlist: Modal-based (same page)
   - Remove: POST to same URL with `remove_shortlist` flag

4. **Interview & Selection**
   - List: `index.php?r=recruitment/interviews`
   - Schedule/Update: Modal-based (same page)
   - Delete: `index.php?r=recruitment/deleteinterview`

## Usage Guide

### Adding a Vacancy
1. Go to Vacancies page
2. Click "Add Vacancy" button
3. Fill in:
   - Designation (required)
   - Subjects (required)
   - Number of Posts (required)
   - Status (Active/Closed)
   - Description (required)
4. Click "Save Vacancy"

### Adding an Applicant
1. Go to Applicants page
2. Click "Add Applicant" button
3. Fill in all required information across sections:
   - Personal Information
   - Academic Details
   - Experience Details
   - Certifications
   - Upload Documents (Resume and Certificates)
4. Set Application Status
5. Click "Submit"

### Shortlisting Candidates
1. Go to Shortlisted Candidates page
2. Click "Shortlist Candidate" button
3. Select applicant from pending applications
4. Add remarks (optional)
5. Click "Shortlist Candidate"

### Scheduling an Interview
1. Go to Interview & Selection page
2. Click "Schedule Interview" button
3. Select shortlisted candidate
4. Set interview date and time
5. Choose interview mode (In-Person/Online/Phone)
6. Add location/link
7. List panel members (optional)
8. Click "Save Interview"

### Updating Interview Results
1. Click edit icon on scheduled interview
2. Scroll to "Interview Evaluation" section
3. Enter scores:
   - Technical Score (0-100)
   - Communication Score (0-100)
   - Overall Score (auto-calculated)
4. Add detailed feedback
5. Select final result (Selected/Rejected)
6. Click "Save Interview"

## Security Features

1. **CSRF Protection**: All forms include CSRF tokens
2. **Permission-based Access**: Controlled via `beforeAction()` method
3. **SQL Injection Prevention**: Uses parameterized queries
4. **File Upload Validation**: Restricted file types and sizes
5. **School-level Data Isolation**: All queries filtered by `school_id`

## File Upload Settings

- **Resume**: PDF, DOC, DOCX (Max 5MB)
- **Certificates**: PDF, JPG, PNG (Max 5MB each)
- **Storage Location**: `/web/uploads/recruitment/`
- **Naming Convention**: `{type}_{applicant_id}_{timestamp}_{original_name}`

## Customization

### Adding Custom Fields
To add custom fields to applicants:

1. **Update Database**:
   ```sql
   ALTER TABLE recruitment_applicants ADD COLUMN custom_field VARCHAR(255);
   ```

2. **Update Controller**: Add field to insert/update queries in `actionAddapplicant()`

3. **Update View**: Add input field in `add_applicant.php`

### Changing Status Values
Update ENUM values in database:
```sql
ALTER TABLE recruitment_applicants 
MODIFY COLUMN application_status 
ENUM('Pending','Shortlisted','Selected','Rejected','Your_New_Status');
```

## Troubleshooting

### Upload Directory Permissions
If file uploads fail:
```bash
chmod -R 777 /Applications/XAMPP/xamppfiles/htdocs/admin/web/uploads/recruitment
```

### Database Connection Issues
Check `config/db.php` for correct database credentials.

### Missing Tables
Re-run the setup SQL file:
```bash
mysql -u username -p database_name < DB/recruitment_setup.sql
```

### Permission Errors
Ensure the user has proper permissions in the system:
- Check `system_users` table
- Verify role_id and permissions

## Support

For issues or questions:
1. Check error logs in `/runtime/logs/`
2. Verify database connections
3. Ensure all tables are created correctly
4. Check file permissions

## Version History

- **v1.0.0** (2025-01-XX)
  - Initial release
  - Complete recruitment workflow
  - All CRUD operations
  - Document management
  - Interview scheduling and evaluation

## Future Enhancements

Potential features for future versions:
- Email notifications for interview scheduling
- Bulk import of applicants
- Advanced search and filtering
- Interview calendar view
- Applicant portal for online applications
- Report generation (PDF export)
- Integration with HR module for selected candidates

---

**Note**: This module is designed to work seamlessly with the existing school management system and follows the same design patterns and conventions.

