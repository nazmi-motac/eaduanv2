# Module: Notifications

## Description

Keeps users informed about complaint lifecycle events through email and in-app notifications. Powered by Laravel's built-in notification system.

---

## Features

| Feature | Description |
|---|---|
| Email Notifications | Sent on key complaint events (status change, assignment, resolution) |
| In-app Notifications | Bell icon with unread badge and notification list |
| Notification Preferences | *(planned)* User opt-in/out per notification type |

---

## Notification Triggers

| Event | Recipient | Channel |
|---|---|---|
| Complaint submitted | Submitter | Email |
| Complaint assigned to officer | Assigned officer | Email, in-app |
| Status changed | Submitter | Email, in-app |
| Complaint resolved | Submitter | Email, in-app |
| Complaint rejected | Submitter | Email, in-app |

---

## Key Files

| File | Purpose |
|---|---|
| `app/Notifications/` | Laravel notification classes (to be created) |
| `resources/views/emails/` | Email template views (to be created) |
| `app/Models/User.php` | Has `Notifiable` trait — enables notification dispatch |

---

## User Model

The `User` model includes the `Notifiable` trait, enabling:

```php
$user->notify(new ComplaintStatusUpdated($complaint));
```

---

## Planned Notification Classes

| Class | Event |
|---|---|
| `ComplaintSubmitted` | New complaint created |
| `ComplaintAssigned` | Officer assigned to complaint |
| `ComplaintStatusUpdated` | Any status change |
| `ComplaintResolved` | Status set to resolved |

---

## Database Notifications

Laravel's `database` notification channel stores notifications in the `notifications` table, enabling in-app display. Run the migration if not already present:

```bash
php artisan make:notifications-table
php artisan migrate
```

---

## Notes

- The `Notifiable` trait is already present on `User`.
- Notification classes have not yet been created — this module is planned.
- Email templates should use Laravel's `Mailable` or notification `toMail()` method with the default Laravel mail layout.
