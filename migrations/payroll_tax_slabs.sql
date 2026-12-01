-- Payroll Tax Slabs Table
-- This table stores dynamic yearly salary ranges with corresponding tax percentages
-- Example: 0-600000 = 2%, 600000-1200000 = 5%

CREATE TABLE IF NOT EXISTS `payroll_tax_slabs` (
  `slab_id` int(11) NOT NULL AUTO_INCREMENT,
  `min_salary` decimal(15,2) NOT NULL DEFAULT 0.00,
  `max_salary` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tax_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `school_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`slab_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_salary_range` (`min_salary`, `max_salary`),
  CONSTRAINT `fk_tax_slab_school` FOREIGN KEY (`school_id`) REFERENCES `school_settings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert default tax slabs (example for Pakistan)
INSERT INTO `payroll_tax_slabs` (`min_salary`, `max_salary`, `tax_percentage`, `school_id`) VALUES
(0, 600000, 0, 1),           -- No tax up to 600K
(600001, 1200000, 2.5, 1),   -- 2.5% from 600K to 1.2M
(1200001, 2400000, 12.5, 1), -- 12.5% from 1.2M to 2.4M
(2400001, 3600000, 20, 1),   -- 20% from 2.4M to 3.6M
(3600001, 6000000, 25, 1),   -- 25% from 3.6M to 6M
(6000001, 12000000, 32.5, 1),-- 32.5% from 6M to 12M
(12000001, 99999999, 35, 1); -- 35% above 12M

-- Note: Replace school_id = 1 with your actual school_id or run for each school

