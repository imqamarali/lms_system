# Emoji Support Fix for Chat System

## Problem

The chat system was showing this error when users tried to send emojis:

```
SQLSTATE[22007]: Invalid datetime format: 1366 Incorrect string value: '\xF0\x9F\x92\xAF'
for column `chat_messages`.`message`
```

This happens because the default MySQL `utf8` charset only supports 3-byte characters, but emojis require 4-byte UTF-8 encoding (`utf8mb4`).

## Solution

Run the migration script to convert the database tables to `utf8mb4`:

### Step 1: Run the SQL Migration

```bash
# Option 1: Using MySQL command line
mysql -u your_username -p your_database_name < DB/fix_emoji_support.sql

# Option 2: Using phpMyAdmin
# 1. Open phpMyAdmin
# 2. Select your database
# 3. Go to SQL tab
# 4. Copy and paste the contents of fix_emoji_support.sql
# 5. Click "Go"
```

### Step 2: Update Database Connection (if needed)

Make sure your database connection uses `utf8mb4`. Check `config/db.php`:

```php
return [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=your_database',
    'username' => 'your_username',
    'password' => 'your_password',
    'charset' => 'utf8mb4',  // Make sure this is utf8mb4
];
```

## What This Migration Does

1. **Converts `chat_messages` table** to `utf8mb4` charset
2. **Updates the `message` column** to support emojis and special characters
3. **Updates other text columns** (file_path, file_type, etc.) for consistency
4. **Converts `conversations` table** to `utf8mb4`
5. **Updates `users` table name field** to support emojis in names

## Supported After This Fix

✅ All emojis: 😀😂🎉💯❤️🔥👍  
✅ Special characters: 中文, العربية, हिन्दी, 日本語  
✅ Symbols: ✓ ✗ ★ ♥ ☀ ☁  
✅ Emoticons from emoji picker

## Testing

After applying the migration, test by:

1. Opening the chat system
2. Using the emoji picker (😊 button)
3. Sending various emojis
4. Verify they display correctly and are stored in database

## Rollback (if needed)

If you need to rollback:

```sql
ALTER TABLE `chat_messages`
    CONVERT TO CHARACTER SET utf8 COLLATE utf8_unicode_ci;
```

⚠️ **Warning**: Rolling back will break emoji support again.

## Notes

- This migration is **safe** and won't affect existing data
- Existing messages will still be readable
- The change only affects how new data is stored
- Performance impact is minimal
- Disk space usage may increase slightly (4 bytes per character max vs 3 bytes)

## Verification

After running the migration, verify with:

```sql
SHOW TABLE STATUS WHERE Name = 'chat_messages';
SHOW FULL COLUMNS FROM `chat_messages` WHERE Field = 'message';
```

Both should show `utf8mb4_unicode_ci` as the collation.
