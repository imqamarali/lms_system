# Syllabus Management System - How It Works

## Overview

The Syllabus Management System is a comprehensive solution for managing curriculum, lesson plans, resources, and progress tracking in an educational institution.

---

## System Architecture

### 1. **Syllabus Mapping** (`syllabus/syllabus-map`)

**Purpose**: Defines the curriculum structure - what topics should be taught for each class-subject combination.

**How it works**:

- Maps: **Class + Subject → Chapter → Topic → Estimated Hours**
- Teachers can reference this when creating lesson plans
- Helps maintain consistency across different sections
- Can be scheduled by month (start_month, end_month)

**Table**: `syllabus_mapping`

- Stores chapter names, topic names, estimated hours
- Links to classes and subjects
- Can be activated/deactivated

**Example Flow**:

1. Admin creates syllabus mapping: "Class 10, Mathematics, Chapter 1: Algebra, Topic: Linear Equations, 6 hours"
2. Teacher references this when creating lesson plan
3. Ensures all teachers cover the same curriculum

---

### 2. **Lesson Plans** (`syllabus/index`)

**Purpose**: Actual detailed lesson plans created by teachers.

**How it works**:

- Teachers create lesson plans based on syllabus mapping or custom topics
- Contains detailed information: objectives, content, teaching methods, homework, etc.
- **Status Flow**: `draft → pending → approved → completed`

**Table**: `lesson_plans`

- Links to class, section, subject
- Contains lesson details (topic, objectives, content, etc.)
- Tracks approval status and approver

**Workflow**:

1. **Draft**: Teacher creates and saves lesson plan (can edit freely)
2. **Pending**: Teacher submits for approval (or auto-submits if edited after approval)
3. **Approved**: Admin/Principal approves the lesson plan
4. **Completed**: Lesson has been taught and progress recorded

**Special Features**:

- **Re-approval**: If an approved lesson is edited, it automatically:
  - Saves previous version to history
  - Changes status back to `pending`
  - Requires re-approval

---

### 3. **Lesson Resources** (`syllabus/resources`)

**Purpose**: Files, videos, links, and other materials attached to lesson plans.

**How it works**:

- Teachers upload resources when creating/editing lesson plans
- Resources can be: documents, videos, audio, links, images
- Each resource is linked to a specific lesson plan

**Table**: `lesson_resources`

- Links to `lesson_plans` via `lesson_plan_id`
- Stores file paths or external links
- Tracks file size and uploader

**Types**:

- **Document**: PDF, Word, etc. (stored as files)
- **Video**: MP4, etc. (stored as files)
- **Audio**: MP3, etc. (stored as files)
- **Link**: External URLs (YouTube, Khan Academy, etc.)
- **Image**: JPG, PNG, etc. (stored as files)

---

### 4. **Lesson Progress** (`syllabus/progress`)

**Purpose**: Tracks actual completion of approved lessons.

**How it works**:

- After a lesson is approved and taught, teacher records progress
- Tracks: completion percentage, attendance, actual duration, feedback
- Helps monitor which lessons have been completed

**Table**: `lesson_progress`

- Links to `lesson_plans` via `lesson_plan_id`
- Records completion status: `not_started`, `in_progress`, `completed`, `postponed`
- Stores attendance, feedback, challenges faced

**Statuses**:

- **not_started**: Lesson approved but not yet taught
- **in_progress**: Lesson is currently being taught
- **completed**: Lesson finished successfully
- **postponed**: Lesson delayed for some reason

---

### 5. **Lesson Plan History** (Automatic)

**Purpose**: Tracks changes when approved lessons are edited.

**How it works**:

- Automatically created when an approved lesson is edited
- Stores previous version before changes
- Shows version history with change tracking
- Used for highlighting changes during re-approval

**Table**: `lesson_plan_history`

- Links to `lesson_plans` via `lesson_plan_id`
- Stores complete previous version
- Tracks who made changes and when
- Version numbers for multiple edits

**Use Case**:

1. Lesson approved on Jan 1
2. Teacher edits on Jan 5
3. System saves Jan 1 version to history
4. Lesson status changes to `pending`
5. Approver sees both versions with highlighted changes

---

## Data Relationships

```
syllabus_mapping (Curriculum Structure)
    ↓ (reference)
lesson_plans (Actual Lesson Plans)
    ├──→ lesson_resources (Files/Links)
    ├──→ lesson_progress (Completion Tracking)
    └──→ lesson_plan_history (Change History)
```

---

## Complete Workflow Example

### Scenario: Teacher creates and teaches a lesson

1. **Curriculum Planning** (Admin):

   - Admin creates syllabus mapping: "Class 10, Math, Chapter 1: Algebra, Topic: Linear Equations"

2. **Lesson Creation** (Teacher):

   - Teacher creates lesson plan based on mapping
   - Adds details: objectives, content, teaching method
   - Uploads resources: PDF notes, YouTube video link
   - Status: `draft`

3. **Submission** (Teacher):

   - Teacher submits for approval
   - Status: `pending`

4. **Approval** (Admin/Principal):

   - Reviews lesson plan
   - Approves it
   - Status: `approved`

5. **Teaching** (Teacher):

   - Teaches the lesson
   - Records progress: 95% completion, 35 students present
   - Adds feedback: "Students understood well"
   - Status: `completed` (optional)

6. **Edit After Approval** (Teacher):
   - Teacher needs to update content
   - System saves previous version to history
   - Status changes to `pending` (re-approval required)
   - Approver sees highlighted changes

---

## Sample Data Generator

To populate the system with sample data (minimum 20 records per table):

**Access**: `index.php?r=syllabus/sample-data`

**What it creates**:

- 25+ Syllabus Mapping records
- 25+ Lesson Plans (with various statuses)
- 25+ Lesson Resources
- 20+ Lesson Progress records
- 5+ Lesson Plan History records

**Requirements**:

- Must be logged in
- School must have at least 1 class and 1 subject

---

## Key Features

### 1. **Approval Workflow**

- Draft → Pending → Approved → Completed
- Re-approval required if edited after approval
- History tracking for accountability

### 2. **Change Tracking**

- Automatic history creation
- Visual highlighting of changes
- Version control

### 3. **Resource Management**

- Multiple resource types
- File uploads and external links
- Organized by lesson plan

### 4. **Progress Monitoring**

- Real-time completion tracking
- Attendance recording
- Feedback collection

### 5. **Curriculum Mapping**

- Structured curriculum planning
- Time estimation
- Monthly scheduling

---

## Tables Summary

| Table                 | Records | Purpose                                |
| --------------------- | ------- | -------------------------------------- |
| `syllabus_mapping`    | 25+     | Curriculum structure (chapters/topics) |
| `lesson_plans`        | 25+     | Actual lesson plans                    |
| `lesson_resources`    | 25+     | Files/links attached to lessons        |
| `lesson_progress`     | 20+     | Completion tracking                    |
| `lesson_plan_history` | 5+      | Change history                         |

---

## Access Points

- **Dashboard**: `index.php?r=syllabus/dashboard`
- **Lesson Plans**: `index.php?r=syllabus/index`
- **Syllabus Mapping**: `index.php?r=syllabus/syllabus-map`
- **Resources**: `index.php?r=syllabus/resources`
- **Approval**: `index.php?r=syllabus/approval`
- **Progress**: `index.php?r=syllabus/progress`
- **Sample Data**: `index.php?r=syllabus/sample-data`

---

## Notes

- All data is school-specific (filtered by `school_id`)
- All data is session-specific (filtered by `session_id`)
- Approved lessons cannot be deleted (delete icon hidden)
- Editing approved lessons requires re-approval
- History is automatically maintained
