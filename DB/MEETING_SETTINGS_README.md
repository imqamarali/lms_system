# Meeting Settings Feature

## Overview

This feature provides comprehensive settings management for online meetings, allowing administrators and hosts to configure various aspects of meetings including platform selection, recording options, participant controls, and security settings.

## Features

### 1. **Meeting Platform Selection**

- **System Meeting (WebRTC)**: Built-in video conferencing using WebRTC technology
- **Zoom Meeting**: Integration with Zoom platform
  - Zoom Meeting ID
  - Zoom Meeting Link
  - Zoom Passcode

### 2. **Recording Settings**

- **Auto-Record**: Automatically start recording when host joins
- **Recording Mode**:
  - Manual: Host controls recording start/stop
  - Auto: Always record meetings
  - Disabled: No recording allowed

### 3. **Participant Settings**

- **Waiting Room**: Hold participants until host admits them
- **Mute on Entry**: All participants join muted
- **Disable Video on Entry**: Participants join with video off

### 4. **Sharing Settings**

- **Screen Sharing**: Enable/disable screen sharing
- **Screen Share Permission**:
  - All Participants
  - Host Only
  - Host and Teachers

### 5. **Security Settings**

- **Meeting Password**: Require password to join
- **Enable Chat**: Allow/disable chat functionality

### 6. **Additional Features**

- **Breakout Rooms**: Enable breakout room functionality
- **Polls**: Enable polling feature
- **Max Participants**: Set maximum number of participants (2-1000)

## Database Structure

### Table: `meeting_settings`

```sql
CREATE TABLE `meeting_settings` (
    `id` VARCHAR(36) PRIMARY KEY,
    `meeting_id` VARCHAR(36) NOT NULL,
    `meeting_platform` ENUM('system', 'zoom') DEFAULT 'system',
    `zoom_meeting_id` VARCHAR(255) DEFAULT NULL,
    `zoom_meeting_link` VARCHAR(500) DEFAULT NULL,
    `zoom_passcode` VARCHAR(100) DEFAULT NULL,
    `auto_record` TINYINT(1) DEFAULT 0,
    `recording_mode` ENUM('manual', 'auto', 'disabled') DEFAULT 'manual',
    `waiting_room` TINYINT(1) DEFAULT 0,
    `mute_on_entry` TINYINT(1) DEFAULT 0,
    `disable_video_on_entry` TINYINT(1) DEFAULT 0,
    `allow_screen_share` TINYINT(1) DEFAULT 1,
    `screen_share_permission` ENUM('all', 'host_only', 'host_and_teachers') DEFAULT 'all',
    `require_password` TINYINT(1) DEFAULT 0,
    `meeting_password` VARCHAR(100) DEFAULT NULL,
    `enable_chat` TINYINT(1) DEFAULT 1,
    `enable_breakout_rooms` TINYINT(1) DEFAULT 0,
    `enable_polls` TINYINT(1) DEFAULT 0,
    `max_participants` INT DEFAULT 100,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    UNIQUE KEY `unique_meeting` (`meeting_id`)
);
```

## Installation

### Automatic Installation

The table is automatically created when you first access the settings feature. The controller will:

1. Check if the `meeting_settings` table exists
2. Create it if it doesn't exist
3. Apply proper indexes and constraints

### Manual Installation

If you prefer manual installation:

```bash
# Navigate to your MySQL console
mysql -u your_username -p your_database

# Run the setup script
source /path/to/admin/DB/meeting_settings_setup.sql
```

## Usage

### Accessing Meeting Settings

1. **From Meeting List**:

   - Navigate to Online Classes → Scheduled Meetings
   - Click the settings icon (⚙️) next to any meeting
   - The settings modal will open

2. **Modal Interface**:
   - Clean, organized sections for each setting category
   - Real-time form validation
   - Auto-save on submit

### API Endpoints

#### Get Settings

```javascript
GET /index.php?r=onlineclass/getsettings&meeting_id={meeting_id}

Response:
{
    "success": true,
    "settings": {
        "meeting_platform": "system",
        "auto_record": 0,
        "recording_mode": "manual",
        // ... other settings
    }
}
```

#### Update Settings

```javascript
POST /index.php?r=onlineclass/updatesettings

Data: {
    meeting_id: "meeting-id",
    meeting_platform: "system",
    auto_record: 1,
    recording_mode: "auto",
    // ... other settings
}

Response:
{
    "success": true,
    "message": "Settings saved successfully"
}
```

## JavaScript Functions

### Opening Settings Modal

```javascript
openMeetingSettings(meetingId);
```

Opens the settings modal and loads existing settings for the specified meeting.

### Saving Settings

```javascript
saveMeetingSettings();
```

Saves all settings from the form to the database.

### Populating Form

```javascript
populateSettingsForm(settings);
```

Fills the form with existing settings data.

## Default Settings

When no settings exist for a meeting, the following defaults are used:

| Setting                 | Default Value |
| ----------------------- | ------------- |
| Meeting Platform        | system        |
| Auto Record             | Disabled      |
| Recording Mode          | manual        |
| Waiting Room            | Disabled      |
| Mute on Entry           | Disabled      |
| Disable Video on Entry  | Disabled      |
| Allow Screen Share      | Enabled       |
| Screen Share Permission | all           |
| Require Password        | Disabled      |
| Enable Chat             | Enabled       |
| Enable Breakout Rooms   | Disabled      |
| Enable Polls            | Disabled      |
| Max Participants        | 100           |

## UI Components

### Settings Modal

- **Header**: Gradient background with settings icon
- **Body**: Organized sections with icons
- **Footer**: Cancel and Save buttons
- **Responsive**: Works on all screen sizes

### Form Sections

1. **Meeting Platform** - Radio buttons with icons
2. **Recording Settings** - Checkboxes and select dropdown
3. **Participant Settings** - Checkboxes with descriptions
4. **Sharing Settings** - Checkboxes and permission selector
5. **Security Settings** - Password field (conditional)
6. **Additional Settings** - Feature toggles and participant limit

## Best Practices

1. **Always set appropriate screen share permissions** for large meetings
2. **Enable waiting room** for public or open meetings
3. **Use auto-record** for important meetings that need to be archived
4. **Set mute on entry** for large meetings to reduce noise
5. **Set reasonable participant limits** based on server capacity

## Troubleshooting

### Settings Not Saving

- Check browser console for JavaScript errors
- Verify CSRF token is valid
- Check server logs for database errors

### Table Not Created

- Verify database user has CREATE TABLE permissions
- Check PHP error logs
- Manually run the SQL setup script

### Settings Not Loading

- Clear browser cache
- Check network tab for AJAX errors
- Verify meeting ID is valid

## Security Considerations

1. **Meeting Passwords**: Stored in plain text - consider encryption for sensitive meetings
2. **Zoom Credentials**: Store securely, consider environment variables
3. **Access Control**: Only authorized users can modify settings
4. **CSRF Protection**: All forms include CSRF tokens

## Future Enhancements

- [ ] Encryption for meeting passwords
- [ ] Settings templates for quick setup
- [ ] Bulk settings update for multiple meetings
- [ ] Meeting settings history/audit log
- [ ] Integration with more platforms (Microsoft Teams, Google Meet)
- [ ] Advanced scheduling rules based on settings
- [ ] Email notifications when settings change

## Support

For issues or questions:

1. Check the logs in `runtime/logs/app.log`
2. Review browser console for JavaScript errors
3. Verify database connectivity
4. Check Yii debug toolbar for errors

## Version History

- **v1.0.0** (2025-10-21): Initial release
  - Basic settings management
  - Auto-table creation
  - Zoom integration support
  - Recording controls
  - Security settings

## License

This feature is part of the admin panel system and follows the same license agreement.
