# Module: Dashboard

## Description

Role-specific landing page shown after login. Provides a summary view of complaint statistics and quick access to key actions based on the user's role.

---

## Features

| Feature | Description |
|---|---|
| Role-specific view | Different content rendered per user role |
| Complaint statistics | Counts by status (pending, in progress, resolved, etc.) |
| Quick actions | Links to submit, view, or manage complaints |
| Recent activity | Latest complaints relevant to the user's scope |

---

## Route

| Method | URI | Middleware | Name |
|---|---|---|---|
| GET | `/dashboard` | `auth`, `verified` | `dashboard` |

The dashboard route renders a standard Blade view (`resources/views/dashboard.blade.php`).

---

## Key Files

| File | Purpose |
|---|---|
| `resources/views/dashboard.blade.php` | Main dashboard Blade view |
| `routes/web.php` | Dashboard route definition |

---

## Planned Role-based Dashboards

As the system grows, dashboards should be split by role:

| Role | Scope | Key Metrics |
|---|---|---|
| Public | Own complaints only | My submissions, status breakdown, submit button |
| Staff | Assigned complaints | Pending assignments, in-progress count, recent updates |
| Admin | System-wide | Total complaints, all statuses, user activity |

---

## Notes

- Currently uses `Route::view('dashboard', 'dashboard')` — no Livewire component.
- Future iterations should introduce a `Dashboard` Livewire component to support reactive stat cards and real-time counters.
- Stats queries should be cached to avoid repeated aggregation on page load.
