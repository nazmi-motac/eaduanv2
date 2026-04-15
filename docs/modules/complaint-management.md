# Module: Complaint Management

## Description

Allows staff and admins to view, filter, update, assign, and delete complaints. Supports full status lifecycle tracking and priority management.

---

## Features

| Feature | Description |
|---|---|
| Complaint List | Paginated list with search and filter |
| Search | Filter by title or ticket number |
| Status Filter | Filter by complaint status |
| Priority Filter | Filter by priority level |
| Edit Complaint | Update title, description, location, category, priority, status, and assigned officer |
| Assign Officer | Link a complaint to a staff user (`assigned_officer_id`) |
| Status Tracking | Move complaints through the full lifecycle |
| Resolved At | Auto-set when status changes to `Resolved` |
| Soft Delete | Complaints are soft-deleted, not permanently removed |
| Confirmation Modal | Delete requires confirmation via Flux modal |

---

## Routes

| Method | URI | Middleware | Name |
|---|---|---|---|
| GET | `/complaints` | `auth`, `verified` | `complaints.index` |
| GET | `/complaints/{complaint}/edit` | `auth`, `verified` | `complaints.edit` |

---

## Key Files

| File | Purpose |
|---|---|
| `app/Livewire/Complaints/Index.php` | List with search, filter, pagination, delete |
| `app/Livewire/Complaints/Edit.php` | Edit form with status/officer assignment |
| `resources/views/livewire/complaints/index.blade.php` | List view |
| `resources/views/livewire/complaints/edit.blade.php` | Edit form view |
| `app/Models/Complaint.php` | Complaint model with relationships |
| `app/Enums/ComplaintStatus.php` | Status enum with labels and badge colors |
| `app/Enums/ComplaintPriority.php` | Priority enum with labels and badge colors |

---

## Status Lifecycle

```
pending → in_progress → resolved
                      → rejected
         → closed
```

| Status | Label | Color |
|---|---|---|
| `pending` | Pending | Yellow |
| `in_progress` | In Progress | Blue |
| `resolved` | Resolved | Green |
| `rejected` | Rejected | Red |
| `closed` | Closed | Zinc |

---

## Priority Levels

| Priority | Label | Color |
|---|---|---|
| `low` | Low | Zinc |
| `medium` | Medium | Blue |
| `high` | High | Orange |
| `critical` | Critical | Red |

---

## Edit Validation Rules

| Field | Rules |
|---|---|
| `category_id` | required, integer, exists in `categories` |
| `title` | required, string, max 255 |
| `description` | required, string |
| `location` | required, string, max 500 |
| `priority` | required, one of: low, medium, high, critical |
| `status` | required, one of: pending, in_progress, resolved, rejected, closed |
| `assigned_officer_id` | nullable, integer, exists in `users` |

---

## URL Query Parameters (Index)

The Index component syncs filters to the URL for shareable/bookmarkable state:

| Parameter | Description |
|---|---|
| `q` | Search query (title or ticket number) |
| `status` | Filter by status value |
| `priority` | Filter by priority value |

---

## Model Relationships

```php
Complaint → belongsTo(User)           // submitter
Complaint → belongsTo(Category)       // complaint category
Complaint → belongsTo(User, 'assigned_officer_id')  // assigned staff
```
