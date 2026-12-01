-- Add recording_started column to meetings table

-- Check if column exists and add if not
ALTER TABLE meetings 
ADD COLUMN IF NOT EXISTS recording_started TINYINT(1) DEFAULT 0 COMMENT 'Whether recording has been started for this meeting';

-- Add index for faster queries
CREATE INDEX IF NOT EXISTS idx_recording_started ON meetings(recording_started);

-- Update existing meetings
UPDATE meetings SET recording_started = 0 WHERE recording_started IS NULL;
