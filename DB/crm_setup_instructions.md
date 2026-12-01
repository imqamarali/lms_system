# CRM System Setup Instructions

## Overview

This document provides step-by-step instructions to set up the CRM system in your application.

## Prerequisites

- MySQL/MariaDB database access
- Database name: `online_quran_academy` (or update the SQL files with your database name)
- Admin/SuperAdmin access to the system

## Setup Steps

### Step 1: Create Database Tables

Run the database schema script to create all CRM tables:

```bash
mysql -u root -p online_quran_academy < DB/crm_database_schema.sql
```

This creates:

- `crm_leads`
- `crm_contacts`
- `crm_accounts`
- `crm_opportunities`
- `crm_activities`
- `crm_cases`
- `crm_campaigns`
- `crm_documents`
- `crm_pipeline_stages`
- `crm_notes`

### Step 2: Create Module and Features

Run the complete setup script:

```bash
mysql -u root -p online_quran_academy < DB/crm_complete_setup.sql
```

This script:

1. Creates the CRM module (ID: 123) in the `modules` table
2. Creates all CRM features in the `modules_features` table
3. Sets up default permissions for all roles

### Step 3: Create Record Permissions Table (Optional)

If you want record-level permissions:

```bash
mysql -u root -p online_quran_academy < DB/crm_record_permissions.sql
```

### Step 4: Create Email/Campaign Tables (Optional)

If you want email and campaign features:

```bash
mysql -u root -p online_quran_academy < DB/crm_emails_campaigns_install.sql
```

### Step 5: Verify Setup

Run these queries to verify everything is set up correctly:

```sql
-- Check module exists
SELECT * FROM modules WHERE id = 123;

-- Check features exist
SELECT * FROM modules_features WHERE module_id = 123 ORDER BY order_by;

-- Check permissions exist
SELECT p.*, mf.name as feature_name, r.name as role_name
FROM permissions p
LEFT JOIN modules_features mf ON p.feature_id = mf.id
LEFT JOIN roles r ON p.role_id = r.id
WHERE p.module_id = 123;

-- Check tables exist
SHOW TABLES LIKE 'crm_%';
```

### Step 6: Configure Permissions

1. Log in as SuperAdmin
2. Go to **System Settings > Modules**
3. Find the **CRM** module
4. Configure permissions for each role as needed
5. Ensure at least one role has view/add/edit permissions

## Troubleshooting

### Issue: "CRM Module is not set up"

**Solution:** Run `crm_complete_setup.sql` to create the module and features.

### Issue: "Permissions are not set up for CRM"

**Solution:**

1. Check if permissions exist: `SELECT * FROM permissions WHERE module_id = 123;`
2. If empty, run the permissions section of `crm_complete_setup.sql`
3. Or manually configure in System Settings > Modules

### Issue: "Table doesn't exist" errors

**Solution:** Run `crm_database_schema.sql` to create all tables.

### Issue: "You do not have permission for this action"

**Solution:**

1. Go to System Settings > Modules
2. Find CRM module
3. Enable the required permissions (can_view, can_add, can_edit, can_delete) for your role

## Feature IDs Reference

- 1173: CRM Dashboard
- 1161: Leads Management
- 1162: Contacts Management
- 1163: Accounts Management
- 1164: Opportunities
- 1165: Email Integration
- 1166: Marketing Campaigns
- 1167: Documents
- 1169: Activities
- 1170: Cases
- 1171: CRM Reports
- 1172: Sales Forecast

## Support

If you encounter any issues, check the application logs in `runtime/logs/` for detailed error messages.
