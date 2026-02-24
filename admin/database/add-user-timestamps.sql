-- ==============================================
-- Migration: Add created_at and last_login to users table
-- Petru Renov - Admin Panel
-- ==============================================

-- Add created_at column if it doesn't exist
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
   WHERE table_schema=DATABASE()
     AND table_name='users'
     AND column_name='created_at') = 0,
  'ALTER TABLE users ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER email;',
  'SELECT "Column created_at already exists" AS message;'
));
PREPARE addColumn FROM @preparedStatement;
EXECUTE addColumn;
DEALLOCATE PREPARE addColumn;

-- Add last_login column if it doesn't exist
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
   WHERE table_schema=DATABASE()
     AND table_name='users'
     AND column_name='last_login') = 0,
  'ALTER TABLE users ADD COLUMN last_login TIMESTAMP NULL AFTER created_at;',
  'SELECT "Column last_login already exists" AS message;'
));
PREPARE addColumn FROM @preparedStatement;
EXECUTE addColumn;
DEALLOCATE PREPARE addColumn;

-- Set created_at for existing users if NULL
UPDATE users 
SET created_at = CURRENT_TIMESTAMP 
WHERE created_at IS NULL OR created_at = '0000-00-00 00:00:00';

-- Success message
SELECT 'Migration completed successfully! Columns created_at and last_login added to users table.' AS status;
