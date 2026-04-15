# Module: Authentication

## Description

Handles user registration, login, session management, and role-based access control. Powered by Laravel Fortify as the authentication backend.

---

## Features

| Feature | Description |
|---|---|
| Registration | New user sign-up with name, email, and password |
| Login | Credential-based login with session management |
| Email Verification | Required before accessing protected routes (`verified` middleware) |
| Password Reset | Email-based recovery flow |
| Two-Factor Auth (2FA) | TOTP-based 2FA with QR code and recovery codes |
| Role-based Access | Controls route and UI access per user role |

---

## Routes

| Method | URI | Middleware | Name |
|---|---|---|---|
| GET | `/settings/profile` | `auth` | `profile.edit` |
| GET | `/settings/security` | `auth`, `verified`, `password.confirm` | `security.edit` |
| GET | `/settings/appearance` | `auth`, `verified` | `appearance.edit` |

Auth routes (login, register, password reset, 2FA) are registered automatically by Fortify.

---

## Key Files

| File | Purpose |
|---|---|
| `app/Actions/Fortify/CreateNewUser.php` | Handles new user registration logic |
| `app/Actions/Fortify/ResetUserPassword.php` | Handles password reset logic |
| `app/Concerns/PasswordValidationRules.php` | Shared password validation rules |
| `app/Concerns/ProfileValidationRules.php` | Shared profile validation rules |
| `app/Livewire/Actions/Logout.php` | Handles session logout |
| `app/Livewire/Settings/Profile.php` | Profile update form |
| `app/Livewire/Settings/Security.php` | Password change and 2FA management |
| `app/Livewire/Settings/TwoFactor/RecoveryCodes.php` | 2FA recovery codes display |
| `app/Models/User.php` | User model with `TwoFactorAuthenticatable` trait |
| `app/Providers/FortifyServiceProvider.php` | Fortify configuration and action bindings |
| `config/fortify.php` | Feature toggles (registration, 2FA, email verification) |

---

## User Model

```php
// app/Models/User.php
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable, TwoFactorAuthenticatable;
}
```

---

## Middleware

| Middleware | Purpose |
|---|---|
| `auth` | Requires authenticated session |
| `verified` | Requires verified email address |
| `password.confirm` | Requires recent password confirmation (used for 2FA settings) |

---

## Tech

- **Laravel Fortify v1** — Authentication backend (no UI, registers all auth routes)
- **Livewire 4** — Settings pages as reactive components
- **Flux UI v2** — Form components and UI elements
