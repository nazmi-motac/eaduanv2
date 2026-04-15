# Module: Complaint Submission

## Description

Allows authenticated and verified users to submit new complaints. Each complaint is assigned a unique ticket number automatically upon creation.

---

## Features

| Feature | Description |
|---|---|
| Category Selection | Choose from active categories (e.g. road, cleanliness) |
| Title & Description | Free-text fields describing the complaint |
| Location | Text-based location input (max 500 characters) |
| Coordinates | Optional latitude/longitude (decimal precision 8) |
| Priority | Set initial priority: Low, Medium, High, Critical |
| Ticket Number | Auto-generated on creation in format `ADU-{year}-{id}` |
| File Uploads | *(planned)* Attach supporting photos or documents |

---

## Route

| Method | URI | Middleware | Name |
|---|---|---|---|
| GET | `/complaints/create` | `auth`, `verified` | `complaints.create` |

---

## Key Files

| File | Purpose |
|---|---|
| `app/Livewire/Complaints/Create.php` | Livewire component — form state, validation, save |
| `resources/views/livewire/complaints/create.blade.php` | Blade view for the submission form |
| `app/Models/Complaint.php` | Complaint model with auto ticket number generation |
| `app/Models/Category.php` | Category model (filtered to active only) |
| `app/Enums/ComplaintPriority.php` | Priority enum: Low, Medium, High, Critical |
| `database/migrations/2026_04_14_082831_create_complaints_table.php` | Complaints schema |
| `database/migrations/2026_04_14_082831_create_categories_table.php` | Categories schema |

---

## Validation Rules

| Field | Rules |
|---|---|
| `category_id` | required, integer, exists in `categories` |
| `title` | required, string, max 255 |
| `description` | required, string |
| `location` | required, string, max 500 |
| `priority` | required, one of: low, medium, high, critical |

---

## Ticket Number Generation

Auto-generated via Eloquent model events:

```php
// Temporary value set on creating
static::creating(fn ($c) => $c->ticket_number = 'TEMP-' . uniqid());

// Final format set after record is persisted
static::created(fn ($c) => $c->updateQuietly([
    'ticket_number' => 'ADU-' . now()->year . '-' . $c->id,
]));
```

Example: `ADU-2026-42`

---

## Database Schema (`complaints` table)

| Column | Type | Notes |
|---|---|---|
| `id` | bigint | Primary key |
| `ticket_number` | varchar(30) | Unique, auto-generated |
| `user_id` | foreignId | Submitting user |
| `category_id` | foreignId | Selected category |
| `assigned_officer_id` | foreignId (nullable) | Set during management |
| `title` | varchar | |
| `description` | text | |
| `location` | varchar(500) | |
| `latitude` | decimal(10,8) | Optional |
| `longitude` | decimal(11,8) | Optional |
| `status` | enum | Default: `pending` |
| `priority` | enum | Default: `medium` |
| `resolved_at` | timestamp | Nullable |
| `deleted_at` | timestamp | Soft delete |

---

## Post-Submission

On success, a toast notification is shown and the user is redirected to `complaints.index`.
