# CRM Module Features Setup

## Overview

This document describes the module features added for the **CRM System** (Module ID: 123) in the database.

## Database Details

- **Database Name:** online_quran_academy
- **Module ID:** 123
- **Module Name:** CRM System
- **Module Description:** CRM (Customer Relationship Management) software that manages and analyzes customer interactions and data across sales, marketing, and customer service.

## Added Features

The following 13 module features have been added to the `modules_features` table for the CRM System:

| ID   | Feature Name        | Description                                | Route/Link        | Order | Active |
| ---- | ------------------- | ------------------------------------------ | ----------------- | ----- | ------ |
| 1161 | Leads               | Manage CRM Leads                           | crm/leads         | 1     | Yes    |
| 1173 | CRM Dashboard       | CRM overview and key metrics               | crm/dashboard     | 1     | Yes    |
| 1162 | Contacts            | Manage customer contacts and profiles      | crm/contacts      | 2     | Yes    |
| 1163 | Accounts            | Manage customer accounts and organizations | crm/accounts      | 3     | Yes    |
| 1164 | Opportunities       | Track sales opportunities and deals        | crm/opportunities | 4     | Yes    |
| 1165 | Activities          | Manage tasks, calls, meetings and events   | crm/activities    | 5     | Yes    |
| 1166 | Sales Pipeline      | View and manage sales pipeline stages      | crm/pipeline      | 6     | Yes    |
| 1167 | Cases               | Manage customer support cases and tickets  | crm/cases         | 7     | Yes    |
| 1168 | CRM Reports         | View CRM analytics and reports             | crm/reports       | 8     | Yes    |
| 1169 | Sales Forecast      | Forecast and analyze sales trends          | crm/forecast      | 9     | Yes    |
| 1170 | Email Integration   | Manage email communications with customers | crm/emails        | 10    | Yes    |
| 1171 | Marketing Campaigns | Create and manage marketing campaigns      | crm/campaigns     | 11    | Yes    |
| 1172 | Documents           | Manage CRM documents and files             | crm/documents     | 12    | Yes    |

## Feature Descriptions

### 1. Leads

- **Purpose:** Entry point for potential customers
- **Functionality:** Capture, qualify, and convert leads to opportunities
- **Key Actions:** Add leads, assign to sales team, track lead status

### 2. CRM Dashboard

- **Purpose:** Central overview of CRM activities
- **Functionality:** Display key metrics, KPIs, and quick access to important features
- **Key Metrics:** Sales pipeline value, conversion rates, activities summary

### 3. Contacts

- **Purpose:** Manage individual customer contacts
- **Functionality:** Store contact information, communication history, relationships
- **Key Actions:** Add/edit contacts, link to accounts, track interactions

### 4. Accounts

- **Purpose:** Manage organizations/companies
- **Functionality:** Company profiles, hierarchies, and relationships
- **Key Actions:** Create accounts, manage company info, link contacts

### 5. Opportunities

- **Purpose:** Track potential sales deals
- **Functionality:** Sales pipeline management, deal stages, revenue forecasting
- **Key Actions:** Create opportunities, update stages, close deals

### 6. Activities

- **Purpose:** Task and event management
- **Functionality:** Schedule tasks, calls, meetings; track completion
- **Key Actions:** Log activities, set reminders, assign to team members

### 7. Sales Pipeline

- **Purpose:** Visual representation of sales process
- **Functionality:** Kanban-style pipeline view, drag-and-drop stage changes
- **Key Metrics:** Pipeline value by stage, conversion rates

### 8. Cases

- **Purpose:** Customer support and issue tracking
- **Functionality:** Ticket management, support queue, resolution tracking
- **Key Actions:** Create cases, assign to support team, track resolution

### 9. CRM Reports

- **Purpose:** Analytics and business intelligence
- **Functionality:** Pre-built and custom reports, data visualization
- **Report Types:** Sales reports, activity reports, forecasting reports

### 10. Sales Forecast

- **Purpose:** Revenue prediction and planning
- **Functionality:** Forecast based on pipeline, historical data, trends
- **Key Metrics:** Expected revenue, win probability, forecast accuracy

### 11. Email Integration

- **Purpose:** Email communication management
- **Functionality:** Email tracking, templates, bulk email campaigns
- **Key Actions:** Send emails, track opens/clicks, email templates

### 12. Marketing Campaigns

- **Purpose:** Marketing automation and campaign management
- **Functionality:** Campaign planning, execution, ROI tracking
- **Key Actions:** Create campaigns, segment audiences, track results

### 13. Documents

- **Purpose:** Document management and storage
- **Functionality:** Store and organize CRM-related documents
- **Key Actions:** Upload files, organize folders, share documents

## Installation

The features were installed using the SQL script: `crm_module_features.sql`

To reinstall or verify:

```bash
mysql -u root online_quran_academy < /Applications/XAMPP/xamppfiles/htdocs/admin/DB/crm_module_features.sql
```

## Verification Query

To verify all features are properly installed:

```sql
USE online_quran_academy;

SELECT
    mf.id,
    mf.name,
    mf.description,
    mf.link,
    mf.order_by,
    mf.is_active
FROM modules_features mf
WHERE mf.module_id = 123
ORDER BY mf.order_by;
```

## Next Steps

To fully implement the CRM system, you will need to:

1. **Create Controller:** Create `CrmController.php` in `/controllers/` directory
2. **Create Views:** Create view files for each feature in `/views/crm/` directory
3. **Database Tables:** Create necessary database tables for CRM data (leads, contacts, accounts, etc.)
4. **Permissions:** Configure user permissions for CRM features in the modules management
5. **Models:** Create model classes for CRM entities
6. **Routes:** Ensure routes are properly configured in the application

## Schema Information

**Table:** `modules_features`

```sql
CREATE TABLE `modules_features` (
  `id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `link` varchar(100) DEFAULT NULL,
  `order_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `school_id` int(11) DEFAULT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

## Notes

- All features are active by default (`is_active = 1`)
- Features are assigned to `school_id = 1`
- Icons use Font Awesome classes
- Routes follow the pattern `crm/{feature-name}`
- Features can be managed through the system's module management interface

## Date Added

October 29, 2025

## Status

✅ **COMPLETED** - All 13 CRM module features successfully added to the database.
