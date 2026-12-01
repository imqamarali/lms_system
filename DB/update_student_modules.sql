-- Update Student Modules to Active for Navbar Display
-- This script activates essential student modules for the top navbar

UPDATE `modules` SET `active` = 1 WHERE `type` = 2 AND `id` IN (
    97,  -- Dashboard
    98,  -- My Profile
    99,  -- Fees
    100, -- Online Course
    101, -- Zoom Classes
    102, -- Gmeet Classes
    103, -- Class Timetable
    104, -- Syllabus
    106, -- Online Exam
    110, -- My Attendance
    111, -- Exams
    112, -- Notice Board
    113, -- Teachers Reviews
    114  -- Library Visit
);

-- Update order_by for better organization in navbar
UPDATE `modules` SET `order_by` = 1 WHERE `id` = 97;   -- Dashboard (first)
UPDATE `modules` SET `order_by` = 2 WHERE `id` = 98;   -- My Profile
UPDATE `modules` SET `order_by` = 3 WHERE `id` = 112;  -- Notice Board
UPDATE `modules` SET `order_by` = 4 WHERE `id` = 103;  -- Class Timetable
UPDATE `modules` SET `order_by` = 5 WHERE `id` = 110; -- My Attendance
UPDATE `modules` SET `order_by` = 6 WHERE `id` = 111;  -- Exams
UPDATE `modules` SET `order_by` = 7 WHERE `id` = 106;  -- Online Exam
UPDATE `modules` SET `order_by` = 8 WHERE `id` = 99;   -- Fees
UPDATE `modules` SET `order_by` = 9 WHERE `id` = 100;   -- Online Course
UPDATE `modules` SET `order_by` = 10 WHERE `id` = 101;  -- Zoom Classes
UPDATE `modules` SET `order_by` = 11 WHERE `id` = 102; -- Gmeet Classes
UPDATE `modules` SET `order_by` = 12 WHERE `id` = 104;  -- Syllabus
UPDATE `modules` SET `order_by` = 13 WHERE `id` = 113; -- Teachers Reviews
UPDATE `modules` SET `order_by` = 14 WHERE `id` = 114; -- Library Visit

-- Fix route format for apply leave (Yii2 uses hyphens, not underscores)
UPDATE `modules` SET `link` = 'student/apply-leave' WHERE `id` = 107 AND `link` = 'student/apply_leave';

-- Update Dashboard link to use student controller
UPDATE `modules` SET `link` = 'student/dashboard' WHERE `id` = 97 AND `link` = 'site/student';

