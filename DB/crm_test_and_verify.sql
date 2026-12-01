-- ===================================================================
-- CRM SYSTEM TEST & VERIFICATION SCRIPT
-- ===================================================================
-- Run this to verify CRM setup and optionally insert test data
-- ===================================================================

USE online_quran_academy;

-- ===================================================================
-- STEP 1: VERIFY ALL TABLES EXIST
-- ===================================================================
SELECT '=== VERIFYING CRM TABLES ===' AS '';

SELECT 
    TABLE_NAME, 
    TABLE_ROWS,
    ROUND((DATA_LENGTH + INDEX_LENGTH) / 1024, 2) AS 'Size_KB'
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = 'online_quran_academy' 
AND TABLE_NAME LIKE 'crm_%'
ORDER BY TABLE_NAME;

-- ===================================================================
-- STEP 2: VERIFY MODULE FEATURES
-- ===================================================================
SELECT '=== VERIFYING MODULE FEATURES ===' AS '';

SELECT 
    mf.id,
    mf.name,
    mf.link,
    mf.is_active,
    m.name as module_name
FROM modules_features mf
INNER JOIN modules m ON mf.module_id = m.id
WHERE mf.module_id = 123
ORDER BY mf.order_by;

-- ===================================================================
-- STEP 3: VERIFY MODULE IS ACTIVE
-- ===================================================================
SELECT '=== VERIFYING CRM MODULE ===' AS '';

SELECT id, name, active, description
FROM modules
WHERE id = 123;

-- ===================================================================
-- STEP 4: CHECK IF PERMISSIONS EXIST
-- ===================================================================
SELECT '=== CHECKING PERMISSIONS ===' AS '';

SELECT 
    p.id,
    p.role_id,
    r.name as role_name,
    mf.name as feature_name,
    p.can_view,
    p.can_add,
    p.can_edit,
    p.can_delete
FROM permissions p
INNER JOIN roles r ON p.role_id = r.id
INNER JOIN modules_features mf ON p.feature_id = mf.id
WHERE p.module_id = 123
LIMIT 20;

-- ===================================================================
-- STEP 5: INSERT TEST DATA (OPTIONAL - UNCOMMENT TO USE)
-- ===================================================================
-- Uncomment the section below to insert sample test data

/*
-- Sample Lead
INSERT INTO crm_leads 
(lead_code, first_name, last_name, email, phone, company_name, job_title, 
 lead_source, lead_status, lead_score, industry, country, city, 
 description, school_id, created_by)
VALUES
('LEAD-20251029-0001', 'John', 'Doe', 'john.doe@example.com', '+1234567890', 
 'Tech Solutions Inc', 'CTO', 'website', 'new', 75, 'Technology', 'USA', 
 'New York', 'Interested in our education management system', 1, 1);

-- Sample Contact
INSERT INTO crm_contacts
(contact_code, first_name, last_name, email, phone, mobile, job_title,
 contact_type, contact_status, city, country, school_id, created_by)
VALUES
('CONT-20251029-0001', 'Jane', 'Smith', 'jane.smith@example.com', 
 '+1234567891', '+1234567892', 'Director of Operations', 'customer', 
 'active', 'Los Angeles', 'USA', 1, 1);

-- Sample Account
INSERT INTO crm_accounts
(account_code, account_name, account_type, account_status, industry, 
 website, phone, email, billing_city, billing_country, school_id, created_by)
VALUES
('ACC-20251029-0001', 'ABC Education Group', 'customer', 'active', 
 'Education', 'https://www.abcedu.com', '+1234567893', 'info@abcedu.com',
 'Chicago', 'USA', 1, 1);

-- Sample Opportunity
INSERT INTO crm_opportunities
(opportunity_code, opportunity_name, amount, stage, probability, 
 expected_close_date, opportunity_type, description, school_id, created_by)
VALUES
('OPP-20251029-0001', 'Q4 Education Platform Deal', 50000.00, 'proposal', 
 50, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'new_business', 
 'Large educational institution interested in full platform', 1, 1);

-- Sample Activity
INSERT INTO crm_activities
(activity_type, subject, description, status, priority, due_date, 
 assigned_to, school_id, created_by)
VALUES
('task', 'Follow up with Tech Solutions Inc', 
 'Call John Doe to discuss proposal details', 'not_started', 'high',
 DATE_ADD(NOW(), INTERVAL 2 DAY), 1, 1, 1);

-- Sample Case
INSERT INTO crm_cases
(case_number, subject, description, case_type, case_status, priority,
 school_id, created_by)
VALUES
('CASE-20251029-0001', 'Login Issues', 
 'Customer reported login problems with the system', 'problem', 'new', 
 'high', 1, 1);
*/

-- ===================================================================
-- STEP 6: VERIFY TEST DATA (IF INSERTED)
-- ===================================================================
SELECT '=== CURRENT DATA COUNTS ===' AS '';

SELECT 
    (SELECT COUNT(*) FROM crm_leads WHERE is_deleted = 0) as 'Total Leads',
    (SELECT COUNT(*) FROM crm_contacts WHERE is_deleted = 0) as 'Total Contacts',
    (SELECT COUNT(*) FROM crm_accounts WHERE is_deleted = 0) as 'Total Accounts',
    (SELECT COUNT(*) FROM crm_opportunities WHERE is_deleted = 0) as 'Total Opportunities',
    (SELECT COUNT(*) FROM crm_activities WHERE is_deleted = 0) as 'Total Activities',
    (SELECT COUNT(*) FROM crm_cases WHERE is_deleted = 0) as 'Total Cases';

-- ===================================================================
-- STEP 7: SYSTEM READINESS CHECK
-- ===================================================================
SELECT '=== SYSTEM READINESS CHECK ===' AS '';

SELECT 
    CASE 
        WHEN (SELECT COUNT(*) FROM information_schema.TABLES 
              WHERE TABLE_SCHEMA = 'online_quran_academy' 
              AND TABLE_NAME LIKE 'crm_%') = 10 
        THEN '✅ All CRM Tables Created'
        ELSE '❌ Missing CRM Tables'
    END as 'Database Status',
    
    CASE 
        WHEN (SELECT COUNT(*) FROM modules_features WHERE module_id = 123) >= 13 
        THEN '✅ All Module Features Registered'
        ELSE '❌ Missing Module Features'
    END as 'Features Status',
    
    CASE 
        WHEN (SELECT active FROM modules WHERE id = 123) = 1 
        THEN '✅ CRM Module Active'
        ELSE '⚠️ CRM Module Inactive'
    END as 'Module Status';

-- ===================================================================
-- SUCCESS
-- ===================================================================
SELECT '✅ CRM System Verification Complete!' AS 'Status';
SELECT 'You can now access: index.php?r=crm/dashboard' AS 'Next Step';

