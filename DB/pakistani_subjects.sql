-- =====================================================
-- Pakistani Academic Subjects
-- Complete curriculum from Nursery to Class 12
-- =====================================================

-- Clear existing subjects (optional - comment out if you want to keep existing)
-- TRUNCATE TABLE subjects;

-- =====================================================
-- PRIMARY LEVEL SUBJECTS (Nursery to Class 5)
-- =====================================================

-- Core Subjects
INSERT INTO subjects (id, subject_name, subject_code, description, session_id, school_id) VALUES
(9, 'English', 'ENG-01', 'English Language and Literature', 1, 1),
(10, 'Urdu', 'URD-01', 'Urdu Language and Literature', 1, 1),
(11, 'Mathematics', 'MATH-01', 'Mathematics and Arithmetic', 1, 1),
(12, 'General Science', 'SCI-01', 'General Science for Primary Classes', 1, 1),
(13, 'Islamiyat', 'ISL-01', 'Islamic Studies', 1, 1),
(14, 'Social Studies', 'SS-01', 'Social Studies and Pakistan Studies', 1, 1),

-- Additional Primary Subjects
(15, 'Computer Studies', 'CS-01', 'Basic Computer Studies', 1, 1),
(16, 'Drawing & Art', 'ART-01', 'Art and Drawing', 1, 1),
(17, 'Handwriting', 'HW-01', 'Handwriting Practice', 1, 1),
(18, 'General Knowledge', 'GK-01', 'General Knowledge', 1, 1);

-- =====================================================
-- MIDDLE LEVEL SUBJECTS (Class 6-8)
-- =====================================================

INSERT INTO subjects (id, subject_name, subject_code, description, session_id, school_id) VALUES
(19, 'English (Middle)', 'ENG-02', 'English Language for Middle Classes', 1, 1),
(20, 'Urdu (Middle)', 'URD-02', 'Urdu Language for Middle Classes', 1, 1),
(21, 'Mathematics (Middle)', 'MATH-02', 'Mathematics for Class 6-8', 1, 1),
(22, 'Science (Middle)', 'SCI-02', 'General Science for Class 6-8', 1, 1),
(23, 'Islamiyat (Middle)', 'ISL-02', 'Islamic Studies for Class 6-8', 1, 1),
(24, 'Pakistan Studies', 'PS-01', 'Pakistan Studies', 1, 1),
(25, 'Computer Science (Middle)', 'CS-02', 'Computer Science for Class 6-8', 1, 1);

-- =====================================================
-- SECONDARY LEVEL SUBJECTS (Class 9-10) - Matric
-- =====================================================

INSERT INTO subjects (id, subject_name, subject_code, description, session_id, school_id) VALUES
-- Compulsory Subjects
(26, 'English (Matric)', 'ENG-SSC', 'English for Class 9-10', 1, 1),
(27, 'Urdu (Matric)', 'URD-SSC', 'Urdu for Class 9-10', 1, 1),
(28, 'Islamiyat (Matric)', 'ISL-SSC', 'Islamiyat for Class 9-10', 1, 1),
(29, 'Pakistan Studies (Matric)', 'PS-SSC', 'Pakistan Studies for Class 9-10', 1, 1),

-- Science Group
(30, 'Physics (Matric)', 'PHY-SSC', 'Physics for Class 9-10', 1, 1),
(31, 'Chemistry (Matric)', 'CHEM-SSC', 'Chemistry for Class 9-10', 1, 1),
(32, 'Biology (Matric)', 'BIO-SSC', 'Biology for Class 9-10', 1, 1),
(33, 'Mathematics (Matric)', 'MATH-SSC', 'Mathematics for Class 9-10', 1, 1),

-- Arts/Humanities Subjects
(34, 'Geography', 'GEO-SSC', 'Geography', 1, 1),
(35, 'History', 'HIST-SSC', 'History', 1, 1),
(36, 'Economics', 'ECO-SSC', 'Economics', 1, 1),
(37, 'Civics', 'CIV-SSC', 'Civics', 1, 1),

-- Technical Subjects
(38, 'Computer Science (Matric)', 'CS-SSC', 'Computer Science for Class 9-10', 1, 1),
(39, 'Home Economics', 'HE-SSC', 'Home Economics', 1, 1);

-- =====================================================
-- HIGHER SECONDARY LEVEL (Class 11-12) - FSc/FA/ICS/I.Com
-- =====================================================

-- ============ PRE-MEDICAL (FSc Pre-Medical) ============
INSERT INTO subjects (id, subject_name, subject_code, description, session_id, school_id) VALUES
(40, 'English (FSc)', 'ENG-HSSC', 'English for Class 11-12', 1, 1),
(41, 'Urdu (FSc)', 'URD-HSSC', 'Urdu for Class 11-12', 1, 1),
(42, 'Islamiyat (FSc)', 'ISL-HSSC', 'Islamiyat for Class 11-12', 1, 1),
(43, 'Pakistan Studies (FSc)', 'PS-HSSC', 'Pakistan Studies for Class 11-12', 1, 1),
(44, 'Physics (FSc)', 'PHY-HSSC', 'Physics for Class 11-12', 1, 1),
(45, 'Chemistry (FSc)', 'CHEM-HSSC', 'Chemistry for Class 11-12', 1, 1),
(46, 'Biology (FSc)', 'BIO-HSSC', 'Biology for Class 11-12', 1, 1);

-- ============ PRE-ENGINEERING (FSc Pre-Engineering) ============
INSERT INTO subjects (id, subject_name, subject_code, description, session_id, school_id) VALUES
(47, 'Mathematics (FSc)', 'MATH-HSSC', 'Mathematics for Class 11-12', 1, 1);

-- ============ COMPUTER SCIENCE GROUP (ICS) ============
INSERT INTO subjects (id, subject_name, subject_code, description, session_id, school_id) VALUES
(48, 'Computer Science (ICS)', 'CS-ICS', 'Computer Science for ICS', 1, 1),
(49, 'Statistics', 'STAT-ICS', 'Statistics', 1, 1),
(50, 'Economics (ICS)', 'ECO-ICS', 'Economics for ICS', 1, 1);

-- ============ COMMERCE GROUP (I.Com) ============
INSERT INTO subjects (id, subject_name, subject_code, description, session_id, school_id) VALUES
(51, 'Accounting & Auditing', 'ACC-ICOM', 'Accounting and Auditing', 1, 1),
(52, 'Business Mathematics', 'BMATH-ICOM', 'Business Mathematics', 1, 1),
(53, 'Banking', 'BANK-ICOM', 'Banking', 1, 1),
(54, 'Commerce', 'COM-ICOM', 'Commerce', 1, 1),
(55, 'Economics (I.Com)', 'ECO-ICOM', 'Economics for I.Com', 1, 1),
(56, 'Statistics (I.Com)', 'STAT-ICOM', 'Statistics for I.Com', 1, 1),
(57, 'Business Law', 'BLAW-ICOM', 'Business Law', 1, 1);

-- ============ HUMANITIES/ARTS (FA) ============
INSERT INTO subjects (id, subject_name, subject_code, description, session_id, school_id) VALUES
(58, 'English (FA)', 'ENG-FA', 'English for FA', 1, 1),
(59, 'Urdu (FA)', 'URD-FA', 'Urdu for FA', 1, 1),
(60, 'Islamic Studies (FA)', 'ISL-FA', 'Islamic Studies for FA', 1, 1),
(61, 'Pakistan Studies (FA)', 'PS-FA', 'Pakistan Studies for FA', 1, 1),
(62, 'Education', 'EDU-FA', 'Education', 1, 1),
(63, 'Psychology', 'PSY-FA', 'Psychology', 1, 1),
(64, 'Sociology', 'SOC-FA', 'Sociology', 1, 1),
(65, 'Philosophy', 'PHIL-FA', 'Philosophy', 1, 1),
(66, 'Fine Arts', 'FA-ART', 'Fine Arts', 1, 1);

-- =====================================================
-- ADDITIONAL COMMON SUBJECTS
-- =====================================================

INSERT INTO subjects (id, subject_name, subject_code, description, session_id, school_id) VALUES
(67, 'Physical Education', 'PE-01', 'Physical Education and Sports', 1, 1),
(68, 'Arabic', 'ARB-01', 'Arabic Language', 1, 1),
(69, 'Nazra Quran', 'NAZ-01', 'Nazra Quran', 1, 1),
(70, 'Hifz Quran', 'HIZ-01', 'Hifz Quran', 1, 1),
(71, 'Tajweed', 'TAJ-01', 'Tajweed', 1, 1),
(72, 'Sindhi', 'SIN-01', 'Sindhi Language', 1, 1),
(73, 'Punjabi', 'PUN-01', 'Punjabi Language', 1, 1),
(74, 'Pashto', 'PAS-01', 'Pashto Language', 1, 1),
(75, 'Balochi', 'BAL-01', 'Balochi Language', 1, 1),
(76, 'Library Science', 'LIB-01', 'Library Science', 1, 1),
(77, 'Health & Hygiene', 'HH-01', 'Health and Hygiene', 1, 1),
(78, 'Moral Studies', 'MOR-01', 'Moral and Ethical Studies', 1, 1);

-- =====================================================
-- TECHNICAL & VOCATIONAL SUBJECTS
-- =====================================================

INSERT INTO subjects (id, subject_name, subject_code, description, session_id, school_id) VALUES
(79, 'Electrical Technology', 'ET-01', 'Electrical Technology', 1, 1),
(80, 'Mechanical Technology', 'MT-01', 'Mechanical Technology', 1, 1),
(81, 'Civil Technology', 'CT-01', 'Civil Technology', 1, 1),
(82, 'Agricultural Science', 'AGR-01', 'Agricultural Science', 1, 1),
(83, 'Food & Nutrition', 'FN-01', 'Food and Nutrition', 1, 1),
(84, 'Textile & Clothing', 'TC-01', 'Textile and Clothing', 1, 1),
(85, 'Graphic Design', 'GD-01', 'Graphic Design', 1, 1),
(86, 'Web Development', 'WD-01', 'Web Development', 1, 1),
(87, 'Programming', 'PROG-01', 'Programming Languages', 1, 1),
(88, 'Database Management', 'DB-01', 'Database Management', 1, 1);

-- =====================================================
-- O/A LEVEL SUBJECTS (Cambridge System)
-- =====================================================

INSERT INTO subjects (id, subject_name, subject_code, description, session_id, school_id) VALUES
(89, 'English Language (O Level)', 'EL-OL', 'English Language O Level', 1, 1),
(90, 'Mathematics (O Level)', 'M-OL', 'Mathematics O Level', 1, 1),
(91, 'Physics (O Level)', 'PHY-OL', 'Physics O Level', 1, 1),
(92, 'Chemistry (O Level)', 'CHEM-OL', 'Chemistry O Level', 1, 1),
(93, 'Biology (O Level)', 'BIO-OL', 'Biology O Level', 1, 1),
(94, 'Computer Science (O Level)', 'CS-OL', 'Computer Science O Level', 1, 1),
(95, 'Business Studies', 'BS-OL', 'Business Studies O Level', 1, 1),
(96, 'Accounting (O Level)', 'ACC-OL', 'Accounting O Level', 1, 1),
(97, 'Economics (O Level)', 'ECO-OL', 'Economics O Level', 1, 1),
(98, 'English Literature', 'LIT-OL', 'English Literature', 1, 1),
(99, 'Urdu (O Level)', 'URD-OL', 'Urdu O Level', 1, 1),
(100, 'Islamiyat (O Level)', 'ISL-OL', 'Islamiyat O Level', 1, 1),
(101, 'Pakistan Studies (O Level)', 'PS-OL', 'Pakistan Studies O Level', 1, 1);

-- A Level Subjects
INSERT INTO subjects (id, subject_name, subject_code, description, session_id, school_id) VALUES
(102, 'Mathematics (A Level)', 'M-AL', 'Mathematics A Level', 1, 1),
(103, 'Physics (A Level)', 'PHY-AL', 'Physics A Level', 1, 1),
(104, 'Chemistry (A Level)', 'CHEM-AL', 'Chemistry A Level', 1, 1),
(105, 'Biology (A Level)', 'BIO-AL', 'Biology A Level', 1, 1),
(106, 'Computer Science (A Level)', 'CS-AL', 'Computer Science A Level', 1, 1),
(107, 'Accounting (A Level)', 'ACC-AL', 'Accounting A Level', 1, 1),
(108, 'Economics (A Level)', 'ECO-AL', 'Economics A Level', 1, 1);

-- =====================================================
-- SUMMARY
-- =====================================================
-- Total Subjects: 100
-- IDs Range: 9 to 108
-- Primary: 10 subjects (IDs 9-18)
-- Middle: 7 subjects (IDs 19-25)
-- Matric (9-10): 14 subjects (IDs 26-39)
-- FSc/FA/ICS/I.Com (11-12): 27 subjects (IDs 40-66)
-- Additional/Common: 12 subjects (IDs 67-78)
-- Technical/Vocational: 10 subjects (IDs 79-88)
-- O/A Levels: 20 subjects (IDs 89-108)
-- =====================================================

-- Query to check inserted subjects
SELECT COUNT(*) as total_subjects FROM subjects WHERE id BETWEEN 9 AND 108;

-- Query to see all subjects
SELECT id, subject_name, subject_code FROM subjects WHERE id BETWEEN 9 AND 108 ORDER BY id;

-- Query to see subjects by level
SELECT 
    CASE 
        WHEN id BETWEEN 9 AND 18 THEN 'Primary Level'
        WHEN id BETWEEN 19 AND 25 THEN 'Middle Level'
        WHEN id BETWEEN 26 AND 39 THEN 'Secondary (Matric)'
        WHEN id BETWEEN 40 AND 66 THEN 'Higher Secondary (FSc/FA/ICS/I.Com)'
        WHEN id BETWEEN 67 AND 78 THEN 'Additional Common'
        WHEN id BETWEEN 79 AND 88 THEN 'Technical/Vocational'
        WHEN id BETWEEN 89 AND 108 THEN 'O/A Level'
    END as level,
    COUNT(*) as subject_count
FROM subjects
WHERE id BETWEEN 9 AND 108
GROUP BY level
ORDER BY MIN(id);

