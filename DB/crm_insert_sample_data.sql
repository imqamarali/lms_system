-- ===================================================================
-- CRM SYSTEM - SAMPLE DATA INSERTION
-- ===================================================================
-- This script inserts realistic sample data for testing and demonstration
-- Run after: crm_database_schema.sql
-- ===================================================================

USE online_quran_academy;

-- Clear existing data (if any)
DELETE FROM crm_notes WHERE school_id = 1;
DELETE FROM crm_documents WHERE school_id = 1;
DELETE FROM crm_activities WHERE school_id = 1;
DELETE FROM crm_cases WHERE school_id = 1;
DELETE FROM crm_opportunities WHERE school_id = 1;
DELETE FROM crm_contacts WHERE school_id = 1;
DELETE FROM crm_accounts WHERE school_id = 1;
DELETE FROM crm_leads WHERE school_id = 1;

-- Reset auto increment
ALTER TABLE crm_leads AUTO_INCREMENT = 1;
ALTER TABLE crm_contacts AUTO_INCREMENT = 1;
ALTER TABLE crm_accounts AUTO_INCREMENT = 1;
ALTER TABLE crm_opportunities AUTO_INCREMENT = 1;
ALTER TABLE crm_activities AUTO_INCREMENT = 1;
ALTER TABLE crm_cases AUTO_INCREMENT = 1;

-- ===================================================================
-- INSERT SAMPLE LEADS (15 leads with various statuses)
-- ===================================================================
INSERT INTO crm_leads 
(lead_code, first_name, last_name, email, phone, company_name, job_title, 
 lead_source, lead_status, lead_score, industry, country, city, state,
 address, zip_code, website, annual_revenue, employees_count, description, 
 notes, assigned_to, school_id, created_by, created_at)
VALUES
-- Hot Leads (High Score)
('LEAD-20251029-0001', 'John', 'Anderson', 'john.anderson@techcorp.com', '+1-555-0101', 
 'TechCorp Solutions', 'CTO', 'website', 'new', 85, 'Technology', 'USA', 'San Francisco', 'CA',
 '123 Tech Street', '94102', 'https://techcorp.com', 5000000.00, 150, 
 'Interested in comprehensive school management system for multiple campuses', 
 'Very responsive, ready to schedule demo next week', 1, 1, 1, NOW() - INTERVAL 2 DAY),

('LEAD-20251029-0002', 'Sarah', 'Williams', 'sarah.williams@edugroup.com', '+1-555-0102',
 'Education Group International', 'Director of IT', 'referral', 'contacted', 90, 'Education', 'USA', 'New York', 'NY',
 '456 Education Ave', '10001', 'https://edugroup.com', 8000000.00, 300,
 'Looking for integrated student management and online learning platform',
 'Referred by existing client. Budget approved. Ready to proceed.', 1, 1, 1, NOW() - INTERVAL 5 DAY),

('LEAD-20251029-0003', 'Michael', 'Chen', 'michael.chen@smartschool.edu', '+1-555-0103',
 'Smart School Academy', 'Principal', 'social_media', 'qualified', 95, 'Education', 'Canada', 'Toronto', 'ON',
 '789 Learning Blvd', 'M5H 2N2', 'https://smartschool.edu', 2000000.00, 75,
 'Expanding to 3 new campuses, needs scalable solution',
 'Decision maker. Scheduled demo for next Monday. Very interested in fee management module.', 1, 1, 1, NOW() - INTERVAL 8 DAY),

-- Medium Leads
('LEAD-20251029-0004', 'Emily', 'Johnson', 'emily.j@brightfuture.org', '+1-555-0104',
 'Bright Future Schools', 'Vice Principal', 'email_campaign', 'contacted', 65, 'Education', 'USA', 'Chicago', 'IL',
 '321 School Lane', '60601', 'https://brightfuture.org', 1500000.00, 50,
 'Interested in student attendance and examination modules',
 'Needs more information about pricing and implementation timeline', 1, 1, 1, NOW() - INTERVAL 3 DAY),

('LEAD-20251029-0005', 'David', 'Martinez', 'david.m@academypro.com', '+1-555-0105',
 'Academy Pro Institute', 'IT Manager', 'website', 'new', 55, 'Education', 'USA', 'Austin', 'TX',
 '654 Institute Dr', '73301', 'https://academypro.com', 1000000.00, 35,
 'Currently using spreadsheets, looking to upgrade',
 'Budget constraints. May need to wait until next quarter.', 1, 1, 1, NOW() - INTERVAL 1 DAY),

('LEAD-20251029-0006', 'Lisa', 'Brown', 'lisa.brown@knowledgecenter.edu', '+1-555-0106',
 'Knowledge Center', 'Administrator', 'cold_call', 'contacted', 70, 'Education', 'UK', 'London', null,
 '123 Learning St', 'SW1A 1AA', 'https://knowledgecenter.edu', 3000000.00, 100,
 'Interested in online class management and virtual learning tools',
 'International client. Needs to understand data privacy compliance.', 1, 1, 1, NOW() - INTERVAL 4 DAY),

-- Qualified Leads
('LEAD-20251029-0007', 'Robert', 'Taylor', 'robert.t@prestigeschool.com', '+1-555-0107',
 'Prestige School Network', 'Operations Director', 'event', 'qualified', 88, 'Education', 'USA', 'Boston', 'MA',
 '789 Excellence Ave', '02101', 'https://prestigeschool.com', 6000000.00, 200,
 'Chain of 5 schools looking for unified platform',
 'Met at education conference. Very impressed with features. Sending proposal this week.', 1, 1, 1, NOW() - INTERVAL 10 DAY),

('LEAD-20251029-0008', 'Jennifer', 'Garcia', 'jen.garcia@innovatedu.org', '+1-555-0108',
 'Innovate Education', 'Technology Lead', 'website', 'qualified', 82, 'Technology', 'USA', 'Seattle', 'WA',
 '456 Innovation Way', '98101', 'https://innovatedu.org', 4000000.00, 120,
 'EdTech startup looking for white-label solution',
 'Qualified lead. Technical evaluation in progress. Timeline: 2 months.', 1, 1, 1, NOW() - INTERVAL 12 DAY),

-- Lower Priority Leads
('LEAD-20251029-0009', 'James', 'Wilson', 'james.w@smallschool.edu', '+1-555-0109',
 'Small Town School', 'Principal', 'advertisement', 'new', 35, 'Education', 'USA', 'Portland', 'OR',
 '789 Main St', '97201', 'https://smallschool.edu', 500000.00, 15,
 'Small private school exploring options',
 'Limited budget. May not be good fit for enterprise solution.', 1, 1, 1, NOW() - INTERVAL 1 DAY),

('LEAD-20251029-0010', 'Patricia', 'Moore', 'patricia.m@learninglab.com', '+1-555-0110',
 'Learning Lab', 'Owner', 'referral', 'contacted', 45, 'Education', 'USA', 'Denver', 'CO',
 '321 Study Blvd', '80201', 'https://learninglab.com', 300000.00, 10,
 'Tutoring center interested in student management',
 'Exploring options. No immediate urgency. Follow up in 2 weeks.', 1, 1, 1, NOW() - INTERVAL 6 DAY),

-- Converted Lead
('LEAD-20251029-0011', 'Thomas', 'Davis', 'thomas.davis@successacademy.org', '+1-555-0111',
 'Success Academy', 'CEO', 'referral', 'converted', 100, 'Education', 'USA', 'Miami', 'FL',
 '123 Achievement Dr', '33101', 'https://successacademy.org', 10000000.00, 500,
 'Large education network - became our client',
 'Converted! Signed contract. Implementation starting next month.', 1, 1, 1, NOW() - INTERVAL 20 DAY),

-- Lost Leads
('LEAD-20251029-0012', 'Mary', 'Miller', 'mary.m@oldschool.edu', '+1-555-0112',
 'Old School Academy', 'Director', 'cold_call', 'lost', 30, 'Education', 'USA', 'Phoenix', 'AZ',
 '456 Tradition St', '85001', 'https://oldschool.edu', 800000.00, 25,
 'Not ready for digital transformation',
 'Lost. Prefer traditional paper-based system. Not interested at this time.', 1, 1, 1, NOW() - INTERVAL 15 DAY),

-- Unqualified Lead
('LEAD-20251029-0013', 'Christopher', 'Jones', 'chris.j@hometutor.com', '+1-555-0113',
 'Home Tutor Services', 'Freelancer', 'website', 'unqualified', 15, 'Education', 'USA', 'Las Vegas', 'NV',
 '789 Home Ave', '89101', 'https://hometutor.com', 50000.00, 1,
 'Individual tutor looking for solution',
 'Unqualified. Too small for our enterprise solution. Referred to lighter alternatives.', 1, 1, 1, NOW() - INTERVAL 7 DAY),

-- Recent Hot Leads
('LEAD-20251029-0014', 'Amanda', 'White', 'amanda.white@futureschool.org', '+1-555-0114',
 'Future School District', 'Superintendent', 'event', 'contacted', 92, 'Education', 'USA', 'Dallas', 'TX',
 '321 Future Pkwy', '75201', 'https://futureschool.org', 15000000.00, 800,
 'Large school district modernization project',
 'Excellent prospect. Government funding approved. Demo scheduled for tomorrow.', 1, 1, 1, NOW() - INTERVAL 1 HOUR),

('LEAD-20251029-0015', 'Daniel', 'Harris', 'daniel.h@globaluni.edu', '+1-555-0115',
 'Global University', 'IT Director', 'referral', 'new', 78, 'Education', 'USA', 'Philadelphia', 'PA',
 '654 Campus Dr', '19019', 'https://globaluni.edu', 25000000.00, 1200,
 'University expansion - needs comprehensive solution',
 'High priority. Large opportunity. RFP response due next week.', 1, 1, 1, NOW());

-- ===================================================================
-- INSERT SAMPLE ACCOUNTS (10 companies)
-- ===================================================================
INSERT INTO crm_accounts
(account_code, account_name, account_type, account_status, industry, website, 
 phone, email, annual_revenue, employees_count, 
 billing_address, billing_city, billing_state, billing_country, billing_zip_code,
 shipping_address, shipping_city, shipping_state, shipping_country, shipping_zip_code,
 description, notes, assigned_to, school_id, created_by, created_at)
VALUES
('ACC-20251029-0001', 'Education Group International', 'customer', 'active', 'Education', 
 'https://edugroup.com', '+1-555-0201', 'billing@edugroup.com', 8000000.00, 300,
 '456 Education Ave, Suite 100', 'New York', 'NY', 'USA', '10001',
 '456 Education Ave, Suite 100', 'New York', 'NY', 'USA', '10001',
 'Leading education provider with multiple schools', 
 'Premium customer. VIP support. Annual contract renewal in 6 months.', 1, 1, 1, NOW() - INTERVAL 60 DAY),

('ACC-20251029-0002', 'Smart School Academy', 'customer', 'active', 'Education',
 'https://smartschool.edu', '+1-555-0202', 'accounts@smartschool.edu', 2000000.00, 75,
 '789 Learning Blvd', 'Toronto', 'ON', 'Canada', 'M5H 2N2',
 '789 Learning Blvd', 'Toronto', 'ON', 'Canada', 'M5H 2N2',
 'Progressive school with modern teaching methods',
 'Expanding to 3 new campuses this year. High growth potential.', 1, 1, 1, NOW() - INTERVAL 45 DAY),

('ACC-20251029-0003', 'Success Academy', 'customer', 'active', 'Education',
 'https://successacademy.org', '+1-555-0203', 'finance@successacademy.org', 10000000.00, 500,
 '123 Achievement Dr', 'Miami', 'FL', 'USA', '33101',
 '123 Achievement Dr', 'Miami', 'FL', 'USA', '33101',
 'Large education network across multiple states',
 'Our largest customer. Implementation completed successfully. Very satisfied.', 1, 1, 1, NOW() - INTERVAL 30 DAY),

('ACC-20251029-0004', 'TechCorp Solutions', 'prospect', 'active', 'Technology',
 'https://techcorp.com', '+1-555-0204', 'info@techcorp.com', 5000000.00, 150,
 '123 Tech Street', 'San Francisco', 'CA', 'USA', '94102',
 '123 Tech Street', 'San Francisco', 'CA', 'USA', '94102',
 'Technology company interested in education solutions',
 'Hot prospect. Decision pending. Follow up scheduled.', 1, 1, 1, NOW() - INTERVAL 5 DAY),

('ACC-20251029-0005', 'Knowledge Center', 'customer', 'active', 'Education',
 'https://knowledgecenter.edu', '+44-20-1234-5678', 'admin@knowledgecenter.edu', 3000000.00, 100,
 '123 Learning St', 'London', null, 'UK', 'SW1A 1AA',
 '123 Learning St', 'London', null, 'UK', 'SW1A 1AA',
 'International education institution',
 'International client. Timezone: GMT. Contact via email preferred.', 1, 1, 1, NOW() - INTERVAL 20 DAY),

('ACC-20251029-0006', 'Prestige School Network', 'customer', 'active', 'Education',
 'https://prestigeschool.com', '+1-555-0206', 'contact@prestigeschool.com', 6000000.00, 200,
 '789 Excellence Ave', 'Boston', 'MA', 'USA', '02101',
 '789 Excellence Ave', 'Boston', 'MA', 'USA', '02101',
 'Premium school chain with 5 locations',
 'Recent customer. Onboarding in progress. Very engaged.', 1, 1, 1, NOW() - INTERVAL 15 DAY),

('ACC-20251029-0007', 'Bright Future Schools', 'prospect', 'active', 'Education',
 'https://brightfuture.org', '+1-555-0207', 'hello@brightfuture.org', 1500000.00, 50,
 '321 School Lane', 'Chicago', 'IL', 'USA', '60601',
 '321 School Lane', 'Chicago', 'IL', 'USA', '60601',
 'Growing school network exploring solutions',
 'Warm prospect. Evaluating multiple vendors. Price-sensitive.', 1, 1, 1, NOW() - INTERVAL 10 DAY),

('ACC-20251029-0008', 'Innovate Education', 'partner', 'active', 'Technology',
 'https://innovatedu.org', '+1-555-0208', 'partner@innovatedu.org', 4000000.00, 120,
 '456 Innovation Way', 'Seattle', 'WA', 'USA', '98101',
 '456 Innovation Way', 'Seattle', 'WA', 'USA', '98101',
 'EdTech partner providing complementary services',
 'Strategic partner. Referral agreement in place. Monthly sync meetings.', 1, 1, 1, NOW() - INTERVAL 90 DAY),

('ACC-20251029-0009', 'Academy Pro Institute', 'prospect', 'active', 'Education',
 'https://academypro.com', '+1-555-0209', 'info@academypro.com', 1000000.00, 35,
 '654 Institute Dr', 'Austin', 'TX', 'USA', '73301',
 '654 Institute Dr', 'Austin', 'TX', 'USA', '73301',
 'Mid-size institute upgrading systems',
 'Nurture lead. Budget availability next quarter. Stay in touch.', 1, 1, 1, NOW() - INTERVAL 7 DAY),

('ACC-20251029-0010', 'Future School District', 'prospect', 'active', 'Education',
 'https://futureschool.org', '+1-555-0210', 'superintendent@futureschool.org', 15000000.00, 800,
 '321 Future Pkwy', 'Dallas', 'TX', 'USA', '75201',
 '321 Future Pkwy', 'Dallas', 'TX', 'USA', '75201',
 'Large school district modernization initiative',
 'Major opportunity. Government funded. RFP in progress.', 1, 1, 1, NOW() - INTERVAL 2 DAY);

-- ===================================================================
-- INSERT SAMPLE CONTACTS (20 contacts linked to accounts)
-- ===================================================================
INSERT INTO crm_contacts
(contact_code, first_name, last_name, email, phone, mobile, job_title, department,
 account_id, contact_type, contact_status, birth_date, 
 address, city, state, country, zip_code,
 linkedin_url, twitter_handle, facebook_url,
 description, notes, assigned_to, lead_source, school_id, created_by, created_at)
VALUES
-- Education Group International Contacts
('CONT-20251029-0001', 'Sarah', 'Williams', 'sarah.williams@edugroup.com', '+1-555-0301', '+1-555-0302',
 'Director of IT', 'Technology', 1, 'customer', 'active', '1985-03-15',
 '456 Education Ave', 'New York', 'NY', 'USA', '10001',
 'https://linkedin.com/in/sarahwilliams', '@sarahw_tech', null,
 'Primary technical contact for implementation', 'Key decision maker. Very technical.', 1, 'referral', 1, 1, NOW() - INTERVAL 60 DAY),

('CONT-20251029-0002', 'Mark', 'Thompson', 'mark.t@edugroup.com', '+1-555-0303', '+1-555-0304',
 'VP of Operations', 'Operations', 1, 'customer', 'active', '1978-07-22',
 '456 Education Ave', 'New York', 'NY', 'USA', '10001',
 'https://linkedin.com/in/markthompson', null, null,
 'Oversees day-to-day operations', 'Send monthly reports. Prefers email communication.', 1, 'referral', 1, 1, NOW() - INTERVAL 60 DAY),

-- Smart School Academy Contacts
('CONT-20251029-0003', 'Michael', 'Chen', 'michael.chen@smartschool.edu', '+1-555-0305', '+1-555-0306',
 'Principal', 'Administration', 2, 'customer', 'active', '1980-11-08',
 '789 Learning Blvd', 'Toronto', 'ON', 'Canada', 'M5H 2N2',
 'https://linkedin.com/in/michaelchen', '@mchen_edu', null,
 'School principal and primary contact', 'Very responsive. Available 8am-5pm EST.', 1, 'social_media', 1, 1, NOW() - INTERVAL 45 DAY),

('CONT-20251029-0004', 'Lisa', 'Zhang', 'lisa.zhang@smartschool.edu', '+1-555-0307', '+1-555-0308',
 'Technology Coordinator', 'IT', 2, 'customer', 'active', '1988-04-12',
 '789 Learning Blvd', 'Toronto', 'ON', 'Canada', 'M5H 2N2',
 null, null, null,
 'Handles technical implementation', 'Technical expert. Prefers Slack communication.', 1, 'social_media', 1, 1, NOW() - INTERVAL 45 DAY),

-- Success Academy Contacts  
('CONT-20251029-0005', 'Thomas', 'Davis', 'thomas.davis@successacademy.org', '+1-555-0309', '+1-555-0310',
 'CEO', 'Executive', 3, 'customer', 'active', '1975-09-20',
 '123 Achievement Dr', 'Miami', 'FL', 'USA', '33101',
 'https://linkedin.com/in/thomasdavisceo', '@tdavis_success', null,
 'Chief Executive Officer', 'C-level contact. Schedule meetings 2 weeks in advance.', 1, 'referral', 1, 1, NOW() - INTERVAL 30 DAY),

('CONT-20251029-0006', 'Rachel', 'Martinez', 'rachel.m@successacademy.org', '+1-555-0311', '+1-555-0312',
 'Chief Technology Officer', 'Technology', 3, 'customer', 'active', '1982-06-14',
 '123 Achievement Dr', 'Miami', 'FL', 'USA', '33101',
 'https://linkedin.com/in/rachelmartinez', null, null,
 'CTO managing all tech initiatives', 'Tech savvy. Weekly sync calls on Fridays.', 1, 'referral', 1, 1, NOW() - INTERVAL 30 DAY),

('CONT-20251029-0007', 'Kevin', 'Brown', 'kevin.brown@successacademy.org', '+1-555-0313', '+1-555-0314',
 'Finance Director', 'Finance', 3, 'customer', 'active', '1979-12-05',
 '123 Achievement Dr', 'Miami', 'FL', 'USA', '33101',
 null, null, null,
 'Handles billing and contracts', 'Invoice approval. Send invoices to his assistant.', 1, 'referral', 1, 1, NOW() - INTERVAL 30 DAY),

-- TechCorp Solutions Contacts
('CONT-20251029-0008', 'John', 'Anderson', 'john.anderson@techcorp.com', '+1-555-0315', '+1-555-0316',
 'CTO', 'Technology', 4, 'prospect', 'active', '1983-02-28',
 '123 Tech Street', 'San Francisco', 'CA', 'USA', '94102',
 'https://linkedin.com/in/johnanderson', '@janderson_tech', null,
 'Evaluating education solutions', 'Hot prospect. Demo scheduled for next week.', 1, 'website', 1, 1, NOW() - INTERVAL 5 DAY),

-- Knowledge Center Contacts
('CONT-20251029-0009', 'Lisa', 'Brown', 'lisa.brown@knowledgecenter.edu', '+44-20-1234-5679', '+44-7700-900001',
 'Administrator', 'Administration', 5, 'customer', 'active', '1986-08-18',
 '123 Learning St', 'London', null, 'UK', 'SW1A 1AA',
 'https://linkedin.com/in/lisabrown', null, null,
 'Primary administrative contact', 'International client. GMT timezone.', 1, 'cold_call', 1, 1, NOW() - INTERVAL 20 DAY),

('CONT-20251029-0010', 'David', 'Wilson', 'david.w@knowledgecenter.edu', '+44-20-1234-5680', '+44-7700-900002',
 'IT Manager', 'IT', 5, 'customer', 'active', '1984-05-22',
 '123 Learning St', 'London', null, 'UK', 'SW1A 1AA',
 null, null, null,
 'Technical point of contact', 'Handles technical queries. Available via Teams.', 1, 'cold_call', 1, 1, NOW() - INTERVAL 20 DAY),

-- Additional contacts for other accounts
('CONT-20251029-0011', 'Robert', 'Taylor', 'robert.t@prestigeschool.com', '+1-555-0317', '+1-555-0318',
 'Operations Director', 'Operations', 6, 'customer', 'active', '1977-10-30',
 '789 Excellence Ave', 'Boston', 'MA', 'USA', '02101',
 'https://linkedin.com/in/roberttaylor', null, null,
 'Manages 5 school locations', 'Busy schedule. Best to email first.', 1, 'event', 1, 1, NOW() - INTERVAL 15 DAY),

('CONT-20251029-0012', 'Emily', 'Johnson', 'emily.j@brightfuture.org', '+1-555-0319', '+1-555-0320',
 'Vice Principal', 'Administration', 7, 'prospect', 'active', '1981-04-25',
 '321 School Lane', 'Chicago', 'IL', 'USA', '60601',
 null, null, null,
 'Evaluating student management systems', 'Needs detailed pricing. Follow up next week.', 1, 'email_campaign', 1, 1, NOW() - INTERVAL 10 DAY),

('CONT-20251029-0013', 'Jennifer', 'Garcia', 'jen.garcia@innovatedu.org', '+1-555-0321', '+1-555-0322',
 'Technology Lead', 'Technology', 8, 'partner', 'active', '1989-01-17',
 '456 Innovation Way', 'Seattle', 'WA', 'USA', '98101',
 'https://linkedin.com/in/jennifergarcia', '@jgarcia_edu', null,
 'Partner relationship manager', 'Strategic partner. Monthly partnership calls.', 1, 'website', 1, 1, NOW() - INTERVAL 90 DAY),

('CONT-20251029-0014', 'David', 'Martinez', 'david.m@academypro.com', '+1-555-0323', '+1-555-0324',
 'IT Manager', 'IT', 9, 'prospect', 'active', '1987-07-08',
 '654 Institute Dr', 'Austin', 'TX', 'USA', '73301',
 null, null, null,
 'Technology decision maker', 'Budget constraints. Revisit next quarter.', 1, 'website', 1, 1, NOW() - INTERVAL 7 DAY),

('CONT-20251029-0015', 'Amanda', 'White', 'amanda.white@futureschool.org', '+1-555-0325', '+1-555-0326',
 'Superintendent', 'Executive', 10, 'prospect', 'active', '1976-11-12',
 '321 Future Pkwy', 'Dallas', 'TX', 'USA', '75201',
 'https://linkedin.com/in/amandawhite', null, null,
 'District superintendent overseeing modernization', 'Major decision maker. RFP process.', 1, 'event', 1, 1, NOW() - INTERVAL 2 DAY),

-- Additional contacts without accounts (individuals)
('CONT-20251029-0016', 'Christopher', 'Lee', 'chris.lee@email.com', '+1-555-0327', '+1-555-0328',
 'Independent Consultant', null, null, 'other', 'active', '1985-09-03',
 '789 Consulting St', 'Portland', 'OR', 'USA', '97201',
 'https://linkedin.com/in/chrislee', null, null,
 'Education consultant and advisor', 'Provides referrals. Good relationship to maintain.', 1, 'referral', 1, 1, NOW() - INTERVAL 25 DAY),

('CONT-20251029-0017', 'Samantha', 'King', 'samantha.k@gmail.com', '+1-555-0329', '+1-555-0330',
 'Education Blogger', null, null, 'other', 'active', '1990-03-22',
 '123 Media Blvd', 'Los Angeles', 'CA', 'USA', '90001',
 'https://linkedin.com/in/samanthaking', '@sking_edu', 'https://facebook.com/samanthaking',
 'Influential education blogger', 'Could provide testimonials. Send product updates.', 1, 'social_media', 1, 1, NOW() - INTERVAL 40 DAY),

('CONT-20251029-0018', 'Daniel', 'Harris', 'daniel.h@globaluni.edu', '+1-555-0331', '+1-555-0332',
 'IT Director', 'Technology', null, 'prospect', 'active', '1982-12-15',
 '654 Campus Dr', 'Philadelphia', 'PA', 'USA', '19019',
 'https://linkedin.com/in/danielharris', null, null,
 'University IT director exploring solutions', 'Large opportunity. High priority. Demo tomorrow.', 1, 'referral', 1, 1, NOW()),

('CONT-20251029-0019', 'Michelle', 'Robinson', 'michelle.r@consultingfirm.com', '+1-555-0333', '+1-555-0334',
 'Senior Consultant', 'Consulting', null, 'partner', 'active', '1984-06-28',
 '321 Consulting Ave', 'Washington', 'DC', 'USA', '20001',
 'https://linkedin.com/in/michellerobinson', null, null,
 'Consulting firm partner who refers clients', 'Partner. Provides quality leads. Quarterly lunch meetings.', 1, 'referral', 1, 1, NOW() - INTERVAL 50 DAY),

('CONT-20251029-0020', 'Brian', 'Scott', 'brian.scott@techreview.com', '+1-555-0335', '+1-555-0336',
 'Technology Reviewer', 'Media', null, 'other', 'active', '1988-10-05',
 '456 Review St', 'San Jose', 'CA', 'USA', '95101',
 'https://linkedin.com/in/brianscott', '@bscott_tech', null,
 'Technology journalist covering EdTech', 'Media contact. Send press releases and updates.', 1, 'social_media', 1, 1, NOW() - INTERVAL 35 DAY);

-- ===================================================================
-- INSERT SAMPLE OPPORTUNITIES (12 opportunities in various stages)
-- ===================================================================
INSERT INTO crm_opportunities
(opportunity_code, opportunity_name, account_id, contact_id, amount, expected_revenue,
 stage, probability, expected_close_date, actual_close_date, lead_source, next_step,
 opportunity_type, description, notes, assigned_to, school_id, created_by, created_at)
VALUES
-- Closed Won
('OPP-20251029-0001', 'Education Group - Multi-Campus Implementation', 1, 1, 250000.00, 250000.00,
 'closed_won', 100, '2025-09-15', '2025-09-10', 'referral', 'Begin implementation',
 'new_business', 'Complete school management system for 3 campuses',
 'Successfully closed! Implementation starting November 1st. Customer very excited.', 1, 1, 1, NOW() - INTERVAL 60 DAY),

('OPP-20251029-0002', 'Smart School - Expansion Package', 2, 3, 150000.00, 150000.00,
 'closed_won', 100, '2025-10-01', '2025-09-28', 'social_media', 'Onboarding',
 'existing_business', 'Additional modules for 2 new campuses',
 'Closed! Upsell to existing customer. Strong relationship.', 1, 1, 1, NOW() - INTERVAL 45 DAY),

-- Negotiation Stage (Hot deals)
('OPP-20251029-0003', 'Success Academy - Enterprise License', 3, 5, 500000.00, 450000.00,
 'negotiation', 90, DATE_ADD(CURDATE(), INTERVAL 15 DAY), null, 'referral', 'Finalize contract terms',
 'new_business', 'Enterprise license for 10 school locations with premium support',
 'Contract in legal review. Pricing negotiations complete. Close date confirmed.', 1, 1, 1, NOW() - INTERVAL 30 DAY),

('OPP-20251029-0004', 'Prestige School Network - Full Suite', 6, 11, 300000.00, 270000.00,
 'negotiation', 85, DATE_ADD(CURDATE(), INTERVAL 10 DAY), null, 'event', 'Send final proposal',
 'new_business', 'Complete platform for 5 prestigious schools',
 'Very close to closing. Decision maker approved budget. Finalizing details.', 1, 1, 1, NOW() - INTERVAL 15 DAY),

-- Proposal Stage
('OPP-20251029-0005', 'TechCorp Solutions - Education Platform', 4, 8, 200000.00, 160000.00,
 'proposal', 60, DATE_ADD(CURDATE(), INTERVAL 30 DAY), null, 'website', 'Follow up on proposal',
 'new_business', 'Comprehensive education management solution',
 'Proposal submitted. Waiting for feedback. Scheduled follow-up call next week.', 1, 1, 1, NOW() - INTERVAL 5 DAY),

('OPP-20251029-0006', 'Knowledge Center - International Package', 5, 9, 180000.00, 140000.00,
 'proposal', 55, DATE_ADD(CURDATE(), INTERVAL 45 DAY), null, 'cold_call', 'Address compliance questions',
 'new_business', 'UK-compliant school management system',
 'Proposal under review. Some concerns about data privacy. Preparing compliance docs.', 1, 1, 1, NOW() - INTERVAL 20 DAY),

('OPP-20251029-0007', 'Future School District - District-Wide System', 10, 15, 750000.00, 600000.00,
 'proposal', 70, DATE_ADD(CURDATE(), INTERVAL 60 DAY), null, 'event', 'RFP response due next week',
 'new_business', 'District-wide student management system for 15 schools',
 'Major opportunity! RFP process. Strong competition but we have good relationship.', 1, 1, 1, NOW() - INTERVAL 2 DAY),

-- Qualification Stage
('OPP-20251029-0008', 'Bright Future Schools - Starter Package', 7, 12, 80000.00, 60000.00,
 'qualification', 40, DATE_ADD(CURDATE(), INTERVAL 60 DAY), null, 'email_campaign', 'Technical demo',
 'new_business', 'Basic modules for growing school network',
 'Qualified lead. Budget needs approval. Demo scheduled for next Tuesday.', 1, 1, 1, NOW() - INTERVAL 10 DAY),

('OPP-20251029-0009', 'Academy Pro - System Upgrade', 9, 14, 50000.00, 35000.00,
 'qualification', 35, DATE_ADD(CURDATE(), INTERVAL 90 DAY), null, 'website', 'Budget discussion',
 'new_business', 'Upgrade from spreadsheets to automated system',
 'Budget constraints. May need to wait for next fiscal year. Staying engaged.', 1, 1, 1, NOW() - INTERVAL 7 DAY),

-- Prospecting Stage
('OPP-20251029-0010', 'Global University - Campus Management', null, 18, 400000.00, 300000.00,
 'prospecting', 25, DATE_ADD(CURDATE(), INTERVAL 90 DAY), null, 'referral', 'Initial discovery call',
 'new_business', 'University-wide student and course management',
 'Early stage. Large opportunity. Need to understand requirements better.', 1, 1, 1, NOW()),

('OPP-20251029-0011', 'Innovate Education - White Label Partnership', 8, 13, 350000.00, 280000.00,
 'prospecting', 30, DATE_ADD(CURDATE(), INTERVAL 120 DAY), null, 'website', 'Partnership discussion',
 'new_business', 'White-label solution for EdTech startup',
 'Strategic opportunity. Exploring partnership model. Technical evaluation phase.', 1, 1, 1, NOW() - INTERVAL 12 DAY),

-- Closed Lost
('OPP-20251029-0012', 'Small Town School - Basic Package', null, null, 25000.00, 25000.00,
 'closed_lost', 0, '2025-10-01', '2025-10-05', 'advertisement', null,
 'new_business', 'Entry-level package for small school',
 'Lost to competitor. Price was main concern. Too expensive for their budget.', 1, 1, 1, NOW() - INTERVAL 10 DAY);

-- ===================================================================
-- INSERT SAMPLE ACTIVITIES (25 activities - tasks, calls, meetings)
-- ===================================================================
INSERT INTO crm_activities
(activity_type, subject, description, status, priority, due_date, completed_date,
 duration, location, related_to_type, related_to_id, assigned_to, 
 reminder_date, reminder_sent, notes, school_id, created_by, created_at)
VALUES
-- Overdue Tasks
('task', 'Follow up with TechCorp on proposal', 'Call John Anderson to discuss proposal feedback and next steps',
 'not_started', 'high', DATE_SUB(CURDATE(), INTERVAL 2 DAY), null, 30, null,
 'opportunity', 5, 1, DATE_SUB(NOW(), INTERVAL 2 DAY), 1, 'Overdue! Need to contact urgently.', 1, 1, NOW() - INTERVAL 5 DAY),

('task', 'Send contract to Prestige School', 'Prepare and send final contract documents for review',
 'in_progress', 'urgent', DATE_SUB(CURDATE(), INTERVAL 1 DAY), null, 60, null,
 'opportunity', 4, 1, DATE_SUB(NOW(), INTERVAL 1 DAY), 1, 'Working on final revisions.', 1, 1, NOW() - INTERVAL 15 DAY),

-- Today's Tasks
('task', 'Prepare demo for Future School District', 'Customize demo to show district-specific features',
 'in_progress', 'high', CURDATE(), null, 120, null,
 'opportunity', 7, 1, NOW(), 0, 'Demo is tomorrow. Must complete preparation today.', 1, 1, NOW() - INTERVAL 2 DAY),

('call', 'Call Sarah Williams - Education Group', 'Monthly check-in call with Director of IT',
 'not_started', 'normal', CURDATE(), null, 30, null,
 'contact', 1, 1, DATE_ADD(NOW(), INTERVAL 2 HOUR), 0, 'Scheduled for 2pm today.', 1, 1, NOW() - INTERVAL 1 DAY),

-- Upcoming Tasks This Week
('task', 'Send pricing to Bright Future Schools', 'Prepare detailed pricing breakdown with discount options',
 'not_started', 'normal', DATE_ADD(CURDATE(), INTERVAL 2 DAY), null, 45, null,
 'opportunity', 8, 1, DATE_ADD(NOW(), INTERVAL 2 DAY), 0, 'Emily requested detailed pricing.', 1, 1, NOW() - INTERVAL 10 DAY),

('meeting', 'Demo for Global University', 'Product demonstration for IT Director and evaluation team',
 'not_started', 'high', DATE_ADD(CURDATE(), INTERVAL 1 DAY), null, 90, 'Virtual - Zoom',
 'opportunity', 10, 1, DATE_ADD(NOW(), INTERVAL 1 DAY), 0, 'Confirmed. 10am EST. Send calendar invite.', 1, 1, NOW()),

('call', 'Follow-up call with Amanda White', 'Discuss RFP requirements and timeline',
 'not_started', 'high', DATE_ADD(CURDATE(), INTERVAL 3 DAY), null, 45, null,
 'lead', 14, 1, DATE_ADD(NOW(), INTERVAL 3 DAY), 0, 'Important prospect. Be well prepared.', 1, 1, NOW() - INTERVAL 1 HOUR),

('task', 'Prepare Success Academy implementation plan', 'Create detailed implementation timeline and milestones',
 'not_started', 'normal', DATE_ADD(CURDATE(), INTERVAL 4 DAY), null, 180, null,
 'opportunity', 3, 1, DATE_ADD(NOW(), INTERVAL 4 DAY), 0, 'Contract almost ready. Need implementation plan.', 1, 1, NOW() - INTERVAL 30 DAY),

('email', 'Send welcome email to new contacts', 'Send onboarding email to recently added contacts',
 'not_started', 'low', DATE_ADD(CURDATE(), INTERVAL 5 DAY), null, 30, null,
 null, null, 1, DATE_ADD(NOW(), INTERVAL 5 DAY), 0, 'Include product overview and contact info.', 1, 1, NOW() - INTERVAL 1 DAY),

-- Next Week Tasks
('meeting', 'Technical review with Smart School Academy', 'Review technical requirements for campus expansion',
 'not_started', 'normal', DATE_ADD(CURDATE(), INTERVAL 7 DAY), null, 60, 'Smart School Campus',
 'account', 2, 1, DATE_ADD(NOW(), INTERVAL 7 DAY), 0, 'Michael and Lisa attending. Bring technical specs.', 1, 1, NOW() - INTERVAL 45 DAY),

('task', 'Prepare quarterly report for Education Group', 'Compile usage statistics and success metrics',
 'not_started', 'normal', DATE_ADD(CURDATE(), INTERVAL 8 DAY), null, 120, null,
 'account', 1, 1, DATE_ADD(NOW(), INTERVAL 8 DAY), 0, 'Premium client. Quarterly business review.', 1, 1, NOW() - INTERVAL 60 DAY),

('call', 'Check in with Knowledge Center', 'International client monthly touchpoint',
 'not_started', 'low', DATE_ADD(CURDATE(), INTERVAL 10 DAY), null, 30, null,
 'account', 5, 1, DATE_ADD(NOW(), INTERVAL 10 DAY), 0, 'Schedule for their morning (GMT).', 1, 1, NOW() - INTERVAL 20 DAY),

('task', 'Research Academy Pro requirements', 'Gather detailed requirements for budget proposal',
 'not_started', 'low', DATE_ADD(CURDATE(), INTERVAL 12 DAY), null, 90, null,
 'opportunity', 9, 1, DATE_ADD(NOW(), INTERVAL 12 DAY), 0, 'Low priority. Budget not approved yet.', 1, 1, NOW() - INTERVAL 7 DAY),

-- Completed Tasks
('call', 'Discovery call with Prestige School Network', 'Initial discovery to understand requirements',
 'completed', 'normal', DATE_SUB(CURDATE(), INTERVAL 20 DAY), DATE_SUB(CURDATE(), INTERVAL 20 DAY), 45, null,
 'lead', 7, 1, null, 0, 'Excellent call. Identified key requirements. Ready to prepare proposal.', 1, 1, NOW() - INTERVAL 25 DAY),

('task', 'Send proposal to Education Group', 'Prepare and send comprehensive proposal',
 'completed', 'high', DATE_SUB(CURDATE(), INTERVAL 65 DAY), DATE_SUB(CURDATE(), INTERVAL 64 DAY), 120, null,
 'opportunity', 1, 1, null, 0, 'Proposal accepted! Moving to contract phase.', 1, 1, NOW() - INTERVAL 70 DAY),

('meeting', 'Contract signing - Smart School Academy', 'Final contract review and signing ceremony',
 'completed', 'high', DATE_SUB(CURDATE(), INTERVAL 50 DAY), DATE_SUB(CURDATE(), INTERVAL 50 DAY), 60, 'Smart School HQ',
 'opportunity', 2, 1, null, 0, 'Contract signed! Celebration lunch included.', 1, 1, NOW() - INTERVAL 52 DAY),

('email', 'Send implementation documents to Success Academy', 'Send onboarding materials and schedules',
 'completed', 'normal', DATE_SUB(CURDATE(), INTERVAL 35 DAY), DATE_SUB(CURDATE(), INTERVAL 35 DAY), 30, null,
 'account', 3, 1, null, 0, 'Documents sent and acknowledged.', 1, 1, NOW() - INTERVAL 36 DAY),

('task', 'Prepare demo for TechCorp', 'Customize demo for technology company',
 'completed', 'high', DATE_SUB(CURDATE(), INTERVAL 10 DAY), DATE_SUB(CURDATE(), INTERVAL 10 DAY), 90, null,
 'opportunity', 5, 1, null, 0, 'Demo went well. Waiting for feedback.', 1, 1, NOW() - INTERVAL 12 DAY),

('call', 'Introduction call with Future School District', 'Initial introduction and needs assessment',
 'completed', 'high', DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_SUB(CURDATE(), INTERVAL 5 DAY), 45, null,
 'lead', 14, 1, null, 0, 'Great first call. Invited to RFP process.', 1, 1, NOW() - INTERVAL 6 DAY),

('meeting', 'Kickoff meeting - Education Group Implementation', 'Project kickoff with implementation team',
 'completed', 'high', DATE_SUB(CURDATE(), INTERVAL 55 DAY), DATE_SUB(CURDATE(), INTERVAL 55 DAY), 120, 'Education Group HQ',
 'account', 1, 1, null, 0, 'Successful kickoff. Team aligned on timeline.', 1, 1, NOW() - INTERVAL 57 DAY),

-- Deferred Tasks
('task', 'Follow up with Small Town School', 'Check if budget situation has improved',
 'deferred', 'low', DATE_SUB(CURDATE(), INTERVAL 5 DAY), null, 30, null,
 'lead', 9, 1, null, 0, 'Deferred to next quarter. Budget not available now.', 1, 1, NOW() - INTERVAL 15 DAY),

('call', 'Reschedule call with Academy Pro', 'Postponed due to client request',
 'deferred', 'low', DATE_SUB(CURDATE(), INTERVAL 3 DAY), null, 30, null,
 'opportunity', 9, 1, null, 0, 'Client asked to reschedule. Will follow up next month.', 1, 1, NOW() - INTERVAL 8 DAY),

-- Waiting Status
('task', 'Await proposal feedback from Knowledge Center', 'Waiting for client to review proposal',
 'waiting', 'normal', DATE_ADD(CURDATE(), INTERVAL 5 DAY), null, null, null,
 'opportunity', 6, 1, null, 0, 'Proposal submitted. Waiting for their internal review (2 weeks).', 1, 1, NOW() - INTERVAL 20 DAY),

('task', 'Wait for legal review - Success Academy contract', 'Contract in legal department',
 'waiting', 'normal', DATE_ADD(CURDATE(), INTERVAL 7 DAY), null, null, null,
 'opportunity', 3, 1, null, 0, 'Our legal and their legal reviewing. Expected approval next week.', 1, 1, NOW() - INTERVAL 30 DAY),

-- Additional Tasks
('note', 'Meeting notes - Innovate Education partnership discussion', 
 'Discussed white-label partnership opportunities. They are interested in reselling our platform.',
 'completed', 'normal', DATE_SUB(CURDATE(), INTERVAL 15 DAY), DATE_SUB(CURDATE(), INTERVAL 15 DAY), 60, 'Innovate HQ',
 'opportunity', 11, 1, null, 0, 'Positive meeting. They will prepare business case for their board.', 1, 1, NOW() - INTERVAL 16 DAY);

-- ===================================================================
-- INSERT SAMPLE CASES (10 support cases)
-- ===================================================================
INSERT INTO crm_cases
(case_number, subject, description, case_type, case_status, priority,
 contact_id, account_id, assigned_to, escalated_to, opened_date, closed_date,
 resolution, resolution_time_hours, customer_satisfaction,
 school_id, created_by, created_at)
VALUES
-- Open/Active Cases
('CASE-20251029-0001', 'Login Issues - Multiple Users', 
 'Several users at Education Group reporting intermittent login failures',
 'problem', 'in_progress', 'high', 1, 1, 1, null, NOW() - INTERVAL 4 HOUR, null,
 null, null, null, 1, 1, NOW() - INTERVAL 4 HOUR),

('CASE-20251029-0002', 'Feature Request - Bulk Student Import',
 'Smart School Academy requests ability to import students from CSV file',
 'feature_request', 'new', 'normal', 3, 2, 1, null, NOW() - INTERVAL 2 HOUR, null,
 null, null, null, 1, 1, NOW() - INTERVAL 2 HOUR),

('CASE-20251029-0003', 'Report Generation Slow',
 'Success Academy reporting that fee reports take too long to generate',
 'problem', 'in_progress', 'normal', 6, 3, 1, null, NOW() - INTERVAL 1 DAY, null,
 null, null, null, 1, 1, NOW() - INTERVAL 1 DAY),

('CASE-20251029-0004', 'Training Session Request',
 'Prestige School Network requests additional training for new staff members',
 'question', 'new', 'low', 11, 6, 1, null, NOW() - INTERVAL 3 HOUR, null,
 null, null, null, 1, 1, NOW() - INTERVAL 3 HOUR),

('CASE-20251029-0005', 'Data Export Question',
 'Knowledge Center asking about GDPR-compliant data export process',
 'question', 'waiting_info', 'normal', 9, 5, 1, null, NOW() - INTERVAL 2 DAY, null,
 null, null, null, 1, 1, NOW() - INTERVAL 2 DAY),

('CASE-20251029-0006', 'Mobile App Not Syncing',
 'Education Group mobile app not syncing attendance data properly',
 'problem', 'escalated', 'critical', 2, 1, 1, 1, NOW() - INTERVAL 6 HOUR, null,
 null, null, null, 1, 1, NOW() - INTERVAL 6 HOUR),

-- Resolved Cases
('CASE-20251029-0007', 'Password Reset Issue',
 'Contact unable to reset password - email not being received',
 'problem', 'resolved', 'normal', 4, 2, 1, null, NOW() - INTERVAL 5 DAY, NOW() - INTERVAL 4 DAY,
 'Email was going to spam folder. Whitelist instructions sent to client. Issue resolved.',
 24.5, 5, 1, 1, NOW() - INTERVAL 5 DAY),

('CASE-20251029-0008', 'How to Generate Fee Reports',
 'Question about generating custom fee collection reports',
 'question', 'resolved', 'low', 7, 3, 1, null, NOW() - INTERVAL 10 DAY, NOW() - INTERVAL 9 DAY,
 'Provided step-by-step guide via email with screenshots. Client confirmed issue resolved.',
 18.0, 5, 1, 1, NOW() - INTERVAL 10 DAY),

-- Closed Cases
('CASE-20251029-0009', 'Feature Suggestion - Dashboard Widgets',
 'Suggestion to add customizable widgets to dashboard',
 'feature_request', 'closed', 'low', 5, 3, 1, null, NOW() - INTERVAL 20 DAY, NOW() - INTERVAL 15 DAY,
 'Feature request logged in product backlog for future consideration. Thanked customer for feedback.',
 120.0, 4, 1, 1, NOW() - INTERVAL 20 DAY),

('CASE-20251029-0010', 'Billing Inquiry',
 'Question about invoice charges and payment terms',
 'question', 'closed', 'normal', 1, 1, 1, null, NOW() - INTERVAL 30 DAY, NOW() - INTERVAL 29 DAY,
 'Billing clarification provided. Confirmed payment terms. Customer satisfied.',
 6.5, 5, 1, 1, NOW() - INTERVAL 30 DAY);

-- ===================================================================
-- VERIFICATION
-- ===================================================================
SELECT '=== SAMPLE DATA INSERTED SUCCESSFULLY ===' AS '';

SELECT 'Leads' as Entity, COUNT(*) as Count FROM crm_leads WHERE school_id = 1 AND is_deleted = 0
UNION ALL
SELECT 'Accounts', COUNT(*) FROM crm_accounts WHERE school_id = 1 AND is_deleted = 0
UNION ALL
SELECT 'Contacts', COUNT(*) FROM crm_contacts WHERE school_id = 1 AND is_deleted = 0
UNION ALL
SELECT 'Opportunities', COUNT(*) FROM crm_opportunities WHERE school_id = 1 AND is_deleted = 0
UNION ALL
SELECT 'Activities', COUNT(*) FROM crm_activities WHERE school_id = 1 AND is_deleted = 0
UNION ALL
SELECT 'Cases', COUNT(*) FROM crm_cases WHERE school_id = 1 AND is_deleted = 0;

SELECT '✅ All sample data inserted! Ready to test CRM system.' AS 'Status';

