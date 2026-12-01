-- =============================================
-- Sample Campaign Data for Testing
-- =============================================

-- Insert sample campaigns
INSERT INTO `crm_campaigns` 
(`campaign_code`, `campaign_name`, `campaign_type`, `campaign_status`, `start_date`, `end_date`, `budget`, `actual_cost`, `expected_revenue`, `actual_revenue`, `target_audience`, `description`, `objectives`, `assigned_to`, `school_id`, `created_by`) 
VALUES
('CAMP-20251029-0001', 'Spring Enrollment Drive 2025', 'email', 'active', '2025-01-01', '2025-03-31', 5000.00, 3200.00, 25000.00, 18500.00, 'Parents with children age 5-10', 'Comprehensive email campaign to promote spring enrollment with early bird discounts and referral incentives.', 'Increase enrollment by 30%, Generate 200 qualified leads, Achieve 15% conversion rate', 1, 1, 1),

('CAMP-20251029-0002', 'Summer Workshop Series', 'webinar', 'planning', '2025-06-01', '2025-08-31', 3000.00, NULL, 15000.00, NULL, 'Existing students and parents', 'Series of interactive online webinars covering Quran memorization techniques, Arabic language basics, and Islamic studies fundamentals.', 'Engage 150+ participants per session, Increase retention rate by 20%, Build community engagement', 1, 1, 1),

('CAMP-20251029-0003', 'Referral Program Launch', 'email', 'active', '2025-02-01', '2025-12-31', 2000.00, 800.00, 10000.00, 4200.00, 'Current students and parents', 'Launch comprehensive referral program offering rewards for successful student referrals. Email campaign with monthly updates and success stories.', 'Generate 50+ new student referrals, Increase word-of-mouth marketing, Build brand advocates', 1, 1, 1),

('CAMP-20251029-0004', 'Ramadan Special Campaign', 'social', 'completed', '2024-03-01', '2024-04-30', 1500.00, 1200.00, 8000.00, 9500.00, 'Muslim community and families', 'Social media campaign during Ramadan offering special packages for Quran learning, Taraweeh prayers guide, and Islamic educational content.', 'Reach 10,000+ people on social media, Convert 100 new students, Build brand awareness', 1, 1, 1),

('CAMP-20251029-0005', 'Back to School Islamic Studies', 'email', 'paused', '2024-08-15', '2024-09-30', 2500.00, 1000.00, 12000.00, NULL, 'Parents preparing children for new school year', 'Email campaign targeting parents who want to enroll their children in Islamic studies alongside regular schooling.', 'Enroll 80 new students, Promote after-school programs, Highlight qualified teachers', 1, 1, 1),

('CAMP-20251029-0006', 'Weekend Islamic Classes Promotion', 'event', 'active', '2025-01-15', '2025-03-15', 4000.00, 2500.00, 18000.00, 12000.00, 'Working parents and busy families', 'Promote flexible weekend classes for families with busy schedules. Includes open house events and trial sessions.', 'Attract 100+ families to open house, Convert 40 new enrollments, Showcase facility and teachers', 1, 1, 1),

('CAMP-20251029-0007', 'Online Quran Memorization Challenge', 'webinar', 'planning', '2025-05-01', '2025-06-30', 1000.00, NULL, 5000.00, NULL, 'Students aged 8-15 years', '60-day online Quran memorization challenge with daily webinars, progress tracking, and certificates for completion.', 'Engage 200+ students, Complete 5 Juz collectively, Create viral social media content', 1, 1, 1),

('CAMP-20251029-0008', 'Teacher Appreciation Campaign', 'social', 'completed', '2024-10-01', '2024-10-15', 500.00, 450.00, 2000.00, 2800.00, 'Parents and community members', 'Social media campaign highlighting qualified teachers and their dedication. Video testimonials and success stories.', 'Build trust in teaching quality, Increase brand credibility, Generate positive reviews', 1, 1, 1),

('CAMP-20251029-0009', 'New Year New Skills - Arabic Course', 'email', 'planning', '2025-01-01', '2025-02-28', 3500.00, NULL, 20000.00, NULL, 'Adults wanting to learn Arabic', 'Email marketing campaign for adult Arabic language courses. Focus on business professionals and those planning Umrah/Hajj.', 'Enroll 60 adults in Arabic courses, Create corporate partnerships, Build adult learning segment', 1, 1, 1),

('CAMP-20251029-0010', 'Eid Gift Campaign', 'sms', 'completed', '2024-06-10', '2024-06-20', 800.00, 750.00, 5000.00, 6200.00, 'All current and past students', 'SMS campaign offering Eid discounts and gift certificates for enrolling siblings or friends during Eid celebration.', 'Increase student referrals by 25%, Re-engage inactive students, Build festive community spirit', 1, 1, 1),

('CAMP-20251029-0011', 'Virtual Open House Series', 'webinar', 'active', '2025-02-01', '2025-03-31', 2000.00, 800.00, 10000.00, 5500.00, 'Prospective students and parents worldwide', 'Monthly virtual open house sessions showcasing curriculum, meeting teachers, campus tour, and Q&A sessions.', 'Host 8 successful sessions, Generate 150 qualified leads, Convert 25% to enrollments', 1, 1, 1),

('CAMP-20251029-0012', 'Tajweed Mastery Course Launch', 'email', 'cancelled', '2024-09-01', '2024-12-31', 2500.00, 500.00, 15000.00, NULL, 'Intermediate Quran students', 'Specialized email campaign for advanced Tajweed courses targeting students who have completed basic Quran reading.', 'Enroll 50 students in Tajweed program, Position as premium offering, Build advanced learning track', 1, 1, 1);

-- Insert some sample campaign members (leads associated with campaigns)
INSERT INTO `crm_campaign_members` 
(`campaign_id`, `member_type`, `member_entity_id`, `member_status`, `response_date`, `conversion_status`, `school_id`)
SELECT 
    c.campaign_id,
    'lead',
    l.lead_id,
    CASE 
        WHEN RAND() > 0.7 THEN 'responded'
        WHEN RAND() > 0.5 THEN 'opened'
        WHEN RAND() > 0.3 THEN 'clicked'
        ELSE 'sent'
    END,
    CASE WHEN RAND() > 0.6 THEN DATE_ADD(c.start_date, INTERVAL FLOOR(RAND() * 30) DAY) ELSE NULL END,
    CASE 
        WHEN RAND() > 0.8 THEN 'converted'
        WHEN RAND() > 0.6 THEN 'opportunity_created'
        ELSE 'not_converted'
    END,
    c.school_id
FROM crm_campaigns c
CROSS JOIN crm_leads l
WHERE c.campaign_status = 'active' 
AND l.is_deleted = 0
AND RAND() > 0.5
LIMIT 50;

-- Update campaign statistics based on members
UPDATE crm_campaigns c
SET 
    total_leads = (SELECT COUNT(*) FROM crm_campaign_members WHERE campaign_id = c.campaign_id AND member_type = 'lead'),
    total_responses = (SELECT COUNT(*) FROM crm_campaign_members WHERE campaign_id = c.campaign_id AND member_status IN ('responded', 'clicked')),
    conversion_rate = (
        SELECT CASE 
            WHEN COUNT(*) > 0 THEN 
                (COUNT(CASE WHEN conversion_status IN ('converted', 'won') THEN 1 END) * 100.0 / COUNT(*))
            ELSE 0 
        END
        FROM crm_campaign_members 
        WHERE campaign_id = c.campaign_id
    ),
    roi = CASE 
        WHEN c.actual_cost > 0 AND c.actual_revenue > 0 THEN 
            ((c.actual_revenue - c.actual_cost) / c.actual_cost * 100)
        ELSE 0
    END
WHERE c.campaign_id IN (SELECT DISTINCT campaign_id FROM crm_campaign_members);

-- =============================================
-- Summary
-- =============================================
SELECT 
    COUNT(*) as 'Total Campaigns Created',
    SUM(CASE WHEN campaign_status = 'active' THEN 1 ELSE 0 END) as 'Active Campaigns',
    SUM(CASE WHEN campaign_status = 'completed' THEN 1 ELSE 0 END) as 'Completed Campaigns',
    SUM(CASE WHEN campaign_status = 'planning' THEN 1 ELSE 0 END) as 'Planning Campaigns',
    SUM(budget) as 'Total Budget Allocated',
    SUM(actual_revenue) as 'Total Revenue Generated'
FROM crm_campaigns;

SELECT 'Sample campaigns created successfully!' as Status;

