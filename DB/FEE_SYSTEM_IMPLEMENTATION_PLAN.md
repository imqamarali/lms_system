# Fee Management System - Complete Implementation Plan

**Version:** 2.0  
**Date:** October 24, 2025  
**Status:** Ready for Implementation

---

## 📋 Table of Contents

1. [Overview](#overview)
2. [Database Structure](#database-structure)
3. [Implementation Phases](#implementation-phases)
4. [Module Features](#module-features)
5. [API Endpoints](#api-endpoints)
6. [User Workflows](#user-workflows)
7. [Testing Checklist](#testing-checklist)

---

## 🎯 Overview

### Current Issues with Old System:

- ❌ No proper balance tracking
- ❌ No installment support
- ❌ Manual fine calculation
- ❌ No receipt generation
- ❌ No defaulter tracking
- ❌ Incomplete discount system
- ❌ No carry forward functionality

### New System Features:

- ✅ Complete balance tracking (gross, discount, paid, balance)
- ✅ Installment support with individual tracking
- ✅ Automatic fine calculation
- ✅ Professional receipt generation
- ✅ Defaulter reports and reminders
- ✅ Flexible waiver system
- ✅ Carry forward to next session
- ✅ Comprehensive reports and analytics
- ✅ Activity logging for all operations

---

## 🗄️ Database Structure

### Core Tables:

#### 1. **fee_type** - Fee Types Definition

```
Purpose: Define types of fees (Tuition, Transport, etc.)
Key Fields: name, fee_code, is_mandatory, sort, is_active
```

#### 2. **fee_group** - Fee Groups

```
Purpose: Group fees together (e.g., "Class 1 Monthly Fee")
Key Fields: name, description, session_id
```

#### 3. **fee_discount** - Discount Configurations

```
Purpose: Define discounts (percentage or fixed)
Key Fields: name, discount_code, discount_type, discount_value, valid_from, valid_to
```

#### 4. **fee_master** - Master Fee Configuration

```
Purpose: Link fee group to session with school
Key Fields: fee_group_id, session_id, school_id
```

#### 5. **fee_master_codes** - Individual Fee Type Amounts

```
Purpose: Set amount for each fee type in master
Key Fields: fee_master_id, fee_type_id, amount, due_date, fine_type, fine_value, grace_period_days
```

#### 6. **fee_structure** - Student Fee Assignment (MAIN TABLE)

```
Purpose: Assign fees to students with calculations
Key Fields:
  - student_id, fee_master_id, session_id
  - gross_amount (total before discount)
  - discount_amount, waiver_amount
  - net_amount (amount to pay)
  - paid_amount, fine_amount
  - balance_amount (remaining)
  - payment_status (pending/partial/paid/overdue)
  - installment_enabled, installment_count
```

#### 7. **fee_installments** - Break Payments into Installments

```
Purpose: Split fee into multiple payments
Key Fields: fee_structure_id, installment_number, amount, due_date, paid_amount, status
```

#### 8. **fee_payments** - Payment Transactions

```
Purpose: Record all payments
Key Fields:
  - receipt_number, transaction_id
  - student_id, fee_structure_id
  - amount_paid, discount_applied, fine_applied
  - balance_before, balance_after
  - payment_mode, payment_date
  - status (success/pending/failed/reversed)
```

#### 9. **fee_waivers** - Special Waivers

```
Purpose: Grant special discounts to students
Key Fields: student_id, waiver_amount, reason, status, approved_by
```

#### 10. **fee_receipts** - Generated Receipts

```
Purpose: Track generated receipts
Key Fields: receipt_number, payment_id, receipt_data (JSON), print_count
```

#### 11. **fee_reminders** - Payment Reminders

```
Purpose: Track sent reminders
Key Fields: student_id, reminder_type, message, sent_to, status
```

#### 12. **fee_carry_forward_log** - Carry Forward Tracking

```
Purpose: Log carry forward operations
Key Fields: from_session_id, to_session_id, total_students, status
```

---

## 🚀 Implementation Phases

### **PHASE 1: Database Setup (Day 1)** 🔴 CRITICAL

**Status:** Ready to Execute

**Tasks:**

1. ✅ Backup existing database
2. ✅ Run migration script: `fee_migration_from_old_to_new.sql`
3. ✅ Verify data integrity
4. ✅ Test views and indexes

**SQL Files:**

- `DB/fee_system_schema.sql` - Complete new schema
- `DB/fee_migration_from_old_to_new.sql` - Migration from old structure

**Verification Queries:**

```sql
-- Check fee_structure data
SELECT COUNT(*) as total_structures,
       SUM(gross_amount) as total_gross,
       SUM(paid_amount) as total_paid,
       SUM(balance_amount) as total_balance
FROM fee_structure WHERE is_deleted = 0;

-- Check payment data
SELECT COUNT(*) as total_payments,
       SUM(amount_paid) as total_collected
FROM fee_payments WHERE status = 'success';

-- Check outstanding
SELECT * FROM view_student_outstanding LIMIT 10;
```

---

### **PHASE 2: Master Data Management (Days 2-3)** 🟡

**Status:** Ready to Implement

**Features to Build:**

#### 1. Fee Types Management (`actionType`)

- List all fee types
- Create new fee type
- Update fee type
- Delete fee type
- Mark as mandatory/optional
- Sort order management

**View:** `views/fee/type.php`

#### 2. Fee Groups Management (`actionGroup`)

- List all fee groups
- Create new fee group
- Update fee group
- Delete fee group
- Session-wise grouping

**View:** `views/fee/group.php`

#### 3. Fee Discounts Management (`actionDiscount`)

- List all discounts
- Create new discount (percentage/fixed)
- Update discount
- Delete discount
- Set validity period
- Activate/deactivate

**View:** `views/fee/discount.php`

---

### **PHASE 3: Fee Master Configuration (Days 4-5)** 🟡

**Status:** Ready to Implement

**Features to Build:**

#### 1. Fee Master Setup (`actionMaster`)

- Select fee group
- Add fee types with amounts
- Set due dates for each type
- Configure fine settings
- Set grace periods

**View:** `views/fee/master.php`

#### 2. Fee Group Assignment (`actionAssigngroup`)

- Select class/section/students
- Choose fee group/master
- Bulk assign to multiple students
- Auto-calculate gross amount
- Set discounts (optional)

**View:** `views/fee/assign.php`

**Logic:**

```php
// For each selected student:
1. Get all fee_master_codes for the fee_master
2. Calculate gross_amount = SUM(all fee_type amounts)
3. Apply discount if any → discount_amount
4. Calculate net_amount = gross_amount - discount_amount
5. Set balance_amount = net_amount
6. Set payment_status = 'pending'
7. Insert into fee_structure
```

---

### **PHASE 4: Fee Collection (Days 6-8)** 🟢

**Status:** Ready to Implement

**Features to Build:**

#### 1. Dashboard (`actionIndex` / `actionDashboard`)

- Today's collection summary
- This month's collection
- Outstanding balance
- Defaulters count
- Payment trends chart
- Recent transactions

**View:** `views/fee/index.php` or `views/fee/dashboard.php`

#### 2. Search Students (`actionCollectfee`)

- Search by admission no, name, class
- View student fee details
- Show all assigned fee groups
- Display payment history

**View:** `views/fee/collectfee.php`

#### 3. Collect Payment (`actionFeedetails`)

- Student details
- Fee breakdown (type-wise)
- Outstanding balance
- Payment form
  - Amount
  - Payment mode
  - Apply discount (if eligible)
  - Add fine (if overdue)
  - Remarks
- Generate receipt
- Print receipt

**View:** `views/fee/feedetails.php`

**Payment Logic:**

```php
1. Get fee_structure
2. Calculate fine if overdue
3. Record payment in fee_payments
4. Update fee_structure:
   - paid_amount += amount_paid
   - fine_amount += fine_applied
   - balance_amount = net_amount - paid_amount + fine_amount
   - Update payment_status
5. Generate receipt
6. Log activity
```

#### 4. Payment Receipt (`actionReceipt`)

- Generate PDF receipt
- School logo and details
- Student details
- Payment details
- Balance information
- QR code (optional)

**View:** `views/fee/receipt.php`

---

### **PHASE 5: Advanced Features (Days 9-12)** 🟢

**Status:** Ready to Implement

#### 1. Installment Management (`actionInstallments`)

- Enable installments for student
- Set installment count
- Auto-divide amount
- Set individual due dates
- Track installment-wise payments

**View:** `views/fee/installments.php`

#### 2. Fee Waivers (`actionWaivers`)

- Request waiver
- View pending requests
- Approve/reject waiver
- Auto-apply to fee_structure
- Track waiver history

**View:** `views/fee/waivers.php`

#### 3. Defaulters Report (`actionDefaulters`)

- List students with overdue payments
- Filter by class/section
- Show days overdue
- Outstanding amount
- Send reminders option

**View:** `views/fee/defaulters.php`

#### 4. Outstanding Report (`actionOutstanding`)

- Class-wise outstanding
- Section-wise outstanding
- Student-wise detailed report
- Export to Excel/PDF

**View:** `views/fee/outstanding.php`

#### 5. Payment Reversal (`actionReversal`)

- Search payment by receipt number
- View payment details
- Confirm reversal
- Update fee_structure balance
- Log activity

**View:** `views/fee/reversal.php`

---

### **PHASE 6: Automation & Notifications (Days 13-15)** 🟢

**Status:** Ready to Implement

#### 1. Auto Fine Calculation (`actionCalculateFines`)

- Background job (runs daily)
- Check all overdue fee_structures
- Calculate fine based on days overdue
- Update fine_amount
- Update payment_status to 'overdue'

**Cron Job:**

```php
// Run daily at midnight
public function actionCalculateFines() {
    $overdue = Yii::$app->db->createCommand("
        SELECT * FROM fee_structure
        WHERE payment_status IN ('pending', 'partial')
        AND due_date < CURDATE()
        AND is_deleted = 0
    ")->queryAll();

    foreach ($overdue as $fs) {
        // Get fine settings from fee_master_codes
        // Calculate fine
        // Update fee_structure
    }
}
```

#### 2. Payment Reminders (`actionReminders`)

- Send reminders for upcoming due dates (3 days before)
- Send reminders for overdue payments
- Multiple channels: SMS, Email, WhatsApp
- Track sent reminders

**View:** `views/fee/reminders.php`

#### 3. Bulk Payment Import (`actionBulkimport`)

- Upload CSV/Excel file
- Validate data
- Match with students
- Process payments in batch
- Generate report

**View:** `views/fee/bulkimport.php`

---

### **PHASE 7: Carry Forward & Utilities (Days 16-18)** 🟢

**Status:** Ready to Implement

#### 1. Fee Carry Forward (`actionCarryforward`)

- Select from session
- Select to session
- Choose class/section/students
- Preview carry forward
- Execute carry forward
  - Copy unpaid balances to new session
  - Create new fee_structure records
  - Adjust amounts if needed
- Log operation

**View:** `views/fee/carryforward.php`

**Logic:**

```php
1. Get all fee_structure with balance > 0 from old session
2. For each student:
   - Get latest fee_master for new session
   - Create new fee_structure
   - Set gross_amount = old_balance_amount
   - Set net_amount = gross_amount
   - Set balance_amount = net_amount
   - Set status = 'pending'
3. Log in fee_carry_forward_log
```

---

## 📊 Module Features Summary

### Module 2: Fees Collection

| Feature ID | Feature Name         | Action                   | View               | Priority |
| ---------- | -------------------- | ------------------------ | ------------------ | -------- |
| 8          | Fee Info/Dashboard   | `actionIndex`            | `index.php`        | P1       |
| 9          | Fees Carry Forward   | `actionCarryforward`     | `carryforward.php` | P3       |
| 10         | Collect Fees         | `actionCollectfee`       | `collectfee.php`   | P1       |
| 11         | Fees Group           | `actionGroup`            | `group.php`        | P1       |
| 12         | Fees Group Assign    | `actionAssigngroup`      | `assign.php`       | P1       |
| 13         | Fees Type            | `actionType`             | `type.php`         | P1       |
| 14         | Fees Discount        | `actionDiscount`         | `discount.php`     | P1       |
| 15         | Fees Discount Assign | (Integrated with assign) | -                  | P2       |

### Additional Features:

- Payment Receipt Generation
- Defaulters Report
- Outstanding Report
- Installment Management
- Fee Waivers
- Payment Reversal
- Auto Fine Calculation
- Payment Reminders
- Bulk Import

---

## 🔄 User Workflows

### Workflow 1: Setup Fee Structure

```
1. Admin creates Fee Types (one-time setup)
   → Tuition, Transport, Exam, etc.

2. Admin creates Fee Groups for each class
   → "Class 1 Monthly Fee", "Class 2 Quarterly Fee"

3. Admin configures Fee Master
   → Select Fee Group
   → Add Fee Types with amounts
   → Set due dates and fine settings

4. Admin assigns Fee Group to students
   → Select class/section/students
   → Choose Fee Group
   → Apply discount (optional)
   → System calculates gross_amount, net_amount, balance
```

### Workflow 2: Collect Payment

```
1. Cashier searches student (by admission no/name)

2. System shows student's fee details:
   - Assigned fee groups
   - Amount breakdown
   - Outstanding balance
   - Payment history

3. Cashier collects payment:
   - Select fee type (or multiple)
   - Enter amount
   - Select payment mode
   - Apply discount if eligible
   - Add fine if overdue
   - Add remarks

4. System processes payment:
   - Records in fee_payments
   - Updates fee_structure balance
   - Generates receipt
   - Logs activity

5. Print receipt for student
```

### Workflow 3: Handle Overdue Payments

```
1. System runs daily job (actionCalculateFines):
   - Identifies overdue payments
   - Calculates fine based on settings
   - Updates fee_structure
   - Marks as 'overdue'

2. System sends reminders:
   - 3 days before due date → "Payment due soon"
   - On due date → "Payment due today"
   - After due date → "Payment overdue"

3. Admin views defaulters report:
   - List of all overdue students
   - Days overdue
   - Amount due
   - Send manual reminders
```

---

## ✅ Testing Checklist

### Database Testing:

- [ ] All tables created successfully
- [ ] Foreign keys working properly
- [ ] Indexes created
- [ ] Views returning correct data
- [ ] Migration script completed without errors
- [ ] Sample data inserted

### Feature Testing:

#### Fee Types:

- [ ] Create fee type
- [ ] Update fee type
- [ ] Delete fee type
- [ ] Mark as mandatory/optional
- [ ] Activity logged

#### Fee Groups:

- [ ] Create fee group
- [ ] Update fee group
- [ ] Delete fee group
- [ ] Activity logged

#### Fee Master:

- [ ] Add fee types to master
- [ ] Set amounts and due dates
- [ ] Configure fine settings
- [ ] Update fee master codes
- [ ] Delete fee master
- [ ] Activity logged

#### Fee Assignment:

- [ ] Assign to single student
- [ ] Bulk assign to class
- [ ] Auto-calculate amounts
- [ ] Apply discount
- [ ] Activity logged

#### Payment Collection:

- [ ] Search student
- [ ] View fee details
- [ ] Collect payment
- [ ] Calculate fine automatically
- [ ] Generate receipt
- [ ] Update balance correctly
- [ ] Activity logged

#### Reports:

- [ ] Dashboard shows correct data
- [ ] Defaulters report accurate
- [ ] Outstanding report detailed
- [ ] Daily collection summary
- [ ] Export to Excel/PDF

#### Advanced Features:

- [ ] Installment creation
- [ ] Installment payment
- [ ] Waiver request
- [ ] Waiver approval
- [ ] Payment reversal
- [ ] Carry forward
- [ ] Bulk import
- [ ] Auto fine calculation
- [ ] Reminders sent

---

## 🎯 Success Criteria

**The fee system is production-ready when:**

1. ✅ All database tables created and migrated
2. ✅ All CRUD operations working
3. ✅ Balance calculations accurate
4. ✅ Receipts generating properly
5. ✅ Activity logging complete
6. ✅ Reports showing correct data
7. ✅ No data loss or corruption
8. ✅ Performance acceptable (< 2s page load)
9. ✅ Mobile responsive views
10. ✅ All features tested and documented

---

## 📝 Next Steps

1. **Review this plan** with the team
2. **Backup production database**
3. **Run migration script** on test environment
4. **Start Phase 1** - Database setup
5. **Build features** phase by phase
6. **Test thoroughly** after each phase
7. **Deploy to production** after complete testing

---

**Document Version:** 2.0  
**Last Updated:** October 24, 2025  
**Maintained By:** Development Team
