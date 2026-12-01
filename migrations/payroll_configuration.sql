-- Payroll Configuration Settings Table
-- Stores school-specific settings for what to include in payroll calculations

CREATE TABLE IF NOT EXISTS `payroll_configuration` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `school_id` int(11) NOT NULL,
  
  -- What to include in payroll
  `include_allowances` tinyint(1) DEFAULT 1,
  `include_deductions` tinyint(1) DEFAULT 1,
  `include_attendance` tinyint(1) DEFAULT 1,
  `include_leaves` tinyint(1) DEFAULT 1,
  `include_tax` tinyint(1) DEFAULT 1,
  
  -- Attendance-based calculations
  `deduct_for_absent` tinyint(1) DEFAULT 1,
  `deduct_for_late` tinyint(1) DEFAULT 0,
  `deduct_for_half_day` tinyint(1) DEFAULT 1,
  `per_day_salary_divisor` int(11) DEFAULT 30, -- Divide monthly salary by X to get per-day
  `half_day_deduction_percentage` decimal(5,2) DEFAULT 50.00, -- 50% for half day
  `late_deduction_amount` decimal(10,2) DEFAULT 0.00, -- Fixed amount for late
  
  -- Leave calculations
  `deduct_for_unpaid_leave` tinyint(1) DEFAULT 1,
  `max_paid_leaves_per_month` int(11) DEFAULT 2,
  
  -- Working days configuration
  `working_days_per_month` int(11) DEFAULT 26,
  `working_hours_per_day` decimal(5,2) DEFAULT 8.00,
  
  -- Other settings
  `currency_symbol` varchar(10) DEFAULT 'PKR',
  `decimal_places` int(11) DEFAULT 2,
  
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert default configuration
INSERT INTO `payroll_configuration` 
(`school_id`, `include_allowances`, `include_deductions`, `include_attendance`, `include_leaves`, `include_tax`,
 `deduct_for_absent`, `deduct_for_late`, `deduct_for_half_day`, `per_day_salary_divisor`, 
 `half_day_deduction_percentage`, `working_days_per_month`) 
VALUES 
(1, 1, 1, 1, 1, 1, 1, 0, 1, 30, 50.00, 26);

-- Note: Replace school_id = 1 with your actual school_id

