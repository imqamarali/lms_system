# Payment Gateway System - Complete Documentation

## 📚 Table of Contents

1. [Overview](#overview)
2. [Database Setup](#database-setup)
3. [Features](#features)
4. [API Endpoints](#api-endpoints)
5. [Logging System](#logging-system)
6. [Frontend Integration](#frontend-integration)
7. [Testing](#testing)

---

## 🎯 Overview

The Payment Gateway System allows schools to accept online payments through multiple payment gateways including:

- **Stripe** - Credit/Debit cards
- **EasyPaisa** - Mobile wallet (Pakistan)
- **JazzCash** - Mobile wallet (Pakistan)
- **Meezan Bank** - Bank gateway

### Key Features

✅ Multi-gateway support
✅ Detailed change logging
✅ Beautiful SweetAlert2 notifications
✅ Secure credential masking
✅ Real-time validation
✅ School-specific settings
✅ User activity tracking

---

## 🗄️ Database Setup

### Step 1: Run the SQL Setup Script

```bash
mysql -u username -p database_name < payment_gateway_setup.sql
```

### Step 2: Configure School ID

Edit `payment_gateway_setup.sql` before running:

```sql
SET @school_id = 1; -- Change this to your school_id
```

### Database Schema

```sql
CREATE TABLE `api_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `school_id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_school_setting` (`school_id`, `setting_key`)
);
```

---

## 🔧 Features

### 1. Smart Change Detection

The system only logs actual changes, not every save:

- Compares old vs new values
- Tracks which fields were updated vs created
- Counts changes per gateway

### 2. Secure Logging

Sensitive data is automatically masked in logs:

- API Keys: `sk_t****3456`
- Passwords: `pass****word`
- Secrets: `whse****5678`
- Tokens: `tok_****9012`

### 3. Detailed Activity Tracking

Every update logs:

- Which gateways were affected
- Which fields changed
- Old and new values (masked if sensitive)
- User who made the change
- Timestamp
- Field counts per gateway

### 4. Beautiful UI Notifications

After saving settings, users see:

- ✅ Success/Error status
- 📊 Summary statistics
- 📝 Gateway-wise breakdown
- 🎨 Animated transitions

---

## 🔌 API Endpoints

All endpoints are in `OnlinepaymentsController`:

### 1. Save Gateway Settings

```
POST /onlinepayments/savegatewaysettings
```

**Request:**

```javascript
FormData {
  stripe_enabled: "1",
  stripe_publishable_key: "pk_test_...",
  stripe_secret_key: "sk_test_...",
  // ... other fields
}
```

**Response:**

```json
{
  "success": true,
  "message": "Payment gateway settings saved successfully!",
  "details": {
    "total_processed": 20,
    "updated": 15,
    "created": 5,
    "gateways": "Stripe, Easypaisa, Jazzcash",
    "gateway_summary": [
      "Stripe (5 fields)",
      "Easypaisa (4 fields)",
      "Jazzcash (4 fields)",
      "Meezan (2 fields)"
    ],
    "changes_count": 15
  }
}
```

### 2. Get Gateway Settings

```
GET /onlinepayments/getgatewaysettings
```

**Response:**

```json
{
  "success": true,
  "data": {
    "stripe_enabled": "1",
    "stripe_publishable_key": "pk_test_...",
    "easypaisa_enabled": "1"
    // ... all settings
  }
}
```

### 3. Delete Gateway Setting

```
POST /onlinepayments/deletegatewaysetting
```

**Request:**

```json
{
  "setting_key": "stripe_webhook_secret"
}
```

### 4. Get Available Gateways

```
GET /onlinepayments/get-gateways
```

**Response:**

```json
{
  "success": true,
  "gateways": [
    {
      "id": "stripe",
      "name": "Stripe",
      "icon": "fa-cc-stripe",
      "color": "#635bff",
      "description": "Pay with Credit/Debit Card"
    }
  ],
  "count": 4
}
```

### 5. Settings Management Page

```
GET /onlinepayments/settings
```

Renders the payment gateway configuration interface.

---

## 📝 Logging System

### Activity Log Structure

```json
{
  "total_fields": 20,
  "updated_fields": 15,
  "created_fields": 5,
  "gateways_affected": ["Stripe", "Easypaisa", "Jazzcash"],
  "gateway_field_counts": {
    "Stripe": 5,
    "Easypaisa": 4,
    "Jazzcash": 4,
    "Meezan": 2
  },
  "changes": [
    {
      "gateway": "Stripe",
      "field": "Secret Key",
      "old_value": "sk_t****3456",
      "new_value": "sk_t****7890",
      "action": "updated"
    }
  ],
  "school_id": 1,
  "updated_by": "John Doe",
  "timestamp": "2025-11-01 14:30:00"
}
```

### Where Logs Are Stored

1. **Activity Log Table**

   ```sql
   SELECT * FROM activity_log
   WHERE module = 'payment_gateway_settings'
   ORDER BY created_at DESC;
   ```

2. **Yii Application Log**
   - Location: `runtime/logs/app.log`
   - Format: JSON with pretty print
   - Search for: "Payment Gateway Settings Updated"

### Sample Log Entry

```
2025-11-01 14:30:00 [info][app\controllers\OnlinepaymentsController::actionSavegatewaysettings] Payment Gateway Settings Updated: {
    "total_fields": 20,
    "updated_fields": 15,
    "created_fields": 5,
    ...
}
```

---

## 🎨 Frontend Integration

### SweetAlert2 Notifications

The system uses SweetAlert2 for beautiful notifications:

#### Success Notification

```javascript
Swal.fire({
  icon: "success",
  title: '<i class="fa fa-check-circle"></i> Settings Saved!',
  html: "... detailed summary ...",
  width: "600px",
  confirmButtonColor: "#667eea",
  showClass: {
    popup: "animate__animated animate__bounceIn",
  },
});
```

#### Error Notification

```javascript
Swal.fire({
  icon: "error",
  title: '<i class="fa fa-exclamation-circle"></i> Save Failed',
  html: "<p>Error message</p>",
  confirmButtonColor: "#d9534f",
});
```

### Form Structure

```html
<form id="apiSettingsForm">
  <!-- Stripe -->
  <input type="checkbox" name="stripe_enabled" />
  <input type="text" name="stripe_publishable_key" />

  <!-- EasyPaisa -->
  <input type="checkbox" name="easypaisa_enabled" />
  <input type="text" name="easypaisa_store_id" />

  <!-- Submit -->
  <button type="submit">Save Settings</button>
</form>
```

### Loading Settings on Page Load

```javascript
$(document).ready(function () {
  loadApiSettings(); // Automatically loads all settings
});
```

---

## 🧪 Testing

### Test the System

1. **Access Settings Page**

   ```
   http://yoursite.com/index.php?r=onlinepayments/settings
   ```

2. **Enable a Gateway**

   - Toggle the switch to ON
   - Fill in test credentials (pre-filled)
   - Click "Save Settings"

3. **Verify Success**

   - Should see animated success notification
   - Summary shows which gateways updated
   - Check activity log for detailed changes

4. **Test Payment Flow**
   - Go to student profile
   - Click "Pay Online"
   - Should see all enabled gateways in modal

### Test Credentials

**Stripe:**

```
Test Cards: 4242 4242 4242 4242
Publishable: pk_test_XXXX...
Secret: sk_test_XXXX...
```

**EasyPaisa:**

```
Store ID: EP_TEST_STORE_12345
API Key: EP_TEST_API_KEY_abc123...
```

**JazzCash:**

```
Merchant ID: JC_TEST_MERCHANT_99887
Password: JC_Test_Pass_2024
```

**Meezan Bank:**

```
Account: MB_TEST_ACCOUNT_55443
Key: MB_KEY_test789...
Endpoint: https://sandbox.meezanbank.com/api/v1
```

---

## 🔒 Security

### Best Practices

1. **Sensitive Data Masking**

   - All passwords/keys masked in logs
   - Only first 4 and last 4 characters shown

2. **User Tracking**

   - Every change tied to specific user
   - Timestamps recorded

3. **School Isolation**

   - Settings are school-specific
   - Unique constraint on school_id + setting_key

4. **Transaction Safety**
   - All updates wrapped in database transactions
   - Rollback on any error

---

## 🚀 Deployment Checklist

### Before Going Live

- [ ] Run `payment_gateway_setup.sql`
- [ ] Update school_id in SQL script
- [ ] Replace test credentials with live ones
- [ ] Test all payment gateways
- [ ] Verify logging is working
- [ ] Check activity logs
- [ ] Test with real transactions (small amounts)
- [ ] Backup database
- [ ] Set up monitoring/alerts

### Production Configuration

```sql
-- Update to live credentials
UPDATE api_settings
SET setting_value = 'pk_live_...'
WHERE setting_key = 'stripe_publishable_key'
AND school_id = 1;

UPDATE api_settings
SET setting_value = 'live'
WHERE setting_key = 'stripe_mode'
AND school_id = 1;
```

---

## 📞 Support

For issues or questions:

1. Check activity logs
2. Check Yii application logs
3. Verify database settings
4. Test with provided test credentials
5. Contact system administrator

---

## 📋 Change Log

### Version 1.0.0 (November 2025)

- ✅ Initial release
- ✅ Multi-gateway support (4 gateways)
- ✅ Detailed logging system
- ✅ SweetAlert2 notifications
- ✅ Secure credential masking
- ✅ Activity tracking
- ✅ Test credentials pre-loaded

---

**Last Updated:** November 1, 2025  
**Maintained By:** School Management System Team
