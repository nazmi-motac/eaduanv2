# Module: Reporting

## Description

Provides complaint statistics, visual summaries, and data export capabilities for staff and admin users.

---

## Features

| Feature | Description |
|---|---|
| Complaint Statistics | Counts grouped by status, category, priority, or period |
| Date Range Filter | Filter reports by custom date range |
| Charts | Visual summary of complaint trends *(planned)* |
| CSV Export | Download complaint data as CSV *(planned)* |
| PDF Export | Generate printable PDF report *(planned)* |

---

## Access

Reporting is restricted to staff and admin roles. Public users do not have access.

| Role | Access |
|---|---|
| Public | No access |
| Staff | Limited — own assigned complaints |
| Admin | Full — all complaints system-wide |

---

## Key Files

| File | Purpose |
|---|---|
| `app/Livewire/Reports/` | Report Livewire components (to be created) |
| `app/Exports/ComplaintExport.php` | CSV/Excel export class using Laravel Excel (to be created) |
| `resources/views/livewire/reports/` | Report view templates (to be created) |

---

## Planned Report Types

| Report | Description |
|---|---|
| By Status | Count of complaints in each status |
| By Category | Count per complaint category |
| By Priority | Distribution across priority levels |
| By Period | Monthly or weekly submission trend |
| Resolution Time | Average time from submission to resolved |

---

## Export Formats

| Format | Package | Notes |
|---|---|---|
| CSV | Laravel built-in / `maatwebsite/excel` | Tabular complaint data |
| PDF | `barryvdh/laravel-dompdf` | Formatted printable report |

> Package additions require user approval before installing.

---

## Notes

- Reporting components have not yet been created — this module is planned.
- Stats queries should use database aggregation (`COUNT`, `GROUP BY`) rather than loading all records into memory.
- Consider caching report results with a short TTL (e.g. 5 minutes) to reduce database load.
- Export jobs should be queued for large datasets to avoid HTTP timeout.
