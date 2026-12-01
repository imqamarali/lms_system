-- =====================================================
-- Complete Print Design System Setup
-- =====================================================
-- This file sets up the complete print design functionality
-- for students and documentation system
-- Uses JSON canvas format with elements
-- =====================================================

-- 1. Create print_designs table
-- =====================================================
CREATE TABLE IF NOT EXISTS `print_designs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text,
  `design_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'JSON canvas data with elements',
  `thumbnail` longtext DEFAULT NULL COMMENT 'Base64 encoded thumbnail image',
  `school_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `school_id` (`school_id`),
  KEY `session_id` (`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2. Create documentations table
-- =====================================================
CREATE TABLE IF NOT EXISTS `documentations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `doc_type` varchar(100) DEFAULT NULL COMMENT 'Technical Proposal, Financial Proposal, MOU, Letter, Email, etc.',
  `applied_from` varchar(255) DEFAULT NULL COMMENT 'Source/Origin of document',
  `description` text,
  `file` varchar(255) NOT NULL,
  `print_design_id` int(11) DEFAULT NULL COMMENT 'FK to print_designs table',
  `school_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `school_id` (`school_id`),
  KEY `session_id` (`session_id`),
  KEY `print_design_id` (`print_design_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Sample Print Design Templates for Students (JSON Canvas Format)
-- =====================================================

-- Sample 1: Student ID Card Template
INSERT INTO `print_designs` (`title`, `description`, `design_data`, `school_id`, `session_id`, `created_by`)
SELECT 
    'Student ID Card Template',
    'Modern student ID card design',
    '{
      "canvas": {
        "width": "210mm",
        "height": "297mm",
        "backgroundColor": "#ffffff"
      },
      "elements": [
        {
          "type": "text",
          "html": "<div style=\"text-align: center; font-size: 28px; font-weight: bold; color: #337ab7; margin-bottom: 10px;\">STUDENT ID CARD</div>",
          "css": {
            "position": "absolute",
            "top": "50px",
            "left": "50px",
            "width": "calc(100% - 100px)"
          }
        },
        {
          "type": "text",
          "html": "<div style=\"font-size: 18px; font-weight: bold; margin-bottom: 8px;\"><strong>Name:</strong> {{student_name}}</div>",
          "css": {
            "position": "absolute",
            "top": "120px",
            "left": "50px",
            "width": "calc(100% - 100px)"
          }
        },
        {
          "type": "text",
          "html": "<div style=\"font-size: 16px; margin-bottom: 8px;\"><strong>Admission No:</strong> {{admission_no}}</div>",
          "css": {
            "position": "absolute",
            "top": "160px",
            "left": "50px",
            "width": "calc(100% - 100px)"
          }
        },
        {
          "type": "text",
          "html": "<div style=\"font-size: 16px; margin-bottom: 8px;\"><strong>Class:</strong> {{class}}</div>",
          "css": {
            "position": "absolute",
            "top": "200px",
            "left": "50px",
            "width": "calc(100% - 100px)"
          }
        },
        {
          "type": "text",
          "html": "<div style=\"font-size: 16px; margin-bottom: 8px;\"><strong>Roll No:</strong> {{roll_no}}</div>",
          "css": {
            "position": "absolute",
            "top": "240px",
            "left": "50px",
            "width": "calc(100% - 100px)"
          }
        },
        {
          "type": "text",
          "html": "<div style=\"font-size: 14px; color: #666; margin-top: 20px;\">Valid for Current Academic Session</div>",
          "css": {
            "position": "absolute",
            "top": "300px",
            "left": "50px",
            "width": "calc(100% - 100px)",
            "text-align": "center"
          }
        }
      ]
    }',
    1,
    1,
    1
ON DUPLICATE KEY UPDATE design_data = VALUES(design_data);

-- Sample 2: Student Profile Template  
INSERT INTO `print_designs` (`title`, `description`, `design_data`, `school_id`, `session_id`, `created_by`)
SELECT 
    'Student Profile Template',
    'Complete student profile with all details',
    '{
      "canvas": {
        "width": "210mm",
        "height": "297mm",
        "backgroundColor": "#ffffff"
      },
      "elements": [
        {
          "type": "text",
          "html": "<div style=\"text-align: center; font-size: 32px; font-weight: bold; color: #1a237e; border-bottom: 3px solid #337ab7; padding-bottom: 15px;\">STUDENT PROFILE</div>",
          "css": {
            "position": "absolute",
            "top": "30px",
            "left": "40px",
            "width": "calc(100% - 80px)"
          }
        },
        {
          "type": "text",
          "html": "<div style=\"background: #f8f9fa; padding: 15px; border-radius: 5px;\"><h3 style=\"color: #337ab7; margin-bottom: 10px;\">Personal Information</h3><table style=\"width: 100%; border-collapse: collapse;\"><tr><td style=\"padding: 8px; width: 40%; border-bottom: 1px solid #ddd;\"><strong>Full Name:</strong></td><td style=\"padding: 8px; border-bottom: 1px solid #ddd;\">{{student_name}}</td></tr><tr><td style=\"padding: 8px; border-bottom: 1px solid #ddd;\"><strong>Admission No:</strong></td><td style=\"padding: 8px; border-bottom: 1px solid #ddd;\">{{admission_no}}</td></tr><tr><td style=\"padding: 8px; border-bottom: 1px solid #ddd;\"><strong>Roll No:</strong></td><td style=\"padding: 8px; border-bottom: 1px solid #ddd;\">{{roll_no}}</td></tr><tr><td style=\"padding: 8px; border-bottom: 1px solid #ddd;\"><strong>Gender:</strong></td><td style=\"padding: 8px; border-bottom: 1px solid #ddd;\">{{gender}}</td></tr><tr><td style=\"padding: 8px;\"><strong>Date of Birth:</strong></td><td style=\"padding: 8px;\">{{dob}}</td></tr></table></div>",
          "css": {
            "position": "absolute",
            "top": "100px",
            "left": "40px",
            "width": "calc(100% - 80px)"
          }
        },
        {
          "type": "text",
          "html": "<div style=\"background: #f8f9fa; padding: 15px; border-radius: 5px; margin-top: 20px;\"><h3 style=\"color: #337ab7; margin-bottom: 10px;\">Academic Information</h3><table style=\"width: 100%; border-collapse: collapse;\"><tr><td style=\"padding: 8px; width: 40%; border-bottom: 1px solid #ddd;\"><strong>Class:</strong></td><td style=\"padding: 8px; border-bottom: 1px solid #ddd;\">{{class}}</td></tr></table></div>",
          "css": {
            "position": "absolute",
            "top": "380px",
            "left": "40px",
            "width": "calc(100% - 80px)"
          }
        },
        {
          "type": "text",
          "html": "<div style=\"background: #f8f9fa; padding: 15px; border-radius: 5px; margin-top: 20px;\"><h3 style=\"color: #337ab7; margin-bottom: 10px;\">Parent Information</h3><table style=\"width: 100%; border-collapse: collapse;\"><tr><td style=\"padding: 8px; width: 40%; border-bottom: 1px solid #ddd;\"><strong>Father Name:</strong></td><td style=\"padding: 8px; border-bottom: 1px solid #ddd;\">{{father_name}}</td></tr><tr><td style=\"padding: 8px; border-bottom: 1px solid #ddd;\"><strong>Mother Name:</strong></td><td style=\"padding: 8px; border-bottom: 1px solid #ddd;\">{{mother_name}}</td></tr><tr><td style=\"padding: 8px; border-bottom: 1px solid #ddd;\"><strong>Mobile:</strong></td><td style=\"padding: 8px; border-bottom: 1px solid #ddd;\">{{mobile_number}}</td></tr><tr><td style=\"padding: 8px;\"><strong>Email:</strong></td><td style=\"padding: 8px;\">{{email}}</td></tr></table></div>",
          "css": {
            "position": "absolute",
            "top": "480px",
            "left": "40px",
            "width": "calc(100% - 80px)"
          }
        },
        {
          "type": "text",
          "html": "<div style=\"text-align: right; font-size: 12px; color: #666; margin-top: 30px;\">Generated on: {{current_date}} at {{current_time}}</div>",
          "css": {
            "position": "absolute",
            "bottom": "40px",
            "right": "40px",
            "width": "calc(100% - 80px)"
          }
        }
      ]
    }',
    1,
    1,
    1
ON DUPLICATE KEY UPDATE design_data = VALUES(design_data);

-- Sample 3: Admission Certificate Template
INSERT INTO `print_designs` (`title`, `description`, `design_data`, `school_id`, `session_id`, `created_by`)
SELECT 
    'Admission Certificate',
    'Student admission certificate template',
    '{
      "canvas": {
        "width": "210mm",
        "height": "297mm",
        "backgroundColor": "#ffffff"
      },
      "elements": [
        {
          "type": "text",
          "html": "<div style=\"text-align: center; font-size: 36px; font-weight: bold; color: #1a237e; margin-bottom: 10px;\">ADMISSION CERTIFICATE</div>",
          "css": {
            "position": "absolute",
            "top": "80px",
            "left": "40px",
            "width": "calc(100% - 80px)"
          }
        },
        {
          "type": "text",
          "html": "<div style=\"text-align: center; font-size: 18px; margin: 30px 0;\">This is to certify that</div>",
          "css": {
            "position": "absolute",
            "top": "160px",
            "left": "40px",
            "width": "calc(100% - 80px)"
          }
        },
        {
          "type": "text",
          "html": "<div style=\"text-align: center; font-size: 28px; font-weight: bold; color: #337ab7; margin: 20px 0;\">{{student_name}}</div>",
          "css": {
            "position": "absolute",
            "top": "220px",
            "left": "40px",
            "width": "calc(100% - 80px)"
          }
        },
        {
          "type": "text",
          "html": "<div style=\"text-align: center; font-size: 16px;\"><p>Admission No: <strong>{{admission_no}}</strong></p><p>Class: <strong>{{class}}</strong></p><p>Father Name: <strong>{{father_name}}</strong></p></div>",
          "css": {
            "position": "absolute",
            "top": "300px",
            "left": "40px",
            "width": "calc(100% - 80px)"
          }
        },
        {
          "type": "text",
          "html": "<div style=\"text-align: center; font-size: 16px; margin-top: 30px;\">has been granted admission to our institution</div>",
          "css": {
            "position": "absolute",
            "top": "420px",
            "left": "40px",
            "width": "calc(100% - 80px)"
          }
        },
        {
          "type": "text",
          "html": "<div style=\"display: flex; justify-content: space-between; margin-top: 60px;\"><div style=\"text-align: center;\"><div style=\"border-top: 2px solid #333; width: 150px; margin: 0 auto;\"></div><p style=\"margin-top: 10px;\">Principal</p></div><div style=\"text-align: center;\"><div style=\"border-top: 2px solid #333; width: 150px; margin: 0 auto;\"></div><p style=\"margin-top: 10px;\">Class Teacher</p></div></div>",
          "css": {
            "position": "absolute",
            "bottom": "100px",
            "left": "100px",
            "width": "calc(100% - 200px)"
          }
        },
        {
          "type": "text",
          "html": "<div style=\"text-align: center; font-size: 14px; color: #666;\">Date: {{current_date}}</div>",
          "css": {
            "position": "absolute",
            "bottom": "40px",
            "left": "40px",
            "width": "calc(100% - 80px)"
          }
        }
      ]
    }',
    1,
    1,
    1
ON DUPLICATE KEY UPDATE design_data = VALUES(design_data);

-- Sample 4: Report Card Header Template
INSERT INTO `print_designs` (`title`, `description`, `design_data`, `school_id`, `session_id`, `created_by`)
SELECT 
    'Report Card Header',
    'Report card header with student information',
    '{
      "canvas": {
        "width": "210mm",
        "height": "297mm",
        "backgroundColor": "#ffffff"
      },
      "elements": [
        {
          "type": "text",
          "html": "<div style=\"text-align: center; font-size: 32px; font-weight: bold; color: #1a237e; border-bottom: 3px solid #333; padding-bottom: 15px;\">PROGRESS REPORT</div>",
          "css": {
            "position": "absolute",
            "top": "30px",
            "left": "40px",
            "width": "calc(100% - 80px)"
          }
        },
        {
          "type": "text",
          "html": "<div style=\"background: #e8f4f8; padding: 20px; border-radius: 8px; border-left: 5px solid #337ab7;\"><table style=\"width: 100%; border-collapse: collapse;\"><tr><td style=\"padding: 8px; width: 30%;\"><strong>Student Name:</strong></td><td style=\"padding: 8px;\">{{student_name}}</td></tr><tr><td style=\"padding: 8px;\"><strong>Admission No:</strong></td><td style=\"padding: 8px;\">{{admission_no}}</td></tr><tr><td style=\"padding: 8px;\"><strong>Class:</strong></td><td style=\"padding: 8px;\">{{class}}</td></tr><tr><td style=\"padding: 8px;\"><strong>Roll No:</strong></td><td style=\"padding: 8px;\">{{roll_no}}</td></tr><tr><td style=\"padding: 8px;\"><strong>Father Name:</strong></td><td style=\"padding: 8px;\">{{father_name}}</td></tr></table></div>",
          "css": {
            "position": "absolute",
            "top": "120px",
            "left": "40px",
            "width": "calc(100% - 80px)"
          }
        },
        {
          "type": "text",
          "html": "<div style=\"text-align: center; font-size: 14px; color: #666; margin-top: 30px;\">--- Subject wise marks will appear below this section ---</div>",
          "css": {
            "position": "absolute",
            "top": "420px",
            "left": "40px",
            "width": "calc(100% - 80px)"
          }
        }
      ]
    }',
    1,
    1,
    1
ON DUPLICATE KEY UPDATE design_data = VALUES(design_data);

-- 4. Create sample documents in documentation library
-- =====================================================

-- Sample Document 1: Student ID Card Document
INSERT INTO `documentations` (`title`, `doc_type`, `description`, `file`, `print_design_id`, `school_id`, `session_id`, `created_by`)
SELECT 
    'Student ID Card',
    'Letter',
    'Student identification card for printing',
    'student_id_card.pdf',
    (SELECT id FROM print_designs WHERE title = 'Student ID Card Template' AND school_id = 1 LIMIT 1),
    1,
    1,
    1
ON DUPLICATE KEY UPDATE print_design_id = VALUES(print_design_id);

-- Sample Document 2: Student Profile
INSERT INTO `documentations` (`title`, `doc_type`, `description`, `file`, `print_design_id`, `school_id`, `session_id`, `created_by`)
SELECT 
    'Student Profile',
    'Letter',
    'Complete student profile document',
    'student_profile.pdf',
    (SELECT id FROM print_designs WHERE title = 'Student Profile Template' AND school_id = 1 LIMIT 1),
    1,
    1,
    1
ON DUPLICATE KEY UPDATE print_design_id = VALUES(print_design_id);

-- Sample Document 3: Admission Certificate
INSERT INTO `documentations` (`title`, `doc_type`, `description`, `file`, `print_design_id`, `school_id`, `session_id`, `created_by`)
SELECT 
    'Admission Certificate',
    'Letter',
    'Student admission certificate',
    'admission_certificate.pdf',
    (SELECT id FROM print_designs WHERE title = 'Admission Certificate' AND school_id = 1 LIMIT 1),
    1,
    1,
    1
ON DUPLICATE KEY UPDATE print_design_id = VALUES(print_design_id);

-- Sample Document 4: Progress Report
INSERT INTO `documentations` (`title`, `doc_type`, `description`, `file`, `print_design_id`, `school_id`, `session_id`, `created_by`)
SELECT 
    'Progress Report Card',
    'MOU',
    'Student progress report card',
    'progress_report.pdf',
    (SELECT id FROM print_designs WHERE title = 'Report Card Header' AND school_id = 1 LIMIT 1),
    1,
    1,
    1
ON DUPLICATE KEY UPDATE print_design_id = VALUES(print_design_id);

-- =====================================================
-- Available Placeholders for Student Print Templates:
-- Use DOUBLE curly braces: {{placeholder}}
-- =====================================================
-- {{student_name}}    - Student's full name
-- {{admission_no}}    - Admission number
-- {{roll_no}}         - Roll number
-- {{class}}           - Class and section (e.g., "10th - A")
-- {{father_name}}     - Father's name
-- {{mother_name}}     - Mother's name
-- {{dob}}             - Date of birth
-- {{gender}}          - Gender
-- {{mobile_number}}   - Phone number
-- {{email}}           - Email address
-- {{address}}         - Current address
-- {{current_date}}    - Today's date (formatted)
-- {{current_time}}    - Current time (formatted)
-- {{date}}            - Today's date (formatted)
-- =====================================================

SELECT 'Setup completed successfully!' as Status;
