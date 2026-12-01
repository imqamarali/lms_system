-- Fee Reminders Table
CREATE TABLE IF NOT EXISTS `fee_reminders` (
  `reminder_id` int(11) NOT NULL AUTO_INCREMENT,
  `fee_structure_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `reminder_type` enum('sms','email','both') DEFAULT 'sms',
  `message` text,
  `sent_to` varchar(255) DEFAULT NULL,
  `status` enum('sent','failed','pending') DEFAULT 'pending',
  `sent_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `sent_by` int(11) DEFAULT NULL,
  `session_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`reminder_id`),
  KEY `fee_structure_id` (`fee_structure_id`),
  KEY `student_id` (`student_id`),
  KEY `session_id` (`session_id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add index for faster queries
CREATE INDEX idx_reminder_date ON fee_reminders(sent_at);
CREATE INDEX idx_reminder_status ON fee_reminders(status, sent_at);

