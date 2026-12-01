-- Update the "Official Letter Template" (ID 2) with proper student profile elements
-- This fixes the empty elements array issue

UPDATE print_designs 
SET design_data = '{
  "canvas": {
    "width": "210mm",
    "height": "297mm",
    "backgroundColor": "#ffffff"
  },
  "elements": [
    {
      "type": "text",
      "html": "<div style=\\"text-align: center; font-size: 32px; font-weight: bold; color: #1a237e; border-bottom: 3px solid #337ab7; padding-bottom: 15px;\\">STUDENT PROFILE</div>",
      "css": {
        "position": "absolute",
        "top": "30px",
        "left": "40px",
        "width": "calc(100% - 80px)"
      }
    },
    {
      "type": "text",
      "html": "<div style=\\"background: #f8f9fa; padding: 15px; border-radius: 5px; margin-top: 20px;\\"><h3 style=\\"color: #337ab7; margin-bottom: 10px;\\">Personal Information</h3><table style=\\"width: 100%; border-collapse: collapse;\\"><tr><td style=\\"padding: 8px; width: 40%; border-bottom: 1px solid #ddd;\\"><strong>Full Name:</strong></td><td style=\\"padding: 8px; border-bottom: 1px solid #ddd;\\">{{student_name}}</td></tr><tr><td style=\\"padding: 8px; border-bottom: 1px solid #ddd;\\"><strong>Admission No:</strong></td><td style=\\"padding: 8px; border-bottom: 1px solid #ddd;\\">{{admission_no}}</td></tr><tr><td style=\\"padding: 8px; border-bottom: 1px solid #ddd;\\"><strong>Roll No:</strong></td><td style=\\"padding: 8px; border-bottom: 1px solid #ddd;\\">{{roll_no}}</td></tr><tr><td style=\\"padding: 8px; border-bottom: 1px solid #ddd;\\"><strong>Gender:</strong></td><td style=\\"padding: 8px; border-bottom: 1px solid #ddd;\\">{{gender}}</td></tr><tr><td style=\\"padding: 8px;\\"><strong>Date of Birth:</strong></td><td style=\\"padding: 8px;\\">{{dob}}</td></tr></table></div>",
      "css": {
        "position": "absolute",
        "top": "100px",
        "left": "40px",
        "width": "calc(100% - 80px)"
      }
    },
    {
      "type": "text",
      "html": "<div style=\\"background: #f8f9fa; padding: 15px; border-radius: 5px; margin-top: 20px;\\"><h3 style=\\"color: #337ab7; margin-bottom: 10px;\\">Academic Information</h3><table style=\\"width: 100%; border-collapse: collapse;\\"><tr><td style=\\"padding: 8px; width: 40%; border-bottom: 1px solid #ddd;\\"><strong>Class:</strong></td><td style=\\"padding: 8px; border-bottom: 1px solid #ddd;\\">{{class}}</td></tr></table></div>",
      "css": {
        "position": "absolute",
        "top": "380px",
        "left": "40px",
        "width": "calc(100% - 80px)"
      }
    },
    {
      "type": "text",
      "html": "<div style=\\"background: #f8f9fa; padding: 15px; border-radius: 5px; margin-top: 20px;\\"><h3 style=\\"color: #337ab7; margin-bottom: 10px;\\">Parent Information</h3><table style=\\"width: 100%; border-collapse: collapse;\\"><tr><td style=\\"padding: 8px; width: 40%; border-bottom: 1px solid #ddd;\\"><strong>Father Name:</strong></td><td style=\\"padding: 8px; border-bottom: 1px solid #ddd;\\">{{father_name}}</td></tr><tr><td style=\\"padding: 8px; border-bottom: 1px solid #ddd;\\"><strong>Mother Name:</strong></td><td style=\\"padding: 8px; border-bottom: 1px solid #ddd;\\">{{mother_name}}</td></tr><tr><td style=\\"padding: 8px; border-bottom: 1px solid #ddd;\\"><strong>Mobile:</strong></td><td style=\\"padding: 8px; border-bottom: 1px solid #ddd;\\">{{mobile_number}}</td></tr><tr><td style=\\"padding: 8px;\\"><strong>Email:</strong></td><td style=\\"padding: 8px;\\">{{email}}</td></tr></table></div>",
      "css": {
        "position": "absolute",
        "top": "480px",
        "left": "40px",
        "width": "calc(100% - 80px)"
      }
    },
    {
      "type": "text",
      "html": "<div style=\\"text-align: right; font-size: 12px; color: #666; margin-top: 30px;\\">Generated on: {{current_date}} at {{current_time}}</div>",
      "css": {
        "position": "absolute",
        "bottom": "40px",
        "right": "40px",
        "width": "calc(100% - 80px)"
      }
    }
  ]
}'
WHERE id = 2 AND school_id = 1;

-- Verify the update
SELECT 
    id,
    title,
    CASE 
        WHEN JSON_LENGTH(JSON_EXTRACT(design_data, '$.elements')) > 0 
        THEN CONCAT('✓ Has ', JSON_LENGTH(JSON_EXTRACT(design_data, '$.elements')), ' elements')
        ELSE '✗ No elements'
    END as status,
    LENGTH(design_data) as data_size
FROM print_designs 
WHERE id = 2 AND school_id = 1;

SELECT '✓ Print design updated successfully! Now test the print URL.' as Result;

