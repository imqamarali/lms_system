-- =====================================================
-- RECRUITMENT MODULE - TEST DATA INSERTION
-- =====================================================
-- This script adds sample data to all recruitment tables
-- for testing the recruitment module functionality
-- =====================================================

-- Set variables for consistent data
SET @school_id = 1;
SET @session_id = 1;
SET @user_id = 1;

-- =====================================================
-- 1. RECRUITMENT VACANCIES - Test Job Postings
-- =====================================================

INSERT INTO recruitment_vacancies (
    designation_id, designation, subjects, no_of_posts, status, description, 
    school_id, session_id, created_by, created_at
) VALUES 
-- Mathematics Teacher
(1, 'Mathematics Teacher', 'Mathematics, Algebra, Geometry', 2, 'Active', 
 'We are looking for an experienced Mathematics teacher to join our team. The ideal candidate should have strong mathematical knowledge and excellent teaching skills.', 
 @school_id, @session_id, @user_id, NOW()),

-- English Teacher  
(2, 'English Teacher', 'English Literature, Grammar, Creative Writing', 1, 'Active',
 'Join our English department as a passionate English teacher. Experience in teaching literature and creative writing preferred.',
 @school_id, @session_id, @user_id, NOW()),

-- Science Teacher
(3, 'Science Teacher', 'Physics, Chemistry, Biology', 3, 'Active',
 'We need a qualified Science teacher who can teach Physics, Chemistry, and Biology to middle and high school students.',
 @school_id, @session_id, @user_id, NOW()),

-- Computer Science Teacher
(4, 'Computer Science Teacher', 'Programming, Web Development, Database Management', 1, 'Active',
 'Looking for a Computer Science teacher with programming experience. Knowledge of Python, Java, and web technologies required.',
 @school_id, @session_id, @user_id, NOW()),

-- Physical Education Teacher
(5, 'Physical Education Teacher', 'Sports, Fitness, Health Education', 1, 'Active',
 'Join our PE department to promote physical fitness and sports activities among students.',
 @school_id, @session_id, @user_id, NOW()),

-- History Teacher (Closed Position)
(6, 'History Teacher', 'World History, Geography, Social Studies', 1, 'Closed',
 'This position has been filled. Thank you for your interest.',
 @school_id, @session_id, @user_id, NOW());

-- =====================================================
-- 2. RECRUITMENT APPLICANTS - Test Candidate Profiles
-- =====================================================

INSERT INTO recruitment_applicants (
    vacancy_id, first_name, last_name, email, phone, address, date_of_birth, gender,
    qualification, experience_years, current_employer, expected_salary, 
    application_status, school_id, session_id, created_by, created_at
) VALUES 
-- Mathematics Teacher Applicants
(1, 'John', 'Smith', 'john.smith@email.com', '+1-555-0101', '123 Main St, City, State', '1985-03-15', 'Male',
 'M.Sc Mathematics, B.Ed', 5, 'ABC School', 45000, 'Pending', @school_id, @session_id, @user_id, NOW()),

(1, 'Sarah', 'Johnson', 'sarah.johnson@email.com', '+1-555-0102', '456 Oak Ave, City, State', '1988-07-22', 'Female',
 'M.A Mathematics, B.Ed', 3, 'XYZ Academy', 42000, 'Shortlisted', @school_id, @session_id, @user_id, NOW()),

(1, 'Michael', 'Brown', 'michael.brown@email.com', '+1-555-0103', '789 Pine Rd, City, State', '1982-11-08', 'Male',
 'Ph.D Mathematics, M.Ed', 8, 'Elite School', 50000, 'Selected', @school_id, @session_id, @user_id, NOW()),

-- English Teacher Applicants
(2, 'Emily', 'Davis', 'emily.davis@email.com', '+1-555-0104', '321 Elm St, City, State', '1990-05-12', 'Female',
 'M.A English Literature, B.Ed', 4, 'Creative School', 43000, 'Pending', @school_id, @session_id, @user_id, NOW()),

(2, 'David', 'Wilson', 'david.wilson@email.com', '+1-555-0105', '654 Maple Dr, City, State', '1987-09-30', 'Male',
 'M.A English, M.Ed', 6, 'Literary Academy', 46000, 'Rejected', @school_id, @session_id, @user_id, NOW()),

-- Science Teacher Applicants
(3, 'Lisa', 'Anderson', 'lisa.anderson@email.com', '+1-555-0106', '987 Cedar Ln, City, State', '1984-12-18', 'Female',
 'M.Sc Physics, B.Ed', 7, 'Science School', 48000, 'Shortlisted', @school_id, @session_id, @user_id, NOW()),

(3, 'Robert', 'Taylor', 'robert.taylor@email.com', '+1-555-0107', '147 Birch St, City, State', '1986-04-25', 'Male',
 'M.Sc Chemistry, M.Ed', 5, 'Chemistry Academy', 45000, 'Pending', @school_id, @session_id, @user_id, NOW()),

(3, 'Jennifer', 'Thomas', 'jennifer.thomas@email.com', '+1-555-0108', '258 Spruce Ave, City, State', '1989-08-14', 'Female',
 'M.Sc Biology, B.Ed', 3, 'Biology School', 42000, 'Shortlisted', @school_id, @session_id, @user_id, NOW()),

-- Computer Science Teacher Applicants
(4, 'Kevin', 'Jackson', 'kevin.jackson@email.com', '+1-555-0109', '369 Willow Rd, City, State', '1983-01-20', 'Male',
 'M.Sc Computer Science, B.Ed', 6, 'Tech Academy', 52000, 'Selected', @school_id, @session_id, @user_id, NOW()),

(4, 'Amanda', 'White', 'amanda.white@email.com', '+1-555-0110', '741 Poplar Dr, City, State', '1991-06-03', 'Female',
 'B.Sc Computer Science, M.Ed', 2, 'Digital School', 40000, 'Pending', @school_id, @session_id, @user_id, NOW()),

-- Physical Education Teacher Applicants
(5, 'Christopher', 'Harris', 'christopher.harris@email.com', '+1-555-0111', '852 Ash St, City, State', '1985-10-17', 'Male',
 'B.Sc Physical Education, B.Ed', 4, 'Sports Academy', 38000, 'Shortlisted', @school_id, @session_id, @user_id, NOW()),

(5, 'Michelle', 'Martin', 'michelle.martin@email.com', '+1-555-0112', '963 Hickory Ln, City, State', '1988-02-28', 'Female',
 'M.Sc Sports Science, B.Ed', 5, 'Fitness School', 41000, 'Pending', @school_id, @session_id, @user_id, NOW());

-- =====================================================
-- 3. RECRUITMENT DOCUMENTS - Test File Metadata
-- =====================================================

INSERT INTO recruitment_documents (
    applicant_id, document_type, file_name, file_path, file_size, 
    school_id, created_at
) VALUES 
-- Documents for John Smith (Applicant ID 1)
(1, 'Resume', 'john_smith_resume.pdf', '/uploads/recruitment/john_smith_resume.pdf', 245760, @school_id, NOW()),
(1, 'Certificate', 'john_smith_degree.pdf', '/uploads/recruitment/john_smith_degree.pdf', 512000, @school_id, NOW()),
(1, 'Certificate', 'john_smith_teaching.pdf', '/uploads/recruitment/john_smith_teaching.pdf', 189440, @school_id, NOW()),

-- Documents for Sarah Johnson (Applicant ID 2)
(2, 'Resume', 'sarah_johnson_resume.pdf', '/uploads/recruitment/sarah_johnson_resume.pdf', 298240, @school_id, NOW()),
(2, 'Certificate', 'sarah_johnson_degree.pdf', '/uploads/recruitment/sarah_johnson_degree.pdf', 456320, @school_id, NOW()),

-- Documents for Michael Brown (Applicant ID 3)
(3, 'Resume', 'michael_brown_resume.pdf', '/uploads/recruitment/michael_brown_resume.pdf', 312000, @school_id, NOW()),
(3, 'Certificate', 'michael_brown_phd.pdf', '/uploads/recruitment/michael_brown_phd.pdf', 678400, @school_id, NOW()),
(3, 'Certificate', 'michael_brown_med.pdf', '/uploads/recruitment/michael_brown_med.pdf', 234560, @school_id, NOW()),

-- Documents for Emily Davis (Applicant ID 4)
(4, 'Resume', 'emily_davis_resume.pdf', '/uploads/recruitment/emily_davis_resume.pdf', 267840, @school_id, NOW()),
(4, 'Certificate', 'emily_davis_degree.pdf', '/uploads/recruitment/emily_davis_degree.pdf', 389120, @school_id, NOW()),

-- Documents for Lisa Anderson (Applicant ID 6)
(6, 'Resume', 'lisa_anderson_resume.pdf', '/uploads/recruitment/lisa_anderson_resume.pdf', 289600, @school_id, NOW()),
(6, 'Certificate', 'lisa_anderson_degree.pdf', '/uploads/recruitment/lisa_anderson_degree.pdf', 445440, @school_id, NOW()),

-- Documents for Kevin Jackson (Applicant ID 9)
(9, 'Resume', 'kevin_jackson_resume.pdf', '/uploads/recruitment/kevin_jackson_resume.pdf', 334720, @school_id, NOW()),
(9, 'Certificate', 'kevin_jackson_degree.pdf', '/uploads/recruitment/kevin_jackson_degree.pdf', 567680, @school_id, NOW()),
(9, 'Certificate', 'kevin_jackson_certifications.pdf', '/uploads/recruitment/kevin_jackson_certifications.pdf', 123456, @school_id, NOW());

-- =====================================================
-- 4. RECRUITMENT SHORTLISTED - Test Shortlist Records
-- =====================================================

INSERT INTO recruitment_shortlisted (
    applicant_id, shortlisted_by, shortlisted_at, remarks, 
    school_id, created_at
) VALUES 
-- Shortlisted candidates
(2, @user_id, NOW(), 'Excellent mathematical background and teaching experience. Strong communication skills.', @school_id, NOW()),
(6, @user_id, NOW(), 'Outstanding physics knowledge and practical teaching approach. Good with students.', @school_id, NOW()),
(8, @user_id, NOW(), 'Strong biology background with innovative teaching methods. Recommended for interview.', @school_id, NOW()),
(11, @user_id, NOW(), 'Experienced PE teacher with sports coaching background. Great team player.', @school_id, NOW());

-- =====================================================
-- 5. RECRUITMENT INTERVIEWS - Test Interview Records
-- =====================================================

INSERT INTO recruitment_interviews (
    applicant_id, interview_date, interview_time, interview_mode, location, 
    panel_members, technical_score, communication_score, overall_score, 
    feedback, result, scheduled_by, school_id, created_at
) VALUES 
-- Completed Interviews
(3, '2024-01-15', '10:00:00', 'In-Person', 'Main Campus - Room 101', 
 'Dr. Principal, Ms. Math Head, Mr. HR Manager', 8.5, 9.0, 8.75, 
 'Excellent candidate with strong mathematical knowledge and teaching skills. Highly recommended for selection.', 
 'Selected', @user_id, @school_id, NOW()),

(9, '2024-01-18', '14:30:00', 'Online', 'Zoom Meeting Room', 
 'Dr. Principal, Mr. CS Head, Ms. Tech Coordinator', 9.0, 8.5, 8.75, 
 'Outstanding technical skills and modern teaching approach. Perfect fit for our computer science program.', 
 'Selected', @user_id, @school_id, NOW()),

(2, '2024-01-20', '11:00:00', 'In-Person', 'Main Campus - Room 102', 
 'Dr. Principal, Ms. Math Head', 7.5, 8.0, 7.75, 
 'Good candidate with solid mathematical background. Some areas for improvement in communication.', 
 'Pending', @user_id, @school_id, NOW()),

(6, '2024-01-22', '15:00:00', 'In-Person', 'Main Campus - Room 103', 
 'Dr. Principal, Mr. Science Head, Ms. Physics Teacher', 8.0, 8.5, 8.25, 
 'Strong physics knowledge and practical approach. Good potential for our science department.', 
 'Pending', @user_id, @school_id, NOW()),

(8, '2024-01-25', '09:30:00', 'Phone', 'Phone Interview', 
 'Dr. Principal, Ms. Biology Head', 7.0, 7.5, 7.25, 
 'Decent biology background but lacks some practical experience. Needs more development.', 
 'Rejected', @user_id, @school_id, NOW()),

(11, '2024-01-28', '13:00:00', 'In-Person', 'Sports Complex - Office', 
 'Dr. Principal, Mr. PE Head, Ms. Sports Coordinator', 8.5, 9.0, 8.75, 
 'Excellent sports background and coaching experience. Perfect for our PE department.', 
 'Selected', @user_id, @school_id, NOW());

-- =====================================================
-- 6. UPDATE APPLICANT STATUSES BASED ON INTERVIEWS
-- =====================================================

-- Update applicants who were selected
UPDATE recruitment_applicants 
SET application_status = 'Selected' 
WHERE applicant_id IN (3, 9, 11);

-- Update applicants who were rejected
UPDATE recruitment_applicants 
SET application_status = 'Rejected' 
WHERE applicant_id = 8;

-- =====================================================
-- 7. ADD SOME ACADEMIC AND EXPERIENCE DETAILS
-- =====================================================

-- Add academic details for some applicants
INSERT INTO recruitment_applicants_academic (
    applicant_id, degree, institution, year_of_passing, percentage, 
    school_id, created_at
) VALUES 
-- John Smith's academic details
(1, 'M.Sc Mathematics', 'University of Science', 2010, 85.5, @school_id, NOW()),
(1, 'B.Ed', 'Teachers College', 2012, 88.0, @school_id, NOW()),

-- Sarah Johnson's academic details  
(2, 'M.A Mathematics', 'State University', 2012, 82.3, @school_id, NOW()),
(2, 'B.Ed', 'Education College', 2014, 85.7, @school_id, NOW()),

-- Michael Brown's academic details
(3, 'Ph.D Mathematics', 'Research University', 2008, 92.1, @school_id, NOW()),
(3, 'M.Ed', 'Advanced Education', 2010, 89.5, @school_id, NOW()),

-- Kevin Jackson's academic details
(9, 'M.Sc Computer Science', 'Tech University', 2011, 87.8, @school_id, NOW()),
(9, 'B.Ed', 'Education Institute', 2013, 84.2, @school_id, NOW());

-- Add experience details for some applicants
INSERT INTO recruitment_applicants_experience (
    applicant_id, company_name, position, start_date, end_date, 
    responsibilities, school_id, created_at
) VALUES 
-- John Smith's experience
(1, 'ABC School', 'Mathematics Teacher', '2018-09-01', '2023-06-30', 
 'Taught mathematics to grades 9-12, developed curriculum, mentored students', @school_id, NOW()),

-- Sarah Johnson's experience
(2, 'XYZ Academy', 'Math Teacher', '2020-08-01', '2023-07-31', 
 'Taught algebra and geometry, organized math competitions, student counseling', @school_id, NOW()),

-- Michael Brown's experience
(3, 'Elite School', 'Senior Math Teacher', '2015-09-01', '2023-06-30', 
 'Head of Mathematics Department, curriculum development, teacher training', @school_id, NOW()),

-- Kevin Jackson's experience
(9, 'Tech Academy', 'Computer Science Teacher', '2017-09-01', '2023-06-30', 
 'Taught programming languages, web development, database management', @school_id, NOW());

-- =====================================================
-- SUMMARY OF TEST DATA CREATED
-- =====================================================

SELECT 'Test Data Insertion Complete!' as Status;

SELECT 
    'Vacancies' as Table_Name, 
    COUNT(*) as Records_Created 
FROM recruitment_vacancies 
WHERE school_id = @school_id

UNION ALL

SELECT 
    'Applicants' as Table_Name, 
    COUNT(*) as Records_Created 
FROM recruitment_applicants 
WHERE school_id = @school_id

UNION ALL

SELECT 
    'Documents' as Table_Name, 
    COUNT(*) as Records_Created 
FROM recruitment_documents 
WHERE school_id = @school_id

UNION ALL

SELECT 
    'Shortlisted' as Table_Name, 
    COUNT(*) as Records_Created 
FROM recruitment_shortlisted 
WHERE school_id = @school_id

UNION ALL

SELECT 
    'Interviews' as Table_Name, 
    COUNT(*) as Records_Created 
FROM recruitment_interviews 
WHERE school_id = @school_id

UNION ALL

SELECT 
    'Academic Records' as Table_Name, 
    COUNT(*) as Records_Created 
FROM recruitment_applicants_academic 
WHERE school_id = @school_id

UNION ALL

SELECT 
    'Experience Records' as Table_Name, 
    COUNT(*) as Records_Created 
FROM recruitment_applicants_experience 
WHERE school_id = @school_id;

-- =====================================================
-- END OF TEST DATA SCRIPT
-- =====================================================
