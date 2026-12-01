-- Payroll Allowance Types Table
-- Stores predefined allowance types that can be used when generating payroll

CREATE TABLE IF NOT EXISTS `payroll_allowance_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `default_amount` decimal(10,2) DEFAULT 0.00,
  `is_active` tinyint(1) DEFAULT 1,
  `school_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_type_name` (`type_name`),
  UNIQUE KEY `unique_type_school` (`type_name`, `school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Payroll Deduction Types Table
-- Stores predefined deduction types that can be used when generating payroll

CREATE TABLE IF NOT EXISTS `payroll_deduction_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `default_amount` decimal(10,2) DEFAULT 0.00,
  `is_active` tinyint(1) DEFAULT 1,
  `school_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_type_name` (`type_name`),
  UNIQUE KEY `unique_type_school` (`type_name`, `school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert default allowance types (examples)
INSERT INTO `payroll_allowance_types` (`type_name`, `description`, `default_amount`, `school_id`) VALUES
('House Rent Allowance (HRA)', 'Monthly house rent allowance', 5000.00, 1),
('Medical Allowance', 'Monthly medical allowance', 2000.00, 1),
('Transport Allowance', 'Monthly transport allowance', 1500.00, 1),
('Special Allowance', 'Special performance allowance', 0.00, 1);

-- Insert default deduction types (examples)
INSERT INTO `payroll_deduction_types` (`type_name`, `description`, `default_amount`, `school_id`) VALUES
('Provident Fund (PF)', 'Employee Provident Fund contribution', 0.00, 1),
('Professional Tax', 'Professional tax deduction', 200.00, 1),
('Insurance', 'Insurance premium deduction', 500.00, 1),
('Loan Deduction', 'Loan repayment deduction', 0.00, 1);

-- Note: Replace school_id = 1 with your actual school_id

