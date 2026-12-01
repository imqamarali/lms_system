-- =====================================================
-- RECRUITMENT MODULE - CORRECTED TEST DATA INSERTION
-- =====================================================
-- This script adds sample data to all recruitment tables
-- for testing the recruitment module functionality
-- Based on actual table structure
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
    vacancy_id, first_name, last_name, email, phone, gender, dob, address,
    qualification, institution, passing_year, grade, experience_years, 
    last_organization, last_designation, certifications, application_status,
    school_id, session_id, created_by, created_at
) VALUES 
-- Mathematics Teacher Applicants
(1, 'John', 'Smith', 'john.smith@email.com', '+1-555-0101', 'Male', '1985-03-15', '123 Main St, City, State',
 'M.Sc Mathematics, B.Ed', 'University of Science', 2010, 'A+', 5.00, 
 'ABC School', 'Mathematics Teacher', 'Teaching Certificate, Math Olympiad Judge', 'Pending', 
 @school_id, @session_id, @user_id, NOW()),

(1, 'Sarah', 'Johnson', 'sarah.johnson@email.com', '+1-555-0102', 'Female', '1988-07-22', '456 Oak Ave, City, State',
 'M.A Mathematics, B.Ed', 'State University', 2012, 'A', 3.00, 
 'XYZ Academy', 'Math Teacher', 'Teaching License, Curriculum Development', 'Shortlisted', 
 @school_id, @session_id, @user_id, NOW()),

(1, 'Michael', 'Brown', 'michael.brown@email.com', '+1-555-0103', 'Male', '1982-11-08', '789 Pine Rd, City, State',
 'Ph.D Mathematics, M.Ed', 'Research University', 2008, 'A+', 8.00, 
 'Elite School', 'Senior Math Teacher', 'Ph.D in Mathematics, Teaching Excellence Award', 'Selected', 
 @school_id, @session_id, @user_id, NOW()),

-- English Teacher Applicants
(2, 'Emily', 'Davis', 'emily.davis@email.com', '+1-555-0104', 'Female', '1990-05-12', '321 Elm St, City, State',
 'M.A English Literature, B.Ed', 'Literature College', 2014, 'A', 4.00, 
 'Creative School', 'English Teacher', 'Creative Writing Certificate, Drama Club Advisor', 'Pending', 
 @school_id, @session_id, @user_id, NOW()),

(2, 'David', 'Wilson', 'david.wilson@email.com', '+1-555-0105', 'Male', '1987-09-30', '654 Maple Dr, City, State',
 'M.A English, M.Ed', 'Language Institute', 2011, 'B+', 6.00, 
 'Literary Academy', 'English Teacher', 'TESOL Certificate, Debate Coach', 'Rejected', 
 @school_id, @session_id, @user_id, NOW()),

-- Science Teacher Applicants
(3, 'Lisa', 'Anderson', 'lisa.anderson@email.com', '+1-555-0106', 'Female', '1984-12-18', '987 Cedar Ln, City, State',
 'M.Sc Physics, B.Ed', 'Physics University', 2009, 'A+', 7.00, 
 'Science School', 'Physics Teacher', 'Physics Teaching Certificate, Science Fair Coordinator', 'Shortlisted', 
 @school_id, @session_id, @user_id, NOW()),

(3, 'Robert', 'Taylor', 'robert.taylor@email.com', '+1-555-0107', 'Male', '1986-04-25', '147 Birch St, City, State',
 'M.Sc Chemistry, M.Ed', 'Chemistry College', 2010, 'A', 5.00, 
 'Chemistry Academy', 'Chemistry Teacher', 'Chemistry Teaching License, Lab Safety Certificate', 'Pending', 
 @school_id, @session_id, @user_id, NOW()),

(3, 'Jennifer', 'Thomas', 'jennifer.thomas@email.com', '+1-555-0108', 'Female', '1989-08-14', '258 Spruce Ave, City, State',
 'M.Sc Biology, B.Ed', 'Biology Institute', 2013, 'A', 3.00, 
 'Biology School', 'Biology Teacher', 'Biology Teaching Certificate, Environmental Science', 'Shortlisted', 
 @school_id, @session_id, @user_id, NOW()),

-- Computer Science Teacher Applicants
(4, 'Kevin', 'Jackson', 'kevin.jackson@email.com', '+1-555-0109', 'Male', '1983-01-20', '369 Willow Rd, City, State',
 'M.Sc Computer Science, B.Ed', 'Tech University', 2011, 'A+', 6.00, 
 'Tech Academy', 'CS Teacher', 'Java Certification, Python Certification, Web Development', 'Selected', 
 @school_id, @session_id, @user_id, NOW()),

(4, 'Amanda', 'White', 'amanda.white@email.com', '+1-555-0110', 'Female', '1991-06-03', '741 Poplar Dr, City, State',
 'B.Sc Computer Science, M.Ed', 'Computer Institute', 2015, 'A', 2.00, 
 'Digital School', 'CS Teacher', 'Programming Certificate, Database Management', 'Pending', 
 @school_id, @session_id, @user_id, NOW()),

-- Physical Education Teacher Applicants
(5, 'Christopher', 'Harris', 'christopher.harris@email.com', '+1-555-0111', 'Male', '1985-10-17', '852 Ash St, City, State',
 'B.Sc Physical Education, B.Ed', 'Sports University', 2010, 'A', 4.00, 
 'Sports Academy', 'PE Teacher', 'Sports Coaching Certificate, First Aid Certificate', 'Shortlisted', 
 @school_id, @session_id, @user_id, NOW()),

(5, 'Michelle', 'Martin', 'michelle.martin@email.com', '+1-555-0112', 'Female', '1988-02-28', '963 Hickory Ln, City, State',
 'M.Sc Sports Science, B.Ed', 'Fitness Institute', 2012, 'A+', 5.00, 
 'Fitness School', 'PE Teacher', 'Fitness Training Certificate, Yoga Instructor', 'Pending', 
 @school_id, @session_id, @user_id, NOW());

-- =====================================================
-- 3. RECRUITMENT DOCUMENTS - Test File Metadata
-- =====================================================

INSERT INTO recruitment_documents (
    applicant_id, document_type, file_name, file_path, school_id, uploaded_at
) VALUES 
-- Documents for John Smith (Applicant ID 1)
(1, 'Resume', 'john_smith_resume.pdf', '/uploads/recruitment/john_smith_resume.pdf', @school_id, NOW()),
(1, 'Certificate', 'john_smith_degree.pdf', '/uploads/recruitment/john_smith_degree.pdf', @school_id, NOW()),
(1, 'Certificate', 'john_smith_teaching.pdf', '/uploads/recruitment/john_smith_teaching.pdf', @school_id, NOW()),

-- Documents for Sarah Johnson (Applicant ID 2)
(2, 'Resume', 'sarah_johnson_resume.pdf', '/uploads/recruitment/sarah_johnson_resume.pdf', @school_id, NOW()),
(2, 'Certificate', 'sarah_johnson_degree.pdf', '/uploads/recruitment/sarah_johnson_degree.pdf', @school_id, NOW()),

-- Documents for Michael Brown (Applicant ID 3)
(3, 'Resume', 'michael_brown_resume.pdf', '/uploads/recruitment/michael_brown_resume.pdf', @school_id, NOW()),
(3, 'Certificate', 'michael_brown_phd.pdf', '/uploads/recruitment/michael_brown_phd.pdf', @school_id, NOW()),
(3, 'Certificate', 'michael_brown_med.pdf', '/uploads/recruitment/michael_brown_med.pdf', @school_id, NOW()),

-- Documents for Emily Davis (Applicant ID 4)
(4, 'Resume', 'emily_davis_resume.pdf', '/uploads/recruitment/emily_davis_resume.pdf', @school_id, NOW()),
(4, 'Certificate', 'emily_davis_degree.pdf', '/uploads/recruitment/emily_davis_degree.pdf', @school_id, NOW()),

-- Documents for Lisa Anderson (Applicant ID 6)
(6, 'Resume', 'lisa_anderson_resume.pdf', '/uploads/recruitment/lisa_anderson_resume.pdf', @school_id, NOW()),
(6, 'Certificate', 'lisa_anderson_degree.pdf', '/uploads/recruitment/lisa_anderson_degree.pdf', @school_id, NOW()),

-- Documents for Kevin Jackson (Applicant ID 9)
(9, 'Resume', 'kevin_jackson_resume.pdf', '/uploads/recruitment/kevin_jackson_resume.pdf', @school_id, NOW()),
(9, 'Certificate', 'kevin_jackson_degree.pdf', '/uploads/recruitment/kevin_jackson_degree.pdf', @school_id, NOW()),
(9, 'Certificate', 'kevin_jackson_certifications.pdf', '/uploads/recruitment/kevin_jackson_certifications.pdf', @school_id, NOW());

-- =====================================================
-- 4. RECRUITMENT SHORTLISTED - Test Shortlist Records
-- =====================================================

INSERT INTO recruitment_shortlisted (
    applicant_id, shortlisted_by, shortlisted_at, remarks, 
    school_id, session_id
) VALUES 
-- Shortlisted candidates
(2, @user_id, NOW(), 'Excellent mathematical background and teaching experience. Strong communication skills.', @school_id, @session_id),
(6, @user_id, NOW(), 'Outstanding physics knowledge and practical teaching approach. Good with students.', @school_id, @session_id),
(8, @user_id, NOW(), 'Strong biology background with innovative teaching methods. Recommended for interview.', @school_id, @session_id),
(11, @user_id, NOW(), 'Experienced PE teacher with sports coaching background. Great team player.', @school_id, @session_id);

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
WHERE school_id = @school_id;

-- =====================================================
-- END OF CORRECTED TEST DATA SCRIPT
-- =====================================================
