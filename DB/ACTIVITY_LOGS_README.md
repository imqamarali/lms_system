# Activity Logs System Documentation

## Overview

The Activity Logs System provides comprehensive audit trail functionality for tracking all user activities within the school management system. This feature enables administrators to monitor who did what, when, and from where.

## Features

### ✅ Comprehensive Activity Tracking

- **User Activities**: Track all user actions (create, update, delete, view)
- **Authentication**: Monitor login/logout activities
- **Data Operations**: Track exports, imports, and bulk operations
- **Module-Based**: Organize activities by system modules

### ✅ Advanced Filtering

- **User Filters**: Search by user name, role, or email
- **Activity Type**: Filter by action type (create, update, delete, etc.)
- **Module Filter**: View activities by specific module
- **Date Range**: Flexible date range selection with presets
- **IP Address**: Track activities by IP address
- **Custom Pagination**: Configurable results per page (20, 50, 100, 200)

### ✅ Detailed Information

Each activity log entry includes:

- User information (name, role, email)
- Activity type with color-coded badges
- Module/section of the system
- Detailed description of the action
- Reference to related records
- IP address
- Timestamp (date and time)
- User agent (browser information)
- Request URL and method

## Setup Instructions

### 1. Database Setup

Run the SQL setup script:

```sql
-- Navigate to phpMyAdmin or MySQL command line
-- Execute the following file:
source /Applications/XAMPP/xamppfiles/htdocs/admin/DB/activity_logs_setup.sql
```

Or copy the SQL content and run it directly in phpMyAdmin.

### 2. Verify Installation

Check if the table was created:

```sql
SHOW TABLES LIKE 'activity_logs';
DESC activity_logs;
```

### 3. Access the Report

1. Log into the admin panel
2. Navigate to **Reporting** module
3. Select **Activity Logs** from the reports list
4. Apply filters and click **Search**

## Database Schema

### Table: `activity_logs`

| Column           | Type         | Description                                                       |
| ---------------- | ------------ | ----------------------------------------------------------------- |
| `id`             | INT(11)      | Primary key, auto-increment                                       |
| `user_id`        | INT(11)      | User who performed the activity                                   |
| `activity_type`  | VARCHAR(50)  | Type: create, update, delete, view, login, logout, export, import |
| `module`         | VARCHAR(100) | Module name: students, staff, attendance, etc.                    |
| `action`         | VARCHAR(255) | Specific action performed                                         |
| `description`    | TEXT         | Detailed description of the activity                              |
| `reference_id`   | INT(11)      | ID of the related record                                          |
| `reference_type` | VARCHAR(100) | Type of related record: student, staff, etc.                      |
| `ip_address`     | VARCHAR(45)  | IP address of the user                                            |
| `user_agent`     | TEXT         | Browser user agent                                                |
| `request_url`    | VARCHAR(500) | Request URL                                                       |
| `request_method` | VARCHAR(10)  | HTTP method: GET, POST, etc.                                      |
| `school_id`      | INT(11)      | School ID for multi-tenancy                                       |
| `session_id`     | INT(11)      | Academic session ID                                               |
| `created_at`     | TIMESTAMP    | Activity timestamp                                                |

## Activity Types

### Standard Activity Types

- **create**: New record created
- **update**: Existing record updated
- **delete**: Record deleted or disabled
- **view**: Record or report viewed
- **login**: User logged in
- **logout**: User logged out
- **export**: Data exported
- **import**: Data imported

## Modules Tracked

- **students**: Student management activities
- **staff**: Staff/HR activities
- **attendance**: Attendance marking and reports
- **examination**: Exam management activities
- **fee**: Fee collection and management
- **library**: Library operations
- **humanresource**: HR operations
- **academics**: Academic setup (classes, subjects, etc.)
- **onlineclass**: Online class management
- **reporting**: Report generation activities
- **settings**: System settings changes
- **system**: System-level activities

## Filter Options

### Date Range Presets

- Today
- This Week
- Last Week
- This Month
- Last Month
- Last 3 Months
- Last 6 Months
- This Year
- Last Year
- Custom Range (select specific dates)

### Role-Based Filtering

Filter activities by user role:

- Administrator
- Teacher
- Student
- Accountant
- Librarian
- Parent (if applicable)

## Usage Examples

### Example 1: Track Student Data Changes

```
Filters:
- Activity Type: Update
- Module: Students
- Date Range: This Month
```

### Example 2: Monitor Login Activities

```
Filters:
- Activity Type: Login
- Date Range: Today
```

### Example 3: Audit Specific User Actions

```
Filters:
- User Name: John Doe
- Date Range: Last Week
```

### Example 4: Track Data Exports

```
Filters:
- Activity Type: Export
- Module: (Any)
- Date Range: This Month
```

## Implementation Guide

### Logging Activities in Your Code

To log an activity in your controller:

```php
// Example: Log student creation
Yii::$app->db->createCommand()->insert('activity_logs', [
    'user_id' => Yii::$app->session->get('user_array')['id'],
    'activity_type' => 'create',
    'module' => 'students',
    'action' => 'Add Student',
    'description' => "Created new student: {$student['first_name']} {$student['last_name']} ({$student['admission_no']})",
    'reference_id' => $student_id,
    'reference_type' => 'student',
    'ip_address' => Yii::$app->request->userIP,
    'user_agent' => Yii::$app->request->userAgent,
    'request_url' => Yii::$app->request->url,
    'request_method' => Yii::$app->request->method,
    'school_id' => $this->school_id,
    'session_id' => $session_id,
    'created_at' => date('Y-m-d H:i:s')
])->execute();
```

### Example: Log Update Activity

```php
// Example: Log student update
Yii::$app->db->createCommand()->insert('activity_logs', [
    'user_id' => Yii::$app->user->id,
    'activity_type' => 'update',
    'module' => 'students',
    'action' => 'Update Student',
    'description' => "Updated student information for {$student['first_name']} {$student['last_name']}",
    'reference_id' => $student_id,
    'reference_type' => 'student',
    'ip_address' => Yii::$app->request->userIP,
    'user_agent' => Yii::$app->request->userAgent,
    'school_id' => $this->school_id,
    'created_at' => date('Y-m-d H:i:s')
])->execute();
```

## Maintenance

### Data Retention

Activity logs can grow large over time. Consider implementing a cleanup policy:

```sql
-- Delete logs older than 1 year
DELETE FROM activity_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 YEAR);
```

### Performance Optimization

- Indexes are automatically created on key columns
- Consider archiving old logs to a separate table
- Monitor table size and optimize as needed

```sql
-- Check table size
SELECT
    COUNT(*) as total_records,
    ROUND(SUM(LENGTH(description))/1024/1024, 2) as size_mb
FROM activity_logs;
```

## Troubleshooting

### Issue: No activities showing

**Solution**:

1. Verify the `activity_logs` table exists
2. Check if activities are being logged
3. Verify filters are not too restrictive
4. Check user permissions

### Issue: Slow report loading

**Solution**:

1. Reduce the date range
2. Use more specific filters
3. Optimize database indexes
4. Consider archiving old records

### Issue: Missing user information

**Solution**:

1. Verify `system_users` table relationship
2. Check if `user_id` is correctly set when logging
3. Verify roles table has proper data

## Security Considerations

1. **Access Control**: Only authorized users (typically administrators) should access activity logs
2. **Data Privacy**: Activity logs may contain sensitive information
3. **Retention Policy**: Implement appropriate data retention policies
4. **Backup**: Regularly backup activity logs for compliance
5. **GDPR Compliance**: Consider data protection regulations in your region

## Future Enhancements

Potential improvements for the activity logs system:

- [ ] Real-time activity dashboard
- [ ] Email notifications for critical activities
- [ ] Advanced analytics and visualizations
- [ ] Export to PDF/Excel
- [ ] Activity comparison reports
- [ ] Automated anomaly detection
- [ ] Integration with external SIEM systems

## Support

For issues or questions:

1. Check this documentation
2. Review the SQL setup file
3. Check application logs for errors
4. Contact system administrator

---

**Version**: 1.0.0  
**Last Updated**: October 23, 2025  
**Author**: System Administrator
